let vue_control_silicona = new Vue({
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
        registroOrden: {
            formulario_calidad: [],
        },
        control_silicona: [],
        control_siliconaold: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicadosold: [],
        ordenes_produccion_radicados_seleccionadas: [],
        adjuntosPlanosProduccion: [],
        obras: [],
        operariosSilicona: [],
        tipoUser: "",
        btnMostrar: "",
        estadoActivo: "creado",
        mostrarFiltros: false,
        isMobile: false,
        todos_seleccionados: false,
        evitarCambioResponsable: false,
        mostrarComponente: false,
        tipo: "",
        mostrarComponenteAdjuntos: false,
        buscarAdjuntos: false,
        mostrarComponenteNovedades: false,
        novedadOrden: {},
    },
    methods: {
        CantidadNovedadesPendientesSilicona(item) {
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
        ActualizarNovedadesPendientesSilicona(cantidad) {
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

            const radicado = this.control_siliconaold.find(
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
        AbrirOffcanvasNovedadesSilicona(item) {
            // Abre el offcanvas de novedades. El componente genérico
            // comp-novedades-ordenes carga las novedades de la orden desde el
            // backend usando el proceso = '4' (Silicona).
            this.mostrarComponenteNovedades = false;
            this.novedadOrden = item;
            this.$nextTick(() => {
                this.mostrarComponenteNovedades = true;
                $("#canvasNovedadesSilicona").offcanvas("show");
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
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_silicona = [];

            if (!Array.isArray(this.control_siliconaold)) {
                console.warn(
                    "control_siliconaold no está definido o no es un array"
                );
                this.control_siliconaold = [];
            }

            let filtrado = [];

            switch (this.estadoActivo) {
                case "en_proceso":
                    filtrado = this.control_siliconaold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    filtrado = this.control_siliconaold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    filtrado = this.control_siliconaold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "devolucion":
                    filtrado = this.control_siliconaold.filter(
                        (item) => item.estado == 4
                    );
                    break;
                case "todos":
                    filtrado = this.control_siliconaold.slice(); // copiar todo
                    break;
                case "novedades_pendientes":
                    filtrado = this.control_siliconaold.filter(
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

            this.control_silicona = filtrado;
        },
        Volver(tipo) {
            this.btnMostrar = "";
            if (tipo == "movil") {
                $("#listado-control-silicona-movil").css("display", "");
                $("#listado-control-silicona-lines").css("display", "none");
            } else {
                $("#listado-control-silicona").css("display", "");
                $("#listado-control-silicona-lines").css("display", "none");
            }
            // this.$nextTick(() => {
            //     $(".select2Filtro").select2({
            //         dropdownParent: $("#filtros"),
            //     });
            // });
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
        },
        FiltrarOrdenesSilicona() {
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
                resultado = this.control_siliconaold.filter((item) => {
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
                resultado = this.control_siliconaold.slice(); // copia completa
            }

            // Ordenar por consecutivo como número
            resultado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_silicona = resultado;
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        ListarControlSilicona() {
            this.control_silicona = [];
            this.control_siliconaold = [];
            vue_global.ajax_peticion("ListarControlSilicona", null, [
                (respuesta) => {
                    this.control_silicona = respuesta.control_silicona;
                    this.control_siliconaold = respuesta.control_silicona;
                    this.operariosSilicona = respuesta.operariosSilicona;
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
                this.MostrarControlSilicona(
                    idCompartido,
                    this.isMobile ? "movil" : "pc"
                );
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
        MostrarControlSilicona(id, tipo) {
            this.LimpiarRegistro();
            let registro = {
                id: id,
            };
            //buscar en this.control_silicona y llenar this.registro con un find o filter
            this.registro = this.control_silicona.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            vue_global.ajax_peticion("MostrarControlSilicona", registro, [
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
                        $("#listado-control-silicona-movil").css(
                            "display",
                            "none"
                        );
                        $("#listado-control-silicona-lines").css("display", "");
                    } else {
                        $("#listado-control-silicona").css("display", "none");
                        $("#listado-control-silicona-lines").css("display", "");
                    }
                    this.$nextTick(() => {
                        this.evitarCambioResponsable = true; // ACTIVAR la bandera
                        //necesito que recorrar ordenes_produccion_radciados si el estado es diferente a a dos seleccione el responsable en el select con el id sel_responsables_silicona + id
                        this.ordenes_produccion_radicados.forEach((orden) => {
                            if (
                                orden.estado_silicona != 2 &&
                                orden.ensamble_disponible
                            ) {
                                let selectId =
                                    "sel_responsables_silicona" + orden.id;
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
                        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                        $('[data-bs-toggle="tooltip"]').tooltip();
                        const $listadoSiliconaLines = $(
                            "#listado-control-silicona-lines"
                        );
                        $listadoSiliconaLines.find("select.select2").select2({
                            dropdownParent: $listadoSiliconaLines,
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
                    item.estado_silicona != 2 &&
                    item.ensamble_disponible &&
                    item.origen == 2 &&
                    item.estado_silicona != 3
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
                    const seleccionado =
                        item.ensamble_disponible &&
                        item.estado_silicona != 2 &&
                        item.actividad != 0 &&
                        item.origen == 2 &&
                        item.estado_silicona != 3
                            ? this.todos_seleccionados
                            : false;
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
        ObtenerDatosXOperario(id_orden, ids_responsables) {
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;

            let idsArray = ids_responsables
                .map((id) => parseInt(id))
                .filter(Boolean);

            // Buscar los responsables anteriores desde la copia original
            let ordenAnterior = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == id_orden
            );

            let idsAnteriores = Array.isArray(ordenAnterior?.responsables)
                ? ordenAnterior.responsables
                : [];

            let nuevos = [...idsArray].sort().join(",");
            let anteriores = [...idsAnteriores].sort().join(",");

            // Asignar nuevos responsables
            orden.responsables = idsArray;

            // Obtener nombres de los seleccionados
            let operariosSeleccionados = this.operariosSilicona.filter(
                (supervisor) => idsArray.includes(supervisor.id)
            );

            let nombres = operariosSeleccionados.map((s) => s.name).join(" - ");
            orden.nombres_responsables = nombres;

            // Evaluar si hay cambios
            if (
                (nuevos !== anteriores && idsArray.length > 0) ||
                (anteriores.length > 0 && idsArray.length === 0)
            ) {
                orden.nuevoResponsable = true;
            } else {
                orden.nuevoResponsable = false;
            }
        },
        Buscar() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();

            if (dato == "") {
                this.ordenes_produccion_radicados =
                    this.ordenes_produccion_radicadosold;
                this.$nextTick(() => {
                    this.ordenes_produccion_radicados.forEach((orden) => {
                        if (orden.estado_silicona != 2) {
                            let selectId =
                                "sel_responsables_silicona" + orden.id;
                            let selectElement =
                                document.getElementById(selectId);
                            if (selectElement) {
                                $(selectElement).val(orden.responsables || []);
                                $(selectElement).trigger("change");
                            }
                        }
                    });
                    // Solo selects del listado: ".select2" coincide también con los span contenedor de Select2
                    const $listadoSiliconaLines = $(
                        "#listado-control-silicona-lines"
                    );
                    $listadoSiliconaLines.find("select.select2").each(function () {
                        if ($(this).hasClass("select2-hidden-accessible")) {
                            $(this).select2("destroy");
                        }
                    });

                    $listadoSiliconaLines.find("select.select2").select2({
                        dropdownParent: $listadoSiliconaLines,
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
                } else if (!persona.ensamble_disponible) {
                    estado = "pendiente en ensamble";
                } else if (
                    persona.estado_silicona == 2 &&
                    persona.ensamble_disponible &&
                    persona.actividad != 0
                ) {
                    estado = "finalizado";
                } else if (
                    (!persona.estado_silicona ||
                        persona.estado_silicona == 0 ||
                        persona.estado_silicona == 1) &&
                    persona.ensamble_disponible &&
                    persona.actividad != 0
                ) {
                    // Mientras silicona no termine la orden está pendiente, sin
                    // importar si ensamble ya entregó todas las piezas. Es el
                    // mismo estado que muestra el badge.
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
                    if (orden.estado_silicona != 2) {
                        let selectId = "sel_responsables_silicona" + orden.id;
                        let selectElement = document.getElementById(selectId);
                        if (selectElement) {
                            $(selectElement).val(orden.responsables || []);
                            $(selectElement).trigger("change");
                        }
                    }
                });
                const $listadoSiliconaLines = $(
                    "#listado-control-silicona-lines"
                );
                $listadoSiliconaLines.find("select.select2").each(function () {
                    if ($(this).hasClass("select2-hidden-accessible")) {
                        $(this).select2("destroy");
                    }
                });

                $listadoSiliconaLines.find("select.select2").select2({
                    dropdownParent: $listadoSiliconaLines,
                });
            });
        },
        mostrarSelectResponsableSilicona(item) {
            const sinResponsable =
                !item.responsables || item.responsables.length == 0;
            // Caso normal: la orden está pendiente de silicona y aún no finaliza.
            const casoNormal =
                item.estado_silicona != 2 &&
                item.ensamble_disponible &&
                item.origen == 2 &&
                item.estado_silicona != 3;
            // Caso devolución pendiente de asignar: la orden se devolvió a silicona sin
            // haber pasado por el proceso; hay que asignar responsable antes de gestionar.
            // Se mantiene el select mientras no haya responsable guardado o mientras haya
            // una selección sin confirmar (nuevoResponsable), porque elegir en el select
            // llena item.responsables aunque todavía no se haya dado "Asignar".
            const casoDevolucionSinResponsable =
                Number(item.estado_silicona) === 3 &&
                item.origen == 2 &&
                (sinResponsable || item.nuevoResponsable);
            return casoNormal || casoDevolucionSinResponsable;
        },
        AsignarResponsableSilicona(orden) {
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
                        // Si la orden está en devolución (estado_silicona == 3) se debe
                        // asignar el responsable SIN sacarla de la devolución, para poder
                        // reenviarla luego. En el flujo normal pasa a estado 1 (asignado).
                        const esDevolucion = Number(orden.estado_silicona) === 3;
                        const endpoint = esDevolucion
                            ? "AsignarResponsableDevolucionSilicona"
                            : "AsignarResponsableSilicona";
                        let registro = {
                            id_orden: orden.id,
                            ids_responsables: ids_responsable,
                        };
                        vue_global.ajax_peticion(endpoint, registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    // En devolución se conserva estado_silicona = 3.
                                    const nuevoEstado = esDevolucion ? 3 : 1;
                                    orden.estado_silicona = nuevoEstado;
                                    orden.nuevoResponsable = false;
                                    orden.responsables =
                                        respuesta.responsables || ids_responsable;
                                    if (respuesta.nombres_responsables) {
                                        orden.nombres_responsables =
                                            respuesta.nombres_responsables;
                                    }
                                    // Actualizar el old también
                                    let ordenOld =
                                        this.ordenes_produccion_radicadosold.find(
                                            (o) => o.id == orden.id
                                        );
                                    if (ordenOld) {
                                        ordenOld.estado_silicona = nuevoEstado;
                                        ordenOld.nuevoResponsable = false;
                                        ordenOld.responsables =
                                            orden.responsables;
                                        ordenOld.nombres_responsables =
                                            orden.nombres_responsables;
                                    }
                                    this.ListarControlSilicona();
                                }
                            },
                        ]);
                    }
                });
        },
        AsignarResponsableMultiple() {
            let responsables = $("#sel_asignar_responsables")
                .val()
                .map((id) => parseInt(id));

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
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableMultipleSilicona",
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
                                            $("#sel_responsables_silicona" + id)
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
                                                    orden.estado_silicona = 1;
                                                    orden.nuevoResponsable = false;
                                                }
                                                if (ordenOld) {
                                                    ordenOld.estado_silicona = 1;
                                                    ordenOld.nuevoResponsable = false;
                                                    ordenOld.responsables =
                                                        responsables;
                                                }
                                            }, 200);
                                        }
                                        //cerrar el modal
                                        $("#modalAsignarResponsable").modal(
                                            "hide"
                                        );
                                        this.ordenes_produccion_radicados_seleccionadas =
                                            [];
                                        this.ListarControlSilicona();
                                    }
                                },
                            ]
                        );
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
        AbrirOffCanvasSilicona(orden, tipo) {
            this.registroOrden = {
                formularioCalidad: [],
            };
            this.mostrarComponente = false;
            // 1. Clonar el objeto original (shallow copy)
            let ordenCopia = { ...orden };

            // 👉 Solo si el tipo es 'devolucion'
            if (tipo == "devolucion") {
                // 2. Parsear el JSON solo si es string
                let formularioCalidad =
                    typeof ordenCopia.formulario_calidad == "string"
                        ? JSON.parse(ordenCopia.formulario_calidad)
                        : ordenCopia.formulario_calidad;

                // 3. Filtrar el array: solo mantener los objetos donde no == 1
                formularioCalidad = formularioCalidad.filter(
                    (item) => item.no == 1
                );

                // 4. Asignar la copia modificada al objeto destino
                ordenCopia.formulario_calidad = formularioCalidad;
            }

            // Asignar la orden final
            this.registroOrden = ordenCopia;
            this.tipo = tipo; // Guardar el tipo para usarlo en el canvas
            this.$nextTick(() => {
                this.mostrarComponente = true; // Mostrar el componente después de abrir el canvas
                $("#canvasControlSilicona").offcanvas("show");
            });
        },
        ActualiarOrdenProduccion(id_orden, estado, avance) {
            // El offcanvas trabaja sobre una copia de la orden, así que el conteo de
            // piezas del listado hay que actualizarlo aquí: si no, después de un
            // parcial seguiría mostrando el conteo anterior
            const campos = avance
                ? {
                      piezas_recibidas: avance.recibido,
                      piezas_procesadas: avance.procesado,
                      piezas_pendientes: avance.pendiente,
                      piezas_por_llegar: avance.por_llegar,
                      total_piezas_ensamble: avance.total,
                      total_ensamblado: avance.ensamblado,
                      cantidad_pendiente_ensamble: avance.pendiente_ensamble,
                      ensamble_disponible: avance.ensamble_disponible,
                      proceso_completo: avance.completo,
                  }
                : {};

            [
                this.ordenes_produccion_radicadosold,
                this.ordenes_produccion_radicados,
            ].forEach((lista) => {
                const orden = (lista || []).find(
                    (item) => item.id == id_orden
                );
                if (!orden) {
                    return;
                }
                orden.estado_silicona = estado;
                Object.keys(campos).forEach((campo) => {
                    this.$set(orden, campo, campos[campo]);
                });
            });
        },
        ReenviarDevoluviones() {
            // Solo se permite reenviar la devolución si la orden ya tiene responsable.
            if (
                !this.registroOrden.responsables ||
                this.registroOrden.responsables.length == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe asignar un responsable antes de reenviar la devolución.",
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
                            "ReenviarDevoluvionesSilicona",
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
                                        this.ListarControlSilicona();

                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    this.registroOrden.id
                                            );
                                        if (orden) {
                                            orden.estado_silicona = 2;
                                        }
                                        // Cerrar el offcanvas
                                        $("#canvasControlSilicona").offcanvas(
                                            "hide"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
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
        getClasRadicado() {
            //necesitoque busque en this.ordenes_produccion_radicados y me devuelva la clase
            //aegun las siguientes condiciones, si todos los estadoi_corte estan en 2, devolvera accordion-success,
            //pero si esta en null y o en 1 devolver warning
            let estado = this.ordenes_produccion_radicados.every(
                (item) => item.estado_silicona == 2 || item.actividad == 0
            );
            if (estado) {
                return "accordion-success";
            }

            return "accordion-warning";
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
                modulo: "control-silicona",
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
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    computed: {
        radicadosConNovedadesPendientes() {
            return this.control_siliconaold.filter(
                (item) => (item.novedades_pendientes || 0) > 0
            ).length;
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
            let algunoTieneEstadoSilicona2 = seleccionados.some(
                (item) => item.estado_silicona == 2
            );
            // Mostrar solo si todos tienen troquelado Y ninguno está en estado 2
            return !algunoTieneEstadoSilicona2;
        },
    },
    mounted() {
        this.esDispositivoMovil();
        this.ObtenerRolUsuario();
        this.ListarControlSilicona();
        this.ListarDatosIniciales();
        this.$nextTick(() => {
            $(".select2Filtro").select2({
                dropdownParent: $("#filtros"),
            });
        });
    },
});
