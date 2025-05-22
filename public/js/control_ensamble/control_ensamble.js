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
        operariosEnsamble: [],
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
        debounceGuardarObservaciones: null,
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
                        item.estado_troquelado == 2 &&
                        item.estado_ensamble != 2 &&
                        item.actividad != 0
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
                                $("#txt_liquidacion_ensamble" + orden.id).val(
                                    this.FormatearNumeroMostrar(
                                        orden.valor_liquidacion_ensamble
                                    )
                                );
                                vue_global.numeralFormatting(
                                    "#txt_liquidacion_ensamble" + orden.id
                                );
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
        AsignarEnsamblador(id_orden) {
            //validar que tenga ids_ensamblador
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;
            let ids_ensamblador = orden.ids_ensamblador;
            let valor_liquidacion_ensamble = $(
                "#txt_liquidacion_ensamble" + id_orden
            ).val();
            if (ids_ensamblador.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un ensamblador",
                    // timer: 1000,
                });
                return;
            }
            if (valor_liquidacion_ensamble == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar el valor de liquidación",
                    // timer: 1000,
                });
                return;
            }
            valor_liquidacion_ensamble = String(valor_liquidacion_ensamble) // Asegura que sea string
                .replace(/\./g, "") // Elimina puntos
                .replace(/,/g, "."); // Reemplaza coma por punto

            let numero_liquidacion = parseFloat(valor_liquidacion_ensamble); // Convierte a número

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
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, asginar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: id_orden,
                            ids_ensamblador: ids_ensamblador,
                            valor_liquidacion_ensamble: numero_liquidacion,
                        };
                        vue_global.ajax_peticion(
                            "AsignarEnsamblador",
                            registro,
                            [
                                (respuesta) => {
                                    orden.estado_ensamble = 1;
                                    orden.nuevos_ensamblador = false;
                                    orden.valor_liquidacion_ensamble =
                                        numero_liquidacion;
                                    this.ListarControlEnsamble();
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
        // AsignarEnsambladorMultiple() {
        //     let ids_ensamblador = $("#sel_asignar_ensamblador").val();
        //     if (ids_ensamblador.length == 0) {
        //         Swal.fire({
        //             icon: "warning",
        //             title: "¡Alerta!",
        //             text: "Debe seleccionar un ensamblador",
        //         });
        //         return false;
        //     }

        //     for (const orden of this
        //         .ordenes_produccion_radicados_seleccionadas) {
        //         let valor_liquidacion_ensamble = $(
        //             "#txt_liquidacion_ensamble" + orden.id
        //         ).val();

        //         if (valor_liquidacion_ensamble == "") {
        //             Swal.fire({
        //                 icon: "warning",
        //                 title: "¡Alerta!",
        //                 text: `Debe ingresar el valor de liquidación para la orden ${orden.orden_produccion}`,
        //             });
        //             return;
        //         }

        //         valor_liquidacion_ensamble = String(valor_liquidacion_ensamble)
        //             .replace(/\./g, "")
        //             .replace(/,/g, ".");

        //         let numero_liquidacion = parseFloat(valor_liquidacion_ensamble);

        //         orden.valor_liquidacion_ensamble = numero_liquidacion;
        //     }

        //     //mostrar alerta
        //     const swalWithBootstrapButtons = Swal.mixin({
        //         customClass: {
        //             confirmButton: "btn btn-success",
        //             cancelButton: "btn btn-danger",
        //         },
        //         buttonsStyling: false,
        //     });
        //     swalWithBootstrapButtons
        //         .fire({
        //             title: "!Alerta!",
        //             text: "¿Está seguro de asignar el ensamblador/es?",
        //             icon: "warning",
        //             showCancelButton: true,
        //             showCloseButton: true,
        //             confirmButtonText: "Sí, asignar",
        //             cancelButtonText: "No, cancelar",
        //             reverseButtons: true,
        //         })
        //         .then((result) => {
        //             if (result.isConfirmed) {
        //                 //array con los ids_ordenes
        //                 let ids_ordenes =
        //                     this.ordenes_produccion_radicados_seleccionadas.map(
        //                         (item) => item.id
        //                     );
        //                 let registro = {
        //                     ids_ensamblador: ids_ensamblador,
        //                     ids_ordenes: ids_ordenes,
        //                 };
        //                 vue_global.ajax_peticion(
        //                     "AsignarEnsambladorMultiple",
        //                     registro,
        //                     [
        //                         (respuesta) => {
        //                             Swal.fire({
        //                                 icon: respuesta.Tipo,
        //                                 title: respuesta.Titulo,
        //                                 text: respuesta.Respuesta,
        //                                 timer: 1500,
        //                             });
        //                             if (respuesta.Tipo == "success") {
        //                                 //tomar las ordenes seleccionar buscarlar en ordenes_produccion_radicados y asignarle los ids_cortador
        //                                 for (const id of ids_ordenes) {
        //                                     $("#sel_ensamblador" + id)
        //                                         .val(ids_ensamblador)
        //                                         .trigger("change");
        //                                     let orden =
        //                                         this.ordenes_produccion_radicados.find(
        //                                             (orden) => orden.id == id
        //                                         );
        //                                     if (orden) {
        //                                         orden.estado_ensamble = 1;
        //                                         orden.nuevos_ensamblador = false;
        //                                     }
        //                                 }
        //                                 //cerrar el modal

        //                                 $("#modalAsignarEnsamblador").modal(
        //                                     "hide"
        //                                 );
        //                                 this.ListarControlEnsamble();
        //                                 this.CambiarNav("en_proceso");
        //                                 this.ordenes_produccion_radicados_seleccionadas =
        //                                     [];
        //                             }
        //                         },
        //                     ]
        //                 );
        //             }
        //         });
        // },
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
                    title: "!Alerta!",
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
                                            $("#sel_ensamblador" + ordenInfo.id)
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
        FinalizarEnsamble(id_orden) {
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;
            let ids_ensamblador = orden.ids_ensamblador;
            let valor_liquidacion_ensamble = $(
                "#txt_liquidacion_ensamble" + id_orden
            ).val();
            if (ids_ensamblador.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un ensamblador",
                });
                return;
            }
            if (valor_liquidacion_ensamble == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar el valor de liquidación",
                });
                return;
            }
            valor_liquidacion_ensamble = String(valor_liquidacion_ensamble) // Asegura que sea string
                .replace(/\./g, "") // Elimina puntos
                .replace(/,/g, "."); // Reemplaza coma por punto
            let numero_liquidacion = parseFloat(valor_liquidacion_ensamble); // Convierte a número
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
                    title: "!Alerta!",
                    text: "¿Está seguro de finalizar y enviar la orden?",
                    icon: "warning",
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: "Sí, Enviar a Calidad",
                    denyButtonText: "Sí, Enviar a Silicona",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed || result.isDenied) {
                        let registro = {
                            id_orden: id_orden,
                            ids_ensamblador: ids_ensamblador,
                            valor_liquidacion_ensamble: numero_liquidacion,
                            actividad: result.isConfirmed ? 9 : 7,
                        };
                        vue_global.ajax_peticion(
                            "FinalizarEnsamble",
                            registro,
                            [
                                (respuesta) => {
                                    orden.estado_ensamble = 2;
                                    orden.nuevos_ensamblador = false;
                                    orden.valor_liquidacion_ensamble =
                                        numero_liquidacion;
                                    this.ListarControlEnsamble();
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
        FinalizarEnsambleMultiple() {
            // Validar y preparar las órdenes con su liquidación
            let ordenes_a_enviar = [];

            let ordenes_seleccionadas =
                this.ordenes_produccion_radicados.filter(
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

            // Mostrar confirmación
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
                    title: "!Alerta!",
                    text: `¿Está seguro de finalizar y enviar las ${ordenes_a_enviar.length} órdenes seleccionadas?`,
                    icon: "warning",
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: "Sí, Enviar a Calidad",
                    denyButtonText: "Sí, Enviar a Silicona",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed || result.isDenied) {
                        let registro = {
                            ordenes: ordenes_a_enviar,
                            actividad: result.isConfirmed ? 9 : 7,
                        };
                        vue_global.ajax_peticion(
                            "FinalizarEnsambleMultiple",
                            registro,
                            [
                                (respuesta) => {
                                    for (const item of ordenes_a_enviar) {
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) => o.id == item.id
                                            );
                                        if (orden) {
                                            orden.estado_ensamble = 2;
                                        }
                                    }
                                    this.ListarControlEnsamble();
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
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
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
        countSeleccionados() {
            return this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            ).length;
        },
        mostrarBtnAsignarEnsamblador() {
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
        mostrarBtnEnsamblado() {
            // Filtrar los seleccionados
            let seleccionados = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );

            if (seleccionados.length === 0) {
                return false; // No hay seleccionados
            }

            // Verificar si todos cumplen las 3 condiciones
            let todosCumplen = seleccionados.every(
                (item) =>
                    item.ids_ensamblador.length > 0 &&
                    item.estado_ensamble == 1 &&
                    item.nuevos_ensamblador != true
            );

            return todosCumplen;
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
