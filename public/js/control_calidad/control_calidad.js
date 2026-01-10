let vue_control_calidad = new Vue({
    el: "#app",
    data: {
        isMobile: false,
        mostrarFiltros: false,
        todos_seleccionados: false,
        btnMostrar: "",
        tipoUser: "",
        tipo: "",
        estadoActivo: "creado",
        control_calidad: [],
        control_calidadold: [],
        obras: [],
        operariosSupervisores: [],
        ordenes_produccion_radicados: [],
        ordenes_produccion_radicadosold: [],
        ordenes_produccion_radicados_seleccionadas: [],
        formulario_calidad: [],
        formulario_calidad_orden: [],
        ordenesSelecionadasEtiquetas: [],
        registro: {
            nombre_obra: "",
            consecutivo_radicado: "",
            consecutivo: "",
            fecha: "",
            estado: "",
            id: "",
            adjuntos: [],
        },
        registroOrden: {},
        evitarCambioResponsable: false,
        buscarAdjuntos: false,
        mostrarComponenteAdjuntos: false,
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
            this.$nextTick(() => {
                $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                $('[data-bs-toggle="tooltip"]').tooltip();
            });
        },
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                },
            ]);
        },
        ListarControlCalidad() {
            this.control_calidad = [];
            this.control_calidadold = [];
            vue_global.ajax_peticion("ListarControlCalidad", null, [
                (respuesta) => {
                    this.control_calidad = respuesta.control_calidad;
                    this.control_calidadold = respuesta.control_calidad;
                    this.operariosSupervisores =
                        respuesta.operariosSupervisores;
                    this.$nextTick(() => {
                        this.CambiarNav(this.estadoActivo);
                        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                        $('[data-bs-toggle="tooltip"]').tooltip();
                    });
                },
            ]);
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_calidad = [];

            if (!Array.isArray(this.control_calidadold)) {
                console.warn(
                    "control_calidadold no está definido o no es un array"
                );
                this.control_calidadold = [];
            }

            let filtrado = [];

            switch (this.estadoActivo) {
                case "en_proceso":
                    filtrado = this.control_calidadold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "creado":
                    filtrado = this.control_calidadold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "finalizado":
                    filtrado = this.control_calidadold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "todos":
                    filtrado = this.control_calidadold.slice(); // copiar todo
                    break;
            }

            // Ordenar por consecutivo numéricamente
            filtrado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_calidad = filtrado;
        },
        FiltrarOrdenesCalidad() {
            let id_radicado = $("#sel_obra").val();
            console.log(id_radicado);

            let consecutivo_radicado =
                $("#txt_cod_rad_filtro").val()?.toLowerCase() || "";
            this.estadoActivo = "todos";

            let resultado = [];

            if (id_radicado != "todos" || consecutivo_radicado != "") {
                resultado = this.control_calidadold.filter((item) => {
                    let cumpleIdRadicado =
                        id_radicado != "todos"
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
                console.log("entro");

                resultado = this.control_calidadold.slice(); // copia completa
            }

            // Ordenar por consecutivo como número
            resultado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_calidad = resultado;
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
        MostrarControlCalidad(id, tipo) {
            this.LimpiarRegistro();
            let registro = {
                id: id,
            };
            //buscar en this.control_calidad y llenar this.registro con un find o filter
            this.registro = this.control_calidad.find(
                (control) => control.id == id
            );
            this.ordenes_produccion_radicados = [];
            this.ordenes_produccion_radicadosold = [];
            this.mostrarFiltros = false;
            vue_global.ajax_peticion("MostrarControlCalidad", registro, [
                (respuesta) => {
                    this.btnMostrar = "Ver";
                    this.todos_seleccionados = false;
                    this.ordenes_produccion_radicados =
                        respuesta.ordenes_produccion_radicados;

                    this.ordenes_produccion_radicadosold = JSON.parse(
                        JSON.stringify(respuesta.ordenes_produccion_radicados)
                    );
                    if (tipo == "movil") {
                        $("#listado-control-calidad-movil").css(
                            "display",
                            "none"
                        );
                        $("#listado-control-calidad-lines").css("display", "");
                    } else {
                        $("#listado-control-calidad").css("display", "none");
                        $("#listado-control-calidad-lines").css("display", "");
                    }
                    this.$nextTick(() => {
                        this.evitarCambioResponsable = true; // ACTIVAR la bandera
                        //necesito que recorrar ordenes_produccion_radciados si el estado es diferente a a dos seleccione el responsable en el select con el id sel_responsables_calidad + id
                        this.ordenes_produccion_radicados.forEach((orden) => {
                            if (
                                orden.estado_calidad != 2 &&
                                orden.estado_ensamble == 2
                            ) {
                                let selectId =
                                    "sel_responsables_calidad" + orden.id;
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
                        $(".select2").select2({
                            dropdownParent: $("#listado-control-calidad-lines"),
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
        AbrirOffCanvasControlCalidad(orden, tipo) {
            this.registroOrden = {};
            this.tipo = tipo;
            $("#canvasControlCalidad").offcanvas("show");
            this.formulario_calidad_orden = [];
            if (orden.formulario_calidad == null) {
                // Si es null, cargar todos los formularios activos
                this.formulario_calidad_orden = this.formulario_calidad
                    .filter((formulario) => formulario.estado == 1)
                    .map((formulario) => ({
                        ...formulario,
                        si: 0,
                        no: 0,
                        no_aplica: 0,
                        novedades: "",
                    }));
            } else {
                let formulario_calidad = JSON.parse(
                    orden.formulario_calidad || "[]"
                );
                this.formulario_calidad_orden = formulario_calidad;
            }
            this.$nextTick(() => {
                this.registroOrden = JSON.parse(JSON.stringify(orden));
                $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                $('[data-bs-toggle="tooltip"]').tooltip();
            });
        },
        ListarFormularioCalidad() {
            this.formulario_calidad = [];
            vue_global.ajax_peticion(
                "ListarFormularioCalidad",
                { modulo: "control-calidad" },
                [
                    (respuesta) => {
                        this.formulario_calidad = respuesta.formulario_calidad;
                    },
                ]
            );
        },
        AsignarResponsableCalidad(orden) {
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
                        let registro = {
                            id_orden: orden.id,
                            ids_responsables: ids_responsable,
                            codigos_supervisores:
                                orden.codigos_supervisores || "",
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableCalidad",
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
                                        orden.estado_calidad = 1; // Asignado
                                        orden.nuevoResponsable = false;
                                        // Actualizar el old también
                                        let ordenOld =
                                            this.ordenes_produccion_radicadosold.find(
                                                (o) => o.id == orden.id
                                            );
                                        if (ordenOld) {
                                            ordenOld.estado_calidad = 1; // Asignado
                                            ordenOld.nuevoResponsable = false;
                                            ordenOld.responsables =
                                                ids_responsable;
                                            ordenOld.codigos_supervisores =
                                                orden.codigos_supervisores;
                                        }
                                        $("#canvasControlCalidad").offcanvas(
                                            "hide"
                                        );
                                        this.ListarControlCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ObtenerDatosXSupervisor(id_orden, ids_responsables) {
            console.log("ObtenerDatosXSupervisor", id_orden, ids_responsables);

            let orden = this.ordenes_produccion_radicados.find(
                (orden) => orden.id == id_orden
            );
            if (!orden) return;

            let idsArray = ids_responsables
                .map((id) => parseInt(id))
                .filter(Boolean);
            let ordenOld = this.ordenes_produccion_radicadosold.find(
                (o) => o.id == id_orden
            );
            let idsAnteriores = Array.isArray(ordenOld?.responsables)
                ? ordenOld.responsables
                : [];

            let nuevos = [...idsArray].sort().join(",");
            let anteriores = [...idsAnteriores].sort().join(",");

            // Asignar nuevos responsables
            orden.responsables = idsArray;

            let supervisoresSeleccionados = this.operariosSupervisores.filter(
                (supervisor) => idsArray.includes(supervisor.id)
            );

            let codigos = supervisoresSeleccionados
                .map((supervisor) =>
                    this.obtenerLetrasInicialesPalabras(supervisor.name, 2)
                )
                .join(",");

            let nombres = supervisoresSeleccionados
                .map((s) => s.name)
                .join(" - ");

            // Asignar códigos y nombres
            orden.codigos_supervisores = codigos;

            orden.nombres_responsables = nombres;

            // Evaluar si hay cambios con respecto al estado original
            if (
                (nuevos != anteriores && idsArray.length > 0) ||
                (anteriores.length > 0 && idsArray.length == 0)
            ) {
                orden.nuevoResponsable = true;
            } else {
                orden.nuevoResponsable = false;
            }
        },

        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(
                palabra,
                cantidadLetras
            );
        },
        Volver(tipo) {
            this.btnMostrar = "";
            if (tipo == "movil") {
                $("#listado-control-calidad-movil").css("display", "");
                $("#listado-control-calidad-lines").css("display", "none");
            } else {
                $("#listado-control-calidad").css("display", "");
                $("#listado-control-calidad-lines").css("display", "none");
            }
        },
        seleccionarOpcion(item, opcion, event) {
            const isChecked = event.target.checked;

            // Resetear todos a 0 si se desmarca la única seleccionada
            if (!isChecked) {
                // Si la opción actual es la única activa
                const totalSeleccionados =
                    (item.si ? 1 : 0) +
                    (item.no ? 1 : 0) +
                    (item.no_aplica ? 1 : 0);
                if (totalSeleccionados == 1) {
                    item.si = 0;
                    item.no = 0;
                    item.no_aplica = 0;
                    item.novedades = ""; // Limpiar novedades si se desmarca la única opción
                    return;
                }
            }

            // Si se marca una opción, desmarcar las otras
            if (isChecked) {
                if (opcion == "si") {
                    item.si = 1;
                    item.no = 0;
                    item.no_aplica = 0;
                    item.novedades = ""; // Limpiar novedades si se marca "Sí"
                } else if (opcion == "no") {
                    item.si = 0;
                    item.no = 1;
                    item.no_aplica = 0;
                } else if (opcion == "no_aplica") {
                    item.si = 0;
                    item.no = 0;
                    item.no_aplica = 1;
                    item.novedades = ""; // Limpiar novedades si se marca "No aplica"
                }
            }
        },
        GuardarControlMaterial() {
            let tieneNo = false;
            for (let i = 0; i < this.formulario_calidad_orden.length; i++) {
                let formulario = this.formulario_calidad_orden[i];

                // Caso 1: No se ha seleccionado ninguna opción
                if (
                    formulario.si == 0 &&
                    formulario.no == 0 &&
                    formulario.no_aplica == 0
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Debe seleccionar una opción en: ${formulario.descripcion}.`,
                    });
                    return false;
                }

                // Caso 2: Se seleccionó "No" pero no hay observación
                if (
                    formulario.no == 1 &&
                    (!formulario.novedades || formulario.novedades.trim() == "")
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Debe ingresar una observación en: ${formulario.descripcion}.`,
                    });
                    return false;
                }
                if (formulario.no == 1) {
                    tieneNo = true;
                }
            }
            if (
                this.registroOrden.ubicacion == "" ||
                this.registroOrden.ubicacion == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por Favor, Ingrese Ubicación",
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
                    text: "¿Está seguro de guardar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, guardar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: this.registroOrden.id,
                            formulario_calidad: this.formulario_calidad_orden,
                            ubicacion: this.registroOrden.ubicacion,
                            marca_bodega:
                                this.registroOrden.marca_bodega == true ? 1 : 0,
                            observaciones: this.registroOrden.observaciones,
                            origen: this.registroOrden.origen,
                            modulo: "control-calidad",
                        };
                        vue_global.ajax_peticion(
                            "GuardarControlMaterial",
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
                                        let orden =
                                            this.ordenes_produccion_radicados.find(
                                                (orden) =>
                                                    orden.id ==
                                                    this.registroOrden.id
                                            );

                                        let ordenOld =
                                            this.ordenes_produccion_radicadosold.find(
                                                (orden) =>
                                                    orden.id ==
                                                    this.registroOrden.id
                                            );

                                        if (orden) {
                                            orden.estado_calidad =
                                                respuesta.estadoActual;
                                            orden.formulario_calidad =
                                                respuesta.descripcionJson;
                                            orden.ubicacion =
                                                this.registroOrden.ubicacion;
                                            orden.marca_bodega =
                                                this.registroOrden.marca_bodega;
                                            orden.observaciones =
                                                this.registroOrden.observaciones;
                                            if (tieneNo && orden.origen == 2) {
                                                orden.estado_silicona = 3;
                                            } else if (tieneNo) {
                                                orden.estado_ensamble = 3;
                                            }
                                        }

                                        if (ordenOld) {
                                            ordenOld.estado_calidad =
                                                respuesta.estadoActual;
                                            ordenOld.formulario_calidad =
                                                respuesta.descripcionJson;
                                            ordenOld.ubicacion =
                                                this.registroOrden.ubicacion;
                                            ordenOld.marca_bodega =
                                                this.registroOrden.marca_bodega;
                                            ordenOld.observaciones =
                                                this.registroOrden.observaciones;
                                            if (
                                                tieneNo &&
                                                ordenOld.origen == 2
                                            ) {
                                                ordenOld.estado_silicona = 3;
                                            } else if (tieneNo) {
                                                ordenOld.estado_ensamble = 3;
                                            }
                                        }

                                        $("#canvasControlCalidad").offcanvas(
                                            "hide"
                                        );
                                        this.ListarControlCalidad();
                                    }
                                },
                            ]
                        );
                    }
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
                    item.estado_calidad != 2 &&
                    item.estado_ensamble == 2 &&
                    (item.origen != 2 || item.estado_silicona == 2)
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
                    // const seleccionado =
                    //     (item.estado_ensamble == 2 &&
                    //     item.estado_calidad != 2 &&
                    //     item.actividad != 0 &&
                    //     (item.origen != 2 || item.estado_silicona == 2)) || this.tipoUser == 'admin'
                    //         ? this.todos_seleccionados
                    //         : false;
                    const seleccionado = this.todos_seleccionados;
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
        AsignarResponsableMultiple() {
            let responsables = $("#sel_asignar_responsables")
                .val()
                .map((id) => parseInt(id));
            let codigo_supervisor = null;

            let supervisoresSeleccionados = this.operariosSupervisores.filter(
                (supervisor) => responsables.includes(supervisor.id)
            );

            codigo_supervisor = supervisoresSeleccionados
                .map((supervisor) =>
                    this.obtenerLetrasInicialesPalabras(supervisor.name, 2)
                )
                .join(",");

            console.log(
                "Supervisores seleccionados:",
                supervisoresSeleccionados
            );
            console.log("Código supervisor:", codigo_supervisor);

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
                            codigo_supervisor: codigo_supervisor,
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableMultiple",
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
                                            $("#sel_responsables_calidad" + id)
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
                                                    orden.estado_calidad = 1;
                                                    orden.nuevoResponsable = false;
                                                }
                                                if (ordenOld) {
                                                    ordenOld.estado_calidad = 1;
                                                    ordenOld.nuevoResponsable = false;
                                                    ordenOld.responsables =
                                                        responsables;
                                                    ordenOld.codigo_supervisor =
                                                        codigo_supervisor;
                                                }
                                            }, 200);
                                        }
                                        //cerrar el modal
                                        $("#modalAsignarResponsable").modal(
                                            "hide"
                                        );
                                        this.ordenes_produccion_radicados_seleccionadas =
                                            [];
                                        this.ListarControlCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
            this.$nextTick(() => {
                // Destruir cualquier instancia previa de Select2
                $(".select2Filtro").each(function () {
                    if ($(this).hasClass("select2-hidden-accessible")) {
                        $(this).select2("destroy");
                    }
                });
                $(".select2Filtro").select2({
                    dropdownParent: $("#filtros"),
                });
            });
        },
        Buscar() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase().trim();

            if (dato == "") {
                this.ordenes_produccion_radicados =
                    this.ordenes_produccion_radicadosold;
                this.$nextTick(() => {
                    this.ordenes_produccion_radicados.forEach((orden) => {
                        if (orden.estado_calidad != 2) {
                            let selectId =
                                "sel_responsables_calidad" + orden.id;
                            let selectElement =
                                document.getElementById(selectId);
                            if (selectElement) {
                                $(selectElement).val(orden.responsables || []);
                                $(selectElement).trigger("change");
                            }
                        }
                    });
                    // Destruir cualquier instancia previa de Select2
                    $(".select2").each(function () {
                        if ($(this).hasClass("select2-hidden-accessible")) {
                            $(this).select2("destroy");
                        }
                    });

                    // Volver a inicializar Select2
                    $(".select2").select2({
                        dropdownParent: $("#listado-control-calidad-lines"),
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
                } else if (persona.estado_ensamble != 2) {
                    estado = "pendiente en ensamble";
                } else if (
                    persona.estado_calidad == 2 &&
                    persona.estado_ensamble == 2 &&
                    persona.actividad != 0
                ) {
                    estado = "finalizado";
                } else if (
                    (!persona.estado_calidad ||
                        persona.estado_calidad == 0 ||
                        persona.estado_calidad == 1) &&
                    persona.estado_ensamble == 2 &&
                    persona.actividad != 0
                ) {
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
                    if (orden.estado_calidad != 2) {
                        let selectId = "sel_responsables_calidad" + orden.id;
                        let selectElement = document.getElementById(selectId);
                        if (selectElement) {
                            $(selectElement).val(orden.responsables || []);
                            $(selectElement).trigger("change");
                        }
                    }
                });
                // Destruir cualquier instancia previa de Select2
                $(".select2").each(function () {
                    if ($(this).hasClass("select2-hidden-accessible")) {
                        $(this).select2("destroy");
                    }
                });

                // Volver a inicializar Select2
                $(".select2").select2({
                    dropdownParent: $("#listado-control-calidad-lines"),
                });
            });
        },
        getClass(item) {
            if (item.si == 1) return "form-check-success";
            if (item.no == 1) return "form-check-danger";
            return "form-check-info";
        },
        getClasRadicado() {
            //necesitoque busque en this.ordenes_produccion_radicados y me devuelva la clase
            //aegun las siguientes condiciones, si todos los estadoi_corte estan en 2, devolvera accordion-success,
            //pero si esta en null y o en 1 devolver warning
            let estado = this.ordenes_produccion_radicados.every(
                (item) => item.estado_calidad == 2 || item.actividad == 0
            );
            if (estado) {
                return "accordion-success";
            }
            return "accordion-warning";
        },
        ListarDatosIniciales() {
            vue_global.ajax_peticion(
                "ListarOrdenesProduccionRadicadosFiltro",
                null,
                [
                    (respuesta) => {
                        this.obras = respuesta.obras;
                    },
                ]
            );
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
                modulo: "control-calidad",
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
        // Requiere jsPDF y html2canvas disponibles globalmente (html2pdf ya trae html2canvas)
        // async  GenerarPdfEtiquetas() {
        //     // Buscar los códigos en el array de ordenes_produccion_radicadosold donde el campo 'seleccionado' sea true
        //     // y tomar el campo 'orden_produccion' para el código
        //     const codigos = (this.ordenes_produccion_radicadosold || [])
        //         .filter(item => item.seleccionado == true)
        //         .map(item => item.orden_produccion);

        //     // 50 mm a puntos (pt)
        //     const PT_50MM = 141.732;
        //     // ====== STYLES ======
        //     const estilos = `
        //     <style>
        //       :root {
        //         --offsetY: -1.1mm;   /* mueve todo el bloque hacia arriba/abajo */
        //         --gap: 1.5mm;        /* espacio entre logo, QR, código y marca */
        //       }

        //       *{margin:0;padding:0;box-sizing:border-box}
        //       .pagina-etiqueta{
        //         position: relative;
        //         width: 50mm; height: 50mm;
        //         background:#fff; overflow:hidden;
        //       }
        //       .etiqueta{
        //         position:absolute; inset:0;
        //         display:flex; justify-content:center; align-items:center;
        //         overflow:hidden;
        //       }
        //       .etiqueta-content{
        //         display:flex; flex-direction:column;
        //         justify-content:center; align-items:center; text-align:center;
        //         gap: var(--gap);
        //         transform: translateY(var(--offsetY));
        //       }
        //       .logo{ width:35mm; max-height:7.5mm; object-fit:contain; display:block; }
        //       .qr{ width:32mm; height:29mm; object-fit:contain; display:block; }
        //       .codigo{ font-size:13px; line-height:1; letter-spacing:.4px; }
        //       .marca{
        //         font-size:9px;  line-height:1;
        //         letter-spacing:.3px;             /* si la térmica imprime muy claro, quita esta línea */
        //         /* color:#000; */        /* por si prefieres 100% negro */
        //       }
        //     </style>
        //   `;

        //     // ====== STAGE OCULTO ======
        //     const stage = document.createElement("div");
        //     stage.style.position = "fixed";
        //     stage.style.left = "-10000px";   // fuera del viewport
        //     stage.style.top = "0";
        //     stage.style.opacity = "0";       // invisible
        //     stage.style.pointerEvents = "none";
        //     stage.innerHTML = `
        //     ${estilos}
        //     <div class="pagina-etiqueta">
        //         <div class="etiqueta">
        //             <div class="etiqueta-content">
        //                 <img class="logo" alt="Logo">
        //                 <img class="qr" alt="QR">
        //                 <div class="codigo"></div>
        //                 <div class="marca">Sodeker SAS</div>
        //             </div>
        //         </div>
        //     </div>
        //     `;
        //     document.body.appendChild(stage);

        //     const pagina = stage.querySelector(".pagina-etiqueta");
        //     const imgLogo = stage.querySelector(".logo");
        //     const imgQR   = stage.querySelector(".qr");
        //     const divCodigo = stage.querySelector(".codigo");

        //     // ====== PRECARGAR LOGO UNA VEZ ======
        //     const loadImage = (src) =>
        //     new Promise((res, rej) => {
        //         const im = new Image();
        //         im.crossOrigin = "anonymous";
        //         im.onload = () => res(im);
        //         im.onerror = rej;
        //         im.src = src;
        //     });

        //     const logoSrc = "/build/images/ventanar_logo_2.png";
        //     const logo = await loadImage(logoSrc);
        //     imgLogo.src = logo.src;

        //     // ====== INICIALIZAR PDF ======
        //     const { jsPDF } = window.jspdf || {};
        //     const doc = new jsPDF({
        //     unit: "pt",
        //     format: [PT_50MM, PT_50MM],
        //     orientation: "portrait",
        //     compress: true,
        //     });

        //     for (let i = 0; i < codigos.length; i++) {
        //     const code = codigos[i];

        //     // Cargar QR de este código (mejor esperar carga → evita re-render lento)
        //     const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=${encodeURIComponent(code)}&format=png`;
        //     const qrImg = await loadImage(qrUrl);
        //     imgQR.src = qrImg.src;
        //     divCodigo.textContent = code;

        //     // Render rápido (scale=2). Sube a 3 si necesitas más nitidez.
        //     const canvas = await html2canvas(pagina, {
        //         scale: 2,
        //         useCORS: true,
        //         backgroundColor: "#ffffff",
        //         scrollX: 0,
        //         scrollY: 0,
        //     });

        //     const imgData = canvas.toDataURL("image/jpeg", 0.92);
        //     if (i > 0) doc.addPage([PT_50MM, PT_50MM], "portrait");
        //     doc.addImage(imgData, "JPEG", 0, 0, PT_50MM, PT_50MM);
        //     }

        //     // Limpieza y descarga
        //     document.body.removeChild(stage);
        //     const fecha = new Date().toISOString().split("T")[0];
        //     doc.save(`Etiquetas_${fecha}.pdf`);
        // }
        // async GenerarPdfEtiquetas() {
        //     const codigos = (this.ordenes_produccion_radicadosold || [])
        //         .filter(i => i.seleccionado == true)
        //         .map(i => i.orden_produccion);

        //     const PT_50MM = 141.732;

        //     const estilos = `
        //         <style>
        //             :root{
        //                 --offsetY: -1.1mm;   /* bloque central */
        //                 --gap: 1.5mm;
        //                 --brandShiftY: 7.5mm;  /* ↑ mueve la marca hacia ARRIBA; sube/baja este valor */
        //             }

        //             *{margin:0;padding:0;box-sizing:border-box}
        //             .pagina-etiqueta{
        //                 position: relative; width:50mm; height:50mm;
        //                 background:#fff; overflow:hidden;
        //             }
        //             .etiqueta{
        //                 position:absolute; inset:0;
        //                 display:flex; justify-content:center; align-items:center;
        //                 overflow:hidden;
        //             }
        //             .etiqueta-content{
        //                 display:flex; flex-direction:column;
        //                 justify-content:center; align-items:center; text-align:center;
        //                 gap: var(--gap);
        //                 transform: translateY(var(--offsetY));
        //             }
        //             .logo{ width:35mm; max-height:7.5mm; object-fit:contain; display:block; }
        //             .qr{ width:32mm; height:32mm; object-fit:contain; display:block; }
        //             .codigo{ font-size:13px; line-height:1; letter-spacing:.4px; }

        //             /* Marca lateral derecha, centrada verticalmente */
        //             .marca-lateral{
        //                 position: absolute;
        //                 top: calc(50% - var(--brandShiftY)); /* centrada menos el desplazamiento */
        //                 right: 2.5mm;                        /* acércala/sepárala del borde derecho */
        //                 transform: translateY(-50%) rotate(-90deg);
        //                 transform-origin: 100% 50%;
        //                 font-size: 10px; line-height: 1; letter-spacing: .3px;
        //                 white-space: nowrap;                 /* evita cortes en vertical */
        //             }
        //         </style>
        //     `;

        //     // Stage oculto
        //     const stage = document.createElement("div");
        //         stage.style.position = "fixed";
        //         stage.style.left = "-10000px";
        //         stage.style.top = "0";
        //         stage.style.opacity = "0";
        //         stage.style.pointerEvents = "none";
        //         stage.innerHTML = `
        //         ${estilos}
        //         <div class="pagina-etiqueta">
        //             <div class="etiqueta">
        //             <div class="etiqueta-content">
        //                 <img class="logo" alt="Logo">
        //                 <img class="qr" alt="QR">
        //                 <div class="codigo"></div>
        //             </div>
        //             <div class="marca-lateral">Sodeker SAS</div>
        //             </div>
        //         </div>
        //     `;
        //     document.body.appendChild(stage);

        //     const pagina    = stage.querySelector(".pagina-etiqueta");
        //     const imgLogo   = stage.querySelector(".logo");
        //     const imgQR     = stage.querySelector(".qr");
        //     const divCodigo = stage.querySelector(".codigo");

        //     const loadImage = (src) => new Promise((res, rej) => {
        //     const im = new Image();
        //     im.crossOrigin = "anonymous";
        //     im.onload = () => res(im);
        //     im.onerror = rej;
        //     im.src = src;
        //     });

        //     const logo = await loadImage("/build/images/ventanar_logo_2.png");
        //     imgLogo.src = logo.src;

        //     const { jsPDF } = window.jspdf || {};
        //     const doc = new jsPDF({
        //     unit: "pt",
        //     format: [PT_50MM, PT_50MM],
        //     orientation: "portrait",
        //     compress: true,
        //     });

        //     for (let i = 0; i < codigos.length; i++) {
        //     const code = codigos[i];
        //     const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=${encodeURIComponent(code)}&format=png`;
        //     const qrImg = await loadImage(qrUrl);
        //     imgQR.src = qrImg.src;
        //     divCodigo.textContent = code;

        //     const canvas = await html2canvas(pagina, {
        //         scale: 2,
        //         useCORS: true,
        //         backgroundColor: "#ffffff",
        //         scrollX: 0,
        //         scrollY: 0,
        //     });

        //     const imgData = canvas.toDataURL("image/jpeg", 0.92);
        //     if (i > 0) doc.addPage([PT_50MM, PT_50MM], "portrait");
        //     doc.addImage(imgData, "JPEG", 0, 0, PT_50MM, PT_50MM);
        //     }

        //     document.body.removeChild(stage);
        //     const fecha = new Date().toISOString().split("T")[0];
        //     doc.save(`Etiquetas_${fecha}.pdf`);
        // }
        async GenerarPdfEtiquetas() {
            // ===== Resolver librerías ya cargadas =====
            const jsPDFCtor =
                (window.jspdf && window.jspdf.jsPDF) || window.jsPDF || null;
            const h2c =
                window.html2canvas || window.html2canvas?.default || null;
            const QRCodeLib = window.QRCode || window.qrcode || null;

            if (!jsPDFCtor || !h2c || !QRCodeLib) {
                console.error("Faltan librerías:", {
                    jsPDF: !!jsPDFCtor,
                    html2canvas: !!h2c,
                    QR: !!QRCodeLib,
                });
                alert(
                    "Aún no están disponibles jsPDF/html2canvas/QR. Verifica el ORDEN de los <script> CDN (colócalos antes de tu bundle y con defer)."
                );
                return;
            }

            // === Helpers de sincronización ===
            function setImgAndWait(img, src) {
                return new Promise((resolve, reject) => {
                    const onload = () => {
                        cleanup();
                        resolve();
                    };
                    const onerror = (e) => {
                        cleanup();
                        reject(e);
                    };
                    const cleanup = () => {
                        img.removeEventListener("load", onload);
                        img.removeEventListener("error", onerror);
                    };
                    img.addEventListener("load", onload, { once: true });
                    img.addEventListener("error", onerror, { once: true });
                    img.src = src;
                    // En navegadores modernos, decode() asegura que está decodificada para pintar
                    if (typeof img.decode === "function") {
                        img.decode()
                            .then(() => {})
                            .catch(() => {}); // no reemplaza los eventos, solo ayuda
                    }
                });
            }
            const nextPaint = () =>
                new Promise((r) =>
                    requestAnimationFrame(() => requestAnimationFrame(r))
                );

            // === Helper: DataURL del QR con la lib que haya ===
            async function getQrDataUrl(text, opts = {}) {
                const widthPx = opts.width || 600;
                const ecLevel = opts.errorCorrectionLevel || "M";

                // 1) qrcode (soldair) con toDataURL
                if (QRCodeLib && typeof QRCodeLib.toDataURL === "function") {
                    return await QRCodeLib.toDataURL(text, {
                        errorCorrectionLevel: ecLevel,
                        margin: 1,
                        width: widthPx,
                        color: { dark: "#000000", light: "#FFFFFF" },
                    });
                }
                // 2) qrcode (soldair) con toCanvas
                if (QRCodeLib && typeof QRCodeLib.toCanvas === "function") {
                    const cv = document.createElement("canvas");
                    await QRCodeLib.toCanvas(cv, text, {
                        errorCorrectionLevel: ecLevel,
                        margin: 1,
                        width: widthPx,
                        color: { dark: "#000000", light: "#FFFFFF" },
                    });
                    return cv.toDataURL("image/png");
                }
                // 3) qrcode-generator (función global qrcode)
                if (typeof window.qrcode === "function") {
                    const ec = ecLevel.toUpperCase(); // 'L','M','Q','H'
                    const qr = window.qrcode(0, ec);
                    qr.addData(text);
                    qr.make();
                    const modules = qr.getModuleCount();
                    const cell = Math.max(1, Math.floor(widthPx / modules));
                    const margin = 2; // celdas
                    return qr.createDataURL(cell, margin);
                }

                throw new Error("No hay implementación de QR disponible.");
            }

            // ===== Datos =====
            const codigos = (this.ordenes_produccion_radicadosold || [])
                .filter((i) => i.seleccionado == true)
                .map((i) => i.orden_produccion + "-" + i.c);

            if (!codigos.length) {
                alert("Selecciona al menos un código para generar etiquetas.");
                return;
            }

            // ===== Helpers =====
            const loadImage = (src) =>
                new Promise((res, rej) => {
                    const im = new Image();
                    im.crossOrigin = "anonymous";
                    im.onload = () => res(im);
                    im.onerror = rej;
                    im.src = src;
                });

            // ===== Estilos y estructura =====
            const PT_50MM = 141.732; // 50 mm a puntos
            const estilos = `
                <style>
                    :root{
                        --offsetY: -1.1mm;
                        --gap: 1.5mm;
                        --brandShiftY: 8.5mm;
                    }
                    *{margin:0;padding:0;box-sizing:border-box}
                    .pagina-etiqueta{ position:relative; width:50mm; height:50mm; background:#fff; overflow:hidden; }
                    .etiqueta{ position:absolute; inset:0; display:flex; justify-content:center; align-items:center; overflow:hidden; }
                    .etiqueta-content{ display:flex; flex-direction:column; justify-content:center; align-items:center; text-align:center; gap: var(--gap); transform: translateY(var(--offsetY)); }
                    .logo{ width:35mm; max-height:7.5mm; object-fit:contain; display:block; }
                    .qr{ width:32mm; height:32mm; object-fit:contain; display:block; }
                    .codigo{ font-size:13px; line-height:1; letter-spacing:.4px; }
                    .marca-lateral{
                        position: absolute;
                        top: calc(50% - var(--brandShiftY));
                        right: 2.5mm;
                        transform: translateY(-50%) rotate(-90deg);
                        transform-origin: 100% 50%;
                        font-size: 10px; line-height: 1; letter-spacing: .3px;
                        white-space: nowrap;
                    }
                </style>
            `;

            const stage = document.createElement("div");
            stage.style.position = "fixed";
            stage.style.left = "-10000px";
            stage.style.top = "0";
            stage.style.opacity = "0";
            stage.style.pointerEvents = "none";
            stage.innerHTML = `
                ${estilos}
                <div class="pagina-etiqueta">
                <div class="etiqueta">
                    <div class="etiqueta-content">
                    <img class="logo" alt="Logo">
                    <img class="qr" alt="QR">
                    <div class="codigo"></div>
                    </div>
                    <div class="marca-lateral">Sodeker SAS</div>
                </div>
                </div>
            `;
            document.body.appendChild(stage);

            const pagina = stage.querySelector(".pagina-etiqueta");
            const imgLogo = stage.querySelector(".logo");
            const imgQR = stage.querySelector(".qr");
            const divCodigo = stage.querySelector(".codigo");

            // Precargar logo superior
            try {
                const logoTop = await loadImage(
                    "/build/images/ventanar_logo_2.png"
                );
                await setImgAndWait(imgLogo, logoTop.src);
            } catch (e) {
                console.warn("No se pudo cargar el logo superior:", e);
                imgLogo.remove();
            }

            // PDF 50x50mm
            const doc = new jsPDFCtor({
                unit: "pt",
                format: [PT_50MM, PT_50MM],
                orientation: "portrait",
                compress: true,
            });

            // ===== Render por cada código =====
            for (let i = 0; i < codigos.length; i++) {
                const code = codigos[i];

                // 1) Generar QR (DataURL)
                const qrDataUrl = await getQrDataUrl(code, {
                    errorCorrectionLevel: "M",
                    width: 600,
                });

                // 2) Poner QR y texto y ESPERAR que cargue y pinte
                await setImgAndWait(imgQR, qrDataUrl);
                divCodigo.textContent = code;

                // Asegura layout/paint antes de capturar
                await nextPaint();

                // 3) Rasterizar la página ya actualizada
                const canvas = await h2c(pagina, {
                    scale: 2,
                    useCORS: true,
                    backgroundColor: "#ffffff",
                    scrollX: 0,
                    scrollY: 0,
                });

                const imgData = canvas.toDataURL("image/jpeg", 0.92);
                if (i > 0) doc.addPage([PT_50MM, PT_50MM], "portrait");
                doc.addImage(imgData, "JPEG", 0, 0, PT_50MM, PT_50MM);
            }

            // Limpieza y descarga
            document.body.removeChild(stage);
            const fecha = new Date().toISOString().split("T")[0];
            doc.save(`Etiquetas_${fecha}.pdf`);
        },
    //     async GenerarEtiquetaPDF() {
    //         // 🔹 Variables dinámicas
    //         const consecutivo_radicado = "3001835003";
    //         const nombre_obra = "BARANDAS Y FACHADA PISO 3 CONNECTA 80";
    //         const estructura = "003";
    //         const orden_produccion = "504110100006";

    //         // ===== Verificación de librerías =====
    //         const jsPDFCtor =
    //             (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
    //         const h2c = window.html2canvas || window.html2canvas?.default;
    //         const QRCodeLib = window.QRCode || window.qrcode;

    //         if (!jsPDFCtor || !h2c || !QRCodeLib) {
    //             console.error("Faltan librerías:", {
    //                 jsPDF: !!jsPDFCtor,
    //                 html2canvas: !!h2c,
    //                 QR: !!QRCodeLib,
    //             });
    //             alert(
    //                 "Aún no están disponibles jsPDF/html2canvas/QR. Verifica el ORDEN de los <script> CDN (colócalos antes de tu bundle y con defer)."
    //             );
    //             return;
    //         }

    //         // ==== Helper para esperar carga de imágenes ====
    //         const setImgAndWait = (img, src) =>
    //             new Promise((resolve, reject) => {
    //                 img.onload = resolve;
    //                 img.onerror = reject;
    //                 img.src = src;
    //             });

    //         // ==== Generar QR en DataURL (idéntico a la primera función) ====
    //         async function getQrDataUrl(text, opts = {}) {
    //             const widthPx = opts.width || 600;
    //             const ecLevel = opts.errorCorrectionLevel || "M";

    //             // 1️⃣ qrcode (soldair)
    //             if (QRCodeLib && typeof QRCodeLib.toDataURL === "function") {
    //                 return await QRCodeLib.toDataURL(text, {
    //                     errorCorrectionLevel: ecLevel,
    //                     margin: 1,
    //                     width: widthPx,
    //                     color: { dark: "#000000", light: "#FFFFFF" },
    //                 });
    //             }

    //             // 2️⃣ qrcode (soldair) con toCanvas
    //             if (QRCodeLib && typeof QRCodeLib.toCanvas === "function") {
    //                 const cv = document.createElement("canvas");
    //                 await QRCodeLib.toCanvas(cv, text, {
    //                     errorCorrectionLevel: ecLevel,
    //                     margin: 1,
    //                     width: widthPx,
    //                     color: { dark: "#000000", light: "#FFFFFF" },
    //                 });
    //                 return cv.toDataURL("image/png");
    //             }

    //             // 3️⃣ qrcode-generator clásico
    //             if (typeof window.qrcode === "function") {
    //                 const ec = ecLevel.toUpperCase(); // 'L','M','Q','H'
    //                 const qr = window.qrcode(0, ec);
    //                 qr.addData(text);
    //                 qr.make();
    //                 const modules = qr.getModuleCount();
    //                 const cell = Math.max(1, Math.floor(widthPx / modules));
    //                 const margin = 2; // celdas
    //                 return qr.createDataURL(cell, margin);
    //             }

    //             throw new Error("No hay implementación de QR disponible.");
    //         }

    //         // ==== Precarga del logo ====
    //         const loadImage = (src) =>
    //             new Promise((res, rej) => {
    //                 const im = new Image();
    //                 im.crossOrigin = "anonymous";
    //                 im.onload = () => res(im);
    //                 im.onerror = rej;
    //                 im.src = src;
    //             });

    //         // ==== Estilos HTML ====
    //         const estilos = `
    // <style>
    //     * { margin:0; padding:0; box-sizing:border-box; }
    //     body { font-family: "Helvetica", "Arial", sans-serif; color:#000; }
    //     .etiqueta {
    //         width: 80mm; height: 40mm;
    //         display: grid;
    //         grid-template-columns: 1fr auto;
    //         gap: 2mm;
    //         background: #fff;
    //         padding: 3mm;
    //         position: relative;
    //     }

    //     .col-izq {
    //         display: flex; flex-direction: column; justify-content: space-between;
    //     }

    //     .logo {
    //         width: 28mm; height: auto; display: block; margin-bottom: 1mm;
    //     }

    //     .codigo-principal {
    //         font-size:14px; line-height:1; letter-spacing:.4px;
    //         margin-bottom: 2mm;
    //     }

    //     .nombre-obra {
    //         font-size:13px; line-height:1; letter-spacing:.4px;
    //     }

    //     .estructura {
    //         font-size:13px; line-height:1; letter-spacing:.4px;
    //     }

    //     .col-der {
    //         display: flex; flex-direction: column; align-items: center; justify-content: center;
    //         gap: 1mm;
    //     }

    //     .qr {
    //         width: 18mm; height: 18mm; display:block; object-fit: contain;
    //     }

    //     .codigo-qr-texto {
    //         font-size:13px; line-height:1; letter-spacing:.4px;
    //     }

    //     .marca-sodeker {
    //         position:absolute; bottom: 1.5mm; right: 5mm;
    //         font-size: 10px; line-height: 1; letter-spacing: .3px;
    //         white-space: nowrap;
    //     }
    // </style>`;

    //         // ==== Estructura HTML ====
    //         const stage = document.createElement("div");
    //         stage.style.position = "fixed";
    //         stage.style.left = "-10000px";
    //         stage.style.top = "0";
    //         stage.style.opacity = "0";
    //         stage.innerHTML = `
    //     ${estilos}
    //     <div class="etiqueta">
    //         <div class="col-izq">
    //             <div>
    //                 <img class="logo" alt="Logo" />
    //                 <div class="codigo-principal">${consecutivo_radicado}</div>
    //                 <div class="nombre-obra">${nombre_obra}</div>
    //             </div>
    //             <div class="estructura">Est: ${estructura}</div>
    //         </div>
    //         <div class="col-der">
    //             <img class="qr" alt="QR" />
    //             <div class="codigo-qr-texto">${orden_produccion}</div>
    //         </div>
    //         <div class="marca-sodeker">Sodeker SAS</div>
    //     </div>
    // `;
    //         document.body.appendChild(stage);

    //         // ==== Referencias DOM ====
    //         const etiqueta = stage.querySelector(".etiqueta");
    //         const imgLogo = stage.querySelector(".logo");
    //         const imgQR = stage.querySelector(".qr");

    //         // ==== Carga de logo ====
    //         try {
    //             const logo = await loadImage(
    //                 "/build/images/ventanar_logo_2.png"
    //             );
    //             await setImgAndWait(imgLogo, logo.src);
    //         } catch (e) {
    //             console.warn("No se pudo cargar el logo:", e);
    //         }

    //         // ==== Generar QR con el mismo método que la primera función ====
    //         const qrDataUrl = await getQrDataUrl(consecutivo_radicado, {
    //             width: 600,
    //             errorCorrectionLevel: "M",
    //         });
    //         await setImgAndWait(imgQR, qrDataUrl);

    //         // ==== Capturar a canvas ====
    //         await new Promise((r) => requestAnimationFrame(r));
    //         const canvas = await h2c(etiqueta, {
    //             scale: 2,
    //             useCORS: true,
    //             backgroundColor: "#ffffff",
    //         });

    //         const imgData = canvas.toDataURL("image/jpeg", 0.95);

    //         // ==== Crear PDF (80mm x 40mm) ====
    //         const PT_MM = 2.83465;
    //         const widthPt = 80 * PT_MM;
    //         const heightPt = 40 * PT_MM;

    //         const doc = new jsPDFCtor({
    //             unit: "pt",
    //             format: [widthPt, heightPt],
    //             orientation: "landscape",
    //             compress: true,
    //         });

    //         doc.addImage(imgData, "JPEG", 0, 0, widthPt, heightPt);

    //         const fecha = new Date().toISOString().split("T")[0];
    //         doc.save(`Etiqueta_${consecutivo_radicado}_${fecha}.pdf`);

    //         document.body.removeChild(stage);
    //     },
        async GenerarEtiquetaPD2() {
            // Recoger las órdenes seleccionadas y verificar los campos requeridos
            // let ordenesSeleccionadas = this.ordenesSelecionadasEtiquetas;
            let etiquetas = [];

            let compOrdenesProduccion = this.$refs.compOrdenProduccionEtiqueta;
            
            // Como está en un v-for, es un array de componentes
            if (Array.isArray(compOrdenesProduccion)) {
                // Iterar sobre cada componente y mostrar sus etiquetas
                compOrdenesProduccion.forEach((comp, index) => {
                    let estructurasSeleccionadas = comp.estructurasSeleccionadas;
                    let etiquetasSeleccionadas = comp.etiquetas;
                    estructurasSeleccionadas.forEach(estructura => {
                        etiquetasSeleccionadas.forEach(etiqueta => {
                            for (let n = 0; n < etiqueta.cantidad; n++) {
                                etiquetas.push({
                                    consecutivo_radicado: this.registro.consecutivo_radicado,
                                    nombre_obra: this.registro.nombre_obra,
                                    numero_estructura: estructura.consecutivo,
                                    orden_produccion: estructura.orden_produccion,
                                    tipo_estructura: etiqueta.tipo_estructura,
                                    tipo_estructura_nombre: etiqueta.tipo_estructura,
                                    ubicacion: estructura.ubicacion,
                                    cantidad_estructuras: estructura.cantidad_estructuras,
                                    indice: n+1,
                                    cantidad_etiquetas: etiqueta.cantidad,
                                });
                            }
                        });
                    });
                });
            }

            // ===== Verificación de librerías =====
            const jsPDFCtor =
                (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
            const h2c = window.html2canvas || window.html2canvas?.default;
            const QRCodeLib = window.QRCode || window.qrcode;

            if (!jsPDFCtor || !h2c || !QRCodeLib) {
                console.error("Faltan librerías:", {
                    jsPDF: !!jsPDFCtor,
                    html2canvas: !!h2c,
                    QR: !!QRCodeLib,
                });
                alert(
                    "Aún no están disponibles jsPDF/html2canvas/QR. Verifica el ORDEN de los <script> CDN (colócalos antes de tu bundle y con defer)."
                );
                return;
            }

            // ==== Helper para esperar carga de imágenes ====
            const setImgAndWait = (img, src) =>
                new Promise((resolve, reject) => {
                    img.onload = resolve;
                    img.onerror = reject;
                    img.src = src;
                });

            // ==== Generar QR en DataURL (idéntico a la primera función) ====
            async function getQrDataUrl(text, opts = {}) {
                const widthPx = opts.width || 256;
                const ecLevel = opts.errorCorrectionLevel || "M";
                // --- Bugfix: Convert text always to string ---
                const safeText = text != null ? String(text) : "";
                try {
                    if (QRCodeLib && typeof QRCodeLib.toDataURL === "function") {
                        return await QRCodeLib.toDataURL(safeText, {
                            errorCorrectionLevel: ecLevel,
                            margin: 1,
                            width: widthPx,
                            color: { dark: "#000000", light: "#FFFFFF" },
                        });
                    }
                    if (QRCodeLib && typeof QRCodeLib.toCanvas === "function") {
                        const cv = document.createElement("canvas");
                        await QRCodeLib.toCanvas(cv, safeText, {
                            errorCorrectionLevel: ecLevel,
                            margin: 1,
                            width: widthPx,
                            color: { dark: "#000000", light: "#FFFFFF" },
                        });
                        return cv.toDataURL("image/png");
                    }
                    if (typeof window.qrcode === "function") {
                        const ec = ecLevel.toUpperCase();
                        const qr = window.qrcode(0, ec);
                        qr.addData(safeText);
                        qr.make();
                        const modules = qr.getModuleCount();
                        const cell = Math.max(1, Math.floor(widthPx / modules));
                        const margin = 2;
                        return qr.createDataURL(cell, margin);
                    }
                    throw new Error("No hay implementación de QR disponible.");
                } catch (qrErr) {
                    console.error("Error generando QR para:", safeText, qrErr);
                    throw qrErr;
                }
            }

            // ==== Estilos HTML (logo quitado de CSS, marca ajustada a la derecha) ====
            const estilos = `
   <style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: "Helvetica", "Arial", sans-serif; color:#000; }

    .etiqueta-global {
        width: 90mm;
        height: 40mm;
        background: #fff;
        position: relative;
    }

    .content-label {
        position: absolute;
        left: 12mm;
        top: 3mm;
        width: 73mm;
        height: 34mm;

        display: grid;
        grid-template-columns: 1fr 20mm; /* IZQ | DER */
        gap: 2mm;
    }

    /* === COLUMNA IZQUIERDA === */
    .col-izq {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .codigo-principal {
        font-size:14px;
        line-height:1;
        letter-spacing:.4px;
        margin-bottom: 2mm;
        font-weight: 800;
    }

    .nombre-obra {
        font-size:13px;
        line-height:1;
        letter-spacing:.4px;
        font-weight: 800;
    }

    .tipo {
        font-size:12px;
        line-height:1;
        letter-spacing:.4px;
        font-weight: 800;
    }

    .estructura {
        font-size: 11px; 
        line-height: 1.2;
        letter-spacing:.4px;
        margin-bottom: 1mm;
        font-weight: 800;
    }

    /* === COLUMNA DERECHA (QR + código + SODEKER) === */
    .col-der {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        text-align: center;
    }

    .qr {
        width: 16.5mm;
        height: 16.5mm;
        display: block;
        object-fit: contain;
        margin: 0 auto;
    }

    
    .codigo-qr-texto {
        font-size:13px; 
        line-height:1; 
        letter-spacing:.4px;
        font-weight: 800;
    }

    .marca-sodeker {
        margin-top: 9mm;
        font-size: 10px;
        white-space: nowrap;
        text-align: center;
        font-weight: 800;
    }
</style>

`;

            // ==== Crear el PDF con todas las etiquetas ====
            const PT_MM = 2.83465;
            const widthPt = 90 * PT_MM;     // 90mm ancho total
            const heightPt = 40 * PT_MM;    // 40mm alto total
            const doc = new jsPDFCtor({
                unit: "pt",
                format: [widthPt, heightPt],
                orientation: "landscape",
                compress: true,
            });
            const qrCache = new Map();
            // ----- Generar UI temporal -----
            const stage = document.createElement("div");
            stage.style.position = "fixed";
            stage.style.left = "-10000px";
            stage.style.top = "0";
            stage.style.opacity = "0";
            for (let idx = 0; idx < etiquetas.length; idx++) {
                const etq = etiquetas[idx];


                // --- SANITIZE DATA for QR ---
                const qrValue = etq.orden_produccion + "PZA" + etq.numero_estructura;

                stage.innerHTML = `
                    ${estilos}
                    <div class="etiqueta-global">
                        <div class="content-label">

                            <!-- COLUMNA IZQUIERDA -->
                            <div class="col-izq">
                                <div>
                                    <div class="codigo-principal">${this.registro.consecutivo_radicado}</div>
                                    <div class="nombre-obra">${this.registro.nombre_obra}</div>
                                </div>
                                <div class="estructura">
                                    Pza: ${etq.numero_estructura}/${etq.cantidad_estructuras}<br>
                                    Tipo: ${etq.tipo_estructura_nombre} - ${etq.indice}/${etq.cantidad_etiquetas}<br>
                                    Ubic: ${etq.ubicacion}
                                </div>
                            </div>

                            <!-- COLUMNA DERECHA -->
                            <div class="col-der">
                                <img class="qr" alt="QR" />
                                <div class="codigo-qr-texto">${etq.orden_produccion}</div>
                                <div class="marca-sodeker">Sodeker SAS</div>
                            </div>

                        </div>
                    </div>


                `;
                document.body.appendChild(stage);

                const etiquetaDom = stage.querySelector(".etiqueta-global");

                const imgQR = stage.querySelector(".qr");
                // QR: usar orden_produccion como STRING
                let qrDataUrl = "";
                try {
                    if (qrCache.has(qrValue)) {
                        qrDataUrl = qrCache.get(qrValue);
                    } else {
                        qrDataUrl = await getQrDataUrl(qrValue, {
                            width: 256,
                            errorCorrectionLevel: "M",
                        });
                        qrCache.set(qrValue, qrDataUrl);
                    }
                    // qrDataUrl = await getQrDataUrl(qrValue, {
                    //     width: 300,
                    //     errorCorrectionLevel: "M",
                    // });
                    await setImgAndWait(imgQR, qrDataUrl);
                } catch (err) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "No se pudo generar el código QR para el consecutivo: " + qrValue,
                    });
                    // document.body.removeChild(stage);
                    return false;
                }

                // Captura a canvas
                await new Promise((r) => requestAnimationFrame(r));
                const canvas = await h2c(etiquetaDom, {
                    scale: 1.5,
                    useCORS: true,
                    backgroundColor: "#ffffff"
                });

                const imgData = canvas.toDataURL("image/jpeg", 0.95);

                // Agregar imagen a PDF
                if (idx > 0) {
                    doc.addPage([widthPt, heightPt], "landscape");
                }
                doc.addImage(imgData, "JPEG", 0, 0, widthPt, heightPt);

            }
            document.body.removeChild(stage);

            // Guardar el PDF final
            const fecha = new Date().toISOString().split("T")[0];
            doc.save(`Etiquetas_${fecha}.pdf`);
        },
        async GenerarEtiquetaPD2_FAST() {

            /* ============================================================
                1. RECOLECTAR ETIQUETAS (TEMPORALES)
            ============================================================ */
            let etiquetas = [];
            let compOrdenesProduccion = this.$refs.compOrdenProduccionEtiqueta;

            if (Array.isArray(compOrdenesProduccion)) {
                for (let c = 0; c < compOrdenesProduccion.length; c++) {
                    const comp = compOrdenesProduccion[c];
                    for (let e = 0; e < comp.estructurasSeleccionadas.length; e++) {
                        const estructura = comp.estructurasSeleccionadas[e];
                        for (let t = 0; t < comp.etiquetas.length; t++) {
                            const etiqueta = comp.etiquetas[t];
                            console.log(etiqueta);
                            for (let i = 0; i < etiqueta.cantidad_etiquetas; i++) {
                                console.log(etiqueta.id_tipo_etiqueta);
                                if (etiqueta.id_tipo_etiqueta == 0 || etiqueta.id_tipo_etiqueta == null || etiqueta.id_tipo_etiqueta == undefined) {
                                    console.log("entro");
                                    Swal.fire({
                                        icon: "warning",
                                        title: "¡Alerta!",
                                        text: `Seleccione el tipo etiqueta para la OP: ${estructura.orden_produccion}`,
                                    });
                                    
                                    return false;  
                                }
                                etiquetas.push({
                                    id_orden_produccion: comp.item.id,
                                    consecutivo_radicado: this.registro.consecutivo_radicado,
                                    nombre_obra: this.registro.nombre_obra,
                                    numero_estructura: estructura.consecutivo,
                                    orden_produccion: estructura.orden_produccion,
                                    id_tipo_etiqueta: etiqueta.id_tipo_etiqueta,
                                    tipo_estructura_nombre: etiqueta.tipo_estructura,
                                    codido_tipo_etiqueta: etiqueta.codido_tipo_etiqueta,
                                    ubicacion: estructura.ubicacion,
                                    cantidad_estructuras: estructura.cantidad_estructuras,
                                    observaciones: etiqueta.observaciones,
                                    cantidad: etiqueta.cantidad,

                                    // ⚠️ TEMPORALES
                                    indice: i + 1,
                                    cantidad_etiquetas: etiqueta.cantidad_etiquetas,
                                    codigo_producto: null,
                                });
                            }
                        }
                    }
                }
            }

            if (!etiquetas.length) {
                Swal.fire("Sin etiquetas", "No hay etiquetas para generar", "warning");
                return;
            }

            /* ============================================================
            2. GUARDAR ETIQUETAS (BACKEND DEVUELVE LAS REALES)
            ============================================================ */
            let registro = { etiquetas };

            let etiquetasFinales = await new Promise((resolve, reject) => {
                vue_global.ajax_peticion("GuardarEtiquetasGeneradas", registro, [
                    (respuesta) => {
                        if (respuesta.Tipo === "success") {
                            resolve(respuesta.etiquetas);
                        } else {
                            reject(respuesta);
                        }
                    }
                ]);
            });

            // 🔥 USAMOS LAS ETIQUETAS YA NORMALIZADAS
            etiquetas = etiquetasFinales;
        
            /* ============================================================
               2. LIBRERÍAS
            ============================================================ */
            const jsPDFCtor = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
            const QRCodeLib = window.QRCode || window.qrcode;
        
            if (!jsPDFCtor || !QRCodeLib) {
                alert("Faltan librerías jsPDF o QRCode");
                return;
            }
        
            /* ============================================================
               3. HELPERS
            ============================================================ */
            async function getQrDataUrl(text, opts = {}) {
                const safeText = text != null ? String(text) : "";
                const size = opts.width || 256;
                const ecLevel = opts.errorCorrectionLevel || "M";
            
                // 1️⃣ QRCode (qrcode.js moderno)
                if (window.QRCode && typeof window.QRCode.toDataURL === "function") {
                    return await window.QRCode.toDataURL(safeText, {
                        width: size,
                        margin: 1,
                        errorCorrectionLevel: ecLevel,
                    });
                }
            
                // 2️⃣ QRCode con canvas
                if (window.QRCode && typeof window.QRCode.toCanvas === "function") {
                    const canvas = document.createElement("canvas");
                    await window.QRCode.toCanvas(canvas, safeText, {
                        width: size,
                        margin: 1,
                        errorCorrectionLevel: ecLevel,
                    });
                    return canvas.toDataURL("image/png");
                }
            
                // 3️⃣ qrcode-generator (fallback)
                if (typeof window.qrcode === "function") {
                    const qr = window.qrcode(0, ecLevel);
                    qr.addData(safeText);
                    qr.make();
                    return qr.createDataURL(4, 2);
                }
            
                throw new Error("No se encontró ninguna librería QR compatible");
            }
            
        
            /* ============================================================
               4. CONFIG PDF (90mm x 40mm)
            ============================================================ */
            const PT_MM = 2.83465;
            const PAGE_W = 90 * PT_MM;
            const PAGE_H = 40 * PT_MM;
        
            const doc = new jsPDFCtor({
                unit: "pt",
                format: [PAGE_W, PAGE_H],
                orientation: "landscape",
                compress: true,
            });
        
            doc.setFont("Helvetica");
        
            /* ============================================================
               5. CACHE DE QR (CLAVE DE VELOCIDAD)
            ============================================================ */
            const qrCache = new Map();
        
            /* ============================================================
               6. GENERACIÓN ULTRA RÁPIDA
            ============================================================ */
            for (let i = 0; i < etiquetas.length; i++) {
                const etq = etiquetas[i];
        
                if (i > 0) doc.addPage([PAGE_W, PAGE_H], "landscape");
        
                /* ---------- QR ---------- */
                const qrKey = etq.codigo_producto;
                let qrImg;
        
                if (qrCache.has(qrKey)) {
                    qrImg = qrCache.get(qrKey);
                } else {
                    qrImg = await getQrDataUrl(qrKey);
                    qrCache.set(qrKey, qrImg);
                }
        
               /* ======================================================
                7. DIBUJO (DISEÑO) — OPTIMIZADO SIN CAMBIOS VISUALES
                ====================================================== */

                // ===== CONSTANTES DE LAYOUT =====
                const M_LEFT = 12 * PT_MM;
                const M_TOP  = 4 * PT_MM;
                const COL_LEFT_W = 50 * PT_MM;

                const QR_X = PAGE_W - (28 * PT_MM);
                const QR_Y = M_TOP + 6;
                const QR_S = 16.5 * PT_MM;

                // ===== FUENTE BASE =====
                doc.setFont("Helvetica", "bold");

                // ===== COLUMNA IZQUIERDA =====

                // Radicado
                doc.setFontSize(10.5);
                doc.text(
                    etq.consecutivo_radicado,
                    M_LEFT,
                    M_TOP + 5
                );

                // Nombre obra (con salto automático)
                doc.setFontSize(9.5);
                const obraLines = doc.splitTextToSize(
                    etq.nombre_obra,
                    COL_LEFT_W
                );
                doc.text(
                    obraLines,
                    M_LEFT,
                    M_TOP + 19
                );

                // Detalles (NO SE TOCAN POSICIONES)
                doc.setFontSize(8.5);

                doc.text(
                    `Cant: ${etq.cantidad}`,
                    M_LEFT,
                    M_TOP + 63
                );
                doc.text(
                    `Pza: ${etq.numero_estructura}/${etq.cantidad_estructuras}`,
                    M_LEFT,
                    M_TOP + 73
                );

                doc.text(
                    `Tipo: ${etq.tipo_estructura_nombre} - ${etq.indice}/${etq.cantidad_etiquetas}`,
                    M_LEFT,
                    M_TOP + 83
                );

                doc.text(
                    `Ubic: ${etq.ubicacion || 'SIN DEFINIR'}`,
                    M_LEFT,
                    M_TOP + 93
                ); 
                /* ---------- COLUMNA DERECHA (CENTRADO REAL) ---------- */

                const COL_DER_CENTER_X = PAGE_W - (15 * PT_MM);
                const SHIFT_UP = 3 * PT_MM;

                // QR
                const QR_X_FINAL = COL_DER_CENTER_X - (QR_S / 2);
                doc.addImage(
                    qrImg,
                    "PNG",
                    QR_X_FINAL,
                    QR_Y - SHIFT_UP,
                    QR_S,
                    QR_S
                );

                // Código producción
                doc.setFontSize(10);
                doc.setFont(undefined, "bold");
                doc.text(
                    String(etq.orden_produccion),
                    COL_DER_CENTER_X,
                    (QR_Y - SHIFT_UP) + QR_S + (4 * PT_MM),
                    { align: "center" }
                );

                // Marca
                doc.setFontSize(8.5);
                doc.text(
                    "Sodeker SAS",
                    QR_X + 32,
                    PAGE_H - 11,
                    { align: "center" }
                );

            }
        
            /* ============================================================
               8. GUARDAR
            ============================================================ */
            const fecha = new Date().toISOString().split("T")[0];
            doc.save(`Etiquetas_${fecha}.pdf`);

            //cerrar el modal
            $("#modalGenerarEtiquetas").modal("hide");
        },
        AbrirModalGenerarEtiquetas() {
            let ordenesSeleccionadas = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );
            if (ordenesSeleccionadas.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar al menos una orden de producción.",
                });
                return;
            }

            this.ordenesSelecionadasEtiquetas = ordenesSeleccionadas.map((item, index) => ({
                id: item.id,
                orden_produccion: item.orden_produccion,
                numero_estructura: item.numero_estructura,
                tipo_estructura: 0,
                ubicacion: item.ubicacion_estructura,
                cantidad: item.cantidad_estructuras,
                estructuras: Array.from({ length: item.cantidad_estructuras }, (_, i) => i + 1).map(consecutivo => ({
                    orden_produccion: item.orden_produccion,
                    consecutivo,
                    seleccionado: true,
                    ubicacion: item.ubicacion_estructura,
                    cantidad_estructuras: item.cantidad_estructuras,
                }))
                
            }));
            this.$nextTick(() => {
                this.ordenesSelecionadasEtiquetas.forEach((item, index) => {
                    $("#sel_tipo_etiqueta_" + index).select2({
                        dropdownParent: $("#modalGenerarEtiquetas"),
                    });
                    $("#sel_tipo_etiqueta_" + index).val(0).trigger("change");
                });
                $("#modalGenerarEtiquetas").modal("show");
            });
        },
        ListarTiposEtiquetas() {
            this.tipos_etiquetas = [];
            vue_global.ajax_peticion("ListarTiposEtiquetasCalidad", null, [
                (respuesta) => {
                    this.tipos_etiquetas = respuesta.tipos_etiquetas;
                }
            ]);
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
        mostrarBtnAsignarResponsable() {
            // Filtrar los seleccionados
            let seleccionados = this.ordenes_produccion_radicados.filter(
                (item) => item.seleccionado
            );

            if (seleccionados.length == 0) {
                return false; // No hay seleccionados, no mostramos nada
            }

            // Verificar si alguno tiene estado_troquelado == 2
            let algunoTieneEstadoCalidad2 = seleccionados.some(
                (item) => item.estado_calidad == 2 || item.estado_ensamble == 3 || item.estado_silicona == 3 || (item.origen == 2 && item.estado_silicona != 2 || item.actividad != 0 && item.estado_ensamble != 2 && item.estado_ensamble != 3)
            );
            // Mostrar solo si todos tienen troquelado Y ninguno está en estado 2
            return !algunoTieneEstadoCalidad2;
        },
    },
    mounted() {
        this.esDispositivoMovil();
        this.ListarFormularioCalidad();
        this.ObtenerRolUsuario();
        this.ListarControlCalidad();
        this.ListarDatosIniciales();
        this.ListarTiposEtiquetas();
    },
});
