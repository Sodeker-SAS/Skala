let vue_configuraciones_cotizaciones = new Vue({
    el: "#app",
    data: {
        registro: {
            codigo: "",
            descripcion: "",
            id: "",
            estado: true,
        },
        configuraciones_cotizaciones: [],
        configuraciones_cotizacionesold: [],
        configuraciones_cotizaciones_lines: [],
        zonas: [],
        tipos_iva: [],
        rangos: [],
        rubros: [],
        btnMostrar: "",
    },
    methods: {
        Nuevo() {
            this.LimpiarCampos();
            $("#modal_configuracion").modal("show");
            this.btnMostrar = "nuevo";
            this.AgregarDetalle();
        },
        LimpiarCampos() {
            this.registro = {
                codigo: "",
                descripcion: "",
                id: "",
                estado: true,
            };
            this.configuraciones_cotizaciones_lines = [];
            $("#sel_zona").val(0).trigger("change");
            $("#sel_tipo_iva").val(0).trigger("change");
            $("#sel_rango").val(0).trigger("change");
        },
        AgregarDetalle() {
            // if (
            //     $.fn.dataTable.isDataTable(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     )
            // ) {
            //     let table = $(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     ).DataTable();
            //     table.destroy();
            // }

            this.configuraciones_cotizaciones_lines.push({
                porcentaje: "",
                is_variable: false,
                id_rubro: 0,
                codigo: "",
            });

            this.$nextTick(() => {
                // this.IniciarTabla(
                //     "tabla_configuraciones_cotizaciones_lines",
                //     5
                // );
                this.InicializarSelect2();
                $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                $('[data-bs-toggle="tooltip"]').tooltip();
                $(
                    "#sel_rubro" +
                        (this.configuraciones_cotizaciones_lines.length - 1)
                )
                    .val(0)
                    .trigger("change");
                vue_global.numeralFormatting(".formato-miles");
            });
        },
        EliminarDetalle(index) {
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
                    text: "¿Está seguro de eliminar este detalle?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, eliminar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // if (
                        //     $.fn.dataTable.isDataTable(
                        //         "#tabla_configuraciones_cotizaciones_lines"
                        //     )
                        // ) {
                        //     let table = $(
                        //         "#tabla_configuraciones_cotizaciones_lines"
                        //     ).DataTable();
                        //     table.destroy();
                        // }

                        // Verificar si existe el siguiente select
                        let id_rubro_siguiente = $(
                            "#sel_rubro" + (index + 1)
                        ).val();

                        // Eliminar el detalle del array
                        this.configuraciones_cotizaciones_lines.splice(
                            index,
                            1
                        );

                        // Reiniciar DataTable y Select2
                        this.$nextTick(() => {
                            let id_rubro =
                                id_rubro_siguiente != undefined
                                    ? id_rubro_siguiente
                                    : 0;
                            $("#sel_rubro" + index)
                                .val(id_rubro)
                                .trigger("change");
                            // this.IniciarTabla(
                            //     "tabla_configuraciones_cotizaciones_lines",
                            //     5
                            // );
                            this.InicializarSelect2();
                        });
                    }
                });
        },
        InicializarSelect2() {
            // Destruir solo si ya ha sido inicializado
            $(".select2").each(function () {
                const $this = $(this);
                if ($this.hasClass("select2-hidden-accessible")) {
                    $this.select2("destroy");
                }
            });

            // Inicializar nuevamente
            $(".select2").select2({
                dropdownParent: $("#modal_configuracion"),
            });
        },

        IniciarTabla(id, pageLength = 10) {
            vue_global.ajax_datatable_peticion(id, pageLength);
        },
        Listar() {
            if ($.fn.dataTable.isDataTable("#tabla_configuraciones")) {
                let table = $("#tabla_configuraciones").DataTable();
                table.destroy();
            }
            this.configuraciones_cotizaciones = [];
            vue_global.ajax_peticion(
                "ListarConfirguracionesCotizaciones",
                null,
                [
                    (respuesta) => {
                        this.configuraciones_cotizaciones =
                            respuesta.configuraciones_cotizaciones;
                        this.configuraciones_cotizacionesold =
                            respuesta.configuraciones_cotizaciones;
                        this.$nextTick(() => {
                            this.IniciarTabla("tabla_configuraciones");
                            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                            $('[data-bs-toggle="tooltip"]').tooltip();
                        });
                    },
                ]
            );
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        Buscar() {
            let dato = $("#txt_busqueda").val().toLowerCase();
            if (dato == "") {
                this.configuraciones_cotizaciones =
                    this.configuraciones_cotizacionesold;
                this.IniciarTabla("tabla_configuraciones");
                return false;
            }
            if (this.configuraciones_cotizacionesold.length == 0) {
                this.configuraciones_cotizacionesold =
                    this.configuraciones_cotizaciones;
            }
            let personas = this.configuraciones_cotizacionesold;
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
            this.configuraciones_cotizaciones = personasFiltradas;
            this.IniciarTabla("tabla_configuraciones");
        },
        ListarDatosInicialesConfiguraciones() {
            this.zonas = [];
            this.tipos_iva = [];
            this.rangos = [];
            this.rubros = [];
            vue_global.ajax_peticion(
                "ListarDatosInicialesConfiguraciones",
                null,
                [
                    (respuesta) => {
                        this.zonas = respuesta.zonas;
                        this.tipos_iva = respuesta.tipos_iva;
                        this.rangos = respuesta.rangos;
                        this.rubros = respuesta.rubros;
                    },
                ]
            );
        },
        Guardar() {
            //validar campos
            if (this.registro.codigo == "") {
                this.MostrarAlerta(
                    "Por Favor, Ingresar Código.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            let id_zona = $("#sel_zona").val();
            if (!id_zona || id_zona == 0) {
                this.MostrarAlerta(
                    "Por Favor, Seleccionar Zona.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            let id_tipo_iva = $("#sel_tipo_iva").val();
            if (!id_tipo_iva || id_tipo_iva == 0) {
                this.MostrarAlerta(
                    "Por Favor, Seleccionar Tipo de IVA.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            let id_rango = $("#sel_rango").val();
            if (!id_rango || id_rango == 0) {
                this.MostrarAlerta(
                    "Por Favor, Seleccionar Rango.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            if (this.configuraciones_cotizaciones_lines.length == 0) {
                this.MostrarAlerta(
                    "Por Favor, Ingresar al menos un detalle.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            // let paginaActual = 0;
            // if (
            //     $.fn.dataTable.isDataTable(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     )
            // ) {
            //     let table = $(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     ).DataTable();
            //     paginaActual = table.page();
            //     table.destroy();
            // }
            for (
                let index = 0;
                index < this.configuraciones_cotizaciones_lines.length;
                index++
            ) {
                const item = this.configuraciones_cotizaciones_lines[index];

                let id_rubro = $("#sel_rubro" + index).val();
                console.log("id_rubro", id_rubro, "index", index);
                if (!id_rubro || id_rubro == 0) {
                    this.MostrarAlerta(
                        "Por Favor, Seleccionar Rubro.",
                        "¡Alerta!",
                        "warning"
                    );
                    // this.ReiniciarTabla(paginaActual);
                    return false;
                }

                let porcentaje = $("#txt_porcentaje" + index).val();
                if (porcentaje == "") {
                    this.MostrarAlerta(
                        "Por Favor, Ingresar Porcentaje.",
                        "¡Alerta!",
                        "warning"
                    );
                    return false;
                }

                //convertir el porcentaje en strin para eliminar puntos y reemplazar comas por puntos
                porcentaje = String(porcentaje)
                    .replace(/\./g, "")
                    .replace(/,/g, ".");
                item.porcentaje = parseInt(porcentaje);
                // Asignar los valores al objeto
                item.id_rubro = id_rubro;
            }
            // this.ReiniciarTabla(paginaActual);
            //mostrar alertar de confirmacion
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
                    text: "¿Está seguro de guardar la configuración?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, guardar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            codigo: this.registro.codigo,
                            id_zona: id_zona,
                            id_tipo_iva: id_tipo_iva,
                            id_rango: id_rango,
                            estado: this.registro.estado == true ? 1 : 0,
                            descripcion: this.registro.descripcion,
                            configuraciones_cotizaciones_lines:
                                this.configuraciones_cotizaciones_lines,
                        };
                        vue_global.ajax_peticion(
                            "GuardarConfiguracionCotizacion",
                            registro,
                            [
                                (respuesta) => {
                                    this.MostrarAlerta(
                                        respuesta.Respuesta,
                                        respuesta.Titulo,
                                        respuesta.Tipo,
                                        1500
                                    );
                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
                                        $("#modal_configuracion").modal("hide");
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        Mostrar(id, tipo) {
            let registro = {
                id: id,
            };
            this.btnMostrar = tipo;
            this.LimpiarCampos();
            //Destruir la tabla
            // if (
            //     $.fn.dataTable.isDataTable(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     )
            // ) {
            //     let table = $(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     ).DataTable();
            //     table.destroy();
            // }
            vue_global.ajax_peticion(
                "MostrarConfiguracionCotizacion",
                registro,
                [
                    (respuesta) => {
                        this.registro = respuesta.configuracion_cotizacion;
                        this.registro.estado =
                            respuesta.configuracion_cotizacion.estado == 1
                                ? true
                                : false;
                        this.configuraciones_cotizaciones_lines =
                            respuesta.configuracion_cotizacion_lines;
                        $("#sel_zona").val(
                            respuesta.configuracion_cotizacion.id_zona
                        );
                        $("#sel_tipo_iva").val(
                            respuesta.configuracion_cotizacion.id_tipo_iva
                        );
                        $("#sel_rango").val(
                            respuesta.configuracion_cotizacion.id_rango
                        );
                        this.$nextTick(() => {
                            this.configuraciones_cotizaciones_lines.forEach(
                                (item, index) => {
                                    $("#sel_rubro" + index)
                                        .val(item.id_rubro)
                                        .trigger("change");
                                    $("#txt_porcentaje" + index).val(
                                        this.FormatearNumeroMostrar(
                                            item.porcentaje
                                        )
                                    );
                                    item.is_variable =
                                        item.is_variable == 1 ? true : false;
                                }
                            );
                            // this.IniciarTabla(
                            //     "tabla_configuraciones_cotizaciones_lines",
                            //     5
                            // );
                            this.InicializarSelect2();
                            $("#modal_configuracion").modal("show");
                            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                            $('[data-bs-toggle="tooltip"]').tooltip();
                            vue_global.numeralFormatting(".formato-miles");
                        });
                    },
                ]
            );
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },
        DuplicarRegistro(index) {
            console.log("Duplicando registro en el índice:", index);
            // let paginaActual = 0;
            // if (
            //     $.fn.dataTable.isDataTable(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     )
            // ) {
            //     let table = $(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     ).DataTable();
            //     paginaActual = table.page();
            //     table.destroy();
            // }
            // Clonar el registro original
            let registroDuplicado = JSON.parse(
                JSON.stringify(this.configuraciones_cotizaciones_lines[index])
            );
            // Insertar el duplicado justo debajo del original
            this.configuraciones_cotizaciones_lines.splice(
                index + 1,
                0,
                registroDuplicado
            );

            // Esperar a que Vue actualice el DOM
            this.$nextTick(() => {
                // Reiniciar tabla si es necesario
                // this.ReiniciarTabla(paginaActual);
                this.InicializarSelect2();
                let id_rubro_siguiente = $("#sel_rubro" + index).val();
                let porcentaje_siguiente = $("#txt_porcentaje" + index).val();

                let id_rubro =
                    id_rubro_siguiente != undefined ? id_rubro_siguiente : 0;
                let porcentaje =
                    porcentaje_siguiente != undefined
                        ? porcentaje_siguiente
                        : "";
                // Aplicar los valores a los nuevos select
                $("#sel_rubro" + (index + 1))
                    .val(id_rubro)
                    .trigger("change");
                $("#txt_porcentaje" + (index + 1)).val(porcentaje);
                vue_global.numeralFormatting(".formato-miles");
            });
        },
        // ReiniciarTabla(paginaActual) {
        //     this.IniciarTabla("tabla_configuraciones_cotizaciones_lines", 5);
        //     this.$nextTick(() => {
        //         $("#tabla_configuraciones_cotizaciones_lines")
        //             .DataTable()
        //             .page(paginaActual)
        //             .draw("page");
        //     });
        // },
        MostrarAlerta(
            mensaje,
            title = "¡Alerta!",
            icon = "warning",
            timer = null
        ) {
            Swal.fire({
                title: title,
                text: mensaje,
                icon: icon,
                ...(timer != null && { timer: timer }),
            });
        },
        Actualizar() {
            if (this.registro.codigo == "") {
                this.MostrarAlerta(
                    "Por Favor, Ingresar Código.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            let id_zona = $("#sel_zona").val();
            if (!id_zona || id_zona == 0) {
                this.MostrarAlerta(
                    "Por Favor, Seleccionar Zona.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            let id_tipo_iva = $("#sel_tipo_iva").val();
            if (!id_tipo_iva || id_tipo_iva == 0) {
                this.MostrarAlerta(
                    "Por Favor, Seleccionar Tipo de IVA.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            let id_rango = $("#sel_rango").val();
            if (!id_rango || id_rango == 0) {
                this.MostrarAlerta(
                    "Por Favor, Seleccionar Rango.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            if (this.configuraciones_cotizaciones_lines.length == 0) {
                this.MostrarAlerta(
                    "Por Favor, Ingresar al menos un detalle.",
                    "¡Alerta!",
                    "warning"
                );
                return false;
            }
            // let paginaActual = 0;
            // if (
            //     $.fn.dataTable.isDataTable(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     )
            // ) {
            //     let table = $(
            //         "#tabla_configuraciones_cotizaciones_lines"
            //     ).DataTable();
            //     paginaActual = table.page();
            //     table.destroy();
            // }
            for (
                let index = 0;
                index < this.configuraciones_cotizaciones_lines.length;
                index++
            ) {
                const item = this.configuraciones_cotizaciones_lines[index];

                let id_rubro = $("#sel_rubro" + index).val();
                if (!id_rubro || id_rubro == 0) {
                    this.MostrarAlerta(
                        "Por Favor, Seleccionar Rubro.",
                        "¡Alerta!",
                        "warning"
                    );
                    // this.ReiniciarTabla(paginaActual);
                    return false;
                }

                let porcentaje = $("#txt_porcentaje" + index).val();
                if (porcentaje == "") {
                    this.MostrarAlerta(
                        "Por Favor, Ingresar Porcentaje.",
                        "¡Alerta!",
                        "warning"
                    );
                    return false;
                }

                //convertir el porcentaje en strin para eliminar puntos y reemplazar comas por puntos
                porcentaje = String(porcentaje)
                    .replace(/\./g, "")
                    .replace(/,/g, ".");
                item.porcentaje = parseInt(porcentaje);

                item.id_rubro = id_rubro;
            }
            // this.ReiniciarTabla(paginaActual);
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
                    text: "¿Está seguro de actualizar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, actualizar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: this.registro.id,
                            codigo: this.registro.codigo,
                            id_zona: id_zona,
                            id_tipo_iva: id_tipo_iva,
                            id_rango: id_rango,
                            estado: this.registro.estado == true ? 1 : 0,
                            descripcion: this.registro.descripcion,
                            configuraciones_cotizaciones_lines:
                                this.configuraciones_cotizaciones_lines,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarConfiguracionCotizacion",
                            registro,
                            [
                                (respuesta) => {
                                    this.MostrarAlerta(
                                        respuesta.Respuesta,
                                        respuesta.Titulo,
                                        respuesta.Tipo,
                                        1500
                                    );
                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
                                        $("#modal_configuracion").modal("hide");
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        Eliminar(id) {
            //mostrar aelrta de confirmacion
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
                    text: "¿Está seguro de eliminar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, eliminar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "EliminarConfiguracionCotizacion",
                            registro,
                            [
                                (respuesta) => {
                                    this.MostrarAlerta(
                                        respuesta.Respuesta,
                                        respuesta.Titulo,
                                        respuesta.Tipo,
                                        1500
                                    );
                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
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
        this.Listar();
        this.ListarDatosInicialesConfiguraciones();
        $(".select2").select2({
            dropdownParent: $("#modal_configuracion"),
        });
    },
});
