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
        },
        control_ensamble: [],
        control_ensambleold: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicados_seleccionadas: [],
        obras: [],
        tipoUser: "",
        btnMostrar: "",
        estadoActivo: "creado",
        mostrarFiltros: false,
        isMobile: false,
        todos_seleccionados: false,
        mostrarComponente: false,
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
                },
            ]);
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
                    });
                },
            ]);
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_ensamble = [];

            // Validar que control_ensambleold existe y es un array
            if (!Array.isArray(this.control_ensambleold)) {
                console.warn(
                    "control_ensambleold no está definido o no es un array"
                );
                this.control_ensambleold = []; // prevenir errores
            }

            switch (this.estadoActivo) {
                case "en_proceso":
                    this.control_ensamble = this.control_ensambleold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    this.control_ensamble = this.control_ensambleold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    this.control_ensamble = this.control_ensambleold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "todos":
                    this.control_ensamble = this.control_ensambleold;
                    break;
            }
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
        },
        FiltrarOrdenesEnsamble() {
            let id_radicado = $("#sel_obra").val();
            let consecutivo_radicado =
                $("#txt_cod_rad_filtro").val()?.toLowerCase() || "";
            this.estadoActivo = "todos";
            if (
                (id_radicado && id_radicado != "todos") ||
                consecutivo_radicado != ""
            ) {
                this.control_ensamble = this.control_ensambleold.filter(
                    (item) => {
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
                    }
                );
            } else {
                this.control_ensamble = this.control_ensambleold;
            }
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        SeleccionarOrden() {
            // Filtrar solo los que tienen estado_ensamble igual a 2
            const ordenesFiltradas = this.ordenes_produccion_radicados.filter(
                (item) =>
                    item.estado_troquelado == 2 && item.estado_ensamble != 2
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
                        item.estado_troquelado == 2 && item.estado_ensamble != 2
                            ? this.todos_seleccionados
                            : false;
                }
            });
        },
        ListarDatosInicialesControlEnsamble() {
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
        MostrarControlEnsamble(id, tipo) {
            let registro = {
                id: id,
            };
            //buscar en this.control_ensamble y llenar this.registro con un find o filter
            this.registro = this.control_ensamble.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            vue_global.ajax_peticion("MostrarControlEnsamble", registro, [
                (respuesta) => {
                    this.todos_seleccionados = false;
                    this.btnMostrar = "Ver";
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;
                    //mostrar el div con el detalle
                    this.$nextTick(() => {
                        for (const orden of this.ordenes_produccion_radicados) {
                            if (orden.estado_ensamble != 2) {
                                $("#sel_ensamblador" + orden.id)
                                    .val(orden.ids_ensamblador)
                                    .trigger("change");
                            }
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
                            $(".select2Ensamble").select2({
                                dropdownParent: $(
                                    "#listado-control-ensamble-lines-movil"
                                ),
                            });
                        } else {
                            $("#listado-control-ensamble").css(
                                "display",
                                "none"
                            );
                            $("#listado-control-ensamble-lines").css(
                                "display",
                                ""
                            );
                            $(".select2Ensamble").select2({
                                dropdownParent: $(
                                    "#listado-control-ensamble-lines"
                                ),
                            });
                        }
                    });
                },
            ]);
        },
        AsignarEnsambaldor(id_orden) {
            //validar que tenga ids_ensamblador
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;
            let ids_ensamblador = orden.ids_ensamblador;
            if (ids_ensamblador.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un ensamblador",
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
                    title: "!Alerta!",
                    text: "¿Está seguro de asignar ensamblador/es?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, asginar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: id_orden,
                            ids_ensamblador: ids_ensamblador,
                        };
                        vue_global.ajax_peticion(
                            "AsignarEnsamblador",
                            registro,
                            [
                                (respuesta) => {
                                    orden.estado_ensamble = 1;
                                    orden.nuevos_ensamblador = false;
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
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    computed: {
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

            // Verificar si alguno tiene estado_ensamble == 2
            let algunoTieneEstadoEnsamble2 = seleccionados.some(
                (item) => item.estado_ensamble == 2
            );
            // Mostrar solo si todos tienen ensamble Y ninguno está en estado 2
            return !algunoTieneEstadoEnsamble2;
        },
    },
    mounted() {
        this.ObtenerRolUsuario();
        this.esDispositivoMovil();
        this.ListarControlEnsamble();
        this.ListarDatosInicialesControlEnsamble();
        this.$nextTick(() => {
            $(".select2Filtro").select2({
                dropdownParent: $("#filtros"),
            });
        });
    },
});
