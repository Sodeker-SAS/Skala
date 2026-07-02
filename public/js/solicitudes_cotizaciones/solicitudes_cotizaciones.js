var vue_solicitudes_cotizaciones = new Vue({
    el: "#app",
    data: {
        solicitudes_cotizaciones: [],
        solicitudes_cotizacionesold: [],
        registroSolicitud: {
            codigo: "",
            codigo_cotizacion: "",
            obra: "",
            fecha_creacion: "",
            presupuestador: "",
            asesor: "",
            tercero: "",
            estado: 0,
            estado_presupuesto: 0,
            hasCodigoCotizacion: false,
        },
        adjuntos: [],
        adjuntos_solicitudes: [],
        adjuntos_cotizaciones: [],
        tipo_user: "",
        presupuestadores: [],
        clasificaciones_cotizaciones: [],
        estado_solicitud_cotizacion: '',
        vista: 'lista', // Formato de visualización: 'lista' | 'kanban'
        },
    methods: {
        CambiarVista(vista) {
            this.vista = vista;
        },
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
        MostrarSolicitudModal(id, tipo) {
            this.registroSolicitud = {
                codigo: "",
                codigo_cotizacion: "",
                obra: "",
                fecha_creacion: "",
                presupuestador: "",
                asesor: "",
                tercero: "",
                estado: 0,
                estado_presupuesto: 0,
                cotizacion_asociada: null,
            };
            $('#adjunto_cotizacion' + id).val('');
            this.adjuntos = [];
            this.adjuntos_solicitudes = [];
            this.adjuntos_cotizaciones = [];
            this.MostrarSolicitud(id, tipo);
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
            this.adjuntos = [];
            this.adjuntos_solicitudes = [];
            this.adjuntos_cotizaciones = [];
            this.registroSolicitud.id = id;
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarSolicitud", registro, [
                (respuesta) => {
                    this.tipo_user = respuesta.tipo_user;
                    this.estado_solicitud_cotizacion = respuesta.solicitud.estado_presupuesto;
                    this.adjuntos = respuesta.adjuntos;
                    this.registroSolicitud.obra = respuesta.solicitud.obra;
                    this.registroSolicitud.id_tercero = respuesta.solicitud.id_tercero;
                    this.registroSolicitud.id_obra = respuesta.solicitud.id_obra;
                    this.registroSolicitud.fecha_creacion = this.formatoFechaTimestamp(respuesta.solicitud.created_at);
                    this.registroSolicitud.presupuestador = respuesta.solicitud.presupuestador ? respuesta.solicitud.presupuestador : null;
                    this.registroSolicitud.asesor = respuesta.solicitud.nombre_creador;
                    this.registroSolicitud.tercero = respuesta.solicitud.tercero;
                    this.registroSolicitud.codigo = respuesta.solicitud.codigo;
                    this.registroSolicitud.codigo_cotizacion = respuesta.solicitud.codigo_cotizacion;
                    this.registroSolicitud.tipo_cotizacion = respuesta.solicitud.tipo_cotizacion;
                    this.registroSolicitud.estado = respuesta.solicitud.estado;
                    this.registroSolicitud.estado_presupuesto = respuesta.solicitud.estado_presupuesto;
                    this.$set(this.registroSolicitud, 'cotizacion_asociada', respuesta.cotizacion_asociada || null);
                    for (const adjunto of this.adjuntos) {
                        if (adjunto.tipo == 1) {
                            this.adjuntos_solicitudes = [...this.adjuntos_solicitudes, adjunto];
                        } else if (adjunto.tipo == 2) {
                            this.adjuntos_cotizaciones = [...this.adjuntos_cotizaciones, adjunto];
                        }
                    }
                    // Debug para verificar el valor
                    console.log("Presupuestador asignado:", this.registroSolicitud.presupuestador);
                    // this.editarAdjunto = false;
                    if (tipo == "ver") {
                        this.btnMostrar = "ver";
                    } else {
                        this.btnMostrar = "editar";
                    }
                    $("#modal_solicitud").modal("show"); //Abre modal
                    // Inicializar select2 después de que Vue actualice el DOM
                    this.$nextTick(() => {
                        $("#input_codigo_cotizacion").val(this.registroSolicitud.codigo_cotizacion);
                        if ($("#sel_presupuestador").length > 0) {
                            $("#sel_presupuestador").select2({
                                dropdownParent: $("#modal_solicitud"),
                            });
                        }
                        this.initSelect2();
                    });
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
            if ($('#sel_presupuestador').val() == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un presupuestador para asignar",
                    timer: 1500,
                });
                return false;
            }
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
                        const presupuestador = respuesta.presupuestador;
                        const solicitudCotizacion = respuesta.solicitud;
                        this.EnviarCorreoPresupuestador(presupuestador, solicitudCotizacion);
                        this.Listar();
                        this.MostrarSolicitud(this.registroSolicitud.id, 'ver');
                        // $("#modal_solicitud").modal("hide"); //Abre modal
                    }
                },
            ]);
        },
        FiltrarSolicitudesEstado(estado) {
            // Asegurarse de tener copia original
            if (!this.solicitudes_cotizacionesold || this.solicitudes_cotizacionesold.length === 0) {
                this.solicitudes_cotizacionesold = this.solicitudes_cotizaciones;
            }

            // Mostrar todas si viene "todos" o 0
            if (estado == "todos") {
                this.solicitudes_cotizaciones = [...this.solicitudes_cotizacionesold];
            } else {
                // Filtrar por el campo 'estado' de cada solicitud
                const estadoStr = estado.toString();
                this.solicitudes_cotizaciones = this.solicitudes_cotizacionesold.filter(solicitud => {
                    return solicitud.estado != null && solicitud.estado.toString() == estadoStr;
                });
            }

            // Reiniciar DataTable
            if ($.fn.dataTable.isDataTable("#tabla_solicitudes_cotizaciones")) {
                let table = $("#tabla_solicitudes_cotizaciones").DataTable();
                table.destroy();
            }
            this.IniciarTabla("tabla_solicitudes_cotizaciones");
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },

        formatoFechaTimestamp(fecha) {
            return vue_global.formatoFechaTimestamp(fecha);
        },
        initSelect2() {
            setTimeout(() => {
                $(".selectSolicitudes").select2({
                    dropdownParent: $("#modal_solicitud"),
                });
            }, 2000);
        },
        EditarEstado() {
            const estados = {
                '1': 'En presupuesto',
                '2': 'Esperando Precio Proveedor',
                '3': 'Esperando Valoración Ingeniería',
                '4': 'Esperando Respuesta Asesor',
                '5': 'Finalizado'
            };

            // Crear opciones HTML
            let optionsHtml = '';
            for (let key in estados) {
                const selected = (this.registroSolicitud.estado_presupuesto == key || this.registroSolicitud.estado == key) ? 'selected' : '';
                optionsHtml += `<option value="${key}" ${selected}>${estados[key]}</option>`;
            }

            Swal.fire({
                title: 'Cambiar Actividad',
                html: `
                    <select id="swal_estado" class="form-control">
                        ${optionsHtml}
                    </select>
                `,
                showCancelButton: true,
                confirmButtonText: 'Guardar',
                cancelButtonText: 'Cancelar',
                preConfirm: () => {
                    const estado = document.getElementById('swal_estado').value;
                    return estado;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    this.ActualizarEstado(result.value);
                }
            });
        },
        ActualizarEstado(nuevo_estado) {
            let registro = {
                id: this.registroSolicitud.id,
                estado_presupuesto: nuevo_estado,
            };
            vue_global.ajax_peticion("ActualizarEstadoSolicitud", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        this.Listar();
                        this.MostrarSolicitud(this.registroSolicitud.id, 'ver');
                    }
                },
            ]);
        },
        EnviarCorreoPresupuestador(presupuestador, solicitudCotizacion) {
            const asunto = `Cotización Asignada - ${solicitudCotizacion.codigo}`;
            const destinatariosArray = [presupuestador.email];
            const cuerpoMensaje = `Estimado/a ${presupuestador.name},
                                    <br><br>
                                        Se le ha asignado una nueva solicitud de cotización en Skala.
                                        Puede acceder a los detalles de la solicitud y gestionarla a través del siguiente botón:
                                    <br><br>`;
            // const urlBase = window.location.origin;
            // const enlace = `${urlBase}/${ruta}?id=${this.registroSeguimiento.idRegistro}`;
            const enlace = `https://skala.sodeker.com/solicitudes-cotizaciones`;

            const cuerpoBoton = `
                <div style="text-align: center; margin: 20px 0;">
                    <a href="${enlace}"
                    style="background-color: #3577f1; color: white; padding: 12px 24px; text-decoration: none;
                            border-radius: 6px; display: inline-block; font-weight: bold;">
                        Ir a Skala
                    </a>
                </div>
            `;

            const cuerpoMensajeConBoton = `
            <p>${cuerpoMensaje}</p>
            ${cuerpoBoton}
            `;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                cuerpoMensajeConBoton
            );
        },
        SubirAdjuntoCotizacion() {
            let fileInput = 'adjunto_cotizacion' + this.registroSolicitud.id; // Obtén el input de archivos
            console.log('File', fileInput);
            vue_global.ajax_archivos_multiples_peticion(
                "SubirAdjuntoCotizacion", // URL para la petición
                fileInput, // Pasa el ID del input de archivos
                { id_solicitud: this.registroSolicitud.id }, // Los datos del registro que necesitas enviar
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                            });
                            // this.Listar();
                            this.MostrarSolicitud(this.registroSolicitud.id, 'ver');
                        } else {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                            });
                        }
                    },
                ]
            );
        },
        AbrirCrearCotizacion() {
            const params = new URLSearchParams({
                crear: 1,
                id_tercero: this.registroSolicitud.id_tercero || '',
                id_obra: this.registroSolicitud.id_obra || '',
                id_solicitud: this.registroSolicitud.id || '',
            });
            window.open('/cotizaciones?' + params.toString(), '_blank');
        },
        GuardarCodigoCotizacion() {
            let registro = {
                id: this.registroSolicitud.id,
                codigo_cotizacion: this.registroSolicitud.codigo_cotizacion,
            };
            vue_global.ajax_peticion("GuardarCodigoCotizacion", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        this.Listar();
                        this.MostrarSolicitud(this.registroSolicitud.id, 'ver');
                    }
                },
            ]);
        },
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.initSelect2();
        // this.ListarSistemasCategorias();
        // this.ListarListasPrecios();
        this.Listar();
        this.ListarPresupuestadores();
        this.ListarClasificacionesCotizaciones();
        // vue_global.numeralFormatting("#txt_grosor_maximo");
    },
});