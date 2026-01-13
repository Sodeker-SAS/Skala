var vue_precios_tipologias = new Vue({
    el: "#app",
    data: {
        precios_tipologias: [],
        precios_tipologiasold: [],
        precios_tipologias_lines: [],
        sistemas: [],
        tipologias: [],
        largosUnicos: [],
        altosUnicos: [],
        mapaPrecios: {},
        registro: {
            id_tipologia: "",
            id_sistema: "",
            minimo_alto: "",
            maximo_alto: "",
            minimo_largo: "",
            maximo_largo: "",
            observaciones: "",
            precio_referencia_pintura: 4500,
            estado: 1,
            existeOtraListaActiva: false,
        },
        tipoVista: "",
        tipoUser: "",
        mostrarAlerta: false,
        hoveredCell: { row: null, col: null },
        factorPrecioPintura: 0.0,
    },
    methods: {
        AbrirModalImportar() {
            $("#modal-importar").modal("show");
            this.tipoVista = "importar";
            this.LimpiarFormulario();
        },
        LimpiarFormulario() {
            this.registro = {
                id_tipologia: "",
                id_sistema: "",
                minimo_alto: "",
                maximo_alto: "",
                minimo_largo: "",
                maximo_largo: "",
                observaciones: "",
                estado: 1,
                existeOtraListaActiva: false,
                precio_referencia_pintura: 4500,
            };
            this.precios_tipologias_lines = [];
            $("#file_archivo_precios_tipologias").val("");
            $("#file_archivo_precios_tipologias_pintura").val("");
            $("#sel_tipologia").val("0").trigger("change");
            $("#sel_sistema").val("0").trigger("change");
        },
        ListarPreciosTipologias() {
            this.precios_tipologias = [];
            this.precios_tipologiasold = [];
            if ($.fn.dataTable.isDataTable("#tabla-precios-tipologias")) {
                var table = $("#tabla-precios-tipologias").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarPreciosTipologias", null, [
                (respuesta) => {
                    this.precios_tipologias = respuesta.precios_tipologias;
                    this.precios_tipologiasold = respuesta.precios_tipologias;
                    this.InicializarTabla("tabla-precios-tipologias");
                },
            ]);
        },
        InicializarTabla(id_tabla) {
            vue_global.ajax_datatable_peticion(id_tabla);
        },
        ImportarPreciosTipologias() {
            let id_tipologia = $("#sel_tipologia").val();
            let id_sistema = $("#sel_sistema").val();
            let archivo = $("#file_archivo_precios_tipologias").val();
            let archivoPintura = $("#file_archivo_precios_tipologias_pintura").val();
            let esVacio = (valor) =>
                valor == "" || valor == null || valor == undefined;

            let mostrarAlerta = (mensaje) => {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: mensaje,
                });
            };

            if (esVacio(id_tipologia) || id_tipologia == 0)
                return mostrarAlerta("Seleccione una tipología.");
            if (esVacio(id_sistema) || id_sistema == 0)
                return mostrarAlerta("Seleccione un sistema.");

            if (esVacio(archivo) || esVacio(archivoPintura))
                return mostrarAlerta("Seleccione un archivo CRUDO y PINTURA para importar.");
            if (this.mostrarAlerta)
                return mostrarAlerta(
                    "Ya existe una lista de precios activa para esta tipología."
                );

            this.registro.id_tipologia = id_tipologia;
            this.registro.id_sistema = id_sistema;

            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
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
                        let registro = {
                            id_tipologia,
                            id_sistema,
                            observaciones: this.registro.observaciones,
                            precio_referencia_pintura: this.registro.precio_referencia_pintura,
                        };
                        this.showLoading("Importando");

                        vue_global.ajax_archivo_doble_peticion(
                            "ImportarPreciosTipologias",
                            "file_archivo_precios_tipologias",
                            "file_archivo_precios_tipologias_pintura",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer:
                                            respuesta.Tipo == "success"
                                                ? 1500
                                                : "",
                                    });
                                    this.hideLoading();
                                    if (respuesta.Tipo == "success") {
                                        $("#modal-importar").modal("hide");
                                        this.ListarPreciosTipologias();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ListarSistemas() {
            vue_global.ajax_peticion("ListarSistema", null, [
                (respuesta) => {
                    this.sistemas = respuesta.sistemas;
                },
            ]);
        },
        MostrarPrecioTipologia(id, tipo) {
            this.LimpiarFormulario();
            let registro = {
                id: id,
            };
            this.tipoVista = tipo;
            vue_global.ajax_peticion("MostrarPrecioTipologia", registro, [
                (respuesta) => {
                    $("#sel_sistema")
                        .val(respuesta.precio_tipologia.id_sistema)
                        .trigger("change");
                    this.registro = respuesta.precio_tipologia;
                    this.precios_tipologias_lines =
                        respuesta.precios_tipologias_lines;
                    // Extraer y ordenar únicos
                    this.largosUnicos = [
                        ...new Set(
                            this.precios_tipologias_lines.map((d) => d.largo)
                        ),
                    ].sort((a, b) => a - b);
                    this.altosUnicos = [
                        ...new Set(
                            this.precios_tipologias_lines.map((d) => d.alto)
                        ),
                    ].sort((a, b) => a - b);
                    // Crear el mapa de precios
                    this.mapaPrecios = {};
                    this.precios_tipologias_lines.forEach((item) => {
                        if (!this.mapaPrecios[item.alto]) {
                            this.mapaPrecios[item.alto] = {};
                        }
                        this.mapaPrecios[item.alto][item.largo] = item.precio;
                    });
                    this.$nextTick(() => {
                        $("#sel_tipologia")
                            .val(respuesta.precio_tipologia.id_tipologia)
                            .trigger("change");
                        $("#modal-importar").modal("show");
                    });
                },
            ]);
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },
        showLoading(mensaje) {
            Swal.fire({
                title: mensaje,
                text: "Por favor, espere...",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });
        },
        hideLoading() {
            Swal.close();
        },
        FiltrarTipologias(id_sistema) {
            this.registro.id_sistema = id_sistema;
            //Buscar el sistema y dentro del sistema buscar el array de sistemas_tipologias y llenar el array6 de tipologias
            let sistema = this.sistemas.find((s) => s.id == id_sistema);
            if (sistema) {
                this.tipologias = sistema.sistemas_tipologias;
            } else {
                this.tipologias = [];
            }
            this.$nextTick(() => {
                //Limpiar el select de tipologias
                if (this.tipoVista != "ver") {
                    $("#sel_tipologia").val("0").trigger("change");
                }
                //Destruir del select2 de tipologias y volverlo a inicializar
                $("#sel_tipologia").select2("destroy");
                $("#sel_tipologia").select2({
                    dropdownParent: $("#modal-importar"),
                });
            });
        },
        BuscarPreciosTipologias() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.precios_tipologias = this.precios_tipologiasold;
                this.InicializarTabla("tabla-precios-tipologias");
                return false;
            }
            if (this.precios_tipologiasold.length == 0) {
                this.precios_tipologiasold = this.precios_tipologias;
            }
            let personas = this.precios_tipologiasold;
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
            this.precios_tipologias = personasFiltradas;
            this.InicializarTabla("tabla-precios-tipologias");
        },
        HabilitarEdicion() {
            this.tipoVista = "editar";
        },
        initSelect2() {
            $(".select2").select2({
                dropdownParent: $("#modal-importar"),
            });
        },
        HideCargando() {
            $("#layout-wrapper").css("display", "");
            $("#cargando-skala").css("display", "none");
        },
        ActualizarPrecioTipologia() {
            let archivo = $("#file_archivo_precios_tipologias").val();
            let archivoPintura = $("#file_archivo_precios_tipologias_pintura").val();
            let esVacio = (valor) =>
                valor == "" || valor == null || valor == undefined;
            let mostrarAlerta = (mensaje) => {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: mensaje,
                });
            };
            if (esVacio(archivo) || esVacio(archivoPintura))
                return mostrarAlerta("Seleccione un archivo para importar.");
            let swalWithBootstrapButtons = Swal.mixin({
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
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: this.registro.id,
                            observaciones: this.registro.observaciones,
                            precio_referencia_pintura: this.registro.precio_referencia_pintura,
                        };
                        this.showLoading("Actualizando");

                        vue_global.ajax_archivo_doble_peticion(
                            "ActualizarPrecioTipologia",
                            "file_archivo_precios_tipologias",
                            "file_archivo_precios_tipologias_pintura",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer:
                                            respuesta.Tipo == "success"
                                                ? 1500
                                                : "",
                                    });
                                    this.hideLoading();
                                    if (respuesta.Tipo == "success") {
                                        $("#modal-importar").modal("hide");
                                        this.ListarPreciosTipologias();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        CambiarEstadoPrecioTipologia(estado, title) {
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: `¿Está seguro que desea ${title} este registro?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: `Sí, ${title}!`,
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: this.registro.id,
                            estado: estado,
                        };
                        vue_global.ajax_peticion(
                            "CambiarEstadoPrecioTipologia",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer:
                                            respuesta.Tipo == "success"
                                                ? 1500
                                                : "",
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#modal-importar").modal("hide");
                                        this.ListarPreciosTipologias();
                                    }
                                },
                            ]
                        );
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
        ValidarTipologia(id_tipologia) {
            this.registro.id_tipologia = id_tipologia;

            // Si no hay tipología seleccionada (0 o vacío), no mostrar alerta
            if (!id_tipologia || id_tipologia == 0) {
                this.mostrarAlerta = false;
                return;
            }

            let encontrada = this.precios_tipologiasold.find((item) => {
                // Condición base: misma tipología, mismo sistema, estado activo
                let coincide =
                    item.id_tipologia == id_tipologia &&
                    item.id_sistema == this.registro.id_sistema &&
                    item.estado == 1;

                // Si estamos editando un registro, excluir el mismo
                if (this.registro.id && this.registro.id != "") {
                    return coincide && item.id != this.registro.id;
                }

                return coincide;
            });

            this.mostrarAlerta = !!encontrada;
        },

        BuscarFactorPrecioPintura(largo, alto) {
            let factorPrecioPintura = null;
            this.precios_tipologias_lines.forEach((item) => {
                if (item.largo == largo && item.alto == alto) {
                    factorPrecioPintura = item.factor_precio;
                }
            });
            this.factorPrecioPintura = factorPrecioPintura || 0.0;
        },
    },
    mounted() {
        this.ObtenerRolUsuario();
        this.HideCargando();
        this.ListarPreciosTipologias();
        this.ListarSistemas();
        this.initSelect2();
    },
});
