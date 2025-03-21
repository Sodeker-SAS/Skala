let vue_control_corte = new Vue({
    el: "#app",
    data: {
        control_corte: [],
        control_corteold: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicados_seleccionadas: [],
        operariosCorte: [],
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
        todos_seleccionados: false,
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
                    });
                },
            ]);
        },
        SeleccionarTodos() {
            this.$nextTick(() => {
                for (const item of this.ordenes_produccion_radicados) {
                    item.seleccionado = this.todos_seleccionados;
                }
            });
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
            this.ordenes_produccion_radicados = [];
            vue_global.ajax_peticion("MostrarControlCorte", registro, [
                (respuesta) => {
                    this.todos_seleccionados = false;
                    this.btnMostrar = "Ver";
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;
                    //mostrar el div con el detalle
                    this.$nextTick(() => {
                        $("#listado-control-corte").css("display", "none");
                        $("#listado-control-corte-lines").css("display", "");
                        $(".select2Corte").select2({
                            dropdownParent: $("#listado-control-corte-lines"),
                        });
                    });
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
        AbriModalAsignarCortador() {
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
            console.log(id_orden, ids_cortador); // Deberías ver un array acá

            // 1. Buscar la orden correspondiente
            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );

            // 2. Asegurarte de que los IDs sean números
            let idsArray = ids_cortador.map((id) => parseInt(id));

            // 3. Asignar los IDs a la orden
            orden.ids_cortador = idsArray;

            // 4. Buscar los nombres de los cortadores
            let nombres = this.operariosCorte
                .filter((cortador) => idsArray.includes(cortador.id))
                .map((cortador) => cortador.name);

            // 5. Asignar los nombres como string separado por comas
            orden.nombre_cortador = nombres.join(" - ");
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
                    title: "!Alerta!",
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
                            $("#sel_cortador" + item.id)
                                .val("")
                                .trigger("change");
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
    },
    computed: {
        countSeleccionados() {
            return this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            ).length;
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
