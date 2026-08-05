let vue_control_troquelado = new Vue({
    el: "#app",
    data: {
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            fecha: "",
            estado: "",
            id: "",
            adjuntos: [],
        },
        registroDetalleLine: {
            cantidad: "",
            id: "",
            estado_troquelado: "",
            ids_troquelador: [],
            nombre_troquelador: "",
        },
        control_troquelado: [],
        control_troqueladoold: [],
        operariosTroquelado: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicados_seleccionadas: [],
        obras: [],
        tipoUser: "",
        btnMostrar: "",
        accion: "",
        estadoActivo: "creado",
        todos_check_agrupado: false,
        mostrarFiltros: false,
        isMobile: false,
        todos_seleccionados: false,
        mostrarComponente: false,
        tipo: "",
        mostrarComponenteAdjuntos: false,
        buscarAdjuntos: false,
        mostrarComponenteNovedades: false,
    },
    methods: {
        CantidadNovedadesPendientesTroquelado(item) {
            return item.novedades_pendientes || 0;
        },
        OrdenarPorNovedadesPendientes(items) {
            return items.sort((a, b) => {
                const pendA = a.novedades_pendientes || 0;
                const pendB = b.novedades_pendientes || 0;
                if (pendB !== pendA) {
                    return pendB - pendA;
                }
                return parseInt(a.consecutivo || 0) - parseInt(b.consecutivo || 0);
            });
        },
        OrdenarOrdenesPorNovedadesPendientes(ordenes) {
            return ordenes.sort((a, b) => {
                const pendA = a.novedades_pendientes || 0;
                const pendB = b.novedades_pendientes || 0;
                if (pendA > 0 && pendB === 0) return -1;
                if (pendA === 0 && pendB > 0) return 1;
                if (pendB !== pendA) return pendB - pendA;
                return (a.orden_produccion || "").localeCompare(
                    b.orden_produccion || ""
                );
            });
        },
        ActualizarNovedadesPendientesTroquelado(cantidad) {
            // El componente genérico emite la cantidad de novedades pendientes
            // para mantener actualizado el badge de la orden en el listado.
            this.$set(this.registroDetalleLine, "novedades_pendientes", cantidad);

            const totalPendientes = this.ordenes_produccion_radicados.reduce(
                (sum, orden) => sum + (orden.novedades_pendientes || 0),
                0
            );

            const radicado = this.control_troqueladoold.find(
                (item) => item.id == this.registro.id
            );
            if (radicado) {
                this.$set(radicado, "novedades_pendientes", totalPendientes);
            }

            if (this.estadoActivo === "novedades_pendientes") {
                this.CambiarNav("novedades_pendientes");
                this.OrdenarOrdenesPorNovedadesPendientes(
                    this.ordenes_produccion_radicados
                );
            }
        },
        AbrirOffcanvasNovedadesTroquelado(item) {
            // Abre el offcanvas de novedades. El componente genérico
            // comp-novedades-ordenes carga las novedades de la orden desde el
            // backend usando el proceso = '2' (Troquelado).
            this.mostrarComponenteNovedades = false;
            this.registroDetalleLine = item;
            this.$nextTick(() => {
                this.mostrarComponenteNovedades = true;
                $("#canvasNovedadesTroquelado").offcanvas("show");
            });
        },
        esDispositivoMovil() {
            const isMobile =
                /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
                    navigator.userAgent
                );
            this.isMobile = isMobile;
            if (this.isMobile) {
                const pageContent = document.querySelector(".page-content");
                if (pageContent) {
                    pageContent.style.paddingLeft = "1px";
                    pageContent.style.paddingRight = "1px";
                    pageContent.style.paddingTop = "80px";
                }
            }
        },
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                },
            ]);
        },
        ListarControlTroquelado() {
            this.control_troquelado = [];
            this.control_troqueladoold = [];
            vue_global.ajax_peticion("ListarControlTroquelado", null, [
                (respuesta) => {
                    this.control_troquelado = respuesta.control_troquelado;
                    this.control_troqueladoold = respuesta.control_troquelado;
                    this.operariosTroquelado = respuesta.operariosTroquelado;
                    this.$nextTick(() => {
                        this.CambiarNav(this.estadoActivo);
                        this.AbrirDetalleDesdeNotificacion();
                    });
                },
            ]);
        },
        AbrirDetalleDesdeNotificacion() {
            // Si se llegó desde una notificación, abre el detalle del radicado.
            const idCompartido = window.localStorage.getItem("idCompartido");
            if (idCompartido === null) {
                return;
            }
            window.localStorage.removeItem("idCompartido");
            this.CambiarNav("todos");
            this.$nextTick(() => {
                this.MostrarControlTroquelado(
                    idCompartido,
                    this.isMobile ? "movil" : "pc"
                );
            });
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_troquelado = [];
            this.todos_check_agrupado = false;

            // Validar que control_troqueladoold existe y es un array
            if (!Array.isArray(this.control_troqueladoold)) {
                console.warn(
                    "control_troqueladoold no está definido o no es un array"
                );
                this.control_troqueladoold = []; // prevenir errores
            }

            switch (this.estadoActivo) {
                case "en_proceso":
                    this.control_troquelado = this.control_troqueladoold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    this.control_troquelado = this.control_troqueladoold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    this.control_troquelado = this.control_troqueladoold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "devolucion":
                    this.control_troquelado = this.control_troqueladoold.filter(
                        (item) => item.estado == 4
                    );
                    break;
                case "todos":
                    this.control_troquelado =
                        this.control_troqueladoold.slice();
                    break;
                case "novedades_pendientes":
                    this.control_troquelado = this.control_troqueladoold.filter(
                        (item) => (item.novedades_pendientes || 0) > 0
                    );
                    break;
            }

            if (this.estadoActivo === "novedades_pendientes") {
                this.OrdenarPorNovedadesPendientes(this.control_troquelado);
            } else {
                // Ordenar por consecutivo numérico
                this.control_troquelado.sort((a, b) => {
                    return parseInt(a.consecutivo) - parseInt(b.consecutivo);
                });
            }
        },

        Volver(tipo) {
            this.btnMostrar = "";
            if (tipo == "movil") {
                $("#listado-control-troquelado-movil").css("display", "");
                $("#listado-control-troquelado-lines-movil").css(
                    "display",
                    "none"
                );
            } else {
                $("#listado-control-troquelado").css("display", "");
                $("#listado-control-troquelado-lines").css("display", "none");
            }
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
        },
        FiltrarOrdenesTroquelado() {
            let id_obra = $("#sel_obra").val();
            let consecutivo_radicado =
                $("#txt_cod_rad_filtro").val()?.toLowerCase() || "";
            let consecutivo_control =
                $("#txt_consecutivo_filtro").val()?.toString().toLowerCase() ||
                "";
            this.estadoActivo = "todos";
            if (
                (id_obra && id_obra != "todos") ||
                consecutivo_radicado != "" ||
                consecutivo_control != ""
            ) {
                this.control_troquelado = this.control_troqueladoold.filter(
                    (item) => {
                        let cumpleObra =
                            id_obra && id_obra != "todos"
                                ? item.id_obra == id_obra
                                : true;
                        let cumpleConsecutivo =
                            consecutivo_radicado != ""
                                ? (item.consecutivo_radicado || "")
                                      .toLowerCase()
                                      .includes(consecutivo_radicado)
                                : true;
                        let cumpleConsecutivoControl =
                            consecutivo_control != ""
                                ? (
                                      item.consecutivo?.toString().toLowerCase() ||
                                      ""
                                  ).includes(consecutivo_control)
                                : true;

                        return (
                            cumpleObra &&
                            cumpleConsecutivo &&
                            cumpleConsecutivoControl
                        );
                    }
                );
            } else {
                this.control_troquelado = this.control_troqueladoold.slice();
            }

            // Ordenar por consecutivo numérico
            this.control_troquelado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });
        },

        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        SeleccionarOrden() {
            // Filtrar solo los que tienen habilitadoTroquelado igual a 2
            const ordenesFiltradas = this.ordenes_produccion_radicados.filter(
                (item) =>
                    item.habilitadoTroquelado && item.estado_troquelado != 2
            );
            // Verificar si todos los filtrados están seleccionados
            const todosSeleccionados =
                ordenesFiltradas.length > 0 &&
                ordenesFiltradas.every((item) => item.seleccionado);
            this.todos_seleccionados = todosSeleccionados;
        },
        SeleccionarTodos() {
            this.$nextTick(() => {
                for (const item of this.ordenes_produccion_radicados) {
                    item.seleccionado =
                        item.habilitadoTroquelado &&
                        item.estado_troquelado != 2 &&
                        item.actividad != 0
                            ? this.todos_seleccionados
                            : false;
                }
            });
        },
        ListarDatosInicialesControlTroquelado() {
            vue_global.ajax_peticion(
                "ListarOrdenesProduccionRadicadosFiltro",
                null,
                [
                    (respuesta) => {
                        // Dejar solo obras únicas para el filtro (la consulta trae un registro por radicado)
                        const obrasVistas = new Set();
                        this.obras = (respuesta.obras || [])
                            .filter((obra) => {
                                if (obrasVistas.has(obra.id_obra)) {
                                    return false;
                                }
                                obrasVistas.add(obra.id_obra);
                                return true;
                            })
                            .sort((a, b) =>
                                (a.nombre_obra || "").localeCompare(
                                    b.nombre_obra || ""
                                )
                            );
                    },
                ]
            );
        },
        MostrarControlTroquelado(id, tipo) {
            let registro = {
                id: id,
            };
            //buscar en this.control_troquelado y llenar this.registro con un find o filter
            this.registro = this.control_troquelado.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            vue_global.ajax_peticion("MostrarControlTroquelado", registro, [
                (respuesta) => {
                    this.todos_seleccionados = false;
                    this.btnMostrar = "Ver";
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;

                    if (this.estadoActivo === "novedades_pendientes") {
                        this.OrdenarOrdenesPorNovedadesPendientes(
                            this.ordenes_produccion_radicados
                        );
                    }

                    //mostrar el div con el detalle
                    this.$nextTick(() => {
                        for (const orden of this.ordenes_produccion_radicados) {
                            if (orden.estado_troquelado != 2) {
                                $("#sel_troquelador" + orden.id)
                                    .val(orden.ids_troquelador)
                                    .trigger("change");
                            }
                        }
                        if (tipo == "movil") {
                            $("#listado-control-troquelado-movil").css(
                                "display",
                                "none"
                            );
                            $("#listado-control-troquelado-lines-movil").css(
                                "display",
                                ""
                            );
                            $(".select2Troquelado").select2({
                                dropdownParent: $(
                                    "#listado-control-troquelado-lines-movil"
                                ),
                            });
                        } else {
                            $("#listado-control-troquelado").css(
                                "display",
                                "none"
                            );
                            $("#listado-control-troquelado-lines").css(
                                "display",
                                ""
                            );
                            $(".select2Troquelado").select2({
                                dropdownParent: $(
                                    "#listado-control-troquelado-lines"
                                ),
                            });
                        }
                    });
                },
            ]);
        },
        ObtenerDatosXTroquelador(id_orden, ids_troquelador) {
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;

            let idsArray = ids_troquelador
                .map((id) => parseInt(id))
                .filter(Boolean);
            let idsAnteriores = Array.isArray(orden.ids_troquelador)
                ? orden.ids_troquelador
                : [];

            let nuevos = [...idsArray].sort().join(",");
            let anteriores = [...idsAnteriores].sort().join(",");

            orden.ids_troquelador = idsArray;

            let nombres = this.operariosTroquelado
                .filter((troquelador) => idsArray.includes(troquelador.id))
                .map((troquelador) => troquelador.name);

            orden.nombre_troquelador = nombres.join(" - ");

            if (
                (nuevos != anteriores && idsArray.length > 0) ||
                (anteriores.length > 0 && idsArray.length == 0)
            ) {
                //     this.GuardarTroqueladorControlTroquelado(idsArray, id_orden);
                orden.nuevos_troquelador = true;
            }
        },
        GuardarTroqueladorControlTroquelado(ids_troquelador, id_orden) {
            let registro = {
                ids_troquelador: ids_troquelador,
                id_orden: id_orden,
            };
            vue_global.ajax_peticion(
                "GuardarTroqueladorControlTroquelado",
                registro,
                [
                    (respuesta) => {
                        this.CambiarNav("en_proceso");
                    },
                ]
            );
        },
        AbrirModalAsignarTroquelador() {
            // 1. Filtrar solo los seleccionados
            this.ordenes_produccion_radicados_seleccionadas =
                this.ordenes_produccion_radicados.filter(
                    (item) => item.seleccionado
                );

            // 2. Asegurar que ids_troquelador sea array (por si acaso)
            this.ordenes_produccion_radicados_seleccionadas.sort((a, b) => {
                let aLength = Array.isArray(a.ids_troquelador)
                    ? a.ids_troquelador.length
                    : 0;
                let bLength = Array.isArray(b.ids_troquelador)
                    ? b.ids_troquelador.length
                    : 0;
                return bLength - aLength; // Descendente
            });

            $("#sel_asignar_troquelador").val("").trigger("change");

            // 3. Mostrar el modal y aplicar select2
            this.$nextTick(() => {
                $("#sel_asignar_troquelador").select2({
                    dropdownParent: $("#modalAsignarTroquelador"),
                });
                $("#modalAsignarTroquelador").modal("show");
            });
        },
        AsignarTroqueladorMultiple() {
            let ids_troquelador = $("#sel_asignar_troquelador").val();
            if (ids_troquelador.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un troquelador",
                });
                return false;
            }
            //mostrar alerta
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
                    text: "¿Está seguro de asignar el troquelador/es?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, asignar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        //array con los ids_ordenes
                        let ids_ordenes =
                            this.ordenes_produccion_radicados_seleccionadas.map(
                                (item) => item.id
                            );
                        let registro = {
                            ids_troquelador: ids_troquelador,
                            ids_ordenes: ids_ordenes,
                        };
                        vue_global.ajax_peticion(
                            "AsignarTroqueladorMultiple",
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
                                        //tomar las ordenes seleccionar buscarlar en ordenes_produccion_radicados y asignarle los ids_cortador
                                        for (const id of ids_ordenes) {
                                            $("#sel_troquelador" + id)
                                                .val(ids_troquelador)
                                                .trigger("change");
                                            let orden =
                                                this.ordenes_produccion_radicados.find(
                                                    (orden) => orden.id == id
                                                );
                                            if (orden) {
                                                orden.estado_troquelado = 1;
                                                orden.nuevos_troquelador = false;
                                            }
                                        }
                                        //cerrar el modal
                                        $("#modalAsignarTroquelador").modal(
                                            "hide"
                                        );
                                        this.ordenes_produccion_radicados_seleccionadas =
                                            [];
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        AbrirOffcanvasTroquelado(item, accion, tipo) {
            this.mostrarComponente = false;
            this.registroDetalleLine = item;
            this.accion = "";
            this.$nextTick(() => {
                this.accion = accion;
                this.tipo = tipo;
                this.mostrarComponente = true;
                $("#canvasControlTroquelado").offcanvas("show");
            });
        },
        parseMotivosDevolucion(formularioCalidad) {
            let parsed = [];
            try {
                parsed =
                    typeof formularioCalidad === "string"
                        ? JSON.parse(formularioCalidad || "[]")
                        : formularioCalidad || [];
            } catch (error) {
                parsed = [];
            }
            if (!Array.isArray(parsed)) {
                return [];
            }
            return parsed.filter((item) => item.no == 1);
        },
        AbrirOffCanvasDevolucionTroquelado(orden) {
            this.mostrarComponente = false;
            let ordenCopia = { ...orden };
            ordenCopia.formulario_calidad = this.parseMotivosDevolucion(
                ordenCopia.formulario_calidad
            );

            this.registroDetalleLine = ordenCopia;
            this.accion = "";
            this.$nextTick(() => {
                this.tipo = "devolucion";
                this.mostrarComponente = true;
                $("#canvasControlTroquelado").offcanvas("show");
            });
        },
        ReenviarDevolucionesTroquelado() {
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
                    text: "¿Está seguro de gestionar la devolución de esta orden?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, gestionar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: this.registroDetalleLine.id,
                        };
                        vue_global.ajax_peticion(
                            "ReenviarDevolucionesTroquelado",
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
                                        this.ListarControlTroquelado();

                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    this.registroDetalleLine.id
                                            );
                                        if (orden) {
                                            orden.estado_troquelado = 2;
                                        }
                                        $("#canvasControlTroquelado").offcanvas(
                                            "hide"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        getClasRadicado() {
            //necesitoque busque en this.ordenes_produccion_radicados y me devuelva la clase
            //aegun las siguientes condiciones, si todos los estadoi_corte estan en 2, devolvera accordion-success,
            //pero si esta en null y o en 1 devolver warning
            let estado = this.ordenes_produccion_radicados.every(
                (item) => item.estado_troquelado == 2 || item.actividad == 0
            );
            if (estado) {
                return "accordion-success";
            }

            return "accordion-warning";
        },
        AsignarTroquelador(id_orden) {
            //validar que tenga ids_troquelador
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;
            let ids_troquelador = orden.ids_troquelador;
            if (ids_troquelador.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un troquelador",
                    timer: 1000,
                });
                return;
            }
            //mostrar alerta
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
                    text: "¿Está seguro de asignar troquelador/es?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, asignar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: id_orden,
                            ids_troquelador: ids_troquelador,
                        };
                        vue_global.ajax_peticion(
                            "AsignarTroquelador",
                            registro,
                            [
                                (respuesta) => {
                                    orden.estado_troquelado = 1;
                                    orden.nuevos_troquelador = false;
                                    console.log(orden);
                                    this.ListarControlTroquelado();
                                    this.CambiarNav("en_proceso");
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                },
                            ]
                        );
                    }
                });
        },
        completarConCeros(numero) {
            if (!numero) {
                return "000";
            } else {
                return numero.toString().padStart(3, "0");
            }
        },
        LimpiarRegistro() {
            this.registro = {
                nombre_obra: "",
                consecutivo_radicado: "",
                consecutivo: "",
                fecha: "",
                estado: "",
                id: "",
                adjuntos: [],
            };
        },
        AbrirOffCanvasAdjuntos(radicado, tipo) {
            this.buscarAdjuntos = tipo;
            this.mostrarComponenteAdjuntos = false;
            $("#txt_codigo_radicado").val("");
            this.LimpiarRegistro();
            if (!tipo) {
                this.registro = radicado;
                this.mostrarComponenteAdjuntos = true;
            }
            this.$nextTick(() => {
                $("#canvasAdjuntos").offcanvas("show");
                if (!tipo) {
                    this.$refs.listaAdjuntos.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
                }
            });
        },
        BuscarPlanosRadicado() {
            let consecutivo_radiado = $("#txt_codigo_radicado").val();
            if (!consecutivo_radiado || consecutivo_radiado == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, ingrese código radicado.",
                });
                return false;
            }
            let registro = {
                consecutivo_radiado: consecutivo_radiado,
                modulo: "control-troquelado",
            };
            this.mostrarComponenteAdjuntos = false;
            vue_global.ajax_peticion("BuscarPlanosRadicado", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.mostrarComponenteAdjuntos = true;
                        this.registro.adjuntos = respuesta.adjuntos || [];
                        this.$nextTick(() => {
                            this.$refs.listaAdjuntos.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
                        });
                    } else {
                        Swal.fire({
                            icon: respuesta.status,
                            title: respuesta.title,
                            text: respuesta.message,
                            timer: 2000,
                        });
                        this.registro.adjuntos = [];
                    }
                },
            ]);
        },
    },
    computed: {
        radicadosConNovedadesPendientes() {
            return this.control_troqueladoold.filter(
                (item) => (item.novedades_pendientes || 0) > 0
            ).length;
        },
        countSeleccionados() {
            return this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            ).length;
        },
        mostrarBtnAsignarTroquelador() {
            // Filtrar los seleccionados
            let seleccionados = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );

            if (seleccionados.length == 0) {
                return false; // No hay seleccionados, no mostramos nada
            }

            // Verificar si alguno tiene estado_troquelado == 2
            let algunoTieneEstadoTroquelado2 = seleccionados.some(
                (item) => item.estado_troquelado == 2
            );
            // Mostrar solo si todos tienen troquelado Y ninguno está en estado 2
            return !algunoTieneEstadoTroquelado2;
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarControlTroquelado();
        this.ObtenerRolUsuario();
        this.esDispositivoMovil();
        this.ListarDatosInicialesControlTroquelado();
        this.$nextTick(() => {
            $(".select2Filtro").select2({
                dropdownParent: $("#filtros"),
            });
        });
    },
});
