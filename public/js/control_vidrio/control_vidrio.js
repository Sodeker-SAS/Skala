let vue_control_vidrio = new Vue({
    el: "#app",
    data: {
        control_vidrio: [],
        control_vidrioold: [],
        obras: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicadosold: [],
        btnMostrar: "",
        isMobile: false,
        mostrarFiltros: false,
        estadoActivo: "creado",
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
            this.ordenes_produccion_radicadosold = [];
            vue_global.ajax_peticion("MostrarControlVidrio", registro, [
                (respuesta) => {
                    this.btnMostrar = "Ver";
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;
                    this.ordenes_produccion_radicadosold =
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
        SeleccionarTodosOrden(id_orden) {
            const orden = this.ordenes_produccion_radicados.find(
                (o) => o.id == id_orden
            );
            if (orden) {
                orden.consolidado_vidrios.forEach((item) => {
                    if (item.estado != 2) {
                        item.seleccionado = orden.todos_seleccionados;
                    }
                });
            }
        },
        SeleccionarDetalleOrden(id_orden) {
            const orden = this.ordenes_produccion_radicados.find(
                (o) => o.id === id_orden
            );
            if (orden) {
                const todosSeleccionados = orden.consolidado_vidrios.every(
                    (item) => item.seleccionado
                );
                orden.todos_seleccionados = todosSeleccionados;
            }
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
                        let pendiente =
                            parseInt(item.cantidad) -
                            parseInt(item.total_vidrio);
                        let registro = {
                            id_consolidado_vidrio: item.id,
                            cantidad: pendiente,
                            estado: 2,
                            fecha_inicio: this.registro.fecha,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetalleControlVidrio",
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
                                        item.total_vidrio += pendiente;
                                        item.estado = 2;
                                        item.seleccionado = false;

                                        // Buscar el item.id_orden_produccion
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (o) =>
                                                    o.id ==
                                                    item.id_orden_produccion
                                            );

                                        if (orden) {
                                            orden.estado_vidrio =
                                                respuesta.nuevoEstado;
                                        }

                                        this.ListarControlVidrio();
                                    }
                                },
                            ]
                        );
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
        getClassOrden(item) {
            let estado = parseInt(item.estado_vidrio);

            switch (estado) {
                case 1:
                    return "alert-warning";
                    break;
                case 2:
                    return "alert-success";
                    break;
                default:
                    return "alert-light"; // O simplemente una cadena vacía ""
                    break;
            }
        },
        ActualizarEstadoOrden(id_orden, estado) {
            let orden = this.ordenes_produccion_radicados.find(
                (o) => o.id == id_orden
            );
            if (orden) {
                orden.estado_vidrio = estado;
            }
        },
        FinalizarVidrioMultiple() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            //necesito que el mensaje de la alerta diga cuántos registros de consolidado_vidrio hay seleccionados
            let count = this.countSeleccionados;
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta!",
                    text:
                        "¿Está seguro de finalizar " +
                        count +
                        " referencias seleccionadas?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, finalizar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registros = [];
                        this.ordenes_produccion_radicados.forEach((orden) => {
                            orden.consolidado_vidrios.forEach((item) => {
                                if (item.seleccionado) {
                                    let pendiente =
                                        parseInt(item.cantidad) -
                                        parseInt(item.total_vidrio);
                                    registros.push({
                                        id_consolidado_vidrio: item.id,
                                        cantidad: pendiente,
                                        estado: 2,
                                        fecha_inicio: this.registro.fecha,
                                    });
                                }
                            });
                        });
                        vue_global.ajax_peticion(
                            "FinalizarVidrioMultiple",
                            { registros },
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarControlVidrio();
                                        //actualizarle el estado a los consolidados_vidrios que se procesaron y el total_vidrio para eso hacerlo con los datos de registro
                                        registros.forEach((registro) => {
                                            this.ordenes_produccion_radicados.forEach(
                                                (orden) => {
                                                    orden.consolidado_vidrios.forEach(
                                                        (item) => {
                                                            if (
                                                                item.id ==
                                                                registro.id_consolidado_vidrio
                                                            ) {
                                                                item.estado =
                                                                    registro.estado;
                                                                item.total_vidrio +=
                                                                    registro.cantidad;
                                                                item.seleccionado = false;
                                                            }
                                                        }
                                                    );
                                                }
                                            );
                                        });

                                        respuesta.OrdenesModificadas.forEach(
                                            (ordenModificada) => {
                                                this.ordenes_produccion_radicados.forEach(
                                                    (orden) => {
                                                        if (
                                                            orden.id ==
                                                            ordenModificada.id_orden
                                                        ) {
                                                            orden.estado_vidrio =
                                                                ordenModificada.estado_vidrio;
                                                        }
                                                    }
                                                );
                                            }
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        Buscar() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();
            console.log("Dato ingresado:", dato);

            if (dato === "") {
                this.ordenes_produccion_radicados =
                    this.ordenes_produccion_radicadosold;
                console.log("Dato vacío, restaurando datos originales");
                return;
            }

            // Intentar convertir el dato a número si es posible (solo reemplazamos coma por punto)
            let numeroDato = parseFloat(
                dato.replace(".", "").replace(",", ".")
            );
            let esNumeroDato = !isNaN(numeroDato);
            console.log(
                "¿Es número el dato?",
                esNumeroDato,
                "Número detectado:",
                numeroDato
            );

            // Copia de seguridad si aún no existe
            if (this.ordenes_produccion_radicadosold.length === 0) {
                this.ordenes_produccion_radicadosold = JSON.parse(
                    JSON.stringify(this.ordenes_produccion_radicados)
                );
            }

            const registros = this.ordenes_produccion_radicadosold;

            const filtrados = registros.filter((registro, index) => {
                const buscarEnObjeto = (obj) => {
                    for (let key in obj) {
                        let valor = obj[key];

                        if (valor != null && typeof valor !== "object") {
                            let valorStr = valor.toString().toLowerCase();
                            let valorNum = parseFloat(
                                valor.toString().replace(",", ".")
                            );
                            let esNumeroValor = !isNaN(valorNum);

                            console.log(
                                `Registro ${index} - Campo ${key}:`,
                                valor
                            );

                            // Comparación por texto (parcial)
                            if (valorStr.includes(dato)) {
                                console.log(
                                    `→ Coincidencia por texto en campo ${key}`
                                );
                                return true;
                            }

                            // Comparación por número (parcial)
                            if (esNumeroDato && esNumeroValor) {
                                let numeroStr = numeroDato.toString();
                                let valorNumStr = valorNum.toString();
                                if (valorNumStr.includes(numeroStr)) {
                                    console.log(
                                        `→ Coincidencia parcial por número en campo ${key}`
                                    );
                                    return true;
                                }
                            }
                        } else if (Array.isArray(valor)) {
                            for (let item of valor) {
                                if (
                                    typeof item === "object" &&
                                    buscarEnObjeto(item)
                                ) {
                                    return true;
                                }
                            }
                        }
                    }
                    return false;
                };

                return buscarEnObjeto(registro);
            });

            console.log("Filtrados:", filtrados);
            this.ordenes_produccion_radicados = filtrados;
        },

        hayCambiosDeValores(arr1, arr2) {
            if (arr1.length != arr2.length) return false; // Si cambia la longitud, no actualiza
            for (let i = 0; i < arr1.length; i++) {
                const keys = Object.keys(arr1[i]);
                for (let key of keys) {
                    if (arr1[i][key] != arr2[i]?.[key]) {
                        return true;
                    }
                }
            }
            return false;
        },
        CalcularTotalMetros(orden) {
            let total = 0;
            orden.consolidado_vidrios.forEach((item) => {
                let valor = parseFloat(item.metros_cuadrados);
                if (isNaN(valor)) {
                    valor = 0;
                }
                total += valor;
            });
            return total;
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    watch: {
        ordenes_produccion_radicados: {
            handler(newVal, oldVal) {
                if (
                    this.hayCambiosDeValores(
                        newVal,
                        this.ordenes_produccion_radicadosold
                    )
                ) {
                    this.ordenes_produccion_radicadosold = JSON.parse(
                        JSON.stringify(newVal)
                    );
                }
            },
            deep: true,
            immediate: false,
        },
    },
    computed: {
        countSeleccionados() {
            //necesito qeu verique cuantos registros de consolidado_vidrio hay seleccionados
            let count = 0;
            this.ordenes_produccion_radicados.forEach((orden) => {
                orden.consolidado_vidrios.forEach((item) => {
                    if (item.seleccionado) {
                        count++;
                    }
                });
            });
            return count;
        },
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
