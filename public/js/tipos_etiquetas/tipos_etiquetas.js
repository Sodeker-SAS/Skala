var vue_sistemas = new Vue({
    el: "#app",
    data: {
        tiposEtiquetas: [],
        tiposEtiquetasold: [],
        registroTipoEtiqueta: {
            codigo: "",
            descripcion: "",
            is_agrupable: false,
        },
        btnMostrar: "",
    },
    methods: {
        normalizarCodigoTipoEtiqueta(codigo) {
            return (codigo || "").trim().toUpperCase();
        },
        validarFormatoCodigoTipoEtiqueta(codigoNorm) {
            if (!codigoNorm) {
                return "Por favor, ingrese código";
            }
            if (!/^[A-Z]/.test(codigoNorm)) {
                return "El código debe iniciar con una letra";
            }
            if (!/^[A-Z][A-Z0-9]*$/.test(codigoNorm)) {
                return "El código solo puede contener letras y números";
            }
            return null;
        },
        codigoTipoEtiquetaDuplicado(codigoNorm, excluirId) {
            return this.tiposEtiquetas.some((e) => {
                if (excluirId != null && String(e.id) === String(excluirId)) {
                    return false;
                }
                let c = e.codigo
                    ? this.normalizarCodigoTipoEtiqueta(e.codigo)
                    : "";
                return c === codigoNorm;
            });
        },
        vaciarCampos() {
            this.registroTipoEtiqueta.codigo = "";
            this.registroTipoEtiqueta.descripcion = "";
            this.registroTipoEtiqueta.is_agrupable = false;
            $("#sel_estado").val(1).trigger("change");
        },
        Nuevo() {
            this.btnMostrar = "nuevo";
            this.vaciarCampos();
            $("#modal_tipos_etiquetas").modal("show");
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        Listar() {
            if ($.fn.dataTable.isDataTable("#tabla_tipos_etiquetas")) {
                let table = $("#tabla_tipos_etiquetas").DataTable();
                table.destroy();
            }
            this.tiposEtiquetas = [];
            vue_global.ajax_peticion("ListarTiposEtiquetas", null, [
                (respuesta) => {
                    this.tiposEtiquetas = respuesta.tiposEtiquetas;
                    this.tiposEtiquetasold = respuesta.tiposEtiquetas;
                    this.IniciarTabla("tabla_tipos_etiquetas");
                },
            ]);
        },
        GuardarTipoEtiqueta() {
            let estado = $("#sel_estado").val();
            let codigoNorm = this.normalizarCodigoTipoEtiqueta(
                this.registroTipoEtiqueta.codigo
            );
            this.registroTipoEtiqueta.codigo = codigoNorm;
            let errFmt = this.validarFormatoCodigoTipoEtiqueta(codigoNorm);
            if (errFmt) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: errFmt,
                });
                return false;
            }
            if (this.codigoTipoEtiquetaDuplicado(codigoNorm, null)) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Ya existe una etiqueta con el mismo código.",
                });
                return false;
            }
            if (this.registroTipoEtiqueta.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Descripción",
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
                    title: "¿Está seguro que desea guardar este registro?",
                    text: "El registro se guardará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            codigo: this.registroTipoEtiqueta.codigo,
                            descripcion: this.registroTipoEtiqueta.descripcion,
                            estado: estado,
                            is_agrupable: this.registroTipoEtiqueta.is_agrupable ? 1 : 0,
                        };
                        vue_global.ajax_peticion(
                            "GuardarTipoEtiqueta",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1000,
                                    });
                                    if (respuesta.tipo == "success") {
                                        $("#modal_tipos_etiquetas").modal(
                                            "hide"
                                        );
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarTipoEtiqueta(id, tipo) {
            this.registroTipoEtiqueta.id = id;
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarTipoEtiqueta", registro, [
                (respuesta) => {
                    this.registroTipoEtiqueta.codigo =
                        respuesta.tipo_etiqueta.codigo;
                    this.registroTipoEtiqueta.descripcion =
                        respuesta.tipo_etiqueta.descripcion;
                    this.registroTipoEtiqueta.estado =
                        respuesta.tipo_etiqueta.estado;
                    this.registroTipoEtiqueta.is_agrupable = respuesta.tipo_etiqueta.is_agrupable == 1 ? true : false;
                    this.$nextTick(() => {
                        if (tipo == "ver") {
                            this.btnMostrar = "ver";
                        } else {
                            this.btnMostrar = "editar";
                        }
                        $("#modal_tipos_etiquetas").modal("show"); //Abre modal
                    });
                },
            ]);
        },
        ActualizarTipoEtiqueta() {
            let estado = $("#sel_estado").val();
            let codigoNorm = this.normalizarCodigoTipoEtiqueta(
                this.registroTipoEtiqueta.codigo
            );
            this.registroTipoEtiqueta.codigo = codigoNorm;
            let errFmt = this.validarFormatoCodigoTipoEtiqueta(codigoNorm);
            if (errFmt) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: errFmt,
                });
                return false;
            }
            if (
                this.codigoTipoEtiquetaDuplicado(
                    codigoNorm,
                    this.registroTipoEtiqueta.id
                )
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Ya existe una etiqueta con el mismo código.",
                });
                return false;
            }
            if (this.registroTipoEtiqueta.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Descripción",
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
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: this.registroTipoEtiqueta.id,
                            codigo: this.registroTipoEtiqueta.codigo,
                            descripcion: this.registroTipoEtiqueta.descripcion,
                            estado: estado,
                            is_agrupable: this.registroTipoEtiqueta.is_agrupable ? 1 : 0,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarTipoEtiqueta",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1000,
                                    });
                                    if (respuesta.tipo == "success") {
                                        $("#modal_tipos_etiquetas").modal(
                                            "hide"
                                        ); //Cerrar modal
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        EliminarTipoEtiqueta(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar este registro?",
                    text: "El registro se eliminará permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "EliminarTipoEtiqueta",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1000,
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
        CerrarModal() {
            $("#modal_tipos_etiquetas").modal("hide");
        },
        BuscarTipoEtiqueta() {
            let dato = $("#txt_busqueda_tipo_etiqueta").val().toLowerCase();
            if (dato == "") {
                this.tiposEtiquetas = this.tiposEtiquetasold;
                this.IniciarTabla("tabla_tipos_etiquetas");
                return false;
            }
            if (this.tiposEtiquetasold.length == 0) {
                this.tiposEtiquetasold = this.tiposEtiquetas;
            }
            let personas = this.tiposEtiquetasold;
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
            this.tiposEtiquetas = personasFiltradas;
            this.IniciarTabla("tabla_tipos_etiquetas");
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        $(".selectTipoEtiqueta").select2({
            dropdownParent: $("#modal_tipos_etiquetas"),
        });
        this.Listar();
    },
});
