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
            tercero: "",
        },
        adjuntos_solicitudes: [],
        tipo_user: "",
        presupuestadores: [],
        clasificaciones_cotizaciones: [],
        estado_solicitud_cotizacion: '',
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
        ListarPresupuestadores() {
            this.presupuestadores = [];
            vue_global.ajax_peticion("ListarPresupuestadores", null, [
                (respuesta) => {
                    this.presupuestadores = respuesta.presupuestadores;
                },
            ]);
        },
        ListarClasificacionesCotizaciones() {
            this.clasificaciones_cotizaciones = [];
            vue_global.ajax_peticion("ListarClasificacionesCotizaciones", null, [
                (respuesta) => {
                    this.clasificaciones_cotizaciones = respuesta.clasificaciones_cotizaciones;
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
                    // $("#sel_lista_precio_ensamble").val(respuesta.solicitud.id_presupuestador).trigger("change");
                    $(".selectSolicitudesCotizaciones").select2({
                        dropdownParent: $("#modal_solicitud"),
                    });
                    this.tipo_user = respuesta.tipo_user;
                    this.estado_solicitud_cotizacion = respuesta.solicitud.estado_presupuesto;
                    this.adjuntos_solicitudes = respuesta.adjuntos;
                    this.registroSolicitud.obra = respuesta.solicitud.obra;
                    this.registroSolicitud.fecha_creacion = respuesta.solicitud.fecha_creacion;
                    this.registroSolicitud.presupuestador = respuesta.solicitud.presupuestador;
                    this.registroSolicitud.asesor = respuesta.solicitud.asesor;
                    this.registroSolicitud.tercero = respuesta.solicitud.tercero;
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
        BuscarSolicitud() {
            let dato = $("#txt_busqueda_solicitud").val().toLowerCase();
            if (dato == "") {
                this.solicitudes_cotizaciones = this.solicitudes_cotizacionesold;
                this.IniciarTabla("tabla_solicitudes_cotizaciones");
                return false;
            }
            if (this.solicitudes_cotizacionesold.length == 0) {
                this.solicitudes_cotizacionesold = this.solicitudes_cotizaciones;
            }
            let personas = this.solicitudes_cotizacionesold;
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
            this.solicitudes_cotizaciones = personasFiltradas;
            this.IniciarTabla("tabla_solicitudes_cotizaciones");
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
        AsignarPresupuestador(){
            const id_presupuestador = $('#sel_presupuestador').val();
            let registro = {
                id: this.registroSolicitud.id,
                id_presupuestador: id_presupuestador,
            };
            vue_global.ajax_peticion("AsignarPresupuestador", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                        this.Listar();
                        $("#modal_solicitud").modal("hide"); //Abre modal
                    }
                },
            ]);
        },
        FiltrarSolicitudesEstado(id_clasificacion) {
            // const id_clasificacion_cotizacion = $('#sel_search_estado_table').val();
            const id_clasificacion_cotizacion = id_clasificacion;
            if (id_clasificacion_cotizacion == 0) {
                this.solicitudes_cotizaciones = [...this.solicitudes_cotizacionesold];
            } else {
                this.solicitudes_cotizaciones = this.solicitudes_cotizacionesold.filter(solicitud => solicitud.estado_presupuesto == id_clasificacion);
            }
            if ($.fn.dataTable.isDataTable("#tabla_solicitudes_cotizaciones")) {
                let table = $("#tabla_solicitudes_cotizaciones").DataTable();
                table.destroy();
            }
            this.IniciarTabla("tabla_solicitudes_cotizaciones");
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        $(".selectSolicitudes").select2({
            dropdownParent: $("#div_main"),
        });
        // this.ListarSistemasCategorias();
        // this.ListarListasPrecios();
        this.Listar();
        this.ListarPresupuestadores();
        this.ListarClasificacionesCotizaciones();
        // vue_global.numeralFormatting("#txt_grosor_maximo");
    },
});
