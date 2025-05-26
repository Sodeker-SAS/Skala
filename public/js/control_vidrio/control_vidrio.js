let vue_control_vidrio = new Vue({
    el: "#app",
    data: {
        control_vidrio: [],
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

        // Buscar() {
        //     let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();
        //     if (dato == "") {
        //         console.log("vacio");

        //         this.ordenes_produccion_radicados =
        //             this.ordenes_produccion_radicadosold;
        //         return false;
        //     }

        //     let numeroDato = parseFloat(
        //         dato.replace(".", "").replace(",", ".")
        //     );
        //     let esNumeroDato = !isNaN(numeroDato);

        //     // if (this.ordenes_produccion_radicadosold.length == 0) {
        //     //     this.ordenes_produccion_radicadosold = JSON.parse(
        //     //         JSON.stringify(this.ordenes_produccion_radicados)
        //     //     );
        //     // }

        //     // const registros = this.ordenes_produccion_radicadosold;
        //     //registro sea un copia de ordenes_produccion_radicadosold
        //     const registros = JSON.parse(
        //         JSON.stringify(this.ordenes_produccion_radicadosold)
        //     );

        //     const filtrados = registros
        //         .map((registro) => {
        //             const consolidadosFiltrados =
        //                 registro.consolidado_vidrios.filter((item) => {
        //                     return Object.entries(item).some(([key, valor]) => {
        //                         if (valor == null || typeof valor == "object")
        //                             return false;

        //                         const valorStr = valor.toString().toLowerCase();

        //                         // Coincidencia textual
        //                         if (valorStr.includes(dato)) return true;

        //                         // Coincidencia numérica parcial
        //                         if (esNumeroDato) {
        //                             let valorNum = parseFloat(
        //                                 valor.toString().replace(",", ".")
        //                             );
        //                             if (!isNaN(valorNum)) {
        //                                 return valorNum
        //                                     .toString()
        //                                     .includes(numeroDato.toString());
        //                             }
        //                         }

        //                         return false;
        //                     });
        //                 });

        //             if (consolidadosFiltrados.length > 0) {
        //                 return {
        //                     ...registro,
        //                     consolidado_vidrios: consolidadosFiltrados,
        //                 };
        //             }

        //             return null;
        //         })
        //         .filter((registro) => registro != null);

        //     this.ordenes_produccion_radicados = filtrados;
        // },

        hayCambiosDeValores(arr1, arr2) {
            // Convertimos arr2 a un mapa por id para acceso rápido
            const mapaOld = {};
            arr2.forEach((item) => {
                mapaOld[item.id] = item;
            });

            for (let nuevo of arr1) {
                const original = mapaOld[nuevo.id];
                if (!original) {
                    // El nuevo item no existía en el original (no eliminar, pero es cambio)
                    return true;
                }

                // Comparar todas las propiedades excepto consolidado_vidrios
                for (let key of Object.keys(nuevo)) {
                    if (key == "consolidado_vidrios") continue;
                    if (nuevo[key] != original[key]) {
                        return true;
                    }
                }

                // Comparar consolidado_vidrios por id
                const consNew = nuevo.consolidado_vidrios || [];
                const consOld = original.consolidado_vidrios || [];

                const mapaConsOld = {};
                consOld.forEach((c) => {
                    mapaConsOld[c.id] = c;
                });

                for (let cNew of consNew) {
                    const cOld = mapaConsOld[cNew.id];
                    if (!cOld) continue; // No eliminamos, solo ignoramos
                    for (let key of Object.keys(cNew)) {
                        if (cNew[key] != cOld[key]) {
                            return true;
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
