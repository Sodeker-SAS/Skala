let vue_control_vidrio = new Vue({
    el: "#app",
    data: {
        control_vidrio: [],
        idsSeleccionados: [],
        control_vidrioold: [],
        obras: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicadosold: [],
        ordenes_produccion_radicados_seleccionados: [],
        operariosVidrio: [],
        btnMostrar: "",
        tipoUser: "",
        isMobile: false,
        mostrarFiltros: false,
        estadoActivo: "creado",
        mostrarComponente: false,
        accion: "",
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            fecha: "",
            estado: "",
            id: "",
            adjuntos: [],
        },
        registroControl: {
            total_vidrio: "",
            cantidad: "",
            orden_produccion: "",
            id_orden: "",
            id: "",
            composicion: "",
            color: "",
            esp: "",
            cantidad: "",
            ancho: "",
            alto: "",
            dt: "",
            bp_a: "",
            bp_h: "",
            bp: "",
            ch: "",
            per: "",
            boq: "",
            orden_produccion: "",
            metros_cuadrados: "",
            despacho: "",
            fecha_entrega: "",
            codigo_barras: "",
            estado: "",
            nombres_responsables: "",
            ids_responsables: "",
            actividad: "",
        },
        mostrarComponenteAdjuntos: false,
        buscarAdjuntos: false,
        // Orden usada por los offcanvas de devolución y novedades
        registroDetalleLine: {},
        mostrarComponenteNovedades: false,
    },
    methods: {
        Volver(tipo) {
            this.btnMostrar = "";
            if (tipo == "movil") {
                $("#listado-control-vidrio-movil").css("display", "");
                $("#listado-control-vidrio-lines-movil").css("display", "none");
            } else {
                $("#listado-control-vidrio").css("display", "");
                $("#listado-control-vidrio-lines").css("display", "none");
            }
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_vidrio = [];

            // Validar que control_vidrioold existe y es un array
            if (!Array.isArray(this.control_vidrioold)) {
                console.warn(
                    "control_vidrioold no está definido o no es un array"
                );
                this.control_vidrioold = []; // prevenir errores
            }

            let filtrado = [];

            switch (this.estadoActivo) {
                case "en_proceso":
                    filtrado = this.control_vidrioold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    filtrado = this.control_vidrioold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    filtrado = this.control_vidrioold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "devolucion":
                    filtrado = this.control_vidrioold.filter(
                        (item) => item.estado == 4
                    );
                    break;
                case "novedades_pendientes":
                    filtrado = this.control_vidrioold.filter(
                        (item) => (item.novedades_pendientes || 0) > 0
                    );
                    break;
                case "todos":
                    filtrado = this.control_vidrioold.slice(); // copiar todo
                    break;
            }

            if (this.estadoActivo === "novedades_pendientes") {
                this.OrdenarPorNovedadesPendientes(filtrado);
            } else {
                // Ordenar por consecutivo numéricamente
                filtrado.sort((a, b) => {
                    return parseInt(a.consecutivo) - parseInt(b.consecutivo);
                });
            }

            this.control_vidrio = filtrado;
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
        AbrirOffCanvasDevolucionVidrio(orden) {
            // El offcanvas de devolución solo muestra los motivos y piezas
            // devueltas desde calidad (sin más información de la orden).
            let ordenCopia = { ...orden };
            ordenCopia.formulario_calidad = this.parseMotivosDevolucion(
                ordenCopia.formulario_calidad
            );
            this.registroDetalleLine = ordenCopia;
            this.$nextTick(() => {
                $("#canvasDevolucionVidrio").offcanvas("show");
            });
        },
        ReenviarDevolucionesVidrio() {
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
                            "ReenviarDevolucionesVidrio",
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
                                        this.ActualizarEstadoOrden(
                                            this.registroDetalleLine.id,
                                            2
                                        );
                                        $("#canvasDevolucionVidrio").offcanvas(
                                            "hide"
                                        );
                                        this.ListarControlVidrio();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        CantidadNovedadesPendientesVidrio(item) {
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
        ActualizarNovedadesPendientesVidrio(cantidad) {
            // El componente genérico emite la cantidad de novedades pendientes
            // para mantener actualizado el badge de la orden en el listado.
            this.$set(this.registroDetalleLine, "novedades_pendientes", cantidad);

            const ordenEnListado = this.ordenes_produccion_radicados.find(
                (item) => item.id == this.registroDetalleLine.id
            );
            if (ordenEnListado && ordenEnListado !== this.registroDetalleLine) {
                this.$set(ordenEnListado, "novedades_pendientes", cantidad);
            }

            const totalPendientes = this.ordenes_produccion_radicados.reduce(
                (sum, orden) => sum + (orden.novedades_pendientes || 0),
                0
            );

            const radicado = this.control_vidrioold.find(
                (item) => item.id == this.registro.id
            );
            if (radicado) {
                this.$set(radicado, "novedades_pendientes", totalPendientes);
            }

            if (this.estadoActivo === "novedades_pendientes") {
                this.CambiarNav("novedades_pendientes");
            }
        },
        AbrirOffcanvasNovedadesVidrio(item) {
            // Abre el offcanvas de novedades. El componente genérico
            // comp-novedades-ordenes carga las novedades de la orden desde el
            // backend usando el proceso = '7' (Vidrio).
            this.mostrarComponenteNovedades = false;
            this.registroDetalleLine = item;
            this.$nextTick(() => {
                this.mostrarComponenteNovedades = true;
                $("#canvasNovedadesVidrio").offcanvas("show");
            });
        },

        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
        },
        FiltrarOrdenesVidrio() {
            let id_obra = $("#sel_obra").val();
            let consecutivo_radicado =
                $("#txt_cod_rad_filtro").val()?.toLowerCase() || "";
            let consecutivo_control =
                $("#txt_consecutivo_filtro").val()?.toString().toLowerCase() ||
                "";
            this.estadoActivo = "todos";

            let resultado = [];

            if (
                (id_obra && id_obra != "todos") ||
                consecutivo_radicado != "" ||
                consecutivo_control != ""
            ) {
                resultado = this.control_vidrioold.filter((item) => {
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
                            ? (item.consecutivo?.toString().toLowerCase() || "")
                                  .includes(consecutivo_control)
                            : true;

                    return (
                        cumpleObra &&
                        cumpleConsecutivo &&
                        cumpleConsecutivoControl
                    );
                });
            } else {
                resultado = this.control_vidrioold.slice(); // copia completa
            }

            // Ordenar por consecutivo numéricamente
            resultado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_vidrio = resultado;
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        ListarDatosInicialesControlVidrio() {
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
        ListarControlVidrio() {
            this.control_vidrio = [];
            this.control_vidrioold = [];
            this.operariosVidrio = [];
            vue_global.ajax_peticion("ListarControlVidrio", null, [
                (respuesta) => {
                    this.control_vidrio = respuesta.control_vidrio;
                    this.control_vidrioold = respuesta.control_vidrio;
                    this.operariosVidrio = respuesta.operariosVidrio;
                    this.CambiarNav(this.estadoActivo);
                },
            ]);
        },
        MostrarControlVidrio(id, tipo) {
            let registro = {
                id: id,
            };
            console.log(this.control_vidrio);

            //buscar en this.control_vidrio y llenar this.registro con un find o filter
            this.registro = this.control_vidrio.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            vue_global.ajax_peticion("MostrarControlVidrio", registro, [
                (respuesta) => {
                    this.btnMostrar = "Ver";
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;
                    // Copia profunda para old
                    this.ordenes_produccion_radicadosold = JSON.parse(
                        JSON.stringify(respuesta.ordenes_produccion_radicados)
                    );
                    //mostrar el div con el detalle
                    this.$nextTick(() => {
                        if (tipo == "movil") {
                            $("#listado-control-vidrio-movil").css(
                                "display",
                                "none"
                            );
                            $("#listado-control-vidrio-lines-movil").css(
                                "display",
                                ""
                            );
                            $(".select2vidrio").select2({
                                dropdownParent: $(
                                    "#listado-control-vidrio-lines-movil"
                                ),
                            });
                        } else {
                            $("#listado-control-vidrio").css("display", "none");
                            $("#listado-control-vidrio-lines").css(
                                "display",
                                ""
                            );
                            $(".select2Vidrio").select2({
                                dropdownParent: $(
                                    "#listado-control-vidrio-lines"
                                ),
                            });
                        }
                        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                        $('[data-bs-toggle="tooltip"]').tooltip();
                    });
                },
            ]);
        },
        completarConCeros(numero) {
            if (!numero) {
                return "000";
            } else {
                return numero.toString().padStart(3, "0");
            }
        },
        SeleccionarTodosOrden(id_orden) {
            const orden = this.ordenes_produccion_radicados.find(
                (o) => o.id == id_orden
            );
            const ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == id_orden
            );

            if (orden && ordenOld) {
                // Mapear los IDs visibles (filtrados) en el orden actual
                const idsVisibles = new Set(
                    orden.consolidado_vidrios
                        .filter((item) => item.estado != 2)
                        .map((item) => item.id)
                );

                // Aplicar selección a visibles
                orden.consolidado_vidrios.forEach((item) => {
                    if (item.estado != 2) {
                        item.seleccionado = orden.todos_seleccionados;
                    }
                });

                // Actualizar solo esos mismos elementos en el `old`
                ordenOld.consolidado_vidrios.forEach((item) => {
                    if (idsVisibles.has(item.id)) {
                        item.seleccionado = orden.todos_seleccionados;
                    }
                });

                // Actualizar el estado del check general
                ordenOld.todos_seleccionados = orden.todos_seleccionados;
            }
        },

        SeleccionarDetalleOrden(id_orden, id_consolidado_vidrio) {
            const orden = this.ordenes_produccion_radicados.find(
                (o) => o.id == id_orden
            );
            //actualizar el consolidado_vidrio en el old
            if (orden) {
                const todosSeleccionados = orden.consolidado_vidrios.every(
                    (item) => item.seleccionado
                );
                orden.todos_seleccionados = todosSeleccionados;
            }
            // También actualizar en ordenes_produccion_radicadosold
            const ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == id_orden
            );
            if (ordenOld) {
                const itemOld = ordenOld.consolidado_vidrios.find(
                    (v) => v.id == id_consolidado_vidrio
                );
                if (itemOld) {
                    itemOld.seleccionado = !itemOld.seleccionado;
                }
            }
        },
        AbrirCanvasControlVidrio(item, orden, accion) {
            //vaciar campos registroControl
            this.registroControl = {
                total_vidrio: "",
                cantidad: "",
                orden_produccion: "",
                id_orden: "",
                id: "",
                composicion: "",
                color: "",
                esp: "",
                cantidad: "",
                ancho: "",
                alto: "",
                dt: "",
                bp_a: "",
                bp_h: "",
                bp: "",
                ch: "",
                per: "",
                boq: "",
                orden_produccion: "",
                metros_cuadrados: "",
                despacho: "",
                fecha_entrega: "",
                codigo_barras: "",
                estado: "",
                nombres_responsables: "",
                ids_responsables: "",
                actividad: "",
            };

            //llenar campos registroControl
            this.mostrarComponente = false;
            this.accion = accion;
            this.registroControl = item;
            this.registroControl.orden_produccion = orden.orden_produccion;
            this.registroControl.actividad = orden.actividad;
            this.$nextTick(() => {
                this.mostrarComponente = true;
                $("#sel_responsables")
                    .val(this.registroControl.ids_responsables)
                    .trigger("change");
                $("#canvasControlVidrio").offcanvas("show");
                if ($(".select2Vidrio").hasClass("select2-hidden-accessible")) {
                    $(".select2Vidrio").select2("destroy");
                }
                $(".select2Vidrio").select2({
                    dropdownParent: $("#canvasControlVidrio"),
                });
            });
        },
        GuardarDetalleControlVidrio(item) {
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
                    text: "¿Está seguro de confirmar toda la cantidad?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, confirmar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let pendiente =
                            parseFloat(item.cantidad) -
                            parseFloat(item.total_vidrio);
                        let registro = {
                            id_consolidado_vidrio: item.id,
                            cantidad: pendiente,
                            estado: 2,
                            fecha_inicio: this.registro.fecha,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetalleControlVidrio",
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
                                        item.total_vidrio += pendiente;
                                        item.estado = 2;
                                        item.seleccionado = false;

                                        // Buscar el item.id_orden_produccion
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    item.id_orden_produccion
                                            );

                                        if (orden) {
                                            orden.estado_vidrio =
                                                respuesta.nuevoEstado;
                                        }

                                        // Actualizar el old
                                        let ordenOld =
                                            this.ordenes_produccion_radicadosold.find(
                                                (o) =>
                                                    o.id ==
                                                    item.id_orden_produccion
                                            );

                                        if (ordenOld) {
                                            ordenOld.estado_vidrio =
                                                respuesta.nuevoEstado;
                                            let consolidadoOld =
                                                ordenOld.consolidado_vidrios.find(
                                                    (v) => v.id == item.id
                                                );
                                            if (consolidadoOld) {
                                                consolidadoOld.total_vidrio +=
                                                    pendiente;
                                                consolidadoOld.estado = 2;
                                                consolidadoOld.seleccionado = false;
                                            }
                                        }
                                        this.ListarControlVidrio();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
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
        getClassOrden(item) {
            let estadoOrden = parseInt(item.actividad);
            if (estadoOrden == 0) {
                return "alert-danger";
            }
            let estado = parseInt(item.estado_vidrio);
            switch (estado) {
                case 1:
                    return "alert-warning";
                    break;
                case 2:
                    return "alert-success";
                    break;
                case 3:
                    return "alert-danger";
                    break;
                default:
                    return "alert-light"; // O simplemente una cadena vacía ""
                    break;
            }
        },
        ActualizarEstadoOrden(id_orden, estado) {
            let orden = this.ordenes_produccion_radicados.find(
                (o) => o.id == id_orden
            );
            if (orden) {
                orden.estado_vidrio = estado;
            }
            // Actualizar en ordenes_produccion_radicadosold
            let ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == id_orden
            );
            if (ordenOld) {
                ordenOld.estado_vidrio = estado;
            }
        },
        FinalizarVidrioMultiple() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            //necesito que el mensaje de la alerta diga cuántos registros de consolidado_vidrio hay seleccionados
            let count = this.countSeleccionados;
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text:
                        "¿Está seguro de finalizar " +
                        count +
                        " referencias seleccionadas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, finalizar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registros = [];
                        this.ordenes_produccion_radicados.forEach((orden) => {
                            orden.consolidado_vidrios.forEach((item) => {
                                if (item.seleccionado) {
                                    let pendiente =
                                        parseInt(item.cantidad) -
                                        parseInt(item.total_vidrio);
                                    registros.push({
                                        id_consolidado_vidrio: item.id,
                                        cantidad: pendiente,
                                        estado: 2,
                                        fecha_inicio: this.registro.fecha,
                                    });
                                }
                            });
                        });
                        vue_global.ajax_peticion(
                            "FinalizarVidrioMultiple",
                            { registros },
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarControlVidrio();
                                        //actualizarle el estado a los consolidados_vidrios que se procesaron y el total_vidrio para eso hacerlo con los datos de registro
                                        registros.forEach((registro) => {
                                            // Actualizar en ordenes_produccion_radicados
                                            this.ordenes_produccion_radicados.forEach(
                                                (orden) => {
                                                    orden.consolidado_vidrios.forEach(
                                                        (item) => {
                                                            if (
                                                                item.id ==
                                                                registro.id_consolidado_vidrio
                                                            ) {
                                                                item.estado =
                                                                    registro.estado;
                                                                item.total_vidrio +=
                                                                    registro.cantidad;
                                                                item.seleccionado = false;
                                                            }
                                                        }
                                                    );
                                                }
                                            );

                                            // Actualizar en ordenes_produccion_radicadosold
                                            this.ordenes_produccion_radicadosold.forEach(
                                                (orden) => {
                                                    orden.consolidado_vidrios.forEach(
                                                        (item) => {
                                                            if (
                                                                item.id ==
                                                                registro.id_consolidado_vidrio
                                                            ) {
                                                                item.estado =
                                                                    registro.estado;
                                                                item.total_vidrio +=
                                                                    registro.cantidad;
                                                                item.seleccionado = false;
                                                            }
                                                        }
                                                    );
                                                }
                                            );
                                        });

                                        respuesta.OrdenesModificadas.forEach(
                                            (ordenModificada) => {
                                                this.ordenes_produccion_radicados.forEach(
                                                    (orden) => {
                                                        if (
                                                            orden.id ==
                                                            ordenModificada.id_orden
                                                        ) {
                                                            orden.estado_vidrio =
                                                                ordenModificada.estado_vidrio;
                                                        }
                                                    }
                                                );

                                                // También actualizar en ordenes_produccion_radicadosold
                                                this.ordenes_produccion_radicadosold.forEach(
                                                    (orden) => {
                                                        if (
                                                            orden.id ==
                                                            ordenModificada.id_orden
                                                        ) {
                                                            orden.estado_vidrio =
                                                                ordenModificada.estado_vidrio;
                                                        }
                                                    }
                                                );
                                            }
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        Buscar() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();

            if (dato === "") {
                this.ordenes_produccion_radicados = JSON.parse(
                    JSON.stringify(this.ordenes_produccion_radicadosold)
                );
                return false;
            }

            if (this.ordenes_produccion_radicadosold.length === 0) {
                this.ordenes_produccion_radicadosold = JSON.parse(
                    JSON.stringify(this.ordenes_produccion_radicados)
                );
            }

            const esNumero = !isNaN(dato.replace(/\./g, "").replace(",", "."));
            const datoNormalizado = esNumero
                ? dato.replace(/\./g, "").replace(",", ".")
                : dato;

            let personas = JSON.parse(
                JSON.stringify(this.ordenes_produccion_radicadosold)
            );

            let personasFiltradas = [];

            personas.forEach((persona) => {
                let coincidePersona = false;

                // Buscar en propiedades del objeto principal
                for (let propiedad in persona) {
                    if (
                        persona[propiedad] != null &&
                        persona[propiedad]
                            .toString()
                            .toLowerCase()
                            .includes(datoNormalizado)
                    ) {
                        coincidePersona = true;
                        break;
                    }
                }

                // Campos permitidos para búsqueda en consolidado_vidrios
                const camposPermitidos = [
                    "composicion",
                    "color",
                    "esp",
                    "cantidad",
                    "ancho",
                    "alto",
                    "dt",
                    "metros_cuadrados",
                    "despacho",
                    "fecha_entrega",
                    "estado",
                ];

                let vidriosCoincidentes = [];

                if (Array.isArray(persona.consolidado_vidrios)) {
                    for (let vidrio of persona.consolidado_vidrios) {
                        let coincideVidrio = false;

                        for (let prop in vidrio) {
                            if (
                                camposPermitidos.includes(prop) &&
                                vidrio[prop] != null
                            ) {
                                let valor = vidrio[prop]
                                    .toString()
                                    .toLowerCase();

                                if (prop == "estado") {
                                    const estadoTexto =
                                        parseInt(valor) == 2
                                            ? "finalizado"
                                            : "pendiente";
                                    if (estadoTexto.includes(dato)) {
                                        coincideVidrio = true;
                                        break;
                                    }
                                } else if (
                                    [
                                        "ancho",
                                        "alto",
                                        "metros_cuadrados",
                                        "cantidad",
                                    ].includes(prop)
                                ) {
                                    if (valor.includes(datoNormalizado)) {
                                        coincideVidrio = true;
                                        break;
                                    }
                                } else {
                                    if (valor.includes(datoNormalizado)) {
                                        coincideVidrio = true;
                                        break;
                                    }
                                }
                            }
                        }

                        if (coincideVidrio) {
                            vidriosCoincidentes.push(vidrio);
                        }
                    }
                }

                if (coincidePersona || vidriosCoincidentes.length > 0) {
                    if (!coincidePersona) {
                        // Si solo coincidieron vidrios, filtrar los vidrios coincidentes
                        persona.consolidado_vidrios = vidriosCoincidentes;
                    }
                    // Si coincidió la orden, no se filtran los vidrios (se muestran todos)
                    personasFiltradas.push(persona);
                }
            });

            this.ordenes_produccion_radicados = personasFiltradas;
        },

        // Buscar() {
        //     let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();

        //     if (dato === "") {
        //         this.ordenes_produccion_radicados = JSON.parse(
        //             JSON.stringify(this.ordenes_produccion_radicadosold)
        //         );
        //         return false;
        //     }

        //     if (this.ordenes_produccion_radicadosold.length === 0) {
        //         this.ordenes_produccion_radicadosold = JSON.parse(
        //             JSON.stringify(this.ordenes_produccion_radicados)
        //         );
        //     }

        //     const esNumero = !isNaN(dato.replace(/\./g, "").replace(",", "."));
        //     const datoNormalizado = esNumero
        //         ? dato.replace(/\./g, "").replace(",", ".")
        //         : dato;

        //     let personas = JSON.parse(
        //         JSON.stringify(this.ordenes_produccion_radicadosold)
        //     );

        //     let personasFiltradas = [];

        //     personas.forEach((persona) => {
        //         let coincidePersona = false;

        //         // Buscar en propiedades del objeto principal (si deseas puedes eliminar esta parte si solo importa buscar en consolidado_vidrios)
        //         for (let propiedad in persona) {
        //             if (
        //                 persona[propiedad] != null &&
        //                 persona[propiedad]
        //                     .toString()
        //                     .toLowerCase()
        //                     .includes(datoNormalizado)
        //             ) {
        //                 coincidePersona = true;
        //                 break;
        //             }
        //         }

        //         // Campos permitidos para búsqueda en consolidado_vidrios
        //         const camposPermitidos = [
        //             "composicion",
        //             "color",
        //             "esp",
        //             "cantidad",
        //             "ancho",
        //             "alto",
        //             "dt",
        //             "metros_cuadrados",
        //             "despacho",
        //             "fecha_entrega",
        //             "estado",
        //         ];

        //         let vidriosCoincidentes = [];

        //         if (Array.isArray(persona.consolidado_vidrios)) {
        //             for (let vidrio of persona.consolidado_vidrios) {
        //                 let coincideVidrio = false;

        //                 for (let prop in vidrio) {
        //                     if (
        //                         camposPermitidos.includes(prop) &&
        //                         vidrio[prop] != null
        //                     ) {
        //                         let valor = vidrio[prop]
        //                             .toString()
        //                             .toLowerCase();

        //                         if (prop == "estado") {
        //                             const estadoTexto =
        //                                 parseInt(valor) == 2
        //                                     ? "finalizado"
        //                                     : "pendiente";
        //                             if (estadoTexto.includes(dato)) {
        //                                 coincideVidrio = true;
        //                                 break;
        //                             }
        //                         } else if (
        //                             [
        //                                 "ancho",
        //                                 "alto",
        //                                 "metros_cuadrados",
        //                                 "cantidad",
        //                             ].includes(prop)
        //                         ) {
        //                             let valorNumerico = valor;
        //                             if (
        //                                 valorNumerico.includes(datoNormalizado)
        //                             ) {
        //                                 coincideVidrio = true;
        //                                 break;
        //                             }
        //                         } else {
        //                             if (valor.includes(datoNormalizado)) {
        //                                 coincideVidrio = true;
        //                                 break;
        //                             }
        //                         }
        //                     }
        //                 }

        //                 if (coincideVidrio) {
        //                     vidriosCoincidentes.push(vidrio);
        //                 }
        //             }
        //         }

        //         if (coincidePersona || vidriosCoincidentes.length > 0) {
        //             persona.consolidado_vidrios = vidriosCoincidentes;
        //             personasFiltradas.push(persona);
        //         }
        //     });

        //     this.ordenes_produccion_radicados = personasFiltradas;
        // },

        CalcularTotalMetros(orden) {
            let total = 0;
            orden.consolidado_vidrios.forEach((item) => {
                let valor = parseFloat(item.metros_cuadrados);
                if (isNaN(valor)) {
                    valor = 0;
                }
                total += valor;
            });
            return total;
        },
        AsignarResponsableVidrio() {
            let ids_responsables = $("#sel_responsables").val();
            //si es igual a null o undefined no hace nada o 0 muestre una alerta de que debe seleccionar un responsable
            if (
                ids_responsables == null ||
                ids_responsables == undefined ||
                ids_responsables.length == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un responsable.",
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
                    text: "¿Está seguro de asignar el responsable?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, asignar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            ids_responsables: ids_responsables,
                            id_consolidado_vidrio: this.registroControl.id,
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableVidrio",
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
                                        // Buscar la orden de producción correspondiente
                                        let ordenProduccion =
                                            this.ordenes_produccion_radicados.find(
                                                (orden) =>
                                                    orden.id ==
                                                    this.registroControl
                                                        .id_orden_produccion
                                            );

                                        if (ordenProduccion) {
                                            // Cambiar el estado_vidrio a 1 (en proceso)
                                            ordenProduccion.estado_vidrio = 1;

                                            // Buscar el consolidado_vidrio dentro de la orden
                                            let consolidado_vidrio =
                                                ordenProduccion.consolidado_vidrios.find(
                                                    (item) =>
                                                        item.id ==
                                                        this.registroControl.id
                                                );

                                            if (consolidado_vidrio) {
                                                // Llenar ids_responsables
                                                consolidado_vidrio.ids_responsables =
                                                    ids_responsables;

                                                // Llenar nombres_responsables separados por " - "
                                                let nombres_responsables = "";
                                                ids_responsables.forEach(
                                                    (id) => {
                                                        let operario =
                                                            this.operariosVidrio.find(
                                                                (item) =>
                                                                    item.id ==
                                                                    id
                                                            );
                                                        if (operario) {
                                                            nombres_responsables +=
                                                                operario.name +
                                                                " - ";
                                                        }
                                                    }
                                                );

                                                // Quitar el último guion si existe
                                                nombres_responsables =
                                                    nombres_responsables.replace(
                                                        / - $/,
                                                        ""
                                                    );

                                                // Asignar al consolidado
                                                consolidado_vidrio.nombres_responsables =
                                                    nombres_responsables;
                                            }
                                        }

                                        // this.ListarControlVidrio();
                                        //cerra offcanvan
                                        $("#canvasControlVidrio").offcanvas(
                                            "hide"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        AbrirModalAsignarResponsable() {
            // Construir arreglo de órdenes con detalles seleccionados
            this.ordenes_produccion_radicados_seleccionados =
                this.ordenes_produccion_radicados
                    .map((orden) => {
                        const seleccionados = orden.consolidado_vidrios.filter(
                            (item) => item.seleccionado
                        );
                        if (seleccionados.length > 0) {
                            return {
                                ...orden,
                                consolidado_vidrios: seleccionados,
                            };
                        }
                        return null;
                    })
                    .filter((orden) => orden != null); // Eliminar órdenes sin seleccionados

            // Validar si hay seleccionados
            if (this.ordenes_produccion_radicados_seleccionados.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos una referencia de vidrio.",
                });
                return false;
            }

            this.$nextTick(() => {
                $("#sel_responsables_vidrio").val(null).trigger("change");
                $("#modalAsignarResponsable").modal("show");

                const $select = $("#sel_responsables_vidrio");

                // Destruir select2 si ya fue inicializado
                if ($select.hasClass("select2-hidden-accessible")) {
                    $select.select2("destroy");
                }

                // Inicializar select2 dentro del modal
                $select.select2({
                    dropdownParent: $("#modalAsignarResponsable"),
                });
            });
        },

        GenerarExcelControlVidrio() {
            let ids = this.idsSeleccionados;

            // Validamos que idsSeleccionados sea un arreglo no vacío
            if (Array.isArray(ids) && ids.length > 0) {
                // Generamos el Excel con múltiples IDs
                window.open(
                    `/GenerarExcelControlVidrio?ids=${ids.join(",")}`,
                    "_blank"
                );
                return;
            }

            // Si no hay selección múltiple, validamos si hay un solo registro
            ids = this.registro?.id;

            if (!ids) {
                swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un consecutivo.",
                    timer: 1500,
                });
                return false;
            }

            // Generamos el Excel con un solo ID
            window.open(`/GenerarExcelControlVidrio?ids=${ids}`, "_blank");
        },

        GenerarPdfVidrio() {
            window.scrollTo(0, 0);
            let ids = this.idsSeleccionados;
            if (ids.length == 0 || ids == null || ids == undefined) {
                swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un consecutivo.",
                    timer: 1500,
                });
            } else {
                vue_global.ajax_peticion("GenerarPdfVidrio", ids, [
                    (respuesta) => {
                        this.ordenes_produccion_radicados =
                            respuesta.ordenes_produccion_radicados;
                        this.DescargarPDFVidriosMultiple();
                    },
                ]);
            }
        },

        DescargarPDFVidriosMultiple() {
            const data = this.ordenes_produccion_radicados;
            const FILAS_POR_PAGINA = 22;
            const fechaHoy = new Date();
            const fechaFormateada = fechaHoy.toISOString().split("T")[0];
            const protocol = window.location.protocol; // "http:" o "https:"
            const host = window.location.host; // ejemplo: "localhost:8000" o "miapp.com"
            const logoPath = "/build/images/ventanar_logo_2.png";
            const LOGO_URL = `${protocol}//${host}${logoPath}`;
            let contenidoHTML = "";
            let primeraPagina = true;
            let totalGlobalEsp = 0;
            let totalGlobalCantidad = 0;
            let totalGlobalAncho = 0;
            let totalGlobalAlto = 0;
            let totalGlobalMt2 = 0;
            let paginaActual = 1;

            for (const id_radicado in data) {
                const ordenes = data[id_radicado];
                console.log(ordenes, this.control_vidrio);

                let encabezado = this.control_vidrio.find(
                    (control) => control.id_radicado == ordenes[0].id_radicado
                );

                console.log("Encabezado:", encabezado);

                let filasHTML = [];
                let filasActuales = 0;

                const agregarPagina = () => {
                    contenidoHTML += `
                    <div class="pagina" style="${
                        !primeraPagina ? "page-break-before: always;" : ""
                    }; margin-bottom: 20px;">
                        <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                            <div style="text-align: left;">
                                <p style="margin: 0;">Control Vidrio</p>
                            </div>
                            <div style="text-align: center; margin-left:80px; flex-grow: 1;">
                                <p style="margin: 0;">Pagina: ${paginaActual}</p>
                            </div>
                            <div style="text-align: right;">
                                <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                            </div>
                        </div>
                        <div style="width: 95%; padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                            <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
                                <img src="${LOGO_URL}" alt="Logo" style="width: 150px; height: auto;">
                            </div>
                            <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                                <p style="margin: 0; font-size: 12px"><strong>CONTROL VIDRIO</strong></p>
                                <p style="margin: 0; font-size: 14px; font-weight:bold;">${
                                    encabezado.consecutivo
                                }</p>
                            </div>
                            <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>CODIGO:</strong> F-DES-003
                                </p>
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>VERSIÓN:</strong> 05
                                </p>
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>FECHA:</strong> 15-11-2022
                                </p>
                            </div>
                        </div>
                        <div style="width: 95%; display: flex;">
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>CONSECUTIVO: </strong>${
                                            encabezado.consecutivo
                                        }
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>FECHA CREACIÓN: </strong>${
                                            encabezado.fecha
                                        }
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px;">
                                        <strong>RADICADO: </strong>${
                                            encabezado.consecutivo_radicado
                                        }
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>OBRA: </strong>${
                                            encabezado.nombre_obra
                                        }
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                            <div style="text-align: center;  width: 95%;">
                                <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">ORDENES PRODUCCIÓN</p>
                            </div>
                        </div>
                        <style>
                            th {
                                background-color: #f8f8f8;
                            }

                            tr:nth-child(even) {
                                background-color: #f8f8f8;
                                /* Color gris claro */
                            }

                            tr:nth-child(odd) {
                                background-color: #ffffff;
                                /* Color blanco */
                            }
                        </style>
                        <table border="1" style="width: 95%; text-align: center;">
                            <thead>
                                <tr style="text-align: center; background-color: #ffffff">
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px;  word-wrap: break-word;">COD ORDEN</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 40px; padding: 3px;">COMPOSICIÓN</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">COLOR</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">CANT.</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ANCHO</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ALTO</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">MT2</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">ESP.</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DT</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DESPACHO</th>
                                    <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">FECHA ENTREGA</th>
                                </tr>
                            </thead>
                        <tbody>
                            ${filasHTML.join("")}
                        </tbody>
                        </table>
                        <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
                            <div style="text-align: left;">
                                <p style="margin: 0;">Documento generado automáticamente</p>
                            </div>
                            <div style="text-align: right;">
                                <p style="margin: 0;">Skala - Sodeker SAS</p>
                            </div>
                        </div>
                    </div>
            `;
                    paginaActual++;
                    filasHTML = [];
                    filasActuales = 0;
                    primeraPagina = false;
                };

                ordenes.forEach((orden) => {
                    const consolidados = orden.consolidado_vidrios;
                    let subtotalEsp = 0;
                    let subtotalCantidad = 0;
                    let subtotalAncho = 0;
                    let subtotalAlto = 0;
                    let subtotalMt2 = 0;

                    consolidados.forEach((item) => {
                        subtotalEsp += Number(item.esp || 0);
                        totalGlobalEsp += Number(item.esp || 0);
                        subtotalCantidad += Number(item.cantidad || 0);
                        totalGlobalCantidad += Number(item.cantidad || 0);
                        subtotalAncho += Number(item.ancho || 0);
                        totalGlobalAncho += Number(item.ancho || 0);
                        subtotalAlto += Number(item.alto || 0);
                        totalGlobalAlto += Number(item.alto || 0);
                        subtotalMt2 += Number(item.metros_cuadrados || 0);
                        totalGlobalMt2 += Number(item.metros_cuadrados || 0);
                        if (filasActuales === FILAS_POR_PAGINA) {
                            agregarPagina();
                        }

                        filasHTML.push(`
                    <tr>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">
                            ${item.orden_produccion || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.composicion || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.color || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.cantidad || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.ancho || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.alto || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.metros_cuadrados || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.esp || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.dt || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.despacho || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.fecha_entrega || ""}</td>
                    </tr>
                `);
                        filasActuales++;
                    });

                    // Espacio entre órdenes
                    if (filasActuales < FILAS_POR_PAGINA) {
                        filasHTML.push(`
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">TOTAL: </td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalCantidad.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAncho.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAlto.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalMt2.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;"></td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                </tr>
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                </tr>
                `);
                        filasActuales += 2;
                    }
                });

                // Rellenar filas vacías si quedan menos de 22
                while (filasActuales < FILAS_POR_PAGINA) {
                    filasHTML.push(`
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                </tr>
            `);
                    filasActuales++;
                }

                agregarPagina();
            }

            // Convertir a elemento DOM
            const contenedor = document.createElement("div");
            contenedor.innerHTML = contenidoHTML;
            this.GenerarPDFDesdeHTML(contenedor);
        },

        GenerarPDFDesdeHTML(div) {
            const opciones = {
                margin: [5, 10, 0, 10],
                filename: `Vidrios_${new Date().getTime()}.pdf`,
                image: {
                    type: "jpeg",
                    quality: 0.98,
                },
                html2canvas: {
                    scale: 2,
                },
                jsPDF: {
                    unit: "mm",
                    format: "a4",
                    orientation: "landscape",
                },
            };

            html2pdf().from(div).set(opciones).save();
        },
        async DescargarPDFVidrios() {
            console.log("DescargarPDFVidrios");
            window.scrollTo(0, 0);
            setTimeout(() => {
                return new Promise((resolve) => {
                    const ordenes_produccion =
                        this.ordenes_produccion_radicados;
                    console.log(ordenes_produccion);
                    let consecutivo = this.registro.consecutivo;
                    let fechaCreacion = this.registro.fecha;
                    let radicado = this.registro.consecutivo_radicado;
                    let obra = this.registro.nombre_obra;
                    const fechaHoy = new Date();
                    const fechaFormateada = fechaHoy
                        .toISOString()
                        .split("T")[0];
                    const fileName = `Vidrios_${fechaFormateada}.pdf`;
                    const protocol = window.location.protocol; // "http:" o "https:"
                    const host = window.location.host; // ejemplo: "localhost:8000" o "miapp.com"
                    const logoPath = "/build/images/ventanar_logo_2.png";
                    const LOGO_URL = `${protocol}//${host}${logoPath}`;
                    const filasPorPagina = 22;
                    let totalGlobalEsp = 0;
                    let totalGlobalCantidad = 0;
                    let totalGlobalAncho = 0;
                    let totalGlobalAlto = 0;
                    let totalGlobalMt2 = 0;
                    let filaExtra;

                    // 🔹 1. Generar filas de datos en HTML
                    const generarFilasHTML = () => {
                        let filas = [];
                        ordenes_produccion.forEach((orden) => {
                            if (
                                !orden.consolidado_vidrios ||
                                orden.consolidado_vidrios.length === 0
                            )
                                return;
                            let subtotalEsp = 0;
                            let subtotalCantidad = 0;
                            let subtotalAncho = 0;
                            let subtotalAlto = 0;
                            let subtotalMt2 = 0;
                            orden.consolidado_vidrios.forEach(
                                (vidrio, index) => {
                                    subtotalEsp += Number(vidrio.esp || 0);
                                    totalGlobalEsp += Number(vidrio.esp || 0);
                                    subtotalCantidad += Number(
                                        vidrio.cantidad || 0
                                    );
                                    totalGlobalCantidad += Number(
                                        vidrio.cantidad || 0
                                    );
                                    subtotalAncho += Number(vidrio.ancho || 0);
                                    totalGlobalAncho += Number(
                                        vidrio.ancho || 0
                                    );
                                    subtotalAlto += Number(vidrio.alto || 0);
                                    totalGlobalAlto += Number(vidrio.alto || 0);
                                    subtotalMt2 += Number(
                                        vidrio.metros_cuadrados || 0
                                    );
                                    totalGlobalMt2 += Number(
                                        vidrio.metros_cuadrados || 0
                                    );
                                    filas.push(`
                            <tr>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">
                                    ${orden.orden_produccion || ""}</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${vidrio.composicion || ""}</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${vidrio.color || ""}</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${
                                        vidrio.cantidad.toLocaleString(
                                            "es-CO"
                                        ) || ""
                                    }</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${
                                        vidrio.ancho.toLocaleString("es-CO") ||
                                        ""
                                    }</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${
                                        vidrio.alto.toLocaleString("es-CO") ||
                                        ""
                                    }</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${
                                        vidrio.metros_cuadrados.toLocaleString(
                                            "es-CO"
                                        ) || ""
                                    }</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${vidrio.esp || ""}</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${vidrio.dt || ""}</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${vidrio.despacho || ""}</td>
                                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                                    ${vidrio.fecha_entrega || ""}</td>
                            </tr>
                            `);
                                }
                            );
                            // Fila total
                            filas.push(`
                        <tr>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">TOTAL: </td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalCantidad.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAncho.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAlto.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalMt2.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;"></td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                        </tr>
                        `);

                            filaExtra = `
                        <tr>
                            <td style="font-size: 9px; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; padding: 3px;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">TOTAL: </td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalCantidad.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalAncho.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalAlto.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalMt2.toLocaleString(
                                "es-CO"
                            )}</td>
                            <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;"></td>
                            <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                            <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                            <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                        </tr>
                        `;

                            // Fila separadora
                            filas.push(`
                        <tr>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                        </tr>
                        `);
                        });

                        return filas;
                    };

                    // 🔹 2. Generar filas vacías en HTML
                    const generarFilasVaciasHTML = (cantidad) => {
                        let vacias = [];
                        for (let i = 0; i < cantidad; i++) {
                            vacias.push(`
                        <tr>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                        </tr>
                        `);
                        }
                        return vacias;
                    };

                    // 🔹 3. Generar contenido de cada página
                    const generarContenidoPagina = (
                        filasHTML,
                        numeroPagina,
                        totalPaginas
                    ) => {
                        const esUltima = numeroPagina === totalPaginas;
                        console.log(numeroPagina, totalPaginas, esUltima);
                        if (esUltima) {
                            filasHTML.push(filaExtra);
                        }
                        return `
                    <div style="${
                        !esUltima ? "page-break-after: always;" : ""
                    }">
                        <div class="pagina">
                            <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                                <div style="text-align: left;">
                                    <p style="margin: 0;">Control Vidrio</p>
                                </div>
                                <div style="text-align: center; margin-left:80px; flex-grow: 1;">
                                    <p style="margin: 0;">Pagina: ${numeroPagina} de ${totalPaginas}</p>
                                </div>
                                <div style="text-align: right;">
                                    <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                                </div>
                            </div>
                            <div style="width: 95%; padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                                <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
                                    <img src="${LOGO_URL}" alt="Logo" style="width: 150px; height: auto;">
                                </div>
                                <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                                    <p style="margin: 0; font-size: 12px"><strong>CONTROL VIDRIO</strong></p>
                                    <p style="margin: 0; font-size: 14px; font-weight:bold;">${consecutivo}</p>
                                </div>
                                <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
                                    <p style="margin: 0; font-size: 9px;">
                                        <strong>CODIGO:</strong> F-DES-003
                                    </p>
                                    <p style="margin: 0; font-size: 9px;">
                                        <strong>VERSIÓN:</strong> 05
                                    </p>
                                    <p style="margin: 0; font-size: 9px;">
                                        <strong>FECHA:</strong> 15-11-2022
                                    </p>
                                </div>
                            </div>
                            <div style="width: 95%; display: flex;">
                                <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                    <div style="padding:10px;">
                                        <p style="margin: 0; font-size: 11px; ">
                                            <strong>CONSECUTIVO: </strong>${consecutivo}
                                        </p>
                                    </div>
                                </div>
                                <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                    <div style="padding:10px;">
                                        <p style="margin: 0; font-size: 11px; ">
                                            <strong>FECHA CREACIÓN: </strong>${fechaCreacion}
                                        </p>
                                    </div>
                                </div>
                                <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                    <div style="padding:10px;">
                                        <p style="margin: 0; font-size: 11px;">
                                            <strong>RADICADO: </strong>${radicado}
                                        </p>
                                    </div>
                                </div>
                                <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                                    <div style="padding:10px;">
                                        <p style="margin: 0; font-size: 11px; ">
                                            <strong>OBRA: </strong>${obra}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                                <div style="text-align: center;  width: 95%;">
                                    <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">ORDENES PRODUCCIÓN</p>
                                </div>
                            </div>
                            <style>
                                th {
                                    background-color: #f8f8f8;
                                }
    
                                tr:nth-child(even) {
                                    background-color: #f8f8f8;
                                    /* Color gris claro */
                                }
    
                                tr:nth-child(odd) {
                                    background-color: #ffffff;
                                    /* Color blanco */
                                }
                            </style>
                            <table border="1" style="width: 95%; text-align: center;">
                                <thead>
                                    <tr style="text-align: center; background-color: #ffffff">
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px;  word-wrap: break-word;">COD ORDEN</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 40px; padding: 3px;">COMPOSICIÓN</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">COLOR</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">CANT.</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ANCHO</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ALTO</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">MT2</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">ESP.</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DT</th>
                                        <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DESPACHO</th>
                                        <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">FECHA ENTREGA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${filasHTML.join("")}
                                </tbody>
                            </table>
                            <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
                                <div style="text-align: left;">
                                    <p style="margin: 0;">Documento generado automáticamente</p>
                                </div>
                                <div style="text-align: right;">
                                    <p style="margin: 0;">Skala - Sodeker SAS</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    `;
                    };

                    // 🔹 4. Dividir las filas en páginas de 22
                    const todasFilasHTML = generarFilasHTML();
                    const paginasHTML = [];

                    for (
                        let i = 0;
                        i < todasFilasHTML.length;
                        i += filasPorPagina
                    ) {
                        let bloqueFilas = todasFilasHTML.slice(
                            i,
                            i + filasPorPagina
                        );

                        const faltan = filasPorPagina - bloqueFilas.length;
                        if (faltan > 0) {
                            const vaciasHTML = generarFilasVaciasHTML(faltan);
                            bloqueFilas = bloqueFilas.concat(vaciasHTML);
                        }

                        paginasHTML.push(bloqueFilas);
                    }

                    // Generar el contenido HTML final
                    const div = document.createElement("div");
                    div.id = "pdf-content";
                    div.style.width = "100%";
                    div.style.padding = "20px";
                    div.innerHTML = paginasHTML
                        .map((filas, index) =>
                            generarContenidoPagina(
                                filas,
                                index + 1,
                                paginasHTML.length
                            )
                        )
                        .join("");

                    document.body.appendChild(div);

                    const opciones = {
                        margin: [5, 10, 0, 10],
                        filename: fileName,
                        image: {
                            type: "jpeg",
                            quality: 0.98,
                        },
                        html2canvas: {
                            scale: 2,
                        },
                        jsPDF: {
                            unit: "mm",
                            format: "a4",
                            orientation: "landscape",
                        },
                    };

                    html2pdf()
                        .from(div)
                        .set(opciones)
                        .save()
                        .then(() => {
                            document.body.removeChild(div); // limpiar
                            resolve(); // termina la promesa
                        });
                });
            }, 300);
        },

        AsignarResponsablesMultiplesVidrio() {
            let ids_responsables = $("#sel_responsables_vidrio").val();

            // Validar que haya al menos un responsable seleccionado
            if (!ids_responsables || ids_responsables.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un responsable.",
                });
                return false;
            }

            // Confirmación con Swal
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
                    text: "¿Está seguro de asignar el responsable?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, asignar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registros = [];

                        this.ordenes_produccion_radicados_seleccionados.forEach(
                            (orden) => {
                                orden.consolidado_vidrios.forEach((item) => {
                                    registros.push({
                                        ids_responsables,
                                        id_consolidado_vidrio: item.id,
                                    });
                                });
                            }
                        );

                        vue_global.ajax_peticion(
                            "AsignarResponsablesMultiplesVidrio",
                            { registros },
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });

                                    if (respuesta.Tipo == "success") {
                                        // Actualizar los responsables y estado_vidrio en los ítems originales
                                        this.ordenes_produccion_radicados_seleccionados.forEach(
                                            (ordenSel) => {
                                                ordenSel.consolidado_vidrios.forEach(
                                                    (itemSel) => {
                                                        // Actualizar en ordenes_produccion_radicados
                                                        const ordenOriginal =
                                                            this.ordenes_produccion_radicados.find(
                                                                (orden) =>
                                                                    orden.id ==
                                                                    itemSel.id_orden_produccion
                                                            );

                                                        if (ordenOriginal) {
                                                            // Actualizar estado_vidrio SOLO en los seleccionados
                                                            ordenOriginal.estado_vidrio = 1;

                                                            const itemOriginal =
                                                                ordenOriginal.consolidado_vidrios.find(
                                                                    (item) =>
                                                                        item.id ==
                                                                        itemSel.id
                                                                );

                                                            if (itemOriginal) {
                                                                itemOriginal.ids_responsables =
                                                                    ids_responsables;
                                                                itemOriginal.nombres_responsables =
                                                                    ids_responsables
                                                                        .map(
                                                                            (
                                                                                id
                                                                            ) => {
                                                                                const operario =
                                                                                    this.operariosVidrio.find(
                                                                                        (
                                                                                            op
                                                                                        ) =>
                                                                                            op.id ==
                                                                                            id
                                                                                    );
                                                                                return operario
                                                                                    ? operario.name
                                                                                    : "";
                                                                            }
                                                                        )
                                                                        .filter(
                                                                            (
                                                                                name
                                                                            ) =>
                                                                                name !=
                                                                                ""
                                                                        )
                                                                        .join(
                                                                            " - "
                                                                        );
                                                            }
                                                        }

                                                        // Actualizar también en ordenes_produccion_radicadosold
                                                        const ordenOld =
                                                            this.ordenes_produccion_radicadosold.find(
                                                                (orden) =>
                                                                    orden.id ==
                                                                    itemSel.id_orden_produccion
                                                            );

                                                        if (ordenOld) {
                                                            // También actualizar estado_vidrio aquí si es necesario
                                                            ordenOld.estado_vidrio = 1;

                                                            const itemOld =
                                                                ordenOld.consolidado_vidrios.find(
                                                                    (item) =>
                                                                        item.id ==
                                                                        itemSel.id
                                                                );

                                                            if (itemOld) {
                                                                itemOld.ids_responsables =
                                                                    ids_responsables;
                                                                itemOld.nombres_responsables =
                                                                    ids_responsables
                                                                        .map(
                                                                            (
                                                                                id
                                                                            ) => {
                                                                                const operario =
                                                                                    this.operariosVidrio.find(
                                                                                        (
                                                                                            op
                                                                                        ) =>
                                                                                            op.id ==
                                                                                            id
                                                                                    );
                                                                                return operario
                                                                                    ? operario.name
                                                                                    : "";
                                                                            }
                                                                        )
                                                                        .filter(
                                                                            (
                                                                                name
                                                                            ) =>
                                                                                name !=
                                                                                ""
                                                                        )
                                                                        .join(
                                                                            " - "
                                                                        );
                                                            }
                                                        }
                                                    }
                                                );
                                            }
                                        );

                                        $("#modalAsignarResponsable").modal(
                                            "hide"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ActualizarDatosOrdenOld(id_orden, id_consolidado_vidrio, total_vidrio) {
            //actualizar el total_vidrio del consolidado
            const ordenOld = this.ordenes_produccion_radicadosold.find(
                (orden) => orden.id == id_orden
            );
            if (ordenOld) {
                const consolidadoOld = ordenOld.consolidado_vidrios.find(
                    (consolidado) => consolidado.id === id_consolidado_vidrio
                );
                if (consolidadoOld) {
                    consolidadoOld.total_vidrio = total_vidrio;
                }
            }
        },
        // AbrirOffCanvasAdjuntos(radicado) {
        //     this.LimpiarRegistro();
        //     this.$nextTick(() => {
        //         this.registro = radicado;
        //         $("#canvasAdjuntos").offcanvas("show");
        //         this.$refs.listaAdjuntos.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
        //     });
        // },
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
                    this.$refs.listaAdjuntosCristal.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
                }
            });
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
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                },
            ]);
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
                modulo: "control-vidrio",
            };
            this.mostrarComponenteAdjuntos = false;
            vue_global.ajax_peticion("BuscarPlanosRadicado", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.mostrarComponenteAdjuntos = true;
                        this.registro.adjuntos = respuesta.adjuntos || [];
                        this.$nextTick(() => {
                            this.$refs.listaAdjuntos.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
                            this.$refs.listaAdjuntosCristal.estadoCarpeta = true; // o false, o !this.$refs.listaAdjuntos.carpetaAbierta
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
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    computed: {
        radicadosConNovedadesPendientes() {
            return this.control_vidrioold.filter(
                (item) => (item.novedades_pendientes || 0) > 0
            ).length;
        },
        countSeleccionados() {
            //necesito qeu verique cuantos registros de consolidado_vidrio hay seleccionados
            let count = 0;
            this.ordenes_produccion_radicados.forEach((orden) => {
                orden.consolidado_vidrios.forEach((item) => {
                    if (item.seleccionado) {
                        count++;
                    }
                });
            });
            return count;
        },
        mostrarBtnFinalizar() {
            for (let orden of this.ordenes_produccion_radicados) {
                for (let item of orden.consolidado_vidrios) {
                    if (
                        item.seleccionado &&
                        (!item.ids_responsables ||
                            item.ids_responsables.length == 0)
                    ) {
                        return false; // al menos uno no tiene responsables
                    }
                }
            }
            return true; // todos los seleccionados tienen al menos un responsable
        },
    },
    mounted() {
        this.ObtenerRolUsuario();
        this.esDispositivoMovil();
        this.ListarControlVidrio();
        this.ListarDatosInicialesControlVidrio();
        this.$nextTick(() => {
            $(".select2Filtro").select2({
                dropdownParent: $("#filtros"),
            });
        });
    },
});
