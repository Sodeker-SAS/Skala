let vue_control_vidrio = new Vue({
    el: "#app",
    data: {
        control_vidrio: [],
        control_vidrioold: [],
        obras: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicados_agrupados: [
            {
                id: 1,
                orden_produccion: "502510100008",
                numero_estructura: "1",
                estado_vidrio: null,
                referencias_vidrios: [
                    {
                        id: 1,
                        id_orden: 1,
                        composicion:
                            "LAMINADO CRUDO 3MM INC + PVB 0.38 INC + 3MM INC",
                        color: "",
                        esp: "33PVB038",
                        cantidad: "1",
                        ancho: "478",
                        alto: "1373",
                        metros_cuadrados: "0.66",
                        despacho: "OBRA",
                        fecha_entrega: "2025-04-19",
                        estado: 1,
                        total_vidrio: 0,
                    },
                    {
                        id: 2,
                        id_orden: 1,
                        composicion:
                            "LAMINADO CRUDO 3MM INC + PVB 0.38 INC + 3MM INC",
                        color: "",
                        esp: "33PVB038",
                        cantidad: "2",
                        ancho: "478",
                        alto: "1373",
                        metros_cuadrados: "0.66",
                        despacho: "OBRA",
                        fecha_entrega: "2025-04-19",
                        estado: 1,
                        total_vidrio: 0,
                    },
                ],
            },
            {
                id: 2,
                orden_produccion: "502511200004",
                numero_estructura: "14",
                estado_vidrio: null,
                referencias_vidrios: [
                    {
                        id: 3,
                        id_orden: 2,
                        composicion:
                            "LAMINADO CRUDO 3MM INC + PVB 0.38 INC + 3MM INC",
                        color: "",
                        esp: "33PVB038",
                        cantidad: "13",
                        ancho: "478",
                        alto: "1373",
                        metros_cuadrados: "0.66",
                        despacho: "OBRA",
                        fecha_entrega: "2025-04-19",
                        estado: 1,
                        total_vidrio: 0,
                    },
                    {
                        id: 4,
                        id_orden: 2,
                        composicion:
                            "LAMINADO CRUDO 3MM INC + PVB 0.38 INC + 3MM INC",
                        color: "",
                        esp: "33PVB038",
                        cantidad: "13",
                        ancho: "501",
                        alto: "451",
                        metros_cuadrados: "2.94",
                        despacho: "OBRA",
                        fecha_entrega: "2025-04-19",
                        estado: 1,
                        total_vidrio: 0,
                    },
                ],
            },
        ],
        btnMostrar: "",
        isMobile: false,
        mostrarFiltros: false,
        estadoActivo: "creado",
        todos_seleccionados: false,
        mostrarComponente: false,
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            fecha: "",
            estado: "",
            id: "",
        },
        registroControl: {
            total_vidrio: "",
            cantidad: "",
            orden_produccion: "",
            id_orden: "",
        },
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

            switch (this.estadoActivo) {
                case "en_proceso":
                    this.control_vidrio = this.control_vidrioold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    this.control_vidrio = this.control_vidrioold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    this.control_vidrio = this.control_vidrioold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "todos":
                    this.control_vidrio = this.control_vidrioold;
                    break;
            }
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
        },
        FiltrarOrdenesVidrio() {
            let id_radicado = $("#sel_obra").val();
            let consecutivo_radicado =
                $("#txt_cod_rad_filtro").val()?.toLowerCase() || "";
            this.estadoActivo = "todos";
            if (
                (id_radicado && id_radicado != "todos") ||
                consecutivo_radicado != ""
            ) {
                this.control_vidrio = this.control_vidrioold.filter((item) => {
                    let cumpleIdRadicado =
                        id_radicado && id_radicado != "todos"
                            ? item.id_radicado == id_radicado
                            : true;
                    let cumpleConsecutivo =
                        consecutivo_radicado != ""
                            ? item.consecutivo_radicado
                                  .toLowerCase()
                                  .includes(consecutivo_radicado)
                            : true;

                    return cumpleIdRadicado && cumpleConsecutivo;
                });
            } else {
                this.control_vidrio = this.control_vidrioold;
            }
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        ListarDatosInicialesControlVidrio() {
            vue_global.ajax_peticion(
                "ListarDatosInicialesControlPintura",
                null,
                [
                    (respuesta) => {
                        this.obras = respuesta.obras;
                    },
                ]
            );
        },
        ListarControlVidrio() {
            this.control_vidrio = [];
            this.control_vidrioold = [];
            vue_global.ajax_peticion("ListarControlVidrio", null, [
                (respuesta) => {
                    this.control_vidrio = respuesta.control_vidrio;
                    this.control_vidrioold = respuesta.control_vidrio;
                    this.CambiarNav(this.estadoActivo);
                },
            ]);
        },
        MostrarControlVidrio(id, tipo) {
            let registro = {
                id: id,
            };
            //buscar en this.control_vidrio y llenar this.registro con un find o filter
            this.registro = this.control_vidrio.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            vue_global.ajax_peticion("MostrarControlVidrio", registro, [
                (respuesta) => {
                    this.todos_seleccionados = false;
                    this.btnMostrar = "Ver";
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;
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
        SeleccionarOrden() {
            // Filtrar solo los que tienen estado_corte igual a 2
            const ordenesFiltradas = this.ordenes_produccion_radicados;
            // Verificar si todos los filtrados están seleccionados
            const todosSeleccionados =
                ordenesFiltradas.length > 0 &&
                ordenesFiltradas.every((item) => item.seleccionado);
            this.todos_seleccionados = todosSeleccionados;
        },
        SeleccionarTodos() {
            this.$nextTick(() => {
                for (const item of this.ordenes_produccion_radicados) {
                    item.seleccionado = this.todos_seleccionados;
                }
            });
        },
        AbrirCanvasControlVidrio(item, orden_produccion) {
            //vaciar campos registroControl
            this.registroControl = {
                total_vidrio: "",
                cantidad: "",
                orden_produccion: "",
                id_orden: "",
            };
            //llenar campos registroControl
            this.mostrarComponente = false;
            this.registroControl = item;
            this.registroControl.orden_produccion = orden_produccion;
            this.$nextTick(() => {
                this.mostrarComponente = true;
                $("#canvasControlVidrio").offcanvas("show");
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
                    title: "!Alerta!",
                    text: "¿Está seguro de confirmar toda la cantidad?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, confirmar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let faltante = item.cantidad - item.total_vidrio;
                        item.total_vidrio += faltante;
                        item.estado = 2;
                        //con el id_orden buscar en this.ordenes_produccion_radicados_agrupados y cambiar el estado_vidrio a 2
                        let id_orden = item.id_orden;
                        let orden =
                            this.ordenes_produccion_radicados_agrupados.find(
                                (orden) => orden.id == id_orden
                            );
                        if (orden) {
                            orden.estado_vidrio = 2;
                        }
                        Swal.fire({
                            icon: "success",
                            title: "¡Éxito!",
                            text: "Registro confirmado correctamente",
                            timer: 1500,
                        });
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
            this.isMobile = true;
            if (this.isMobile) {
                const pageContent = document.querySelector(".page-content");
                if (pageContent) {
                    pageContent.style.paddingLeft = "1px";
                    pageContent.style.paddingRight = "1px";
                    pageContent.style.paddingTop = "80px";
                }
            }
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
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
