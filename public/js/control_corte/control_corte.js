let vue_control_corte = new Vue({
    el: "#app",
    data: {
        control_corte: [],
        control_corteold: [],
        control_corte_lines: [],
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            created_at: "",
            acabado: "",
            estado: "",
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
        navDetallesOrden: "recepcion",
        btnMostrar: "",
        estadoActivo: "creado",
    },
    methods: {
        ListarControlCorte() {
            vue_global.ajax_peticion("ListarControlCorte", null, [
                (respuesta) => {
                    this.control_corte = respuesta.control_corte;
                    this.control_corteold = respuesta.control_corte;
                    this.$nextTick(() => {
                        this.CambiarNav(this.estadoActivo);
                    });
                },
            ]);
        },
        Volver() {
            this.btnMostrar = "";
            $("#listado-control-corte").css("display", "");
            $("#listado-control-corte-lines").css("display", "none");
        },
        MostrarControlCorte(id) {
            let registro = {
                id: id,
            };
            //buscar en this.control_corte y llenar this.registro con un find o filter
            this.registro = this.control_corte.find(
                (control) => control.id == id
            );
            vue_global.ajax_peticion("MostrarControlCorte", registro, [
                (respuesta) => {
                    this.btnMostrar = "Ver";
                    this.navDetallesOrden = "recepcion";
                    this.control_corte_lines = respuesta.control_corte_lines;
                    //mostrar el div con el detalle
                    $("#listado-control-corte").css("display", "none");
                    $("#listado-control-corte-lines").css("display", "");
                },
            ]);
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },
        RecibirTodaLaCantidadCorte(item) {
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
                    text: "¿Está seguro de confirmar la cantidad de piezas recibidas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, confirmar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let cantidad_recibida = item.cantidad;
                        let observaciones = null;
                        let estado = null;
                        let proceso = null;
                        let total_recibe_corte = Number(
                            item.total_recibe_corte
                        );
                        let total_cortado = Number(item.total_cortado);
                        let cantidad_total = Number(item.cantidad);
                        if (this.navDetallesOrden == "recepcion") {
                            cantidad_recibida =
                                cantidad_total - total_recibe_corte;
                            proceso = 1;
                            estado = 2;
                        } else {
                            cantidad_recibida =
                                total_recibe_corte - total_cortado;
                            proceso = 2;
                            estado =
                                cantidad_recibida + total_cortado ==
                                cantidad_total
                                    ? 2
                                    : 1;
                        }

                        let registro = {
                            id_control_corte_line: item.id,
                            cantidad: cantidad_recibida,
                            observaciones: observaciones,
                            estado: estado,
                            proceso: proceso,
                        };
                        vue_global.ajax_peticion(
                            "GuardarEntregaPerfilCorte",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        //buscar y actualizar en this.control_corte_lines el estado_recibe_corte, total_recibe_corte buscar por id sin el index con un find
                                        let control_corte_line =
                                            this.control_corte_lines.find(
                                                (control) =>
                                                    control.id == item.id
                                            );
                                        if (proceso == 1) {
                                            control_corte_line.estado_recibe_corte =
                                                estado;
                                            control_corte_line.total_recibe_corte =
                                                cantidad_recibida +
                                                total_recibe_corte;
                                        } else {
                                            control_corte_line.estado_cortado =
                                                estado;
                                            control_corte_line.total_cortado =
                                                cantidad_recibida +
                                                total_cortado;
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        AbrirOffcanvasRecibirParcialesCorte(item) {
            this.mostrarComponente = false;
            this.registroDetalleLine = item;
            this.$nextTick(() => {
                this.mostrarComponente = true;
                $("#canvasControlCorte").offcanvas("show");
            });
        },
        ActualizarDatosDetalleLine(
            id_control_corte_line,
            cantidad_recibida,
            proceso,
            estado
        ) {
            let control_corte_line = this.control_corte_lines.find(
                (control) => control.id == id_control_corte_line
            );
            if (proceso == 1) {
                control_corte_line.estado_recibe_corte = estado;
                control_corte_line.total_recibe_corte =
                    Number(cantidad_recibida) +
                    Number(control_corte_line.total_recibe_corte);
            } else {
                control_corte_line.estado_cortado = estado;
                control_corte_line.total_cortado =
                    Number(cantidad_recibida) +
                    Number(control_corte_line.total_cortado);
            }
        },
        CambiarNavDetallesOrden(nav) {
            this.navDetallesOrden = nav;
        },
        GuardarObservacioneControlCorte(id_control_corte_line, observaciones) {
            let registro = {
                observaciones: observaciones,
                id: id_control_corte_line,
            };
            vue_global.ajax_peticion(
                "GuardarObservacioneControlCorte",
                registro,
                [
                    (respuesta) => {
                        // Swal.fire({
                        //     icon: respuesta.Tipo,
                        //     title: respuesta.Titulo,
                        //     text: respuesta.Respuesta,
                        //     timer: 1000,
                        // });
                    },
                ]
            );
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_corte = [];
            this.todos_check_agrupado = false;
            switch (this.estadoActivo) {
                case "en_proceso":
                    //buscar en this.control_corteold los que esten en estado 2
                    this.control_corte = this.control_corteold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    //buscar en this.control_corteold los que esten en estado 1
                    this.control_corte = this.control_corteold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    //buscar en this.control_corteold los que esten en estado 3
                    this.control_corte = this.control_corteold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "todos":
                    this.control_corte = this.control_corteold;
                    break;
            }
        },
    },
    computed: {
        totalRecibirParaCortar() {
            return this.control_corte_lines.reduce((total, item) => {
                const cantidadPendiente =
                    (parseFloat(item.cantidad) || 0) -
                    (parseFloat(item.total_recibe_corte) || 0);
                return total + (cantidadPendiente > 0 ? cantidadPendiente : 0);
            }, 0);
        },
        totalEnviarCortadas() {
            return this.control_corte_lines.reduce((total, item) => {
                const cantidadPendiente =
                    (parseFloat(item.total_recibe_corte) || 0) -
                    (parseFloat(item.total_cortado) || 0);
                return total + (cantidadPendiente > 0 ? cantidadPendiente : 0);
            }, 0);
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarControlCorte();
    },
});
