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
        },
        btnMostrar: "",
        hoveredCell: { row: null, col: null },
    },
    methods: {
        AbrirModalImportar() {
            $("#modal-importar").modal("show");
            this.btnMostrar = "importar";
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
            };
            this.precios_tipologias_lines = [];
            $("#file_archivo_precios_tipologias").val("");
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
            // let { minimo_largo, maximo_largo, minimo_alto, maximo_alto } =
            //     this.registro;

            // // Convertir a enteros
            // minimo_largo = parseInt(minimo_largo);
            // maximo_largo = parseInt(maximo_largo);
            // minimo_alto = parseInt(minimo_alto);
            // maximo_alto = parseInt(maximo_alto);
            let id_tipologia = $("#sel_tipologia").val();
            let id_sistema = $("#sel_sistema").val();
            let archivo = $("#file_archivo_precios_tipologias").val();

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

            // let camposNumericos = [
            //     { nombre: "mínimo largo", valor: minimo_largo },
            //     { nombre: "máximo largo", valor: maximo_largo },
            //     { nombre: "mínimo alto", valor: minimo_alto },
            //     { nombre: "máximo alto", valor: maximo_alto },
            // ];

            // for (let campo of camposNumericos) {
            //     if (esVacio(campo.valor))
            //         return mostrarAlerta(`Ingrese el ${campo.nombre}.`);
            //     if (campo.valor < 0)
            //         return mostrarAlerta(
            //             `El ${campo.nombre} no puede ser menor a 0.`
            //         );
            // }

            // if (minimo_largo > maximo_largo)
            //     return mostrarAlerta(
            //         "El mínimo largo no puede ser mayor al máximo largo."
            //     );
            // if (minimo_alto > maximo_alto)
            //     return mostrarAlerta(
            //         "El mínimo alto no puede ser mayor al máximo alto."
            //     );

            // if (minimo_largo == maximo_largo)
            //     return mostrarAlerta(
            //         "El mínimo largo no puede ser igual al máximo largo."
            //     );
            // if (minimo_alto == maximo_alto)
            //     return mostrarAlerta(
            //         "El mínimo alto no puede ser igual al máximo alto."
            //     );

            if (esVacio(archivo))
                return mostrarAlerta("Seleccione un archivo para importar.");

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
                        };
                        this.showLoading();

                        vue_global.ajax_archivo_peticion(
                            "ImportarPreciosTipologias",
                            "file_archivo_precios_tipologias",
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
            let registro = {
                id: id,
            };
            this.btnMostrar = tipo;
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
        showLoading() {
            Swal.fire({
                title: "Importando",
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
                $("#sel_tipologia").val("0").trigger("change");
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
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.ListarPreciosTipologias();
        this.ListarSistemas();
        $(".select2").select2({
            dropdownParent: $("#modal-importar"),
        });
    },
});
