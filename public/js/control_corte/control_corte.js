let vue_control_corte = new Vue({
    el: "#app",
    data: {
        obras: [],
        control_corte: [],
        control_corteold: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicados_seleccionadas: [],
        operariosCorte: [],
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            fecha: "",
            acabado: "",
            estado: "",
            id: "",
            adjuntos: [],
        },
        registroDetalleLine: {
            referencia_perfil: "",
            cantidad: "",
            total_recibe_corte: "",
            total_cortado: "",
            metros_lineales: "",
            observaciones: "",
            id: "",
            estado_recibe_corte: "",
            estado_cortado: "",
        },
        estadosActividadClass: {
            creado: "bg-light text-body",
            en_proceso: "bg-warning text-light",
            finalizado: "bg-success text-light",
        },
        mostrarComponente: false,
        mostrarComponenteNovedades: false,
        navDetallesOrden: "recepcion",
        btnMostrar: "",
        estadoActivo: "creado",
        todos_seleccionados: false,
        isMobile: false,
        mostrarFiltros: false,
        tipoUser: "",
        tipo: "",
        mostrarComponenteAdjuntos: false,
        buscarAdjuntos: false,
    },
    methods: {
        ListarControlCorte() {
            vue_global.ajax_peticion("ListarControlCorte", null, [
                (respuesta) => {
                    this.control_corte = respuesta.control_corte;
                    this.control_corteold = respuesta.control_corte;
                    this.operariosCorte = respuesta.operariosCorte;
                    this.$nextTick(() => {
                        this.CambiarNav(this.estadoActivo);
                        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                        $('[data-bs-toggle="tooltip"]').tooltip();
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
                this.MostrarControlCorte(
                    idCompartido,
                    this.isMobile ? "movil" : "pc"
                );
            });
        },
        SeleccionarTodos() {
            this.$nextTick(() => {
                for (const item of this.ordenes_produccion_radicados) {
                    item.seleccionado =
                        item.estado_corte != 2 && item.estado_corte != 3 && item.actividad != 0
                            ? this.todos_seleccionados
                            : false;
                }
            });
        },
        SeleccionarOrden() {
            // Verificar si todos están seleccionados
            const todosSeleccionados =
                this.ordenes_produccion_radicados.length > 0 &&
                this.ordenes_produccion_radicados.every(
                    (item) => item.seleccionado
                );

            this.todos_seleccionados = todosSeleccionados;
        },
        Volver(tipo) {
            this.btnMostrar = "";
            if (tipo == "movil") {
                $("#listado-control-corte-movil").css("display", "");
                $("#listado-control-corte-lines-movil").css("display", "none");
            } else {
                $("#listado-control-corte").css("display", "");
                $("#listado-control-corte-lines").css("display", "none");
            }
        },
        MostrarControlCorte(id, tipo) {
            let registro = {
                id: id,
            };
            //buscar en this.control_corte y llenar this.registro con un find o filter
            this.registro = this.control_corte.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            vue_global.ajax_peticion("MostrarControlCorte", registro, [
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
                            if (
                                orden.estado_corte != 2 &&
                                orden.actividad != 0
                            ) {
                                $("#sel_cortador" + orden.id)
                                    .val(orden.ids_cortador)
                                    .trigger("change");
                            }
                        }
                        if (tipo == "movil") {
                            $("#listado-control-corte-movil").css(
                                "display",
                                "none"
                            );
                            $("#listado-control-corte-lines-movil").css(
                                "display",
                                ""
                            );
                            $(".select2Corte").select2({
                                dropdownParent: $(
                                    "#listado-control-corte-lines-movil"
                                ),
                            });
                        } else {
                            $("#listado-control-corte").css("display", "none");
                            $("#listado-control-corte-lines").css(
                                "display",
                                ""
                            );
                            $(".select2Corte").select2({
                                dropdownParent: $(
                                    "#listado-control-corte-lines"
                                ),
                            });
                        }
                        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                        $('[data-bs-toggle="tooltip"]').tooltip();
                    });
                },
            ]);
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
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
        AbrirOffCanvasControlCorte(orden, tipo) {
            this.mostrarComponente = false;
            let ordenCopia = { ...orden };

            if (tipo == "devolucion") {
                ordenCopia.formulario_calidad = this.parseMotivosDevolucion(
                    ordenCopia.formulario_calidad
                );
            }

            this.registroDetalleLine = ordenCopia;
            this.$nextTick(() => {
                this.tipo = tipo;
                this.mostrarComponente = true;
                $("#canvasControlCorte").offcanvas("show");
            });
        },
        ReenviarDevoluvionesCorte() {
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
                            "ReenviarDevoluvionesCorte",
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
                                        this.ListarControlCorte();

                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    this.registroDetalleLine.id
                                            );
                                        if (orden) {
                                            orden.estado_corte = 2;
                                        }
                                        $("#canvasControlCorte").offcanvas(
                                            "hide"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        CantidadNovedadesPendientesCorte(item) {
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
        ActualizarNovedadesPendientesCorte(cantidad) {
            // El componente genérico emite la cantidad de novedades pendientes
            // para mantener actualizado el badge de la orden en el listado.
            this.$set(this.registroDetalleLine, "novedades_pendientes", cantidad);

            const totalPendientes = this.ordenes_produccion_radicados.reduce(
                (sum, orden) => sum + (orden.novedades_pendientes || 0),
                0
            );

            const radicado = this.control_corteold.find(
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
        AbrirOffcanvasNovedadesCorte(item) {
            // Abre el offcanvas de novedades. El componente genérico
            // comp-novedades-ordenes carga las novedades de la orden desde el
            // backend usando el proceso = '1' (Corte).
            this.mostrarComponenteNovedades = false;
            this.registroDetalleLine = item;
            this.$nextTick(() => {
                this.mostrarComponenteNovedades = true;
                $("#canvasNovedadesCorte").offcanvas("show");
            });
        },
        AbrirOffcanvasRecibirParcialesCorte(item, tipo) {
            this.mostrarComponente = false;
            let ordenCopia = { ...item };
            ordenCopia.formulario_calidad = this.parseMotivosDevolucion(
                ordenCopia.formulario_calidad
            );

            this.registroDetalleLine = ordenCopia;
            this.$nextTick(() => {
                this.tipo = tipo;
                this.mostrarComponente = true;
                $("#canvasControlCorte").offcanvas("show");
            });
        },
        ActualizarOrdenesProduccion(orden) {
            // Actualizar directamente el objeto con el id correspondiente
            this.ordenes_produccion_radicados =
                this.ordenes_produccion_radicados.map((item) =>
                    item.id === orden.id ? orden : item
                );
        },
        CambiarNavDetallesOrden(nav) {
            this.navDetallesOrden = nav;
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_corte = [];

            switch (this.estadoActivo) {
                case "en_proceso":
                    this.control_corte = this.control_corteold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    this.control_corte = this.control_corteold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    this.control_corte = this.control_corteold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "devolucion":
                    this.control_corte = this.control_corteold.filter(
                        (item) => item.estado == 4
                    );
                    break;
                case "todos":
                    this.control_corte = this.control_corteold.slice();
                    break;
                case "novedades_pendientes":
                    this.control_corte = this.control_corteold.filter(
                        (item) => (item.novedades_pendientes || 0) > 0
                    );
                    break;
            }

            if (this.estadoActivo === "novedades_pendientes") {
                this.OrdenarPorNovedadesPendientes(this.control_corte);
            } else {
                // Ordenar por consecutivo numérico
                this.control_corte.sort((a, b) => {
                    return parseInt(a.consecutivo) - parseInt(b.consecutivo);
                });
            }
        },

        AbrirModalAsignarCortador() {
            // 1. Filtrar solo los seleccionados
            this.ordenes_produccion_radicados_seleccionadas =
                this.ordenes_produccion_radicados.filter(
                    (item) => item.seleccionado
                );

            // 2. Asegurar que ids_cortador sea array (por si acaso)
            this.ordenes_produccion_radicados_seleccionadas.sort((a, b) => {
                let aLength = Array.isArray(a.ids_cortador)
                    ? a.ids_cortador.length
                    : 0;
                let bLength = Array.isArray(b.ids_cortador)
                    ? b.ids_cortador.length
                    : 0;
                return bLength - aLength; // Descendente
            });

            $("#sel_asignar_cortador").val("").trigger("change");

            // 3. Mostrar el modal y aplicar select2
            this.$nextTick(() => {
                $("#sel_asignar_cortador").select2({
                    dropdownParent: $("#modalAsignarCortador"),
                });
                $("#modalAsignarCortador").modal("show");
            });
        },
        ObtenerDatosXCortador(id_orden, ids_cortador) {
            // 1. Buscar la orden correspondiente
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );

            if (!orden) return;

            // 2. Asegurar que los IDs sean números
            let idsArray = ids_cortador.map((id) => parseInt(id));

            // 3. Comparar con los IDs actuales (si existen)
            let idsAnteriores = orden.ids_cortador || [];

            // Convertir ambos arrays en strings ordenados para comparar fácilmente
            let nuevos = [...idsArray].sort().join(",");
            let anteriores = [...idsAnteriores].sort().join(",");

            // 4. Asignar los nuevos IDs y nombres
            orden.ids_cortador = idsArray;

            let nombres = this.operariosCorte
                .filter((cortador) => idsArray.includes(cortador.id))
                .map((cortador) => cortador.name);

            orden.nombre_cortador = nombres.join(" - ");

            // 5. Solo guardar si hay diferencias
            if (
                (nuevos != anteriores && idsArray.length > 0) ||
                (anteriores.length > 0 && idsArray.length == 0)
            ) {
                this.GuardarCortadorControlCorte(idsArray, id_orden);
            }
        },

        GuardarCortadorControlCorte(ids_cortador, id_orden) {
            let registro = {
                ids_cortador: ids_cortador,
                id_orden: id_orden,
            };
            vue_global.ajax_peticion("GuardarCortadorControlCorte", registro, [
                (respuesta) => {
                    let id_radicado = respuesta.id_radicado;

                    if (id_radicado) {
                        // Filtrar todos los registros que tengan el mismo id_radicado y estado igual a 1
                        let controles = this.control_corte.filter(
                            (item) =>
                                item.id_radicado == id_radicado &&
                                item.estado == 1
                        );
                        // Actualizar el estado de cada uno a 2
                        controles.forEach((item) => {
                            item.estado = 2;
                        });
                    }
                    this.CambiarNav("en_proceso");
                    // Swal.fire({
                    //     icon: respuesta.Tipo,
                    //     title: respuesta.Titulo,
                    //     text: respuesta.Respuesta,
                    //     timer: 1000,
                    // });
                },
            ]);
        },
        AsignarCortador() {
            let ids_cortador = $("#sel_asignar_cortador").val();
            if (ids_cortador.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un cortador",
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
                    text: "¿Está seguro de asignar el cortador?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, asignar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        //tomar las ordenes seleccionar buscarlar en ordenes_produccion_radicados y asignarle los ids_cortador
                        for (const item of this
                            .ordenes_produccion_radicados_seleccionadas) {
                            // $("#sel_cortador" + item.id)
                            //     .val("")
                            //     .trigger("change");
                            $("#sel_cortador" + item.id)
                                .val(ids_cortador)
                                .trigger("change");
                        }

                        //cerrar el modal
                        $("#modalAsignarCortador").modal("hide");
                        this.ordenes_produccion_radicados_seleccionadas = [];
                    }
                });
        },
        GuardarDetalleControlCorte(ordenes) {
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
                    text: "¿Está seguro de confirmar que todas las órdenes se han cortado?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, confirmar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Si no es array, lo envolvemos directamente (sin Object.values)
                        if (!Array.isArray(ordenes)) {
                            ordenes = [ordenes];
                        }

                        // Procesar cada orden
                        for (const item of ordenes) {
                            item.cantidad =
                                parseFloat(item.cantidad_perfiles_total || 0) -
                                parseFloat(item.total_cortado || 0);
                            item.estado_corte = 2;
                            item.total_cortado =
                                Number(item.total_cortado) +
                                Number(item.cantidad);
                        }

                        const registro = {
                            fecha: this.registro.fecha,
                            ordenes: ordenes,
                        };

                        vue_global.ajax_peticion(
                            "GuardarDetalleControlCorte",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });
                                    if (respuesta.Tipo === "success") {
                                        this.ListarControlCorte();
                                        // this.Volver();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        GuardarMultiplesDetallesControlCorte() {
            //buscar e el array de this.ordenes_produccion_radicados los que esten seleccionados
            let ordenes_seleccionadas =
                this.ordenes_produccion_radicados.filter(
                    (item) => item.seleccionado
                );
            this.GuardarDetalleControlCorte(ordenes_seleccionadas);
        },
        convertirFecha(fechaISO) {
            if (!fechaISO) {
                return "";
            }
            // Definir los nombres abreviados de los meses en español
            const meses = [
                "ENE",
                "FEB",
                "MAR",
                "ABR",
                "MAY",
                "JUN",
                "JUL",
                "AGO",
                "SEP",
                "OCT",
                "NOV",
                "DIC",
            ];

            // Dividir la fecha en partes (año, mes, día)
            const [anio, mes, dia] = fechaISO.split("-");

            // Convertir el mes al formato deseado
            const mesAbreviado = meses[parseInt(mes, 10) - 1];

            // Retornar la fecha en el formato "DD MMM YYYY"
            return `${parseInt(dia, 10)} ${mesAbreviado} ${anio}`;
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
        getClasRadicado() {
            //pero si esta en null y o en 1 devolver warning
            let estado = this.ordenes_produccion_radicados.every(
                (item) => item.estado_corte == 2 || item.actividad == 0
            );
            if (estado) {
                return "accordion-success";
            }

            return "accordion-warning";
        },
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                },
            ]);
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
        },
        FiltrarOrdenesCorte() {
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
                resultado = this.control_corteold.filter((item) => {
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
                resultado = this.control_corteold.slice(); // Copiar todos los registros
            }

            // Ordenar por consecutivo como número
            resultado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_corte = resultado;
        },
        ListarDatosInicialesControlCorte() {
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
                modulo: "control-corte",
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
            return this.control_corteold.filter(
                (item) => (item.novedades_pendientes || 0) > 0
            ).length;
        },
        countSeleccionados() {
            return this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            ).length;
        },
        mostrarBtnCortado() {
            // Filtrar los seleccionados
            let seleccionados = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );

            if (seleccionados.length === 0) {
                return false; // No hay seleccionados, no mostramos nada
            }

            // Verificar que todos tengan cortador
            let tieneCortador = seleccionados.every(
                (item) => item.ids_cortador && item.ids_cortador.length > 0
            );

            // Verificar si alguno tiene estado_corte == 2
            let algunoTieneEstadoCorte2 = seleccionados.some(
                (item) => item.estado_corte == 2
            );

            // Mostrar solo si todos tienen cortador Y ninguno está en estado 2
            return tieneCortador && !algunoTieneEstadoCorte2;
        },
        mostrarBtnAsignarCortador() {
            // Filtrar los seleccionados
            let seleccionados = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );

            if (seleccionados.length == 0) {
                return false; // No hay seleccionados, no mostramos nada
            }

            // Verificar si alguno tiene estado_corte == 2
            let algunoTieneEstadoCorte2 = seleccionados.some(
                (item) => item.estado_corte == 2
            );
            // Mostrar solo si todos tienen cortador Y ninguno está en estado 2
            return !algunoTieneEstadoCorte2;
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarDatosInicialesControlCorte();
        this.ObtenerRolUsuario();
        this.ListarControlCorte();
        this.esDispositivoMovil();
        this.$nextTick(() => {
            $(".select2Filtro").select2({
                dropdownParent: $("#filtros"),
            });
        });
    },
});
