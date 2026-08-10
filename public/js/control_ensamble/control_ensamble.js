let vue_control_ensamble = new Vue({
    el: "#app",
    data: {
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            fecha: "",
            estado: "",
            id: "",
            id_radicado: "",
            adjuntos: [],
        },
        registroOrden: {
            formulario_calidad: "",
        },
        registroOperario: {
            id: "",
            nombre: "",
        },
        registroSolicitudMaterial: {},
        control_ensamble: [],
        control_ensambleold: [],
        operariosEnsamble: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicadosold: [],
        ordenes_produccion_radicados_seleccionadas: [],
        ordenes_produccion_radicados_responsables: [],
        adjuntosPlanosProduccion: [],
        radicados_solicitud_material: [],
        radicados_solicitud_materialold: [],
        obras: [],
        materiales: [],
        materialesold: [],
        materialesConfirmar: [],
        materialesConfirmarold: [],
        solicitudes_materiales: [],
        solicitudes_materialesold: [],
        solicitudes_materiales_lines: [],
        solicitudes_materiales_gestionadas: [],
        tipoUser: "",
        btnMostrar: "",
        estadoActivo: "creado",
        mostrarFiltros: false,
        isMobile: false,
        todos_seleccionados: false,
        mostrarComponente: false,
        debounceGuardarObservaciones: null,
        habilitarInputLiquidaccion: false,
        tipo: "",
        intentoValidacion: false,
        tabActivo: "radicados",
        vistaActiva: "",
        btnMostrarOrdenes: "",
        mostrarBuscarMaterial: false,
        tipoVistaMaterial: "",
        btnMostrarSolicitud: "",
        todo_material_seleccionado: false,
        estadoActivoMaterial: "creado",
        idSolicitudGenerada: null,
        intervalo: null, // aquí guardamos el id del intervalo
        vacible: true,
        mostrarSolicitud: false,
        mostrarComponenteAdjuntos: false,
        buscarAdjuntos: false,
        todas_ordenes_seleccionadas: false,
        mostrarComponenteNovedades: false,
        novedadOrden: {},
        mostrarFiltrosSolicitudesMaterial: false,
        guardandoSolicitud: false,
        /** Valor de #sel_obra antes de ir a solicitudes (el v-if destruye el DOM y Select2). */
        filtroObraEnsambleGuardado: null,
    },
    methods: {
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
                    if (
                        this.tipoUser == "ensamble" ||
                        this.tipoUser == "ensamblador"
                    ) {
                        this.vistaActiva = "listado_solicitudes_material";
                        this.iniciarIntervalo();
                        //     // this.vistaActiva = "solicitud_material";
                        //     // this.$nextTick(() => {
                        //     //     document.getElementById("digit-1").focus();
                        //     //     this.setupDigitNavigation();
                        //     // });
                    } else {
                        this.vistaActiva = "control_ensamble";
                        this.ListarControlEnsamble();
                        this.ListarDatosInicialesControlEnsamble();
                    }
                },
            ]);
        },
        iniciarIntervalo() {
            // ejecuta inmediatamente la primera vez si quieres
            if (this.vacible) {
                this.ListarSolicitudesGestionadas();
            }

            // luego cada 5 minutos (300000 ms)
            this.intervalo = setInterval(() => {
                if (this.vacible) {
                    this.ListarSolicitudesGestionadas();
                } else {
                    this.detenerIntervalo(); // si vacible cambia a false, paramos
                }
            }, 300000);
        },
        detenerIntervalo() {
            if (this.intervalo) {
                clearInterval(this.intervalo);
                this.intervalo = null;
                console.log("⏹ Intervalo detenido");
            }
        },
        MostrarValidacionCodigo(id) {
            document.querySelectorAll(".digit-input").forEach((input) => {
                input.value = "";
                input.style.border = "1px solid #E1E1E1";
            });
            document.getElementById("mensaje-error").textContent = "";
            this.idSolicitudGenerada = id;
            const modalEl = document.getElementById("validacion-codigo");

            const focusPIN = () => {
                const i = document.getElementById("digit-1");
                if (i) {
                    i.focus({ preventScroll: true });
                    i.select?.();
                }
                this.setupDigitNavigation();
            };

            // crea o reutiliza la instancia
            const modal = bootstrap.Modal.getOrCreateInstance(modalEl, {
                backdrop: "static",
                keyboard: false,
                focus: true,
            });

            // cuando el modal ya se mostró, ponemos el foco
            modalEl.addEventListener(
                "shown.bs.modal",
                () => {
                    requestAnimationFrame(focusPIN); // espera un frame y enfoca
                },
                { once: true }
            );

            modal.show();
        },
        ListarControlEnsamble() {
            this.control_ensamble = [];
            this.control_ensambleold = [];
            vue_global.ajax_peticion("ListarControlEnsamble", null, [
                (respuesta) => {
                    this.control_ensamble = respuesta.control_ensamble;
                    this.control_ensambleold = respuesta.control_ensamble;
                    this.operariosEnsamble = respuesta.operariosEnsamble;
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
                this.MostrarControlEnsamble(
                    idCompartido,
                    this.isMobile ? "movil" : "pc"
                );
            });
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_ensamble = [];

            if (!Array.isArray(this.control_ensambleold)) {
                console.warn(
                    "control_ensambleold no está definido o no es un array"
                );
                this.control_ensambleold = [];
            }

            let filtrado = [];

            switch (this.estadoActivo) {
                case "en_proceso":
                    filtrado = this.control_ensambleold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    filtrado = this.control_ensambleold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    filtrado = this.control_ensambleold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "devolucion":
                    filtrado = this.control_ensambleold.filter(
                        (item) => item.estado == 4
                    );
                    break;
                case "todos":
                    filtrado = this.control_ensambleold.slice(); // copiar todo
                    break;
                case "novedades_pendientes":
                    filtrado = this.control_ensambleold.filter(
                        (item) => (item.novedades_pendientes || 0) > 0
                    );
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

            this.control_ensamble = filtrado;
        },
        Volver(tipo) {
            this.btnMostrar = "";
            if (tipo == "movil") {
                $("#listado-control-ensamble-movil").css("display", "");
                $("#listado-control-ensamble-lines-movil").css(
                    "display",
                    "none"
                );
            } else {
                $("#listado-control-ensamble").css("display", "");
                $("#listado-control-ensamble-lines").css("display", "none");
            }
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
            this.reinicializarSelect2FiltrosEnsamble();
        },
        reinicializarSelect2FiltrosEnsamble() {
            const $filtros = $("#filtros");
            if (!$filtros.length || !$.fn.select2) {
                return;
            }
            $(".select2Filtro").each(function () {
                const $el = $(this);
                if ($el.hasClass("select2-hidden-accessible")) {
                    $el.select2("destroy");
                }
            });
            $(".select2Filtro").select2({
                dropdownParent: $filtros,
            });
            if (this.filtroObraEnsambleGuardado != null) {
                const $obra = $("#sel_obra");
                if ($obra.length) {
                    const guardado = this.filtroObraEnsambleGuardado;
                    this.filtroObraEnsambleGuardado = null;
                    $obra.val(guardado).trigger("change");
                }
            }
            if (
                Array.isArray(this.control_ensambleold) &&
                this.control_ensambleold.length
            ) {
                this.FiltrarOrdenesEnsamble();
            }
        },
        FiltrarOrdenesEnsamble() {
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
                resultado = this.control_ensambleold.filter((item) => {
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
                resultado = this.control_ensambleold.slice(); // copia completa
            }

            // Ordenar por consecutivo como número
            resultado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_ensamble = resultado;
        },

        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        SeleccionarTodos() {
            this.$nextTick(() => {
                for (const item of this.ordenes_produccion_radicados) {
                    item.seleccionado =
                        item.habilitadoEnsamble &&
                        item.estado_ensamble != 2 &&
                        item.actividad != 0
                            ? this.todos_seleccionados
                            : false;
                }
            });
        },
        ListarDatosInicialesControlEnsamble() {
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
        LimpiarRegistro() {
            this.registro = {
                nombre_obra: "",
                consecutivo_radicado: "",
                consecutivo: "",
                fecha: "",
                estado: "",
                id: "",
                id_radicado: "",
                adjuntos: [],
            };
        },
        MostrarControlEnsamble(id, tipo) {
            this.LimpiarRegistro();
            let registro = {
                id: id,
            };
            //buscar en this.control_ensamble y llenar this.registro con un find o filter
            this.registro = this.control_ensamble.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            vue_global.ajax_peticion("MostrarControlEnsamble", registro, [
                (respuesta) => {
                    this.todos_seleccionados = false;
                    this.btnMostrar = "Ver";
                    this.ordenes_produccion_radicados = structuredClone(
                        respuesta.ordenes_produccion_radicados
                    );

                    this.ordenes_produccion_radicadosold = structuredClone(
                        respuesta.ordenes_produccion_radicados
                    );

                    if (this.estadoActivo === "novedades_pendientes") {
                        this.OrdenarOrdenesPorNovedadesPendientes(
                            this.ordenes_produccion_radicados
                        );
                    }

                    if (tipo == "movil") {
                        $("#listado-control-ensamble-movil").css(
                            "display",
                            "none"
                        );
                        $("#listado-control-ensamble-lines-movil").css(
                            "display",
                            ""
                        );
                    } else {
                        $("#listado-control-ensamble").css("display", "none");
                        $("#listado-control-ensamble-lines").css("display", "");
                    }
                    this.$nextTick(() => {
                        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                        $('[data-bs-toggle="tooltip"]').tooltip();
                    });
                },
            ]);
        },
        AsignarResponsableEnsamble() {
            // 1. Validar y convertir el valor total de liquidación
            let valor_liquidacion_ensamble = $(
                "#txt_liquidacion_ensamble"
            ).val();
            if (valor_liquidacion_ensamble == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar el valor de liquidación",
                });
                return false;
            }
            valor_liquidacion_ensamble = String(valor_liquidacion_ensamble)
                .replace(/\./g, "")
                .replace(/,/g, ".");
            let numero_liquidacion = parseFloat(valor_liquidacion_ensamble);

            // 2. Construir el array de responsables
            const responsables = [];

            for (
                let index = 0;
                index < this.ordenes_produccion_radicados_responsables.length;
                index++
            ) {
                let item =
                    this.ordenes_produccion_radicados_responsables[index];

                let id_responsable = $("#sel_responsable" + index).val();
                if (id_responsable == "" || id_responsable == 0) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Debe seleccionar un responsable",
                    });
                    return false;
                }

                let valor_liquidacion = $(
                    "#txt_valor_liquidacion_responsable" + index
                ).val();
                if (valor_liquidacion == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Debe ingresar el valor de liquidación del responsable",
                    });
                    return false;
                }
                valor_liquidacion = String(valor_liquidacion)
                    .replace(/\./g, "")
                    .replace(/,/g, ".");

                // Guardar los datos en el objeto del array
                responsables.push({
                    id_responsable: parseInt(id_responsable),
                    valor_liquidacion: parseFloat(valor_liquidacion),
                });

                // También puedes guardar estos valores en `item` si quieres que quede en el array original
                item.id_responsable = id_responsable;
                item.valor_liquidacion = valor_liquidacion;
            }

            // 3. Confirmación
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
                    text: "¿Está seguro de asignar responsable/s?",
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
                            responsables: responsables,
                            id_orden: this.registroOrden.id,
                            valor_liquidacion_ensamble: numero_liquidacion,
                            observaciones: this.registroOrden.observaciones,
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableEnsamble",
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
                                        this.ListarControlEnsamble();
                                        this.CambiarNav("en_proceso");
                                        //buscar en ordenes_produccion_radicados y y en responsables guardar respuesta.responsables
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (orden) =>
                                                    orden.id ==
                                                    this.registroOrden.id
                                            );
                                        if (orden) {
                                            orden.responsables =
                                                respuesta.responsables;
                                            orden.valor_liquidacion_ensamble =
                                                numero_liquidacion;
                                            orden.estado_ensamble = 1;
                                            orden.nombres_responsables =
                                                respuesta.nombres_responsables;
                                            orden.observaciones =
                                                this.registroOrden.observaciones;
                                        }
                                        //actualizar el old
                                        let ordenold =
                                            this.ordenes_produccion_radicadosold.find(
                                                (orden) =>
                                                    orden.id ==
                                                    this.registroOrden.id
                                            );
                                        if (ordenold) {
                                            ordenold.responsables =
                                                respuesta.responsables;
                                            ordenold.valor_liquidacion_ensamble =
                                                numero_liquidacion;
                                            ordenold.estado_ensamble = 1;
                                            ordenold.nombres_responsables =
                                                respuesta.nombres_responsables;
                                            ordenold.observaciones =
                                                this.registroOrden.observaciones;
                                        }

                                        //cerrar el offcanvas
                                        $("#canvasControlEnsamble").offcanvas(
                                            "hide"
                                        );
                                    }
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
        AbrirModalAsignarEnsamblador() {
            // 1. Filtrar solo los seleccionados
            this.ordenes_produccion_radicados_seleccionadas =
                this.ordenes_produccion_radicados.filter(
                    (item) => item.seleccionado
                );

            // 2. Asegurar que ids_ensamblador sea array (por si acaso)
            this.ordenes_produccion_radicados_seleccionadas.sort((a, b) => {
                let aLength = Array.isArray(a.ids_ensamblador)
                    ? a.ids_ensamblador.length
                    : 0;
                let bLength = Array.isArray(b.ids_ensamblador)
                    ? b.ids_ensamblador.length
                    : 0;
                return bLength - aLength; // Descendente
            });

            $("#sel_asignar_ensamblador").val("").trigger("change");

            // 3. Mostrar el modal y aplicar select2
            this.$nextTick(() => {
                $("#sel_asignar_ensamblador").select2({
                    dropdownParent: $("#modalAsignarEnsamblador"),
                });
                $("#modalAsignarEnsamblador").modal("show");
            });
        },
        AsignarEnsambladorMultiple() {
            let ids_ensamblador = $("#sel_asignar_ensamblador").val();
            if (ids_ensamblador.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un ensamblador",
                });
                return false;
            }

            // Validar y preparar las órdenes con su liquidación
            let ordenes_a_enviar = [];

            let ordenes_seleccionadas =
                this.ordenes_produccion_radicados_seleccionadas.filter(
                    (orden) => orden.seleccionado
                );

            for (const orden of ordenes_seleccionadas) {
                let valor_liquidacion_ensamble = $(
                    "#txt_liquidacion_ensamble" + orden.id
                ).val();

                if (valor_liquidacion_ensamble == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Debe ingresar el valor de liquidación para la orden ${orden.orden_produccion}`,
                    });
                    return;
                }

                valor_liquidacion_ensamble = String(valor_liquidacion_ensamble)
                    .replace(/\./g, "")
                    .replace(/,/g, ".");

                let numero_liquidacion = parseFloat(valor_liquidacion_ensamble);

                // Guardar en orden para posible uso adicional
                orden.valor_liquidacion_ensamble = numero_liquidacion;

                // Agregar a la lista final
                ordenes_a_enviar.push({
                    id: orden.id,
                    valor_liquidacion_ensamble: numero_liquidacion,
                });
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
                    text: "¿Está seguro de asignar el ensamblador/es?",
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
                            ids_ensamblador: ids_ensamblador,
                            ordenes: ordenes_a_enviar, // <-- Aquí van id + liquidación
                        };

                        vue_global.ajax_peticion(
                            "AsignarEnsambladorMultiple",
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
                                        for (const ordenInfo of ordenes_a_enviar) {
                                            $("#sel_responsable" + ordenInfo.id)
                                                .val(ids_ensamblador)
                                                .trigger("change");

                                            let orden =
                                                this.ordenes_produccion_radicados.find(
                                                    (o) => o.id == ordenInfo.id
                                                );
                                            if (orden) {
                                                orden.estado_ensamble = 1;
                                                orden.nuevos_ensamblador = false;
                                            }
                                        }

                                        $("#modalAsignarEnsamblador").modal(
                                            "hide"
                                        );
                                        this.ListarControlEnsamble();
                                        this.CambiarNav("en_proceso");
                                        this.ordenes_produccion_radicados_seleccionadas =
                                            [];
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        GuardarEnsambladorControlEnsamble(ids_ensamblador, id_orden) {
            let registro = {
                ids_ensamblador: ids_ensamblador,
                id_orden: id_orden,
            };
            vue_global.ajax_peticion(
                "GuardarEnsambladorControlEnsamble",
                registro,
                [
                    (respuesta) => {
                        this.CambiarNav("en_proceso");
                    },
                ]
            );
        },
        ObtenerDatosXEnsamblador(id_orden, ids_ensamblador) {
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;

            let idsArray = ids_ensamblador
                .map((id) => parseInt(id))
                .filter(Boolean);
            let idsAnteriores = Array.isArray(orden.ids_ensamblador)
                ? orden.ids_ensamblador
                : [];

            let nuevos = [...idsArray].sort().join(",");
            let anteriores = [...idsAnteriores].sort().join(",");

            orden.ids_ensamblador = idsArray;

            let nombres = this.operariosEnsamble
                .filter((ensamblador) => idsArray.includes(ensamblador.id))
                .map((ensamblador) => ensamblador.name);

            orden.nombre_ensamblador = nombres.join(" - ");

            if (
                (nuevos != anteriores && idsArray.length > 0) ||
                (anteriores.length > 0 && idsArray.length == 0)
            ) {
                orden.nuevos_ensamblador = true;
            }
        },
        FinalizarEnsamble() {
            // La cantidad se ingresa una sola vez: los responsables trabajaron
            // todos sobre las mismas piezas, así que no se reparte entre ellos
            let cantidad = parseInt(this.registroOrden.cantidad_a_finalizar);
            let pendiente = parseInt(
                this.registroOrden.cantidad_pendiente_ensamble || 0
            );

            if (isNaN(cantidad) || cantidad <= 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar la cantidad de piezas ensambladas",
                });
                return false;
            }

            if (cantidad > pendiente) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text:
                        "La cantidad supera las piezas pendientes de ensamble (" +
                        pendiente +
                        ")",
                });
                return false;
            }

            const esParcial = cantidad < pendiente;
            // El destino se elige en la primera entrega; de ahí en adelante las
            // piezas siguen el mismo camino que las anteriores
            const destinoDefinido = parseInt(
                this.registroOrden.total_ensamblado || 0
            ) > 0;

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success", // Verde - Calidad
                    denyButton: "btn btn-info", // Azul - Silicona
                    cancelButton: "btn btn-danger me-2", // Rojo - Cancelar
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: esParcial
                        ? "Se registrarán " +
                          cantidad +
                          " piezas y quedarán " +
                          (pendiente - cantidad) +
                          " pendientes de ensamble. ¿Continuar?"
                        : "¿Está seguro de finalizar y enviar la orden?",
                    icon: "warning",
                    showCancelButton: true,
                    showDenyButton: !destinoDefinido,
                    confirmButtonText: destinoDefinido
                        ? "Sí, registrar"
                        : "Sí, Enviar a Calidad",
                    denyButtonText: "Sí, Enviar a Silicona",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed || result.isDenied) {
                        let registro = {
                            id_orden: this.registroOrden.id,
                            cantidad: cantidad,
                            actividad: result.isConfirmed ? 9 : 7,
                            origen: result.isConfirmed ? 1 : 2, // 1: Calidad, 2: Silicona
                            observaciones: this.registroOrden.observaciones,
                        };
                        vue_global.ajax_peticion(
                            "FinalizarEnsamble",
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
                                        this.ListarControlEnsamble();
                                        this.CambiarNav("en_proceso");
                                        const avance = respuesta.avance || {};
                                        // El estado lo decide el servidor: sigue en
                                        // proceso mientras queden piezas por ensamblar
                                        const estado =
                                            respuesta.estado_ensamble;
                                        // Actualizar la orden en la lista
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    this.registroOrden.id
                                            );
                                        if (orden) {
                                            orden.estado_ensamble = estado;
                                            orden.responsables =
                                                respuesta.responsables;
                                            orden.nombres_responsables =
                                                respuesta.nombres_responsables;
                                            orden.observaciones =
                                                this.registroOrden.observaciones;
                                            this.ActualizarAvanceEnsamble(
                                                orden,
                                                avance
                                            );
                                        }
                                        //actualizar el old
                                        let ordenold =
                                            this.ordenes_produccion_radicadosold.find(
                                                (o) =>
                                                    o.id ==
                                                    this.registroOrden.id
                                            );
                                        if (ordenold) {
                                            ordenold.estado_ensamble = estado;
                                            ordenold.responsables =
                                                respuesta.responsables;
                                            ordenold.nombres_responsables =
                                                respuesta.nombres_responsables;
                                            ordenold.observaciones =
                                                this.registroOrden.observaciones;
                                            this.ActualizarAvanceEnsamble(
                                                ordenold,
                                                avance
                                            );
                                        }
                                        this.registroOrden.estado_ensamble =
                                            estado;
                                        this.ordenes_produccion_radicados_responsables =
                                            respuesta.responsables;
                                        this.ActualizarAvanceEnsamble(
                                            this.registroOrden,
                                            avance
                                        );
                                        // La siguiente entrega vuelve a arrancar en
                                        // lo que quedó pendiente
                                        this.registroOrden.cantidad_a_finalizar =
                                            avance.pendiente > 0
                                                ? avance.pendiente
                                                : "";

                                        // Quedan piezas: el panel sigue abierto para
                                        // registrar la siguiente entrega
                                        if (avance.pendiente == 0) {
                                            $(
                                                "#canvasControlEnsamble"
                                            ).offcanvas("hide");
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ReenviarDevoluviones() {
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
                    text: "¿Está seguro de reenviar la orden a calidad?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, reenviar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: this.registroOrden.id,
                        };
                        vue_global.ajax_peticion(
                            "ReenviarDevoluviones",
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
                                        this.ListarControlEnsamble();

                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    this.registroOrden.id
                                            );
                                        if (orden) {
                                            orden.estado_ensamble = 2;
                                        }
                                        // Cerrar el offcanvas
                                        $("#canvasControlEnsamble").offcanvas(
                                            "hide"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        GuardarObservaciones(orden) {
            console.log(orden);
            let registro = {
                id_orden: orden.id,
                observaciones: orden.observaciones,
            };
            vue_global.ajax_peticion(
                "GuardarObservacionesControlEnsamble",
                registro,
                [
                    (respuesta) => {
                        // this.CambiarNav("en_proceso");
                        // Swal.fire({
                        //     icon: respuesta.Tipo,
                        //     title: respuesta.Titulo,
                        //     text: respuesta.Respuesta,
                        //     timer: 1500,
                        // });
                    },
                ]
            );
        },
        getClasRadicado() {
            //necesitoque busque en this.ordenes_produccion_radicados y me devuelva la clase
            //aegun las siguientes condiciones, si todos los estadoi_corte estan en 2, devolvera accordion-success,
            //pero si esta en null y o en 1 devolver warning
            let estado = this.ordenes_produccion_radicados.every(
                (item) => item.estado_ensamble == 2 || item.actividad == 0
            );
            if (estado) {
                return "accordion-success";
            }

            return "accordion-warning";
        },
        // Refleja en la orden el avance de piezas que devolvió el servidor, para no
        // tener que recargar el listado completo tras cada entrega
        ActualizarAvanceEnsamble(orden, avance) {
            if (!orden || !avance) return;
            this.$set(orden, "total_piezas_ensamble", avance.total);
            this.$set(orden, "total_ensamblado", avance.ensamblado);
            this.$set(orden, "cantidad_pendiente_ensamble", avance.pendiente);
            this.$set(orden, "ensamble_disponible", avance.disponible);
            this.$set(orden, "destino_ensamble", avance.destino);
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },
        CantidadNovedadesPendientesEnsamble(item) {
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
        ActualizarNovedadesPendientesEnsamble(cantidad) {
            // El componente genérico emite la cantidad de novedades pendientes
            // para mantener actualizado el badge de la orden en el listado.
            this.$set(this.novedadOrden, "novedades_pendientes", cantidad);

            const ordenEnListado = this.ordenes_produccion_radicados.find(
                (item) => item.id == this.novedadOrden.id
            );
            if (ordenEnListado && ordenEnListado !== this.novedadOrden) {
                this.$set(ordenEnListado, "novedades_pendientes", cantidad);
            }

            const totalPendientes = this.ordenes_produccion_radicados.reduce(
                (sum, orden) => sum + (orden.novedades_pendientes || 0),
                0
            );

            const radicado = this.control_ensambleold.find(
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
        AbrirOffcanvasNovedadesEnsamble(item) {
            // Abre el offcanvas de novedades. El componente genérico
            // comp-novedades-ordenes carga las novedades de la orden desde el
            // backend usando el proceso = '3' (Ensamble).
            this.mostrarComponenteNovedades = false;
            this.novedadOrden = item;
            this.$nextTick(() => {
                this.mostrarComponenteNovedades = true;
                $("#canvasNovedadesEnsamble").offcanvas("show");
            });
        },
        AbrirOffCanvasControlEnsamble(orden, tipo) {
            this.registroOrden = {};
            this.registroOrden.formulario_calidad = "";
            this.tipo = tipo;
            this.ordenes_produccion_radicados_responsables = [];
            this.ordenes_produccion_radicados_responsables = orden.responsables;
            $("#canvasControlEnsamble").offcanvas("show");
            $("#txt_liquidacion_ensamble").val("");
            // 1. Clonar el objeto original (shallow copy)
            let ordenCopia = { ...orden };

            // 👉 Solo si el tipo es 'devolucion'
            if (tipo == "devolucion") {
                // 2. Parsear el JSON solo si es string
                let formularioCalidad =
                    typeof ordenCopia.formulario_calidad === "string"
                        ? JSON.parse(ordenCopia.formulario_calidad)
                        : ordenCopia.formulario_calidad;

                // 3. Filtrar el array: solo mantener los objetos donde no == 1
                formularioCalidad = formularioCalidad.filter(
                    (item) => item.no == 1
                );

                // 4. Asignar la copia modificada al objeto destino
                ordenCopia.formulario_calidad = formularioCalidad;
            }

            // Arranca en lo que falta, que es el caso normal: se finaliza todo lo
            // pendiente y solo se baja el número cuando la entrega es parcial. Se
            // declara antes de asignar la orden para que Vue la siga (una propiedad
            // agregada después no sería reactiva)
            ordenCopia.cantidad_a_finalizar =
                ordenCopia.cantidad_pendiente_ensamble > 0
                    ? ordenCopia.cantidad_pendiente_ensamble
                    : "";

            // Asignar la orden final
            this.registroOrden = ordenCopia;

            if (this.ordenes_produccion_radicados_responsables.length == 0) {
                this.ordenes_produccion_radicados_responsables = [];
                this.AgregarResponsable();
                this.$nextTick(() => {
                    $("#sel_responsable0").val(0).trigger("change");
                });
            } else {
                $(".select2Ensamble").each(function () {
                    if ($(this).hasClass("select2-hidden-accessible")) {
                        $(this).select2("destroy");
                    }
                });
                this.$nextTick(() => {
                    $(".select2Ensamble").select2({
                        dropdownParent: $("#canvasControlEnsamble"),
                    });
                    vue_global.numeralFormatting(".liqui-responsable");

                    // asignar el valo de liquidacion
                    $("#txt_liquidacion_ensamble").val(
                        this.FormatearNumeroMostrar(
                            orden.valor_liquidacion_ensamble
                        )
                    );
                    //recorrer el array de ordenes_produccion_radicados_responsables y con jquery asinar
                    this.ordenes_produccion_radicados_responsables.forEach(
                        (responsable, index) => {
                            $("#sel_responsable" + index)
                                .val(responsable.id_responsable)
                                .trigger("change");
                            $("#txt_valor_liquidacion_responsable" + index).val(
                                this.FormatearNumeroMostrar(
                                    responsable.valor_liquidacion
                                )
                            );
                        }
                    );
                    this.habilitarInputLiquidaccion = true;
                    // this.CalcularLiquidacionPorResponsable();
                });
            }
        },
        AgregarResponsable() {
            // 3) Agrego la nueva fila usando solo esos operariosDisponibles
            this.ordenes_produccion_radicados_responsables.push({
                id_responsable: "",
                valor_liquidacion: "",
            });
            if ($(".select2Ensamble").hasClass("select2-hidden-accessible")) {
                $(".select2Ensamble").select2("destroy");
            }
            this.$nextTick(() => {
                $(".select2Ensamble").select2({
                    dropdownParent: $("#canvasControlEnsamble"),
                });
                vue_global.numeralFormatting(".liqui-responsable");
                this.CalcularLiquidacionPorResponsable();
                console.log(
                    this.ordenes_produccion_radicados_responsables.length - 1
                );
                $(
                    "#sel_responsable" +
                        this.ordenes_produccion_radicados_responsables.length -
                        1
                )
                    .val(0)
                    .trigger("change");
            });
        },

        EliminarResponsable(index) {
            //retorne una alerta solo hay un registro y lo quieren eliminar
            if (this.ordenes_produccion_radicados_responsables.length == 1) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No se puede eliminar el último responsable.",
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
                    text: "¿Está seguro de eliminar este responsable?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, eliminar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        if (
                            this.ordenes_produccion_radicados_responsables
                                .length > 1
                        ) {
                            this.ordenes_produccion_radicados_responsables.splice(
                                index,
                                1
                            );
                        }
                        // 3) Reinicializo select2 y recálculo liquidación
                        $(".select2Ensamble").each(function () {
                            if ($(this).hasClass("select2-hidden-accessible")) {
                                $(this).select2("destroy");
                            }
                        });
                        this.$nextTick(() => {
                            this.CalcularLiquidacionPorResponsable();
                            $(".select2Ensamble").select2({
                                dropdownParent: $("#canvasControlEnsamble"),
                            });
                        });
                    }
                });
        },
        CalcularLiquidacionPorResponsable() {
            let valor_liquidacion_ensamble = $(
                "#txt_liquidacion_ensamble"
            ).val();

            // Si está vacío, deshabilita los inputs y limpia
            if (
                !valor_liquidacion_ensamble ||
                valor_liquidacion_ensamble.trim() == ""
            ) {
                this.habilitarInputLiquidaccion = false;

                this.ordenes_produccion_radicados_responsables.forEach(
                    (responsable, index) => {
                        $("#txt_valor_liquidacion_responsable" + index).val("");
                    }
                );

                return;
            }

            // Normalizar formato
            valor_liquidacion_ensamble = String(valor_liquidacion_ensamble)
                .replace(/\./g, "")
                .replace(/,/g, ".");

            let numero_liquidacion = parseFloat(valor_liquidacion_ensamble);

            // Si no es un número válido
            if (isNaN(numero_liquidacion) || numero_liquidacion <= 0) {
                this.habilitarInputLiquidaccion = false;

                this.ordenes_produccion_radicados_responsables.forEach(
                    (responsable, index) => {
                        $("#txt_valor_liquidacion_responsable" + index).val("");
                    }
                );
                return;
            }

            // ✅ En este punto la liquidación es válida
            this.habilitarInputLiquidaccion = true;

            let cantidad_responsables =
                this.ordenes_produccion_radicados_responsables.length;
            if (cantidad_responsables == 0) return;

            let liquidacion_por_responsable = (
                numero_liquidacion / cantidad_responsables
            ).toFixed(2);

            this.ordenes_produccion_radicados_responsables.forEach(
                (responsable, index) => {
                    $("#txt_valor_liquidacion_responsable" + index).val(
                        this.FormatearNumeroMostrar(liquidacion_por_responsable)
                    );
                    responsable.valor_liquidacion = liquidacion_por_responsable;
                }
            );
        },
        Buscar() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();

            if (dato == "") {
                this.ordenes_produccion_radicados = structuredClone(
                    this.ordenes_produccion_radicadosold
                );
                return false;
            }

            if (this.ordenes_produccion_radicadosold.length === 0) {
                this.ordenes_produccion_radicadosold = structuredClone(
                    this.ordenes_produccion_radicados
                );
            }

            let personas = this.ordenes_produccion_radicadosold;
            let personasFiltradas = $.grep(personas, (persona) => {
                for (let propiedad in persona) {
                    if (persona[propiedad] != null) {
                        let valor = persona[propiedad].toString().toLowerCase();

                        // Verificación directa
                        if (valor.indexOf(dato) !== -1) {
                            return true;
                        }

                        // Caso 1: búsqueda de estructura sin importar ceros a la izquierda
                        if (propiedad == "numero_estructura") {
                            let valorSinCeros = valor.replace(/^0+/, "");
                            let datoSinCeros = dato.replace(/^0+/, "");
                            if (valorSinCeros.indexOf(datoSinCeros) !== -1) {
                                return true;
                            }
                        }

                        // Caso 2: búsqueda en valor_liquidacion_ensamble con formato de moneda
                        if (propiedad == "valor_liquidacion_ensamble") {
                            let numero = parseFloat(persona[propiedad]);
                            if (!isNaN(numero)) {
                                let formatoPunto = numero.toLocaleString(
                                    "es-CO",
                                    {
                                        minimumFractionDigits: 0,
                                        maximumFractionDigits: 0,
                                    }
                                );
                                let formatoComaDecimal = numero.toLocaleString(
                                    "es-CO",
                                    {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    }
                                );

                                if (
                                    formatoPunto.indexOf(dato) !== -1 ||
                                    formatoComaDecimal.indexOf(dato) !== -1
                                ) {
                                    return true;
                                }
                            }
                        }
                    }
                }

                // Caso 3: búsqueda por estado (según reglas visuales)
                let estado = "";
                if (persona.actividad == 0) {
                    estado = "anulado";
                } else if (!persona.habilitadoEnsamble) {
                    estado = "pendiente en troquelado";
                } else if (
                    persona.estado_ensamble == 2 &&
                    persona.habilitadoEnsamble &&
                    persona.actividad != 0
                ) {
                    estado = "finalizado";
                } else if (
                    (!persona.estado_ensamble ||
                        persona.estado_ensamble == 0 ||
                        persona.estado_ensamble == 1) &&
                    persona.habilitadoEnsamble &&
                    persona.actividad != 0
                ) {
                    estado = "pendiente";
                }

                if (estado.includes(dato)) {
                    return true;
                }

                return false;
            });

            this.ordenes_produccion_radicados =
                structuredClone(personasFiltradas);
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
                }
            });
        },
        ValidarPIN() {
            this.intentoValidacion = true;
            let pin = "";
            let valido = true;
            let primerVacio = null;

            for (let i = 1; i <= 4; i++) {
                const input = $(`#digit-${i}`);
                const valor = input.val().trim();

                if (valor == "") {
                    input.css("border", "1px solid #f06548");
                    if (!primerVacio) primerVacio = input;
                    valido = false;
                } else {
                    input.css("border", "1px solid #E1E1E1");
                    pin += valor;
                }
            }

            if (!valido) {
                $("#mensaje-error").text("Completa el PIN antes de continuar.");
                if (primerVacio) primerVacio.focus();
                return;
            }
            $("#mensaje-error").text("");
            let registro = { pin: pin };
            this.registroOperario = {
                id: "",
                nombre: "",
            };
            vue_global.ajax_peticion("ValidarPIN", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        if (this.idSolicitudGenerada != null) {
                            this.tabActivo = "solicitudes";
                            this.estadoActivoMaterial = "en_proceso";
                            if (
                                this.solicitudes_materiales_gestionadas.some(
                                    (solicitud) =>
                                        solicitud.id ==
                                            this.idSolicitudGenerada &&
                                        solicitud.id_solicitante ==
                                            respuesta.registroOperario.id
                                )
                            ) {
                                this.mostrarSolicitud = true;
                            } else {
                                this.mostrarSolicitud = false;
                                $("#mensaje-error").text(
                                    "Lo sentimos, usted no es el responsable de la solicitud."
                                );
                                $(".digit-input").each(function () {
                                    $(this).css("border", "1px solid #f06548");
                                });
                                return false;
                            }
                        }
                        this.detenerIntervalo();
                        this.vistaActiva = "solicitud_material";
                        this.registroOperario = respuesta.registroOperario;
                        this.ListarSolicitudesMateriales();
                        this.ListarRadicadosSolicitudMateriales();
                        $("#mensaje-error").text("");
                        this.intentoValidacion = false;
                        // $("#validacion-codigo").addClass("oculto");
                        $("#validacion-codigo").modal("hide");

                        // $("#listado-principal").removeClass("oculto");
                        // $("#barraSuperiorSolicitud").removeClass("oculto");
                    } else {
                        $(".digit-input").each(function () {
                            $(this).css("border", "1px solid #f06548");
                        });

                        // Activar modo validación para que al modificar, se actualicen correctamente
                        this.intentoValidacion = true;
                        $("#mensaje-error").text(respuesta.Respuesta);
                    }
                },
            ]);
        },
        setupDigitNavigation() {
            const inputs = document.querySelectorAll(".digit-input");

            inputs.forEach((input, index) => {
                // Solo permitir números y teclas útiles
                input.addEventListener("keydown", (e) => {
                    const allowedKeys = [
                        "Backspace",
                        "ArrowLeft",
                        "ArrowRight",
                        "Tab",
                    ];

                    if (
                        !allowedKeys.includes(e.key) &&
                        !(e.key >= "0" && e.key <= "9")
                    ) {
                        e.preventDefault();
                    }

                    if (e.key == "Backspace" && !input.value && index > 0) {
                        inputs[index - 1].focus();
                    }

                    if (e.key == "ArrowLeft" && index > 0) {
                        inputs[index - 1].focus();
                        e.preventDefault();
                    }

                    if (e.key == "ArrowRight" && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                        e.preventDefault();
                    }
                });

                input.addEventListener("input", (e) => {
                    input.value = input.value.replace(/[^0-9]/g, "");
                    const value = input.value.trim();
                    const inputsArray = Array.from(inputs);
                    const allFilled = inputsArray.every(
                        (inp) => inp.value.trim() != ""
                    );
                    const errorDiv = document.getElementById("mensaje-error");

                    if (this.intentoValidacion) {
                        // Revalidar todos los inputs: grises si llenos, rojos si vacíos
                        inputsArray.forEach((inp) => {
                            if (inp.value.trim() != "") {
                                inp.style.border = "1px solid #E1E1E1";
                            } else {
                                inp.style.border = "1px solid #f06548";
                            }
                        });

                        if (allFilled) {
                            errorDiv.innerText = "";
                        } else {
                            errorDiv.innerText =
                                "Completa el PIN antes de continuar.";
                        }
                    }

                    if (value && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                });
            });
        },
        // CambiarTab(tab) {
        //     this.tabActivo = tab;
        // },
        MostrarSolicitudMaterial() {
            const $selObra = $("#sel_obra");
            if ($selObra.length) {
                this.filtroObraEnsambleGuardado = $selObra.val();
            }
            this.vistaActiva = "solicitud_material";
            this.ListarRadicadosSolicitudMateriales();
            this.ListarSolicitudesMateriales();
            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
            this.$nextTick(() => {
                // $("#validacion-codigo").addClass("oculto");
                $("#listado-principal").removeClass("oculto");
                $("#barraSuperiorSolicitud").removeClass("oculto");
                //destruir y inicializar el tootip
                $('[data-bs-toggle="tooltip"]').tooltip();
            });
        },
        VolverVistaPrincipal() {
            console.log("entro");
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            this.vistaActiva = "control_ensamble";
            this.intentoValidacion = false;
            // this.tabActivo = "radicados";
        },
        VolverSolicitudMaterial() {
            $("#listado-ordenes").addClass("oculto");
            $("#listado-principal").removeClass("oculto");
            this.btnMostrar = "";
        },
        VolverListadoSolicitudMaterial() {
            this.btnMostrarSolicitud = "";
            this.btnMostrar = "";
            $("#detalle-solicitud").addClass("oculto");
            $("#listado-principal").removeClass("oculto");
        },
        SeleccionarRadicado(radicado) {
            this.LimpiarRegistro();
            let registro = {
                id: radicado.id,
                tipoUser: this.tipoUser,
                idUsuario: this.registroOperario.id,
            };
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            this.materialesold = [];
            this.btnMostrar = "crear";
            this.todas_ordenes_seleccionadas = false;
            vue_global.ajax_peticion("MostrarOrdenesRadicado", registro, [
                (respuesta) => {
                    let ultimoConsecutivo =
                        this.solicitudes_materialesold.length > 0
                            ? Math.max(
                                  ...this.solicitudes_materialesold.map(
                                      (item) => parseInt(item.consecutivo || 0)
                                  )
                              )
                            : 0;
                    let consecutivo = (ultimoConsecutivo + 1)
                        .toString()
                        .padStart(3, "0");
                    this.registro = {
                        id: radicado.id,
                        id_radicado: radicado.id_radicado,
                        consecutivo: consecutivo,
                        fecha: respuesta.fecha,
                        estado: 1,
                        consecutivo_radicado: radicado.consecutivo_radicado,
                        nombre_obra: radicado.nombre_obra,
                        adjuntos: [],
                    };
                    this.ordenes_produccion_radicados = structuredClone(
                        respuesta.ordenes_produccion_radicados
                    );
                    this.ordenes_produccion_radicadosold = structuredClone(
                        respuesta.ordenes_produccion_radicados
                    );
                    this.materialesold = structuredClone(respuesta.materiales);
                    $("#modalSeleccionarRadicado").modal("hide");
                    $("#listado-ordenes").removeClass("oculto");
                    $("#barraSuperiorSolicitud").removeClass("oculto");
                    $("#listado-principal").addClass("oculto");
                },
            ]);
        },
        ListarRadicadosSolicitudMateriales() {
            let registro = {
                tipoUser: this.tipoUser,
                idUsuario: this.registroOperario.id,
            };
            this.radicados_solicitud_material = [];
            this.radicados_solicitud_materialold = [];
            vue_global.ajax_peticion(
                "ListarRadicadosSolicitudMateriales",
                registro,
                [
                    (respuesta) => {
                        this.radicados_solicitud_material = respuesta.radicados;
                        this.radicados_solicitud_materialold =
                            respuesta.radicados;
                    },
                ]
            );
        },
        ListarSolicitudesMateriales() {
            let filtro = {
                codigo_solicitud: $("#txt_cod_solicitud_filtro_solicitudes_material").val(),
                codigo_radicado: $("#txt_cod_rad_filtro_solicitudes_material").val(),
                referencia_material: $("#txt_referencia_material_filtro_solicitudes_material").val(),
                descripcion_material: $("#txt_descripcion_material_filtro_solicitudes_material").val(),
            };
            if(filtro.codigo_solicitud || filtro.codigo_radicado || filtro.referencia_material || filtro.descripcion_material){
                this.estadoActivoMaterial = "todos";
            }
            let registro = {
                tipoUser: this.tipoUser,
                idUsuario: this.registroOperario.id,
                filtro: filtro,
            };
            this.solicitudes_materiales = [];
            this.solicitudes_materialesold = [];
            vue_global.ajax_peticion("ListarSolicitudesMateriales", registro, [
                (respuesta) => {
                    this.solicitudes_materiales =
                        respuesta.solicitudes_materiales;
                    this.solicitudes_materialesold =
                        respuesta.solicitudes_materiales;
                    this.CambiarEstadoMaterial(this.estadoActivoMaterial);
                    if (this.mostrarSolicitud == true) {
                        this.MostrarSolicitud(this.idSolicitudGenerada);
                    }
                },
            ]);
        },
        AbrirFormularioSolicitudadMaterial(orden) {
            // 1) Resetear selección y cantidad solicitada en materialesold
            this.materialesold.forEach((m) => {
                m.seleccionado = false;
                m.cantidad_solicitada = 0;
            });

            // 2) Mapear cantidades solicitadas desde la orden hacia materialesold
            if (Array.isArray(orden.materiales)) {
                orden.materiales.forEach((matOrden) => {
                    const mat = this.materialesold.find(
                        (m) => m.id == matOrden.id
                    );
                    if (mat) {
                        mat.cantidad_solicitada =
                            matOrden.cantidad_solicitada || 0;
                        mat.seleccionado = !!mat.cantidad_solicitada;
                    }
                });
            }

            // 3) Recalcular cantidades disponibles (cantidad) en materialesold
            this.materialesold.forEach((mat) => {
                let totalSolicitado = 0;

                // recorrer TODAS las órdenes, excepto la actual
                this.ordenes_produccion_radicados.forEach((o) => {
                    if (o.id != orden.id) {
                        o.materiales.forEach((m) => {
                            if (m.id == mat.id) {
                                totalSolicitado += Number(
                                    m.cantidad_solicitada || 0
                                );
                            }
                        });
                    }
                });

                // disponible = stock inicial - lo solicitado en OTRAS órdenes
                mat.cantidad = mat.cantidadold - totalSolicitado;
                if (mat.cantidad < 0) mat.cantidad = 0;
            });

            // 4) Ordenar: primero los que tengan stock disponible (> 0)
            this.materiales = [...this.materialesold].sort((a, b) => {
                return (b.cantidad > 0 ? 1 : 0) - (a.cantidad > 0 ? 1 : 0);
            });

            // 5) Guardar orden y abrir offcanvas
            this.tipoVistaMaterial = "cantidadesMaterial";
            this.registroOrden = orden;
            $("#canvasFormularioSolicitudMaterial").offcanvas("show");

            // 6) Post-render: formatear y setear inputs
            this.$nextTick(() => {
                vue_global.numeralFormatting(".formato-miles");

                this.materiales.forEach((mat) => {
                    const $inp = $("#txt_cantidad_solicitada_" + mat.id);
                    $inp.val(
                        mat.cantidad_solicitada > 0
                            ? this.FormatearNumeroMostrar(
                                  mat.cantidad_solicitada
                              )
                            : ""
                    );
                });
            });
        },
        AbrirFormularioOrdenesSeleccionadas() {
            // 1) Resetear selección y cantidad solicitada en materialesold
            this.materialesold.forEach((m) => {
                m.seleccionado = false;
                m.cantidad_solicitada = 0;
            });

            // 2) Mapear cantidades solicitadas desde la orden seleccionada hacia materialesold
            // Procesar solo las órdenes seleccionadas del array "ordenes_produccion_radicadosold"
            this.ordenes_produccion_radicados
                .filter((orden) => orden.seleccionado)
                .forEach((orden, idxOrden) => {
                    console.log(
                        `Procesando orden seleccionada ${idxOrden}: id=${orden.id}`
                    );
                    if (Array.isArray(orden.materiales)) {
                        orden.materiales.forEach((matOrden) => {
                            const mat = this.materialesold.find(
                                (m) => m.id == matOrden.id
                            );
                            if (mat) {
                                const cantidadAnterior =
                                    mat.cantidad_solicitada;
                                const cantidadSumar =
                                    Number(matOrden.cantidad_solicitada) || 0;
                                mat.cantidad_solicitada += cantidadSumar;

                                console.log(
                                    `Material id=${mat.id} | orden id=${orden.id} | cantidad anterior=${cantidadAnterior} | cantidad a sumar=${cantidadSumar} | total acumulado=${mat.cantidad_solicitada}`
                                );
                            } else {
                                console.log(
                                    `Material id=${matOrden.id} no encontrado en materialesold`
                                );
                            }
                        });
                    }
                });

            // 3) Ordenar: primero los que tengan stock disponible (> 0)
            this.materiales = [...this.materialesold].sort((a, b) => {
                return (b.cantidad > 0 ? 1 : 0) - (a.cantidad > 0 ? 1 : 0);
            });

            $("#canvasFormularioSolicitudMaterial").offcanvas("show");
            this.tipoVistaMaterial = "ordenesSeleccionadas";

            // 4) Post-render: formatear y setear inputs
            this.$nextTick(() => {
                vue_global.numeralFormatting(".formato-miles");

                this.materiales.forEach((mat) => {
                    const $inp = $("#txt_cantidad_solicitada_" + mat.id);
                    $inp.val(
                        mat.cantidad_solicitada > 0
                            ? this.FormatearNumeroMostrar(
                                  mat.cantidad_solicitada
                              )
                            : ""
                    );
                });
            });
        },

        ContinuarSolicitud() {
            this.materialesConfirmar = [];
            this.materialesConfirmarold = [];
            const copiaMateriales = JSON.parse(
                JSON.stringify(this.materialesold)
            );
            this.materialesConfirmar = copiaMateriales.filter(
                (material) => material.cantidad_solicitada > 0
            );
            this.materialesConfirmarold = JSON.parse(
                JSON.stringify(this.materialesConfirmar)
            );
            if (this.materialesConfirmarold.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar una cantidad válida para al menos un material antes de continuar.",
                });
                return false;
            }
            this.tipoVistaMaterial = "confirmarMaterial";
        },
        EnviarSolicitudMaterial() {
            for (const material of this.materialesConfirmarold) {
                if (
                    !material.cantidad ||
                    material.cantidad <= 0 ||
                    isNaN(material.cantidad)
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Por Favor, Ingrese Cantidad Para El Material: ${material.referencia}.`,
                    });
                    return false;
                }
            }
            //mostrar alerta de confirmacion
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
                    text: "¿Está seguro de enviar la solicitud de materiales?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, enviar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_radicado: this.registro.id_radicado,
                            id_orden: this.registroOrden.id,
                            materiales: this.materialesConfirmarold,
                            idUsuario: this.registroOperario.id,
                        };
                        vue_global.ajax_peticion(
                            "EnviarSolicitudMaterial",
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
                                        this.ListarSolicitudesMateriales();
                                        this.materialesConfirmarold.forEach(
                                            (material) => {
                                                let seleccionado =
                                                    this.materialesold.find(
                                                        (m) =>
                                                            m.id == material.id
                                                    );
                                                if (seleccionado) {
                                                    // Asegurar que ambos valores sean numéricos
                                                    const cantidadSolicitar =
                                                        Number(
                                                            material.cantidad_solicitada
                                                        ) || 0;
                                                    const cantidadOriginal =
                                                        Number(
                                                            seleccionado.cantidad
                                                        ) || 0;
                                                    // Hacer la resta sin dejar negativo
                                                    seleccionado.cantidad =
                                                        Math.max(
                                                            0,
                                                            cantidadOriginal -
                                                                cantidadSolicitar
                                                        );
                                                    seleccionado.cantidad_solicitada = 0;
                                                }
                                            }
                                        );
                                        //buscar en ordenes_produccion_radicados el id de la orden y actualizar el campo de cantidad_solicitudes
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    this.registroOrden.id
                                            );
                                        if (orden) {
                                            orden.cantidad_solicitudes =
                                                Number(
                                                    orden.cantidad_solicitudes ||
                                                        0
                                                ) + 1;
                                        }
                                        $(
                                            "#canvasFormularioSolicitudMaterial"
                                        ).offcanvas("hide");
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        BuscarMaterial() {
            let dato = $("#txt_busqueda_material").val().toLowerCase();
            if (dato == "") {
                this.materiales = this.materialesold;
                // Asignar cantidad a los inputs al restaurar lista completa
                this.$nextTick(() => {
                    this.materiales.forEach((material) => {
                        $("#txt_cantidad_solicitada_" + material.id).val(
                            material.cantidad_solicitada > 0
                                ? this.FormatearNumeroMostrar(
                                      material.cantidad_solicitada
                                  )
                                : ""
                        );
                    });
                });
                return false;
            }

            if (this.materialesold.length == 0) {
                this.materialesold = this.materiales;
            }

            let personas = this.materialesold;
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
            this.materiales = personasFiltradas;

            // 👇 Después de actualizar la lista, asignar los valores al input
            this.$nextTick(() => {
                this.materiales.forEach((material) => {
                    $("#txt_cantidad_solicitada_" + material.id).val(
                        material.cantidad_solicitada > 0
                            ? this.FormatearNumeroMostrar(
                                  material.cantidad_solicitada
                              )
                            : ""
                    );
                });
            });
        },

        // BuscarMaterial() {
        //     let dato = $("#txt_busqueda_material").val().toLowerCase();
        //     if (dato == "") {
        //         this.materiales = this.materialesold;
        //         return false;
        //     }
        //     if (this.materialesold.length == 0) {
        //         this.materialesold = this.materiales;
        //     }
        //     let personas = this.materialesold;
        //     let personasFiltradas = $.grep(personas, function (persona) {
        //         for (let propiedad in persona) {
        //             if (persona[propiedad] != null) {
        //                 if (
        //                     persona[propiedad]
        //                         .toString()
        //                         .toLowerCase()
        //                         .indexOf(dato) !== -1
        //                 ) {
        //                     return true;
        //                 }
        //             }
        //         }
        //         return false;
        //     });
        //     this.materiales = personasFiltradas;
        // },
        BuscarMaterialConfirmar() {
            let dato = $("#txt_busqueda_material_confirmar")
                .val()
                .toLowerCase();
            if (dato == "") {
                this.materialesConfirmar = this.materialesConfirmarold;
                return false;
            }
            if (this.materialesConfirmarold.length == 0) {
                this.materialesConfirmarold = this.materialesConfirmar;
            }
            let personas = this.materialesConfirmarold;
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
            this.materialesConfirmar = personasFiltradas;
        },
        CambiarValorCantidad(material, tipo) {
            const $input = $("#txt_cantidad_solicitar" + material.id);
            let valor = parseFloat($input.val()) || 0; // Lee el valor actual del input

            if (tipo == "sumar" && valor < material.cantidad) {
                valor++;
            } else if (tipo == "restar" && valor > 0) {
                valor--;
            }

            // Actualizar input en el DOM
            $input.val(valor);

            // Actualizar el objeto material
            material.cantidad_solicitada = valor;

            // Sincronizar con materialesold
            const old = this.materialesold.find((m) => m.id == material.id);
            if (old) old.cantidad_solicitada = valor;
        },
        CambiarValorCantidad(material, accion) {
            const input = document.getElementById(
                `txt_cantidad_solicitada_${material.id}`
            );

            // Convertir a string y limpiar formato antes de parsear
            let valorStr = String(input.value || "")
                .replace(/\./g, "") // quitar puntos
                .replace(",", "."); // cambiar coma por punto

            let cantidad = parseFloat(valorStr);
            if (isNaN(cantidad)) cantidad = 0;

            if (accion == "sumar" && material.cantidad > cantidad) {
                cantidad += 1;
            } else if (accion == "restar" && cantidad > 0) {
                cantidad -= 1;
            }

            // Si quieres mantener formato de número normal (sin miles)
            input.value = this.FormatearNumeroMostrar(cantidad);

            // Validar después de cambiar
            this.ValidarCantidad(material);
        },
        ValidarCantidad(material) {
            let input = document.getElementById(
                `txt_cantidad_solicitada_${material.id}`
            );
            let valorOriginal = String(input.value || "");

            // Detectar si hay caracteres no permitidos
            if (/[^0-9.,\s]/.test(valorOriginal)) {
                console.log(valorOriginal);
                // Limpiar y actualizar el input antes de seguir
                valorOriginal = valorOriginal.replace(/[^0-9.,\s]/g, "");
                input.value = valorOriginal; // Mostrarlo limpio de inmediato
            }

            // Ahora quitar puntos de miles y convertir coma a punto decimal
            let cantidad = valorOriginal
                .replace(/\./g, "") // quitar puntos (miles)
                .replace(",", "."); // cambiar coma por punto decimal

            if (cantidad > material.cantidad) {
                cantidad = material.cantidad;
                input.value = this.FormatearNumeroMostrar(cantidad);
            }

            // Actualizar el objeto
            material.cantidad_solicitada = cantidad;

            // También actualizar para reflejar los cambios
            const materialOriginal = this.materialesold.find(
                (p) => p.id == material.id
            );
            if (materialOriginal) {
                materialOriginal.cantidad_solicitada = cantidad;
            }
        },
        // ValidarCantidad(material, id_orden) {
        //     let input = document.getElementById(
        //         `txt_cantidad_solicitar${id_orden}${material.id}`
        //     );
        //     let valorOriginal = String(input.value || "0");

        //     // 1. Limpiar caracteres no permitidos
        //     if (/[^0-9.,]/.test(valorOriginal)) {
        //         valorOriginal = valorOriginal.replace(/[^0-9.,]/g, "");
        //         input.value = valorOriginal;
        //     }

        //     // 2. Normalizar formato
        //     let cantidadStr = valorOriginal
        //         .replace(/\./g, "")
        //         .replace(",", ".");
        //     let cantidadSolicitada = Number(cantidadStr);

        //     if (isNaN(cantidadSolicitada)) {
        //         cantidadSolicitada = 0;
        //     }

        //     // 3. Calcular cuánto hay disponible realmente (usando cantidadold - total_solicitado_en_otras)
        //     let totalSolicitadoOtras = 0;

        //     const todasLasOrdenes = [
        //         ...this.ordenes_produccion_radicados,
        //         ...this.ordenes_produccion_radicadosold,
        //     ];

        //     todasLasOrdenes.forEach((orden) => {
        //         orden.materiales.forEach((m) => {
        //             if (m.id === material.id && orden.id !== id_orden) {
        //                 totalSolicitadoOtras += Number(
        //                     m.cantidad_solicitada || 0
        //                 );
        //             }
        //         });
        //     });

        //     // Disponible = stock inicial - lo que ya pidieron otras órdenes
        //     let disponible = material.cantidadold - totalSolicitadoOtras;
        //     if (disponible < 0) disponible = 0;

        //     // 4. Validar que la cantidad no supere lo disponible
        //     if (cantidadSolicitada > disponible) {
        //         cantidadSolicitada = disponible;
        //     }

        //     // 5. Actualizar input con formato
        //     input.value = this.FormatearNumeroMostrar(cantidadSolicitada);

        //     // 6. Guardar cantidad solicitada
        //     material.cantidad_solicitada = cantidadSolicitada;

        //     // 7. Recalcular disponibles globales
        //     this.ActualizarDisponibles(material.id);
        // },

        MostrarSolicitud(id) {
            this.mostrarSolicitud = false;
            this.btnMostrar = "ver";
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            this.todas_ordenes_seleccionadas = false;
            vue_global.ajax_peticion("MostrarSolicitudMaterial", { id: id }, [
                (respuesta) => {
                    this.ordenes_produccion_radicadosold =
                        respuesta.ordenes_produccion_radicados;
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;
                    this.registro = {
                        id: respuesta.solicitud.id,
                        id_radicado: respuesta.solicitud.id_radicado,
                        consecutivo: respuesta.solicitud.consecutivo,
                        fecha: respuesta.solicitud.fecha,
                        consecutivo_radicado:
                            respuesta.solicitud.consecutivo_radicado,
                        nombre_obra: respuesta.solicitud.nombre_obra,
                        estado: respuesta.solicitud.estado,
                        adjuntos: [],
                    };
                    this.$nextTick(() => {
                        vue_global.numeralFormatting(".formato-miles");
                        $("#listado-ordenes").removeClass("oculto");
                        $("#barraSuperiorSolicitud").removeClass("oculto");
                        $("#listado-principal").addClass("oculto");
                        // Recorrer todos los materiales y asignar txt_cantidad_recibir_
                        this.ordenes_produccion_radicados.forEach((orden) => {
                            orden.materiales.forEach((material) => {
                                $(
                                    `#txt_cantidad_recibir_${material.idSolicitudLine}`
                                ).val(
                                    this.FormatearNumeroMostrar(
                                        material.cantidad_recibir
                                    )
                                );
                            });
                        });
                    });
                },
            ]);
        },
        manejarClickVolver() {
            if (this.btnMostrar == "ver" || this.btnMostrar == "crear") {
                this.VolverSolicitudMaterial();
            } else if (this.btnMostrarSolicitud == "ver") {
                this.VolverListadoSolicitudMaterial();
            } else {
                this.VolverVistaPrincipal();
            }
        },
        CerrarSesion() {
            location.reload();
        },
        ValidarCantidadPendiente(line) {
            let input = document.getElementById(
                `txt_pendiente_confirmar_${line.id}`
            );
            let valorOriginal = String(input.value || "");

            // Detectar si hay caracteres no permitidos
            if (/[^0-9.,\s]/.test(valorOriginal)) {
                console.log(valorOriginal);
                // Limpiar y actualizar el input antes de seguir
                valorOriginal = valorOriginal.replace(/[^0-9.,\s]/g, "");
                input.value = valorOriginal; // Mostrarlo limpio de inmediato
            }

            // Ahora quitar puntos de miles y convertir coma a punto decimal
            let cantidad = valorOriginal
                .replace(/\./g, "") // quitar puntos (miles)
                .replace(",", "."); // cambiar coma por punto decimal

            if (cantidad > line.cantidad_pendiente_confirmarold) {
                cantidad = line.cantidad_pendiente_confirmarold;
                input.value = this.FormatearNumeroMostrar(cantidad);
            }

            // Actualizar el objeto
            line.cantidad_pendiente_confirmar = cantidad;
        },
        CambiarCantidadPendiente(line, accion) {
            const input = document.getElementById(
                `txt_pendiente_confirmar_${line.id}`
            );
            let valorOriginal = String(input.value || "").trim();

            // Convertir a número válido
            let cantidad = parseFloat(
                valorOriginal.replace(/\./g, "").replace(",", ".")
            );
            if (isNaN(cantidad) || cantidad < 0) cantidad = 0;

            // Incrementar o decrementar según la acción
            if (
                accion == "sumar" &&
                cantidad < line.cantidad_pendiente_confirmarold
            ) {
                cantidad += 1;
            } else if (accion == "restar" && cantidad > 0) {
                cantidad -= 1;
            }

            // Limitar al máximo permitido
            if (cantidad > line.cantidad_pendiente_confirmarold) {
                cantidad = line.cantidad_pendiente_confirmarold;
            }

            // Actualizar el input y el objeto
            input.value = this.FormatearNumeroMostrar(cantidad);
            line.cantidad_pendiente_confirmar = cantidad;
        },
        ConfirmarCantidadSolicitud(material) {
            // Validar que la cantidad no sea 0 o vacía
            if (
                !material.cantidad_pendiente_confirmar ||
                material.cantidad_pendiente_confirmar <= 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar una cantidad válida antes de confirmar.",
                });
                return false;
            }

            // Mostrar alerta de confirmación
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });

            swalWithBootstrapButtons
                .fire({
                    title: "Alerta!",
                    text: "¿Está seguro de confirmar esta cantidad?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, confirmar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let estado =
                            material.cantidad_pendiente_confirmar ==
                            material.cantidad_pendiente_confirmarold
                                ? 4
                                : 3;
                        if (material.estado == 2) {
                            estado = 2;
                        }
                        let registro = {
                            id: material.id,
                            cantidad: material.cantidad_pendiente_confirmar,
                            estado: estado,
                            estado_solicitud:
                                this.registroSolicitudMaterial.estado,
                        };
                        vue_global.ajax_peticion(
                            "ConfirmarCantidadSolicitud",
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
                                        material.cantidad_confirmada =
                                            (Number(
                                                material.cantidad_confirmada
                                            ) || 0) +
                                            (Number(
                                                material.cantidad_pendiente_confirmar
                                            ) || 0);

                                        material.cantidad_pendiente_confirmarold -=
                                            Number(
                                                material.cantidad_pendiente_confirmar
                                            ) || 0;
                                        material.cantidad_pendiente_confirmar =
                                            material.cantidad_pendiente_confirmarold;
                                        $(
                                            `#txt_pendiente_confirmar_${material.id}`
                                        ).val(
                                            this.FormatearNumeroMostrar(
                                                material.cantidad_pendiente_confirmarold
                                            )
                                        );
                                        material.estado = estado;
                                        this.registroSolicitudMaterial.estado =
                                            respuesta.estado_solicitud;
                                        material.solicitudes_materiales_lines_detalles =
                                            respuesta.solicitudes_materiales_lines_detalles;
                                        this.ListarSolicitudesMateriales();
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        SeleccionarTodosMateriales() {
            this.solicitudes_materiales_lines.forEach((material) => {
                if (
                    material.estado != 4 &&
                    material.cantidad_pendiente_confirmar > 0
                ) {
                    material.seleccionado = this.todo_material_seleccionado;
                }
            });
            // this.solicitudes_materiales_linesold.forEach((material) => {
            //     if (material.estado != 3 && material.estado != 4) {
            //         material.seleccionado = this.todo_material_seleccionado;
            //     }
            // });
        },
        ConfirmarMaterialSeleccionado() {
            const materialesSeleccionados =
                this.solicitudes_materiales_lines.filter(
                    (material) =>
                        material.seleccionado &&
                        material.cantidad_pendiente_confirmar > 0
                );

            if (materialesSeleccionados.length === 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un material con cantidad válida antes de confirmar.",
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
                    title: "¡Alerta!",
                    text: "¿Está seguro de confirmar los materiales seleccionados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, confirmar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const registros = materialesSeleccionados.map(
                            (material) => {
                                let estado =
                                    material.cantidad_pendiente_confirmar ==
                                    material.cantidad_pendiente_confirmarold
                                        ? 4
                                        : 3;
                                if (material.estado == 2) {
                                    estado = 2;
                                }
                                return {
                                    id: material.id,
                                    cantidad:
                                        material.cantidad_pendiente_confirmar,
                                    estado: estado,
                                    estado_solicitud:
                                        this.registroSolicitudMaterial.estado,
                                };
                            }
                        );

                        vue_global.ajax_peticion(
                            "ConfirmarMaterialSeleccionado",
                            { registros },
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo === "success") {
                                        registros.forEach((registro) => {
                                            const material =
                                                this.solicitudes_materiales_lines.find(
                                                    (item) =>
                                                        item.id == registro.id
                                                );

                                            if (material) {
                                                material.cantidad_confirmada =
                                                    (Number(
                                                        material.cantidad_confirmada
                                                    ) || 0) +
                                                    (Number(
                                                        material.cantidad_pendiente_confirmar
                                                    ) || 0);

                                                material.cantidad_pendiente_confirmarold -=
                                                    Number(
                                                        material.cantidad_pendiente_confirmar
                                                    ) || 0;
                                                material.cantidad_pendiente_confirmar =
                                                    material.cantidad_pendiente_confirmarold;
                                                $(
                                                    `#txt_pendiente_confirmar_${material.id}`
                                                ).val(
                                                    this.FormatearNumeroMostrar(
                                                        material.cantidad_pendiente_confirmarold
                                                    )
                                                );
                                                material.estado =
                                                    registro.estado;
                                                material.solicitudes_materiales_lines_detalles =
                                                    respuesta.solicitudes_materiales_lines_detalles;
                                                material.seleccionado = false;
                                                this.todo_material_seleccionado = false;
                                            }
                                        });
                                        this.registroSolicitudMaterial.estado =
                                            respuesta.estado_solicitud;
                                        this.ListarSolicitudesMateriales();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        CambiarEstadoMaterial(tab) {
            this.estadoActivoMaterial = tab;
            this.solicitudes_materiales = [];

            if (!Array.isArray(this.solicitudes_materialesold)) {
                console.warn(
                    "solicitudes_materialesold no está definido o no es un array"
                );
                this.solicitudes_materialesold = [];
            }

            let filtrado = [];

            switch (this.estadoActivoMaterial) {
                case "creado":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "en_proceso":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "finalizado":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "todos":
                    filtrado = this.solicitudes_materialesold.slice(); // copiar todo
                    break;
            }

            // Ordenar por consecutivo numéricamente
            filtrado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.solicitudes_materiales = filtrado;
        },
        ListarSolicitudesGestionadas() {
            this.solicitudes_materiales_gestionadas = [];
            vue_global.ajax_peticion("ListarSolicitudesGestionadas", null, [
                (respuesta) => {
                    this.solicitudes_materiales_gestionadas =
                        respuesta.solicitudes_materiales;
                },
            ]);
        },
        NuevaSolicitud() {
            $("#modalSeleccionarRadicado").modal("show");
            this.radicados_solicitud_material = structuredClone(
                this.radicados_solicitud_materialold
            );
            $("#txt_busqueda_radicado").val("");
        },
        MostrarListadoMaterial(orden) {
            this.registroOrden = {};
            this.registroOrden = orden;
            this.materiales.forEach((material) => {
                material.seleccionado = orden.materiales.some(
                    (m) => m.id == material.id
                );
            });
            this.materialesold.forEach((material) => {
                material.seleccionado = orden.materiales.some(
                    (m) => m.id == material.id
                );
            });
            $("#modalListadoMaterial").modal("show");
        },
        GuardarMaterialesSeleccionados() {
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
                    text: "¿Está seguro de confirmar los materiales seleccionados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, confirmar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Extraer la referencia de la orden o las órdenes seleccionadas
                        if (this.tipoVistaMaterial == "cantidadesMaterial") {
                            let orden = this.ordenes_produccion_radicados.find(
                                (o) => o.id == this.registroOrden.id
                            );
                            if (orden) {
                                let materialesMap = new Map(
                                    orden.materiales.map((m) => [m.id, m])
                                );

                                this.materialesold.forEach((material) => {
                                    if (material.cantidad_solicitada > 0) {
                                        if (!materialesMap.has(material.id)) {
                                            orden.materiales.push({
                                                ...material,
                                            });
                                            this.$nextTick(() => {
                                                $(`#txt_cantidad_solicitada_${material.id}_${orden.id}`).val(this.FormatearNumeroMostrar(material.cantidad_solicitada));
                                            });
                                        } else {
                                            materialesMap.get(
                                                material.id
                                            ).cantidad_solicitada =
                                                material.cantidad_solicitada;
                                            this.$nextTick(() => {
                                                $(`#txt_cantidad_solicitada_${material.id}_${orden.id}`).val(this.FormatearNumeroMostrar(material.cantidad_solicitada));
                                            });
                                        }
                                    } else {
                                        // Eliminar materiales no seleccionados
                                        orden.materiales =
                                            orden.materiales.filter(
                                                (m) => m.id != material.id
                                            );
                                    }
                                });

                                // let ordenOld =
                                //     this.ordenes_produccion_radicadosold.find(
                                //         (o) => o.id == this.registroOrden.id
                                //     );
                                // if (ordenOld) {
                                //     let materialesMapOld = new Map(
                                //         ordenOld.materiales.map((m) => [
                                //             m.id,
                                //             m,
                                //         ])
                                //     );

                                //     this.materialesold.forEach((material) => {
                                //         if (material.cantidad_solicitada > 0) {
                                //             if (
                                //                 !materialesMapOld.has(
                                //                     material.id
                                //                 )
                                //             ) {
                                //                 ordenOld.materiales.push({
                                //                     ...material,
                                //                 });
                                //             } else {
                                //                 materialesMapOld.get(
                                //                     material.id
                                //                 ).cantidad_solicitada =
                                //                     material.cantidad_solicitada;
                                //             }
                                //         } else {
                                //             ordenOld.materiales =
                                //                 ordenOld.materiales.filter(
                                //                     (m) => m.id != material.id
                                //                 );
                                //         }
                                //     });
                                // }
                                orden.estadoAcordion = true;
                            }
                            $("#canvasFormularioSolicitudMaterial").offcanvas(
                                "hide"
                            );
                        } else {
                            // Preparar los datos para enviar al backend
                            const registro = {
                                ordenesSeleccionadas: this.ordenes_produccion_radicados.filter(
                                    (o) => o.seleccionado
                                ),
                                materiales: this.materialesold.filter(
                                    (m) => m.cantidad_solicitada > 0
                                ),
                            };

                            // Enviar los datos al backend para que realice el cálculo
                            vue_global.ajax_peticion("DistribuirCantidadMaterial", registro, [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        // Manejar la distribución recibida
                                        respuesta.materiales_distribuidos.forEach((materialDistribuido) => {
                                            materialDistribuido.distribucion.forEach((distribucion) => {
                                                // Encontrar la orden correspondiente y actualizar la cantidad solicitada
                                                let orden = this.ordenes_produccion_radicados.find(
                                                    (o) => o.id == distribucion.orden_id
                                                );
                                                if (orden) {
                                                    let materialExistente = orden.materiales.find(
                                                        (m) => m.id == materialDistribuido.material_id
                                                    );
                                                    if (!materialExistente) {
                                                        //buscar el material en el array materialesold
                                                        let material = this.materialesold.find(
                                                            (m) => m.id == materialDistribuido.material_id
                                                        );
                                                        orden.materiales.push({
                                                            ...material,
                                                            cantidad_solicitada: Number(distribucion.cantidad_solicitada).toFixed(2),
                                                        });
                                                        this.$nextTick(() => {
                                                            $(`#txt_cantidad_solicitada_${materialDistribuido.material_id}_${distribucion.orden_id}`).val(this.FormatearNumeroMostrar(distribucion.cantidad_solicitada));
                                                        });
                                                    } else {
                                                        materialExistente.cantidad_solicitada = Number(distribucion.cantidad_solicitada).toFixed(2);
                                                        this.$nextTick(() => {
                                                            $(`#txt_cantidad_solicitada_${materialDistribuido.material_id}_${distribucion.orden_id}`).val(this.FormatearNumeroMostrar(distribucion.cantidad_solicitada));
                                                        });
                                                    }
                                                    orden.estadoAcordion = true;
                                                }
                                            });
                                        });

                                        $("#canvasFormularioSolicitudMaterial").offcanvas(
                                            "hide"
                                        );

                                        console.log("Distribución completada.");
                                    }
                                }
                            ]);
                        }
                    }
                });
        },

        EliminarMaterial(material, orden) {
            //alerta de confirmacion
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
                    text: `¿Está seguro de eliminar el material ${material.referencia}?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, eliminar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        console.log("Eliminando material", material);
                        console.log("Orden", orden);
                        // Eliminar el material de la lista de materiales de la orden
                        orden.materiales = orden.materiales.filter(
                            (m) => m.id != material.id
                        );

                        // Eliminar el material del old también
                        let ordenOld =
                            this.ordenes_produccion_radicadosold.find(
                                (o) => o.id == orden.id
                            );
                        if (ordenOld) {
                            ordenOld.materiales = ordenOld.materiales.filter(
                                (m) => m.id != material.id
                            );
                        }
                    }
                });
        },
        GuardarSolicitudMaterial() {
            //Validar que ningun material tenga cantidad 0
            // 1) Validar que exista al menos un material con cantidad > 0
            const ordenesConMaterialesTmp =
                this.ordenes_produccion_radicados.filter(
                    (orden) =>
                        Array.isArray(orden.materiales) &&
                        orden.materiales.length > 0
                );

            if (ordenesConMaterialesTmp.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un material antes de guardar.",
                });
                return false;
            }
            // Verficar que almenos un material tenga cantidad solicitada mayor a 0
            const materialesConCantidadSolicitada = ordenesConMaterialesTmp.filter(
                (orden) => orden.materiales.some(material => material.cantidad_solicitada > 0)
            );
            if (materialesConCantidadSolicitada.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar una cantidad válida para al menos un material.",
                });
                return false;
            }
            //mostrar alerta de confirmacion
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
                    text: "¿Está seguro de guardar la solicitud de materiales?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, guardar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.guardandoSolicitud = true;
                        // Filtrar solo las órdenes que tengan materiales en el array materiales
                        const ordenesConMateriales =
                            this.ordenes_produccion_radicados
                                .map((orden) => {
                                    if (Array.isArray(orden.materiales)) {
                                        const materialesFiltrados = orden.materiales.filter(
                                            (material) =>
                                                Number(material.cantidad_solicitada) > 0
                                        );
                                        if (materialesFiltrados.length > 0) {
                                            // Retornar copia del orden con sólo los materiales filtrados
                                            return {
                                                ...orden,
                                                materiales: materialesFiltrados,
                                            };
                                        }
                                    }
                                    return null;
                                })
                                .filter((orden) => orden != null);
                        let registro = {
                            id_radicado: this.registro.id_radicado,
                            ordenes_produccion: ordenesConMateriales,
                            idUsuario: this.registroOperario.id,
                        };
                        vue_global.ajax_peticion(
                            "GuardarSolicitudMaterial",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 2000,
                                    });
                                    this.guardandoSolicitud = false;
                                    if (respuesta.Tipo == "success") {
                                        //limpiar y ocultar los filtros
                                        $("#txt_cod_solicitud_filtro_solicitudes_material").val("");
                                        $("#txt_cod_rad_filtro_solicitudes_material").val("");
                                        $("#txt_referencia_material_filtro_solicitudes_material").val("");
                                        $("#txt_descripcion_material_filtro_solicitudes_material").val("");
                                        this.mostrarFiltrosSolicitudesMaterial = false;
                                        this.ListarSolicitudesMateriales();
                                        $("#listado-ordenes").addClass(
                                            "oculto"
                                        );
                                        $("#listado-principal").removeClass(
                                            "oculto"
                                        );
                                        this.btnMostrar = "";
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        BuscarRadicados() {
            let dato = $("#txt_busqueda_radicado").val().toLowerCase().trim();

            if (dato == "") {
                this.radicados_solicitud_material = structuredClone(
                    this.radicados_solicitud_materialold
                );
                return false;
            }

            if (this.radicados_solicitud_materialold.length == 0) {
                this.radicados_solicitud_materialold = structuredClone(
                    this.radicados_solicitud_material
                );
            }

            let radicados = this.radicados_solicitud_materialold;
            let radicadosFiltrados = radicados.filter((radicado) => {
                for (let propiedad in radicado) {
                    if (radicado[propiedad] != null) {
                        let valor = radicado[propiedad]
                            .toString()
                            .toLowerCase();
                        if (valor.includes(dato)) {
                            return true;
                        }
                    }
                }
                return false;
            });
            this.radicados_solicitud_material = radicadosFiltrados;
        },
        // CambiarCantidad(material, id_orden, tipo) {
        //     const $input = $(
        //         "#txt_cantidad_solicitar" + id_orden + material.id
        //     );
        //     let valor = $input.val() || "0"; // Lee el valor actual del input como string

        //     // Quitar puntos y reemplazar coma por punto
        //     valor = valor.replace(/\./g, "").replace(",", ".");

        //     let numero = Number(valor); // Convertir a número sin redondear

        //     if (tipo == "sumar" && material.cantidad > 0) {
        //         numero += 1;
        //     } else if (tipo == "restar" && numero > 0) {
        //         numero -= 1;
        //     }
        //     // Actualizar input en el DOM
        //     $input.val(this.FormatearNumeroMostrar(numero));

        //     // Actualiza cantidad_solicitada
        //     material.cantidad_solicitada = numero;

        //     // Actualiza disponibilidad global
        //     this.ActualizarDisponibles(material.id);
        // },
        // ActualizarDisponibles(materialId) {
        //     // Paso 1: obtener el total solicitado de este material en TODAS las órdenes
        //     let totalSolicitado = 0;

        //     const todasLasOrdenes = [
        //         ...this.ordenes_produccion_radicados,
        //         ...this.ordenes_produccion_radicadosold,
        //     ];

        //     todasLasOrdenes.forEach((orden) => {
        //         orden.materiales.forEach((mat) => {
        //             if (mat.id == materialId) {
        //                 totalSolicitado += Number(mat.cantidad_solicitada || 0);
        //             }
        //         });
        //     });

        //     // Paso 2: calcular el disponible
        //     const nuevoDisponible = (mat) => {
        //         mat.cantidad = mat.cantidadold - totalSolicitado;
        //         if (mat.cantidad < 0) mat.cantidad = 0;
        //     };

        //     // Actualizar en órdenes
        //     todasLasOrdenes.forEach((orden) => {
        //         orden.materiales.forEach((mat) => {
        //             if (mat.id == materialId) {
        //                 nuevoDisponible(mat);
        //             }
        //         });
        //     });

        //     // Actualizar en this.materiales
        //     this.materiales.forEach((mat) => {
        //         if (mat.id == materialId) {
        //             nuevoDisponible(mat);
        //         }
        //     });

        //     // Actualizar en this.materialesold
        //     this.materialesold.forEach((mat) => {
        //         if (mat.id == materialId) {
        //             nuevoDisponible(mat);
        //         }
        //     });
        // },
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
                modulo: "control-ensamble",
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
        RecibirMaterial(material, orden) {
            if (material.cantidad_recibir <= 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "La cantidad a recibir no es válida.",
                });
                return false;
            }
            // Mostrar alerta de confirmación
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
                    text: `¿Está seguro de recibir ${this.FormatearNumeroMostrar(
                        material.cantidad_recibir
                    )} unidades del material ${material.referencia}?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, recibir",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            idSolicitudLine: material.idSolicitudLine,
                            cantidadRecibir: Number(material.cantidad_recibir),
                            idUsuario: this.registroOperario.id,
                        };
                        vue_global.ajax_peticion("RecibirMaterial", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 2000,
                                });
                                if (respuesta.Tipo == "success") {
                                    // 🔹 Actualizar el material recibido en la orden actual
                                    material.estado = respuesta.estadoLine;
                                    material.cantidad_recibida =
                                        respuesta.cantidadRecibida;
                                    material.cantidad_mercada =
                                        respuesta.saldoActual;

                                    if (material.estado == 3) {
                                        material.cantidad_recibir = 0;
                                    } else {
                                        material.cantidad_recibir =
                                            material.cantidad_mercada >
                                            material.cantidad_solicitada -
                                                material.cantidad_recibida
                                                ? material.cantidad_solicitada -
                                                  material.cantidad_recibida
                                                : material.cantidad_mercada;

                                        $(
                                            `#txt_cantidad_recibir_${material.idSolicitudLine}`
                                        ).val(
                                            this.FormatearNumeroMostrar(
                                                material.cantidad_recibir
                                            )
                                        );
                                    }

                                    // 🔹 Actualizar el mismo material en la copia OLD
                                    const ordenOld =
                                        this.ordenes_produccion_radicadosold.find(
                                            (o) => o.id == orden.id
                                        );
                                    if (ordenOld) {
                                        const materialOld =
                                            ordenOld.materiales.find(
                                                (m) =>
                                                    m.idSolicitudLine ==
                                                    material.idSolicitudLine
                                            );
                                        if (materialOld) {
                                            Object.assign(materialOld, {
                                                estado: material.estado,
                                                cantidad_recibida:
                                                    material.cantidad_recibida,
                                                cantidad_mercada:
                                                    material.cantidad_mercada,
                                                cantidad_recibir:
                                                    material.cantidad_recibir,
                                            });
                                        }
                                    }

                                    // 🔹 Actualizar el saldo de ese mismo material en las demás órdenes
                                    const actualizarSaldos = (coleccion) => {
                                        coleccion.forEach((o) => {
                                            if (o.id != orden.id) {
                                                o.materiales.forEach((m) => {
                                                    if (
                                                        m.id_material ==
                                                        material.id_material
                                                    ) {
                                                        m.cantidad_mercada =
                                                            respuesta.saldoActual;
                                                        m.cantidad_recibir =
                                                            m.cantidad_mercada >
                                                            m.cantidad_solicitada -
                                                                m.cantidad_recibida
                                                                ? m.cantidad_solicitada -
                                                                  m.cantidad_recibida
                                                                : m.cantidad_mercada;

                                                        $(
                                                            `#txt_cantidad_recibir_${m.idSolicitudLine}`
                                                        ).val(
                                                            this.FormatearNumeroMostrar(
                                                                m.cantidad_recibir
                                                            )
                                                        );
                                                    }
                                                });
                                            }
                                        });
                                    };

                                    // Aplicar en ambas colecciones (actual y old)
                                    actualizarSaldos(
                                        this.ordenes_produccion_radicados
                                    );
                                    actualizarSaldos(
                                        this.ordenes_produccion_radicadosold
                                    );

                                    // 🔹 Actualizar estado general de la solicitud (sin recargar)
                                    this.registro.estado =
                                        respuesta.estadoSolicitud;

                                    // 🔹 Recalcular si la orden quedó completa
                                    orden.seleccionado = orden.materiales.every(
                                        (m) => m.estado == 3
                                    );
                                    this.ListarSolicitudesMateriales();
                                }
                            },
                        ]);
                    }
                });
        },
        ValidarCantidadRecibir(material, orden) {
            const input = $(
                `#txt_cantidad_recibir_${material.idSolicitudLine}`
            );
            let cantidad_recibir = input.val();

            // 🔹 Validación inicial
            if (
                !cantidad_recibir ||
                cantidad_recibir.trim() === "" ||
                cantidad_recibir <= 0
            ) {
                material.cantidad_recibir = 0;

                // Sincronizar con versión anterior
                const ordenOld = this.ordenes_produccion_radicadosold.find(
                    (o) => o.id == orden.id
                );
                if (ordenOld) {
                    const materialOld = ordenOld.materiales.find(
                        (m) => m.id_material == material.id_material
                    );
                    if (materialOld) materialOld.cantidad_recibir = 0;
                }

                return false;
            }

            // 🔹 Normalizar formato numérico
            cantidad_recibir = Number(
                String(cantidad_recibir).replace(/\./g, "").replace(/,/g, ".")
            );

            // 🔹 Cálculos base
            const cantidad_solicitada = Number(
                material.cantidad_solicitada || 0
            );
            const cantidad_mercada = Number(material.cantidad_mercada || 0);
            const cantidad_recibida = Number(material.cantidad_recibida || 0);

            // 🔹 Determinar la cantidad disponible según el caso
            const superaSolicitada =
                cantidad_mercada > cantidad_solicitada - cantidad_recibida;
            const cantidad_disponible = superaSolicitada
                ? cantidad_solicitada - cantidad_recibida
                : cantidad_mercada;

            // 🔹 Validar si el usuario se pasó
            if (cantidad_recibir > cantidad_disponible) {
                input.val(this.FormatearNumeroMostrar(cantidad_disponible));
                material.cantidad_recibir = cantidad_disponible;

                // Actualizar también en la versión "old"
                const ordenOld = this.ordenes_produccion_radicadosold.find(
                    (o) => o.id == orden.id
                );
                if (ordenOld) {
                    const materialOld = ordenOld.materiales.find(
                        (m) => m.id_material == material.id_material
                    );
                    if (materialOld)
                        materialOld.cantidad_recibir = cantidad_disponible;
                }
                return false;
            }

            // 🔹 Si todo está correcto
            material.cantidad_recibir = cantidad_recibir;

            // Actualizar también en la versión old
            const ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id === orden.id
            );
            if (ordenOld) {
                const materialOld = ordenOld.materiales.find(
                    (m) => m.id_material === material.id_material
                );
                if (materialOld)
                    materialOld.cantidad_recibir = cantidad_recibir;
            }
        },
        CambiarCantidadRecibir(material, orden, tipo) {
            const input = $(
                `#txt_cantidad_recibir_${material.idSolicitudLine}`
            );
            let cantidad_recibir = input.val() || "0";

            // Normalizar formato numérico
            cantidad_recibir = String(cantidad_recibir)
                .replace(/\./g, "")
                .replace(/,/g, ".");
            let numero = Number(cantidad_recibir);

            if (tipo == "sumar") {
                numero += 1;
            } else if (tipo == "restar" && numero > 0) {
                numero -= 1;
            }

            // Actualizar el input en el DOM
            input.val(this.FormatearNumeroMostrar(numero));
            console.log(numero);

            // Validar y actualizar la cantidad a recibir
            this.ValidarCantidadRecibir(material, orden);
        },
        RecibirMaterialSeleccionado() {
            // 🔹 Buscar materiales seleccionados
            const materialesSeleccionados =
                this.ordenes_produccion_radicadosold.flatMap((orden) =>
                    orden.materiales.filter(
                        (m) => m.seleccionado && m.estado != 3
                    )
                );

            if (materialesSeleccionados.length === 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No hay materiales seleccionados para recibir.",
                });
                return false;
            }
            // 🔹 Agrupar por material y sumar cantidades a recibir
            const resumenMateriales = {};
            for (const material of materialesSeleccionados) {
                if (!resumenMateriales[material.id_material]) {
                    resumenMateriales[material.id_material] = {
                        referencia: material.referencia,
                        cantidad_mercada: Number(
                            material.cantidad_mercada || 0
                        ),
                        cantidad_recibir_total: 0,
                    };
                }
                // Acumular la cantidad que el usuario desea recibir
                resumenMateriales[
                    material.id_material
                ].cantidad_recibir_total += Number(
                    material.cantidad_recibir || 0
                );
            }
            // 🔹 Validar que la suma total a recibir no supere lo mercadeado
            for (const materialId in resumenMateriales) {
                const { referencia, cantidad_mercada, cantidad_recibir_total } =
                    resumenMateriales[materialId];
                if (cantidad_recibir_total > cantidad_mercada) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `La suma de las cantidades a recibir del material ${referencia} (${this.FormatearNumeroMostrar(
                            cantidad_recibir_total
                        )}) supera la cantidad disponible (${this.FormatearNumeroMostrar(
                            cantidad_mercada
                        )}).`,
                    });
                    return false;
                }
            }

            // Mostrar alerta de confirmación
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
                    text: `¿Está seguro de recibir los materiales seleccionados?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, recibir",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Preparar datos para el backend
                        const registros = materialesSeleccionados.map(
                            (material) => ({
                                idSolicitudLine: material.idSolicitudLine,
                                cantidadRecibir: Number(
                                    material.cantidad_recibir || 0
                                ),
                            })
                        );
                        vue_global.ajax_peticion(
                            "RecibirMaterialSeleccionado",
                            {
                                materiales: registros,
                                idUsuario: this.registroOperario.id,
                            },
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 2000,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        const lineasActualizadas =
                                            respuesta.lines || [];
                                        const saldosActualizados =
                                            respuesta.saldosPorMaterial || {};

                                        console.group(
                                            "🧩 Proceso de actualización de materiales"
                                        );
                                        console.log(
                                            "📦 Líneas actualizadas desde backend:",
                                            lineasActualizadas
                                        );
                                        console.log(
                                            "📦 Saldos por material:",
                                            saldosActualizados
                                        );

                                        // 🔁 Actualizar materiales seleccionados en ambas listas (old y actual)
                                        const actualizarColeccion = (
                                            coleccion,
                                            nombreColeccion
                                        ) => {
                                            console.group(
                                                `🔹 Procesando colección: ${nombreColeccion}`
                                            );
                                            coleccion.forEach((orden) => {
                                                console.groupCollapsed(
                                                    `📄 Orden ID ${orden.id}`
                                                );

                                                orden.materiales.forEach(
                                                    (material) => {
                                                        // Buscar si hay una línea actualizada para este material
                                                        const linea =
                                                            lineasActualizadas.find(
                                                                (l) =>
                                                                    l.idSolicitudLine ==
                                                                    material.idSolicitudLine
                                                            );
                                                        if (linea) {
                                                            // 🔹 Actualizar datos principales
                                                            material.estado =
                                                                linea.estado;
                                                            material.cantidad_recibida =
                                                                linea.cantidad_recibida;
                                                        }

                                                        // 🔹 Actualizar saldo solo si está en la respuesta
                                                        if (
                                                            saldosActualizados.hasOwnProperty(
                                                                material.id_material
                                                            )
                                                        ) {
                                                            material.cantidad_mercada =
                                                                saldosActualizados[
                                                                    material.id_material
                                                                ];
                                                            console.log(
                                                                `↪ saldo actualizado a ${material.cantidad_mercada}`
                                                            );
                                                        } else {
                                                            console.log(
                                                                "↪ saldo no modificado (no incluido en respuesta)"
                                                            );
                                                        }

                                                        // 🔹 Calcular cantidad pendiente a recibir
                                                        if (
                                                            material.estado == 3
                                                        ) {
                                                            material.seleccionado = false; // Desmarcar si ya está completado
                                                            material.cantidad_recibir = 0;
                                                            console.log(
                                                                "✔ Estado completado, cantidad_recibir = 0"
                                                            );
                                                        } else {
                                                            const pendiente =
                                                                material.cantidad_solicitada -
                                                                material.cantidad_recibida;
                                                            material.cantidad_recibir =
                                                                material.cantidad_mercada >
                                                                pendiente
                                                                    ? pendiente
                                                                    : material.cantidad_mercada;

                                                            $(
                                                                `#txt_cantidad_recibir_${material.idSolicitudLine}`
                                                            ).val(
                                                                this.FormatearNumeroMostrar(
                                                                    material.cantidad_recibir
                                                                )
                                                            );
                                                            console.log(
                                                                "🔢 Nuevos valores:",
                                                                {
                                                                    estado: material.estado,
                                                                    recibida:
                                                                        material.cantidad_recibida,
                                                                    mercada:
                                                                        material.cantidad_mercada,
                                                                    recibir:
                                                                        material.cantidad_recibir,
                                                                }
                                                            );
                                                        }
                                                        console.groupEnd();
                                                    }
                                                );

                                                // 🔹 Recalcular si la orden completa está finalizada
                                                orden.seleccionado =
                                                    orden.materiales.every(
                                                        (m) => m.estado == 3
                                                    );
                                                console.log(
                                                    `📋 Orden ${orden.id} → completada=${orden.seleccionado}`
                                                );
                                                console.groupEnd();
                                            });
                                            console.groupEnd();
                                        };

                                        // Aplicar sobre ambas listas
                                        actualizarColeccion(
                                            this.ordenes_produccion_radicados,
                                            "ordenes_produccion_radicados"
                                        );
                                        actualizarColeccion(
                                            this
                                                .ordenes_produccion_radicadosold,
                                            "ordenes_produccion_radicadosold"
                                        );

                                        // 🔹 Actualizar estado general
                                        this.registro.estado =
                                            respuesta.estadoSolicitud;
                                        console.log(
                                            "📊 Estado general actualizado:",
                                            this.registro.estado
                                        );

                                        // 🔹 Refrescar la lista sin perder el orden
                                        console.log(
                                            "🔁 Llamando a ListarSolicitudesMateriales()..."
                                        );
                                        this.ListarSolicitudesMateriales();

                                        console.groupEnd();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        SeleccionarOrden(orden) {
            // 🔹 Buscar la orden en la copia old
            const ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == orden.id
            );

            // 🔹 Función auxiliar para aplicar selección condicional
            const aplicarSeleccion = (ordenRef) => {
                ordenRef.seleccionado = orden.seleccionado;

                ordenRef.materiales.forEach((material) => {
                    // Solo marcar si el material cumple las condiciones
                    if (
                        material.estado != 3 &&
                        Number(material.cantidad_mercada || 0) > 0
                    ) {
                        material.seleccionado = orden.seleccionado;
                    } else {
                        // Asegurar que se deseleccione si no cumple
                        material.seleccionado = false;
                    }
                });
            };

            // 🔹 Aplicar en la orden actual y en la "old"
            if (ordenOld) aplicarSeleccion(ordenOld);
            aplicarSeleccion(orden);

            // 🔹 Verificar si todas las órdenes están seleccionadas
            this.todas_ordenes_seleccionadas =
                this.ordenes_produccion_radicados.every((o) => o.seleccionado);
        },

        SeleccionarTodasOrdenes() {
            this.ordenes_produccion_radicados.forEach((orden) => {
                orden.seleccionado = this.todas_ordenes_seleccionadas;
                orden.materiales.forEach((material) => {
                    if (material.estado != 3 && material.cantidad_mercada > 0) {
                        // Solo marcar si no está finalizado
                        material.seleccionado =
                            this.todas_ordenes_seleccionadas;
                    }
                });
            });
            this.ordenes_produccion_radicadosold.forEach((ordenOld) => {
                ordenOld.seleccionado = this.todas_ordenes_seleccionadas;
                ordenOld.materiales.forEach((materialOld) => {
                    if (
                        materialOld.estado != 3 &&
                        materialOld.cantidad_mercada > 0
                    ) {
                        // Solo marcar si no está finalizado
                        materialOld.seleccionado =
                            this.todas_ordenes_seleccionadas;
                    }
                });
            });
        },
        SeleccionarMaterial(material, orden) {
            // buscar en ordenes_produccion_radicadosold y actualizar el seleccionado y veriicar si todos los materiales estan selñeccionado y colcoar orden.seleccionado true
            let ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == orden.id
            );
            if (ordenOld) {
                let materialOld = ordenOld.materiales.find(
                    (m) => m.id_material == material.id_material
                );
                if (materialOld) {
                    materialOld.seleccionado = material.seleccionado;
                }
                // Verificar si todos los materiales están seleccionados
                ordenOld.seleccionado = ordenOld.materiales.every(
                    (m) => m.seleccionado || m.estado == 3
                );
            }
            // Verificar si todos los materiales están seleccionados en la versión actual
            orden.seleccionado = orden.materiales.every(
                (m) => m.seleccionado || m.estado == 3
            );
        },
        CambiarCantidadSolicitar(material, orden, tipo) {
            let cantidad = $(`#txt_cantidad_solicitada_${material.id}_${orden.id}`).val() || 0;
            cantidad = Number(cantidad.replace(/\./g, "").replace(",", "."));
            //necesito que segun el tipo le sume o reste 1
            if (tipo == "sumar") {
                cantidad += 1;
            } else if (tipo == "restar" && cantidad > 0) {
                cantidad -= 1;
            }
            material.cantidad_solicitada = cantidad;
            $(`#txt_cantidad_solicitada_${material.id}_${orden.id}`).val(this.FormatearNumeroMostrar(cantidad));
            // // Actualizar en la versión old
            // let ordenOld = this.ordenes_produccion_radicadosold.find(
            //     (o) => o.id == orden.id
            // );
            // if (ordenOld) {
            //     let materialOld = ordenOld.materiales.find(
            //         (m) => m.id == material.id
            //     );
            //     if (materialOld) {
            //         materialOld.cantidad_solicitada = cantidad;
            //     }
            // }

            this.ValidarCantidadSolicitar(material, orden);
        },
        ValidarCantidadSolicitar(material, orden) {
            let input = $(`#txt_cantidad_solicitada_${material.id}_${orden.id}`);
            let valorOriginal = input.val();

            // Permitir solo números, punto y coma
            let valorLimpio = valorOriginal.replace(/[^\d.,]/g, "");

            // Procesar máximo dos decimales si los hay
            let match = valorLimpio.match(/^(\d+)([.,](\d{0,}))?/);
            let parteEntera = match ? match[1] : "0";
            let parteDecimal = "";

            if (valorLimpio.includes(",") || valorLimpio.includes(".")) {
                // Buscar separación decimal
                let sep = valorLimpio.includes(",") ? "," : ".";
                let idx = valorLimpio.indexOf(sep);
                parteDecimal = valorLimpio.substring(idx + 1);

                // Si parteDecimal tiene más de dos dígitos, recortar y actualizar input
                if (parteDecimal.length > 2) {
                    parteDecimal = parteDecimal.substring(0, 2);
                    let nuevoValor = parteEntera + sep + parteDecimal;
                    input.val(nuevoValor);
                }
            }

            // Construir cantidad con solo dos decimales
            let cantidadStr = parteEntera;
            if (parteDecimal.length > 0) {
                cantidadStr += "." + parteDecimal;
            }

            let cantidadNum = Number(cantidadStr);

            if (isNaN(cantidadNum) || cantidadNum < 0) {
                cantidadNum = 0;
            }

            // Buscar en materialesold el disponible
            let materialOld = this.materialesold.find((m) => m.id == material.id);
            let maxCantidad = materialOld ? Number(materialOld.cantidad) : 0;

            // Sumar cantidades solicitadas en otras órdenes
            let totalSolicitadoOtras = 0;
            this.ordenes_produccion_radicados.forEach((o) => {
                if (o.id !== orden.id && Array.isArray(o.materiales)) {
                    o.materiales.forEach((m) => {
                        if (m.id == material.id) {
                            totalSolicitadoOtras += Number(m.cantidad_solicitada) || 0;
                        }
                    });
                }
            });

            let disponible = maxCantidad - totalSolicitadoOtras;
            if (disponible < 0) disponible = 0;

            // Límite máximo al disponible
            if (cantidadNum > disponible) {
                cantidadNum = disponible;
            }

            // Redondeo y fijamos máximo dos decimales
            cantidadNum = parseFloat(cantidadNum.toFixed(2));
            material.cantidad_solicitada = cantidadNum;

            // Formatear la UI (máx 2 decimales)
            input.val(this.FormatearNumeroMostrar(cantidadNum));
        },
        MostrarFiltrosSolicitudesMaterial() {
            this.mostrarFiltrosSolicitudesMaterial = !this.mostrarFiltrosSolicitudesMaterial;
        },
        
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.debounceGuardarObservaciones = _.debounce(
            this.GuardarObservaciones,
            800
        );
    },
    computed: {
        // Piezas ya registradas a cada responsable: solo las ensambladas del ciclo
        // vigente, no lo que se esté digitando, que todavía no se ha guardado. Es
        // igual para todos porque las piezas no se reparten. No se lee
        // cantidad_unidades porque puede venir de un cierre anterior de la orden y
        // contradecir el contador.
        unidadesPorResponsable() {
            return parseInt(this.registroOrden.total_ensamblado) || 0;
        },
        radicadosConNovedadesPendientes() {
            return this.control_ensambleold.filter(
                (item) => (item.novedades_pendientes || 0) > 0
            ).length;
        },
        totalMaterialSeleccionado() {
            return this.ordenes_produccion_radicadosold.reduce(
                (total, orden) => {
                    return (
                        total +
                        (Array.isArray(orden.materiales)
                            ? orden.materiales.filter((m) => m.seleccionado).length
                            : 0)
                    );
                },
                0
            );
        },
        totalOrdenesProduccionSelecionadas() {
            return this.ordenes_produccion_radicadosold.filter(
                (o) => o.seleccionado
            ).length;
        },
    },
    watch: {
        vistaActiva(nueva) {
            if (nueva === "control_ensamble") {
                this.$nextTick(() => {
                    this.reinicializarSelect2FiltrosEnsamble();
                });
            }
        },
    },
    mounted() {
        this.ObtenerRolUsuario();
        this.esDispositivoMovil();
        this.$nextTick(() => {
            vue_global.numeralFormatting("#txt_liquidacion_ensamble");
        });
    },
});
