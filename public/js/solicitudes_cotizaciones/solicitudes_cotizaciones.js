var vue_solicitudes_cotizaciones = new Vue({
    el: "#app",
    data: {
        solicitudes_cotizaciones: [],
        solicitudes_cotizacionesold: [],
        registroSolicitud: {
            obra: "",
            fecha_creacion: "",
            presupuestador: "",
            asesor: "",
            empresa: "",
        },
        adjuntos_solicitudes: [],
        tipo_user: [],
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
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        Listar() {
            if ($.fn.dataTable.isDataTable("#tabla_solicitudes_cotizaciones")) {
                let table = $("#tabla_solicitudes_cotizaciones").DataTable();
                table.destroy();
            }
            this.solicitudes_cotizaciones = [];
            vue_global.ajax_peticion("ListarSolicitudesCotizaciones", null, [
                (respuesta) => {
                    this.solicitudes_cotizaciones = respuesta.solicitudes_cotizaciones;
                    this.solicitudes_cotizacionesold = respuesta.solicitudes_cotizaciones;
                    this.IniciarTabla("tabla_solicitudes_cotizaciones");
                },
            ]);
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
        MostrarSolicitud(id, tipo) {
            this.registroSolicitud.id = id;
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarSolicitud", registro, [
                (respuesta) => {
                    $("#sel_lista_precio_ensamble").val(respuesta.solicitud.id_presupuestador).trigger("change");
                    this.tipo_user = respuesta.tipo_user;
                    this.adjuntos_solicitudes = respuesta.adjuntos_solicitudes;
                    this.registroSolicitud.obra = respuesta.solicitud.obra;
                    this.registroSolicitud.fecha_creacion = respuesta.solicitud.fecha_creacion;
                    this.registroSolicitud.presupuestador = respuesta.solicitud.presupuestador;
                    this.registroSolicitud.asesor = respuesta.solicitud.asesor;
                    this.registroSolicitud.empresa = respuesta.solicitud.tercero;
                    // this.editarAdjunto = false;
                    if (tipo == "ver") {
                        this.btnMostrar = "ver";
                    } else {
                        this.btnMostrar = "editar";
                    }
                    $("#modal_solicitud").modal("show"); //Abre modal
                },
            ]);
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
        FormatNumber(num) {
            if (num === null || num === undefined || isNaN(num)) return "";
            // Asegurarnos de trabajar con número
            const n = typeof num === "string" ? parseFloat(num) : num;
            // 'es-ES' usa punto como miles y coma como decimal,
            // y solo muestra decimales si los hay
            return n.toLocaleString("es-ES");
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        $(".selectSolicitudesCotizaciones").select2({
            dropdownParent: $("#modal_sistemas"),
        });
        // this.ListarSistemasCategorias();
        // this.ListarListasPrecios();
        this.Listar();
        // vue_global.numeralFormatting("#txt_grosor_maximo");
    },
});
