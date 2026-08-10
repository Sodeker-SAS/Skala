let vue_control_calidad = new Vue({
    el: "#app",
    data: {
        isMobile: false,
        mostrarFiltros: false,
        todos_seleccionados: false,
        btnMostrar: "",
        tipoUser: "",
        tipo: "",
        estadoActivo: "creado",
        control_calidad: [],
        control_calidadold: [],
        obras: [],
        operariosSupervisores: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicadosold: [],
        ordenes_produccion_radicados_seleccionadas: [],
        formulario_calidad: [],
        formulario_calidad_orden: [],
        ordenesSelecionadasEtiquetas: [],
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            fecha: "",
            estado: "",
            id: "",
            adjuntos: [],
        },
        registroOrden: {},
        registroOrdenProduccion: {
            id: "",
            orden_produccion: "",
            novedades: "",
        },
        etiquetasOrdenProduccion: [],
        todos_seleccionados_piezas: false,
        evitarCambioResponsable: false,
        buscarAdjuntos: false,
        mostrarComponenteAdjuntos: false,
        mostrarComponenteNovedades: false,
        novedadOrden: {},
        piezasSeleccionadas: 0,
        todasSeleccionadas: false,
        // Piezas que cubre la revisión que se está guardando. El proceso anterior
        // entrega por tandas, así que no siempre son todas las de la orden.
        cantidadARevisar: "",
        filtroPiezasDevolver: "",
        procesoDevolucionSeleccionado: "",
        procesosDevolucion: [
            { valor: "corte", nombre: "Corte", icono: "ri-scissors-cut-line" },
            { valor: "troquelado", nombre: "Troquelado", icono: "ri-tools-fill" },
            { valor: "ensamble", nombre: "Ensamble", icono: "ri-hammer-line" },
            { valor: "silicona", nombre: "Silicona", icono: "ri-drop-line" },
            { valor: "vidrio", nombre: "Vidrio", icono: "ri-window-line" },
        ],
    },
    methods: {
        CantidadNovedadesPendientesCalidad(item) {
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
        ActualizarNovedadesPendientesCalidad(cantidad) {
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

            const radicado = this.control_calidadold.find(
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
        AbrirOffcanvasNovedadesCalidad(item) {
            // Abre el offcanvas de novedades. El componente genérico
            // comp-novedades-ordenes carga las novedades de la orden desde el
            // backend usando el proceso = '5' (Calidad).
            this.mostrarComponenteNovedades = false;
            this.novedadOrden = item;
            this.$nextTick(() => {
                this.mostrarComponenteNovedades = true;
                $("#canvasNovedadesCalidad").offcanvas("show");
            });
        },
        destruirSelect2Filtros() {
            $(".select2Filtro").each(function () {
                const $select = $(this);
                if ($select.data("select2")) {
                    $select.select2("destroy");
                }
            });
        },
        inicializarSelect2Filtros() {
            this.destruirSelect2Filtros();
            $(".select2Filtro").select2({
                dropdownParent: $("#filtros"),
            });
        },
        reinicializarTooltips() {
            const selector = '[data-bs-toggle="tooltip"]';
            const elementos = document.querySelectorAll(selector);

            if (!elementos.length) {
                return;
            }

            // Compatibilidad: Bootstrap tooltip como plugin jQuery.
            if (
                typeof window.$ === "function" &&
                window.$.fn &&
                typeof window.$.fn.tooltip === "function"
            ) {
                window.$(selector).tooltip("dispose");
                window.$(selector).tooltip();
                return;
            }

            // Compatibilidad: Bootstrap 5 sin plugin jQuery.
            if (window.bootstrap && typeof window.bootstrap.Tooltip === "function") {
                elementos.forEach((el) => {
                    const instancia = window.bootstrap.Tooltip.getInstance(el);
                    if (instancia) {
                        instancia.dispose();
                    }
                    new window.bootstrap.Tooltip(el);
                });
            }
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
            this.$nextTick(() => {
                this.reinicializarTooltips();
            });
        },
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                },
            ]);
        },
        ListarControlCalidad() {
            this.control_calidad = [];
            this.control_calidadold = [];
            vue_global.ajax_peticion("ListarControlCalidad", null, [
                (respuesta) => {
                    this.control_calidad = respuesta.control_calidad;
                    this.control_calidadold = respuesta.control_calidad;
                    this.operariosSupervisores =
                        respuesta.operariosSupervisores;
                    this.$nextTick(() => {
                        this.CambiarNav(this.estadoActivo);
                        this.reinicializarTooltips();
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
            // Se usa la pestaña "todos" para asegurar que la tarjeta esté en la lista.
            this.CambiarNav("todos");
            this.$nextTick(() => {
                this.MostrarControlCalidad(
                    idCompartido,
                    this.isMobile ? "movil" : "pc"
                );
            });
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_calidad = [];

            if (!Array.isArray(this.control_calidadold)) {
                console.warn(
                    "control_calidadold no está definido o no es un array"
                );
                this.control_calidadold = [];
            }

            let filtrado = [];

            switch (this.estadoActivo) {
                case "en_proceso":
                    filtrado = this.control_calidadold.filter(
                        (item) => item.estado == 2 && !item.tiene_ordenes_devolucion
                    );
                    break;
                case "creado":
                    filtrado = this.control_calidadold.filter(
                        (item) => item.estado == 1 && !item.tiene_ordenes_devolucion
                    );
                    break;
                case "finalizado":
                    filtrado = this.control_calidadold.filter(
                        (item) => item.estado == 3 && !item.tiene_ordenes_devolucion
                    );
                    break;
                case "todos":
                    filtrado = this.control_calidadold.slice(); // copiar todo
                    break;
                case "devolucion":
                    filtrado = this.control_calidadold.filter(
                        (item) => item.tiene_ordenes_devolucion == true
                    );
                    break;
                case "novedades_pendientes":
                    filtrado = this.control_calidadold.filter(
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

            this.control_calidad = filtrado;
        },
        FiltrarOrdenesCalidad() {
            let id_obra = $("#sel_obra").val();

            let consecutivo_radicado =
                $("#txt_cod_rad_filtro").val()?.toLowerCase() || "";

            let consecutivo_calidad =
                $("#txt_consecutivo_calidad").val()?.toString().toLowerCase() ||
                "";
            this.estadoActivo = "todos";

            let resultado = [];

            if (
                id_obra != "todos" ||
                consecutivo_radicado != "" ||
                consecutivo_calidad != ""
            ) {
                resultado = this.control_calidadold.filter((item) => {
                    let cumpleObra =
                        id_obra != "todos" ? item.id_obra == id_obra : true;

                    let cumpleConsecutivo =
                        consecutivo_radicado != ""
                            ? (item.consecutivo_radicado || "")
                                  .toLowerCase()
                                  .includes(consecutivo_radicado)
                            : true;

                    let cumpleConsecutivoCalidad =
                        consecutivo_calidad != ""
                            ? (item.consecutivo?.toString().toLowerCase() || "")
                                  .includes(consecutivo_calidad)
                            : true;

                    return (
                        cumpleObra &&
                        cumpleConsecutivo &&
                        cumpleConsecutivoCalidad
                    );
                });
            } else {
                resultado = this.control_calidadold.slice(); // copia completa
            }

            // Ordenar por consecutivo como número
            resultado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_calidad = resultado;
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
        MostrarControlCalidad(id, tipo) {
            this.LimpiarRegistro();
            let registro = {
                id: id,
            };
            //buscar en this.control_calidad y llenar this.registro con un find o filter
            this.registro = this.control_calidad.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            this.destruirSelect2Filtros();
            this.mostrarFiltros = false;
            vue_global.ajax_peticion("MostrarControlCalidad", registro, [
                (respuesta) => {
                    this.btnMostrar = "Ver";
                    this.todos_seleccionados = false;
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;

                    this.ordenes_produccion_radicadosold = JSON.parse(
                        JSON.stringify(respuesta.ordenes_produccion_radicados)
                    );

                    if (this.estadoActivo === "novedades_pendientes") {
                        this.OrdenarOrdenesPorNovedadesPendientes(
                            this.ordenes_produccion_radicados
                        );
                    }

                    if (tipo == "movil") {
                        $("#listado-control-calidad-movil").css(
                            "display",
                            "none"
                        );
                        $("#listado-control-calidad-lines").css("display", "");
                    } else {
                        $("#listado-control-calidad").css("display", "none");
                        $("#listado-control-calidad-lines").css("display", "");
                    }
                    this.$nextTick(() => {
                        this.evitarCambioResponsable = true; // ACTIVAR la bandera
                        //necesito que recorrar ordenes_produccion_radciados si el estado es diferente a a dos seleccione el responsable en el select con el id sel_responsables_calidad + id
                        this.ordenes_produccion_radicados.forEach((orden) => {
                            if (
                                orden.estado_calidad != 2 &&
                                orden.ensamble_disponible
                            ) {
                                let selectId =
                                    "sel_responsables_calidad" + orden.id;
                                let selectElement =
                                    document.getElementById(selectId);
                                if (selectElement) {
                                    $(selectElement).val(
                                        orden.responsables || []
                                    );
                                    $(selectElement).trigger("change");
                                }
                                orden.nuevoResponsable = false;
                            }
                        });
                        this.evitarCambioResponsable = false; // DESACTIVAR la bandera
                        this.reinicializarTooltips();
                        $(".select2").select2({
                            dropdownParent: $("#listado-control-calidad-lines"),
                        });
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
        AbrirOffCanvasControlCalidad(orden, tipo) {
            this.todasSeleccionadas = false;
            this.registroOrden = {};
            this.tipo = tipo;
            this.filtroPiezasDevolver = "";
            this.procesoDevolucionSeleccionado = "";
            $("#canvasControlCalidad").offcanvas("show");
            this.formulario_calidad_orden = [];
            if (orden.formulario_calidad == null) {
                // Si es null, cargar todos los formularios activos
                this.formulario_calidad_orden = this.formulario_calidad
                    .filter((formulario) => formulario.estado == 1)
                    .map((formulario) => ({
                        ...formulario,
                        si: 0,
                        no: 0,
                        no_aplica: 1,
                        novedades: "",
                    }));
            } else {
                let formulario_calidad = JSON.parse(
                    orden.formulario_calidad || "[]"
                );
                this.formulario_calidad_orden = formulario_calidad;
            }
            this.$nextTick(() => {
                this.piezasSeleccionadas = 0;
                this.registroOrden = JSON.parse(JSON.stringify(orden));
                let piezasDevolucion = [];
                const piezasDevolucionRaw = this.registroOrden.piezasDevolucion;
                if (Array.isArray(piezasDevolucionRaw)) {
                    piezasDevolucion = piezasDevolucionRaw;
                } else if (
                    typeof piezasDevolucionRaw === "string" &&
                    piezasDevolucionRaw.trim() !== ""
                ) {
                    try {
                        const parsed = JSON.parse(piezasDevolucionRaw);
                        piezasDevolucion = Array.isArray(parsed) ? parsed : [];
                    } catch (error) {
                        piezasDevolucion = [];
                    }
                }

                const piezasDevolucionSet = new Set(
                    (Array.isArray(piezasDevolucion) ? piezasDevolucion : [])
                        .map((pieza) => {
                            if (pieza && typeof pieza === "object") {
                                return Number(
                                    pieza.consecutivo ?? pieza.id ?? pieza.pieza ?? pieza
                                );
                            }
                            return Number(pieza);
                        })
                        .filter((pieza) => !Number.isNaN(pieza))
                );
                const cantidad_estructuras = Number(this.registroOrden.cantidad_estructuras) || 0;
                // Solo se pueden devolver piezas que ya llegaron: con entregas
                // parciales la orden puede tener 28 piezas pero haber recibido 12,
                // y ofrecer las 28 dejaría devolver una que aún está en ensamble.
                const piezasRecibidas = Number(this.registroOrden.piezas_recibidas) || 0;
                const piezasDisponibles = piezasRecibidas > 0
                    ? Math.min(piezasRecibidas, cantidad_estructuras)
                    : cantidad_estructuras;
                // Si solo llegó una pieza, no hay nada que elegir: se devuelve esa
                // pieza, así que se marca seleccionada por defecto.
                const piezaUnica = piezasDisponibles === 1;
                this.registroOrden.piezas = [];
                for (let i = 1; i <= piezasDisponibles; i++) {
                    this.registroOrden.piezas.push({
                        id: i,
                        seleccionado: piezaUnica || piezasDevolucionSet.has(i),
                        consecutivo: i,
                        orden_produccion: this.registroOrden.orden_produccion,
                    });
                }

                // Preseleccionar el proceso al que ya fue devuelta la orden.
                // Se prioriza el historial de devoluciones (ultima_devolucion), que
                // conserva el proceso aun después de gestionada; si no existe, se cae
                // al estado transitorio (estado_{proceso} == 3).
                this.procesoDevolucionSeleccionado =
                    (this.registroOrden.ultima_devolucion &&
                        this.registroOrden.ultima_devolucion.proceso) ||
                    this.derivarProcesoDevolucion(this.registroOrden);

                //verificar el contador de piezas seleccionadas
                this.piezasSeleccionadas = (this.registroOrden.piezas || []).filter(
                    (item) => item.seleccionado
                ).length;

                this.todasSeleccionadas =
                    this.piezasSeleccionadas === (this.registroOrden.piezas || []).length;

                // Por defecto se propone revisar todo lo recibido que falta, que es
                // el caso normal
                const pendientes = this.avanceCalidad.pendientes;
                this.cantidadARevisar = pendientes > 0 ? pendientes : "";

                this.reinicializarTooltips();
            });
        },
        nombreProcesoDevolucion(valor) {
            const proceso = (this.procesosDevolucion || []).find(
                (p) => p.valor === valor
            );
            return proceso ? proceso.nombre : valor;
        },
        enDevolucion(item) {
            // La orden está en devolución si alguno de los procesos tiene su estado en 3.
            if (!item) {
                return false;
            }
            return (
                Number(item.estado_corte) === 3 ||
                Number(item.estado_troquelado) === 3 ||
                Number(item.estado_ensamble) === 3 ||
                Number(item.estado_silicona) === 3 ||
                Number(item.estado_vidrio) === 3
            );
        },
        derivarProcesoDevolucion(orden) {
            // Si un proceso tiene su estado en 3 (devolución), ese es el proceso al que se devolvió.
            if (!orden) {
                return "";
            }
            if (Number(orden.estado_corte) === 3) {
                return "corte";
            }
            if (Number(orden.estado_troquelado) === 3) {
                return "troquelado";
            }
            if (Number(orden.estado_ensamble) === 3) {
                return "ensamble";
            }
            if (Number(orden.estado_silicona) === 3) {
                return "silicona";
            }
            if (Number(orden.estado_vidrio) === 3) {
                return "vidrio";
            }
            return "";
        },
        aplicarDevolucionEnOrden(orden, proceso, piezas) {
            // Marca una orden (en memoria) como devuelta al proceso seleccionado.
            // Se usa tras guardar para que el "ver" inmediato muestre el proceso
            // y las piezas correctas sin recargar el detalle completo.
            if (!orden) {
                return;
            }
            const camposEstado = {
                corte: "estado_corte",
                troquelado: "estado_troquelado",
                ensamble: "estado_ensamble",
                silicona: "estado_silicona",
                vidrio: "estado_vidrio",
            };
            // Solo un proceso puede estar en devolución a la vez: limpiar
            // cualquier marca previa antes de fijar el proceso seleccionado.
            Object.values(camposEstado).forEach((campo) => {
                if (Number(orden[campo]) === 3) {
                    orden[campo] = 2;
                }
            });
            const campoSeleccionado = camposEstado[proceso];
            if (campoSeleccionado) {
                orden[campoSeleccionado] = 3;
            }
            // Al devolver a silicona la orden pasa a origen 2 para que el módulo
            // de silicona la liste (allí se filtran las órdenes con origen = 2).
            if (proceso === "silicona") {
                orden.origen = 2;
            }
            const piezasDevolucion = Array.isArray(piezas) ? piezas : [];
            orden.piezasDevolucion = piezasDevolucion;
            orden.piezas = piezasDevolucion;
            // Reflejar la devolución recién creada (pendiente de gestión) para que
            // el "ver" inmediato muestre el proceso y el panel informativo.
            orden.ultima_devolucion = {
                proceso: proceso || null,
                estado: 1,
                usuario_devuelve: null,
                fecha_devuelve: null,
                usuario_gestiona: null,
                fecha_gestiona: null,
            };
        },
        toggleSeleccion(pieza, desdeVModel = false){
            // En modo visualizar no se permite modificar las piezas a devolver.
            if (this.tipo == "ver") {
                if (desdeVModel) {
                    pieza.seleccionado = !pieza.seleccionado;
                }
                return;
            }
            if (!desdeVModel) {
                pieza.seleccionado = !pieza.seleccionado;
            }

            this.piezasSeleccionadas = (this.registroOrden.piezas || []).filter(
                (item) => item.seleccionado
            ).length;
            this.todasSeleccionadas =
                this.piezasSeleccionadas === (this.registroOrden.piezas || []).length;
        },
        toggleSeleccionarTodos(){
            // En modo visualizar no se permite modificar las piezas a devolver.
            if (this.tipo == "ver") {
                this.$nextTick(() => {
                    this.todasSeleccionadas =
                        this.piezasSeleccionadas ===
                        (this.registroOrden.piezas || []).length;
                });
                return;
            }
            this.$nextTick(() => {
                const seleccionarTodas = this.todasSeleccionadas;
                console.log(seleccionarTodas);

                this.registroOrden.piezas.forEach((pieza) => {
                    pieza.seleccionado = seleccionarTodas;
                });

                this.piezasSeleccionadas = seleccionarTodas
                    ? this.registroOrden.piezas.length
                    : 0;
                console.log(this.piezasSeleccionadas);
            });
            
        },
        ListarFormularioCalidad() {
            this.formulario_calidad = [];
            vue_global.ajax_peticion(
                "ListarFormularioCalidad",
                { modulo: "control-calidad" },
                [
                    (respuesta) => {
                        this.formulario_calidad = respuesta.formulario_calidad;
                    },
                ]
            );
        },
        AsignarResponsableCalidad(orden) {
            let ids_responsable = orden.responsables || [];
            if (!ids_responsable || ids_responsable.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un responsable.",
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
                            id_orden: orden.id,
                            ids_responsables: ids_responsable,
                            codigos_supervisores:
                                orden.codigos_supervisores || "",
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableCalidad",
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
                                        orden.estado_calidad = 1; // Asignado
                                        orden.nuevoResponsable = false;
                                        // Actualizar el old también
                                        let ordenOld =
                                            this.ordenes_produccion_radicadosold.find(
                                                (o) => o.id == orden.id
                                            );
                                        if (ordenOld) {
                                            ordenOld.estado_calidad = 1; // Asignado
                                            ordenOld.nuevoResponsable = false;
                                            ordenOld.responsables =
                                                ids_responsable;
                                            ordenOld.codigos_supervisores =
                                                orden.codigos_supervisores;
                                        }
                                        $("#canvasControlCalidad").offcanvas(
                                            "hide"
                                        );
                                        this.ListarControlCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ObtenerDatosXSupervisor(id_orden, ids_responsables) {
            console.log("ObtenerDatosXSupervisor", id_orden, ids_responsables);

            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;

            let idsArray = ids_responsables
                .map((id) => parseInt(id))
                .filter(Boolean);
            let ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == id_orden
            );
            let idsAnteriores = Array.isArray(ordenOld?.responsables)
                ? ordenOld.responsables
                : [];

            let nuevos = [...idsArray].sort().join(",");
            let anteriores = [...idsAnteriores].sort().join(",");

            // Asignar nuevos responsables
            orden.responsables = idsArray;

            let supervisoresSeleccionados = this.operariosSupervisores.filter(
                (supervisor) => idsArray.includes(supervisor.id)
            );

            let codigos = supervisoresSeleccionados
                .map((supervisor) =>
                    this.obtenerLetrasInicialesPalabras(supervisor.name, 2)
                )
                .join(",");

            let nombres = supervisoresSeleccionados
                .map((s) => s.name)
                .join(" - ");

            // Asignar códigos y nombres
            orden.codigos_supervisores = codigos;

            orden.nombres_responsables = nombres;

            // Evaluar si hay cambios con respecto al estado original
            if (
                (nuevos != anteriores && idsArray.length > 0) ||
                (anteriores.length > 0 && idsArray.length == 0)
            ) {
                orden.nuevoResponsable = true;
            } else {
                orden.nuevoResponsable = false;
            }
        },

        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(
                palabra,
                cantidadLetras
            );
        },
        Volver(tipo) {
            this.btnMostrar = "";
            if (tipo == "movil") {
                $("#listado-control-calidad-movil").css("display", "");
                $("#listado-control-calidad-lines").css("display", "none");
            } else {
                $("#listado-control-calidad").css("display", "");
                $("#listado-control-calidad-lines").css("display", "none");
            }
            this.$nextTick(() => {
                if (this.mostrarFiltros) {
                    this.inicializarSelect2Filtros();
                } else {
                    this.destruirSelect2Filtros();
                }
            });
        },
        seleccionarOpcion(item, opcion, event) {
            const isChecked = event.target.checked;

            // Resetear todos a 0 si se desmarca la única seleccionada
            if (!isChecked) {
                // Si la opción actual es la única activa
                const totalSeleccionados =
                    (item.si ? 1 : 0) +
                    (item.no ? 1 : 0) +
                    (item.no_aplica ? 1 : 0);
                if (totalSeleccionados == 1) {
                    item.si = 0;
                    item.no = 0;
                    item.no_aplica = 0;
                    item.novedades = ""; // Limpiar novedades si se desmarca la única opción
                    return;
                }
            }

            // Si se marca una opción, desmarcar las otras
            if (isChecked) {
                if (opcion == "si") {
                    item.si = 1;
                    item.no = 0;
                    item.no_aplica = 0;
                    item.novedades = ""; // Limpiar novedades si se marca "Sí"
                } else if (opcion == "no") {
                    item.si = 0;
                    item.no = 1;
                    item.no_aplica = 0;
                } else if (opcion == "no_aplica") {
                    item.si = 0;
                    item.no = 0;
                    item.no_aplica = 1;
                    item.novedades = ""; // Limpiar novedades si se marca "No aplica"
                }
            }
        },
        GuardarControlMaterial() {
            let tieneNo = false;
            for (let i = 0; i < this.formulario_calidad_orden.length; i++) {
                let formulario = this.formulario_calidad_orden[i];

                // Caso 1: No se ha seleccionado ninguna opción
                if (
                    formulario.si == 0 &&
                    formulario.no == 0 &&
                    formulario.no_aplica == 0
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Debe seleccionar una opción en: ${formulario.descripcion}.`,
                    });
                    return false;
                }

                // Caso 2: Se seleccionó "No" pero no hay observación
                if (
                    formulario.no == 1 &&
                    (!formulario.novedades || formulario.novedades.trim() == "")
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Debe ingresar una observación en: ${formulario.descripcion}.`,
                    });
                    return false;
                }
                if (formulario.no == 1) {
                    tieneNo = true;
                }
            }
            if (tieneNo) {

                if (!this.procesoDevolucionSeleccionado) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Debe seleccionar el proceso de producción al que desea devolver la orden.",
                    });
                    return false;
                }

                const cantidadPiezasSeleccionadas = (this.registroOrden.piezas || []).filter(
                    (pieza) => pieza.seleccionado
                ).length;

                if (cantidadPiezasSeleccionadas < 1) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Debe seleccionar las piezas a devolver.",
                    });
                    return false;
                }
            }
            if (
                this.registroOrden.ubicacion == "" ||
                this.registroOrden.ubicacion == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por Favor, Ingrese Ubicación",
                });
                return false;
            }
            // No se puede revisar más de lo que llegó y está sin revisar
            const cantidadARevisar = parseInt(this.cantidadARevisar);
            if (!cantidadARevisar || cantidadARevisar <= 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, ingrese la cantidad de piezas revisadas.",
                });
                return false;
            }
            if (
                this.avanceCalidad.pendientes > 0 &&
                cantidadARevisar > this.avanceCalidad.pendientes
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: `Solo hay ${this.avanceCalidad.pendientes} piezas pendientes de revisión.`,
                });
                return false;
            }
            const piezasADevolver = (this.registroOrden.piezas || []).filter(
                (pieza) => pieza.seleccionado
            ).length;
            if (tieneNo && piezasADevolver > cantidadARevisar) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No puede devolver más piezas de las que está revisando.",
                });
                return false;
            }
            // El cierre lo decide el conteo: si esta revisión completa las piezas de
            // la orden, calidad queda finalizada al guardar. Una devolución nunca
            // cierra, porque esas piezas hay que volver a revisarlas.
            const completaOrden =
                !tieneNo &&
                this.avanceCalidad.total > 0 &&
                this.avanceCalidad.procesadas + cantidadARevisar >=
                    this.avanceCalidad.total;

            let mensajeConfirmacion = "¿Está seguro de guardar este registro?";
            let textoBotonConfirmar = "Sí, guardar";

            if (completaOrden) {
                mensajeConfirmacion =
                    `Con estas ${cantidadARevisar} piezas se completan las ${this.avanceCalidad.total} de la orden, ` +
                    "así que calidad quedará finalizada. ¿Desea continuar?";
                textoBotonConfirmar = "Sí, guardar y finalizar";
            } else if (!tieneNo) {
                const faltan =
                    this.avanceCalidad.total -
                    this.avanceCalidad.procesadas -
                    cantidadARevisar;
                mensajeConfirmacion =
                    `Se registrarán ${cantidadARevisar} piezas revisadas y la orden seguirá pendiente: ` +
                    `faltan ${faltan} piezas de la orden. ¿Desea continuar?`;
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
                    text: mensajeConfirmacion,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: textoBotonConfirmar,
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: this.registroOrden.id,
                            formulario_calidad: this.formulario_calidad_orden,
                            ubicacion: this.registroOrden.ubicacion,
                            marca_bodega:
                                this.registroOrden.marca_bodega == true ? 1 : 0,
                            observaciones: this.registroOrden.observaciones,
                            origen: this.registroOrden.origen,
                            modulo: "control-calidad",
                            cantidad: cantidadARevisar,
                            proceso_devolucion: this.procesoDevolucionSeleccionado || null,
                            piezas: (this.registroOrden.piezas || [])
                                .filter((pieza) => pieza.seleccionado)
                                .map((pieza) => pieza.consecutivo),
                        };
                        vue_global.ajax_peticion(
                            "GuardarControlMaterial",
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
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (orden) =>
                                                    orden.id ==
                                                    this.registroOrden.id
                                            );

                                        let ordenOld =
                                            this.ordenes_produccion_radicadosold.find(
                                                (orden) =>
                                                    orden.id ==
                                                    this.registroOrden.id
                                            );

                                        if (orden) {
                                            orden.estado_calidad =
                                                respuesta.estadoActual;
                                            orden.formulario_calidad =
                                                respuesta.descripcionJson;
                                            orden.ubicacion =
                                                this.registroOrden.ubicacion;
                                            orden.marca_bodega =
                                                this.registroOrden.marca_bodega;
                                            orden.observaciones =
                                                this.registroOrden.observaciones;
                                            if (tieneNo) {
                                                // Reflejar la devolución recién guardada (proceso y piezas)
                                                // para que al visualizarla de inmediato se muestre correcta,
                                                // sin depender de recargar el detalle.
                                                this.aplicarDevolucionEnOrden(
                                                    orden,
                                                    this.procesoDevolucionSeleccionado,
                                                    registro.piezas
                                                );
                                            } else {
                                                orden.piezas =
                                                    orden.piezasDevolucion || [];
                                            }
                                        }

                                        if (ordenOld) {
                                            ordenOld.estado_calidad =
                                                respuesta.estadoActual;
                                            ordenOld.formulario_calidad =
                                                respuesta.descripcionJson;
                                            ordenOld.ubicacion =
                                                this.registroOrden.ubicacion;
                                            ordenOld.marca_bodega =
                                                this.registroOrden.marca_bodega;
                                            ordenOld.observaciones =
                                                this.registroOrden.observaciones;
                                            if (tieneNo) {
                                                this.aplicarDevolucionEnOrden(
                                                    ordenOld,
                                                    this.procesoDevolucionSeleccionado,
                                                    registro.piezas
                                                );
                                            }
                                        }

                                        // ListarControlCalidad solo recarga la lista de
                                        // radicados, no las órdenes del detalle, y el
                                        // offcanvas trabaja sobre una copia: sin esto el
                                        // conteo del listado se quedaría en el de antes
                                        // de la revisión
                                        this.ActualizarAvanceCalidad(
                                            this.registroOrden.id,
                                            respuesta.avance
                                        );

                                        $("#canvasControlCalidad").offcanvas(
                                            "hide"
                                        );
                                        this.ListarControlCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        /**
         * Refleja en el listado el conteo de piezas que devolvió el servidor.
         *
         * Sin esto una revisión parcial no se vería: el listado seguiría diciendo
         * que calidad no ha revisado nada hasta volver a abrir el radicado.
         */
        ActualizarAvanceCalidad(idOrden, avance) {
            if (!avance) {
                return;
            }
            const campos = {
                piezas_recibidas: avance.recibido,
                piezas_procesadas: avance.procesado,
                piezas_pendientes: avance.pendiente,
                piezas_por_llegar: avance.por_llegar,
                total_piezas_ensamble: avance.total,
                total_ensamblado: avance.ensamblado,
                cantidad_pendiente_ensamble: avance.pendiente_ensamble,
                ensamble_disponible: avance.ensamble_disponible,
                proceso_habilitado: avance.habilitado,
                proceso_completo: avance.completo,
            };

            [
                this.ordenes_produccion_radicados,
                this.ordenes_produccion_radicadosold,
            ].forEach((lista) => {
                const orden = (lista || []).find((item) => item.id == idOrden);
                if (!orden) {
                    return;
                }
                Object.keys(campos).forEach((campo) => {
                    this.$set(orden, campo, campos[campo]);
                });
            });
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
        SeleccionarOrden(orden) {
            // Sincronizar 'seleccionado' con el array old
            const ordenOld = this.ordenes_produccion_radicadosold.find(
                (item) => item.id == orden.id
            );
            if (ordenOld) {
                ordenOld.seleccionado = orden.seleccionado;
            }
            // Filtrar solo los que tienen habilitadoTroquelado igual a 2
            const ordenesFiltradas = this.ordenes_produccion_radicados.filter(
                (item) =>
                    item.estado_calidad != 2 &&
                    item.proceso_habilitado &&
                    item.piezas_pendientes > 0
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
                    // const seleccionado =
                    //     (item.ensamble_disponible &&
                    //     item.estado_calidad != 2 &&
                    //     item.actividad != 0 &&
                    //     (item.origen != 2 || item.estado_silicona == 2)) || this.tipoUser == 'admin'
                    //         ? this.todos_seleccionados
                    //         : false;
                    const seleccionado = this.todos_seleccionados;
                    item.seleccionado = seleccionado;

                    // También en old
                    const oldItem = this.ordenes_produccion_radicadosold.find(
                        (o) => o.id == item.id
                    );
                    if (oldItem) {
                        oldItem.seleccionado = seleccionado;
                    }
                }
            });
        },
        AbrirModalAsignarResponsables() {
            // 1. Filtrar solo los seleccionados
            this.ordenes_produccion_radicados_seleccionadas =
                this.ordenes_produccion_radicados.filter(
                    (item) => item.seleccionado
                );

            // 2. Asegurar que responsables sea array (por si acaso)
            this.ordenes_produccion_radicados_seleccionadas.sort((a, b) => {
                let aLength = Array.isArray(a.responsables)
                    ? a.responsables.length
                    : 0;
                let bLength = Array.isArray(b.responsables)
                    ? b.responsables.length
                    : 0;
                return bLength - aLength; // Descendente
            });

            $("#sel_asignar_responsables").val("").trigger("change");

            // 3. Mostrar el modal y aplicar select2
            this.$nextTick(() => {
                $("#sel_asignar_responsables").select2({
                    dropdownParent: $("#modalAsignarResponsable"),
                });
                $("#modalAsignarResponsable").modal("show");
            });
        },
        AsignarResponsableMultiple() {
            let responsables = $("#sel_asignar_responsables")
                .val()
                .map((id) => parseInt(id));
            let codigo_supervisor = null;

            let supervisoresSeleccionados = this.operariosSupervisores.filter(
                (supervisor) => responsables.includes(supervisor.id)
            );

            codigo_supervisor = supervisoresSeleccionados
                .map((supervisor) =>
                    this.obtenerLetrasInicialesPalabras(supervisor.name, 2)
                )
                .join(",");

            console.log(
                "Supervisores seleccionados:",
                supervisoresSeleccionados
            );
            console.log("Código supervisor:", codigo_supervisor);

            if (responsables.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un responsable",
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
                    text: "¿Está seguro de asignar el responsable/s?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, asignar",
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
                            ids_responsables: responsables,
                            ids_ordenes: ids_ordenes,
                            codigo_supervisor: codigo_supervisor,
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableMultiple",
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
                                            $("#sel_responsables_calidad" + id)
                                                .val(responsables)
                                                .trigger("change");

                                            let orden =
                                                this.ordenes_produccion_radicados.find(
                                                    (orden) => orden.id == id
                                                );
                                            let ordenOld =
                                                this.ordenes_produccion_radicadosold.find(
                                                    (orden) => orden.id == id
                                                );

                                            setTimeout(() => {
                                                if (orden) {
                                                    orden.estado_calidad = 1;
                                                    orden.nuevoResponsable = false;
                                                }
                                                if (ordenOld) {
                                                    ordenOld.estado_calidad = 1;
                                                    ordenOld.nuevoResponsable = false;
                                                    ordenOld.responsables =
                                                        responsables;
                                                    ordenOld.codigo_supervisor =
                                                        codigo_supervisor;
                                                }
                                            }, 200);
                                        }
                                        //cerrar el modal
                                        $("#modalAsignarResponsable").modal(
                                            "hide"
                                        );
                                        this.ordenes_produccion_radicados_seleccionadas =
                                            [];
                                        this.ListarControlCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
            this.$nextTick(() => {
                if (this.mostrarFiltros) {
                    this.inicializarSelect2Filtros();
                } else {
                    this.destruirSelect2Filtros();
                }
            });
        },
        Buscar() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();

            if (dato == "") {
                this.ordenes_produccion_radicados =
                    this.ordenes_produccion_radicadosold;
                this.$nextTick(() => {
                    this.ordenes_produccion_radicados.forEach((orden) => {
                        if (orden.estado_calidad != 2) {
                            let selectId =
                                "sel_responsables_calidad" + orden.id;
                            let selectElement =
                                document.getElementById(selectId);
                            if (selectElement) {
                                $(selectElement).val(orden.responsables || []);
                                $(selectElement).trigger("change");
                            }
                        }
                    });
                    // Destruir cualquier instancia previa de Select2
                    $(".select2").each(function () {
                        if ($(this).hasClass("select2-hidden-accessible")) {
                            $(this).select2("destroy");
                        }
                    });

                    // Volver a inicializar Select2
                    $(".select2").select2({
                        dropdownParent: $("#listado-control-calidad-lines"),
                    });
                });

                return false;
            }

            if (this.ordenes_produccion_radicadosold.length === 0) {
                this.ordenes_produccion_radicadosold =
                    this.ordenes_produccion_radicados;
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
                    }
                }

                // Caso 3: búsqueda por estado (según reglas visuales)
                let estado = "";
                if (persona.actividad == 0) {
                    estado = "anulado";
                } else if (!persona.proceso_habilitado) {
                    estado = "pendiente en ensamble";
                } else if (
                    persona.estado_calidad == 2 &&
                    persona.proceso_habilitado &&
                    persona.actividad != 0
                ) {
                    estado = "finalizado";
                } else if (
                    (!persona.estado_calidad ||
                        persona.estado_calidad == 0 ||
                        persona.estado_calidad == 1) &&
                    persona.proceso_habilitado &&
                    persona.actividad != 0
                ) {
                    // Mientras calidad no termine la orden está pendiente, sin
                    // importar si el proceso anterior ya entregó todas las piezas.
                    // Es el mismo estado que muestra el badge.
                    estado = "pendiente";
                }

                if (estado.includes(dato)) {
                    return true;
                }

                return false;
            });

            this.ordenes_produccion_radicados = personasFiltradas;
            this.$nextTick(() => {
                this.ordenes_produccion_radicados.forEach((orden) => {
                    if (orden.estado_calidad != 2) {
                        let selectId = "sel_responsables_calidad" + orden.id;
                        let selectElement = document.getElementById(selectId);
                        if (selectElement) {
                            $(selectElement).val(orden.responsables || []);
                            $(selectElement).trigger("change");
                        }
                    }
                });
                // Destruir cualquier instancia previa de Select2
                $(".select2").each(function () {
                    if ($(this).hasClass("select2-hidden-accessible")) {
                        $(this).select2("destroy");
                    }
                });

                // Volver a inicializar Select2
                $(".select2").select2({
                    dropdownParent: $("#listado-control-calidad-lines"),
                });
            });
        },
        getClass(item) {
            if (item.si == 1) return "form-check-success";
            if (item.no == 1) return "form-check-danger";
            return "form-check-info";
        },
        getClasRadicado() {
            //necesitoque busque en this.ordenes_produccion_radicados y me devuelva la clase
            //aegun las siguientes condiciones, si todos los estadoi_corte estan en 2, devolvera accordion-success,
            //pero si esta en null y o en 1 devolver warning
            let estado = this.ordenes_produccion_radicados.every(
                (item) => item.estado_calidad == 2 || item.actividad == 0
            );
            if (estado) {
                return "accordion-success";
            }
            return "accordion-warning";
        },
        ListarDatosIniciales() {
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
                modulo: "control-calidad",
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
        async ObtenerFechaServidorColombia() {
            try {
                const respuesta = await new Promise((resolve, reject) => {
                    vue_global.ajax_peticion("ObtenerFechaColombia", null, [
                        (resp) => {
                            if (resp && resp.Tipo === "success" && resp.fecha) {
                                resolve(resp.fecha);
                                return;
                            }
                            reject(resp);
                        },
                    ]);
                });
                return respuesta;
            } catch (error) {
                console.error("No fue posible obtener la fecha del servidor:", error);
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "No fue posible obtener la fecha del servidor (hora Colombia). Intente de nuevo.",
                });
                return null;
            }
        },
        async GenerarEtiquetaPD2_FAST() {

            /* ============================================================
                1. RECOLECTAR ETIQUETAS (TEMPORALES)
            ============================================================ */
            let etiquetas = [];
            let compOrdenesProduccion = this.$refs.compOrdenProduccionEtiqueta;

            if (Array.isArray(compOrdenesProduccion)) {
                for (let c = 0; c < compOrdenesProduccion.length; c++) {
                    const comp = compOrdenesProduccion[c];
                    for (let e = 0; e < comp.estructurasSeleccionadas.length; e++) {
                        const estructura = comp.estructurasSeleccionadas[e];
                        for (let t = 0; t < comp.etiquetas.length; t++) {
                            const etiqueta = comp.etiquetas[t];
                            console.log(etiqueta);
                            for (let i = 0; i < etiqueta.cantidad_etiquetas; i++) {
                                console.log(etiqueta.id_tipo_etiqueta);
                                if (etiqueta.id_tipo_etiqueta == 0 || etiqueta.id_tipo_etiqueta == null || etiqueta.id_tipo_etiqueta == undefined) {
                                    console.log("entro");
                                    Swal.fire({
                                        icon: "warning",
                                        title: "¡Alerta!",
                                        text: `Seleccione el tipo etiqueta para la OP: ${estructura.orden_produccion}`,
                                    });
                                    
                                    return false;  
                                }
                                etiquetas.push({
                                    id_orden_produccion: comp.item.id,
                                    consecutivo_radicado: this.registro.consecutivo_radicado,
                                    nombre_obra: this.registro.nombre_obra,
                                    numero_estructura: estructura.consecutivo,
                                    orden_produccion: estructura.orden_produccion,
                                    id_tipo_etiqueta: etiqueta.id_tipo_etiqueta,
                                    tipo_estructura_nombre: etiqueta.tipo_estructura,
                                    codido_tipo_etiqueta: etiqueta.codido_tipo_etiqueta,
                                    ubicacion: estructura.ubicacion,
                                    cantidad_estructuras: estructura.cantidad_estructuras,
                                    observaciones: etiqueta.observaciones,
                                    cantidad: etiqueta.cantidad,

                                    // ⚠️ TEMPORALES
                                    indice: i + 1,
                                    cantidad_etiquetas: etiqueta.cantidad_etiquetas,
                                    codigo_producto: null,
                                });
                            }
                        }
                    }
                }
            }

            if (!etiquetas.length) {
                Swal.fire("Sin etiquetas", "No hay etiquetas para generar", "warning");
                return;
            }

            /* ============================================================
            2. GUARDAR ETIQUETAS (BACKEND DEVUELVE LAS REALES)
            ============================================================ */
            let registro = { etiquetas };
            let fechaAcual = "";

            let etiquetasFinales = await new Promise((resolve, reject) => {
                vue_global.ajax_peticion("GuardarEtiquetasGeneradas", registro, [
                    (respuesta) => {
                        if (respuesta.Tipo === "success") {
                            resolve(respuesta.etiquetas);
                            fechaAcual = respuesta.fecha ? respuesta.fecha : new Date().toISOString().split("T")[0];
                        } else {
                            reject(respuesta);
                            fechaAcual = respuesta.fecha ? respuesta.fecha : new Date().toISOString().split("T")[0];
                        }
                    }
                ]);
            });

            // 🔥 USAMOS LAS ETIQUETAS YA NORMALIZADAS
            etiquetas = etiquetasFinales;
        
            /* ============================================================
               2. LIBRERÍAS
            ============================================================ */
            const jsPDFCtor = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
            const QRCodeLib = window.QRCode || window.qrcode;
        
            if (!jsPDFCtor || !QRCodeLib) {
                alert("Faltan librerías jsPDF o QRCode");
                return;
            }
        
            /* ============================================================
               3. HELPERS
            ============================================================ */
            async function getQrDataUrl(text, opts = {}) {
                const safeText = text != null ? String(text) : "";
                const size = opts.width || 256;
                const ecLevel = opts.errorCorrectionLevel || "M";
            
                // 1️⃣ QRCode (qrcode.js moderno)
                if (window.QRCode && typeof window.QRCode.toDataURL === "function") {
                    return await window.QRCode.toDataURL(safeText, {
                        width: size,
                        margin: 1,
                        errorCorrectionLevel: ecLevel,
                    });
                }
            
                // 2️⃣ QRCode con canvas
                if (window.QRCode && typeof window.QRCode.toCanvas === "function") {
                    const canvas = document.createElement("canvas");
                    await window.QRCode.toCanvas(canvas, safeText, {
                        width: size,
                        margin: 1,
                        errorCorrectionLevel: ecLevel,
                    });
                    return canvas.toDataURL("image/png");
                }
            
                // 3️⃣ qrcode-generator (fallback)
                if (typeof window.qrcode === "function") {
                    const qr = window.qrcode(0, ecLevel);
                    qr.addData(safeText);
                    qr.make();
                    return qr.createDataURL(4, 2);
                }
            
                throw new Error("No se encontró ninguna librería QR compatible");
            }
            
        
            /* ============================================================
               4. CONFIG PDF (90mm x 40mm)
            ============================================================ */
            const PT_MM = 2.83465;
            const PAGE_W = 90 * PT_MM;
            const PAGE_H = 40 * PT_MM;
        
            const doc = new jsPDFCtor({
                unit: "pt",
                format: [PAGE_W, PAGE_H],
                orientation: "landscape",
                compress: true,
            });
        
            doc.setFont("Helvetica");
        
            /* ============================================================
               5. CACHE DE QR (CLAVE DE VELOCIDAD)
            ============================================================ */
            const qrCache = new Map();
        
            /* ============================================================
               6. GENERACIÓN ULTRA RÁPIDA
            ============================================================ */
            for (let i = 0; i < etiquetas.length; i++) {
                const etq = etiquetas[i];
        
                if (i > 0) doc.addPage([PAGE_W, PAGE_H], "landscape");
        
                /* ---------- QR ---------- */
                const qrKey = etq.codigo_producto;
                let qrImg;
        
                if (qrCache.has(qrKey)) {
                    qrImg = qrCache.get(qrKey);
                } else {
                    qrImg = await getQrDataUrl(qrKey);
                    qrCache.set(qrKey, qrImg);
                }
        
               /* ======================================================
                7. DIBUJO (DISEÑO) — OPTIMIZADO SIN CAMBIOS VISUALES
                ====================================================== */

                // ===== CONSTANTES DE LAYOUT =====
                const M_LEFT = 12 * PT_MM;
                const M_TOP  = 4 * PT_MM;
                const COL_LEFT_W = 50 * PT_MM;

                const QR_X = PAGE_W - (28 * PT_MM);
                const QR_Y = M_TOP + 6;
                const QR_S = 16.5 * PT_MM;

                // ===== FUENTE BASE =====
                doc.setFont("Helvetica", "bold");

                // ===== COLUMNA IZQUIERDA =====

                // Radicado
                doc.setFontSize(10.5);
                doc.text(
                    etq.consecutivo_radicado,
                    M_LEFT + 1.5,
                    M_TOP + 5
                );

                // Nombre obra (con salto automático)
                doc.setFontSize(9.5);
                const obraLines = doc.splitTextToSize(
                    etq.nombre_obra,
                    COL_LEFT_W
                );
                doc.text(
                    obraLines,
                    M_LEFT + 1.5,
                    M_TOP + 17.5
                );

                // Detalles (NO SE TOCAN POSICIONES)
                doc.setFontSize(8.5);

                doc.text(
                    `Cant: ${etq.cantidad}`,
                    M_LEFT + 1.5,
                    M_TOP + 57.3
                );
                doc.text(
                    `Pza: ${etq.numero_estructura}/${etq.cantidad_estructuras}`,
                    M_LEFT + 1.5,
                    M_TOP + 67.3
                );

                doc.text(
                    `Tipo: ${etq.tipo_estructura_nombre} - ${etq.indice}/${etq.cantidad_etiquetas}`,
                    M_LEFT + 1.5,
                    M_TOP + 77.3
                );

                // Ubicación con salto de línea inteligente para evitar superposición con marca
                doc.setFontSize(8.5);
                const ubicacionTexto = `${etq.ubicacion || 'SIN DEFINIR'}`;
                
                // Calcular el ancho máximo permitido antes de llegar a la marca "Sodeker SAS"
                // La marca está centrada en QR_X + 32, necesitamos calcular dónde empieza realmente
                const MARCA_CENTER_X = QR_X + 32;
                // Estimar el ancho del texto "Sodeker SAS" con fuente 8.5 (aproximadamente 50pt)
                const MARCA_TEXT_WIDTH = 50; // Ancho aproximado de "Sodeker SAS"
                const MARCA_START_X = MARCA_CENTER_X - (MARCA_TEXT_WIDTH / 2);
                // Dejamos un margen de seguridad de 8mm antes de donde empieza la marca
                const MAX_WIDTH_UBICACION = MARCA_START_X - M_LEFT - (8 * PT_MM);
                
                // Dividir el texto en líneas respetando palabras completas
                // splitTextToSize automáticamente evita cortar palabras a la mitad
                const ubicacionLines = doc.splitTextToSize(
                    ubicacionTexto,
                    MAX_WIDTH_UBICACION
                );
                
                // Dibujar cada línea de ubicación
                const LINE_HEIGHT = 10; // Altura entre líneas
                ubicacionLines.forEach((line, index) => {
                    doc.text(
                        index === 0 ? `Ubic: ${line}` : line,
                        M_LEFT + 1.5,
                        M_TOP + 87.3 + (index * LINE_HEIGHT)
                    );
                }); 
                /* ---------- COLUMNA DERECHA (CENTRADO REAL) ---------- */

                const COL_DER_CENTER_X = PAGE_W - (15 * PT_MM);
                const SHIFT_UP = 3 * PT_MM;

                // QR
                const QR_X_FINAL = COL_DER_CENTER_X - (QR_S / 2);
                doc.addImage(
                    qrImg,
                    "PNG",
                    QR_X_FINAL,
                    QR_Y - SHIFT_UP,
                    QR_S,
                    QR_S
                );

                // Código producción
                doc.setFontSize(10);
                doc.setFont(undefined, "bold");
                doc.text(
                    String(etq.orden_produccion),
                    COL_DER_CENTER_X,
                    (QR_Y - SHIFT_UP) + QR_S + (4 * PT_MM),
                    { align: "center" }
                );
                // Fecha
                doc.setFontSize(7.5);
                doc.text(
                    fechaAcual,
                    COL_DER_CENTER_X,
                    (QR_Y - SHIFT_UP) + QR_S + (7.5 * PT_MM),
                    { align: "center" }
                );

                // Marca
                doc.setFontSize(8.5);
                doc.text(
                    "Sodeker SAS",
                    QR_X + 32,
                    PAGE_H - 11,
                    { align: "center" }
                );

            }
        
            /* ============================================================
               8. GUARDAR
            ============================================================ */
            const fecha = fechaAcual ? fechaAcual : new Date().toISOString().split("T")[0];
            doc.save(`Etiquetas_${fecha}.pdf`);

            //cerrar el modal
            $("#modalGenerarEtiquetas").modal("hide");
        },
        // async GenerarEtiquetaPD2_FAST() {

        //     /* ============================================================
        //         1. RECOLECTAR ETIQUETAS (TEMPORALES)
        //     ============================================================ */
        //     let etiquetas = [];
        //     let compOrdenesProduccion = this.$refs.compOrdenProduccionEtiqueta;

        //     if (Array.isArray(compOrdenesProduccion)) {
        //         for (let c = 0; c < compOrdenesProduccion.length; c++) {
        //             const comp = compOrdenesProduccion[c];
        //             for (let e = 0; e < comp.estructurasSeleccionadas.length; e++) {
        //                 const estructura = comp.estructurasSeleccionadas[e];
        //                 for (let t = 0; t < comp.etiquetas.length; t++) {
        //                     const etiqueta = comp.etiquetas[t];
        //                     console.log(etiqueta);
        //                     for (let i = 0; i < etiqueta.cantidad_etiquetas; i++) {
        //                         console.log(etiqueta.id_tipo_etiqueta);
        //                         if (etiqueta.id_tipo_etiqueta == 0 || etiqueta.id_tipo_etiqueta == null || etiqueta.id_tipo_etiqueta == undefined) {
        //                             console.log("entro");
        //                             Swal.fire({
        //                                 icon: "warning",
        //                                 title: "¡Alerta!",
        //                                 text: `Seleccione el tipo etiqueta para la OP: ${estructura.orden_produccion}`,
        //                             });
                                    
        //                             return false;  
        //                         }
        //                         etiquetas.push({
        //                             id_orden_produccion: comp.item.id,
        //                             consecutivo_radicado: this.registro.consecutivo_radicado,
        //                             nombre_obra: this.registro.nombre_obra,
        //                             numero_estructura: estructura.consecutivo,
        //                             orden_produccion: estructura.orden_produccion,
        //                             id_tipo_etiqueta: etiqueta.id_tipo_etiqueta,
        //                             tipo_estructura_nombre: etiqueta.tipo_estructura,
        //                             codido_tipo_etiqueta: etiqueta.codido_tipo_etiqueta,
        //                             ubicacion: estructura.ubicacion,
        //                             cantidad_estructuras: estructura.cantidad_estructuras,
        //                             observaciones: etiqueta.observaciones,
        //                             cantidad: etiqueta.cantidad,

        //                             // ⚠️ TEMPORALES
        //                             indice: i + 1,
        //                             cantidad_etiquetas: etiqueta.cantidad_etiquetas,
        //                             codigo_producto: null,
        //                         });
        //                     }
        //                 }
        //             }
        //         }
        //     }

        //     if (!etiquetas.length) {
        //         Swal.fire("Sin etiquetas", "No hay etiquetas para generar", "warning");
        //         return;
        //     }

        //     const fechaAcual = await this.ObtenerFechaServidorColombia();
        //     if (!fechaAcual) {
        //         return;
        //     }
        
        //     /* ============================================================
        //        2. LIBRERÍAS
        //     ============================================================ */
        //     const jsPDFCtor = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
        //     const QRCodeLib = window.QRCode || window.qrcode;
        
        //     if (!jsPDFCtor || !QRCodeLib) {
        //         alert("Faltan librerías jsPDF o QRCode");
        //         return;
        //     }
        
        //     /* ============================================================
        //        3. HELPERS
        //     ============================================================ */
        //     async function getQrDataUrl(text, opts = {}) {
        //         const safeText = text != null ? String(text) : "";
        //         const size = opts.width || 256;
        //         const ecLevel = opts.errorCorrectionLevel || "M";
            
        //         // 1️⃣ QRCode (qrcode.js moderno)
        //         if (window.QRCode && typeof window.QRCode.toDataURL === "function") {
        //             return await window.QRCode.toDataURL(safeText, {
        //                 width: size,
        //                 margin: 1,
        //                 errorCorrectionLevel: ecLevel,
        //             });
        //         }
            
        //         // 2️⃣ QRCode con canvas
        //         if (window.QRCode && typeof window.QRCode.toCanvas === "function") {
        //             const canvas = document.createElement("canvas");
        //             await window.QRCode.toCanvas(canvas, safeText, {
        //                 width: size,
        //                 margin: 1,
        //                 errorCorrectionLevel: ecLevel,
        //             });
        //             return canvas.toDataURL("image/png");
        //         }
            
        //         // 3️⃣ qrcode-generator (fallback)
        //         if (typeof window.qrcode === "function") {
        //             const qr = window.qrcode(0, ecLevel);
        //             qr.addData(safeText);
        //             qr.make();
        //             return qr.createDataURL(4, 2);
        //         }
            
        //         throw new Error("No se encontró ninguna librería QR compatible");
        //     }
            
        
        //     /* ============================================================
        //        4. CONFIG PDF (90mm x 40mm)
        //     ============================================================ */
        //     const PT_MM = 2.83465;
        //     const PAGE_W = 90 * PT_MM;
        //     const PAGE_H = 40 * PT_MM;
        
        //     const doc = new jsPDFCtor({
        //         unit: "pt",
        //         format: [PAGE_W, PAGE_H],
        //         orientation: "landscape",
        //         compress: true,
        //     });
        
        //     doc.setFont("Helvetica");
        
        //     /* ============================================================
        //        5. CACHE DE QR (CLAVE DE VELOCIDAD)
        //     ============================================================ */
        //     const qrCache = new Map();
        
        //     /* ============================================================
        //        6. GENERACIÓN ULTRA RÁPIDA
        //     ============================================================ */
        //     for (let i = 0; i < etiquetas.length; i++) {
        //         const etq = etiquetas[i];
        
        //         if (i > 0) doc.addPage([PAGE_W, PAGE_H], "landscape");
        
        //         /* ---------- QR ---------- */
        //         const qrKey =
        //             etq.codigo_producto ||
        //             `${etq.orden_produccion || ""}-${etq.numero_estructura || ""}-${etq.id_tipo_etiqueta || ""}-${etq.indice || (i + 1)}`;
        //         let qrImg;
        
        //         if (qrCache.has(qrKey)) {
        //             qrImg = qrCache.get(qrKey);
        //         } else {
        //             qrImg = await getQrDataUrl(qrKey);
        //             qrCache.set(qrKey, qrImg);
        //         }
        
        //        /* ======================================================
        //         7. DIBUJO (DISEÑO) — OPTIMIZADO SIN CAMBIOS VISUALES
        //         ====================================================== */

        //         // ===== CONSTANTES DE LAYOUT =====
        //         const M_LEFT = 12 * PT_MM;
        //         const M_TOP  = 4 * PT_MM;
        //         const COL_LEFT_W = 50 * PT_MM;

        //         const QR_X = PAGE_W - (28 * PT_MM);
        //         const QR_Y = M_TOP + 6;
        //         const QR_S = 16.5 * PT_MM;

        //         // ===== FUENTE BASE =====
        //         doc.setFont("Helvetica", "bold");

        //         // ===== COLUMNA IZQUIERDA =====

        //         // Radicado
        //         doc.setFontSize(10.5);
        //         doc.text(
        //             etq.consecutivo_radicado,
        //             M_LEFT + 1.5,
        //             M_TOP + 5
        //         );

        //         // Nombre obra (con salto automático)
        //         doc.setFontSize(9.5);
        //         const obraLines = doc.splitTextToSize(
        //             etq.nombre_obra,
        //             COL_LEFT_W
        //         );
        //         doc.text(
        //             obraLines,
        //             M_LEFT + 1.5,
        //             M_TOP + 17.5
        //         );

        //         // Detalles (NO SE TOCAN POSICIONES)
        //         doc.setFontSize(8.5);

        //         doc.text(
        //             `Cant: ${etq.cantidad}`,
        //             M_LEFT + 1.5,
        //             M_TOP + 57.3
        //         );
        //         doc.text(
        //             `Pza: ${etq.numero_estructura}/${etq.cantidad_estructuras}`,
        //             M_LEFT + 1.5,
        //             M_TOP + 67.3
        //         );

        //         doc.text(
        //             `Tipo: ${etq.tipo_estructura_nombre} - ${etq.indice}/${etq.cantidad_etiquetas}`,
        //             M_LEFT + 1.5,
        //             M_TOP + 77.3
        //         );

        //         // Ubicación con salto de línea inteligente para evitar superposición con marca
        //         doc.setFontSize(8.5);
        //         const ubicacionTexto = `${etq.ubicacion || 'SIN DEFINIR'}`;
                
        //         // Calcular el ancho máximo permitido antes de llegar a la marca "Sodeker SAS"
        //         // La marca está centrada en QR_X + 32, necesitamos calcular dónde empieza realmente
        //         const MARCA_CENTER_X = QR_X + 32;
        //         // Estimar el ancho del texto "Sodeker SAS" con fuente 8.5 (aproximadamente 50pt)
        //         const MARCA_TEXT_WIDTH = 50; // Ancho aproximado de "Sodeker SAS"
        //         const MARCA_START_X = MARCA_CENTER_X - (MARCA_TEXT_WIDTH / 2);
        //         // Dejamos un margen de seguridad de 8mm antes de donde empieza la marca
        //         const MAX_WIDTH_UBICACION = MARCA_START_X - M_LEFT - (8 * PT_MM);
                
        //         // Dividir el texto en líneas respetando palabras completas
        //         // splitTextToSize automáticamente evita cortar palabras a la mitad
        //         const ubicacionLines = doc.splitTextToSize(
        //             ubicacionTexto,
        //             MAX_WIDTH_UBICACION
        //         );
                
        //         // Dibujar cada línea de ubicación
        //         const LINE_HEIGHT = 10; // Altura entre líneas
        //         ubicacionLines.forEach((line, index) => {
        //             doc.text(
        //                 index === 0 ? `Ubic: ${line}` : line,
        //                 M_LEFT + 1.5,
        //                 M_TOP + 87.3 + (index * LINE_HEIGHT)
        //             );
        //         }); 
        //         /* ---------- COLUMNA DERECHA (CENTRADO REAL) ---------- */

        //         const COL_DER_CENTER_X = PAGE_W - (15 * PT_MM);
        //         const SHIFT_UP = 3 * PT_MM;

        //         // QR
        //         const QR_X_FINAL = COL_DER_CENTER_X - (QR_S / 2);
        //         doc.addImage(
        //             qrImg,
        //             "PNG",
        //             QR_X_FINAL,
        //             QR_Y - SHIFT_UP,
        //             QR_S,
        //             QR_S
        //         );

        //         // Código producción
        //         doc.setFontSize(10);
        //         doc.setFont(undefined, "bold");
        //         doc.text(
        //             String(etq.orden_produccion),
        //             COL_DER_CENTER_X,
        //             (QR_Y - SHIFT_UP) + QR_S + (4 * PT_MM),
        //             { align: "center" }
        //         );
        //         // Fecha
        //         doc.setFontSize(7.5);
        //         doc.text(
        //             fechaAcual,
        //             COL_DER_CENTER_X,
        //             (QR_Y - SHIFT_UP) + QR_S + (7.5 * PT_MM),
        //             { align: "center" }
        //         );

        //         // Marca
        //         doc.setFontSize(8.5);
        //         doc.text(
        //             "Sodeker SAS",
        //             QR_X + 32,
        //             PAGE_H - 11,
        //             { align: "center" }
        //         );

        //     }
        
        //     /* ============================================================
        //        8. GUARDAR
        //     ============================================================ */
        //     const fecha = fechaAcual ? fechaAcual : new Date().toISOString().split("T")[0];
        //     try {
        //         doc.save(`Etiquetas_${fecha}.pdf`);
        //     } catch (error) {
        //         console.error("Error al generar/descargar el PDF de etiquetas:", error);
        //         Swal.fire({
        //             icon: "error",
        //             title: "Error",
        //             text: "No fue posible generar el PDF. No se guardaron las etiquetas.",
        //         });
        //         return;
        //     }

        //     let registro = { etiquetas };
        //     try {
        //         await new Promise((resolve, reject) => {
        //             vue_global.ajax_peticion("GuardarEtiquetasGeneradas", registro, [
        //                 (respuesta) => {
        //                     if (respuesta.Tipo === "success") {
        //                         resolve(respuesta);
        //                     } else {
        //                         reject(respuesta);
        //                     }
        //                 }
        //             ]);
        //         });
        //     } catch (error) {
        //         console.error("Error al guardar etiquetas generadas:", error);
        //         Swal.fire({
        //             icon: "warning",
        //             title: "Alerta",
        //             text: "El PDF se descargó, pero ocurrió un error al guardar las etiquetas.",
        //         });
        //         return;
        //     }

        //     //cerrar el modal
        //     $("#modalGenerarEtiquetas").modal("hide");
        // },
        // async GenerarEtiquetaPD2_FAST() {

        //     /* ============================================================
        //         1. RECOLECTAR ETIQUETAS (TEMPORALES)
        //     ============================================================ */
        //     let etiquetas = [];
        //     let compOrdenesProduccion = this.$refs.compOrdenProduccionEtiqueta;

        //     if (Array.isArray(compOrdenesProduccion)) {
        //         for (let c = 0; c < compOrdenesProduccion.length; c++) {
        //             const comp = compOrdenesProduccion[c];
        //             for (let e = 0; e < comp.estructurasSeleccionadas.length; e++) {
        //                 const estructura = comp.estructurasSeleccionadas[e];
        //                 for (let t = 0; t < comp.etiquetas.length; t++) {
        //                     const etiqueta = comp.etiquetas[t];
        //                     console.log(etiqueta);
        //                     for (let i = 0; i < etiqueta.cantidad_etiquetas; i++) {
        //                         console.log(etiqueta.id_tipo_etiqueta);
        //                         if (etiqueta.id_tipo_etiqueta == 0 || etiqueta.id_tipo_etiqueta == null || etiqueta.id_tipo_etiqueta == undefined) {
        //                             console.log("entro");
        //                             Swal.fire({
        //                                 icon: "warning",
        //                                 title: "¡Alerta!",
        //                                 text: `Seleccione el tipo etiqueta para la OP: ${estructura.orden_produccion}`,
        //                             });
                                    
        //                             return false;  
        //                         }
        //                         etiquetas.push({
        //                             id_orden_produccion: comp.item.id,
        //                             consecutivo_radicado: this.registro.consecutivo_radicado,
        //                             nombre_obra: this.registro.nombre_obra,
        //                             numero_estructura: estructura.consecutivo,
        //                             orden_produccion: estructura.orden_produccion,
        //                             id_tipo_etiqueta: etiqueta.id_tipo_etiqueta,
        //                             tipo_estructura_nombre: etiqueta.tipo_estructura,
        //                             codido_tipo_etiqueta: etiqueta.codido_tipo_etiqueta,
        //                             ubicacion: estructura.ubicacion,
        //                             cantidad_estructuras: estructura.cantidad_estructuras,
        //                             observaciones: etiqueta.observaciones,
        //                             cantidad: etiqueta.cantidad,

        //                             // ⚠️ TEMPORALES
        //                             indice: i + 1,
        //                             cantidad_etiquetas: etiqueta.cantidad_etiquetas,
        //                             codigo_producto: null,
        //                         });
        //                     }
        //                 }
        //             }
        //         }
        //     }

        //     if (!etiquetas.length) {
        //         Swal.fire("Sin etiquetas", "No hay etiquetas para generar", "warning");
        //         return;
        //     }

        //     /* ============================================================
        //     2. GUARDAR ETIQUETAS (BACKEND DEVUELVE LAS REALES)
        //     ============================================================ */
        //     let registro = { etiquetas };
        //     let fechaAcual = "";

        //     let etiquetasFinales = await new Promise((resolve, reject) => {
        //         vue_global.ajax_peticion("GuardarEtiquetasGeneradas", registro, [
        //             (respuesta) => {
        //                 if (respuesta.Tipo === "success") {
        //                     resolve(respuesta.etiquetas);
        //                     fechaAcual = respuesta.fecha ? respuesta.fecha : new Date().toISOString().split("T")[0];
        //                 } else {
        //                     reject(respuesta);
        //                     fechaAcual = respuesta.fecha ? respuesta.fecha : new Date().toISOString().split("T")[0];
        //                 }
        //             }
        //         ]);
        //     });

        //     // 🔥 USAMOS LAS ETIQUETAS YA NORMALIZADAS
        //     etiquetas = etiquetasFinales;
        
        //     /* ============================================================
        //        2. LIBRERÍAS
        //     ============================================================ */
        //     const jsPDFCtor = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
        //     const QRCodeLib = window.QRCode || window.qrcode;
        
        //     if (!jsPDFCtor || !QRCodeLib) {
        //         alert("Faltan librerías jsPDF o QRCode");
        //         return;
        //     }
        
        //     /* ============================================================
        //        3. HELPERS
        //     ============================================================ */
        //     async function getQrDataUrl(text, opts = {}) {
        //         const safeText = text != null ? String(text) : "";
        //         const size = opts.width || 256;
        //         const ecLevel = opts.errorCorrectionLevel || "M";
            
        //         // 1️⃣ QRCode (qrcode.js moderno)
        //         if (window.QRCode && typeof window.QRCode.toDataURL === "function") {
        //             return await window.QRCode.toDataURL(safeText, {
        //                 width: size,
        //                 margin: 1,
        //                 errorCorrectionLevel: ecLevel,
        //             });
        //         }
            
        //         // 2️⃣ QRCode con canvas
        //         if (window.QRCode && typeof window.QRCode.toCanvas === "function") {
        //             const canvas = document.createElement("canvas");
        //             await window.QRCode.toCanvas(canvas, safeText, {
        //                 width: size,
        //                 margin: 1,
        //                 errorCorrectionLevel: ecLevel,
        //             });
        //             return canvas.toDataURL("image/png");
        //         }
            
        //         // 3️⃣ qrcode-generator (fallback)
        //         if (typeof window.qrcode === "function") {
        //             const qr = window.qrcode(0, ecLevel);
        //             qr.addData(safeText);
        //             qr.make();
        //             return qr.createDataURL(4, 2);
        //         }
            
        //         throw new Error("No se encontró ninguna librería QR compatible");
        //     }
            
        
        //     /* ============================================================
        //        4. CONFIG PDF (90mm x 40mm)
        //     ============================================================ */
        //     const PT_MM = 2.83465;
        //     const PAGE_W = 90 * PT_MM;
        //     const PAGE_H = 40 * PT_MM;
        
        //     const doc = new jsPDFCtor({
        //         unit: "pt",
        //         format: [PAGE_W, PAGE_H],
        //         orientation: "landscape",
        //         compress: true,
        //     });
        
        //     doc.setFont("Helvetica");
        
        //     /* ============================================================
        //        5. CACHE DE QR (CLAVE DE VELOCIDAD)
        //     ============================================================ */
        //     const qrCache = new Map();
        
        //     /* ============================================================
        //        6. GENERACIÓN ULTRA RÁPIDA
        //     ============================================================ */
        //     for (let i = 0; i < etiquetas.length; i++) {
        //         const etq = etiquetas[i];
        
        //         if (i > 0) doc.addPage([PAGE_W, PAGE_H], "landscape");
        
        //         /* ---------- QR ---------- */
        //         const qrKey = etq.codigo_producto;
        //         let qrImg;
        
        //         if (qrCache.has(qrKey)) {
        //             qrImg = qrCache.get(qrKey);
        //         } else {
        //             qrImg = await getQrDataUrl(qrKey);
        //             qrCache.set(qrKey, qrImg);
        //         }
        
        //        /* ======================================================
        //         7. DIBUJO (DISEÑO) — OPTIMIZADO SIN CAMBIOS VISUALES
        //         ====================================================== */

        //         // ===== CONSTANTES DE LAYOUT =====
        //         const M_LEFT = 12 * PT_MM;
        //         const M_TOP  = 4 * PT_MM;
        //         const COL_LEFT_W = 50 * PT_MM;

        //         const QR_X = PAGE_W - (28 * PT_MM);
        //         const QR_Y = M_TOP + 6;
        //         const QR_S = 16.5 * PT_MM;

        //         // ===== FUENTE BASE =====
        //         doc.setFont("Helvetica", "bold");

        //         // ===== COLUMNA IZQUIERDA =====

        //         // Radicado
        //         doc.setFontSize(10.5);
        //         doc.text(
        //             etq.consecutivo_radicado,
        //             M_LEFT,
        //             M_TOP + 5
        //         );

        //         // Nombre obra (con salto automático)
        //         doc.setFontSize(9.5);
        //         const obraLines = doc.splitTextToSize(
        //             etq.nombre_obra,
        //             COL_LEFT_W
        //         );
        //         doc.text(
        //             obraLines,
        //             M_LEFT,
        //             M_TOP + 19
        //         );

        //         // Detalles (NO SE TOCAN POSICIONES)
        //         doc.setFontSize(8.5);

        //         doc.text(
        //             `Cant: ${etq.cantidad}`,
        //             M_LEFT,
        //             M_TOP + 63
        //         );
        //         doc.text(
        //             `Pza: ${etq.numero_estructura}/${etq.cantidad_estructuras}`,
        //             M_LEFT,
        //             M_TOP + 73
        //         );

        //         doc.text(
        //             `Tipo: ${etq.tipo_estructura_nombre} - ${etq.indice}/${etq.cantidad_etiquetas}`,
        //             M_LEFT,
        //             M_TOP + 83
        //         );

        //         doc.text(
        //             `Ubic: ${etq.ubicacion || 'SIN DEFINIR'}`,
        //             M_LEFT,
        //             M_TOP + 93
        //         ); 
        //         /* ---------- COLUMNA DERECHA (CENTRADO REAL) ---------- */

        //         const COL_DER_CENTER_X = PAGE_W - (15 * PT_MM);
        //         const SHIFT_UP = 3 * PT_MM;

        //         // QR
        //         const QR_X_FINAL = COL_DER_CENTER_X - (QR_S / 2);
        //         doc.addImage(
        //             qrImg,
        //             "PNG",
        //             QR_X_FINAL,
        //             QR_Y - SHIFT_UP,
        //             QR_S,
        //             QR_S
        //         );

        //         // Código producción
        //         doc.setFontSize(10);
        //         doc.setFont(undefined, "bold");
        //         doc.text(
        //             String(etq.orden_produccion),
        //             COL_DER_CENTER_X,
        //             (QR_Y - SHIFT_UP) + QR_S + (4 * PT_MM),
        //             { align: "center" }
        //         );
        //         // Fecha
        //         doc.setFontSize(7.5);
        //         doc.text(
        //             fechaAcual,
        //             COL_DER_CENTER_X,
        //             (QR_Y - SHIFT_UP) + QR_S + (7.5 * PT_MM),
        //             { align: "center" }
        //         );

        //         // Marca
        //         doc.setFontSize(8.5);
        //         doc.text(
        //             "Sodeker SAS",
        //             QR_X + 32,
        //             PAGE_H - 11,
        //             { align: "center" }
        //         );

        //     }
        
        //     /* ============================================================
        //        8. GUARDAR
        //     ============================================================ */
        //     const fecha = fechaAcual ? fechaAcual : new Date().toISOString().split("T")[0];
        //     doc.save(`Etiquetas_${fecha}.pdf`);

        //     //cerrar el modal
        //     $("#modalGenerarEtiquetas").modal("hide");
        // },
        AbrirModalGenerarEtiquetas() {
            let ordenesSeleccionadas = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );
            if (ordenesSeleccionadas.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos una orden de producción.",
                });
                return;
            }

            this.ordenesSelecionadasEtiquetas = ordenesSeleccionadas.map((item, index) => ({
                id: item.id,
                orden_produccion: item.orden_produccion,
                numero_estructura: item.numero_estructura,
                tipo_estructura: 0,
                ubicacion: item.ubicacion_estructura,
                cantidad: item.cantidad_estructuras,
                estructuras: Array.from({ length: item.cantidad_estructuras }, (_, i) => i + 1).map(consecutivo => ({
                    orden_produccion: item.orden_produccion,
                    consecutivo,
                    seleccionado: true,
                    ubicacion: item.ubicacion_estructura,
                    cantidad_estructuras: item.cantidad_estructuras,
                }))
                
            }));
            this.$nextTick(() => {
                this.ordenesSelecionadasEtiquetas.forEach((item, index) => {
                    $("#sel_tipo_etiqueta_" + index).select2({
                        dropdownParent: $("#modalGenerarEtiquetas"),
                    });
                    $("#sel_tipo_etiqueta_" + index).val(0).trigger("change");
                });
                $("#modalGenerarEtiquetas").modal("show");
            });
        },
        ListarTiposEtiquetas() {
            this.tipos_etiquetas = [];
            vue_global.ajax_peticion("ListarTiposEtiquetasCalidad", null, [
                (respuesta) => {
                    this.tipos_etiquetas = respuesta.tipos_etiquetas;
                }
            ]);
        },
        AbrirModalAnularEtiquetas(ordenProduccion, idOrdenProduccion){
            this.registroOrdenProduccion.id = idOrdenProduccion;
            this.registroOrdenProduccion.orden_produccion = ordenProduccion;
            this.registroOrdenProduccion.novedades = '';
            let registro = {
                id_orden_produccion: idOrdenProduccion,
            };
            vue_global.ajax_peticion("ListarEtiquetasOrdenProduccion", registro, [
                (respuesta) => {
                this.etiquetasOrdenProduccion = respuesta.etiquetas;
                $("#modalAnularEtiquetas").modal("show");
                this.todos_seleccionados_piezas = true;
                },
            ]);
        },
        AnularEtiquetas(){
            // verificar si novedades es requerido
            if(this.registroOrdenProduccion.novedades == ''){
                Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor, ingrese las novedades.",
                });
                return false;
            }
            // verificar si etiquetasOrdenProduccion tiene elementos
            if(this.etiquetasOrdenProduccion.length == 0){
                Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "No hay etiquetas para anular.",
                });
                return false;
            }
            // tomar el id de todas las etiquetas que tengan check=true
            // La estructura es un array de piezas y dentro de cada pieza un array de etiquetas
            let ids_etiquetas = [];
            this.etiquetasOrdenProduccion.forEach(pieza => {
                if (pieza.etiquetas && pieza.etiquetas.length) {
                pieza.etiquetas.forEach(etiqueta => {
                    if (etiqueta.check) {
                    ids_etiquetas.push(etiqueta.id);
                    }
                });
                }
            });
            if(ids_etiquetas.length == 0){
                Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "No hay etiquetas seleccionadas para anular.",
                });
                return false;
            }
            // mostrar alerta de confirmacion
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons.fire({
                title: "¡Alerta!",
                text: "¿Está seguro que desea anular las etiquetas seleccionadas?",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "Sí, anular!",
                cancelButtonText: "No, cancelar!",
                reverseButtons: true,
            }).then((result) => {
                if(result.isConfirmed){
                
                // enviar las etiquetas a anulars
                let registro = {
                    id_orden_produccion: this.registroOrdenProduccion.id,
                    novedades: this.registroOrdenProduccion.novedades,
                    ids_etiquetas: ids_etiquetas,
                    id_remision: null,
                };
                vue_global.ajax_peticion("AnularEtiquetasOrdenProduccion", registro, [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if(respuesta.Tipo == "success"){
                            $("#modalAnularEtiquetas").modal("hide");
                            //buscar la orden de produccion y actualizar tiene_etiquetas_activas
                            let ordenProduccion = this.ordenes_produccion_radicados.find(orden => orden.id == this.registroOrdenProduccion.id);
                            if(ordenProduccion){
                                ordenProduccion.tiene_etiquetas_activas = respuesta.tiene_etiquetas_activas || false;
                            }
                        }
                    }
                ]);
                }
            });
        },
        SeleccionarPieza(pieza){;
            this.$nextTick(() => {
                pieza.etiquetas.forEach(etiqueta => {
                etiqueta.check = pieza.check;
                });
                // verificar si todas las piezas tienen check=true
                let piezas = this.etiquetasOrdenProduccion.filter(pieza => pieza.check == true);
                this.todos_seleccionados_piezas = piezas.length == this.etiquetasOrdenProduccion.length;
            });
        },
        SeleccionarEtiqueta(etiqueta, pieza){
            this.$nextTick(() => {
                // verificar si todas las etiquetas de la pieza tienen check=true
                let etiquetas = pieza.etiquetas.filter(etiqueta => etiqueta.check);
                if(etiquetas.length == pieza.etiquetas.length){
                pieza.check = true;
                } else {
                pieza.check = false;
                }
                // verificar si todas las piezas tienen check=true
                let piezas = this.etiquetasOrdenProduccion.filter(pieza => pieza.check == true);
                this.todos_seleccionados_piezas = piezas.length == this.etiquetasOrdenProduccion.length;
            });
        },
        SeleccionarTodasPiezas(){
            this.$nextTick(() => {
                this.etiquetasOrdenProduccion.forEach(pieza => {
                pieza.check = this.todos_seleccionados_piezas;
                pieza.etiquetas.forEach(etiqueta => {
                    etiqueta.check = this.todos_seleccionados_piezas;
                });
                });
            });
        },
        AbrirModalVistaEtiquetas(){
            this.$refs.compVistaEtiquetas.ListarEtiquetasGeneradas();
            setTimeout(() => {
                $("#modalVistaEtiquetas").modal("show");
            }, 500);
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    computed: {
        radicadosConNovedadesPendientes() {
            return this.control_calidadold.filter(
                (item) => (item.novedades_pendientes || 0) > 0
            ).length;
        },
        hayOpcionesNoEnFormulario() {
            return (this.formulario_calidad_orden || []).some(
                (item) => Number(item?.no) === 1
            );
        },
        /**
         * Contador de piezas de la orden abierta, tal como lo entrega el listado.
         *
         * "recibidas" es lo que el proceso anterior ya entregó, "procesadas" lo que
         * calidad lleva revisado y "porLlegar" lo que todavía no entregan. Con esto
         * una tanda ya revisada no se vuelve a revisar ni se suma a la siguiente.
         */
        avanceCalidad() {
            const numero = (valor) => Number(valor) || 0;
            return {
                total: numero(this.registroOrden.total_piezas_ensamble),
                recibidas: numero(this.registroOrden.piezas_recibidas),
                procesadas: numero(this.registroOrden.piezas_procesadas),
                pendientes: numero(this.registroOrden.piezas_pendientes),
                porLlegar: numero(this.registroOrden.piezas_por_llegar),
            };
        },
        procesosDevolucionDisponibles() {
            // La opción "Vidrio" solo se muestra si el radicado está en control
            // vidrio y tiene consolidados de vidrio relacionados con sus órdenes
            // (flag calculado en el backend con el mismo filtro del listado de
            // control vidrio).
            return (this.procesosDevolucion || []).filter(
                (proceso) =>
                    proceso.valor !== "vidrio" ||
                    this.registroOrden?.permite_devolucion_vidrio
            );
        },
        infoDevolucion() {
            // Datos informativos de la última devolución de la orden en revisión.
            const info = this.registroOrden?.ultima_devolucion;
            if (!info || !info.proceso) {
                return null;
            }
            return {
                proceso: info.proceso,
                procesoNombre: this.nombreProcesoDevolucion(info.proceso),
                gestionada: Number(info.estado) === 2,
                usuarioDevuelve: info.usuario_devuelve,
                fechaDevuelve: info.fecha_devuelve
                    ? vue_global.formatoFechaTimestamp(info.fecha_devuelve, true)
                    : null,
                usuarioGestiona: info.usuario_gestiona,
                fechaGestiona: info.fecha_gestiona
                    ? vue_global.formatoFechaTimestamp(info.fecha_gestiona, true)
                    : null,
            };
        },
        piezasFiltradasDevolver() {
            const piezas = this.registroOrden?.piezas || [];
            const filtro = (this.filtroPiezasDevolver || "").toString().trim().toLowerCase();
            const filtroNormalizado = filtro.replace(/\s+/g, "");

            if (!filtro) {
                return piezas;
            }

            return piezas.filter((pieza) => {
                const orden = `${this.registroOrden?.orden_produccion || ""}`.toLowerCase();
                const consecutivo = `${pieza?.consecutivo || ""}`.toLowerCase();

                const textoSimple = `${orden} ${consecutivo}`;
                const textoConGuion = `${orden}-${consecutivo}`;
                const textoConGuionEspacio = `${orden}- ${consecutivo}`;
                const textoNormalizado = textoConGuion.replace(/\s+/g, "");

                return (
                    textoSimple.includes(filtro) ||
                    textoConGuion.includes(filtro) ||
                    textoConGuionEspacio.includes(filtro) ||
                    textoNormalizado.includes(filtroNormalizado)
                );
            });
        },
        countSeleccionados() {
            return this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            ).length;
        },
        mostrarBtnAsignarResponsable() {
            // Filtrar los seleccionados
            let seleccionados = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );

            if (seleccionados.length == 0) {
                return false; // No hay seleccionados, no mostramos nada
            }

            // Verificar si alguno tiene estado_troquelado == 2
            let algunoTieneEstadoCalidad2 = seleccionados.some(
                (item) => item.estado_calidad == 2 || item.estado_ensamble == 3 || item.estado_silicona == 3 || (item.actividad != 0 && !item.proceso_habilitado && item.estado_ensamble != 3)
            );
            // Mostrar solo si todos tienen troquelado Y ninguno está en estado 2
            return !algunoTieneEstadoCalidad2;
        },
    },
    mounted() {
        this.esDispositivoMovil();
        this.ListarFormularioCalidad();
        this.ObtenerRolUsuario();
        this.ListarControlCalidad();
        this.ListarDatosIniciales();
        this.ListarTiposEtiquetas();
    },
});
