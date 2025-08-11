var vue_sistemas = new Vue({
    el: "#app",
    data: {
        sistemas: [],
        sistemasold: [],
        adjuntos_sistemas: [],
        tipologias: [],
        sistemas_categorias: [],
        // precios_instalaciones: [],
        precios_instalaciones_ensamble: [],
        precios_instalaciones_instalacion: [],
        precios_instalaciones_lines_ensamble: [],
        precios_instalaciones_lines_instalacion: [],
        registroSistemas: {
            id: "",
            descripcion: "",
            estado: 0,
            tipologias: [],
        },
        btnMostrar: "",
        editarAdjunto: false,
    },
    methods: {
        vaciarCampos() {
            this.registroSistemas.id = "";
            this.registroSistemas.descripcion = "";
            // this.registroSistemas.estado = 0
            $("#sel_lista_precio_ensamble").val(0).trigger("change");
            $("#sel_lista_precio_instalacion").val(0).trigger("change");
            $("#sel_item_ensamble").val(0).trigger("change");
            $("#sel_item_instalacion").val(0).trigger("change");
            $("#sel_sistema_categoria").val(0).trigger("change");
            $(".accion").prop("disabled", false);
            $("#archivo_sistemas").val("");
            $("#txt_grosor_maximo").val("");
            const nuevoId = this.generarIdUnico();
            this.registroSistemas.tipologias = [
                {
                    id: nuevoId,
                    descripcion: "",
                    guardar: false,
                },
            ];
        },
        Nuevo() {
            console.log("Abrir Modal");
            this.btnMostrar = "nuevo";
            this.vaciarCampos();
            $("#modal_sistemas").modal("show");
            this.editarAdjunto = true;
        },
        generarIdUnico() {
            let contador = 1;
            let nuevoId;
            const idsExistentes = this.registroSistemas.tipologias.map(
                (e) => e.id
            );
            do {
                nuevoId = `${contador}E`;
                contador++;
            } while (idsExistentes.includes(nuevoId));
            return nuevoId;
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        Listar() {
            if ($.fn.dataTable.isDataTable("#tabla_sistemas")) {
                let table = $("#tabla_sistemas").DataTable();
                table.destroy();
            }
            this.sistemas = [];
            vue_global.ajax_peticion("ListarSistema", null, [
                (respuesta) => {
                    this.sistemas = respuesta.sistemas;
                    this.sistemasold = respuesta.sistemas;
                    this.IniciarTabla("tabla_sistemas");
                },
            ]);
        },
        ListarListasPrecios() {
            this.precios_instalaciones_ensamble = [];
            this.precios_instalaciones_instalacion = [];
            vue_global.ajax_peticion("ListarListasPreciosSistemas", null, [
                (respuesta) => {
                    this.precios_instalaciones_ensamble =
                        respuesta.precios_instalaciones.filter(
                            (lista_precio) => lista_precio.tipo == 1
                        );
                    this.precios_instalaciones_instalacion =
                        respuesta.precios_instalaciones.filter(
                            (lista_precio) => lista_precio.tipo == 2
                        );
                },
            ]);
        },
        FiltrarListaPrecioEnsamble(id_lista) {
            this.registroSistemas.id_lista_ensamble = id_lista;
            let precios_instalaciones_ensamble =
                this.precios_instalaciones_ensamble.find(
                    (pi) => pi.id == id_lista
                );
            if (precios_instalaciones_ensamble) {
                console.log("lines", precios_instalaciones_ensamble);
                this.precios_instalaciones_lines_ensamble =
                    precios_instalaciones_ensamble.precios_instalaciones_lines;
            } else {
                this.precios_instalaciones_lines_ensamble = [];
            }
            this.$nextTick(() => {
                //Limpiar el select de tipologias
                $("#sel_item_ensamble").val("0").trigger("change");
                //Destruir del select2 de tipologias y volverlo a inicializar
                $("#sel_item_ensamble").select2("destroy");
                $("#sel_item_ensamble").select2({
                    dropdownParent: $("#modal_sistemas"),
                });
            });
        },
        FiltrarListaPrecioInstalacion(id_lista) {
            this.registroSistemas.id_lista_instalacion = id_lista;
            let precios_instalaciones_instalacion =
                this.precios_instalaciones_instalacion.find(
                    (pi) => pi.id == id_lista
                );
            if (precios_instalaciones_instalacion) {
                this.precios_instalaciones_lines_instalacion =
                    precios_instalaciones_instalacion.precios_instalaciones_lines;
            } else {
                this.precios_instalaciones_lines_instalacion = [];
            }
            this.$nextTick(() => {
                //Limpiar el select de tipologias
                $("#sel_item_instalacion").val("0").trigger("change");
                //Destruir del select2 de tipologias y volverlo a inicializar
                $("#sel_item_instalacion").select2("destroy");
                $("#sel_item_instalacion").select2({
                    dropdownParent: $("#modal_sistemas"),
                });
            });
        },
        GuardarSistema() {
            let id_lista_ensamble = $("#sel_lista_precio_ensamble").val();
            let id_lista_instalacion = $("#sel_lista_precio_instalacion").val();
            let id_item_ensamble = $("#sel_item_ensamble").val();
            let id_item_instalacion = $("#sel_item_instalacion").val();
            let id_categoria = $("#sel_sistema_categoria").val();
            let grosor_maximo = $("#txt_grosor_maximo").val();
            if (this.registroSistemas.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Descripción",
                });
                return false;
            }
            if (!id_categoria || id_categoria == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Categoría",
                });
                return false;
            }
            if (!grosor_maximo) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Grosor Máximo",
                });
                return false;
            }
            if (id_lista_ensamble == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Lista Precio Ensamble",
                });
                return false;
            }
            if (id_item_ensamble == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Item Ensamble",
                });
                return false;
            }
            if (id_lista_instalacion == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Lista Precio Instalación",
                });
                return false;
            }
            if (id_item_instalacion == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Item Instalación",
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
                        let grosor_maximo_formateado = grosor_maximo
                            .toString()
                            .replace(/\./g, "")
                            .replace(/,/g, ".");
                        // let estado = this.registro.estado ? 1 : 0;
                        this.registroSistemas.tipologias.forEach((item) => {
                            const valor = $(`#descripcion-${item.id}`).val();
                            item.descripcion = valor;
                        });
                        let tipologias =
                            this.registroSistemas.tipologias.filter(
                                (tipologia) =>
                                    tipologia.descripcion &&
                                    tipologia.descripcion.trim() !== ""
                            );
                        let registro = {
                            // "id_lista_precio_instalacion": id_lista_instalacion,
                            // "id_lista_precio_ensamble": id_lista_ensamble,
                            id_item_instalacion: id_item_instalacion,
                            id_item_ensamble: id_item_ensamble,
                            descripcion: this.registroSistemas.descripcion,
                            tipologias: tipologias,
                            id_sistema_categoria: id_categoria,
                            grosor_maximo: grosor_maximo_formateado,
                            // "estado": estado,
                        };
                        vue_global.ajax_archivo_peticion(
                            "GuardarSistemas",
                            "archivo_sistemas",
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
                                        $("#modal_sistemas").modal("hide");
                                        this.vaciarCampos();
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ObtenerExtension(nombreArchivo) {
            const partes = nombreArchivo.split(".");
            if (partes.length > 1) {
                return partes.pop().toLowerCase(); // Devuelve la última parte, sin el punto
            }
            return ""; // No tiene extensión
        },
        MostrarArchivoSistema(rutaUrl, nombre) {
            let extension = this.ObtenerExtension(nombre);
            $("#modal_sistemas").modal("hide");
            vue_global.mostrar_archivo_frame_v2(rutaUrl, extension);
        },
        MostrarSistema(id, tipo) {
            this.registroSistemas.id = id;
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarSistemas", registro, [
                (respuesta) => {
                    this.registroSistemas.descripcion =
                        respuesta.sistema.descripcion;
                    $("#sel_lista_precio_ensamble")
                        .val(
                            respuesta.sistema.id_precios_instalaciones_ensamble
                        )
                        .trigger("change");
                    $("#sel_lista_precio_instalacion")
                        .val(
                            respuesta.sistema
                                .id_precios_instalaciones_instalacion
                        )
                        .trigger("change");
                    $("#sel_sistema_categoria")
                        .val(respuesta.sistema.id_sistema_categoria)
                        .trigger("change");
                    $("#txt_grosor_maximo").val(
                        vue_global.FormatearNumeroMostrar(
                            respuesta.sistema.grosor_maximo
                        )
                    );
                    this.adjuntos_sistemas = respuesta.adjuntos;
                    this.editarAdjunto = false;
                    this.registroSistemas.tipologias = [];
                    this.registroSistemas.tipologias = respuesta.tipologias;
                    this.$nextTick(() => {
                        this.registroSistemas.tipologias.forEach(
                            (tipologia) => {
                                $("#descripcion-" + tipologia.id).val(
                                    tipologia.descripcion
                                );
                            }
                        );
                        if (tipo == "ver") {
                            this.btnMostrar = "ver";
                            $(".accion").prop("disabled", true); //habilitar disable - no editar - disabl es no poder editar
                        } else {
                            this.btnMostrar = "editar";
                            $(".accion").prop("disabled", false);
                            if (this.registroSistemas.tipologias.length == 0) {
                                const nuevoId = this.generarIdUnico();
                                this.registroSistemas.tipologias = [
                                    {
                                        id: nuevoId,
                                        descripcion: "",
                                        guardar: false,
                                    },
                                ];
                            }
                        }
                        $("#sel_item_ensamble")
                            .val(respuesta.sistema.id_ensamble)
                            .trigger("change");
                        $("#sel_item_instalacion")
                            .val(respuesta.sistema.id_instalacion)
                            .trigger("change");
                        $("#modal_sistemas").modal("show"); //Abre modal
                    });
                },
            ]);
        },
        ActualizarSistema() {
            let id_lista_ensamble = $("#sel_lista_precio_ensamble").val();
            let id_lista_instalacion = $("#sel_lista_precio_instalacion").val();
            let id_item_ensamble = $("#sel_item_ensamble").val();
            let id_item_instalacion = $("#sel_item_instalacion").val();
            let id_categoria = $("#sel_sistema_categoria").val();
            let grosor_maximo = $("#txt_grosor_maximo").val();
            if (this.registroSistemas.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Descripción",
                });
                return false;
            }
            if (!id_categoria || id_categoria == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Categoría",
                });
                return false;
            }
            if (!grosor_maximo) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Grosor Máximo",
                });
                return false;
            }
            if (id_lista_ensamble == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Lista Precio Ensamble",
                });
                return false;
            }
            if (id_item_ensamble == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Item Ensamble",
                });
                return false;
            }
            if (id_lista_instalacion == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Lista Precio Instalación",
                });
                return false;
            }
            if (id_item_instalacion == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Item Instalación",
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
                        let grosor_maximo_formateado = grosor_maximo
                            .toString()
                            .replace(/\./g, "")
                            .replace(/,/g, ".");
                        this.registroSistemas.tipologias.forEach((item) => {
                            const valor = $(`#descripcion-${item.id}`).val();
                            item.descripcion = valor;
                        });
                        let tipologias =
                            this.registroSistemas.tipologias.filter(
                                (tipologia) =>
                                    tipologia.descripcion &&
                                    tipologia.descripcion.trim() !== ""
                            );
                        let registro = {
                            id: this.registroSistemas.id,
                            id_item_instalacion: id_item_instalacion,
                            id_item_ensamble: id_item_ensamble,
                            descripcion: this.registroSistemas.descripcion,
                            tipologias: tipologias,
                            id_sistema_categoria: id_categoria,
                            grosor_maximo: grosor_maximo_formateado,
                        };
                        vue_global.ajax_archivo_peticion(
                            "ActualizarSistemas",
                            "archivo_sistemas",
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
                                        $("#modal_sistemas").modal("hide"); //Cerrar modal
                                        this.vaciarCampos();
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        EliminarSistema(id, url_adjunto) {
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
                            url_adjunto: url_adjunto,
                        };
                        vue_global.ajax_peticion("EliminarSistemas", registro, [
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
                        ]);
                    }
                });
        },
        CerrarModal() {
            $("#exampleModal").modal("hide");
        },
        BuscarSistema() {
            let dato = $("#txt_busqueda_sistema").val().toLowerCase();
            if (dato == "") {
                this.sistemas = this.sistemasold;
                this.IniciarTabla("tabla_sistemas");
                return false;
            }
            if (this.sistemasold.length == 0) {
                this.sistemasold = this.sistemas;
            }
            let personas = this.sistemasold;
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
            this.sistemas = personasFiltradas;
            this.IniciarTabla("tabla_sistemas");
        },
        CambiarPdf() {
            this.editarAdjunto = true;
        },
        EliminarArchivoAdjunto(id, url_adjunto) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar este adjunto?",
                    text: "El adjunto se eliminará permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true, // Opcional: cambia el orden de los botones
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                            url_adjunto: url_adjunto,
                        };
                        vue_global.ajax_peticion(
                            "ELiminarAdjuntoSistemas",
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
                                        this.adjuntos_sistemas = [];
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        AgregarFila() {
            const nuevoId = this.generarIdUnico();
            this.registroSistemas.tipologias.push({
                id: nuevoId,
                descripcion: "",
                // guardar: false,
            });
        },
        // GuardarLineSistema(id) {
        //     const tipologia = this.registroSistemas.tipologias.find(e => e.id === id);
        //     let descripcion = $('#descripcion-' + id).val();
        //     if (descripcion == "") {
        //         Swal.fire({
        //             icon: "warning",
        //             title: "¡Alerta!",
        //             text: "Por favor, ingrese descripción de tipología"
        //         });
        //         return;
        //     }
        //     tipologia.descripcion = descripcion;
        //     // Marcar como guardado
        //     tipologia.guardar = true;
        //     // Deshabilitar inputs
        //     $('#descripcion-' + id).prop("disabled", true);
        // },
        // EditarLineSistema(id) {
        //     const tipologia = this.registroSistemas.tipologias.find(e => e.id === id);
        //     tipologia.guardar = false;
        //     // Habilitar campos para edición
        //     $('#descripcion-' + id).prop("disabled", false);
        // },
        EliminarFila(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar esta tipología?",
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
                    // Eliminar la fila con el id correspondiente
                        this.registroSistemas.tipologias =
                            this.registroSistemas.tipologias.filter(
                                (tipologia) => tipologia.id != id
                            );
                    }
                });
        },
        FormatNumber(num) {
            if (num === null || num === undefined || isNaN(num)) return "";
            // Asegurarnos de trabajar con número
            const n = typeof num === "string" ? parseFloat(num) : num;
            // 'es-ES' usa punto como miles y coma como decimal,
            // y solo muestra decimales si los hay
            return n.toLocaleString("es-ES");
        },
        ListarSistemasCategorias() {
            this.sistemas_categorias = [];
            vue_global.ajax_peticion("ListarSistemasCategorias", null, [
                (respuesta) => {
                    this.sistemas_categorias = respuesta.sistemas_categorias;
                },
            ]);
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        $(".selectSistemas").select2({
            dropdownParent: $("#modal_sistemas"),
        });
        this.ListarSistemasCategorias();
        this.ListarListasPrecios();
        this.Listar();
        vue_global.numeralFormatting("#txt_grosor_maximo");
    },
});
