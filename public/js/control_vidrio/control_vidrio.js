let vue_control_vidrio = new Vue({
    el: "#app",
    data: {
        control_vidrio: [],
        idsSeleccionados: [],
        control_vidrioold: [],
        obras: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicadosold: [],
        ordenes_produccion_radicados_seleccionados: [],
        operariosVidrio: [],
        btnMostrar: "",
        isMobile: false,
        mostrarFiltros: false,
        estadoActivo: "creado",
        mostrarComponente: false,
        buscando: false,
        accion: "",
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
            id: "",
            composicion: "",
            color: "",
            esp: "",
            cantidad: "",
            ancho: "",
            alto: "",
            dt: "",
            bp_a: "",
            bp_h: "",
            bp: "",
            ch: "",
            per: "",
            boq: "",
            orden_produccion: "",
            metros_cuadrados: "",
            despacho: "",
            fecha_entrega: "",
            codigo_barras: "",
            estado: "",
            nombres_responsables: "",
            ids_responsables: "",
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
            this.operariosVidrio = [];
            vue_global.ajax_peticion("ListarControlVidrio", null, [
                (respuesta) => {
                    this.control_vidrio = respuesta.control_vidrio;
                    this.control_vidrioold = respuesta.control_vidrio;
                    this.operariosVidrio = respuesta.operariosVidrio;
                    this.CambiarNav(this.estadoActivo);
                },
            ]);
        },
        MostrarControlVidrio(id, tipo) {
            let registro = {
                id: id,
            };
            console.log(this.control_vidrio);
            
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
                (o) => o.id == id_orden
            );
            if (orden) {
                const todosSeleccionados = orden.consolidado_vidrios.every(
                    (item) => item.seleccionado
                );
                orden.todos_seleccionados = todosSeleccionados;
            }
        },
        AbrirCanvasControlVidrio(item, orden_produccion, accion) {
            //vaciar campos registroControl
            this.registroControl = {
                total_vidrio: "",
                cantidad: "",
                orden_produccion: "",
                id_orden: "",
                id: "",
                composicion: "",
                color: "",
                esp: "",
                cantidad: "",
                ancho: "",
                alto: "",
                dt: "",
                bp_a: "",
                bp_h: "",
                bp: "",
                ch: "",
                per: "",
                boq: "",
                orden_produccion: "",
                metros_cuadrados: "",
                despacho: "",
                fecha_entrega: "",
                codigo_barras: "",
                estado: "",
                nombres_responsables: "",
                ids_responsables: "",
            };

            //llenar campos registroControl
            this.mostrarComponente = false;
            this.accion = accion;
            this.registroControl = item;
            this.registroControl.orden_produccion = orden_produccion;
            this.$nextTick(() => {
                this.mostrarComponente = true;
                $("#sel_responsables")
                    .val(this.registroControl.ids_responsables)
                    .trigger("change");
                $("#canvasControlVidrio").offcanvas("show");
                if ($(".select2Vidrio").hasClass("select2-hidden-accessible")) {
                    $(".select2Vidrio").select2("destroy");
                }
                $(".select2Vidrio").select2({
                    dropdownParent: $("#canvasControlVidrio"),
                });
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
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, confirmar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.buscando = false;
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
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, finalizar",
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
            console.log("🔍 Iniciando búsqueda con dato:", dato);
            this.buscando = true;

            if (dato == "") {
                console.log("📭 Búsqueda vacía, restaurando datos originales");
                this.ordenes_produccion_radicados =
                    this.ordenes_produccion_radicadosold;
                return false;
            }

            // Solo consideramos número si la cadena es completamente numérica (con punto o coma)
            const datoNumClean = dato.replace(",", ".");
            const esNumeroDato = /^\d+(\.\d+)?$/.test(datoNumClean);
            console.log("  • esNumeroDato =", esNumeroDato, datoNumClean);

            const camposPermitidos = [
                "composicion",
                "color",
                "esp",
                "cantidad",
                "ancho",
                "alto",
                "dt",
                "metros_cuadrados",
                "despacho",
                "fecha_entrega",
                "estado",
            ];

            const registros = JSON.parse(
                JSON.stringify(this.ordenes_produccion_radicadosold)
            );

            const filtrados = registros
                .map((registro, idx) => {
                    console.log(
                        `\n➡️ Registro [${idx}] id=${
                            registro.id || "(sin id)"
                        }:`
                    );

                    let coincidenciaRegistro = false;
                    const ne = registro.numero_estructura
                        ?.toString()
                        .toLowerCase();
                    const op = registro.orden_produccion
                        ?.toString()
                        .toLowerCase();
                    if (ne && ne.includes(dato)) {
                        console.log("    ✔ nº_estructura coincide:", ne);
                        coincidenciaRegistro = true;
                    }
                    if (op && op.includes(dato)) {
                        console.log("    ✔ orden_produccion coincide:", op);
                        coincidenciaRegistro = true;
                    }

                    const consolidadosFiltrados =
                        registro.consolidado_vidrios.filter((item, j) => {
                            return Object.entries(item).some(([key, valor]) => {
                                if (!camposPermitidos.includes(key))
                                    return false;
                                if (valor == null || typeof valor == "object")
                                    return false;

                                const valorStr = valor.toString().toLowerCase();
                                let match = false;

                                switch (key) {
                                    case "fecha_entrega":
                                        const f = new Date(valor);
                                        const formatos = [
                                            f.toISOString().slice(0, 10),
                                            f
                                                .toLocaleDateString("en-GB", {
                                                    day: "2-digit",
                                                    month: "short",
                                                    year: "numeric",
                                                })
                                                .toLowerCase(),
                                        ];
                                        match = formatos.some((fmt) =>
                                            fmt.includes(dato)
                                        );
                                        console.log(
                                            `    [item ${j}] fecha_entrega: formatos=${formatos}`,
                                            "->",
                                            match
                                        );
                                        break;

                                    case "estado":
                                        if ("pendiente".startsWith(dato)) {
                                            match = valor == null || valor == 1;
                                        } else if (
                                            "finalizado".startsWith(dato)
                                        ) {
                                            match = valor == 2;
                                        }
                                        console.log(
                                            `    [item ${j}] estado="${valor}" startsWith "${dato}" ->`,
                                            match
                                        );
                                        break;

                                    default:
                                        if (valorStr.includes(dato)) {
                                            match = true;
                                            console.log(
                                                `    [item ${j}] ${key} texto coincide:`,
                                                valorStr
                                            );
                                        } else if (esNumeroDato) {
                                            const vNum = parseFloat(
                                                valorStr.replace(",", ".")
                                            );
                                            match =
                                                !isNaN(vNum) &&
                                                vNum
                                                    .toString()
                                                    .includes(datoNumClean);
                                            if (match)
                                                console.log(
                                                    `    [item ${j}] ${key} numérico coincide:`,
                                                    vNum
                                                );
                                        }
                                }
                                return match;
                            });
                        });

                    if (consolidadosFiltrados.length > 0) {
                        console.log(
                            `    ✔ consolidados_filtrados:`,
                            consolidadosFiltrados.length,
                            "items"
                        );
                        return {
                            ...registro,
                            consolidado_vidrios: consolidadosFiltrados,
                        };
                    }

                    if (coincidenciaRegistro) {
                        console.log(
                            "    ✔ coincidencia a nivel de registro (estructura/orden)"
                        );
                        return registro;
                    }

                    console.log("    ✖ no hay coincidencias, se descarta");
                    return null;
                })
                .filter((r) => r != null);

            console.log(
                "\n🏁 Filtrados totales:",
                filtrados.length,
                "registros"
            );
            this.ordenes_produccion_radicados = filtrados;
        },

        hayCambiosDeValores(arr1, arr2) {
            const mapaOld = {};
            arr2.forEach((item) => {
                mapaOld[item.id] = item;
            });

            for (let nuevo of arr1) {
                const original = mapaOld[nuevo.id];
                if (!original) continue; // Si es nuevo, lo ignoramos

                for (let key of Object.keys(nuevo)) {
                    if (key == "consolidado_vidrios") continue;
                    if (nuevo[key] != original[key]) {
                        return true; // cambio en propiedad
                    }
                }

                // Comparar consolidado_vidrios
                const consNew = nuevo.consolidado_vidrios || [];
                const consOld = original.consolidado_vidrios || [];

                const mapaConsOld = {};
                consOld.forEach((c) => {
                    mapaConsOld[c.id] = c;
                });

                for (let cNew of consNew) {
                    const cOld = mapaConsOld[cNew.id];
                    if (!cOld) continue; // si es nuevo, lo ignoramos
                    for (let key of Object.keys(cNew)) {
                        if (cNew[key] != cOld[key]) {
                            return true; // cambio en propiedad anidada
                        }
                    }
                }
            }

            return false; // No hay cambios relevantes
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
        AsignarResponsableVidrio() {
            let ids_responsables = $("#sel_responsables").val();
            //si es igual a null o undefined no hace nada o 0 muestre una alerta de que debe seleccionar un responsable
            if (
                ids_responsables == null ||
                ids_responsables == undefined ||
                ids_responsables.length == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un responsable.",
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
                    title: "!Alerta!",
                    text: "¿Está seguro de asignar el responsable?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, asignar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.buscando = false;
                        let registro = {
                            ids_responsables: ids_responsables,
                            id_consolidado_vidrio: this.registroControl.id,
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableVidrio",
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
                                        //buscar el consolidado_vidrio y llenar el campo ids_responsables
                                        let consolidado_vidrio =
                                            this.ordenes_produccion_radicados
                                                .find(
                                                    (orden) =>
                                                        orden.id ==
                                                        this.registroControl
                                                            .id_orden_produccion
                                                )
                                                .consolidado_vidrios.find(
                                                    (item) =>
                                                        item.id ==
                                                        this.registroControl.id
                                                );
                                        consolidado_vidrio.ids_responsables =
                                            ids_responsables;
                                        //para el nombre debe buscar el id en operariosVidrio por cada id_responsable y llenar el campo nombres_responsables cada uno seprado por -
                                        let nombres_responsables = "";
                                        ids_responsables.forEach((id) => {
                                            let operario =
                                                this.operariosVidrio.find(
                                                    (item) => item.id == id
                                                );
                                            if (operario) {
                                                nombres_responsables +=
                                                    operario.name + " - ";
                                            }
                                        });

                                        // this.ListarControlVidrio();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        AbrirModalAsignarResponsable() {
            // Construir arreglo de órdenes con detalles seleccionados
            this.ordenes_produccion_radicados_seleccionados =
                this.ordenes_produccion_radicados
                    .map((orden) => {
                        const seleccionados = orden.consolidado_vidrios.filter(
                            (item) => item.seleccionado
                        );
                        if (seleccionados.length > 0) {
                            return {
                                ...orden,
                                consolidado_vidrios: seleccionados,
                            };
                        }
                        return null;
                    })
                    .filter((orden) => orden != null); // Eliminar órdenes sin seleccionados

            // Validar si hay seleccionados
            if (this.ordenes_produccion_radicados_seleccionados.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos una referencia de vidrio.",
                });
                return false;
            }

            this.$nextTick(() => {
                $("#modalAsignarResponsable").modal("show");

                const $select = $("#sel_responsables_vidrio");

                // Destruir select2 si ya fue inicializado
                if ($select.hasClass("select2-hidden-accessible")) {
                    $select.select2("destroy");
                }

                // Inicializar select2 dentro del modal
                $select.select2({
                    dropdownParent: $("#modalAsignarResponsable"),
                });
            });
        },
GenerarExcelControlVidrio() {
    let ids = this.idsSeleccionados;

    // Validamos que idsSeleccionados sea un arreglo no vacío
    if (Array.isArray(ids) && ids.length > 0) {
        // Generamos el Excel con múltiples IDs
        window.open(
            `/GenerarExcelControlVidrio?ids=${ids.join(",")}`,
            "_blank"
        );
        return;
    }

    // Si no hay selección múltiple, validamos si hay un solo registro
    ids = this.registro?.id;

    if (!ids) {
        swal.fire({
            icon: "warning",
            title: "¡Alerta!",
            text: "Debe seleccionar al menos un consecutivo.",
            timer: 1500,
        });
        return false;
    }

    // Generamos el Excel con un solo ID
    window.open(
        `/GenerarExcelControlVidrio?ids=${ids}`,
        "_blank"
    );
},

    GenerarPdfVidrio() {
        window.scrollTo(0, 0);
        let ids= this.idsSeleccionados;
        if (ids.length == 0 || ids == null || ids == undefined) {
            swal.fire({
                icon: "warning",
                title: "¡Alerta!",
                text: "Debe seleccionar al menos un consecutivo.",
                timer: 1500,
            });
        } else{
            vue_global.ajax_peticion("GenerarPdfVidrio", ids, [
            (respuesta) => {
            this.ordenes_produccion_radicados = respuesta.ordenes_produccion_radicados;
            this.DescargarPDFVidriosMultiple();    
            },
        ]);
        }

    },

    DescargarPDFVidriosMultiple() {
        const data = this.ordenes_produccion_radicados;
        const FILAS_POR_PAGINA = 22;
        const fechaHoy = new Date();
        const fechaFormateada = fechaHoy.toISOString().split("T")[0];
        let contenidoHTML = "";
        let primeraPagina = true;
        let totalGlobalEsp = 0;
        let totalGlobalCantidad = 0;
        let totalGlobalAncho = 0;
        let totalGlobalAlto = 0;
        let totalGlobalMt2 = 0;
        let paginaActual = 1;

        for (const id_radicado in data) {
            const ordenes = data[id_radicado];
            console.log(ordenes, this.control_vidrio);

            let encabezado = this.control_vidrio.find(
                (control) => control.id_radicado == ordenes[0].id_radicado
            );

            console.log('Encabezado:', encabezado);

            let filasHTML = [];
            let filasActuales = 0;

            const agregarPagina = () => {
                contenidoHTML += `
                    <div class="pagina" style="${!primeraPagina ? "page-break-before: always;" : ""}; margin-bottom: 20px;">
                        <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                            <div style="text-align: left;">
                                <p style="margin: 0;">Control Vidrio</p>
                            </div>
                            <div style="text-align: center; margin-left:80px; flex-grow: 1;">
                                <p style="margin: 0;">Pagina: ${paginaActual}</p>
                            </div>
                            <div style="text-align: right;">
                                <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                            </div>
                        </div>
                        <div style="width: 95%; padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                            <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
                                <img src="http://localhost:8000/build/images/ventanar_logo_2.png" alt="Logo" style="width: 150px; height: auto;">
                            </div>
                            <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                                <p style="margin: 0; font-size: 12px"><strong>CONTROL VIDRIO</strong></p>
                                <p style="margin: 0; font-size: 14px; font-weight:bold;">${encabezado.consecutivo}</p>
                            </div>
                            <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>CODIGO:</strong> F-DES-003
                                </p>
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>VERSIÓN:</strong> 05
                                </p>
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>FECHA:</strong> 15-11-2022
                                </p>
                            </div>
                        </div>
                        <div style="width: 95%; display: flex;">
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>CONSECUTIVO: </strong>${encabezado.consecutivo}
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>FECHA CREACIÓN: </strong>${encabezado.fecha}
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px;">
                                        <strong>RADICADO: </strong>${encabezado.consecutivo_radicado}
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>OBRA: </strong>${encabezado.nombre_obra}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                            <div style="text-align: center;  width: 95%;">
                                <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">ORDENES PRODUCCIÓN</p>
                            </div>
                        </div>
                        <style>
                            th {
                                background-color: #f8f8f8;
                            }

                            tr:nth-child(even) {
                                background-color: #f8f8f8;
                                /* Color gris claro */
                            }

                            tr:nth-child(odd) {
                                background-color: #ffffff;
                                /* Color blanco */
                            }
                        </style>
                        <table border="1" style="width: 95%; text-align: center;">
                            <thead>
                                <tr style="text-align: center; background-color: #ffffff">
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px;  word-wrap: break-word;">COD ORDEN</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 40px; padding: 3px;">COMPOSICIÓN</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">COLOR</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">CANT.</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ANCHO</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ALTO</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">MT2</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">ESP.</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DT</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DESPACHO</th>
                                    <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">FECHA ENTREGA</th>
                                </tr>
                            </thead>
                        <tbody>
                            ${filasHTML.join("")}
                        </tbody>
                        </table>
                        <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
                            <div style="text-align: left;">
                                <p style="margin: 0;">Documento generado automáticamente</p>
                            </div>
                            <div style="text-align: right;">
                                <p style="margin: 0;">Skala - Sodeker SAS</p>
                            </div>
                        </div>
                    </div>
            `;
                paginaActual++;
                filasHTML = [];
                filasActuales = 0;
                primeraPagina = false;
            };

            ordenes.forEach((orden) => {
                const consolidados = orden.consolidado_vidrios;
                let subtotalEsp = 0;
                let subtotalCantidad = 0;
                let subtotalAncho = 0;
                let subtotalAlto = 0;
                let subtotalMt2 = 0;

                consolidados.forEach((item) => {
                    subtotalEsp += Number(item.esp || 0);
                    totalGlobalEsp += Number(item.esp || 0);
                    subtotalCantidad += Number(item.cantidad || 0);
                    totalGlobalCantidad += Number(item.cantidad || 0);
                    subtotalAncho += Number(item.ancho || 0);
                    totalGlobalAncho += Number(item.ancho || 0);
                    subtotalAlto += Number(item.alto || 0);
                    totalGlobalAlto += Number(item.alto || 0);
                    subtotalMt2 += Number(item.metros_cuadrados || 0);
                    totalGlobalMt2 += Number(item.metros_cuadrados || 0);
                    if (filasActuales === FILAS_POR_PAGINA) {
                        agregarPagina();
                    }

                    filasHTML.push(`
                    <tr>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">
                            ${item.orden_produccion || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.composicion || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.color || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.cantidad || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.ancho || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.alto || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.metros_cuadrados || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.esp || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.dt || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.despacho || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${item.fecha_entrega || ""}</td>
                    </tr>
                `);
                    filasActuales++;
                });

                // Espacio entre órdenes
                if (filasActuales < FILAS_POR_PAGINA) {
                    filasHTML.push(`
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">TOTAL: </td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalCantidad.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAncho.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAlto.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalMt2.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;"></td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                </tr>
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                </tr>
                `);
                    filasActuales += 2;
                }
            });

            // Rellenar filas vacías si quedan menos de 22
            while (filasActuales < FILAS_POR_PAGINA) {
                filasHTML.push(`
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                </tr>
            `);
                filasActuales++;
            }

            agregarPagina();
        }

        // Convertir a elemento DOM
        const contenedor = document.createElement("div");
        contenedor.innerHTML = contenidoHTML;
        this.GenerarPDFDesdeHTML(contenedor);
    },

        GenerarPDFDesdeHTML(div) {
            const opciones = {
                margin: [5, 10, 0, 10],
                filename: `Vidrios_${new Date().getTime()}.pdf`,
                image: {
                    type: 'jpeg',
                    quality: 0.98
                },
                html2canvas: {
                    scale: 2
                },
                jsPDF: {
                    unit: 'mm',
                    format: 'a4',
                    orientation: 'landscape'
                }
            };

            html2pdf().from(div).set(opciones).save();
        },

    async DescargarPDFVidrios() {
        
        window.scrollTo(0, 0);
        setTimeout(() => {
        return new Promise((resolve) => {
        
        const ordenes_produccion = this.ordenes_produccion_radicados;     
        console.log(ordenes_produccion);
        
        let consecutivo = this.registro.consecutivo;
        let fechaCreacion = this.registro.fecha;
        let radicado = this.registro.consecutivo_radicado;
        let obra = this.registro.nombre_obra;
        const fechaHoy = new Date();
        const fechaFormateada = fechaHoy.toISOString().split("T")[0];
        const fileName = `Vidrios_${fechaFormateada}.pdf`;
        const filasPorPagina = 22;
        let totalGlobalEsp = 0;
        let totalGlobalCantidad = 0;
        let totalGlobalAncho = 0;
        let totalGlobalAlto = 0;
        let totalGlobalMt2 = 0;
        let filaExtra;

                // 🔹 1. Generar filas de datos en HTML
                const generarFilasHTML = () => {
                    let filas = [];
                    ordenes_produccion.forEach((orden) => {
                        if (
                            !orden.consolidado_vidrios ||
                            orden.consolidado_vidrios.length === 0
                        )
                            return;
                        let subtotalEsp = 0;
                        let subtotalCantidad = 0;
                        let subtotalAncho = 0;
                        let subtotalAlto = 0;
                        let subtotalMt2 = 0;
                        orden.consolidado_vidrios.forEach((vidrio, index) => {
                            subtotalEsp += Number(vidrio.esp || 0);
                            totalGlobalEsp += Number(vidrio.esp || 0);
                            subtotalCantidad += Number(vidrio.cantidad || 0);
                            totalGlobalCantidad += Number(vidrio.cantidad || 0);
                            subtotalAncho += Number(vidrio.ancho || 0);
                            totalGlobalAncho += Number(vidrio.ancho || 0);
                            subtotalAlto += Number(vidrio.alto || 0);
                            totalGlobalAlto += Number(vidrio.alto || 0);
                            subtotalMt2 += Number(vidrio.metros_cuadrados || 0);
                            totalGlobalMt2 += Number(
                                vidrio.metros_cuadrados || 0
                            );
                            filas.push(`
                    <tr>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">
                            ${vidrio.orden_produccion || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.composicion || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.color || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.cantidad || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.ancho || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.alto || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.metros_cuadrados || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.esp || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.dt || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.despacho || ""}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; ">
                            ${vidrio.fecha_entrega || ""}</td>
                    </tr>
                    `);
                        });
                        // Fila total
                        filas.push(`
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">TOTAL: </td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalCantidad.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAncho.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalAlto.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${subtotalMt2.toLocaleString(
                        "es-CO"
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;"></td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                </tr>
                `);
                        filaExtra = `
                <tr>
                    <td style="font-size: 9px; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">TOTAL: </td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalCantidad.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalAncho.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalAlto.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${totalGlobalMt2.toLocaleString('es-CO')}</td>
                    <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;"></td>
                    <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                    <td style="font-size: 9px;  padding: 3px; word-wrap: break-word; font-weight: bold;">&nbsp;</td>
                </tr>
            `;

                        // Fila separadora
                        filas.push(`
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                </tr>
                `);
                    });

                    return filas;
                };

                // 🔹 2. Generar filas vacías en HTML
                const generarFilasVaciasHTML = (cantidad) => {
                    let vacias = [];
                    for (let i = 0; i < cantidad; i++) {
                        vacias.push(`
                <tr>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                </tr>
                `);
                    }
                    return vacias;
                };

                // 🔹 3. Generar contenido de cada página
                const generarContenidoPagina = (
                    filasHTML,
                    numeroPagina,
                    totalPaginas
                ) => {
                    const esUltima = numeroPagina === totalPaginas;
                    console.log(numeroPagina, totalPaginas, esUltima);
                    if (esUltima) {
                        filasHTML.push(filaExtra);
                    }
                    return `
                <div style="${!esUltima ? "page-break-after: always;" : ""}">
                    <div class="pagina">
                        <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                            <div style="text-align: left;">
                                <p style="margin: 0;">Control Vidrio</p>
                            </div>
                            <div style="text-align: center; margin-left:80px; flex-grow: 1;">
                                <p style="margin: 0;">Pagina: ${numeroPagina} de ${totalPaginas}</p>
                            </div>
                            <div style="text-align: right;">
                                <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                            </div>
                        </div>
                        <div style="width: 95%; padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                            <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
                                <img src="http://localhost:8000/build/images/ventanar_logo_2.png" alt="Logo" style="width: 150px; height: auto;">
                            </div>
                            <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                                <p style="margin: 0; font-size: 12px"><strong>CONTROL VIDRIO</strong></p>
                                <p style="margin: 0; font-size: 14px; font-weight:bold;">${consecutivo}</p>
                            </div>
                            <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>CODIGO:</strong> F-DES-003
                                </p>
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>VERSIÓN:</strong> 05
                                </p>
                                <p style="margin: 0; font-size: 9px;">
                                    <strong>FECHA:</strong> 15-11-2022
                                </p>
                            </div>
                        </div>
                        <div style="width: 95%; display: flex;">
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>CONSECUTIVO: </strong>${consecutivo}
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>FECHA CREACIÓN: </strong>${fechaCreacion}
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px;">
                                        <strong>RADICADO: </strong>${radicado}
                                    </p>
                                </div>
                            </div>
                            <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                                <div style="padding:10px;">
                                    <p style="margin: 0; font-size: 11px; ">
                                        <strong>OBRA: </strong>${obra}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                            <div style="text-align: center;  width: 95%;">
                                <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">ORDENES PRODUCCIÓN</p>
                            </div>
                        </div>
                        <style>
                            th {
                                background-color: #f8f8f8;
                            }

                            tr:nth-child(even) {
                                background-color: #f8f8f8;
                                /* Color gris claro */
                            }

                            tr:nth-child(odd) {
                                background-color: #ffffff;
                                /* Color blanco */
                            }
                        </style>
                        <table border="1" style="width: 95%; text-align: center;">
                            <thead>
                                <tr style="text-align: center; background-color: #ffffff">
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px;  word-wrap: break-word;">COD ORDEN</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 40px; padding: 3px;">COMPOSICIÓN</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">COLOR</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">CANT.</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ANCHO</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ALTO</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">MT2</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">ESP.</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DT</th>
                                    <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">DESPACHO</th>
                                    <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">FECHA ENTREGA</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${filasHTML.join("")}
                            </tbody>
                        </table>
                        <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
                            <div style="text-align: left;">
                                <p style="margin: 0;">Documento generado automáticamente</p>
                            </div>
                            <div style="text-align: right;">
                                <p style="margin: 0;">Skala - Sodeker SAS</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
                };

                // 🔹 4. Dividir las filas en páginas de 24
                const todasFilasHTML = generarFilasHTML();
                const paginasHTML = [];

                for (
                    let i = 0;
                    i < todasFilasHTML.length;
                    i += filasPorPagina
                ) {
                    let bloqueFilas = todasFilasHTML.slice(
                        i,
                        i + filasPorPagina
                    );

                    const faltan = filasPorPagina - bloqueFilas.length;
                    if (faltan > 0) {
                        const vaciasHTML = generarFilasVaciasHTML(faltan);
                        bloqueFilas = bloqueFilas.concat(vaciasHTML);
                    }

                    paginasHTML.push(bloqueFilas);
                }

                // 🔹 5. Armar todo el contenido HTML con plantilla por página
                const contenidoHTML = paginasHTML
                    .map((filas, index) =>
                        generarContenidoPagina(
                            filas,
                            index + 1,
                            paginasHTML.length
                        )
                    )
                    .join("");

                const divTemporal = document.createElement("div");
                divTemporal.innerHTML = contenidoHTML;

                // 🔹 6. Opciones PDF
                const opciones = {
                    margin: [5, 10, 0, 10],
                    filename: fileName,
                    image: { type: "jpeg", quality: 0.98 },
                    html2canvas: { scale: 2 },
                    jsPDF: {
                        unit: "mm",
                        format: "a4",
                        orientation: "landscape",
                    },
                };

                // 🔹 7. Generar el PDF
                html2pdf()
                    .from(divTemporal)
                    .set(opciones)
                    .toPdf()
                    .get("pdf")
                    .then(function (pdf) {
                        pdf.save(fileName);
                    });

        setTimeout(() => {
            resolve();
        }, 1000);
    });
    }, 300);
    },




        AsignarResponsablesMultiplesVidrio() {
            let ids_responsables = $("#sel_responsables_vidrio").val();

            // Validar que haya al menos un responsable seleccionado
            if (!ids_responsables || ids_responsables.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos un responsable.",
                });
                return false;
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
                    text: "¿Está seguro de asignar el responsable?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, asignar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registros = [];
                        this.buscando = false;

                        this.ordenes_produccion_radicados_seleccionados.forEach(
                            (orden) => {
                                orden.consolidado_vidrios.forEach((item) => {
                                    registros.push({
                                        ids_responsables,
                                        id_consolidado_vidrio: item.id,
                                    });
                                });
                            }
                        );

                        vue_global.ajax_peticion(
                            "AsignarResponsablesMultiplesVidrio",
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
                                        // Actualizar los responsables en los ítems originales
                                        this.ordenes_produccion_radicados_seleccionados.forEach(
                                            (ordenSel) => {
                                                ordenSel.consolidado_vidrios.forEach(
                                                    (itemSel) => {
                                                        const ordenOriginal =
                                                            this.ordenes_produccion_radicados.find(
                                                                (orden) =>
                                                                    orden.id ==
                                                                    itemSel.id_orden_produccion
                                                            );

                                                        if (ordenOriginal) {
                                                            const itemOriginal =
                                                                ordenOriginal.consolidado_vidrios.find(
                                                                    (item) =>
                                                                        item.id ==
                                                                        itemSel.id
                                                                );

                                                            if (itemOriginal) {
                                                                itemOriginal.ids_responsables =
                                                                    ids_responsables;

                                                                // Generar nombres de responsables
                                                                itemOriginal.nombres_responsables =
                                                                    ids_responsables
                                                                        .map(
                                                                            (
                                                                                id
                                                                            ) => {
                                                                                const operario =
                                                                                    this.operariosVidrio.find(
                                                                                        (
                                                                                            op
                                                                                        ) =>
                                                                                            op.id ==
                                                                                            id
                                                                                    );
                                                                                return operario
                                                                                    ? operario.name
                                                                                    : "";
                                                                            }
                                                                        )
                                                                        .filter(
                                                                            (
                                                                                name
                                                                            ) =>
                                                                                name !=
                                                                                ""
                                                                        )
                                                                        .join(
                                                                            " - "
                                                                        );
                                                            }
                                                        }
                                                    }
                                                );
                                            }
                                        );

                                        $("#modalAsignarResponsable").modal(
                                            "hide"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    watch: {
        ordenes_produccion_radicados: {
            handler(newVal, oldVal) {
                if (this.buscando) return;

                if (
                    this.hayCambiosDeValores(
                        newVal,
                        this.ordenes_produccion_radicadosold
                    )
                ) {
                    // Actualizar solo los campos de registros existentes (sin agregar ni quitar)
                    const mapaNew = {};
                    newVal.forEach((item) => {
                        mapaNew[item.id] = item;
                    });

                    this.ordenes_produccion_radicadosold =
                        this.ordenes_produccion_radicadosold.map((itemOld) => {
                            const itemNew = mapaNew[itemOld.id];
                            if (!itemNew) return itemOld; // si no está en newVal, no tocarlo

                            return JSON.parse(JSON.stringify(itemNew)); // actualizar con los datos nuevos
                        });
                }
            },
            deep: true,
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
        mostrarBtnFinalizar() {
            for (let orden of this.ordenes_produccion_radicados) {
                for (let item of orden.consolidado_vidrios) {
                    if (
                        item.seleccionado &&
                        (!item.ids_responsables ||
                            item.ids_responsables.length == 0)
                    ) {
                        return false; // al menos uno no tiene responsables
                    }
                }
            }
            return true; // todos los seleccionados tienen al menos un responsable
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
