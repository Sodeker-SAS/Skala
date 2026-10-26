var vue_base_ordenes_produccion = new Vue({
    el: "#app",
    provide() {
        return {
            cambiarEstadoOrden: this.cambiarEstadoOrden,
            ListarBaseOrdenesProduccionDetallado:
                this.ListarBaseOrdenesProduccionDetallado,
            getOrdenesProduccion: () => this.ordenesProduccion, // Hacer que sea dinámico
        };
    },
    data: {
        registroRadicadoData: {},
        ordenesProduccion: [], // Lista de ordenes de producción detallado
        ordenProduccionSeleccionada: {}, // Orden de producción seleccionada para ver detalles
        multiplesOrdenesSeleccionadas: [],
        adjuntosIngenieria: [], // Lista de adjuntos de ingeniería de la orden de producción seleccionada
        adjuntosPlanosProduccion: [], // Lista de adjuntos de planos de producción de la orden de producción seleccionada
        adjuntosConsolidadoAccesorios: [], // Lista de adjuntos de consolidado de accesorios de la orden de producción seleccionada
        adjuntosConsolidadoAluminio: [], // Lista de adjuntos de consolidado de aluminio de la orden de producción seleccionada
        adjuntosConsolidadoCristal: [], // Lista de adjuntos de consolidado de cristal de la orden de producción seleccionada

        ordenesProduccionAgrupado: [], // Lista de ordenes de producción agrupado
        ordenesProduccionAgrupadoSinPaginas: [], // Lista de ordenes de producción agrupado sin paginar
        ordenProduccionAgrupadoSeleccionada: {}, // Orden de producción agrupado seleccionada para ver detalles

        operariosCorte: [], // Lista de operarios de corte
        operariosTroquelado: [], // Lista de operarios de troquelado
        operariosEnsamble: [], // Lista de operarios de ensamble
        operariosSupervisores: [], // Lista de operarios supervisores
        totalPorLineasProduccion: [], // Total de órdenes por línea de producción
        datos_importados: [], // Datos importados de Excel
        obras: [],
        produccion_sistemas: [],

        // ! Reportes
        registrosReporteSemanal: [],
        totalGeneral: 0,

        registroControlPintura: {
            fecha: "06 Sept, 2024",
            cantidad: "",
        },

        registroFiltro: {
            codigoRadicado: "",
            fecha: "",
            numeroOrden: "",
            actividad: "",
            sistema: "",
            id_obra: "",
            fechaActividad: "",
        },

        controlesPintura: [],

        estadosActividadClass: {
            pendiente: "bg-light text-body",
            en_proceso: "bg-warning text-light",
            finalizado: "bg-success text-light",
            devolucion: "bg-danger text-light",
        },

        estadosGeneralClass: {
            pendiente: "alert-light alert-border-left",
            en_proceso: "alert-warning alert-border-left",
            finalizado: "alert-success alert-border-left",
            anulado: "alert-danger alert-border-left",
        },
        cantidarOrdenesProduccion: 0,
        pagina: 1,
        limit: 10, // Número de registros por página
        // Totales de TODO lo que coincide con el filtro, calculados en el
        // servidor: la grilla ya solo tiene la página que se está viendo.
        areaTotal: 0,
        cantidadTotal: 0,
        // Criterio del filtro rápido "Semanal", que antes se resolvía en el
        // navegador recorriendo el listado completo.
        soloPendientes: false,
        // FiltrarOrdenesXActividad (reporte semanal) trae su resultado completo y
        // lo pagina en el navegador. El paginador necesita distinguir los dos
        // casos: con paginación en servidor pide la página, sin ella solo mueve
        // el índice como antes.
        paginacionEnServidor: true,
        // Criterios con los que se pidió la página visible. El exportar los
        // reutiliza para traer todo el resultado y no lo que haya en el
        // formulario de filtros sin aplicar.
        criteriosBusqueda: {},
        paginaActual: 0,
        totalPaginas: 0,
        totalPaginasAgrupado: 0,
        cantidadRegistrosAgrupados: 0,
        totalAreaPorLineasProduccion: 0,
        totalCantidadPorLineasProduccion: 0,

        mostrarFiltros: false,
        sinResultadosBusqueda: false,
        tipoVista: "",
        tipoUser: "",
        idUsuario: 0,

        isReporte: false,
        tituloHeader: "BASE ORDENES PRODUCCIÓN",

        radicadosLineasProducion: [],
        paginaActualRadicadosLineasProducion: 0,
        totalPaginasRadicadosLineasProducion: 0,
        cantidadRadicadosLineasProducion: 0,

        // bandera para mostrar los componentes de reportes e informes
        mostrarReporteContratos: false,
        mostrarReporteSistemas: false,
        mostrarComponentes: false,
        mostrarReporteMensual: false,

        //variables para la seleccion multiple
        navActivo: "ensamble",
        detallesOrdenesSeleccionadas: [],
        registroOpesSeleccionadasEnsamble: {
            fecha_inicio: "",
            fecha_fin: "",
            ensambladores: [],
            total_dias: 0,
            observaciones: null,
            idsEnsambladores: [],
            observaciones: null,
        },
        registroOpesSeleccionadasDespacho: {
            fecha: "",
            numero_remision: "",
            observaciones: "",
        },
        registroOpesSeleccionadasCalidad: {
            fecha: "",
            observaciones: "",
            ids_revisadores: [],
            marca_bodega: false,
            codigo_supervisor: "",
            ubicacion: "",
        },
        mostrarFormulario: false,
        mostrarBloqueo: false,
        cantidadSeleccionados: 0,
        guardandoDatosImportador: false,
        mostrarComponenteSemanal: false,
        municipios: [],
        lineas: [],
        radicados: [],
        ordenesParaEdicionActividad: [],
        indiceOrdenEdicionActiva: 0,
        guardandoEdicionOrdenes: false,
        modalEdicionOrdenesInstance: null,
        offsetTabsEdicionOrdenes: 0,
        /** Cantidad de pestañas visibles a la vez en el modal de edición (carrusel). */
        tamanoPaginaTabsEdicion: 5,
        tabsEdicionVisitados: {},
        tabsEdicionDirty: {},
        snapshotsEdicionOrdenPorId: {},
        sincronizandoSelectsEdicion: false,
        sincronizandoInputsMilesEdicion: false,
    },
    computed: {
        // ¿Están seleccionadas todas las órdenes de la página que se ve?
        // De aquí sale la marca del check del encabezado, para que no pueda
        // quedar marcado sobre una página cuyas filas no están seleccionadas.
        paginaCompletaSeleccionada() {
            const pagina = this.ordenesProduccion[this.paginaActual] || [];

            return (
                pagina.length > 0 &&
                pagina.every((orden) => this.estaSeleccionada(orden))
            );
        },

        cantidadFiltrosAplicados() {
            const r = this.registroFiltro;
            let n = 0;
            if (r.codigoRadicado && String(r.codigoRadicado).trim() !== "") n++;
            if (r.id_obra && r.id_obra !== "todos") n++;
            if (r.fecha && String(r.fecha).trim() !== "") n++;
            if (r.fechaActividad && String(r.fechaActividad).trim() !== "") n++;
            if (r.numeroOrden && String(r.numeroOrden).trim() !== "") n++;
            if (r.actividad && r.actividad !== "todos") n++;
            if (r.sistema && r.sistema !== "0") n++;
            return n;
        },
        ordenEdicionActiva() {
            return this.ordenesParaEdicionActividad[this.indiceOrdenEdicionActiva] || null;
        },
        ordenesTabsEdicionVisibles() {
            const list = this.ordenesParaEdicionActividad || [];
            const pag = this.tamanoPaginaTabsEdicion || 5;
            const maxOff = Math.max(0, list.length - pag);
            const off = Math.min(this.offsetTabsEdicionOrdenes, maxOff);
            return list.slice(off, off + pag).map((orden, i) => ({
                orden,
                indexGlobal: off + i,
            }));
        },
    },
    watch: {
        indiceOrdenEdicionActiva() {
            this.sincronizarValoresSelectModalEdicion();
            this.sincronizarInputsMilesModalEdicion();
        },
    },
    methods: {
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                    this.idUsuario = respuesta.idUsuario;
                    this.$nextTick(() => {
                        // setTimeout(() => {
                        if (
                            this.tipoUser == "supervisor_pintura" ||
                            this.tipoUser == "pintura"
                        ) {
                            console.log("supervisor_pintura");
                            this.NavegarBase("agrupado");
                            // this.tipoVista = 'agrupado';
                        } else {
                            this.NavegarBase("detallado");
                            // this.tipoVista = 'detallado';
                        }
                        // this.ListarBaseOrdenesProduccionDetallado();
                        // this.ListarBaseOrdenesProduccionAgrupado();
                        // }, 500);
                    });
                },
            ]);
        },

        AbrirOffcanvas() {
            // Selecciona el elemento del offcanvas
            const offcanvasElement = document.getElementById("offcanvasRight");

            // Crea una instancia de Bootstrap Offcanvas
            const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
            // Abre el offcanvas
            offcanvas.show();
            this.InicializarComponentes();
        },
        MostrarFormulario(accion) {
            this.mostrarFormulario = !this.mostrarFormulario;
            switch (this.navActivo) {
                case "ensamble":
                    if (accion == "agregar") {
                        this.VaciarCamposFormularioEnsamble();
                    } else if ("editar") {
                        // Encontrar el primer detalle seleccionado
                        let detalle = this.detallesOrdenesSeleccionadas
                            .flatMap((grupo) => grupo.detalles || []) // 🔹 Aplanar los detalles de cada grupo
                            .find((detalle) => detalle.seleccionado); // 🔹 Buscar el primer seleccionado

                        if (detalle) {
                            // Llenar el formulario con los datos del detalle seleccionado
                            this.registroOpesSeleccionadasEnsamble.fecha_inicio =
                                detalle.fecha_inicio;
                            this.registroOpesSeleccionadasEnsamble.fecha_fin =
                                detalle.fecha_fin;
                            this.registroOpesSeleccionadasEnsamble.observaciones =
                                detalle.observaciones;
                            this.registroOpesSeleccionadasEnsamble.total_dias =
                                detalle.total_dias;
                            this.registroOpesSeleccionadasEnsamble.idsEnsambladores =
                                detalle.ensambladores?.map((e) => e.id) || [];

                            // Verificar si los elementos existen antes de aplicar flatpickr
                            let fechaInicioElem = document.querySelector(
                                "#sel_fecha_inicio_ensamble_opes_seleccionadas"
                            );
                            let fechaFinElem = document.querySelector(
                                "#sel_fecha_fin_ensamble_opes_seleccionadas"
                            );

                            if (
                                fechaInicioElem &&
                                this.registroOpesSeleccionadasEnsamble
                                    .fecha_inicio !== "0000-00-00"
                            ) {
                                let fechaInicioPicker = flatpickr(
                                    fechaInicioElem,
                                    vue_global.configurarFlatpickr()
                                );
                                fechaInicioPicker.setDate(
                                    this.registroOpesSeleccionadasEnsamble
                                        .fecha_inicio,
                                    true,
                                    "Y-m-d"
                                );
                            }

                            if (
                                fechaFinElem &&
                                this.registroOpesSeleccionadasEnsamble
                                    .fecha_fin !== "0000-00-00"
                            ) {
                                let fechaFinPicker = flatpickr(
                                    fechaFinElem,
                                    vue_global.configurarFlatpickr()
                                );
                                fechaFinPicker.setDate(
                                    this.registroOpesSeleccionadasEnsamble
                                        .fecha_fin,
                                    true,
                                    "Y-m-d"
                                );
                            }

                            // Actualizar select2 con ensambladores seleccionados
                            $("#sel_ensamblador_opes_seleccionadas")
                                .val(
                                    this.registroOpesSeleccionadasEnsamble
                                        .idsEnsambladores
                                )
                                .trigger("change");
                        } else {
                            // Si no hay ningún seleccionado, vaciar el formulario
                            this.registroOpesSeleccionadasEnsamble = {
                                fecha_inicio: "",
                                fecha_fin: "",
                                observaciones: "",
                                total_dias: "",
                                idsEnsambladores: [],
                            };
                        }
                    }
                    break;
                case "despacho":
                    if (accion == "agregar") {
                        this.VaciarCamposFormularioDespacho();
                    } else if ("editar") {
                        // Encontrar el primer detalle seleccionado
                        let detalle = this.detallesOrdenesSeleccionadas
                            .flatMap((grupo) => grupo.detalles || []) // 🔹 Aplanar los detalles de cada grupo
                            .find((detalle) => detalle.seleccionado); // 🔹 Buscar el primer seleccionado

                        if (detalle) {
                            // Llenar el formulario con los datos del detalle seleccionado
                            this.registroOpesSeleccionadasDespacho.fecha =
                                detalle.fecha;
                            this.registroOpesSeleccionadasDespacho.numero_remision =
                                detalle.numero_remision;
                            this.registroOpesSeleccionadasDespacho.observaciones =
                                detalle.observaciones;

                            // Verificar si los elementos existen antes de aplicar flatpickr
                            let fechaElem = document.querySelector(
                                "#sel_fecha_despacho_opes_seleccionadas"
                            );

                            if (
                                fechaElem &&
                                this.registroOpesSeleccionadasDespacho.fecha !==
                                    "0000-00-00"
                            ) {
                                let fechaPicker = flatpickr(
                                    fechaElem,
                                    vue_global.configurarFlatpickr()
                                );
                                fechaPicker.setDate(
                                    this.registroOpesSeleccionadasDespacho
                                        .fecha,
                                    true,
                                    "Y-m-d"
                                );
                            }
                        } else {
                            // Si no hay ningún seleccionado, vaciar el formulario
                            this.registroOpesSeleccionadasDespacho = {
                                fecha: "",
                                numero_remision: "",
                                observaciones: "",
                            };
                        }
                    }
                    break;
                case "calidad":
                    if (accion == "agregar") {
                        this.VaciarCamposFormularioCalidad();
                    } else if ("editar") {
                        // Encontrar el primer detalle seleccionado
                        let detalle = this.detallesOrdenesSeleccionadas
                            .flatMap((grupo) => grupo.detalles || []) // 🔹 Aplanar los detalles de cada grupo
                            .find((detalle) => detalle.seleccionado); // 🔹 Buscar el primer seleccionado

                        if (detalle) {
                            // Llenar el formulario con los datos del detalle seleccionado
                            this.registroOpesSeleccionadasCalidad.fecha =
                                detalle.fecha;
                            this.registroOpesSeleccionadasCalidad.observaciones =
                                detalle.observaciones;
                            this.registroOpesSeleccionadasCalidad.ids_revisadores =
                                detalle.revisadores?.map((e) => e.id) || [];
                            this.registroOpesSeleccionadasCalidad.marca_bodega =
                                detalle.marca_bodega;
                            this.registroOpesSeleccionadasCalidad.codigo_supervisor =
                                detalle.codigo_supervisor;
                            this.registroOpesSeleccionadasCalidad.ubicacion =
                                detalle.ubicacion;

                            // Verificar si los elementos existen antes de aplicar flatpickr
                            let fechaElem = document.querySelector(
                                "#sel_fecha_calidad_opes_seleccionadas"
                            );

                            if (
                                fechaElem &&
                                this.registroOpesSeleccionadasCalidad.fecha !==
                                    "0000-00-00"
                            ) {
                                let fechaPicker = flatpickr(
                                    fechaElem,
                                    vue_global.configurarFlatpickr()
                                );
                                fechaPicker.setDate(
                                    this.registroOpesSeleccionadasCalidad.fecha,
                                    true,
                                    "Y-m-d"
                                );
                            }

                            // Actualizar select2 con revisadores seleccionados
                            $("#sel_revisador_opes_seleccionadas")
                                .val(
                                    this.registroOpesSeleccionadasCalidad
                                        .ids_revisadores
                                )
                                .trigger("change");
                        } else {
                            // Si no hay ningún seleccionado, vaciar el formulario
                            this.registroOpesSeleccionadasCalidad = {
                                fecha: "",
                                observaciones: "",
                                ids_revisadores: [],
                                marca_bodega: false,
                                codigo_supervisor: "",
                                ubicacion: "",
                            };
                        }
                    }
                    break;
                default:
                    break;
            }
        },
        AbrirModalMultiples() {
            $("#modal_multiples_ordenes").modal("show");
            this.CambiarNav("ensamble");
            this.configurarFlatpickrFecha();
            if (
                $.fn.select2 &&
                $(".select2OpesSeleccionadas").data("select2")
            ) {
                $(".select2OpesSeleccionadas").select2("destroy");
            }

            // 2. Volver a inicializar Select2
            $(".select2OpesSeleccionadas").select2({
                dropdownParent: $("#modal_multiples_ordenes"),
            });
            this.mostrarFormulario = false;
        },
        configurarFlatpickrFecha() {
            $(".flatpickrOpesSeleccionadas").flatpickr(
                vue_global.configurarFlatpickr()
            );
        },
        VaciarCamposFormularioEnsamble() {
            const fechaInicioPicker = flatpickr(
                "#sel_fecha_inicio_ensamble_opes_seleccionadas",
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            const fechaFinPicker = flatpickr(
                "#sel_fecha_fin_ensamble_opes_seleccionadas",
                vue_global.configurarFlatpickr()
            );
            fechaFinPicker.setDate(null); // Limpiar la fecha
            //vaciar los campos de registroOpesSeleccionadasEnsamble
            this.registroOpesSeleccionadasEnsamble = {
                fecha_inicio: "",
                fecha_fin: "",
                total_dias: 0,
                observaciones: null,
                idsEnsambladores: [],
            };
            $("#sel_ensamblador_opes_seleccionadas").val("").trigger("change");
            this.cantidadSeleccionados = 0;
        },
        SeleccionarIgualesEnsamble(item) {
            this.VaciarCamposFormularioEnsamble();
            if (item.seleccionado) {
                // Recorrer todas las órdenes agrupadas
                this.detallesOrdenesSeleccionadas.forEach((grupo) => {
                    grupo.detalles.forEach((detalle) => {
                        const mismaFechaInicio =
                            detalle.fecha_inicio == item.fecha_inicio;
                        const mismaFechaFin =
                            detalle.fecha_fin == item.fecha_fin;

                        // Extrae los IDs de ensambladores en arreglos ordenados
                        const ensambladoresItem =
                            item.ensambladores?.map((e) => e.id).sort() || [];
                        const ensambladoresDetalle =
                            detalle.ensambladores?.map((e) => e.id).sort() ||
                            [];

                        // Verifica si ambos conjuntos de ensambladores son idénticos
                        const mismosEnsambladores =
                            JSON.stringify(ensambladoresItem) ==
                            JSON.stringify(ensambladoresDetalle);

                        if (
                            mismaFechaInicio &&
                            mismaFechaFin &&
                            mismosEnsambladores
                        ) {
                            detalle.seleccionado = true; // Marcar como seleccionado
                        }
                    });
                });

                // Tomar la información del ítem seleccionado
                this.registroOpesSeleccionadasEnsamble.fecha_inicio =
                    item.fecha_inicio;
                this.registroOpesSeleccionadasEnsamble.fecha_fin =
                    item.fecha_fin;
                this.registroOpesSeleccionadasEnsamble.observaciones =
                    item.observaciones;
                this.registroOpesSeleccionadasEnsamble.total_dias =
                    item.total_dias;
                this.registroOpesSeleccionadasEnsamble.idsEnsambladores =
                    item.ensambladores?.map((e) => e.id) || [];

                // Verificar si los elementos existen antes de aplicar flatpickr
                let fechaInicioElem = document.querySelector(
                    "#sel_fecha_inicio_ensamble_opes_seleccionadas"
                );
                let fechaFinElem = document.querySelector(
                    "#sel_fecha_fin_ensamble_opes_seleccionadas"
                );

                if (
                    fechaInicioElem &&
                    this.registroOpesSeleccionadasEnsamble.fecha_inicio !==
                        "0000-00-00"
                ) {
                    let fechaInicioPicker = flatpickr(
                        fechaInicioElem,
                        vue_global.configurarFlatpickr()
                    );
                    fechaInicioPicker.setDate(
                        this.registroOpesSeleccionadasEnsamble.fecha_inicio,
                        true,
                        "Y-m-d"
                    );
                }

                if (
                    fechaFinElem &&
                    this.registroOpesSeleccionadasEnsamble.fecha_fin !==
                        "0000-00-00"
                ) {
                    let fechaFinPicker = flatpickr(
                        fechaFinElem,
                        vue_global.configurarFlatpickr()
                    );
                    fechaFinPicker.setDate(
                        this.registroOpesSeleccionadasEnsamble.fecha_fin,
                        true,
                        "Y-m-d"
                    );
                }

                // Actualizar select2 con ensambladores seleccionados
                $("#sel_ensamblador_opes_seleccionadas")
                    .val(
                        this.registroOpesSeleccionadasEnsamble.idsEnsambladores
                    )
                    .trigger("change");
            } else {
                // Si se deselecciona, marcar todos como false
                this.detallesOrdenesSeleccionadas.forEach((grupo) => {
                    grupo.detalles.forEach((detalle) => {
                        detalle.seleccionado = false;
                    });
                });

                // Limpiar datos en registroOpesSeleccionadasEnsamble
                this.registroOpesSeleccionadasEnsamble = {
                    fecha_inicio: "",
                    fecha_fin: "",
                    observaciones: "",
                    total_dias: "",
                    idsEnsambladores: [],
                };
            }
            this.$nextTick(() => {
                this.cantidadSeleccionados = this.detallesOrdenesSeleccionadas
                    .flatMap((grupo) => grupo.detalles || []) // 🔹 Aplanar los detalles de cada grupo
                    .filter((detalle) => detalle.seleccionado).length; // 🔹 Filtrar solo los seleccionados // 🔹 Contar los seleccionados
            });
        },
        ListarDetallesPorOpesSeleccionadasEnsamble() {
            let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                (orden) => orden.id
            );
            let registro = { idsOrdenes };

            this.detallesOrdenesSeleccionadas = [];

            vue_global.ajax_peticion(
                "ListarDetallesPorOpesSeleccionadasEnsamble",
                registro,
                [
                    (respuesta) => {
                        let listaRegistrosEmsamble =
                            respuesta.listaRegistrosEmsamble || [];

                        // Objeto para agrupar los datos por id_orden_produccion
                        let agrupadosPorOrden = {};

                        // Agregar órdenes seleccionadas al objeto, incluso sin detalles
                        this.multiplesOrdenesSeleccionadas.forEach((orden) => {
                            agrupadosPorOrden[orden.id] = {
                                id_orden_produccion: orden.id,
                                consecutivo_radicado:
                                    orden.consecutivo_radicado,
                                nombre_obra: orden.nombre_obra,
                                orden_produccion: orden.orden_produccion,
                                estado_ensamble: orden.estado_ensamble,
                                detalles: [], // Inicialmente vacío
                            };
                        });

                        // Agregar detalles si existen
                        listaRegistrosEmsamble.forEach((registro) => {
                            if (
                                agrupadosPorOrden[registro.id_orden_produccion]
                            ) {
                                agrupadosPorOrden[
                                    registro.id_orden_produccion
                                ].detalles.push(registro);
                            }
                        });

                        // Asignar los datos agrupados a detallesOrdenesSeleccionadas
                        this.detallesOrdenesSeleccionadas =
                            Object.values(agrupadosPorOrden);

                        //necesito que verifique si algun registro esta en estado_ensamble = 2 si es asi colocar la variable mostrarBloqueo = true
                        this.mostrarBloqueo =
                            this.detallesOrdenesSeleccionadas.some(
                                (detalle) => detalle.estado_ensamble == 2
                            );
                    },
                ]
            );
        },
        GuardarDetallesOpesSeleccionadasEnsamble() {
            if (
                this.registroOpesSeleccionadasEnsamble.fecha_inicio == "" ||
                this.registroOpesSeleccionadasEnsamble.fecha_inicio == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha Inicio.",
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
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea guardar este registro para las órdenes de producción seleccionadas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let idsEnsambladores = $(
                            "#sel_ensamblador_opes_seleccionadas"
                        ).val();
                        let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                            (orden) => orden.id
                        );
                        let registro = {
                            idsOrdenes: idsOrdenes,
                            fecha_inicio:
                                this.registroOpesSeleccionadasEnsamble
                                    .fecha_inicio,
                            fecha_fin:
                                this.registroOpesSeleccionadasEnsamble
                                    .fecha_fin,
                            idsEnsambladores: idsEnsambladores,
                            total_dias:
                                this.registroOpesSeleccionadasEnsamble
                                    .total_dias,
                            observaciones:
                                this.registroOpesSeleccionadasEnsamble
                                    .observaciones,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetallesOpesSeleccionadasEnsamble",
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
                                        this.ordenesProduccion.forEach(
                                            (pagina) => {
                                                pagina.forEach((orden) => {
                                                    if (
                                                        idsOrdenes.includes(
                                                            orden.id
                                                        )
                                                    ) {
                                                        // Solo si la orden está en la lista de seleccionadas
                                                        if (
                                                            orden.estado_ensamble ==
                                                            null
                                                        ) {
                                                            // Solo si estado_ensamble es null
                                                            orden.estado_ensamble = 1;
                                                        }
                                                        if (
                                                            orden.actividad ==
                                                                1 ||
                                                            orden.actividad ==
                                                                2 ||
                                                            orden.actividad == 3
                                                        ) {
                                                            orden.actividad = 4; // Actualiza la actividad para todas las órdenes seleccionadas
                                                        }
                                                    }
                                                });
                                            }
                                        );
                                        //limpiar los campos
                                        this.VaciarCamposFormularioEnsamble();
                                        this.mostrarFormulario = false;
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasEnsamble();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ActualizarDetallesOpesSeleccionadasEnsamble() {
            if (
                this.registroOpesSeleccionadasEnsamble.fecha_inicio == "" ||
                this.registroOpesSeleccionadasEnsamble.fecha_inicio == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha Inicio.",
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
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea actualizar los registros seleccionados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Obtener los IDs de los detalles seleccionados dentro de los grupos
                        let idsDetalles = this.detallesOrdenesSeleccionadas
                            .flatMap((grupo) => grupo.detalles) // Extraer todos los detalles de los grupos
                            .filter((detalle) => detalle.seleccionado) // Filtrar solo los seleccionados
                            .map((detalle) => detalle.id); // Obtener solo los IDs

                        let idsEnsambladores = $(
                            "#sel_ensamblador_opes_seleccionadas"
                        ).val();
                        let registro = {
                            idsDetalles: idsDetalles,
                            fecha_inicio:
                                this.registroOpesSeleccionadasEnsamble
                                    .fecha_inicio,
                            fecha_fin:
                                this.registroOpesSeleccionadasEnsamble
                                    .fecha_fin,
                            idsEnsambladores: idsEnsambladores,
                            total_dias:
                                this.registroOpesSeleccionadasEnsamble
                                    .total_dias,
                            observaciones:
                                this.registroOpesSeleccionadasEnsamble
                                    .observaciones,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarDetallesOpesSeleccionadasEnsamble",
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
                                        //limpiar los campos
                                        this.VaciarCamposFormularioEnsamble();
                                        this.mostrarFormulario = false;
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasEnsamble();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        GuardarDetallesOpesSeleccionadasDespacho() {
            if (
                this.registroOpesSeleccionadasDespacho.fecha == "" ||
                this.registroOpesSeleccionadasDespacho.fecha == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha.",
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
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea guardar este registro para las órdenes de producción seleccionadas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                            (orden) => orden.id
                        );
                        let registro = {
                            idsOrdenes: idsOrdenes,
                            fecha: this.registroOpesSeleccionadasDespacho.fecha,
                            numero_remision:
                                this.registroOpesSeleccionadasDespacho
                                    .numero_remision,
                            observaciones:
                                this.registroOpesSeleccionadasDespacho
                                    .observaciones,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetallesOpesSeleccionadasDespacho",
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
                                        this.ordenesProduccion.forEach(
                                            (pagina) => {
                                                pagina.forEach((orden) => {
                                                    if (
                                                        idsOrdenes.includes(
                                                            orden.id
                                                        )
                                                    ) {
                                                        // Solo si la orden está en la lista de seleccionadas
                                                        orden.actividad = 6; // Actualiza la actividad para todas las órdenes seleccionadas
                                                        if (
                                                            orden.estado_despacho ==
                                                            null
                                                        ) {
                                                            // Solo si estado_despacho es null
                                                            orden.estado_despacho = 1; // Actualiza estado_despacho
                                                        }
                                                    }
                                                });
                                            }
                                        );
                                        //limpiar los campos
                                        this.VaciarCamposFormularioDespacho();
                                        this.mostrarFormulario = false;
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasDespacho();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ActualizarDetallesOpesSeleccionadasDespacho() {
            if (
                this.registroOpesSeleccionadasDespacho.fecha == "" ||
                this.registroOpesSeleccionadasDespacho.fecha == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha.",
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
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea actualizar los registros seleccionados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Obtener los IDs de los detalles seleccionados dentro de los grupos
                        let idsDetalles = this.detallesOrdenesSeleccionadas
                            .flatMap((grupo) => grupo.detalles) // Extraer todos los detalles de los grupos
                            .filter((detalle) => detalle.seleccionado) // Filtrar solo los seleccionados
                            .map((detalle) => detalle.id); // Obtener solo los IDs
                        let registro = {
                            idsDetalles: idsDetalles,
                            fecha: this.registroOpesSeleccionadasDespacho.fecha,
                            numero_remision:
                                this.registroOpesSeleccionadasDespacho
                                    .numero_remision,
                            observaciones:
                                this.registroOpesSeleccionadasDespacho
                                    .observaciones,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarDetallesOpesSeleccionadasDespacho",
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
                                        //limpiar los campos
                                        this.VaciarCamposFormularioDespacho();
                                        this.mostrarFormulario = false;
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasDespacho();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        FinalizarActividadEnsambleOpesSeleccionadas() {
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
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea finalizar ensamble para las órdenes de producción seleccionadas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, finalizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                            (orden) => orden.id
                        );
                        let registro = { idsOrdenes };
                        vue_global.ajax_peticion(
                            "FinalizarActividadEnsambleOpesSeleccionadas",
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
                                        this.ordenesProduccion.forEach(
                                            (pagina) => {
                                                pagina.forEach((orden) => {
                                                    if (
                                                        idsOrdenes.includes(
                                                            orden.id
                                                        )
                                                    ) {
                                                        // Solo si la orden está en la lista de seleccionadas
                                                        orden.estado_ensamble = 2; // Actualiza estado_ensamble
                                                        if (
                                                            orden.actividad ==
                                                                4 ||
                                                            orden.actividad ==
                                                                1 ||
                                                            orden.actividad ==
                                                                2 ||
                                                            orden.actividad == 3
                                                        ) {
                                                            orden.actividad = 9; // Actualiza la actividad para todas las órdenes seleccionadas
                                                        }
                                                    }
                                                });
                                            }
                                        );
                                        //limpiar los campos
                                        this.VaciarCamposFormularioEnsamble();
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasEnsamble();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        FinalizarActividadDespachoOpesSeleccionadas() {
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
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea finalizar despacho para las órdenes de producción seleccionadas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, finalizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                            (orden) => orden.id
                        );
                        let registro = { idsOrdenes };
                        vue_global.ajax_peticion(
                            "FinalizarActividadDespachoOpesSeleccionadas",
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
                                        this.ordenesProduccion.forEach(
                                            (pagina) => {
                                                pagina.forEach((orden) => {
                                                    if (
                                                        idsOrdenes.includes(
                                                            orden.id
                                                        )
                                                    ) {
                                                        // Solo si la orden está en la lista de seleccionadas
                                                        orden.estado_despacho = 2; // Actualiza estado_despacho
                                                        orden.estado = 3; // Actualiza estado
                                                        if (
                                                            orden.actividad ==
                                                                6 ||
                                                            orden.actividad ==
                                                                9 ||
                                                            orden.actividad ==
                                                                1 ||
                                                            orden.actividad ==
                                                                2 ||
                                                            orden.actividad ==
                                                                3 ||
                                                            orden.actividad == 4
                                                        ) {
                                                            orden.actividad = 13; // Actualiza la actividad para todas las órdenes seleccionadas
                                                        }
                                                    }
                                                });
                                            }
                                        );
                                        //limpiar los campos
                                        this.VaciarCamposFormularioDespacho();
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasDespacho();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        validarEstados() {
            // Si no hay datos en detallesOrdenesSeleccionadas, devolver true (permitir mostrar el botón)
            if (!this.detallesOrdenesSeleccionadas.length) return true;

            return !this.detallesOrdenesSeleccionadas.some((grupo) => {
                if (this.navActivo == "despacho")
                    return grupo.estado_despacho == 2;
                if (this.navActivo == "calidad")
                    return grupo.estado_calidad == 2;
                if (this.navActivo == "ensamble")
                    return grupo.estado_ensamble == 2;
                return false;
            });
        },
        FinalizarActividadOpesSeleccionadas() {
            switch (this.navActivo) {
                case "ensamble":
                    this.FinalizarActividadEnsambleOpesSeleccionadas();
                    break;
                case "calidad":
                    this.FinalizarActividadCalidadOpesSeleccionadas();
                    break;
                case "despacho":
                    this.FinalizarActividadDespachoOpesSeleccionadas();
                    break;
                default:
                    console.warn("Nav activo no válido");
                    break;
            }
        },
        validarFinalizacion() {
            if (!this.detallesOrdenesSeleccionadas.length) return false;

            return this.detallesOrdenesSeleccionadas.every((grupo) => {
                if (!grupo.detalles || grupo.detalles.length == 0) return false;

                switch (this.navActivo) {
                    case "ensamble":
                        return grupo.detalles.every(
                            (detalle) =>
                                detalle.fecha_inicio &&
                                detalle.fecha_fin != null &&
                                detalle.fecha_fin != "0000-00-00" &&
                                detalle.ids_ensambladores &&
                                detalle.ids_ensambladores.length > 0
                        );
                    case "calidad":
                        return grupo.detalles.every(
                            (detalle) =>
                                detalle.ids_revisadores &&
                                detalle.ids_revisadores.length > 0 &&
                                detalle.fecha &&
                                detalle.codigo_supervisor
                        );
                    case "despacho":
                        return grupo.detalles.every(
                            (detalle) =>
                                detalle.fecha && detalle.numero_remision
                        );
                    default:
                        return false;
                }
            });
        },
        obtenerTituloNavActivo() {
            switch (this.navActivo) {
                case "ensamble":
                    return "Ensamble";
                case "calidad":
                    return "Calidad";
                case "despacho":
                    return "Despacho";
                default:
                    return "";
            }
        },
        FinalizarActividadCalidadOpesSeleccionadas() {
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
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea finalizar calidad para las órdenes de producción seleccionadas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, finalizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                            (orden) => orden.id
                        );
                        let registro = { idsOrdenes };
                        vue_global.ajax_peticion(
                            "FinalizarActividadCalidadOpesSeleccionadas",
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
                                        this.ordenesProduccion.forEach(
                                            (pagina) => {
                                                pagina.forEach((orden) => {
                                                    if (
                                                        idsOrdenes.includes(
                                                            orden.id
                                                        )
                                                    ) {
                                                        // Solo si la orden está en la lista de seleccionadas
                                                        orden.estado_calidad = 2; // Actualiza estado_calidad
                                                    }
                                                });
                                            }
                                        );
                                        //limpiar los campos
                                        this.VaciarCamposFormularioCalidad();
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        calcularCantidadDiasEnsamble() {
            setTimeout(() => {
                let fechaInicio = new Date(
                    this.registroOpesSeleccionadasEnsamble.fecha_inicio
                );
                let fechaFin = new Date(
                    this.registroOpesSeleccionadasEnsamble.fecha_fin
                );

                // Validar que ambas fechas sean válidas
                if (isNaN(fechaInicio) || isNaN(fechaFin)) {
                    this.registroOpesSeleccionadasEnsamble.total_dias = 0;
                    return;
                }

                let diferencia = fechaFin.getTime() - fechaInicio.getTime();
                let dias = Math.ceil(diferencia / (1000 * 3600 * 24));

                this.registroOpesSeleccionadasEnsamble.total_dias =
                    dias < 0 ? 0 : dias;
            }, 300);
        },
        ListarDetallesPorOpesSeleccionadasDespacho() {
            let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                (orden) => orden.id
            );
            let registro = { idsOrdenes };

            this.detallesOrdenesSeleccionadas = [];

            vue_global.ajax_peticion(
                "ListarDetallesPorOpesSeleccionadasDespacho",
                registro,
                [
                    (respuesta) => {
                        let listaRegistrosDespacho =
                            respuesta.listaRegistrosDespacho || [];

                        // Objeto para agrupar los datos por id_orden_produccion
                        let agrupadosPorOrden = {};

                        // Agregar órdenes seleccionadas al objeto, incluso sin detalles
                        this.multiplesOrdenesSeleccionadas.forEach((orden) => {
                            agrupadosPorOrden[orden.id] = {
                                id_orden_produccion: orden.id,
                                consecutivo_radicado:
                                    orden.consecutivo_radicado,
                                nombre_obra: orden.nombre_obra,
                                orden_produccion: orden.orden_produccion,
                                estado_despacho: orden.estado_despacho,
                                detalles: [], // Inicialmente vacío
                            };
                        });

                        // Agregar detalles si existen
                        listaRegistrosDespacho.forEach((registro) => {
                            if (
                                agrupadosPorOrden[registro.id_orden_produccion]
                            ) {
                                registro.seleccionado = false; // Añadir campo seleccionado
                                agrupadosPorOrden[
                                    registro.id_orden_produccion
                                ].detalles.push(registro);
                            }
                        });

                        // Asignar los datos agrupados a detallesOrdenesSeleccionadas
                        this.detallesOrdenesSeleccionadas =
                            Object.values(agrupadosPorOrden);

                        //necesito que verifique si algun registro esta en estado_despacho = 2 si es asi colocar la variable mostrarBloqueo = true
                        this.mostrarBloqueo =
                            this.detallesOrdenesSeleccionadas.some(
                                (detalle) => detalle.estado_despacho == 2
                            );
                    },
                ]
            );
        },
        VaciarCamposFormularioDespacho() {
            const fechaElem = document.querySelector(
                "#sel_fecha_despacho_opes_seleccionadas"
            );
            if (fechaElem) {
                let fechaPicker = flatpickr(
                    fechaElem,
                    vue_global.configurarFlatpickr()
                );
                fechaPicker.setDate(null); // Limpiar la fecha
            }
            //vaciar los campos de registroOpesSeleccionadasDespacho
            this.registroOpesSeleccionadasDespacho = {
                fecha: "",
                numero_remision: "",
                observaciones: "",
            };
            this.cantidadSeleccionados = 0;
        },
        SeleccionarIgualesDespacho(item) {
            this.VaciarCamposFormularioDespacho();
            if (item.seleccionado) {
                // Recorrer todas las órdenes agrupadas
                this.detallesOrdenesSeleccionadas.forEach((grupo) => {
                    grupo.detalles.forEach((detalle) => {
                        const mismaFecha = detalle.fecha == item.fecha;
                        const mismoNumeroRemision =
                            detalle.numero_remision == item.numero_remision;
                        const mismasObservaciones =
                            detalle.observaciones == item.observaciones;
                        if (
                            mismaFecha &&
                            mismoNumeroRemision &&
                            mismasObservaciones
                        ) {
                            detalle.seleccionado = true; // Marcar como seleccionado
                        }
                    });
                });
                // Tomar la información del ítem seleccionado
                this.registroOpesSeleccionadasDespacho.fecha = item.fecha;
                this.registroOpesSeleccionadasDespacho.numero_remision =
                    item.numero_remision;
                this.registroOpesSeleccionadasDespacho.observaciones =
                    item.observaciones;
                this.registroOpesSeleccionadasDespacho.fecha_inicio =
                    item.fecha_inicio;
                this.registroOpesSeleccionadasDespacho.fecha_fin =
                    item.fecha_fin;
                this.registroOpesSeleccionadasDespacho.total_dias =
                    item.total_dias;
                this.registroOpesSeleccionadasDespacho.ensambladores =
                    item.ensambladores;
                // Verificar si el elemento existe antes de aplicar flatpickr
                let fechaElem = document.querySelector(
                    "#sel_fecha_despacho_opes_seleccionadas"
                );
                if (
                    fechaElem &&
                    this.registroOpesSeleccionadasDespacho.fecha !==
                        "0000-00-00"
                ) {
                    let fechaPicker = flatpickr(
                        fechaElem,
                        vue_global.configurarFlatpickr()
                    );
                    fechaPicker.setDate(
                        this.registroOpesSeleccionadasDespacho.fecha,
                        true,
                        "Y-m-d"
                    );
                }
            } else {
                // Si se deselecciona, marcar todos como false
                this.detallesOrdenesSeleccionadas.forEach((grupo) => {
                    grupo.detalles.forEach((detalle) => {
                        detalle.seleccionado = false;
                    });
                });
                // Limpiar datos en registroOpesSeleccionadasDespacho
                this.registroOpesSeleccionadasDespacho = {
                    fecha: "",
                    numero_remision: "",
                    observaciones: "",
                    fecha_inicio: "",
                    fecha_fin: "",
                    total_dias: "",
                    ensambladores: [],
                };
            }
            this.$nextTick(() => {
                this.cantidadSeleccionados = this.detallesOrdenesSeleccionadas
                    .flatMap((grupo) => grupo.detalles || []) // 🔹 Aplanar los detalles de cada grupo
                    .filter((detalle) => detalle.seleccionado).length; // 🔹 Filtrar solo los seleccionados // 🔹 Contar los seleccionados
            });
        },
        ListarDetallesPorOpesSeleccionadasCalidad() {
            let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                (orden) => orden.id
            );
            let registro = { idsOrdenes };

            this.detallesOrdenesSeleccionadas = [];

            vue_global.ajax_peticion(
                "ListarDetallesPorOpesSeleccionadasCalidad",
                registro,
                [
                    (respuesta) => {
                        let listaRegistrosCalidad =
                            respuesta.listaRegistrosCalidad || [];

                        // Objeto para agrupar los datos por id_orden_produccion
                        let agrupadosPorOrden = {};

                        // Agregar órdenes seleccionadas al objeto, incluso sin detalles
                        this.multiplesOrdenesSeleccionadas.forEach((orden) => {
                            agrupadosPorOrden[orden.id] = {
                                id_orden_produccion: orden.id,
                                consecutivo_radicado:
                                    orden.consecutivo_radicado,
                                nombre_obra: orden.nombre_obra,
                                orden_produccion: orden.orden_produccion,
                                estado_calidad: orden.estado_calidad,
                                detalles: [], // Inicialmente vacío
                            };
                        });

                        // Agregar detalles si existen
                        listaRegistrosCalidad.forEach((registro) => {
                            if (
                                agrupadosPorOrden[registro.id_orden_produccion]
                            ) {
                                registro.seleccionado = false; // Añadir campo seleccionado
                                agrupadosPorOrden[
                                    registro.id_orden_produccion
                                ].detalles.push(registro);
                            }
                        });

                        // Asignar los datos agrupados a detallesOrdenesSeleccionadas
                        this.detallesOrdenesSeleccionadas =
                            Object.values(agrupadosPorOrden);

                        //necesito que verifique si algun registro esta en estado_calidad = 2 si es asi colocar la variable mostrarBloqueo = true
                        this.mostrarBloqueo =
                            this.detallesOrdenesSeleccionadas.some(
                                (detalle) => detalle.estado_calidad == 2
                            );
                    },
                ]
            );
        },
        GuardarDetallesOpesSeleccionadasCalidad() {
            if (
                this.registroOpesSeleccionadasCalidad.fecha == "" ||
                this.registroOpesSeleccionadasCalidad.fecha == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha.",
                });
                return false;
            }
            //mostrar alerta
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    denyButton: "btn btn-success ms-1", // Enviar Despacho
                    confirmButton: "btn btn-info", // Enviar Silicona
                    cancelButton: "btn btn-danger me-2", // Cancelar
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta¡",
                    text: "¿Está seguro de guardar y enviar este registro?",
                    icon: "warning",
                    showCancelButton: true, // Botón de Cancelar
                    showDenyButton: true, // Botón de Enviar Silicona
                    denyButtonText: "Enviar a Despacho",
                    confirmButtonText: "Enviar a Silicona",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed || result.isDenied) {
                        let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(
                            (orden) => orden.id
                        );
                        let ids_revisadores = $(
                            "#sel_revisador_opes_seleccionadas"
                        ).val();
                        let registro = {
                            idsOrdenes: idsOrdenes,
                            fecha: this.registroOpesSeleccionadasCalidad.fecha,
                            observaciones:
                                this.registroOpesSeleccionadasCalidad
                                    .observaciones,
                            ubicacion:
                                this.registroOpesSeleccionadasCalidad.ubicacion,
                            ids_revisadores: ids_revisadores,
                            marca_bodega: this.registroOpesSeleccionadasCalidad
                                .marca_bodega
                                ? 1
                                : 0,
                            codigo_supervisor:
                                this.registroOpesSeleccionadasCalidad
                                    .codigo_supervisor,
                            resultado: result.isConfirmed ? 1 : 2,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetallesOpesSeleccionadasCalidad",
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
                                        this.ordenesProduccion.forEach(
                                            (pagina) => {
                                                pagina.forEach((orden) => {
                                                    if (
                                                        idsOrdenes.includes(
                                                            orden.id
                                                        )
                                                    ) {
                                                        // Solo si la orden está en la lista de seleccionadas
                                                        if (
                                                            orden.estado_calidad ==
                                                            null
                                                        ) {
                                                            // Solo si estado_calidad es null
                                                            orden.estado_calidad = 1; // Actualiza estado_calidad
                                                        }
                                                        if (
                                                            orden.actividad ==
                                                                1 ||
                                                            orden.actividad ==
                                                                2 ||
                                                            orden.actividad ==
                                                                3 ||
                                                            orden.actividad ==
                                                                4 ||
                                                            orden.actividad == 9
                                                        ) {
                                                            if (
                                                                result.isConfirmed
                                                            ) {
                                                                orden.actividad = 7; // Actualiza la actividad para todas las órdenes seleccionadas
                                                            } else if (
                                                                result.isDenied
                                                            ) {
                                                                orden.actividad = 6; // Actualiza la actividad para todas las órdenes seleccionadas
                                                            }
                                                        }
                                                    }
                                                });
                                            }
                                        );
                                        //limpiar los campos
                                        this.VaciarCamposFormularioCalidad();
                                        this.mostrarFormulario = false;
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        // GuardarDetallesOpesSeleccionadasCalidad() {
        //   if (this.registroOpesSeleccionadasCalidad.fecha == "" || this.registroOpesSeleccionadasCalidad.fecha == null) {
        //     Swal.fire({
        //       icon: "warning",
        //       title: "Alerta",
        //       text: "Por Favor, Seleccione Fecha.",
        //     });
        //     return false;
        //   }
        //   //mostrar alerta
        //   const swalWithBootstrapButtons = Swal.mixin({
        //     customClass: {
        //       confirmButton: "btn btn-success",
        //       cancelButton: "btn btn-danger",
        //     },
        //     buttonsStyling: false,
        //   });
        //   swalWithBootstrapButtons
        //     .fire({
        //       title: "!Alerta¡",
        //       text: "¿Está seguro de que desea guardar este registro para las órdenes de producción seleccionadas?",
        //       icon: "warning",
        //       showCancelButton: true,
        //       showCloseButton: true,
        //       confirmButtonText: "Sí, guardar!",
        //       cancelButtonText: "No, cancelar!",
        //       reverseButtons: true,
        //     })
        //     .then((result) => {
        //       if (result.isConfirmed) {
        //         let idsOrdenes = this.multiplesOrdenesSeleccionadas.map(orden => orden.id);
        //         let ids_revisadores = $("#sel_revisador_opes_seleccionadas").val();
        //         let registro = {
        //           idsOrdenes: idsOrdenes,
        //           fecha: this.registroOpesSeleccionadasCalidad.fecha,
        //           observaciones: this.registroOpesSeleccionadasCalidad.observaciones,
        //           ubicacion: this.registroOpesSeleccionadasCalidad.ubicacion,
        //           ids_revisadores: ids_revisadores,
        //           marca_bodega: this.registroOpesSeleccionadasCalidad.marca_bodega ? 1 : 0,
        //           codigo_supervisor: this.registroOpesSeleccionadasCalidad.codigo_supervisor,
        //           // resultado: result.isConfirmed ? 1 : 2,
        //         };
        //         vue_global.ajax_peticion("GuardarDetallesOpesSeleccionadasCalidad", registro, [
        //           (respuesta) => {
        //             Swal.fire({
        //               icon: respuesta.Tipo,
        //               title: respuesta.Titulo,
        //               text: respuesta.Respuesta,
        //               timer: 1500,
        //             });
        //             if (respuesta.Tipo == "success") {
        //               this.ordenesProduccion.forEach(pagina => {
        //                 pagina.forEach(orden => {
        //                   if (idsOrdenes.includes(orden.id)) { // Solo si la orden está en la lista de seleccionadas
        //                     if (orden.estado_calidad == null) { // Solo si estado_calidad es null
        //                       orden.estado_calidad = 1; // Actualiza estado_calidad
        //                     }
        //                   }
        //                 });
        //               });
        //               //limpiar los campos
        //               this.VaciarCamposFormularioCalidad();
        //               this.mostrarFormulario = false;
        //               //actualizar la lista de detalles
        //               this.ListarDetallesPorOpesSeleccionadasCalidad();
        //             }
        //           },
        //         ]);
        //       }
        //     });
        // },
        ActualizarDetallesOpesSeleccionadasCalidad() {
            if (
                this.registroOpesSeleccionadasCalidad.fecha == "" ||
                this.registroOpesSeleccionadasCalidad.fecha == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha.",
                });
                return false;
            }
            //mostrar alerta normal de actualizr
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea actualizar los registros seleccionados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Obtener los IDs de los detalles seleccionados dentro de los grupos
                        let idsDetalles = this.detallesOrdenesSeleccionadas
                            .flatMap((grupo) => grupo.detalles) // Extraer todos los detalles de los grupos
                            .filter((detalle) => detalle.seleccionado) // Filtrar solo los seleccionados
                            .map((detalle) => detalle.id); // Obtener solo los IDs
                        let ids_revisadores = $(
                            "#sel_revisador_opes_seleccionadas"
                        ).val();
                        let registro = {
                            idsDetalles: idsDetalles,
                            fecha: this.registroOpesSeleccionadasCalidad.fecha,
                            observaciones:
                                this.registroOpesSeleccionadasCalidad
                                    .observaciones,
                            ubicacion:
                                this.registroOpesSeleccionadasCalidad.ubicacion,
                            ids_revisadores: ids_revisadores,
                            marca_bodega:
                                this.registroOpesSeleccionadasCalidad
                                    .marca_bodega,
                            codigo_supervisor:
                                this.registroOpesSeleccionadasCalidad
                                    .codigo_supervisor,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarDetallesOpesSeleccionadasCalidad",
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
                                        //limpiar los campos
                                        this.VaciarCamposFormularioCalidad();
                                        this.mostrarFormulario = false;
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        VaciarCamposFormularioCalidad() {
            const fechaElem = document.querySelector(
                "#sel_fecha_calidad_opes_seleccionadas"
            );
            if (fechaElem) {
                let fechaPicker = flatpickr(
                    fechaElem,
                    vue_global.configurarFlatpickr()
                );
                fechaPicker.setDate(null); // Limpiar la fecha
            }

            $("#sel_revisador_opes_seleccionadas").val("").trigger("change");
            //vaciar los campos de registroOpesSeleccionadasCalidad
            this.registroOpesSeleccionadasCalidad = {
                fecha: "",
                observaciones: "",
                ubicacion: "",
                ids_revisadores: [],
                marca_bodega: false,
                codigo_supervisor: "",
            };
            this.cantidadSeleccionados = 0;
        },
        SeleccionarIgualesCalidad(item) {
            this.VaciarCamposFormularioCalidad();
            if (item.seleccionado) {
                // Recorrer todas las órdenes agrupadas
                this.detallesOrdenesSeleccionadas.forEach((grupo) => {
                    grupo.detalles.forEach((detalle) => {
                        const mismaFecha = detalle.fecha == item.fecha;
                        const mismasObservaciones =
                            detalle.observaciones == item.observaciones;
                        const mismaUbicacion =
                            detalle.ubicacion == item.ubicacion;
                        const mismosRevisadores =
                            JSON.stringify(
                                detalle.revisadores.map((r) => r.id).sort()
                            ) ==
                            JSON.stringify(
                                item.revisadores.map((r) => r.id).sort()
                            );
                        const mismaMarcaBodega =
                            detalle.marca_bodega == item.marca_bodega;
                        const mismoCodigoSupervisor =
                            detalle.codigo_supervisor == item.codigo_supervisor;

                        if (
                            mismaFecha &&
                            mismasObservaciones &&
                            mismaUbicacion &&
                            mismosRevisadores &&
                            mismaMarcaBodega &&
                            mismoCodigoSupervisor
                        ) {
                            detalle.seleccionado = true; // Marcar como seleccionado
                        }
                    });
                });
                // Tomar la información del ítem seleccionado
                this.registroOpesSeleccionadasCalidad.fecha = item.fecha;
                this.registroOpesSeleccionadasCalidad.observaciones =
                    item.observaciones;
                this.registroOpesSeleccionadasCalidad.ubicacion =
                    item.ubicacion;
                this.registroOpesSeleccionadasCalidad.ids_revisadores =
                    item.revisadores.map((r) => r.id);
                this.registroOpesSeleccionadasCalidad.marca_bodega =
                    item.marca_bodega;
                this.registroOpesSeleccionadasCalidad.codigo_supervisor =
                    item.codigo_supervisor;
                // Verificar si el elemento existe antes de aplicar flatpickr
                let fechaElem = document.querySelector(
                    "#sel_fecha_calidad_opes_seleccionadas"
                );
                if (
                    fechaElem &&
                    this.registroOpesSeleccionadasCalidad.fecha !== "0000-00-00"
                ) {
                    let fechaPicker = flatpickr(
                        fechaElem,
                        vue_global.configurarFlatpickr()
                    );
                    fechaPicker.setDate(
                        this.registroOpesSeleccionadasCalidad.fecha,
                        true,
                        "Y-m-d"
                    );
                }
                // Actualizar select2 con revisadores seleccionados
                $("#sel_revisador_opes_seleccionadas")
                    .val(this.registroOpesSeleccionadasCalidad.ids_revisadores)
                    .trigger("change");
            } else {
                // Si se deselecciona, marcar todos como false
                this.detallesOrdenesSeleccionadas.forEach((grupo) => {
                    grupo.detalles.forEach((detalle) => {
                        detalle.seleccionado = false;
                    });
                });
                // Limpiar datos en registroOpesSeleccionadasCalidad
                this.registroOpesSeleccionadasCalidad = {
                    fecha: "",
                    observaciones: "",
                    ubicacion: "",
                    ids_revisadores: [],
                    marca_bodega: false,
                    codigo_supervisor: "",
                };
            }
            this.$nextTick(() => {
                this.cantidadSeleccionados = this.detallesOrdenesSeleccionadas
                    .flatMap((grupo) => grupo.detalles || []) // 🔹 Aplanar los detalles de cada grupo
                    .filter((detalle) => detalle.seleccionado).length; // 🔹 Filtrar solo los seleccionados // 🔹 Contar los seleccionados
            });
        },
        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(
                palabra,
                cantidadLetras
            );
        },
        formatDate(dateString) {
            // Validar si es null, vacío, tiene un formato incorrecto o es "0000-00-00"
            if (
                !dateString ||
                typeof dateString != "string" ||
                !/^\d{4}-\d{2}-\d{2}$/.test(dateString) ||
                dateString == "0000-00-00"
            ) {
                return ""; // Retorna vacío
            }
            const months = [
                "Ene",
                "Feb",
                "Mar",
                "Abr",
                "May",
                "Jun",
                "Jul",
                "Ago",
                "Sept",
                "Oct",
                "Nov",
                "Dic",
            ];
            const [year, month, day] = dateString.split("-");
            return `${day} ${months[parseInt(month, 10) - 1]} ${year}`;
        },
        CambiarNav(nav) {
            this.navActivo = nav;
            this.mostrarFormulario = false;
            switch (nav) {
                case "ensamble":
                    this.VaciarCamposFormularioEnsamble();
                    this.ListarDetallesPorOpesSeleccionadasEnsamble();
                    break;
                case "calidad":
                    this.VaciarCamposFormularioCalidad();
                    this.ListarDetallesPorOpesSeleccionadasCalidad();
                    break;
                case "despacho":
                    this.VaciarCamposFormularioDespacho();
                    this.ListarDetallesPorOpesSeleccionadasDespacho();
                    break;
                default:
                    break;
            }
            this.$nextTick(() => {
                this.cantidadSeleccionados = this.detallesOrdenesSeleccionadas
                    .flatMap((grupo) => grupo.detalles || []) // 🔹 Aplanar los detalles de cada grupo
                    .filter((detalle) => detalle.seleccionado).length; // 🔹 Filtrar solo los seleccionados // 🔹 Contar los seleccionados
            });
        },
        // Entrada a la pantalla: primera página más los datos que llenan los
        // selects de filtro. Los cambios de página van por cargarPagina().
        ListarBaseOrdenesProduccionDetallado() {
            this.soloPendientes = false;
            vue_global.ajax_peticion(
                "ListarBaseOrdenesProduccion",
                { pagina: 1, limit: this.limit },
                [
                    (respuesta) => {
                        if (respuesta.Tipo != "success") return;
                        this.obras = respuesta.obras;
                        this.produccion_sistemas = respuesta.produccion_sistemas;
                        this.recibirPagina(respuesta, 0, {
                            ordenes: respuesta.base_ordenes_produccion,
                            total: respuesta.cantidadTotalOrdenesProduccion,
                        });
                    },
                ]
            );
        },

        // Guarda en la grilla la página que acaba de llegar.
        //
        // ordenesProduccion sigue estando indexado por número de página, como
        // siempre, pero ahora solo una casilla está llena. Por eso el blade no
        // cambia y los sitios que refrescan estados tras un guardado masivo
        // siguen funcionando: recorren las páginas cargadas, que ahora es una.
        recibirPagina(respuesta, pagina, datos) {
            const ordenes = datos.ordenes || [];
            this.paginaActual = pagina;
            this.totalPaginas = respuesta.totalPaginas || 0;
            this.cantidarOrdenesProduccion = datos.total || 0;
            this.areaTotal = respuesta.areaTotal || 0;
            this.cantidadTotal = respuesta.cantidadTotal || 0;
            this.sinResultadosBusqueda = (datos.total || 0) === 0;
            this.paginacionEnServidor = true;
            this.ordenesProduccion = [];
            // Vue 2 no detecta asignar un índice de arreglo: sin $set la página
            // queda en memoria y la pantalla no repinta nada.
            this.$set(this.ordenesProduccion, pagina, ordenes);
        },

        // Único camino por el que entran órdenes a la grilla: el paginador y
        // los filtros pasan todos por aquí.
        cargarPagina(pagina) {
            const destino = Math.max(0, pagina);
            const criterios = Object.assign({}, this.registroFiltro, {
                pagina: destino + 1,
                limit: this.limit,
                soloPendientes: this.soloPendientes,
            });

            vue_global.ajax_peticion("FiltrarOrdenesProduccion", criterios, [
                (respuesta) => {
                    if (respuesta.Tipo != "success") return;
                    this.criteriosBusqueda = criterios;
                    this.recibirPagina(respuesta, destino, {
                        ordenes: respuesta.ordenesProduccion,
                        total: respuesta.total,
                    });
                },
            ]);
        },

        // Arranca una búsqueda nueva: la selección anterior se suelta porque el
        // conjunto de resultados es otro. Cambiar de página, en cambio, la
        // conserva.
        reiniciarBusqueda() {
            this.multiplesOrdenesSeleccionadas = [];
            this.cargarPagina(0);
        },

        // Los operarios se piden aparte del listado: esa respuesta pesa varios MB
        // y si falla, los selects de los formularios se quedaban sin opciones.
        ListarOperariosProduccion() {
            vue_global.ajax_peticion("ListarOperariosProduccion", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.operariosCorte = respuesta.operariosCorte;
                        this.operariosTroquelado = respuesta.operariosTroquelado;
                        this.operariosEnsamble = respuesta.operariosEnsamble;
                        this.operariosSupervisores =
                            respuesta.operariosSupervisores;
                    }
                },
            ]);
        },

        ListarBaseOrdenesProduccionAgrupado() {
            vue_global.ajax_peticion(
                "ListarBaseOrdenesProduccionAgrupado",
                null,
                [
                    (respuesta) => {
                        this.ordenesProduccionAgrupadoSinPaginas =
                            respuesta.ordenes_pintura;
                        this.ordenesProduccionAgrupado =
                            respuesta.ordenes_pintura;
                        this.cantidadRegistrosAgrupados =
                            respuesta.ordenes_pintura.length;
                        this.ordenesProduccionAgrupado = this.chunkArray(
                            respuesta.ordenes_pintura,
                            this.limit
                        );
                        this.totalPaginasAgrupado =
                            this.ordenesProduccionAgrupado.length;
                    },
                ]
            );
        },

        // funcion para separar los registros en grupos de acuerdo al tamaño de la pagina
        chunkArray(array, size) {
            const chunkedArr = [];
            for (let i = 0; i < array.length; i += size) {
                chunkedArr.push(array.slice(i, i + size));
            }
            return chunkedArr;
        },

        // funcion para cambiar de pagina
        cambiarPagina(tipoCambio) {
            let destino = this.paginaActual;
            switch (tipoCambio) {
                case "primera":
                    destino = 0;
                    break;
                case "anterior":
                    destino = this.paginaActual - 1;
                    break;
                case "siguiente":
                    destino = this.paginaActual + 1;
                    break;
                case "ultima":
                    destino = this.totalPaginas - 1;
                    break;
                default:
                    return;
            }

            if (
                destino < 0 ||
                destino > this.totalPaginas - 1 ||
                destino === this.paginaActual
            ) {
                return;
            }

            if (!this.paginacionEnServidor) {
                this.paginaActual = destino;
                return;
            }

            this.cargarPagina(destino);
        },

        seleccionarOrdenProduccion(idOrden) {
            if (
                this.tipoUser == "supervisor_pintura" ||
                this.tipoUser == "pintura"
            ) {
                console.log("supervisor_pintura");
                return false;
            }
            if (
                this.multiplesOrdenesSeleccionadas.length > 0 ||
                this.isReporte == true
            ) {
                return false;
            }
            this.ordenProduccionSeleccionada = (
                this.ordenesProduccion[this.paginaActual] || []
            ).find((orden) => orden.id == idOrden);
            this.listarAdjuntosIngenieria();
            this.AbrirOffcanvas();
        },

        // ¿Esta orden está en la selección? Por id y no por identidad del
        // objeto: al volver a una página se pide de nuevo al servidor y llegan
        // objetos distintos con los mismos datos.
        estaSeleccionada(orden) {
            return this.multiplesOrdenesSeleccionadas.some(
                (seleccionada) => seleccionada.id == orden.id
            );
        },

        seleccionarMultiplesOrdenesProduccion(orden, tipo) {
            if (tipo == "todos") {
                // Marca solo la página visible. Lo ya marcado en otras páginas se
                // conserva, igual que hace la selección individual.
                //
                // El estado de partida sale de los datos, no de leer el checkbox
                // del DOM: ese conservaba su marca al cambiar de página.
                const pagina = this.ordenesProduccion[this.paginaActual] || [];
                const idsPagina = pagina.map((fila) => fila.id);
                const estabanTodas = this.paginaCompletaSeleccionada;

                this.multiplesOrdenesSeleccionadas =
                    this.multiplesOrdenesSeleccionadas.filter(
                        (fila) => !idsPagina.includes(fila.id)
                    );

                if (!estabanTodas) {
                    pagina.forEach((fila) => {
                        this.multiplesOrdenesSeleccionadas.push(fila);
                    });
                }
            } else if (tipo == "individual") {
                const index = this.multiplesOrdenesSeleccionadas.findIndex(
                    (seleccionada) => seleccionada.id == orden.id
                );
                if (index > -1) {
                    this.multiplesOrdenesSeleccionadas.splice(index, 1);
                } else {
                    this.multiplesOrdenesSeleccionadas.push(orden);
                }
            }
        },

        estadoGeneralOrden(
            estado_corte,
            estado_troquelado,
            estado_ensamble,
            estado_liquidacion_ensamble,
            estado_silicona,
            estado_calidad,
            estado_despacho,
            estadoGeneral,
            actividad
        ) {
            if (
                !estado_corte &&
                !estado_troquelado &&
                !estado_ensamble &&
                !estado_liquidacion_ensamble &&
                !estado_silicona &&
                !estado_calidad &&
                !estado_despacho &&
                estadoGeneral != 3
            ) {
                estado = "pendiente";
            } else if (
                (estado_corte ||
                    estado_troquelado ||
                    estado_ensamble ||
                    estado_liquidacion_ensamble ||
                    estado_silicona ||
                    estado_calidad) &&
                estadoGeneral != 3
            ) {
                estado = "en_proceso";
            }

            if (estadoGeneral == 3 || actividad == 6 || actividad == 13) {
                estado = "finalizado";
            }

            // Anulado es la actividad "0": se compara como texto porque "" == 0
            if (String(actividad) === "0") {
                estado = "anulado";
            }

            return this.estadosGeneralClass[estado];
        },
        estadoActividadOpe(estado) {
            let estadoClass = "pendiente";
            if (estado == 1) {
                estadoClass = "en_proceso";
            } else if (estado == 2) {
                estadoClass = "finalizado";
            }
            console.log(estadoClass);
            console.log(estado);
            return this.estadosGeneralClass[estadoClass];
        },

        listarAdjuntosIngenieria() {
            this.adjuntosIngenieria = [];
            this.adjuntosPlanosProduccion = [];
            this.adjuntosConsolidadoAccesorios = [];
            this.adjuntosConsolidadoAluminio = [];
            this.adjuntosConsolidadoCristal = [];

            if (this.adjuntosIngenieria.length > 0) {
                return;
            }

            const registro = {
                idItemRadicado:
                    this.ordenProduccionSeleccionada.id_item_radicado,
                idRadicado: this.ordenProduccionSeleccionada.id_radicado,
            };

            vue_global.ajax_peticion(
                "ListarAdjuntosIngenieriaOrdenProduccion",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            if (respuesta.adjuntosIngenieria.length == 0) {
                                return;
                            }

                            this.adjuntosIngenieria =
                                respuesta.adjuntosIngenieria;
                            this.adjuntosIngenieria.forEach((adjunto) => {
                                switch (adjunto.tipo_documento) {
                                    case 2:
                                        this.adjuntosPlanosProduccion.push(
                                            adjunto
                                        );
                                        break;

                                    case 5:
                                        this.adjuntosConsolidadoAccesorios.push(
                                            adjunto
                                        );
                                        break;
                                    case 6:
                                        this.adjuntosConsolidadoAluminio.push(
                                            adjunto
                                        );
                                        break;
                                    case 7:
                                        this.adjuntosConsolidadoCristal.push(
                                            adjunto
                                        );
                                        break;
                                }
                            });
                        }
                    },
                ]
            );
        },

        enviarOrdenProduccionDespacho() {
            const registro = {
                idOrdenProduccion: this.ordenProduccionSeleccionada.id,
            };

            vue_global.ajax_peticion(
                "EnviarOrdenProduccionDespacho",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            swal.fire({
                                title: "Orden de producción enviada a despacho",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });

                            (
                                this.ordenesProduccion[this.paginaActual] || []
                            ).forEach(
                                (orden) => {
                                    if (
                                        orden.id ==
                                        this.ordenProduccionSeleccionada.id
                                    ) {
                                        orden.estado = 3;
                                    }
                                }
                            );
                        }
                    },
                ]
            );
        },

        cambiarEstadoOrden(tipoEstado, estado, idOrden, actividad) {
            this.ordenesProduccion.forEach((orden) => {
                orden.forEach((orden) => {
                    if (orden.id == idOrden) {
                        switch (tipoEstado) {
                            case "pintura":
                                orden.estado_pintura = estado;
                                break;
                            case "corte":
                                orden.estado_corte = estado;
                                orden.actividad = actividad;
                                break;
                            case "troquelado":
                                orden.estado_troquelado = estado;
                                orden.actividad = actividad;
                                break;
                            case "ensamble":
                                orden.estado_ensamble = estado;
                                if (
                                    orden.actividad == 4 ||
                                    orden.actividad == 3 ||
                                    orden.actividad == 2 ||
                                    orden.actividad == 1
                                ) {
                                    orden.actividad = actividad;
                                }
                                break;
                            case "ensambleDetalle":
                                orden.estado_ensamble = estado;
                                if (
                                    orden.actividad == 3 ||
                                    orden.actividad == 2 ||
                                    orden.actividad == 1
                                ) {
                                    orden.actividad = actividad;
                                }
                                break;
                            case "general":
                                orden.estado = estado;
                                break;
                            case "calidad":
                                orden.estado_calidad = estado;
                                if (
                                    orden.actividad == 9 ||
                                    orden.actividad == 1 ||
                                    orden.actividad == 2 ||
                                    orden.actividad == 4 ||
                                    orden.actividad == 3
                                ) {
                                    orden.actividad = actividad;
                                }
                                break;
                        }
                    }
                });
            });
        },

        completarConCeros(numero) {
            if (!numero) {
                return "000";
            } else {
                return numero.toString().padStart(3, "0");
            }
        },

        calcularCantidadDias(fechaInicio, fechaFin) {
            if (!fechaInicio) {
                return "";
            }

            const fechaInicioDate = new Date(fechaInicio);
            const fechaFinDate = fechaFin ? new Date(fechaFin) : new Date();
            const diferenciaFechas = fechaFinDate - fechaInicioDate;
            const dias = Math.floor(diferenciaFechas / (1000 * 60 * 60 * 24));
            return dias;
        },

        calcularArea(tipo, largo, alto, cantidad) {
            let area = 0;
            switch (tipo) {
                case "unitario":
                    area = (largo * alto) / 1000000;
                    break;
                case "total":
                    area = ((largo * alto) / 1000000) * cantidad;
                    break;
            }

            return this.formatear_numeros(area);
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        NavegarBase(dato) {
            console.log(dato);
            if (dato == "agrupado") {
                $("#agrupado").css("display", "");
                $("#card-ordenes-produccion-pc").css("display", "none");
                this.ListarBaseOrdenesProduccionAgrupado();
                this.tipoVista = "agrupado";
            }

            if (dato == "detallado") {
                $("#agrupado").css("display", "none");
                $("#card-ordenes-produccion-pc").css("display", "");
                this.ListarBaseOrdenesProduccionDetallado();
                this.tipoVista = "detallado";
            }

            if (dato == "volver") {
                this.isReporte = false;
                this.tituloHeader = "BASE ORDENES PRODUCCIÓN";
                this.mostrarReporteContratos = false;
                this.mostrarReporteSistemas = false;
                this.mostrarReporteMensual = false;
            }

            this.VerTodo();
        },

        seleccionarRegistroPintura(idRegistro) {
            if (
                this.tipoUser == "supervisor_corte" ||
                this.tipoUser == "cortador" ||
                this.tipoUser == "corte"
            ) {
                return false;
            }
            this.ordenProduccionAgrupadoSeleccionada =
                this.ordenesProduccionAgrupado[this.paginaActual].find(
                    (orden) => orden.id == idRegistro
                );
            //abrir el offcanvans data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight2" aria-controls="offcanvasRight2"
            $("#offcanvasRight2").offcanvas("show");
        },

        AgregarPintura() {
            let registro = {
                fecha: this.registroControlPintura.fecha,
                cantidad: this.registroControlPintura.cantidad,
            };
            this.controlesPintura.push(registro);
            this.registroControlPintura.cantidad = "";
        },

        LimpiarRegistrosPintura() {
            this.controlesPintura = [];
            this.registroControlPintura.cantidad = "";
        },

        configurarFlatpickr() {
            $("#fecha_filtro_ordenes").flatpickr(
                vue_global.configurarFlatpickr("range")
            );
            $("#fecha_filtro_ordenes_actividad").flatpickr(
                vue_global.configurarFlatpickr("range")
            );
        },

        filtrarOrdenes(filtroRapido = null) {
            const {
                codigoRadicado,
                fecha,
                numeroOrden,
                actividad,
                sistema,
                id_obra,
                fechaActividad,
            } = this.registroFiltro;
            if (!filtroRapido) {
                if (this.tipoVista === "detallado") {
                    // Cualquier cambio de filtro vuelve a la primera página: las
                    // páginas siguientes ya no corresponden a esta búsqueda.
                    this.reiniciarBusqueda();
                } else if (this.tipoVista === "agrupado") {
                    const radicadosFiltrados =
                        this.ordenesProduccionAgrupadoSinPaginas.filter(
                            (orden) =>
                                codigoRadicado
                                    ? orden.consecutivo.includes(codigoRadicado)
                                    : true
                        );
                    this.sinResultadosBusqueda =
                        radicadosFiltrados.length === 0;
                    this.ordenesProduccionAgrupado = this.chunkArray(
                        radicadosFiltrados,
                        this.limit
                    );
                    this.totalPaginas = this.ordenesProduccionAgrupado.length;
                    this.cantidadRegistrosAgrupados = radicadosFiltrados.length;
                    this.paginaActual = 0;
                }
            } else {
                let ordenesFiltradas;
                switch (filtroRapido) {
                    case "todos":
                        this.soloPendientes = false;
                        this.reiniciarBusqueda();
                        break;
                    case "pendientes":
                        this.soloPendientes = true;
                        this.reiniciarBusqueda();
                        break;
                    case "obras":
                        this.mostrarReporteContratos = true;
                        this.tituloHeader = "Reporte de obras";
                        break;
                    case "sistemas":
                        this.mostrarReporteSistemas = true;
                        this.tituloHeader = "Reporte de sistemas";
                        break;
                    default:
                        break;
                }
            }
        },

        filtrarPorFecha(fechaOrden, rangoFecha) {
            if (!rangoFecha) return true;

            const [startDate, endDate] = rangoFecha
                .split(" to ")
                .map((date) => new Date(date));
            const fechaOrdenDate = new Date(fechaOrden);

            if (endDate) {
                return fechaOrdenDate >= startDate && fechaOrdenDate <= endDate;
            } else {
                return (
                    fechaOrdenDate.toDateString() == startDate.toDateString()
                );
            }
        },

        filtrarPorActividad(orden, actividad) {
            switch (actividad) {
                case "1":
                    return orden.actividad == 1;
                case "2":
                    return orden.actividad == 2;
                case "3":
                    return orden.actividad == 3;
                case "4":
                    return orden.actividad == 4;
                case "9":
                    return orden.actividad == 9;
                case "6":
                    return orden.actividad == 6;
                case "13":
                    return orden.actividad == 13;
                case "12":
                    return orden.actividad == 12;
                case "8":
                    return orden.actividad == 8;
                case "10":
                    return orden.actividad == 10;
                case "11":
                    return orden.actividad == 11;
                case "15":
                    return orden.actividad == 15;
                case "14":
                    return orden.actividad == 14;
                case "0":
                    return orden.actividad == 0;
                default:
                    return true; // En caso de que no se seleccione ninguna actividad
            }
            // switch (actividad) {
            //   case "corte":
            //     return orden.estado_corte == "1" || orden.estado_corte == "2";
            //   case "troquelado":
            //     return (
            //       orden.estado_troquelado == "1" || orden.estado_troquelado == "2"
            //     );
            //   case "ensamble":
            //     return orden.estado_ensamble == "1" || orden.estado_ensamble == "2";
            //   case "calidad":
            //     return orden.estado_calidad == "1" || orden.estado_calidad == "2";
            //   case "despacho":
            //     return orden.estado_despacho == "1" || orden.estado_despacho == "2";
            //   default:
            //     return true; // En caso de que no se seleccione ninguna actividad
            // }
        },

        VerTodo() {
            this.registroFiltro = {
                codigoRadicado: "",
                fecha: "",
                numeroOrden: "",
                actividad: "",
                sistema: "",
                id_obra: "",
            };
            // this.filtrarOrdenes();
            this.mostrarFiltros = false;
            this.sinResultadosBusqueda = false;
        },

        // El total es de todo lo que coincide con el filtro, no de la página:
        // lo suma el servidor con SUM(), porque la grilla ya no tiene el resto.
        calcularAreaTotal() {
            return this.formatear_numeros(this.areaTotal);
        },

        calcularCantidadTotal() {
            return this.formatear_numeros(this.cantidadTotal);
        },

        AbrirFiltros() {
            if (this.tipoVista === "detallado") {
                const el = document.getElementById("offcanvasFiltrosOrdenes");
                if (el) {
                    const offcanvas = new bootstrap.Offcanvas(el);
                    offcanvas.show();
                    this.$nextTick(() => {
                        const input = document.getElementById("txt_cod_rad_filtro");
                        if (input) input.focus();
                    });
                }
            } else {
                this.mostrarFiltros = !this.mostrarFiltros;
                if (this.mostrarFiltros) {
                    this.$nextTick(() => {
                        const input = document.getElementById("txt_cod_rad_filtro_agrupado");
                        if (input) input.focus();
                    });
                }
            }
        },

        CerrarOffcanvasFiltros() {
            const el = document.getElementById("offcanvasFiltrosOrdenes");
            if (el) {
                const inst = bootstrap.Offcanvas.getInstance(el);
                if (inst) inst.hide();
            }
        },

        LimpiarFiltros() {
            this.registroFiltro = {
                codigoRadicado: "",
                fecha: "",
                numeroOrden: "",
                actividad: "",
                sistema: "",
                id_obra: "todos",
                fechaActividad: "",
            };
            this.$nextTick(() => {
                if ($("#sel_obra_filtro").length && $.fn.select2) $("#sel_obra_filtro").val("todos").trigger("change");
                if ($("#sel_obra_filtro_agrupado").length && $.fn.select2) $("#sel_obra_filtro_agrupado").val("todos").trigger("change");
                if ($("#sel_actividad_filtro").length && $.fn.select2) $("#sel_actividad_filtro").val("todos").trigger("change");
                if ($("#sel_sistema_filtro").length && $.fn.select2) $("#sel_sistema_filtro").val("0").trigger("change");
                var elFecha = document.getElementById("fecha_filtro_ordenes");
                if (elFecha && elFecha._flatpickr) elFecha._flatpickr.clear();
                var elFechaAct = document.getElementById("fecha_filtro_ordenes_actividad");
                if (elFechaAct && elFechaAct._flatpickr) elFechaAct._flatpickr.clear();
            });
        },

        comandosTeclado(event) {
            // Verifica si se presionó Shift + F
            if (event.shiftKey && event.key.toLowerCase() == "f") {
                event.preventDefault(); // Evitar que la letra 'F' se escriba en el input
                this.AbrirFiltros();
            }
        },

        AbrirReportes(tipo) {
            this.isReporte = true;
            switch (tipo) {
                case "semanal":
                    this.tituloHeader = "Reporte semanal";
                    // El criterio (órdenes sin finalizar) lo aplica el servidor:
                    // la grilla ya no tiene el listado completo para filtrarlo.
                    this.soloPendientes = true;
                    this.reiniciarBusqueda();
                    break;
                default:
                    break;
            }
        },

        exportarOrdenesProduccionRadicados() {
            let fileName = "Ordenes_Produccion_Radicados";

            // Aplanar el array de this.ordenesProduccion para consolidar todas las órdenes
            const todasLasOrdenes = this.radicadosLineasProducion.flatMap(
                (pagina) => pagina
            ); // Aplanar las páginas

            // Filtrar los datos para incluir solo las columnas necesarias
            const datosFiltrados = todasLasOrdenes.map((item) => ({
                "RAD.": item.consecutivo_radicado,
                "NO.ESTRUC.": item.numero_estructura,
                "NO.OP": item.orden_produccion,
                "NOMBRE OBRA": item.nombre_obra,
                CIUDAD: item.nombre_municipio,
                // "ACTIVIDAD": item.area,
                DESCRIPCIÓN: item.descripcion,
                COLOR: item.color_aluminio,
                "CANT.": item.cantidad_estructuras,
                SISTEMA: item.sistema_produccion,
                ANCHO: item.largo,
                ALTO: item.alto,
                "AREA UNIT": item.area,
                "AREA TOTAL": item.area * item.cantidad_estructuras,
                LINEA: item.linea_produccion,
                "FECHA INICIO PLANTA": item.fecha_ok_ingenieria,
                // "FECHA FIN PINTURA": item.,
                // "CANT PINTURA": ,
                "FECHA INICIO CORTE": 0,
                "FECHA FIN CORTE": 0,
                CORTES: 0,
                "NUM PERFILES": 0,
                CORTADOR: 0,
                "FECHA INICIO TROQUELADO": 0,
                "FECHA FIN TROQUELADO": 0,
                PIEZAS: 0,
                "FECHA INICIO ENSAMBLE": 0,
                "FECHA FIN ENSAMBLE": 0,
                ENSAMBLADOR: 0,
            }));

            // Crear un libro de trabajo
            const workbook = XLSX.utils.book_new();

            // Convertir los datos filtrados a una hoja de cálculo
            const worksheet = XLSX.utils.json_to_sheet(datosFiltrados);

            // Agregar la hoja al libro de trabajo
            XLSX.utils.book_append_sheet(
                workbook,
                worksheet,
                "Ordenes Producción"
            );

            // Descargar el archivo Excel
            XLSX.writeFile(workbook, `${fileName}.xlsx`);
        },
        MostrarReporteSemanal() {
            this.mostrarComponenteSemanal = true;
            this.$nextTick(() => {
                this.$refs.compReporteSemanal.GenerarReporteSemanalOpe();
                $("#offcanvasReporteSemanal").offcanvas("show");
            });
        },
        exportarReporteSemanalOpe() {
            this.$refs.compReporteSemanal.exportarReporteSemanalOpe();
        },
        FiltrarOrdenesXActividad(ids_ordenes, id_obra, id_sistema_produccion, id_radicado) {
            this.ordenesProduccion = [];
            
            // Preparar los datos para enviar al backend
            const datosFiltro = {
                ids_ordenes: ids_ordenes || [],
                id_obra: id_obra,
                id_sistema_produccion: id_sistema_produccion,
                id_radicado: id_radicado
            };

            // Hacer la consulta directamente a la base de datos
            vue_global.ajax_peticion("FiltrarOrdenesXActividad", datosFiltro, [
                (respuesta) => {
                    if (respuesta.Tipo === "success") {
                        this.ordenesProduccion = respuesta.base_ordenes_produccion || [];
                        this.paginacionEnServidor = false;

                        // Calcular la cantidad total de órdenes
                        this.cantidarOrdenesProduccion = this.ordenesProduccion.length;
                        
                        // Paginación de this.ordenesProduccion
                        this.ordenesProduccion = this.chunkArray(
                            this.ordenesProduccion,
                            this.limit
                        );
                        this.totalPaginas = this.ordenesProduccion.length;
                        this.paginaActual = 0;

                        // Ocultar el offcanvas con jQuery
                        $("#offcanvasReporteSemanal").offcanvas("hide");
                    }
                },
            ]);
        },
        // Con paginación en servidor la grilla solo tiene la página visible: el
        // Excel lo arma el servidor en una sola consulta con los mismos criterios
        // de la búsqueda. El reporte semanal ya trae todo y se exporta de memoria.
        ExportarOrdenesProduccion() {
            if (!this.paginacionEnServidor) {
                this.generarExcelOrdenesProduccion(
                    this.ordenesProduccion.flat()
                );
                return;
            }

            vue_global.ajax_peticion_exportar(
                "ExportarOrdenesProduccion",
                this.criteriosBusqueda,
                [() => {}],
                "Reporte_base_ordenes.xlsx"
            );
        },

        generarExcelOrdenesProduccion(todasLasOrdenes) {
            const fileName = `Reporte_base_ordenes.xlsx`;

            // Crear un libro de trabajo y una hoja de cálculo
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Reporte Base Ordenes");

            // Encabezado del reporte
            const encabezado = [
                { header: "CÓDIGO OBRA", key: "codigo_obra", width: 20 },
                { header: "NOMBRE OBRA", key: "nombre_obra", width: 30 },
                { header: "EST.", key: "numero_estructura", width: 10 },
                { header: "N. OP", key: "codigo_radicado", width: 15 },
                { header: "FECHA ELAB", key: "fecha_elaboracion", width: 20 },
                { header: "DÍAS", key: "dias", width: 10 },
                { header: "CIUDAD", key: "nombre_municipio", width: 20 },
                { header: "SISTEMA", key: "sistema_produccion", width: 20 },
                { header: "COLOR", key: "color_aluminio", width: 20 },
                { header: "DESCRIPCIÓN", key: "descripcion", width: 30 },
                { header: "REMISIÓN", key: "remision", width: 20 },
                { header: "CANT.", key: "cantidad", width: 20 },
                { header: "LARGO", key: "largo", width: 20 },
                { header: "ALTO", key: "alto", width: 20 },
                { header: "UNIT.", key: "unidad", width: 20 },
                { header: "TOTAL", key: "total", width: 20 },
                { header: "LÍNEA", key: "linea", width: 20 },
                { header: "CORTADOR/ES", key: "cortador", width: 20 },
                { header: "ENSAMBLADOR/ES", key: "ensamblador", width: 20 },
                { header: "ACTIVIDAD", key: "actividad", width: 20 },
            ];

            // Agregar encabezados a la hoja de cálculo
            worksheet.columns = encabezado;

            // Estilo del encabezado (color de fondo y centrado)
            worksheet.getRow(1).eachCell((cell) => {
                cell.font = { bold: true, color: { argb: "FFFFFF" } }; // Texto en negrita y blanco
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "4F81BD" },
                }; // Color de fondo azul
                cell.alignment = { horizontal: "center", vertical: "middle" }; // Centrado
            });

            // Insertar los datos de las órdenes de producción
            const ordenes = todasLasOrdenes.map((orden) => {
                const dias = orden.fecha_despacho
                    ? this.calcularCantidadDias(
                          orden.fecha_ok_ingenieria,
                          orden.fecha_despacho
                      )
                    : this.calcularCantidadDias(
                          orden.fecha_ok_ingenieria,
                          null
                      );

                const color_aluminio = orden.color_aluminio
                    ? orden.color_aluminio
                    : orden.color_aluminio_import
                    ? orden.color_aluminio_import
                    : "SIN DEFINIR";

                // const remision = orden.all_remisiones ? orden.all_remisiones.join(', ') : 'SIN DEFINIR';
                const remision =
                    Array.isArray(orden.all_remisiones) &&
                    orden.all_remisiones.length > 0
                        ? orden.all_remisiones.join(", ")
                        : "SIN DEFINIR";

                const cortadores =
                    orden.cortadores && orden.cortadores.length > 0
                        ? orden.cortadores
                              .map((cortador) => cortador.name)
                              .join(", ")
                        : "SIN DEFINIR";

                const ensambladores =
                    orden.ensambladores && orden.ensambladores.length > 0
                        ? orden.ensambladores
                              .map((ensamblador) => ensamblador.name)
                              .join(", ")
                        : "SIN DEFINIR";

                const actividad = this.determinarActividad(orden);

                return {
                    codigo_obra: orden.consecutivo_radicado || "",
                    nombre_obra: (orden.nombre_obra || "").toUpperCase(),
                    numero_estructura: this.completarConCeros(
                        orden.numero_estructura
                    ),
                    codigo_radicado: orden.orden_produccion || "",
                    fecha_elaboracion: orden.fecha_ok_ingenieria || "",
                    dias: dias,
                    nombre_municipio: (
                        orden.nombre_municipio || ""
                    ).toUpperCase(),
                    sistema_produccion: (
                        orden.sistema_produccion || ""
                    ).toUpperCase(),
                    color_aluminio: color_aluminio.toUpperCase(),
                    descripcion: (orden.descripcion || "").toUpperCase(),
                    remision: remision.toUpperCase(),
                    cantidad: (orden.cantidad_estructuras || "")
                        .toString()
                        .toUpperCase(),
                    largo: orden.largo || "",
                    alto: orden.alto || "",
                    unidad: this.calcularArea(
                        "unitario",
                        orden.largo,
                        orden.alto,
                        1
                    ),
                    total: this.calcularArea(
                        "total",
                        orden.largo,
                        orden.alto,
                        orden.cantidad_estructuras
                    ),
                    linea: (orden.linea_produccion || "").toUpperCase(),
                    cortador: cortadores.toUpperCase(),
                    ensamblador: ensambladores.toUpperCase(),
                    actividad: actividad.toUpperCase(),
                };
            });

            // Agregar las filas de datos
            const dataRows = worksheet.addRows(ordenes);

            // Centrando contenido en las columnas especificadas
            const centeredKeys = [
                "codigo_obra",
                "numero_estructura",
                "codigo_radicado",
                "fecha_elaboracion",
                "dias",
                "sistema_produccion",
                "remision",
                "cantidad",
                "largo",
                "alto",
                "unidad",
                "total",
                "linea",
                "actividad",
            ];
            dataRows.forEach((row) => {
                centeredKeys.forEach((key) => {
                    row.getCell(key).alignment = {
                        horizontal: "center",
                        vertical: "middle",
                    };
                });
            });

            // Ajustar el ancho de las columnas al contenido
            worksheet.columns.forEach((column) => {
                let maxWidth = 10; // Ancho mínimo
                column.eachCell({ includeEmpty: true }, (cell) => {
                    const cellValue = cell.value
                        ? cell.value.toString().length
                        : 0;
                    if (cellValue > maxWidth) {
                        maxWidth = cellValue;
                    }
                });
                // Para la columna 'NOMBRE OBRA', añadir un margen mayor
                if (column.key == "nombre_obra") {
                    column.width = maxWidth + 5; // Añade un margen adicional de 5
                } else {
                    column.width = maxWidth + 2; // Añade un margen general
                }
            });

            // Calcular los totales
            const totalCantidad = this.calcularCantidadTotal();
            const totalArea = this.calcularAreaTotal();

            // Agregar una fila con los totales
            const totalRow = worksheet.addRow({
                codigo_obra: "",
                nombre_obra: "",
                numero_estructura: "",
                codigo_radicado: "",
                fecha_elaboracion: "",
                dias: "",
                nombre_municipio: "",
                sistema_produccion: "",
                color_aluminio: "",
                descripcion: "",
                remision: "",
                cantidad: `Total: ${totalCantidad}`,
                largo: "",
                alto: "",
                unidad: "",
                total: `Total: ${totalArea}`,
                linea: "",
                cortador: "",
                ensamblador: "",
                actividad: "",
            });

            // Estilo de la fila de totales
            totalRow.eachCell((cell) => {
                cell.font = { bold: true, color: { argb: "FFFFFF" } }; // Texto en negrita y blanco
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "4F81BD" },
                }; // Color de fondo azul
                cell.alignment = { horizontal: "center", vertical: "middle" }; // Centrado
            });
            // Ajustar el ancho de las columnas "CANT." y "TOTAL" al contenido de los totales
            const cantidadText = `Total: ${totalCantidad}`;
            const totalText = `Total: ${totalArea}`;
            worksheet.getColumn("cantidad").width = cantidadText.length + 2; // Ajuste dinámico con un pequeño margen
            worksheet.getColumn("total").width = totalText.length + 2; // Ajuste dinámico con un pequeño margen
            // Crear el archivo Excel
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const url = URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = fileName;
                a.click();
                URL.revokeObjectURL(url);
            });
        },

        // La misma actividad que muestra la grilla. Antes se deducía de los
        // estados de producción y las órdenes de Material, Vidrio, Inox,
        // Despachado, etc. salían como "Sin definir" o en otra etapa.
        determinarActividad(orden) {
            if (orden.actividad === null || orden.actividad === undefined) {
                return "Sin definir";
            }
            return (
                this.ObtenerActividadGeneral(String(orden.actividad)) ||
                "Sin definir"
            );
        },
        ObtenerInformacionPorLineaProduccion() {
            vue_global.ajax_peticion(
                "ObtenerInformacionPorLineaProduccion",
                null,
                [
                    (respuesta) => {
                        // Suponiendo que `respuesta.totalPorLineasProduccion` es tu array original:
                        this.totalPorLineasProduccion =
                            respuesta.totalPorLineasProduccion
                                .map((item) => ({
                                    ...item, // Copiar las propiedades existentes
                                    nombre: `Línea ${item.linea.replace(
                                        "L",
                                        ""
                                    )}`, // Agregar el campo "nombre"
                                }))
                                .sort((a, b) => {
                                    // Ordenar según el número después de la "L" en el campo "linea"
                                    const numA = parseInt(
                                        a.linea.replace("L", ""),
                                        10
                                    );
                                    const numB = parseInt(
                                        b.linea.replace("L", ""),
                                        10
                                    );
                                    return numA - numB;
                                });

                        // Almacenar los valores de total_area y total_cant en las variables respectivas
                        this.totalAreaPorLineasProduccion =
                            this.totalPorLineasProduccion.reduce(
                                (acc, item) =>
                                    acc + (parseFloat(item.total_area) || 0),
                                0
                            );
                        this.totalCantidadPorLineasProduccion =
                            this.totalPorLineasProduccion.reduce(
                                (acc, item) =>
                                    acc + (parseFloat(item.total_cant) || 0),
                                0
                            );
                        //mostrar este offcanvans offcanvasReporteLineasProduccion
                        $("#offcanvasReporteLineasProduccion").offcanvas(
                            "show"
                        );
                    },
                ]
            );
        },
        ExportarReporteLineasProduccion() {
            const fileName = `Reporte_lineas_produccion.xlsx`;
            const data = this.totalPorLineasProduccion;

            // Crear un libro de trabajo y una hoja de cálculo
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet(
                "Reporte Lineas Producción"
            );

            // Encabezado del reporte
            const encabezado = [
                { header: "LÍNEA", key: "nombre", width: 20 },
                { header: "ÁREA TOTAL", key: "total_area", width: 20 },
                { header: "CANTIDAD TOTAL", key: "total_cant", width: 20 },
            ];

            // Agregar encabezados a la hoja de cálculo
            worksheet.columns = encabezado;

            // Estilo del encabezado (color de fondo y centrado)
            worksheet.getRow(1).eachCell((cell) => {
                cell.font = { bold: true, color: { argb: "FFFFFF" } }; // Texto en negrita y blanco
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "4F81BD" },
                }; // Color de fondo azul
                cell.alignment = { horizontal: "center", vertical: "middle" }; // Centrado
            });

            // Insertar los datos de las líneas de producción con formateo
            const lineas = data.map((linea) => {
                return {
                    nombre: linea.nombre,
                    total_area: this.formatear_numeros(linea.total_area), // Formatear total_area
                    total_cant: this.formatear_numeros(linea.total_cant), // Formatear total_cant
                };
            });

            // Agregar las filas de datos
            const dataRows = worksheet.addRows(lineas);

            // Centrando contenido en las columnas especificadas
            const centeredKeys = ["nombre", "total_area", "total_cant"];
            dataRows.forEach((row) => {
                centeredKeys.forEach((key) => {
                    row.getCell(key).alignment = {
                        horizontal: "center",
                        vertical: "middle",
                    };
                });
            });

            // Ajustar el ancho de las columnas al contenido
            worksheet.columns.forEach((column) => {
                let maxWidth = 10; // Ancho mínimo
                column.eachCell({ includeEmpty: true }, (cell) => {
                    const cellValue = cell.value
                        ? cell.value.toString().length
                        : 0;
                    if (cellValue > maxWidth) {
                        maxWidth = cellValue;
                    }
                });
                column.width = maxWidth + 2; // Añade un margen general
            });

            // Formatear los totales usando la función 'formatear_numeros'
            const totalAreaFormateado = this.formatear_numeros(
                this.totalAreaPorLineasProduccion
            );
            const totalCantFormateado = this.formatear_numeros(
                this.totalCantidadPorLineasProduccion
            );

            // Agregar fila de totales
            const totalRow = worksheet.addRow({
                nombre: "TOTAL",
                total_area: totalAreaFormateado,
                total_cant: totalCantFormateado,
            });

            // Estilo de la fila de totales (mismo color de fondo que el encabezado)
            totalRow.eachCell((cell) => {
                cell.font = { bold: true, color: { argb: "FFFFFF" } }; // Texto en negrita y blanco
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "4F81BD" },
                }; // Color de fondo azul
                cell.alignment = { horizontal: "center", vertical: "middle" }; // Centrado
            });

            // Crear el archivo Excel
            workbook.xlsx.writeBuffer().then((buffer) => {
                // Crear una copia del buffer del archivo para no afectar el original
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const url = URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = fileName;
                a.click();
                URL.revokeObjectURL(url);
            });
        },
        formatearNumero(numero) {
            // Redondear el número primero
            numero = Math.round(numero); // Redondeamos el número al entero más cercano
            return vue_global.FormatearNumeroMostrar(numero);
        },
        InicializarComponentes() {
            this.mostrarComponentes = false;
            this.$nextTick(() => {
                this.mostrarComponentes = true;
            });
        },
        AbrirModalImportarPlanillaProduccion() {
            $("#modal_importar_planilla_produccion").modal("show");
            $("#file_archivo").val("");
        },
        showLoading(title) {
            Swal.fire({
                title: title,
                text: "Por favor, espere...",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });
        },
        hideLoading() {
            Swal.close();
        },
        ImportarPlanillaProduccion() {
            const inputFile = document.getElementById("file_archivo"); //Tomamos el input y miramos si está vacio o no
            // Validar si el input tiene un archivo seleccionado
            if (!inputFile.files.length) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar un archivo antes de subir.",
                });
                return false; // Evitar que continúe si no hay archivo
            }
            this.datos_importados = [];
            this.showLoading("Importando");
            vue_global.ajax_archivo_peticion(
                "ImportarPlanillaProduccion",
                "file_archivo",
                null,
                [
                    (respuesta) => {
                        this.hideLoading();
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            $("#modal_importar_planilla_produccion").modal(
                                "hide"
                            );
                            this.datos_importados = respuesta.datos_importados;
                            $("#modal_datos_importados").modal("show");
                            this.$nextTick(() => {
                                this.datos_importados.sort((a, b) => {
                                    // Priorizar los elementos que tengan alguno de los campos con valor true
                                    const aPrioridad =
                                        a.no_encontro_radicado ||
                                        a.no_encontro_sistema ||
                                        a.radicado_ya_existe ||
                                        a.no_encontro_item_radicado ||
                                        a.orden_ya_existe ||
                                        a.orden_duplicada_excel ||
                                        a.campos_obligatorios_vacios;
                                    const bPrioridad =
                                        b.no_encontro_radicado ||
                                        b.no_encontro_sistema ||
                                        b.radicado_ya_existe ||
                                        b.no_encontro_item_radicado ||
                                        b.orden_ya_existe ||
                                        b.orden_duplicada_excel ||
                                        b.campos_obligatorios_vacios;
                                    // Si 'a' tiene más prioridad (true), se coloca antes que 'b'
                                    if (aPrioridad && !bPrioridad) return -1;
                                    if (!aPrioridad && bPrioridad) return 1;
                                    // Si ambos son iguales (true o false), mantener el orden actual
                                    return 0;
                                });
                                $(".select2ImportColor").select2({
                                    dropdownParent: $(
                                        "#modal_datos_importados"
                                    ),
                                });
                            });
                        }
                    },
                ],
                (error) => {
                    // La peticion fallo: cerrar el "Importando" y avisar al usuario.
                    this.hideLoading();
                    this.datos_importados = [];
                    Swal.fire({
                        icon: "error",
                        title: "Algo salió mal",
                        text: "Algo salió mal, contáctese con el administrador del sistema.",
                    });
                }
            );
        },
        recalcularOrdenesDuplicadasExcel() {
            const conteo = {};
            this.datos_importados.forEach((item) => {
                const orden = String(item.orden_produccion ?? "").trim();
                if (orden !== "") {
                    conteo[orden] = (conteo[orden] || 0) + 1;
                }
            });
            this.datos_importados.forEach((item) => {
                const orden = String(item.orden_produccion ?? "").trim();
                item.orden_duplicada_excel =
                    orden !== "" && (conteo[orden] || 0) > 1;
            });
        },
        EliminarDatoImportado(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta¡",
                    text: "¿Está seguro que desea eliminar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.datos_importados = this.datos_importados.filter(
                            (item) => item.id != id
                        );
                        this.recalcularOrdenesDuplicadasExcel();
                        Swal.fire(
                            "Éxito",
                            "el registro se a eliminado correctamente.",
                            "success"
                        );
                    }
                });
        },
        GuardarDatosImportados() {
            //necesito que verifique si hay datos importados
            if (this.datos_importados.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "No hay datos importados para guardar.",
                });
                return false;
            }
            this.recalcularOrdenesDuplicadasExcel();
            //necesito que verifique si aguno de los datos importados tiene alguna de estas variables true item.no_encontro_radicado || item.no_encontro_sistema || item.orden_ya_existe || item.orden_duplicada_excel || item.campos_obligatorios_vacios no lo deje seguir y retorne una alerta
            let error = false;
            this.datos_importados.forEach((item, index) => {
                if (
                    item.no_encontro_radicado ||
                    item.no_encontro_sistema ||
                    item.orden_ya_existe ||
                    item.orden_duplicada_excel ||
                    item.campos_obligatorios_vacios
                ) {
                    error = true;
                }
                let color = null; // Se mantiene null si no hay valores

                if (Array.isArray(item.colores) && item.colores.length == 1) {
                    // Si hay un solo color en la lista, se asigna el valor de color
                    color = item.colores[0]?.color || null; // Si el color no existe, se mantiene null
                } else if (item.colores.length == 0) {
                    // Si no hay colores en el array, obtener el valor del input
                    const selectedColor = document.getElementById(
                        "txt_color" + item.id
                    )?.value;
                    color = selectedColor || null; // Si no se selecciona un valor, se mantiene null
                } else {
                    // Si hay varios colores, obtener el valor del select
                    const selectedColor = document.getElementById(
                        "sel_color" + item.id
                    )?.value;
                    color = selectedColor || null; // Si no se selecciona un valor, se mantiene null
                }

                // Asignar el color al objeto
                item.color_aluminio = color;

                item.actividad = $("#sel_actividad" + item.id).val();
            });
            if (error) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "No se puede guardar los datos importados, verifique los registros.",
                });
                return false;
            }
            if (this.guardandoDatosImportador) {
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
                    title: "!Alerta¡",
                    text: "¿Está seguro que desea guardar los datos importados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.showLoading("Guardando");
                        this.guardandoDatosImportador = true;
                        const registro = {
                            datos_importados: this.datos_importados,
                        };
                        vue_global.ajax_archivo_peticion(
                            "GuardarDatosImportados",
                            "file_archivo",
                            registro,
                            [
                                (respuesta) => {
                                    this.hideLoading();
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.guardandoDatosImportador = false;
                                        $("#modal_datos_importados").modal(
                                            "hide"
                                        );
                                        this.ListarBaseOrdenesProduccionDetallado();
                                        this.ListarBaseOrdenesProduccionAgrupado();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarAlertaImportado(id, mostrarAlerta) {
            // this.datos_importados[index].mostrarAlerta = !mostrarAlerta;
            this.datos_importados.forEach((item) => {
                if (item.id == id) {
                    item.mostrarAlerta = !mostrarAlerta;
                }
            });
        },
        getActiveAlerts(item) {
            const alerts = [];

            if (item.orden_ya_existe) {
                alerts.push({ message: "La orden ya existe en Skala." });
            }
            if (item.orden_duplicada_excel) {
                alerts.push({
                    message: "La orden de producción está duplicada en el Excel.",
                });
            }
            if (item.no_encontro_radicado) {
                alerts.push({
                    message: "No se encontró el radicado en Skala.",
                });
            }
            if (item.no_encontro_sistema) {
                alerts.push({ message: "No se encontró el sistema en Skala." });
            }
            if (item.campos_obligatorios_vacios) {
                alerts.push({ message: "Campos obligatorios vacíos." });
            }
            if (item.no_encontro_item_radicado) {
                alerts.push({ message: "No se encontró el Tipo en Skala." });
            }

            return alerts;
        },
        getColumnClass(item) {
            const count = this.getActiveAlerts(item).length;
            if (count == 1) return 6;
            if (count == 2) return 6;
            if (count == 3) return 4;
            if (count == 4) return 3;
            return 2; // Si están todas (5 o más)
        },
        ObtenerActividadGeneral(actividad) {
            console.log(actividad);

            let actividadGeneral = "";
            switch (actividad) {
                case "1":
                    actividadGeneral = "Pintura";
                    break;
                case "2":
                    actividadGeneral = "Corte";
                    break;
                case "3":
                    actividadGeneral = "Troquelado";
                    break;
                case "4":
                    actividadGeneral = "Ensamble";
                    break;
                case "9":
                    actividadGeneral = "Calidad";
                    break;
                case "6":
                    actividadGeneral = "Despacho";
                    break;
                case "7":
                    actividadGeneral = "Silicona";
                    break;
                case "8":
                    actividadGeneral = "Vidrio";
                    break;
                case "10":
                    actividadGeneral = "Laminas";
                    break;
                case "11":
                    actividadGeneral = "Material";
                    break;
                case "12":
                    actividadGeneral = "Inox";
                    break;
                case "13":
                    actividadGeneral = "Despachado";
                    break;
                case "14":
                    actividadGeneral = "Contrato Externo";
                    break;
                case "15":
                    actividadGeneral = "Aluminio";
                    break;
                case "0":
                    actividadGeneral = "Anulado";
                    break;
                default:
                    console.log("no entro ninguno", actividad);

                    break;
            }
            console.log(actividadGeneral);

            return actividadGeneral;
        },
        puedeEditarOrden(orden) {
            if (!orden) return false;
            const permitidoPorRol =
                this.tipoUser == "admin" ||
                this.tipoUser == "asistenteproduccion" ||
                this.tipoUser == "liderproduccion";
            // Anulado (0) se edita para reactivar la orden; el backend valida a qué actividad puede volver.
            // En Troquelado, Ensamble, Silicona y Calidad solo se editan los datos o se anula.
            const actividadesPermitidas = ["0", "1", "2", "3", "4", "7", "8", "9", "10", "11", "12", "14", "15"];
            return permitidoPorRol && actividadesPermitidas.includes(String(orden.actividad));
        },
        // Actividad con la que la orden entró al modal; las opciones del select dependen de ella, no de la elegida
        actividadOriginalEdicion(orden) {
            if (!orden) return null;
            const snapshot = this.snapshotsEdicionOrdenPorId[orden.id];
            return Number(snapshot ? snapshot.actividad : orden.actividad);
        },
        // Páginas que están cargadas en memoria.
        //
        // ordenesProduccion está indexado por número de página y ahora solo tiene
        // llena la que se ve, así que recorrerlo por índice se topa con huecos.
        paginasCargadas() {
            return this.ordenesProduccion.filter((pagina) =>
                Array.isArray(pagina)
            );
        },

        obtenerOrdenPorId(id_orden) {
            const coincide = (o) =>
                o.id == id_orden || o.id_orden == id_orden;

            const paginas = this.paginasCargadas();
            for (let i = 0; i < paginas.length; i++) {
                const orden = paginas[i].find(coincide);
                if (orden) return orden;
            }

            // La orden puede haberse seleccionado en otra página: las acciones
            // masivas se lanzan desde cualquiera, y la selección guarda la orden
            // completa, no solo su id.
            return this.multiplesOrdenesSeleccionadas.find(coincide) || null;
        },
        normalizarOrdenParaEdicion(orden) {
            return {
                ...orden,
                actividad: String(orden.actividad ?? "1"),
                id_radicado: orden.id_radicado ?? "0",
                // id_municipio: orden.id_municipio ?? "0",
                id_sistema_produccion: orden.id_sistema_produccion ?? "",
                id_linea_produccion: orden.id_linea_produccion ?? "0",
                color_aluminio: orden.color_aluminio ?? "",
                cantidad_perfiles_unit: orden.cantidad_perfiles_unit ?? "",
                cantidad_perfiles_total:
                    orden.cantidad_perfiles_total ?? orden.cantidad_perfiles ?? "",
            };
        },
        InicializarEstadoTabsModalEdicion() {
            this.offsetTabsEdicionOrdenes = 0;
            this.tabsEdicionVisitados = {};
            this.tabsEdicionDirty = {};
            this.snapshotsEdicionOrdenPorId = {};
            (this.ordenesParaEdicionActividad || []).forEach((orden) => {
                this.$set(
                    this.snapshotsEdicionOrdenPorId,
                    orden.id,
                    this.clonarCamposComparacionEdicion(orden)
                );
            });
        },
        clonarCamposComparacionEdicion(orden) {
            if (!orden) return {};
            const str = (v) =>
                v === undefined || v === null ? "" : String(v).trim();
            const numStr = (v) => {
                if (v === "" || v === undefined || v === null) return "";
                const n = Number(
                    String(v).replace(/\./g, "").replace(/,/g, ".")
                );
                return Number.isFinite(n) ? String(n) : String(v).trim();
            };
            const areaVal =
                orden.area === null ||
                orden.area === undefined ||
                orden.area === ""
                    ? ""
                    : String(Number(orden.area));
            return {
                actividad: str(orden.actividad),
                id_radicado: str(orden.id_radicado),
                // id_municipio: str(orden.id_municipio),
                id_sistema_produccion: str(orden.id_sistema_produccion),
                id_linea_produccion: str(orden.id_linea_produccion),
                color_aluminio: str(orden.color_aluminio),
                numero_estructura: str(orden.numero_estructura),
                orden_produccion: str(orden.orden_produccion),
                cantidad_estructuras: numStr(orden.cantidad_estructuras),
                cantidad_perfiles_unit: numStr(orden.cantidad_perfiles_unit),
                cantidad_perfiles_total: numStr(orden.cantidad_perfiles_total),
                largo: numStr(orden.largo),
                alto: numStr(orden.alto),
                descripcion: str(orden.descripcion),
                // area: areaVal,
            };
        },
        camposEdicionIguales(a, b) {
            const keys = Object.keys(a);
            for (let i = 0; i < keys.length; i++) {
                const k = keys[i];
                if (a[k] !== b[k]) return false;
            }
            return true;
        },
        EvaluarDirtyOrdenEdicionId(id) {
            if (!id || !this.snapshotsEdicionOrdenPorId[id]) return;
            const orden = this.ordenesParaEdicionActividad.find((o) => o.id == id);
            if (!orden) return;
            const snap = this.snapshotsEdicionOrdenPorId[id];
            const cur = this.clonarCamposComparacionEdicion(orden);
            const dirty = !this.camposEdicionIguales(snap, cur);
            this.$set(this.tabsEdicionDirty, id, dirty);
        },
        EvaluarDirtyOrdenEdicionActiva() {
            const orden = this.ordenEdicionActiva;
            if (!orden) return;
            this.EvaluarDirtyOrdenEdicionId(orden.id);
        },
        claseTarjetaTabEdicion(orden, indexGlobal) {
            const id = orden.id;
            const active = this.indiceOrdenEdicionActiva === indexGlobal;
            const dirty = this.tabsEdicionDirty[id] === true;
            const visited = this.tabsEdicionVisitados[id] === true;
            let base = "bg-white text-body border-light";
            if (dirty) {
                base = "bg-warning bg-opacity-25 text-dark border-warning";
            } else if (visited) {
                base = "bg-light text-body border-light";
            }
            if (active) {
                return "bg-soft-info text-body border-info border-2 fw-semibold";
            }
            return base;
        },
        /**
         * direccion: -1 / +1. Desplaza la ventana de pestañas de a una OP por clic
         * (siguen viéndose hasta tamanoPaginaTabsEdicion a la vez).
         */
        DesplazarTabsEdicionOrdenes(direccion) {
            const pag = this.tamanoPaginaTabsEdicion || 5;
            const n = this.ordenesParaEdicionActividad.length;
            if (n <= pag) return;
            const maxOff = Math.max(0, n - pag);
            const paso = direccion > 0 ? 1 : -1;
            this.offsetTabsEdicionOrdenes = Math.min(
                maxOff,
                Math.max(0, this.offsetTabsEdicionOrdenes + paso)
            );
        },
        AjustarOffsetTabsEdicionParaIndice(index) {
            const pag = this.tamanoPaginaTabsEdicion || 5;
            const n = this.ordenesParaEdicionActividad.length;
            if (n <= pag) {
                this.offsetTabsEdicionOrdenes = 0;
                return;
            }
            if (index < this.offsetTabsEdicionOrdenes) {
                this.offsetTabsEdicionOrdenes = index;
            } else if (index >= this.offsetTabsEdicionOrdenes + pag) {
                this.offsetTabsEdicionOrdenes = Math.max(0, index - (pag - 1));
            }
        },
        abrirModalEdicionOrdenes() {
            this.$nextTick(() => {
                const modalElement = document.getElementById(
                    "modal-edicion-ordenes-fullscreen"
                );
                if (!modalElement) return;
                if (!this.modalEdicionOrdenesInstance) {
                    this.modalEdicionOrdenesInstance = new bootstrap.Modal(
                        modalElement
                    );
                }
                this.modalEdicionOrdenesInstance.show();
                const primera = this.ordenEdicionActiva;
                if (primera) {
                    this.$set(this.tabsEdicionVisitados, primera.id, true);
                }
                this.AjustarOffsetTabsEdicionParaIndice(
                    this.indiceOrdenEdicionActiva
                );
                this.inicializarSelect2ModalEdicion();
                this.$nextTick(() => {
                    this.sincronizarInputsMilesModalEdicion();
                    this.enlazarInputsMilesModalEdicion();
                    this.EvaluarDirtyOrdenEdicionActiva();
                });
            });
        },
        sincronizarInputsMilesModalEdicion() {
            this.$nextTick(() => {
                const orden = this.ordenEdicionActiva;
                if (!orden) return;
                this.sincronizandoInputsMilesEdicion = true;
                try {
                    const selector =
                        "#modal-edicion-ordenes-fullscreen .formato-miles-edicion-op";
                    vue_global.numeralFormatting(selector);

                    const asignar = (prefijoId, campo) => {
                        const el = document.getElementById(
                            `${prefijoId}_${orden.id}`
                        );
                        if (!el) return;
                        const raw = String(orden[campo] ?? "");
                        if (
                            el.cleave &&
                            typeof el.cleave.setRawValue === "function"
                        ) {
                            el.cleave.setRawValue(raw);
                        } else {
                            $(el).val(raw);
                        }
                    };
                    asignar("txt_cantidad_estructuras", "cantidad_estructuras");
                    asignar("txt_largo", "largo");
                    asignar("txt_alto", "alto");
                    this.actualizarAreaDesdeLargoAlto(orden);
                } finally {
                    this.sincronizandoInputsMilesEdicion = false;
                }
                this.EvaluarDirtyOrdenEdicionActiva();
            });
        },
        /** Área unitaria (m²): largo * alto / 1_000_000 (mismo criterio que en importación PHP). */
        actualizarAreaDesdeLargoAlto(orden) {
            if (!orden) return;
            const parseDim = (v) => {
                const n = parseFloat(String(v ?? "").replace(",", "."));
                return Number.isFinite(n) ? n : NaN;
            };
            const largo = parseDim(orden.largo);
            const alto = parseDim(orden.alto);
            if (Number.isFinite(largo) && Number.isFinite(alto)) {
                orden.area = (largo * alto) / 1000000;
            } else {
                orden.area = null;
            }
        },
        enlazarInputsMilesModalEdicion() {
            const modal = $("#modal-edicion-ordenes-fullscreen");
            modal
                .off("input.edicionOpMiles", ".formato-miles-edicion-op")
                .on("input.edicionOpMiles", ".formato-miles-edicion-op", (e) => {
                    const orden = this.ordenEdicionActiva;
                    if (!orden) return;
                    const el = e.target;
                    if (!el.id || !el.id.endsWith("_" + orden.id)) return;
                    const cleave = el.cleave;
                    let raw = "";
                    if (cleave && typeof cleave.getRawValue === "function") {
                        raw = String(cleave.getRawValue() ?? "");
                    } else {
                        raw = String($(el).val() ?? "")
                            .replace(/\./g, "")
                            .replace(/,/g, ".");
                    }
                    if (el.id.startsWith("txt_cantidad_estructuras_")) {
                        orden.cantidad_estructuras =
                            raw === "" ? "" : Number(raw);
                    } else if (el.id.startsWith("txt_largo_")) {
                        orden.largo = raw;
                        this.actualizarAreaDesdeLargoAlto(orden);
                    } else if (el.id.startsWith("txt_alto_")) {
                        orden.alto = raw;
                        this.actualizarAreaDesdeLargoAlto(orden);
                    }
                    if (!this.sincronizandoInputsMilesEdicion) {
                        this.EvaluarDirtyOrdenEdicionActiva();
                    }
                });
        },
        desenlazarInputsMilesModalEdicion() {
            $("#modal-edicion-ordenes-fullscreen").off(
                "input.edicionOpMiles",
                ".formato-miles-edicion-op"
            );
        },
        inicializarSelect2ModalEdicion() {
            this.$nextTick(() => {
                const modal = $("#modal-edicion-ordenes-fullscreen");
                const selects = modal.find(".selectEdicionOrden");
                selects.each(function () {
                    if ($(this).hasClass("select2-hidden-accessible")) {
                        $(this).select2("destroy");
                    }
                });
                selects.select2({
                    dropdownParent: modal,
                    width: "100%",
                });
                $("#sel_edicion_radicado")
                    .off("change.edicionOrdenes")
                    .on("change.edicionOrdenes", () => {
                        if (!this.ordenEdicionActiva) return;
                        if (this.sincronizandoSelectsEdicion) return;
                        this.ordenEdicionActiva.id_radicado =
                            $("#sel_edicion_radicado").val() || "0";
                        this.EvaluarDirtyOrdenEdicionActiva();
                    });
                // $("#sel_edicion_municipio")
                //     .off("change.edicionOrdenes")
                //     .on("change.edicionOrdenes", () => {
                //         if (!this.ordenEdicionActiva) return;
                //         if (this.sincronizandoSelectsEdicion) return;
                //         // this.ordenEdicionActiva.id_municipio =
                //         //     $("#sel_edicion_municipio").val() || "0";
                //         this.EvaluarDirtyOrdenEdicionActiva();
                    // });
                $("#sel_edicion_sistema")
                    .off("change.edicionOrdenes")
                    .on("change.edicionOrdenes", () => {
                        if (!this.ordenEdicionActiva) return;
                        if (this.sincronizandoSelectsEdicion) return;
                        this.ordenEdicionActiva.id_sistema_produccion =
                            $("#sel_edicion_sistema").val() || "";
                        this.EvaluarDirtyOrdenEdicionActiva();
                    });
                $("#sel_edicion_linea")
                    .off("change.edicionOrdenes")
                    .on("change.edicionOrdenes", () => {
                        if (!this.ordenEdicionActiva) return;
                        if (this.sincronizandoSelectsEdicion) return;
                        this.ordenEdicionActiva.id_linea_produccion =
                            $("#sel_edicion_linea").val() || "0";
                        this.EvaluarDirtyOrdenEdicionActiva();
                    });
                $("#sel_edicion_actividad")
                    .off("change.edicionOrdenes")
                    .on("change.edicionOrdenes", () => {
                        if (!this.ordenEdicionActiva) return;
                        if (this.sincronizandoSelectsEdicion) return;
                        this.ordenEdicionActiva.actividad =
                            $("#sel_edicion_actividad").val() || "0";
                        this.EvaluarDirtyOrdenEdicionActiva();
                    });
                this.sincronizarValoresSelectModalEdicion();
            });
        },
        sincronizarValoresSelectModalEdicion() {
            this.$nextTick(() => {
                if (!this.ordenEdicionActiva) return;
                this.sincronizandoSelectsEdicion = true;
                try {
                    $("#sel_edicion_radicado")
                        .val(String(this.ordenEdicionActiva.id_radicado ?? "0"))
                        .trigger("change.select2");
                    // $("#sel_edicion_municipio")
                    //     .val(String(this.ordenEdicionActiva.id_municipio ?? "0"))
                    //     .trigger("change.select2");
                    $("#sel_edicion_sistema")
                        .val(
                            String(
                                this.ordenEdicionActiva.id_sistema_produccion ?? ""
                            )
                        )
                        .trigger("change.select2");
                    $("#sel_edicion_linea")
                        .val(
                            String(
                                this.ordenEdicionActiva.id_linea_produccion ?? "0"
                            )
                        )
                        .trigger("change.select2");
                    $("#sel_edicion_actividad")
                        .val(String(this.ordenEdicionActiva.actividad ?? "0"))
                        .trigger("change.select2");
                } finally {
                    this.sincronizandoSelectsEdicion = false;
                }
                this.EvaluarDirtyOrdenEdicionActiva();
            });
        },
        SeleccionarOrdenEdicion(index) {
            this.AjustarOffsetTabsEdicionParaIndice(index);
            this.indiceOrdenEdicionActiva = index;
            const orden = this.ordenesParaEdicionActividad[index];
            if (orden) {
                this.$set(this.tabsEdicionVisitados, orden.id, true);
            }
        },
        destruirSelect2ModalEdicion() {
            const modal = $("#modal-edicion-ordenes-fullscreen");
            modal.find(".selectEdicionOrden").each(function () {
                if ($(this).hasClass("select2-hidden-accessible")) {
                    $(this).select2("destroy");
                }
            });
            $("#sel_edicion_radicado").off("change.edicionOrdenes");
            $("#sel_edicion_municipio").off("change.edicionOrdenes");
            $("#sel_edicion_sistema").off("change.edicionOrdenes");
            $("#sel_edicion_linea").off("change.edicionOrdenes");
            $("#sel_edicion_actividad").off("change.edicionOrdenes");
        },
        HabilitarCambiarActividad(id_orden) {
            const ordenClic = this.obtenerOrdenPorId(id_orden);
            if (!this.puedeEditarOrden(ordenClic)) {
                Swal.fire({
                    icon: "warning",
                    title: "Orden no editable",
                    text: "La orden seleccionada no puede editarse.",
                });
                return;
            }

            const ordenesSeleccionadas = this.multiplesOrdenesSeleccionadas || [];
            const hayOrdenNoEditableSeleccionada = ordenesSeleccionadas.some(
                (orden) => !this.puedeEditarOrden(orden)
            );

            if (hayOrdenNoEditableSeleccionada) {
                Swal.fire({
                    icon: "warning",
                    title: "Seleccion invalida",
                    text: "Hay ordenes seleccionadas que no se pueden editar. Deseleccionalas para continuar.",
                });
                return;
            }

            let ordenesElegibles = (this.multiplesOrdenesSeleccionadas || []).filter(
                (orden) => this.puedeEditarOrden(orden)
            );

            if (!ordenesElegibles.some((orden) => orden.id == ordenClic.id)) {
                ordenesElegibles.unshift(ordenClic);
            }

            const idsUnicos = new Set();
            this.ordenesParaEdicionActividad = ordenesElegibles
                .filter((orden) => {
                    if (idsUnicos.has(orden.id)) return false;
                    idsUnicos.add(orden.id);
                    return true;
                })
                .map((orden) => this.normalizarOrdenParaEdicion(orden));
            this.indiceOrdenEdicionActiva = 0;
            this.InicializarEstadoTabsModalEdicion();

            this.abrirModalEdicionOrdenes();
        },
        CerrarModalEdicionOrdenes() {
            this.desenlazarInputsMilesModalEdicion();
            this.destruirSelect2ModalEdicion();
            if (this.modalEdicionOrdenesInstance) {
                this.modalEdicionOrdenesInstance.hide();
            } else {
                const modalElement = document.getElementById(
                    "modal-edicion-ordenes-fullscreen"
                );
                if (modalElement) {
                    const instance = bootstrap.Modal.getInstance(modalElement);
                    if (instance) instance.hide();
                }
            }
            this.ordenesParaEdicionActividad = [];
            this.indiceOrdenEdicionActiva = 0;
            this.offsetTabsEdicionOrdenes = 0;
            this.tabsEdicionVisitados = {};
            this.tabsEdicionDirty = {};
            this.snapshotsEdicionOrdenPorId = {};
        },
        CancelarCambioActividad() {
            this.CerrarModalEdicionOrdenes();
        },
        construirRegistroEdicionOrden(orden) {
            return {
                id_orden: orden.id,
                actividad: orden.actividad,
                sistema: orden.id_sistema_produccion,
                id_radicado: orden.id_radicado,
                // id_municipio: orden.id_municipio,
                id_linea_produccion: orden.id_linea_produccion,
                color_aluminio: orden.color_aluminio_import,
                numero_estructura: orden.numero_estructura,
                orden_produccion: orden.orden_produccion,
                cantidad_estructuras: orden.cantidad_estructuras,
                cantidad_perfiles_unit: orden.cantidad_perfiles_unit,
                cantidad_perfiles_total: orden.cantidad_perfiles_total,
                largo: orden.largo,
                alto: orden.alto,
                area: orden.area,
                descripcion: orden.descripcion,
            };
        },
        actualizarOrdenLocalDespuesEdicion(op) {
            const sistemaEncontrado = this.produccion_sistemas.find(
                (sistemaItem) => sistemaItem.id == op.id_sistema_produccion
            );
            const nombreSistema = sistemaEncontrado?.descripcion ?? op.sistema_produccion;

            // Se refresca también la selección: una orden editada desde otra
            // página no está en la grilla, pero sí en el conjunto seleccionado.
            const listas = this.paginasCargadas().concat([
                this.multiplesOrdenesSeleccionadas,
            ]);

            listas.forEach((lista) => {
                lista.forEach((orden) => {
                    if (orden.id == op.id || orden.id_orden == op.id) {
                        orden.actividad = op.actividad;
                        orden.id_radicado = op.id_radicado;
                        // orden.id_municipio = op.id_municipio;
                        orden.id_sistema_produccion = op.id_sistema_produccion;
                        orden.id_linea_produccion = op.id_linea_produccion;
                        orden.color_aluminio = op.color_aluminio_import;
                        orden.numero_estructura = op.numero_estructura;
                        orden.orden_produccion = op.orden_produccion;
                        orden.cantidad_estructuras = op.cantidad_estructuras;
                        orden.cantidad_perfiles_unit = op.cantidad_perfiles_unit;
                        orden.cantidad_perfiles_total = op.cantidad_perfiles_total;
                        orden.cantidad_perfiles = op.cantidad_perfiles_total;
                        orden.largo = op.largo;
                        orden.alto = op.alto;
                        orden.area = op.area;
                        orden.descripcion = op.descripcion;
                        orden.sistema_produccion = nombreSistema;
                    }
                });
            });
        },
        ejecutarEdicionOrdenesLote(ordenes) {
            return new Promise((resolve) => {
                const ordenesConCambios = (ordenes || []).filter((orden) => {
                    const snap = this.snapshotsEdicionOrdenPorId?.[orden.id];
                    // Si no hay snapshot (flujo fuera del modal), se asume como cambio.
                    if (!snap) return true;
                    const cur = this.clonarCamposComparacionEdicion(orden);
                    return !this.camposEdicionIguales(snap, cur);
                });

                if (ordenesConCambios.length === 0) {
                    Swal.fire({
                        icon: "warning",
                        title: "Sin cambios",
                        text: "No hay cambios para guardar en las órdenes seleccionadas.",
                    });
                    resolve({
                        ok: false,
                        sinCambios: true,
                        respuesta: {
                            Tipo: "warning",
                            Respuesta: "No hay cambios para guardar.",
                        },
                    });
                    return;
                }

                const payload = {
                    ordenes: ordenesConCambios.map((orden) =>
                        this.construirRegistroEdicionOrden(orden)
                    ),
                };
                vue_global.ajax_peticion("GuardarEdicionOrdenesSeleccionadas", payload, [
                    (respuesta) => {
                        resolve({
                            ok: respuesta.Tipo == "success",
                            respuesta: respuesta,
                        });
                    },
                ]);
            });
        },
        async GuardarEdicionOrdenesSeleccionadas() {
            if (this.ordenesParaEdicionActividad.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Sin órdenes",
                    text: "No hay órdenes cargadas para editar.",
                });
                return;
            }

            const confirmacion = await Swal.fire({
                title: "!Alerta¡",
                text: "¿Está seguro que desea actualizar las órdenes de producción seleccionadas?",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "Sí, actualizar",
                cancelButtonText: "No, cancelar",
                reverseButtons: true,
            });

            if (!confirmacion.isConfirmed) return;

            this.guardandoEdicionOrdenes = true;
            const resultado = await this.ejecutarEdicionOrdenesLote(
                this.ordenesParaEdicionActividad
            );
            this.guardandoEdicionOrdenes = false;
            if (resultado.sinCambios) return;

            if (resultado.ok) {
                this.filtrarOrdenes();
            }

            Swal.fire({
                icon: resultado.ok ? "success" : "warning",
                title: resultado.ok ? "Éxito" : "Edición parcial",
                text:
                    resultado.respuesta?.Respuesta ||
                    (resultado.ok
                        ? `Se actualizaron ${this.ordenesParaEdicionActividad.length} órdenes correctamente.`
                        : "Algunas órdenes presentaron error."),
                // El aviso parcial dice qué órdenes no se reactivaron y por qué: no se cierra solo
                timer: resultado.ok ? 2000 : undefined,
            });

            if (resultado.ok) {
                this.CerrarModalEdicionOrdenes();
            }
        },
        CambiarActividadOrden(op) {
            this.ordenesParaEdicionActividad = [this.normalizarOrdenParaEdicion(op)];
            this.GuardarEdicionOrdenesSeleccionadas();
        },
        GenerarReporteMensual() {
            this.mostrarReporteMensual = true;
            this.tituloHeader = "Reporte Mensual";
        },
        obtenerDatosInicialesOrdenesProduccion() {
            this.municipios = [];
            this.lineas = [];
            this.radicados = [];
            vue_global.ajax_peticion("obtenerDatosInicialesOrdenesProduccion", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.municipios = respuesta.municipios;
                        this.lineas = respuesta.lineas;
                        this.radicados = respuesta.radicados;
                    }
                }
            ]);
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ObtenerRolUsuario();
        this.configurarFlatpickr();
        this.obtenerDatosInicialesOrdenesProduccion();
        this.ListarOperariosProduccion();
        // this.ObtenerInformacionPorLineaProduccion();
        $(".select2").not("#offcanvasFiltrosOrdenes .select2").select2();
        // Dentro del offcanvas el dropdown debe colgar de él: si cuelga del body,
        // el focus trap de Bootstrap le roba el foco al buscador y no deja escribir.
        $("#offcanvasFiltrosOrdenes .select2").select2({
            dropdownParent: $("#offcanvasFiltrosOrdenes"),
        });

        window.addEventListener("keydown", this.comandosTeclado);
        // this.ObtenerInformacionRadicadosPorLineaProduccion();
    },
    beforeDestroy() {
        // Eliminar el listener al desmontar el componente
        window.removeEventListener("keydown", this.comandosTeclado);
    },
});
