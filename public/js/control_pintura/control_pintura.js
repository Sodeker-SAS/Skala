var vue_control_pintura = new Vue({
    el: "#app",
    data: {
        idPintura: 0,
        radicados: [],
        radicadosold: [],
        obras: [],
        acabdos: [],
        control_pintura_lines: [],
        radicados_seleccionados: [],
        requerimiento_aluminio_perfiles: [],
        requerimiento_aluminios: [],
        todos_check: false,
        cantidad_seleccionados: 0,
        mostrarSeleccionados: false,
        registro: {
            fecha: "",
            hora: "",
            nombre_elaboro: "",
            consecutivo: "",
            estado: 1,
            id_control_pintura: 0,
        },
        vistaActual: "agrupado",
        control_pintura_agrupado: [],
        control_pintura_agrupadoold: [],
        control_pintura_detallado: [],
        btnMostrar: "",
        registroDetalle: {
            acabado_inicial: "",
            acabado_requerido: "",
            cantidad_alistada: "",
            consecutivo_radicado: "",
            id: 0,
            id_control_pintura: 0,
            id_radicado: 0,
            codigo_orden: "",
            kg_total: "",
            m2_total: 0,
            metros_lineales: "",
            medida: "",
            nombre_obra: "",
            observaciones: "",
            referencia_perfil: "",
            estado_pintura: null,
            estado_almacen: null,
            codigo_sap: "",
            observaciones_sap: "",
            sistema: "",
            observaciones: "",
        },
        estadosActividadClass: {
            creado: "bg-light text-body",
            en_proceso: "bg-warning text-light",
            finalizado: "bg-success text-light",
        },
        tipoUser: "",
        mostrarComponente: false,
        control_pintura_detalle: [],
        radicado_pinturas: "",
        obras_pintura: "",
        url_plano: "",
        todos_check_agrupado: false,
        estadoActivo: "en_proceso",
        navDetallesOrden: "recibe_pintura",
        guardando: false,
    },
    methods: {
        AbrirModalRadicados() {
            $("#modal_radicados").modal("show");
            this.todos_check = false;
            this.cantidad_seleccionados = 0;
            let todasExisten = this.requerimiento_aluminios.every((ref) =>
                this.control_pinturas_lines.some((line) => line.id === ref.id)
            );
            this.radicados = this.radicadosold.map((item) => {
                item.check = false;
                return item;
            });

            this.radicados.forEach((item) => {
                const index = this.radicadosold.findIndex(
                    (oldItem) => oldItem.id == item.id
                );
                if (index != -1) {
                    this.radicadosold[index].check = item.check;
                }
            });
            //inicializar el select2
            $(".select2Filtro").select2({
                dropdownParent: $("#modal_radicados"),
            });
        },

        ListarRadicadosControlPintura() {
            vue_global.ajax_peticion("ListarRadicadosControlPintura", null, [
                (respuesta) => {
                    this.radicados = respuesta.radicados.map((item) => {
                        item.check = false; // Agrega el fpo "check" con valor false
                        return item;
                    });
                    this.radicadosold = [...this.radicados]; // Copiar la misma estructura a "radicadosold"
                },
            ]);
        },
        ListarDatosInicialesControlPintura() {
            vue_global.ajax_peticion(
                "ListarDatosInicialesControlPintura",
                null,
                [
                    (respuesta) => {
                        this.obras = respuesta.obras;
                        this.acabados = respuesta.acabados;
                    },
                ]
            );
        },
        SeleccionarTodos() {
            this.todos_check = !this.todos_check;
            this.radicados.forEach((item) => {
                item.check = this.todos_check;
            });
            // Paso 2: Buscar y actualizar los valores de 'check' en 'this.radicadosold'
            this.radicados.forEach((item) => {
                const index = this.radicadosold.findIndex(
                    (oldItem) => oldItem.id == item.id
                );
                if (index != -1) {
                    // Si encontramos el item, lo actualizamos en 'radicadosold'
                    this.radicadosold[index].check = item.check;
                }
            });

            this.cantidad_seleccionados = this.radicadosold.filter(
                (item) => item.check == true
            ).length;
        },
        FiltrarOrdenesProduccion() {
            // let codigo_orden = ($("#txt_cod_orden_filtro").val() || "").toLowerCase();
            let consecutivo_radicado = (
                $("#txt_consecutivo_radicado_filtro").val() || ""
            ).toLowerCase();
            let id_radicado = $("#sel_obra_filtro").val();
            this.radicados = this.radicadosold.filter((item) => {
                let cumple_consecutivo =
                    consecutivo_radicado != ""
                        ? (item.consecutivo
                              ? String(item.consecutivo).toLowerCase()
                              : ""
                          ).includes(consecutivo_radicado)
                        : true;
                let cumple_obra =
                    id_radicado != 0 ? item.id == id_radicado : true;
                return cumple_consecutivo && cumple_obra;
            });
            // Paso 2: Verificar si todos los elementos filtrados están seleccionados
            let todos_check = this.radicados.every(
                (item) => item.check === true
            );
            this.todos_check = todos_check;
        },

        SeleccionarRadicado(id_radicado) {
            //buscar por el id y cambiar el valor de check
            let radicado = this.radicadosold.find(
                (item) => item.id == id_radicado
            );
            if (radicado) {
                radicado.check = !radicado.check;
            }
            setTimeout(() => {
                this.cantidad_seleccionados = this.radicadosold.filter(
                    (item) => item.check == true
                ).length;
                // verificar si todos los elementos están seleccionados del array radicadoso
                let todos_check = this.radicados.every(
                    (item) => item.check == true
                );
                this.todos_check = todos_check;
            }, 100);
        },

        CargarRadicados() {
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
                    text: "¿Está seguro que desea guardar estos radicados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let radicados_seleccionados = this.radicadosold.filter(
                            (item) => item.check == true
                        );
                        vue_global.ajax_peticion(
                            "ListarInformacionRequerimientosAluminio",
                            radicados_seleccionados,
                            [
                                (respuesta) => {
                                    this.requerimiento_aluminios =
                                        respuesta.requerimiento_aluminio;
                                    // let referencias = this.requerimiento_aluminios;
                                    // // Crear un Set con los IDs que ya existen en el arreglo
                                    // let idsExistentes = new Set(this.control_pintura_lines.map(line => Number(line.id_requerimiento_aluminio_perfil)));
                                    // if (referencias.length > 0) {
                                    //   for (let i = 0; i < referencias.length; i++) {
                                    //     let item = referencias[i];
                                    //     let id = Number(item.id);
                                    //     // Si el ID no está en el Set, agregarlo
                                    //     if (!idsExistentes.has(id)) {
                                    //       idsExistentes.add(id); // Agregar al Set para futuras verificaciones
                                    //       let id_radicado = item.id_radicado;
                                    //       let longitud = item.longitud;
                                    //       let cantidad = Number(item.cantidad);
                                    //       let kg_perfil = Number(item.kg_perfil);
                                    //       let perimetro_perfil = Number(item.perimetro_perfil);
                                    //       let metros_lineales = (longitud / 1000) * cantidad;
                                    //       if (metros_lineales !== null && metros_lineales !== undefined) {
                                    //         metros_lineales = metros_lineales % 1 !== 0
                                    //           ? Number(metros_lineales.toFixed(2))
                                    //           : metros_lineales;
                                    //       } else {
                                    //         metros_lineales = 0; // Evita errores si es inválido
                                    //       }
                                    //       // **Hacemos los cálculos ANTES de formatear los números**
                                    //       let m2_total = (perimetro_perfil / 1000) * metros_lineales;
                                    //       let kg_total = kg_perfil * metros_lineales;
                                    //       let codigo_sap = (item.alias_sap && item.codigo_acabado)
                                    //         ? item.alias_sap + longitud + item.codigo_acabado
                                    //         : '';
                                    //       this.control_pintura_lines.push({
                                    //         id: this.generarIdUnico(),
                                    //         codigo_orden: "",
                                    //         consecutivo_radicado: item.consecutivo_radicado,
                                    //         id_radicado: id_radicado,
                                    //         nombre_obra: item.nombre_obra,
                                    //         referencia_perfil: item.referencia_perfil,
                                    //         id_requerimiento_aluminio_perfil: item.id_requerimiento_aluminio_perfil,
                                    //         acabado_inicial: "",
                                    //         id_acabado_inicial: "",
                                    //         sistema: item.serie_perfil,
                                    //         acabado_requerido: item.acabado,
                                    //         medida: this.FormatearNumeroConDecimalesMostrar(item.longitud),
                                    //         cantidad_alistada: this.FormatearNumeroConDecimalesMostrar(cantidad),
                                    //         metros_lineales: this.FormatearNumeroConDecimalesMostrar(metros_lineales),
                                    //         m2_total: this.FormatearNumeroConDecimalesMostrar(m2_total),
                                    //         kg_total: this.FormatearNumeroConDecimalesMostrar(kg_total),
                                    //         cantidad_recibida: "",
                                    //         observaciones: "",
                                    //         estado_recibe_pintura: null,
                                    //         estado_pintura: null,
                                    //         estado_almacen: null,
                                    //         codigo_sap: codigo_sap,
                                    //         observaciones_sap: item.consecutivo_radicado && item.nombre_obra
                                    //           ? `Orden: ${this.registro.consecutivo} / Radicado: ${item.consecutivo_radicado} / Obra: ${item.nombre_obra}`
                                    //           : '',
                                    //         kg: item.kg_perfil,
                                    //         perimetro: item.perimetro_perfil,
                                    //         longitud: item.longitud,
                                    //         alias_sap: item.alias_sap,
                                    //         codigo_acabado: item.codigo_acabado,
                                    //         url_plano: item.url_plano,
                                    //       });
                                    //     }
                                    //   }
                                    // }
                                    let referencias =
                                        this.requerimiento_aluminios;

                                    // Crear un Set con las combinaciones de ID radicado y ID requerimiento que ya existen en el arreglo
                                    // let idsExistentes = new Set(
                                    //   this.control_pintura_lines.map(
                                    //     (line) =>
                                    //       `${line.id_radicado}-${line.id_requerimiento_aluminio_perfil}`
                                    //   )
                                    // );

                                    if (referencias.length > 0) {
                                        for (
                                            let i = 0;
                                            i < referencias.length;
                                            i++
                                        ) {
                                            let item = referencias[i];
                                            let id_radicado = item.id_radicado;
                                            let id_requerimiento =
                                                item.id_requerimiento_aluminio_perfil;

                                            // Clave única para verificar existencia
                                            let claveUnica = `${id_radicado}-${id_requerimiento}`;

                                            // Si la combinación no está en el Set, agregarla
                                            // if (!idsExistentes.has(claveUnica)) {
                                            // idsExistentes.add(claveUnica); // Agregar al Set para futuras verificaciones
                                            let longitud = item.longitud;
                                            let cantidad = Number(
                                                item.cantidad
                                            );
                                            let kg_perfil = Number(
                                                item.kg_perfil
                                            );
                                            let perimetro_perfil = Number(
                                                item.perimetro_perfil
                                            );
                                            let metros_lineales =
                                                (longitud / 1000) * cantidad;

                                            if (
                                                metros_lineales !== null &&
                                                metros_lineales !== undefined
                                            ) {
                                                metros_lineales =
                                                    metros_lineales % 1 !== 0
                                                        ? Number(
                                                              metros_lineales.toFixed(
                                                                  2
                                                              )
                                                          )
                                                        : metros_lineales;
                                            } else {
                                                metros_lineales = 0; // Evita errores si es inválido
                                            }

                                            let m2_total =
                                                (perimetro_perfil / 1000) *
                                                metros_lineales;
                                            let kg_total =
                                                kg_perfil * metros_lineales;
                                            let codigo_sap =
                                                item.alias_sap &&
                                                item.codigo_acabado
                                                    ? item.alias_sap +
                                                      longitud +
                                                      item.codigo_acabado
                                                    : "";

                                            this.control_pintura_lines.push({
                                                id: this.generarIdUnico(),
                                                codigo_orden: "",
                                                consecutivo_radicado:
                                                    item.consecutivo_radicado,
                                                id_radicado: id_radicado,
                                                nombre_obra: item.nombre_obra,
                                                referencia_perfil:
                                                    item.referencia_perfil,
                                                id_requerimiento_aluminio_perfil:
                                                    id_requerimiento,
                                                acabado_inicial: "",
                                                id_acabado_inicial: "",
                                                sistema: item.serie_perfil,
                                                acabado_requerido: item.acabado,
                                                medida: this.FormatearNumeroConDecimalesMostrar(
                                                    item.longitud
                                                ),
                                                cantidad_alistada:
                                                    this.FormatearNumeroConDecimalesMostrar(
                                                        cantidad
                                                    ),
                                                metros_lineales:
                                                    this.FormatearNumeroConDecimalesMostrar(
                                                        metros_lineales
                                                    ),
                                                m2_total:
                                                    this.FormatearNumeroConDecimalesMostrar(
                                                        m2_total
                                                    ),
                                                kg_total:
                                                    this.FormatearNumeroConDecimalesMostrar(
                                                        kg_total
                                                    ),
                                                cantidad_recibida: "",
                                                observaciones: "",
                                                estado_recibe_pintura: null,
                                                estado_pintura: null,
                                                estado_almacen: null,
                                                codigo_sap: codigo_sap,
                                                observaciones_sap:
                                                    item.consecutivo_radicado &&
                                                    item.nombre_obra
                                                        ? `Orden: ${this.registro.consecutivo} / Radicado: ${item.consecutivo_radicado} / Obra: ${item.nombre_obra}`
                                                        : "",
                                                kg: item.kg_perfil,
                                                perimetro:
                                                    item.perimetro_perfil,
                                                longitud: item.longitud,
                                                alias_sap: item.alias_sap,
                                                codigo_acabado:
                                                    item.codigo_acabado,
                                                // url_plano: item.url_plano,
                                            });
                                            // }
                                        }
                                    }

                                    $("#modal_radicados").modal("hide");
                                    this.$nextTick(() => {
                                        $(".select2Detalle").select2({
                                            dropdownParent: $(
                                                "#tabla-detalles-pintura"
                                            ),
                                        });
                                        //ordenar el array por id_radicado
                                        this.control_pintura_lines.sort(
                                            (a, b) =>
                                                a.id_radicado - b.id_radicado
                                        );
                                    });
                                },
                            ]
                        );
                    }
                });
        },

        generarIdUnico() {
            return (
                "C" +
                Math.floor(Math.random() * 1000)
                    .toString()
                    .padStart(6, "0")
            );
        },
        BuscarIdsRepetidos() {
            // Obtener todos los IDs en un array
            let ids = this.control_pintura_lines.map((item) => item.id);
            // Usar un Set para rastrear los ya vistos y los repetidos
            let idsVistos = new Set();
            let idsRepetidos = new Set();
            ids.forEach((id) => {
                if (idsVistos.has(id)) {
                    idsRepetidos.add(id);
                } else {
                    idsVistos.add(id);
                }
            });
            console.log([...idsRepetidos]); // Convertimos el Set a un array para mostrarlo
        },

        MostrarSeleccionados() {
            this.mostrarSeleccionados = !this.mostrarSeleccionados;

            if (this.mostrarSeleccionados) {
                this.radicados_seleccionados = this.radicadosold.filter(
                    (item) => item.check == true
                );
                this.todos_check = true;
            } else {
                // Paso 2: Verificar si todos los elementos están seleccionados
                let todos_check = this.radicados.every(
                    (item) => item.check == true
                );
                this.todos_check = todos_check;
            }
        },
        NuevoControlPintura() {
            this.VaciarCampos();
            this.ObtenerEncabezadoControlPintura();
            $("#vista-principal-pc").css("display", "none");
            $("#vista-crecion").css("display", "");
            this.btnMostrar = "Nuevo";
            this.AbrirModalRadicados();
            this.guardando = false;
        },

        Volver() {
            // if (this.btnMostrar == "Nuevo") {
            //   this.EliminarControlPintura(this.registro.id_control_pintura);
            // } else {
            $("#vista-crecion").css("display", "none");
            $("#vista-principal-pc").css("display", "");
            // this.btnMostrar == "Ver";
            // }
        },

        EliminarControlPintura(id_control_pintura) {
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
                    text: "¿Está seguro que desea eliminar este control de pintura?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_control_pintura: id_control_pintura,
                        };
                        vue_global.ajax_peticion(
                            "EliminarControlPintura",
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
                                        this.ListarControlPinturaAgrupado();
                                        this.ListarControlPinturaDetallado();
                                        if (this.btnMostrar == "Nuevo") {
                                            $("#vista-crecion").css(
                                                "display",
                                                "none"
                                            );
                                            $("#vista-principal-pc").css(
                                                "display",
                                                ""
                                            );
                                            this.btnMostrar == "Ver";
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        ObtenerEncabezadoControlPintura() {
            vue_global.ajax_peticion("ObtenerEncabezadoControlPintura", null, [
                (respuesta) => {
                    this.registro.fecha = respuesta.fecha;
                    this.registro.hora = respuesta.hora;
                    this.registro.nombre_elaboro = respuesta.nombre_usuario;
                    this.registro.consecutivo = respuesta.consecutivo;
                    this.registro.id_control_pintura = null;
                    this.registro.estado = respuesta.estado;
                },
            ]);
        },

        convertirFecha(fechaISO) {
            if (!fechaISO) {
                return "";
            }
            // Definir los nombres abreviados de los meses en español
            const meses = [
                "ENE",
                "FEB",
                "MAR",
                "ABR",
                "MAY",
                "JUN",
                "JUL",
                "AGO",
                "SEP",
                "OCT",
                "NOV",
                "DIC",
            ];

            // Dividir la fecha en partes (año, mes, día)
            const [anio, mes, dia] = fechaISO.split("-");

            // Convertir el mes al formato deseado
            const mesAbreviado = meses[parseInt(mes, 10) - 1];

            // Retornar la fecha en el formato "DD MMM YYYY"
            return `${parseInt(dia, 10)} ${mesAbreviado} ${anio}`;
        },
        convertirHora(horaMilitar) {
            if (!horaMilitar) {
                return "";
            }
            // Dividir la hora y los minutos
            const [hora, minutos] = horaMilitar.split(":").map(Number);

            // Determinar si es AM o PM
            const periodo = hora >= 12 ? "PM" : "AM";

            // Convertir la hora al formato de 12 horas
            const hora12 = hora % 12 || 12;

            // Retornar la hora en formato "HH:MM AM/PM"
            return `${hora12}:${minutos
                .toString()
                .padStart(2, "0")} ${periodo}`;
        },
        GuardarControlPintura() {
            if (this.control_pintura_lines.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por Favor, Agregar Detalles.",
                });
                return;
            }

            const nombresCampos = {
                medida: "Medida(mm)",
                cantidad_alistada: "Cantidad Alistada",
                // metros_lineales: "Metros Lineales",
            };
            // Buscar el primer campo vacío
            for (let i = 0; i < this.control_pintura_lines.length; i++) {
                let item = this.control_pintura_lines[i];

                item.id_acabado_inicial = $("#sel_acabdo_inicial" + i).val();

                if (
                    item.id_acabado_inicial == null ||
                    item.id_acabado_inicial == 0 ||
                    item.id_acabado_inicial == ""
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: `Por favor, Seleccionar Acabado Inicial.`,
                    });
                    return false;
                }

                for (let campo in nombresCampos) {
                    if (!item[campo]) {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: `Por favor, Ingresar ${nombresCampos[campo]}.`,
                        });
                        return false; // Detener el ciclo después de encontrar un campo vacío
                    }
                }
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
                    title: "!Alerta!",
                    text: "¿Está seguro que desea guardar este control de pintura?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.guardando = true;
                        //realizar una copia de this.control_pintura_lines
                        let control_pintura_lines = JSON.parse(
                            JSON.stringify(this.control_pintura_lines)
                        );
                        //recorrer this.control_pintura_lines y eliminar los puntos y reemplazar las comas por puntos en los campos de medida, cantidad_alistada, metros_lineales, kg_total
                        control_pintura_lines.forEach((item) => {
                            item.medida = String(item.medida)
                                .replace(".", "")
                                .replace(",", ".");
                            item.cantidad_alistada = String(
                                item.cantidad_alistada
                            )
                                .replace(".", "")
                                .replace(",", ".");
                            item.metros_lineales = String(item.metros_lineales)
                                .replace(".", "")
                                .replace(",", ".");
                            item.kg_total = String(item.kg_total)
                                .replace(".", "")
                                .replace(",", ".");
                            item.m2_total = String(item.m2_total)
                                .replace(".", "")
                                .replace(",", ".");
                        });
                        //Guardar el control de pintura
                        let registro = {
                            control_pintura_lines: control_pintura_lines,
                        };
                        vue_global.ajax_peticion(
                            "GuardarControlPintura",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });
                                    this.guardando = false;
                                    if (respuesta.Tipo == "success") {
                                        $("#vista-crecion").css(
                                            "display",
                                            "none"
                                        );
                                        $("#vista-principal-pc").css(
                                            "display",
                                            ""
                                        );
                                        this.ListarControlPinturaAgrupado();
                                        this.ListarControlPinturaDetallado();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ActualizarControlPintura() {
            if (this.control_pintura_lines.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por Favor, Agregar Detalles.",
                });
                return;
            }

            const nombresCampos = {
                medida: "Medida(mm)",
                cantidad_alistada: "Cantidad Alistada",
                // metros_lineales: "Metros Lineales",
            };
            let control_pintura_lines = JSON.parse(
                JSON.stringify(this.control_pintura_lines)
            );
            // Buscar el primer campo vacío
            for (let i = 0; i < control_pintura_lines.length; i++) {
                let item = control_pintura_lines[i];

                item.id_acabado_inicial = $("#sel_acabdo_inicial" + i).val();

                if (
                    item.id_acabado_inicial == null ||
                    item.id_acabado_inicial == 0 ||
                    item.id_acabado_inicial == ""
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: `Por favor, Seleccionar Acabado Inicial.`,
                    });
                    return false;
                }

                if (item.id_requerimiento_aluminio_perfil == 286) {
                    item.id_requerimiento_aluminio_perfil = $(
                        "#sel_referencia_perfil" + i
                    ).val();
                    if (
                        item.id_requerimiento_aluminio_perfil == 286 ||
                        item.id_requerimiento_aluminio_perfil == null ||
                        item.id_requerimiento_aluminio_perfil == 0 ||
                        item.id_requerimiento_aluminio_perfil == ""
                    ) {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: `Por favor, Seleccionar Referencia Perfil.`,
                        });
                        return false;
                    }
                }

                for (let campo in nombresCampos) {
                    if (!item[campo]) {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: `Por favor, Ingresar ${nombresCampos[campo]}.`,
                        });
                        return false; // Detener el ciclo después de encontrar un campo vacío
                    }
                }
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
                    title: "!Alerta!",
                    text: "¿Está seguro que desea atualizar la orden de control de pintura?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // this.guardando = true;
                        //recorrer this.control_pintura_lines y eliminar los puntos y reemplazar las comas por puntos en los campos de medida, cantidad_alistada, metros_lineales, kg_total
                        control_pintura_lines.forEach((item) => {
                            item.medida = String(item.medida)
                                .replace(".", "")
                                .replace(",", ".");
                            item.cantidad_alistada = String(
                                item.cantidad_alistada
                            )
                                .replace(".", "")
                                .replace(",", ".");
                            item.metros_lineales = String(item.metros_lineales)
                                .replace(".", "")
                                .replace(",", ".");
                            item.kg_total = String(item.kg_total)
                                .replace(".", "")
                                .replace(",", ".");
                            item.m2_total = String(item.m2_total)
                                .replace(".", "")
                                .replace(",", ".");
                        });
                        //Guardar el control de pintura
                        let registro = {
                            id_control_pintura:
                                this.registro.id_control_pintura,
                            estado: this.registro.estado,
                            control_pintura_lines: control_pintura_lines,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarControlPintura",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });
                                    this.guardando = false;
                                    if (respuesta.Tipo == "success") {
                                        $("#vista-crecion").css(
                                            "display",
                                            "none"
                                        );
                                        $("#vista-principal-pc").css(
                                            "display",
                                            ""
                                        );
                                        this.ListarControlPinturaAgrupado();
                                        this.ListarControlPinturaDetallado();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        AbrirCanvasControlPintura(id) {
            if (this.btnMostrar == "Nuevo" || this.btnMostrar == "Editar") {
                return false;
            }
            this.mostrarComponente = false;
            this.registroDetalle = {
                acabado_inicial: "",
                acabado_requerido: "",
                cantidad_alistada: "",
                consecutivo_radicado: "",
                id: 0,
                id_control_pintura: 0,
                id_radicado: 0,
                kg_total: "",
                m2_total: 0,
                metros_lineales: "",
                medida: "",
                nombre_obra: "",
                observaciones: "",
                codigo_orden: "",
                referencia_perfil: "",
                codigo_sap: "",
                observaciones_sap: "",
                observaciones: "",
                estado_pintura: null,
                estado_almacen: null,
                sistema: "",
            };
            this.control_pintura_detalle = [];
            this.$nextTick(() => {
                this.FiltrarControlDetallado(id);
                $("#canvasControlPintura").offcanvas("show");
                this.mostrarComponente = true;
            });
        },
        FiltrarControlDetallado(id_control_pintura) {
            const detalle = this.control_pintura_detallado.find(
                (item) => item.id == id_control_pintura
            );
            // Si no se encuentra el detalle, salimos de la función
            if (!detalle) return;
            // Asignar los valores del detalle a registroDetalle
            for (let key in detalle) {
                if (this.registroDetalle.hasOwnProperty(key)) {
                    this.registroDetalle[key] = detalle[key];
                }
            }
            // Agregar el primer objeto al arreglo control_pintura_detalle
            this.control_pintura_detalle.push({
                nombre_acordion: "Recibir Para Pintar",
                id_proceso: 1,
                detalle: detalle,
            });
            this.control_pintura_detalle.push({
                nombre_acordion: "Enviar Pintadas",
                id_proceso: 2,
                detalle: detalle,
            });
            // Condición para agregar el segundo objeto al arreglo control_pintura_detalle
            if (
                this.registroDetalle.estado_pintura == 1 ||
                this.registroDetalle.estado_pintura == 2
            ) {
                this.control_pintura_detalle.push({
                    nombre_acordion: "Control Almacen",
                    id_proceso: 3,
                    detalle: detalle,
                });
            }
        },
        CambiarVista(nombre) {
            if (nombre == "agrupado") {
                $("#card-agrupado").css("display", "");
                $("#card-detalles").css("display", "none");
                return false;
            }
            if (nombre == "detallado") {
                $("#card-detalles").css("display", "");
                $("#card-agrupado").css("display", "none");
                return false;
            }
        },
        CalcularM2Total(item) {
            // Verificar si ambos campos están definidos
            if (item.metros_lineales != "" && item.cantidad_alistada != "") {
                // Reemplazar las comas por puntos en caso de que el usuario use coma como separador decimal
                let metros_lineales = item.metros_lineales.replace(",", ".");
                let cantidad_alistada = item.cantidad_alistada;

                // Calcular m2_total
                let total =
                    parseFloat(metros_lineales) * parseFloat(cantidad_alistada);
                item.m2_total = total;
            } else {
                // Si falta algún dato, puedes dejar m2_total como vacío o 0
                item.m2_total = 0;
            }
        },
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        ListarControlPinturaAgrupado() {
            this.control_pintura_agrupado = [];
            this.control_pintura_agrupadoold = [];
            this.todos_check_agrupado = false;
            vue_global.ajax_peticion("ListarControlPinturaAgrupado", null, [
                (respuesta) => {
                    this.control_pintura_agrupado =
                        respuesta.control_pintura_agrupado;
                    this.control_pintura_agrupadoold =
                        respuesta.control_pintura_agrupado;
                    if (
                        respuesta.control_pintura_agrupado.filter(
                            (item) => item.estado == 2
                        ).length > 0
                    ) {
                        this.CambiarNav("en_proceso");
                    } else {
                        this.CambiarNav("creado");
                    }
                },
            ]);
        },
        ListarControlPinturaDetallado() {
            vue_global.ajax_peticion("ListarControlPinturaDetallado", null, [
                (respuesta) => {
                    this.control_pintura_detallado =
                        respuesta.control_pintura_detallado;
                    //recorrer el array y reemplazar puntos por comas en los campos de medida, metros_lineales, kg_total
                    this.control_pintura_detallado.forEach((item) => {
                        item.medida = this.FormatearNumeroConDecimalesMostrar(
                            item.medida
                        );
                        item.metros_lineales =
                            this.FormatearNumeroConDecimalesMostrar(
                                item.metros_lineales
                            );
                        item.m2_total = this.FormatearNumeroConDecimalesMostrar(
                            item.m2_total
                        );
                        item.kg_total = this.FormatearNumeroConDecimalesMostrar(
                            item.kg_total
                        );
                        item.cantidad_alistada =
                            this.FormatearNumeroConDecimalesMostrar(
                                item.cantidad_alistada
                            );
                    });
                },
            ]);
        },
        VaciarCampos() {
            this.registro = {
                fecha: "",
                hora: "",
                nombre_elaboro: "",
                consecutivo: "",
                id_control_pintura: 0,
            };
            this.control_pintura_lines = [];
        },
        MostrarControl(id_control_pintura, accion, tipoDispositivo) {
            this.idPintura = id_control_pintura;
            this.VaciarCampos();
            this.btnMostrar = accion;
            this.guardando = false;
            let encabezado = this.control_pintura_agrupado.find(
                (item) => item.id == id_control_pintura
            );
            this.registro.fecha = encabezado.fecha;
            this.registro.hora = encabezado.hora;
            this.registro.nombre_elaboro = encabezado.nombre_elaboro;
            this.registro.consecutivo = encabezado.consecutivo;
            this.registro.id_control_pintura = id_control_pintura;
            this.registro.estado = encabezado.estado;
            let registro = {
                id_control_pintura: id_control_pintura,
            };
            vue_global.ajax_peticion("MostrarControlPintura", registro, [
                (respuesta) => {
                    this.radicado_pinturas = "";
                    this.control_pintura_lines =
                        respuesta.control_pintura_lines;
                    this.radicado_pinturas =
                        respuesta.control_pintura_lines[0].consecutivo_radicado;
                    this.obras_pintura =
                        respuesta.control_pintura_lines[0].nombre_obra;

                    this.control_pintura_lines.forEach((item, index) => {
                        item.medida = this.FormatearNumeroConDecimalesMostrar(
                            item.medida
                        );
                        item.metros_lineales =
                            this.FormatearNumeroConDecimalesMostrar(
                                item.metros_lineales
                            );
                        item.m2_total = this.FormatearNumeroConDecimalesMostrar(
                            item.m2_total
                        );
                        item.kg_total = this.FormatearNumeroConDecimalesMostrar(
                            item.kg_total
                        );
                        item.cantidad_alistada =
                            this.FormatearNumeroConDecimalesMostrar(
                                item.cantidad_alistada
                            );
                    });

                    this.$nextTick(() => {
                        //ordenar el array por id_radicado
                        this.control_pintura_lines.sort(
                            (a, b) => a.id_radicado - b.id_radicado
                        );
                        if (accion == "Editar") {
                            $(".select2Detalle").select2({
                                dropdownParent: $("#tabla-detalles-pintura"),
                            });
                            this.control_pintura_lines.forEach(
                                (item, index) => {
                                    $("#sel_acabdo_inicial" + index)
                                        .val(item.id_acabado_inicial)
                                        .trigger("change");
                                    if (
                                        item.id_requerimiento_aluminio_perfil ==
                                        286
                                    ) {
                                        $("#sel_referencia_perfil" + index)
                                            .val(
                                                item.id_requerimiento_aluminio_perfil
                                            )
                                            .trigger("change");
                                    }
                                }
                            );
                        }
                    });
                    if (this.tipoUser == "supervisor_pintura") {
                        this.navDetallesOrden = "recibe_pintura";
                    } else if (this.tipoUser == "pintura") {
                        this.navDetallesOrden = "en_pintura";
                    }
                    if (tipoDispositivo == "movil") {
                        $("#card-agrupado-movil").css("display", "none");
                        $("#card-movil").css("display", "none");
                        // $("#barra-superior-agrupado-movil").css("display", "none");
                        $("#card-detallado-movil").css("display", "");
                        $("#card-superior-detallado-movil").css("display", "");
                        this.$nextTick(() => {
                            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                            $('[data-bs-toggle="tooltip"]').tooltip();
                        });
                    } else {
                        $("#vista-principal-pc").css("display", "none");
                        $("#vista-crecion").css("display", "");
                    }
                },
            ]);
        },
        EliminarControlDetallado(index) {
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
                    text: "¿Está seguro que desea eliminar este control de pintura?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.control_pintura_lines.splice(index, 1);
                    }
                });
        },
        DuplicarReferenciaOrden(index) {
            if (index >= 0 && index < this.control_pintura_lines.length) {
                let itemDuplicado = JSON.parse(
                    JSON.stringify(this.control_pintura_lines[index])
                );

                itemDuplicado.id = this.generarIdUnico(); // Asegurar un ID único

                // Vaciar los campos específicos
                itemDuplicado.medida = "";
                itemDuplicado.cantidad_alistada = "";
                itemDuplicado.metros_lineales = "";
                itemDuplicado.m2_total = "";
                itemDuplicado.kg_total = "";
                itemDuplicado.codigo_sap = "";

                // Generar el código SAP
                itemDuplicado.codigo_sap =
                    itemDuplicado.alias_sap && itemDuplicado.codigo_acabado
                        ? itemDuplicado.alias_sap +
                          itemDuplicado.medida +
                          itemDuplicado.codigo_acabado
                        : "";

                // Insertar el duplicado después del original
                this.control_pintura_lines.splice(index + 1, 0, itemDuplicado);

                // Esperar al próximo render para inicializar select2
                this.$nextTick(() => {
                    $(".select2Detalle").select2({
                        dropdownParent: $("#tabla-detalles-pintura"),
                    });
                });
            }
        },
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                },
            ]);
        },
        CambiarEstado(id_proceso, id_control_pintura_line, estado) {
            //buscar en el array y cambiar el estado
            let detalle = this.control_pintura_detallado.find(
                (item) => item.id == id_control_pintura_line
            );
            if (detalle) {
                if (id_proceso == 1) {
                    detalle.estado_recibe_pintura = estado;
                } else if (id_proceso == 2) {
                    detalle.estado_pintura = estado;
                } else {
                    detalle.estado_almacen = estado;
                }
            }
            //buscar en this.control_pintura_lines y cambiar el estado
            let line = this.control_pintura_lines.find(
                (item) => item.id == id_control_pintura_line
            );
            if (line) {
                if (id_proceso == 1) {
                    line.estado_recibe_pintura = estado;
                } else if (id_proceso == 2) {
                    line.estado_pintura = estado;
                } else {
                    line.estado_almacen = estado;
                }
            }
        },
        ActualizarDatosDetalle(
            id_control_pintura_line,
            cantidad_recibida,
            idProceso
        ) {
            let detalle = this.control_pintura_detallado.find(
                (item) => item.id == id_control_pintura_line
            );
            if (!detalle) return;

            const sumarCantidad = (actual, nueva) =>
                parseFloat(actual || 0) + parseFloat(nueva || 0);

            if (idProceso == 1) {
                detalle.total_recibe_pintura = sumarCantidad(
                    detalle.total_recibe_pintura,
                    cantidad_recibida
                );

                if ([1, 2].includes(detalle.estado_recibe_pintura)) {
                    this.control_pintura_detalle.push({
                        nombre_acordion: "Enviar Pintadas",
                        id_proceso: 2,
                        detalle: detalle,
                    });
                }
            } else if (idProceso == 2) {
                detalle.total_entregado_pintura = sumarCantidad(
                    detalle.total_entregado_pintura,
                    cantidad_recibida
                );

                if ([1, 2].includes(detalle.estado_recibe_pintura)) {
                    this.control_pintura_detalle.push({
                        nombre_acordion: "Control Almacen",
                        id_proceso: 3,
                        detalle: detalle,
                    });
                }
            }

            let lines = this.control_pintura_lines.find(
                (item) => item.id == id_control_pintura_line
            );
            if (!lines) return;

            if (idProceso == 1) {
                lines.total_recibe_pintura = sumarCantidad(
                    lines.total_recibe_pintura,
                    cantidad_recibida
                );
                lines.estado_recibe_pintura = detalle.estado_recibe_pintura;
            } else if (idProceso == 2) {
                lines.total_entregado_pintura = sumarCantidad(
                    lines.total_entregado_pintura,
                    cantidad_recibida
                );
                lines.estado_pintura = detalle.estado_pintura;
            } else if (idProceso == 3) {
                lines.total_entregado_almacen = sumarCantidad(
                    lines.total_entregado_almacen,
                    cantidad_recibida
                );
                lines.estado_almacen = detalle.estado_almacen;
            }
        },

        // ActualizarDatosDetalle(
        //   id_control_pintura_line,
        //   cantidad_recibida,
        //   idProceso
        // ) {
        //   let detalle = this.control_pintura_detallado.find(
        //     (item) => item.id == id_control_pintura_line
        //   );
        //   if (detalle) {
        //     if (idProceso == 1) {
        //       let total_recibe_pintura =
        //         detalle.total_recibe_pintura != null
        //           ? detalle.total_recibe_pintura
        //           : 0;
        //       let cantidad =
        //         parseFloat(cantidad_recibida) + parseFloat(total_recibe_pintura);
        //       detalle.total_recibe_pintura = cantidad;
        //       //buscar en this.control_pintura_detalle y eliminar el registro de id_proceso 2
        //       // let index = this.control_pintura_detalle.findIndex(
        //       //   (item) => item.id_proceso == 2
        //       // );
        //       // if (index != -1) {
        //       //   this.control_pintura_detalle.splice(index, 1);
        //       // }
        //       if (detalle.estado_recibe_pintura == 1 || detalle.estado_recibe_pintura == 2) {
        //         this.control_pintura_detalle.push({
        //           nombre_acordion: "Control Pintura",
        //           id_proceso: 2,
        //           detalle: detalle,
        //         });
        //       }
        //     }else if (idProceso == 2) {
        //       let total_entregado_pintura =
        //         detalle.total_entregado_pintura != null
        //           ? detalle.total_entregado_pintura
        //           : 0;
        //       let cantidad =
        //         parseFloat(cantidad_recibida) + parseFloat(total_entregado_pintura);
        //       detalle.total_entregado_pintura = cantidad;
        //       //buscar en this.control_pintura_detalle y eliminar el registro de id_proceso 2
        //       // let index = this.control_pintura_detalle.findIndex(
        //       //   (item) => item.id_proceso == 3
        //       // );
        //       // if (index != -1) {
        //       //   this.control_pintura_detalle.splice(index, 1);
        //       // }
        //       if (detalle.estado_recibe_pintura == 1 || detalle.estado_recibe_pintura == 2) {
        //         this.control_pintura_detalle.push({
        //           nombre_acordion: "Control Almacen",
        //           id_proceso: 3,
        //           detalle: detalle,
        //         });
        //       }
        //     }
        //     let lines = this.control_pintura_lines.find(
        //       (item) => item.id == id_control_pintura_line
        //     );
        //     if (lines) {
        //       if (idProceso == 1) {
        //         let total_recibe_pintura =
        //           lines.total_recibe_pintura != null
        //             ? lines.total_recibe_pintura
        //             : 0;
        //         let cantidad_recibe_pintura =
        //           parseFloat(cantidad_recibida) +
        //           parseFloat(total_recibe_pintura);
        //         lines.total_recibe_pintura = cantidad_recibe_pintura;
        //         lines.estado_recibe_pintura = detalle.estado_recibe_pintura;
        //       } else if(idProceso == 2){
        //         let total_entregado_pintura =
        //           lines.total_entregado_pintura != null
        //             ? lines.total_entregado_pintura
        //             : 0;
        //         let cantidad_pintura =
        //           parseFloat(cantidad_recibida) +
        //           parseFloat(total_entregado_pintura);
        //         lines.total_entregado_pintura = cantidad_pintura;
        //         lines.estado_pintura = detalle.estado_pintura;
        //       }else{
        //         let total_entregado_almacen =
        //           lines.total_entregado_almacen != null
        //             ? lines.total_entregado_almacen
        //             : 0;
        //         let cantidad_almacen =
        //           parseFloat(cantidad_recibida) +
        //           parseFloat(total_entregado_almacen);
        //         lines.total_entregado_almacen = cantidad_almacen;
        //         lines.estado_almacen = detalle.estado_almacen;

        //       }
        //     }
        //   }
        // },
        VolverMovil() {
            $("#card-agrupado-movil").css("display", "");
            $("#card-movil").css("display", "");
            // $("#barra-superior-agrupado-movil").css("display", "");
            $("#card-detallado-movil").css("display", "none");
            $("#card-superior-detallado-movil").css("display", "none");
        },
        RecibirTodaLaCantida(item) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });

            let alertText =
                "¿Está seguro de confirmar la cantidad de piezas recibidas?";
            let confirmButtonText = "Sí, confirmar";

            // Cambiar mensaje si es supervisor_pintura en recibe_pintura
            if (
                this.tipoUser == "supervisor_pintura" &&
                this.navDetallesOrden == "en_pintura"
            ) {
                alertText =
                    "¿Está seguro de enviar la cantidad de piezas pintadas?";
                confirmButtonText = "Sí, enviar";
            }
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta!",
                    text: alertText,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: confirmButtonText,
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.guardando = true;

                        let cantidad_recibida = 0;
                        let idProceso = 0;
                        let id_control_pintura_line = item.id;
                        let observacion = "";
                        let estado = null;

                        // Asegurarse de que los valores sean numéricos
                        const cantidadAlistada =
                            parseFloat(item.cantidad_alistada) || 0;
                        const totalRecibePintura =
                            parseFloat(item.total_recibe_pintura) || 0;
                        const totalEntregadoAlmacen =
                            parseFloat(item.total_entregado_almacen) || 0;
                        const totalEntregadoPintura =
                            parseFloat(item.total_entregado_pintura) || 0;

                        if (
                            this.tipoUser == "supervisor_pintura" &&
                            this.navDetallesOrden == "recibe_pintura"
                        ) {
                            cantidad_recibida =
                                cantidadAlistada - totalRecibePintura;
                            idProceso = 1;
                            estado = 2;
                        } else if (
                            this.tipoUser == "supervisor_pintura" &&
                            this.navDetallesOrden == "en_pintura"
                        ) {
                            cantidad_recibida =
                                totalRecibePintura - totalEntregadoPintura;
                            idProceso = 2;

                            let cantidad =
                                cantidad_recibida + totalEntregadoPintura;
                            estado = cantidad == cantidadAlistada ? 2 : 1;
                        } else {
                            cantidad_recibida =
                                totalEntregadoPintura - totalEntregadoAlmacen;
                            idProceso = 3;

                            let cantidad =
                                cantidad_recibida + totalEntregadoAlmacen;
                            estado = cantidad == cantidadAlistada ? 2 : 1;
                        }

                        let registro = {
                            id_control_pintura_line: id_control_pintura_line,
                            cantidad_recibida: cantidad_recibida,
                            observacion: observacion,
                            estado: estado,
                            id_proceso: idProceso,
                        };
                        vue_global.ajax_peticion(
                            "GuardarEntregaPerfil",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text:
                                            respuesta.Tipo == "success"
                                                ? "La cantidad de piezas se confirmó correctamente."
                                                : "Algo salió mal, por favor contase con el administrador del sistema.",
                                        timer: 2000,
                                    });
                                    this.guardando = false;
                                    if (respuesta.Tipo == "success") {
                                        this.ListarControlPinturaAgrupado();
                                        this.ListarControlPinturaDetallado();
                                        let lines =
                                            this.control_pintura_lines.find(
                                                (item) =>
                                                    item.id ==
                                                    id_control_pintura_line
                                            );
                                        if (lines) {
                                            if (idProceso == 1) {
                                                let total_recibe_pintura =
                                                    lines.total_recibe_pintura !=
                                                    null
                                                        ? lines.total_recibe_pintura
                                                        : 0;
                                                let cantidad =
                                                    parseInt(
                                                        cantidad_recibida
                                                    ) +
                                                    parseInt(
                                                        total_recibe_pintura
                                                    );
                                                lines.total_recibe_pintura =
                                                    cantidad;
                                                lines.estado_recibe_pintura =
                                                    estado;
                                            } else if (idProceso == 2) {
                                                let total_entregado_pintura =
                                                    lines.total_entregado_pintura !=
                                                    null
                                                        ? lines.total_entregado_pintura
                                                        : 0;
                                                let cantidad_pintura =
                                                    parseInt(
                                                        cantidad_recibida
                                                    ) +
                                                    parseInt(
                                                        total_entregado_pintura
                                                    );
                                                lines.total_entregado_pintura =
                                                    cantidad_pintura;
                                                lines.estado_pintura = estado;
                                            } else {
                                                let total_entregado_almacen =
                                                    lines.total_entregado_almacen !=
                                                    null
                                                        ? lines.total_entregado_almacen
                                                        : 0;
                                                let cantidad_almacen =
                                                    parseInt(
                                                        cantidad_recibida
                                                    ) +
                                                    parseInt(
                                                        total_entregado_almacen
                                                    );
                                                lines.total_entregado_almacen =
                                                    cantidad_almacen;
                                                lines.estado_almacen = estado;
                                            }
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        RecibirTodaLaOrden() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });

            let alertText =
                "¿Está seguro de confirmar la recepción de todas las piezas?";
            let confirmButtonText = "Sí, confirmar";

            // Cambiar mensaje si es supervisor_pintura en recibe_pintura
            if (
                this.tipoUser == "supervisor_pintura" &&
                this.navDetallesOrden == "en_pintura"
            ) {
                alertText =
                    "¿Está seguro de realizar el envío de todas las piezas pintadas?";
                confirmButtonText = "Sí, enviar";
            }
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta!",
                    text: alertText,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: confirmButtonText,
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.guardando = true;
                        // Iterar sobre todas las líneas de control de pintura
                        this.control_pintura_lines.forEach((item) => {
                            let cantidad_recibida = 0;
                            let idProceso = 0;
                            let id_control_pintura_line = item.id;
                            let estado = null;

                            // Asegurarse de que los valores sean numéricos
                            const cantidadAlistada =
                                parseFloat(item.cantidad_alistada) || 0;
                            const totalRecibePintura =
                                parseFloat(item.total_recibe_pintura) || 0;
                            const totalEntregadoAlmacen =
                                parseFloat(item.total_entregado_almacen) || 0;
                            const totalEntregadoPintura =
                                parseFloat(item.total_entregado_pintura) || 0;

                            if (
                                this.tipoUser == "supervisor_pintura" &&
                                this.navDetallesOrden == "recibe_pintura" &&
                                item.estado_recibe_pintura == null
                            ) {
                                cantidad_recibida =
                                    cantidadAlistada - totalRecibePintura;
                                idProceso = 1;
                                estado = 2; // Confirmado
                            } else if (
                                this.tipoUser == "supervisor_pintura" &&
                                this.navDetallesOrden == "en_pintura" &&
                                item.estado_pintura == null
                            ) {
                                cantidad_recibida =
                                    totalRecibePintura - totalEntregadoPintura;
                                idProceso = 2;
                                let cantidad =
                                    cantidad_recibida + totalEntregadoPintura;
                                estado = cantidad == cantidadAlistada ? 2 : 1; // Confirmado o en progreso
                            } else if (
                                this.tipoUser == "almacen_aluminio" &&
                                item.estado_almacen == null
                            ) {
                                cantidad_recibida =
                                    totalEntregadoPintura -
                                    totalEntregadoAlmacen;
                                idProceso = 3;
                                let cantidad =
                                    cantidad_recibida + totalEntregadoAlmacen;
                                estado = cantidad == cantidadAlistada ? 2 : 1; // Confirmado o en progreso
                            }

                            // Solo guardar registro si la cantidad recibida es mayor que 0
                            if (cantidad_recibida > 0) {
                                let registro = {
                                    id_control_pintura_line:
                                        id_control_pintura_line,
                                    cantidad_recibida: cantidad_recibida,
                                    observacion: "", // Puede agregar observaciones si es necesario
                                    estado: estado,
                                    id_proceso: idProceso,
                                };

                                // Llamada Ajax para guardar el registro
                                vue_global.ajax_peticion(
                                    "GuardarEntregaPerfil",
                                    registro,
                                    [
                                        (respuesta) => {
                                            Swal.fire({
                                                icon: respuesta.Tipo,
                                                title: respuesta.Titulo,
                                                text:
                                                    respuesta.Tipo == "success"
                                                        ? "La cantidad de piezas se confirmó correctamente."
                                                        : "Algo salió mal, por favor contase con el administrador del sistema.",
                                                timer: 2000,
                                            });

                                            this.guardando = false;
                                            if (respuesta.Tipo == "success") {
                                                this.ListarControlPinturaAgrupado();
                                                this.ListarControlPinturaDetallado();

                                                let lines =
                                                    this.control_pintura_lines.find(
                                                        (item) =>
                                                            item.id ==
                                                            id_control_pintura_line
                                                    );

                                                if (lines) {
                                                    if (idProceso == 1) {
                                                        let total_recibe_pintura =
                                                            lines.total_recibe_pintura ||
                                                            0;
                                                        lines.total_recibe_pintura =
                                                            total_recibe_pintura +
                                                            cantidad_recibida;
                                                        lines.estado_recibe_pintura =
                                                            estado;
                                                    } else if (idProceso == 2) {
                                                        let total_entregado_pintura =
                                                            lines.total_entregado_pintura ||
                                                            0;
                                                        lines.total_entregado_pintura =
                                                            total_entregado_pintura +
                                                            cantidad_recibida;
                                                        lines.estado_pintura =
                                                            estado;
                                                    } else if (idProceso == 3) {
                                                        let total_entregado_almacen =
                                                            lines.total_entregado_almacen ||
                                                            0;
                                                        lines.total_entregado_almacen =
                                                            total_entregado_almacen +
                                                            cantidad_recibida;
                                                        lines.estado_almacen =
                                                            estado;
                                                    }
                                                }
                                            }
                                        },
                                    ]
                                );
                            }
                        });
                    }
                });
        },
        CalcularTotal(campo, nombreArray) {
            let total = 0;
            let array = this[nombreArray]; // Obtiene el array dinámicamente desde this

            array.forEach((item) => {
                const valor = item[campo];

                // Verifica si el valor existe y si es una cadena, de lo contrario, conviértelo
                const valorNumerico = parseFloat(
                    typeof valor == "string"
                        ? valor.replace(/\./g, "").replace(",", ".")
                        : valor
                );
                // Suma si el valor es un número válido
                if (!isNaN(valorNumerico)) {
                    total += valorNumerico;
                }
            });
            return this.FormatearNumeroConDecimalesMostrar(total);
        },
        CalcularM2TotalMostrar(
            cantidad,
            metros_lineales,
            id_control_pintura_line
        ) {
            let total = 0;
            if (cantidad != "" && metros_lineales != "") {
                let valor = metros_lineales;
                const valorNumerico = parseFloat(
                    typeof valor == "string" ? valor.replace(",", ".") : valor
                );

                total = parseFloat(cantidad) * parseFloat(valorNumerico);
            }
            return this.formatear_numeros(total);
        },
        cargandoImportante() {
            let timerInterval;
            const swalInstance = Swal.fire({
                title: "Importando...",
                html: "", // Inicializa el valor dentro de <b>
                showConfirmButton: false, // Desactiva el botón de confirmación
                allowOutsideClick: false, // Evita que se cierre haciendo clic fuera de la alerta
                allowEscapeKey: false, // Evita que se cierre con la tecla Escape
                didOpen: () => {
                    Swal.showLoading(); // Muestra el indicador de carga
                    const b = Swal.getHtmlContainer().querySelector("b"); // Selecciona el <b> después de abrir la alerta
                    timerInterval = setInterval(() => {
                        // Solo actualiza el contenido si <b> fue encontrado
                        if (b) {
                            b.textContent = Math.trunc(
                                Swal.getTimerLeft() / 1000
                            ); // Actualiza el contenido del <b>
                        }
                    }, 1000); // Cambiado a 1000ms para que se actualice cada segundo
                },
                willClose: () => {
                    clearInterval(timerInterval); // Limpia el intervalo al cerrar la alerta
                },
            });
        },
        AbrirModalImportarRequerimientosAluminio() {
            $("#modal_importar_requerimiento_pinturas").modal("show");
        },
        AbrirModalImportarPlanos() {
            $("#modal_importar_planos").modal("show");
        },
        CambiarNavDetallesOrden(nav) {
            this.navDetallesOrden = nav;
        },
        cantidadMostrar(item) {
            // Asegurar que los valores sean numéricos
            const cantidadAlistada = parseFloat(item.cantidad_alistada) || 0;
            const totalRecibePintura =
                parseFloat(item.total_recibe_pintura) || 0;
            const totalEntregadoPintura =
                parseFloat(item.total_entregado_pintura) || 0;
            const totalEntregadoAlmacen =
                parseFloat(item.total_entregado_almacen) || 0;
            if (
                this.tipoUser == "supervisor_pintura" &&
                item.estado_recibe_pintura != null &&
                item.estado_recibe_pintura != 2 &&
                this.navDetallesOrden == "recibe_pintura"
            ) {
                return cantidadAlistada - totalRecibePintura;
            }
            if (
                this.tipoUser == "supervisor_pintura" &&
                item.estado_recibe_pintura != null &&
                this.navDetallesOrden == "en_pintura"
            ) {
                console.log("totalEntregadoPintura", totalEntregadoPintura);
                return totalRecibePintura - totalEntregadoPintura;
            }
            if (
                this.tipoUser == "almacen_aluminio" &&
                item.estado_pintura != null &&
                item.estado_almacen != 2
            ) {
                return totalEntregadoPintura - totalEntregadoAlmacen;
            }
            if (
                (this.tipoUser == "supervisor_pintura" &&
                    item.estado_recibe_pintura == null &&
                    this.navDetallesOrden == "recibe_pintura") ||
                (this.tipoUser == "supervisor_pintura" &&
                    item.estado_pintura == null &&
                    item.estado_recibe_pintura == 2 &&
                    this.navDetallesOrden == "en_pintura") ||
                (this.tipoUser == "almacen_aluminio" &&
                    item.estado_pintura == 2 &&
                    item.estado_almacen == null)
            ) {
                return cantidadAlistada;
            }
            return 0;
        },
        cantidadEnviada(item) {
            if (
                this.tipoUser == "almacen_aluminio" &&
                item.estado_pintura != 2
            ) {
                return item.total_entregado_pintura;
            } else {
                return item.cantidad_alistada;
            }
        },
        getBadgeClass(item) {
            if (
                this.tipoUser == "almacen_aluminio" &&
                item.estado_pintura == null &&
                item.estado_almacen == null
            ) {
                return "badge bg-soft-dark text-dark";
            }
            if (
                (item.estado_recibe_pintura == null &&
                    (this.tipoUser == "supervisor_pintura" ||
                        this.tipoUser == "pintura") &&
                    this.navDetallesOrden == "recibe_pintura") ||
                (item.estado_pintura == null &&
                    (this.tipoUser == "supervisor_pintura" ||
                        this.tipoUser == "pintura") &&
                    this.navDetallesOrden == "en_pintura") ||
                (item.estado_almacen == null &&
                    this.tipoUser == "almacen_aluminio")
            ) {
                return "badge bg-soft-info text-info";
            }

            if (
                (item.estado_recibe_pintura == 1 &&
                    (this.tipoUser == "supervisor_pintura" ||
                        this.tipoUser == "pintura")) ||
                (item.estado_pintura == 1 &&
                    (this.tipoUser == "supervisor_pintura" ||
                        this.tipoUser == "pintura") &&
                    this.navDetallesOrden == "en_pintura") ||
                (item.estado_almacen == 1 &&
                    this.tipoUser == "almacen_aluminio")
            ) {
                return "badge bg-soft-warning text-warning";
            }

            if (
                (item.estado_recibe_pintura == 2 &&
                    (this.tipoUser == "supervisor_pintura" ||
                        this.tipoUser == "pintura") &&
                    this.navDetallesOrden == "recibe_pintura") ||
                (item.estado_pintura == 2 &&
                    (this.tipoUser == "supervisor_pintura" ||
                        this.tipoUser == "pintura") &&
                    this.navDetallesOrden == "en_pintura") ||
                (item.estado_almacen == 2 &&
                    this.tipoUser == "almacen_aluminio")
            ) {
                return "badge bg-soft-success text-success";
            }

            return ""; // Clase por defecto, si no coincide nada
        },

        // getBadgeClass(item) {

        //     if (
        //         this.tipoUser == "almacen_aluminio" &&
        //         item.estado_pintura == null &&
        //         item.estado_almacen == null
        //     ) {
        //         return "badge bg-soft-dark text-dark";
        //     }
        //     if (
        //         (item.estado_recibe_pintura == null &&
        //             (this.tipoUser == "supervisor_pintura" ||
        //                 this.tipoUser == "pintura") && this.navDetallesOrden == 'recibe_pintura' )||
        //                 (item.estado_pintura == null &&
        //                     (this.tipoUser == "supervisor_pintura" ||
        //                         this.tipoUser == "pintura") && this.navDetallesOrden == 'en_pintura') ||
        //         (item.estado_almacen == null &&
        //             this.tipoUser == "almacen_aluminio")
        //     ) {
        //         return "badge bg-soft-info text-info";
        //     }
        //     if (
        //         (item.estado_recibe_pintura == 1 &&
        //             (this.tipoUser == "supervisor_pintura" ||
        //                 this.tipoUser == "pintura") ||
        //                 (item.estado_pintura == 1 &&
        //                     (this.tipoUser == "supervisor_pintura" ||
        //                         this.tipoUser == "pintura") && this.navDetallesOrden == 'en_pintura') ||
        //         (item.estado_almacen == 1 &&
        //             this.tipoUser == "almacen_aluminio")
        //     ) {
        //         return "badge bg-soft-warning text-warning";
        //     }
        //     if (
        //         (item.estado_pintura == 2 &&
        //             (this.tipoUser == "supervisor_pintura" ||
        //                 this.tipoUser == "pintura") && this.navDetallesOrden == 'recibe_pintura') ||
        //                 (item.estado_pintura == 2 &&
        //                     (this.tipoUser == "supervisor_pintura" ||
        //                         this.tipoUser == "pintura") && this.navDetallesOrden == 'en_pintura')
        //         (item.estado_almacen == 2 &&
        //             this.tipoUser == "almacen_aluminio")
        //     ) {
        //         return "badge bg-soft-success text-success";
        //     }
        //     return ""; // Clase por defecto, si no coincide nada
        // },
        agruparPorRadicado() {
            const agrupados = {};

            this.control_pintura_lines.forEach((item) => {
                const radicado = item.consecutivo_radicado;

                if (!agrupados[radicado]) {
                    agrupados[radicado] = {
                        consecutivo_radicado: radicado,
                        nombre_obra: item.nombre_obra, // Se asume que todos los registros del mismo radicado tienen el mismo nombre_obra
                        control_pintura_lines: [], // Cambié 'lines' a 'control_pintura_lines' para que coincida con tu estructura
                    };
                }

                agrupados[radicado].control_pintura_lines.push(item); // Agregamos el item en 'control_pintura_lines'
            });

            return Object.values(agrupados);
        },
        // CalcularMetrosLineales(index) {
        //   let item = this.control_pintura_lines[index];
        //   if (item.medida) {
        //     item.codigo_sap =;
        //   }
        //   if (!item.medida || !item.cantidad_alistada) {
        //     item.metros_lineales = "";
        //     item.m2_total = "";
        //     item.kg_total = "";
        //     return;
        //   }

        //   let cantidad = String(item.cantidad_alistada).replace(/\./g, "").replace(",",".") || 0;
        //   let longitud = String(item.medida).replace(/\./g, "").replace(",",".") || 0;
        //   let perimetro = Number(item.perimetro) || 0;
        //   let kg = Number(item.kg) || 0;
        //   item.medida = this.FormatearAMilesConDecimales(item.medida,true);
        //   item.cantidad_alistada = this.FormatearAMilesConDecimales(item.cantidad_alistada,false);
        //   if (longitud) {
        //     longitud = Number(longitud);
        //     cantidad = Number(cantidad);
        //     item.codigo_sap = item.alias_sap + longitud + item.codigo_acabado;
        //     let metros_lineales = (longitud / 1000) * cantidad;
        //     let m2_total = (perimetro / 1000) * metros_lineales;
        //     let kg_total = kg * metros_lineales;

        //     // Aplicar formato solo si tiene decimales
        //     item.metros_lineales = this.FormatearNumeroConDecimalesMostrar(metros_lineales);
        //     item.m2_total = this.FormatearNumeroConDecimalesMostrar(m2_total);
        //     item.kg_total = this.FormatearNumeroConDecimalesMostrar(kg_total);
        //   } else {
        //     item.metros_lineales = "";
        //     item.m2_total = "";
        //     item.kg_total = "";
        //   }
        // },
        CalcularMetrosLineales(index) {
            let item = this.control_pintura_lines[index];

            if (!item) return; // Validación de seguridad

            let longitud = item.medida
                ? String(item.medida).replace(/\./g, "").replace(",", ".")
                : "";
            let cantidad = item.cantidad_alistada
                ? String(item.cantidad_alistada)
                      .replace(/\./g, "")
                      .replace(",", ".")
                : "";

            let perimetro = Number(item.perimetro) || 0;
            let kg = Number(item.kg) || 0;

            // 🔹 Si "medida" tiene un valor válido
            if (longitud) {
                longitud = Number(longitud);
                item.medida = this.FormatearAMilesConDecimales(
                    item.medida,
                    true
                ); // Formatear medida
                console.log(item.alias_sap, item.codigo_acabado);
                item.codigo_sap =
                    item.alias_sap && item.codigo_acabado
                        ? `${item.alias_sap}${longitud || ""}${
                              item.codigo_acabado
                          }`
                        : "";
            }

            // 🔹 Si "cantidad_alistada" tiene un valor válido
            if (cantidad) {
                cantidad = Number(cantidad);
                item.cantidad_alistada = this.FormatearAMilesConDecimales(
                    item.cantidad_alistada,
                    false
                ); // Formatear cantidad
            }

            // 🔹 Calcular metros lineales, m2 total y kg total SOLO si ambos valores son válidos
            if (longitud && cantidad) {
                let metros_lineales = (longitud / 1000) * cantidad;
                let m2_total = (perimetro / 1000) * metros_lineales;
                let kg_total = kg * metros_lineales;

                item.metros_lineales =
                    this.FormatearNumeroConDecimalesMostrar(metros_lineales);
                item.m2_total =
                    this.FormatearNumeroConDecimalesMostrar(m2_total);
                item.kg_total =
                    this.FormatearNumeroConDecimalesMostrar(kg_total);
            } else {
                item.metros_lineales = "";
                item.m2_total = "";
                item.kg_total = "";
            }
        },
        // Función auxiliar para manejar el formato de números
        formatNumber(value) {
            return value % 1 == 0
                ? String(value)
                : String(value.toFixed(2)).replace(".", ",");
        },
        getClasRadicado(radicado) {
            // Si el tipo de usuario es 'pintura' o 'supervisor_pintura' o 'admin'
            if (
                this.tipoUser == "supervisor_pintura" ||
                this.tipoUser == "pintura"
            ) {
                // Declaramos la variable estados antes de usarla
                let estados = [];

                // Verifica el estado de todas las líneas del radicado
                if (this.navDetallesOrden == "recibe_pintura") {
                    estados = radicado.control_pintura_lines.map(
                        (item) => item.estado_recibe_pintura
                    );
                } else {
                    estados = radicado.control_pintura_lines.map(
                        (item) => item.estado_pintura
                    );
                }

                // Convertimos los valores a números para evitar problemas de comparación
                estados = estados.map((estado) =>
                    estado != null ? Number(estado) : estado
                );

                // Si todas las líneas tienen estado 2, se asigna la clase 'success'
                if (estados.every((estado) => estado == 2)) {
                    return "accordion-success";
                }

                // Si todos los estados son null, se asigna la clase 'info'
                if (estados.every((estado) => estado == null)) {
                    return "accordion-info";
                }

                // Si alguna línea tiene estado 1 o 2, se asigna la clase 'warning'
                if (estados.includes(1) || estados.includes(2)) {
                    return "accordion-warning";
                }
            } else if (this.tipoUser == "almacen_aluminio") {
                // Verifica el estado de todas las líneas del radicado para 'almacen_aluminio'
                const estadosAlmacen = radicado.control_pintura_lines.map(
                    (item) => item.estado_almacen
                );

                // Si todos los estados de 'estado_pintura' son null y 'estado_almacen' también es null
                if (
                    radicado.control_pintura_lines.every(
                        (item) =>
                            item.estado_pintura == null &&
                            item.estado_almacen == null
                    )
                ) {
                    return "accordion-dark"; // Se asigna 'accordion-light'
                }

                // Si todos los estados de 'estado_pintura' son 1 o 2 y 'estado_almacen' es null
                if (
                    radicado.control_pintura_lines.every(
                        (item) =>
                            (item.estado_pintura == 1 ||
                                item.estado_pintura == 2) &&
                            item.estado_almacen == null
                    )
                ) {
                    return "accordion-info"; // Se asigna 'accordion-info'
                }

                // Si todos los estados de 'estado_almacen' son 2
                if (estadosAlmacen.every((estado) => estado == 2)) {
                    return "accordion-success"; // Se asigna 'accordion-success'
                }

                // Si alguno de los estados de 'estado_almacen' es 1 o 2, se asigna 'accordion-warning'
                if (estadosAlmacen.includes(1) || estadosAlmacen.includes(2)) {
                    return "accordion-warning"; // Se asigna 'accordion-warning'
                }
            }
            // Si no es 'almacen_aluminio' ni uno de los otros roles, la clase por defecto es 'info'
            return "accordion-info";
        },
        ImportarRequerimientosAluminio() {
            const inputFile = document.getElementById(
                "file_archivo_requerimiento"
            ); //Tomamos el input y miramos si está vacio o no
            // Validar si el input tiene un archivo seleccionado
            if (!inputFile.files.length) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar un archivo antes de subir.",
                });
                return false; // Evitar que continúe si no hay archivo
            }
            this.cargandoImportante();
            vue_global.ajax_archivo_peticion(
                "ImportarRequerimientoAluminio",
                "file_archivo_requerimiento",
                null,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            setTimeout(() => {
                                $(
                                    "#modal_importar_requerimiento_pinturas"
                                ).modal("hide");
                            }, 1000);
                        }
                    },
                ]
            );
        },
        ImportarPlano() {
            const inputFile = document.getElementById("file_archivo_plano"); //Tomamos el input y miramos si está vacio o no
            // Validar si el input tiene un archivo seleccionado
            if (!inputFile.files.length) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar un archivo antes de subir.",
                });
                return false; // Evitar que continúe si no hay archivo
            }
            vue_global.ajax_archivo_peticion(
                "ImportarPlano",
                "file_archivo_plano",
                null,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            // $("#modal_importar_planos").modal("hide");
                        }
                    },
                ]
            );
        },
        FormatearNumeroConDecimalesMostrar(numero) {
            if (!numero) return "";
            // Convertimos el número a un string y verificamos si tiene decimales
            let partes = numero.toString().split(".");

            // Formateamos la parte entera con separadores de miles
            partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");

            // Si tiene decimales, los convertimos en coma
            if (partes[1]) {
                partes[1] = partes[1].substring(0, 2); // Limitar a dos decimales
                return partes.join(","); // Unir con coma como separador decimal
            }

            return partes[0]; // Si no tiene decimales, solo devolvemos la parte entera
        },
        FormatearAMilesConDecimales(numero, decimales = true) {
            // Verificar si el valor es nulo, vacío o no es un número
            if (!numero) return "";
            // Convertir el valor a string y eliminar caracteres no numéricos excepto coma y punto
            numero = numero.toString().replace(/[^\d,\.]/g, "");
            // Separar la parte entera y la parte decimal (si existe)
            let [parteEntera, parteDecimal] = numero.split(",");
            // Eliminar cualquier punto extra en la parte entera
            if (parteEntera) {
                parteEntera = parteEntera.replace(/\./g, ""); // Eliminar todos los puntos de la parte entera
            }
            // Formatear la parte entera con punto como separador de miles
            if (parteEntera) {
                parteEntera = parteEntera.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }
            // Si decimales es `false`, devolver solo la parte entera
            if (!decimales) {
                return parteEntera;
            }
            // Si no hay parte decimal pero el número tenía coma, mantener la coma
            if (!parteDecimal && numero.includes(",")) {
                return `${parteEntera},`;
            }
            // Limitar la parte decimal a dos decimales si existe
            if (parteDecimal) {
                parteDecimal = parteDecimal.substring(0, 2);
            }
            return `${parteEntera}${parteDecimal ? "," + parteDecimal : ""}`;
        },
        MostrarPlano(url_plano) {
            this.url_plano = "";
            this.url_plano = url_plano;
            $("#modal_plano").modal("show");
        },
        async descargarPDFPintura(id_control_pintura) {
            return new Promise((resolve) => {
                //buscar en el array de control_pintura_detallado y llenar let control_pintura_lines
                let control_pintura_lines = [];
                this.control_pintura_lines = [];
                control_pintura_lines = this.control_pintura_detallado.filter(
                    (item) => item.id_control_pintura == id_control_pintura
                );
                let control_pintura = this.control_pintura_agrupadoold.find(
                    (item) => item.id == id_control_pintura
                );
                if (
                    !control_pintura_lines ||
                    control_pintura_lines.length == 0 ||
                    !control_pintura
                ) {
                    setTimeout(() => {
                        resolve();
                    }, 2000); // Simulación de 2 segundos por descarga
                    return false;
                }
                this.control_pintura_lines = control_pintura_lines;
                const fechaHoy = new Date();
                const fechaFormateada = fechaHoy.toISOString().split("T")[0];
                let consecutivo = control_pintura.consecutivo;
                let fecha = control_pintura.fecha;
                let hora = control_pintura.hora;
                let nombre_elaboro =
                    control_pintura.nombre_elaboro?.toUpperCase() || "";
                let datos = control_pintura_lines;

                let TotalMedida = 0,
                    TotalCantidadAlistada = 0,
                    TotalM2Unidad = 0,
                    TotalM2Total = 0,
                    TotalKg = 0;

                // Dividir los datos en grupos de 24 filas
                let paginas = [];
                let totalPaginas = Math.ceil(datos.length / 23);
                for (let i = 0; i < datos.length; i += 23) {
                    let filasHTML = "";
                    let datosPagina = datos.slice(i, i + 23);
                    let numeroPagina = paginas.length + 1;

                    // Generar filas con datos
                    datosPagina.forEach((dato, index) => {
                        let medidaTotal = datos[i].m2_total
                            ? datos[i].m2_total
                            : "";

                        // Reemplazamos la coma por un punto antes de convertir a número
                        TotalMedida += Number(
                            datos[i].medida.replace(",", ".")
                        );
                        TotalCantidadAlistada += Number(
                            datos[i].cantidad_alistada.replace(",", ".")
                        );
                        TotalM2Unidad += Number(
                            datos[i].metros_lineales.replace(",", ".")
                        );
                        TotalM2Total += Number(medidaTotal.replace(",", "."));
                        TotalKg += Number(datos[i].kg_total.replace(",", "."));

                        filasHTML += `
            <tr>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.consecutivo_radicado || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">
                ${
                    dato.nombre_obra
                        ? dato.nombre_obra.length > 15
                            ? dato.nombre_obra.substring(0, 15) + "..."
                            : dato.nombre_obra
                        : ""
                }
              </td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.referencia_perfil || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.acabado_inicial.toUpperCase() || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.acabado_requerido || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.medida || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.cantidad_alistada || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.metros_lineales || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.m2_total || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.kg_total || ""
              }</td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${
                  dato.observaciones || ""
              }</td>
            </tr>
            `;
                    });

                    // Rellenar con filas vacías si hay menos de 24 datos
                    for (let j = datosPagina.length; j < 23; j++) {
                        filasHTML += `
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
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
            </tr>
            `;
                    }

                    // Generar estructura HTML para cada página
                    let contenidoHTML = `
            <div class="pagina">
              <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                <div style="text-align: left;">
                  <p style="margin: 0;">Control producto terminado : ${consecutivo}</p>
                </div>
                <div style="text-align: center; flex-grow: 1;">
                  <p style="margin: 0;">Página ${numeroPagina} de ${totalPaginas}</p>
                </div>
                <div style="text-align: right;">
                  <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                </div>
              </div>
                  <div style="width: 95%; padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                    <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
                      <img src="https://skala.sodeker.com/build/images/ventanar_logo_2.png" alt="Logo" style="width: 150px; height: auto;">
                    </div>
                    <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                      <p style="margin: 0; font-size: 12px">CONTROL PRODUCTO TERMINADO PLANTA PINTURA</p>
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
                    <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px; ">
                          <strong>FECHA:</strong> ${fecha}
                        </p>
                      </div>
                    </div>
                    <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px; ">
                          <strong>HORA:</strong> ${this.convertirHora(hora)}
                        </p>
                      </div>
                    </div>
                    <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px;">
                          <strong>ELABORO:</strong> ${nombre_elaboro}
                        </p>
                      </div>
                    </div>
                    <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px; ">
                          <strong>CONSECUTIVO N°:</strong> ${consecutivo}
                        </p>
                      </div>
                    </div>
                  </div>
                  <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                    <div style="text-align: center;  width: 95%;">
                      <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">MATERIAL A PROCESAR</p>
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
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px;  word-wrap: break-word;">RADICADO</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">OBRA</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">REF.</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ACABADO INICIAL</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ACABADO REQUERIDO</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">MEDIDA (Mm)</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">CANT.</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ML</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">M2 TOTAL</th>
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">KG TOTAL</th>
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">OBSERVACIONES</th>
                        </tr>
                </thead>
                <tbody>
                  ${filasHTML}
                </tbody>
              </table>
            </div>
          `;

                    paginas.push(contenidoHTML);
                }
                let totalFilaHTML = `
        <tr>
        <td colspan="4" style="border-right: 1px solid black; background-color: #ffffff"></td>
        <td style="font-size: 9px; border-bottom: solid black 1px; border-right: 1px solid black; padding: 3px; font-weight:bold;">TOTAL</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal(
            "medida",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal(
            "cantidad_alistada",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal(
            "metros_lineales",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal(
            "m2_total",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal(
            "kg_total",
            "control_pintura_lines"
        )}</td>
        <td style="background-color: #ffffff"></td>
      </tr>
        `;

                paginas[paginas.length - 1] = paginas[
                    paginas.length - 1
                ].replace("</tbody>", totalFilaHTML + "</tbody>");
                paginas[paginas.length - 1] += `
                            <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
                        <div style="text-align: left;">
                          <p style="margin: 0;">Documento generado automáticamente</p>
                        </div>
                        <div style="text-align: right;">
                          <p style="margin: 0;">Skala - Sodeker SAS</p>
                        </div>
                      </div>
          `;
                // Crear un div temporal para almacenar el contenido
                let divTemporal = document.createElement("div");
                divTemporal.innerHTML = paginas.join(
                    '<div style="page-break-after: always;"></div>'
                ); // Forzar salto de página
                let date = new Date().toISOString().slice(0, 10); // Obtiene la fecha en formato YYYY-MM-DD
                const fileName = `control_pintura_${date}_${
                    consecutivo || "control_pintura"
                }.pdf`;
                console.log("Generando PDF:", fileName);
                const opciones = {
                    margin: [5, 10, 0, 10],
                    image: { type: "jpeg", quality: 0.98 },
                    html2canvas: { scale: 2 },
                    jsPDF: {
                        unit: "mm",
                        format: "a4",
                        orientation: "landscape",
                    },
                };
                // Generar el PDF con todas las páginas
                html2pdf()
                    .from(divTemporal)
                    .set(opciones)
                    .toPdf()
                    .get("pdf")
                    .then(function (pdf) {
                        pdf.save(fileName); // Se fuerza el nombre del archivo
                    });
                this.control_pintura_lines = [];
                setTimeout(() => {
                    resolve();
                }, 1000); // Simulación de 2 segundos por descarga
            });
        },
        async descargarPDFPintura3(id_control_pintura) {
            return new Promise((resolve) => {
                //buscar en el array de control_pintura_detallado y llenar let control_pintura_lines
                let control_pintura_lines = [];
                this.control_pintura_lines = [];
                control_pintura_lines = this.control_pintura_detallado.filter(
                    (item) => item.id_control_pintura == id_control_pintura
                );
                let control_pintura = this.control_pintura_agrupadoold.find(
                    (item) => item.id == id_control_pintura
                );
                if (
                    !control_pintura_lines ||
                    control_pintura_lines.length == 0 ||
                    !control_pintura
                ) {
                    setTimeout(() => {
                        resolve();
                    }, 2000); // Simulación de 2 segundos por descarga
                    return false;
                }
                this.control_pintura_lines = control_pintura_lines;
                const fechaHoy = new Date();
                const fechaFormateada = fechaHoy.toISOString().split("T")[0];
                let consecutivo = control_pintura.consecutivo;
                let fecha = control_pintura.fecha;
                let hora = control_pintura.hora;
                let nombre_elaboro =
                    control_pintura.nombre_elaboro?.toUpperCase() || "";

                // Agrupamos los datos por id_radicado
                const datosPorRadicado = {};
                control_pintura_lines.forEach((item) => {
                    const radicadoId =
                        item.id_radicado ||
                        item.consecutivo_radicado ||
                        "sin_radicado";
                    if (!datosPorRadicado[radicadoId]) {
                        datosPorRadicado[radicadoId] = [];
                    }
                    datosPorRadicado[radicadoId].push(item);
                });

                // Creamos una nueva lista con los datos agrupados y los totales por radicado
                let datosAgrupados = [];
                Object.keys(datosPorRadicado).forEach((radicadoId) => {
                    // Añadimos los elementos del radicado
                    datosAgrupados = datosAgrupados.concat(
                        datosPorRadicado[radicadoId]
                    );

                    // Calculamos los totales para este radicado
                    let totalMedida = 0;
                    let totalCantidad = 0;
                    let totalML = 0;
                    let totalM2 = 0;
                    let totalKg = 0;

                    datosPorRadicado[radicadoId].forEach((item) => {
                        console.log(item.medida);

                        totalMedida += Number(
                            item.medida.replace(".", "").replace(",", ".") || 0
                        );
                        totalCantidad += Number(
                            item.cantidad_alistada?.replace(",", ".") || 0
                        );
                        totalML += Number(
                            item.metros_lineales?.replace(",", ".") || 0
                        );
                        totalM2 += Number(
                            item.m2_total?.replace(",", ".") || 0
                        );
                        totalKg += Number(
                            item.kg_total?.replace(",", ".") || 0
                        );
                    });

                    // Añadimos la fila de totales de este radicado
                    datosAgrupados.push({
                        id_radicado: radicadoId,
                        es_total_radicado: true,
                        consecutivo_radicado: "",
                        nombre_obra: "",
                        referencia_perfil: "",
                        acabado_inicial: "",
                        acabado_requerido: "TOTAL",
                        medida: this.FormatearNumeroConDecimalesMostrar(
                            totalMedida
                        ),
                        cantidad_alistada:
                            this.FormatearNumeroConDecimalesMostrar(
                                totalCantidad
                            ),
                        metros_lineales:
                            this.FormatearNumeroConDecimalesMostrar(totalML),
                        m2_total:
                            this.FormatearNumeroConDecimalesMostrar(totalM2),
                        kg_total:
                            this.FormatearNumeroConDecimalesMostrar(totalKg),
                        observaciones: "",
                    });

                    // Añadimos una fila vacía para separar los radicados
                    datosAgrupados.push({
                        es_fila_vacia: true,
                        consecutivo_radicado: "",
                        nombre_obra: "",
                        referencia_perfil: "",
                        acabado_inicial: "",
                        acabado_requerido: "",
                        medida: "",
                        cantidad_alistada: "",
                        metros_lineales: "",
                        m2_total: "",
                        kg_total: "",
                        observaciones: "",
                    });
                });

                let datos = datosAgrupados;

                let TotalMedida = 0,
                    TotalCantidadAlistada = 0,
                    TotalM2Unidad = 0,
                    TotalM2Total = 0,
                    TotalKg = 0;

                // Calculamos totales generales (solo para registros reales, no para los totales o filas vacías)
                control_pintura_lines.forEach((item) => {
                    TotalMedida += Number(item.medida || 0);
                    TotalCantidadAlistada += Number(
                        item.cantidad_alistada?.replace(",", ".") || 0
                    );
                    TotalM2Unidad += Number(
                        item.metros_lineales?.replace(",", ".") || 0
                    );
                    TotalM2Total += Number(
                        item.m2_total?.replace(",", ".") || 0
                    );
                    TotalKg += Number(item.kg_total?.replace(",", ".") || 0);
                });

                // Dividir los datos en grupos de 23 filas
                let paginas = [];
                let totalPaginas = Math.ceil(datos.length / 23);
                for (let i = 0; i < datos.length; i += 23) {
                    let filasHTML = "";
                    let datosPagina = datos.slice(i, i + 23);
                    let numeroPagina = paginas.length + 1;

                    // Generar filas con datos
                    datosPagina.forEach((dato, index) => {
                        if (dato.es_fila_vacia) {
                            // Fila vacía para separar radicados
                            filasHTML += `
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
              `;
                        } else if (dato.es_total_radicado) {
                            // Fila de total por radicado
                            filasHTML += `
              <tr>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">${
                    dato.consecutivo_radicado || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${
                    dato.acabado_requerido || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${
                    dato.medida || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${
                    dato.cantidad_alistada || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${
                    dato.metros_lineales || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${
                    dato.m2_total || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${
                    dato.kg_total || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
              </tr>
              `;
                        } else {
                            // Fila normal de datos
                            filasHTML += `
              <tr>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; font-weight: bold; word-wrap: break-word;">${
                    dato.consecutivo_radicado || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">
                  ${
                      dato.nombre_obra
                          ? dato.nombre_obra.length > 15
                              ? dato.nombre_obra.substring(0, 15) + "..."
                              : dato.nombre_obra
                          : ""
                  }
                </td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">${
                    dato.referencia_perfil || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.acabado_inicial?.toUpperCase() || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.acabado_requerido || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.medida || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.cantidad_alistada || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.metros_lineales || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.m2_total || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.kg_total || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.observaciones || ""
                }</td>
              </tr>
              `;
                        }
                    });

                    // Rellenar con filas vacías si hay menos de 24 datos
                    for (let j = datosPagina.length; j < 23; j++) {
                        filasHTML += `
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
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
              <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
            </tr>
            `;
                    }

                    // Generar estructura HTML para cada página
                    let contenidoHTML = `
            <div class="pagina">
              <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                <div style="text-align: left;">
                  <p style="margin: 0;">Control producto terminado : ${consecutivo}</p>
                </div>
                <div style="text-align: center; flex-grow: 1;">
                  <p style="margin: 0;">Página ${numeroPagina} de ${totalPaginas}</p>
                </div>
                <div style="text-align: right;">
                  <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
                </div>
              </div>
                  <div style="width: 95%; padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                    <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
                      <img src="https://skala.sodeker.com/build/images/ventanar_logo_2.png" alt="Logo" style="width: 150px; height: auto;">
                    </div>
                    <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
                      <p style="margin: 0; font-size: 12px">CONTROL PRODUCTO TERMINADO PLANTA PINTURA</p>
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
                    <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px; ">
                          <strong>FECHA:</strong> ${fecha}
                        </p>
                      </div>
                    </div>
                    <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px; ">
                          <strong>HORA:</strong> ${this.convertirHora(hora)}
                        </p>
                      </div>
                    </div>
                    <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px;">
                          <strong>ELABORO:</strong> ${nombre_elaboro}
                        </p>
                      </div>
                    </div>
                    <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
                      <div style="padding:10px;">
                        <p style="margin: 0; font-size: 11px; ">
                          <strong>CONSECUTIVO N°:</strong> ${consecutivo}
                        </p>
                      </div>
                    </div>
                  </div>
                  <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                    <div style="text-align: center;  width: 95%;">
                      <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">MATERIAL A PROCESAR</p>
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
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px;  word-wrap: break-word;">RADICADO</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">OBRA</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">REF.</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ACABADO INICIAL</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ACABADO REQUERIDO</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">MEDIDA (Mm)</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">CANT.</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ML</th>
                          <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">M2 TOTAL</th>
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">KG TOTAL</th>
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">OBSERVACIONES</th>
                        </tr>
                </thead>
                <tbody>
                  ${filasHTML}
                </tbody>
              </table>
            </div>
          `;

                    paginas.push(contenidoHTML);
                }
                let totalFilaHTML = `
        <tr>
        <td colspan="4" style="border-right: 1px solid black; background-color: #ffffff"></td>
        <td style="font-size: 9px; border-bottom: solid black 1px; border-right: 1px solid black; padding: 3px; font-weight:bold;">TOTAL</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${this.CalcularTotal(
            "medida",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${this.CalcularTotal(
            "cantidad_alistada",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${this.CalcularTotal(
            "metros_lineales",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${this.CalcularTotal(
            "m2_total",
            "control_pintura_lines"
        )}</td>
        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${this.CalcularTotal(
            "kg_total",
            "control_pintura_lines"
        )}</td>
        <td style="background-color: #ffffff"></td>
      </tr>
        `;

                paginas[paginas.length - 1] = paginas[
                    paginas.length - 1
                ].replace("</tbody>", totalFilaHTML + "</tbody>");
                paginas[paginas.length - 1] += `
                            <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
                        <div style="text-align: left;">
                          <p style="margin: 0;">Documento generado automáticamente</p>
                        </div>
                        <div style="text-align: right;">
                          <p style="margin: 0;">Skala - Sodeker SAS</p>
                        </div>
                      </div>
          `;
                // Crear un div temporal para almacenar el contenido
                let divTemporal = document.createElement("div");
                divTemporal.innerHTML = paginas.join(
                    '<div style="page-break-after: always;"></div>'
                ); // Forzar salto de página
                let date = new Date().toISOString().slice(0, 10); // Obtiene la fecha en formato YYYY-MM-DD
                const fileName = `control_pintura_${date}_${
                    consecutivo || "control_pintura"
                }.pdf`;
                console.log("Generando PDF:", fileName);
                const opciones = {
                    margin: [5, 10, 0, 10],
                    image: { type: "jpeg", quality: 0.98 },
                    html2canvas: { scale: 2 },
                    jsPDF: {
                        unit: "mm",
                        format: "a4",
                        orientation: "landscape",
                    },
                };
                // Generar el PDF con todas las páginas
                html2pdf()
                    .from(divTemporal)
                    .set(opciones)
                    .toPdf()
                    .get("pdf")
                    .then(function (pdf) {
                        pdf.save(fileName); // Se fuerza el nombre del archivo
                    });
                this.control_pintura_lines = [];
                setTimeout(() => {
                    resolve();
                }, 1000); // Simulación de 2 segundos por descarga
            });
        },

        // async descargarPDFPintura2(id_control_pintura) {
        //   return new Promise((resolve) => {
        //     //buscar en el array de control_pintura_detallado y llenar let control_pintura_lines
        //     let control_pintura_lines = [];
        //     this.control_pintura_lines = [];
        //     control_pintura_lines = this.control_pintura_detallado.filter(item => item.id_control_pintura == id_control_pintura);
        //     let control_pintura = this.control_pintura_agrupadoold.find(item => item.id == id_control_pintura);
        //     if (!control_pintura_lines || control_pintura_lines.length == 0 || !control_pintura) {
        //         setTimeout(() => {
        //           resolve();
        //         }, 2000); // Simulación de 2 segundos por descarga
        //       return false;
        //     }
        //     this.control_pintura_lines = control_pintura_lines;
        //     const fechaHoy = new Date();
        //     const fechaFormateada = fechaHoy.toISOString().split('T')[0];
        //     let consecutivo = control_pintura.consecutivo;
        //     let fecha = control_pintura.fecha;
        //     let hora = control_pintura.hora;
        //     let nombre_elaboro = (control_pintura.nombre_elaboro?.toUpperCase() || "");
        //     let datos = control_pintura_lines;

        //         // Agrupar los datos por id_radicado
        //     console.log(datos);
        //     return false;

        //     let TotalMedida = 0, TotalCantidadAlistada = 0, TotalM2Unidad = 0, TotalM2Total = 0, TotalKg = 0;

        //     // Dividir los datos en grupos de 24 filas
        //     let paginas = [];
        //     let totalPaginas = Math.ceil(datos.length / 23);
        //     for (let i = 0; i < datos.length; i += 23) {
        //       let filasHTML = "";
        //       let datosPagina = datos.slice(i, i + 23);
        //       let numeroPagina = paginas.length + 1;

        //       // Generar filas con datos
        //       datosPagina.forEach((dato, index) => {
        //         let medidaTotal = datos[i].m2_total ? datos[i].m2_total : '';

        //         // Reemplazamos la coma por un punto antes de convertir a número
        //         TotalMedida += Number(datos[i].medida.replace(",", "."));
        //         TotalCantidadAlistada += Number(datos[i].cantidad_alistada.replace(",", "."));
        //         TotalM2Unidad += Number(datos[i].metros_lineales.replace(",", "."));
        //         TotalM2Total += Number(medidaTotal.replace(",", "."));
        //         TotalKg += Number(datos[i].kg_total.replace(",", "."));

        //         filasHTML += `
        //         <tr>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.consecutivo_radicado || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">
        //             ${dato.nombre_obra ? (dato.nombre_obra.length > 15 ? dato.nombre_obra.substring(0,15) + "..." : dato.nombre_obra) : ""}
        //           </td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.referencia_perfil || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.acabado_inicial.toUpperCase() || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.acabado_requerido || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.medida || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.cantidad_alistada || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.metros_lineales || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.m2_total || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.kg_total || ""}</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">${dato.observaciones || ""}</td>
        //         </tr>
        //         `;
        //       });

        //       // Rellenar con filas vacías si hay menos de 24 datos
        //       for (let j = datosPagina.length; j < 23; j++) {
        //         filasHTML += `
        //         <tr>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
        //           <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
        //         </tr>
        //         `;
        //       }

        //       // Generar estructura HTML para cada página
        //       let contenidoHTML = `
        //         <div class="pagina">
        //           <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
        //             <div style="text-align: left;">
        //               <p style="margin: 0;">Control producto terminado : ${consecutivo}</p>
        //             </div>
        //             <div style="text-align: center; flex-grow: 1;">
        //               <p style="margin: 0;">Página ${numeroPagina} de ${totalPaginas}</p>
        //             </div>
        //             <div style="text-align: right;">
        //               <p style="margin: 0;">Fecha de generación: ${fechaFormateada}</p>
        //             </div>
        //           </div>
        //               <div style="width: 95%; padding-left:20px; padding-right:20px;  display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
        //                 <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
        //                   <img src="https://skala.sodeker.com/build/images/ventanar_logo_2.png" alt="Logo" style="width: 150px; height: auto;">
        //                 </div>
        //                 <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
        //                   <p style="margin: 0; font-size: 12px">CONTROL PRODUCTO TERMINADO PLANTA PINTURA</p>
        //                   <p style="margin: 0; font-size: 14px; font-weight:bold;">${consecutivo}</p>
        //                 </div>
        //                 <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
        //                   <p style="margin: 0; font-size: 9px;">
        //                     <strong>CODIGO:</strong> F-DES-003
        //                   </p>
        //                   <p style="margin: 0; font-size: 9px;">
        //                     <strong>VERSIÓN:</strong> 05
        //                   </p>
        //                   <p style="margin: 0; font-size: 9px;">
        //                     <strong>FECHA:</strong> 15-11-2022
        //                   </p>
        //                 </div>
        //               </div>
        //               <div style="width: 95%; display: flex;">
        //                 <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
        //                   <div style="padding:10px;">
        //                     <p style="margin: 0; font-size: 11px; ">
        //                       <strong>FECHA:</strong> ${fecha}
        //                     </p>
        //                   </div>
        //                 </div>
        //                 <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
        //                   <div style="padding:10px;">
        //                     <p style="margin: 0; font-size: 11px; ">
        //                       <strong>HORA:</strong> ${this.convertirHora(hora)}
        //                     </p>
        //                   </div>
        //                 </div>
        //                 <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid            black; border-left: 1px solid black;">
        //                   <div style="padding:10px;">
        //                     <p style="margin: 0; font-size: 11px;">
        //                       <strong>ELABORO:</strong> ${nombre_elaboro}
        //                     </p>
        //                   </div>
        //                 </div>
        //                 <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
        //                   <div style="padding:10px;">
        //                     <p style="margin: 0; font-size: 11px; ">
        //                       <strong>CONSECUTIVO N°:</strong> ${consecutivo}
        //                     </p>
        //                   </div>
        //                 </div>
        //               </div>
        //               <div style="width: 95%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
        //                 <div style="text-align: center;  width: 95%;">
        //                   <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">MATERIAL A PROCESAR</p>
        //                 </div>
        //               </div>
        //           <style>
        //             th {
        //               background-color: #f8f8f8;
        //             }

        //             tr:nth-child(even) {
        //               background-color: #f8f8f8;
        //               /* Color gris claro */
        //             }

        //             tr:nth-child(odd) {
        //               background-color: #ffffff;
        //               /* Color blanco */
        //             }
        //           </style>
        //           <table border="1" style="width: 95%; text-align: center;">
        //             <thead>
        //                     <tr style="text-align: center; background-color: #ffffff">
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px;  word-wrap: break-word;">RADICADO</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">OBRA</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; max-width: 50px; padding: 3px;">REF.</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ACABADO INICIAL</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ACABADO REQUERIDO</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">MEDIDA (Mm)</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">CANT.</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">ML</th>
        //                       <th style=" font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">M2 TOTAL</th>
        //                       <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">KG TOTAL</th>
        //                       <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">OBSERVACIONES</th>
        //                     </tr>
        //             </thead>
        //             <tbody>
        //               ${filasHTML}
        //             </tbody>
        //           </table>
        //         </div>
        //       `;

        //       paginas.push(contenidoHTML);
        //     }
        //     let totalFilaHTML = `
        //     <tr>
        //     <td colspan="4" style="border-right: 1px solid black; background-color: #ffffff"></td>
        //     <td style="font-size: 9px; border-bottom: solid black 1px; border-right: 1px solid black; padding: 3px; font-weight:bold;">TOTAL</td>
        //     <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal('medida','control_pintura_lines')}</td>
        //     <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal('cantidad_alistada','control_pintura_lines')}</td>
        //     <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal('metros_lineales','control_pintura_lines')}</td>
        //     <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal('m2_total','control_pintura_lines')}</td>
        //     <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">${this.CalcularTotal('kg_total','control_pintura_lines')}</td>
        //     <td style="background-color: #ffffff"></td>
        //   </tr>
        //     `;

        //     paginas[paginas.length - 1] = paginas[paginas.length - 1].replace("</tbody>", totalFilaHTML + "</tbody>");
        //     paginas[paginas.length - 1] += `
        //                         <div style="width: 95%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
        //                     <div style="text-align: left;">
        //                       <p style="margin: 0;">Documento generado automáticamente</p>
        //                     </div>
        //                     <div style="text-align: right;">
        //                       <p style="margin: 0;">Skala - Sodeker SAS</p>
        //                     </div>
        //                   </div>
        //       `;
        //     // Crear un div temporal para almacenar el contenido
        //     let divTemporal = document.createElement("div");
        //     divTemporal.innerHTML = paginas.join('<div style="page-break-after: always;"></div>'); // Forzar salto de página
        //     let date = new Date().toISOString().slice(0, 10); // Obtiene la fecha en formato YYYY-MM-DD
        //     const fileName = `control_pintura_${date}_${consecutivo || "control_pintura"}.pdf`;
        //     console.log("Generando PDF:", fileName);
        //     const opciones = {
        //       margin: [5, 10, 0, 10],
        //       image: { type: "jpeg", quality: 0.98 },
        //       html2canvas: { scale: 2 },
        //       jsPDF: { unit: "mm", format: "a4", orientation: "landscape" }
        //     };
        //     // Generar el PDF con todas las páginas
        //     html2pdf().from(divTemporal).set(opciones).toPdf().get('pdf').then(function (pdf) {
        //       pdf.save(fileName); // Se fuerza el nombre del archivo
        //     });
        //     this.control_pintura_lines = [];
        //     setTimeout(() => {
        //       resolve();
        //     }, 1000); // Simulación de 2 segundos por descarga
        //   });
        // },

        SeleccionarTodosLasOrdenesPintura() {
            this.todos_check_agrupado = !this.todos_check_agrupado;
            //cambiar el check de control_pintura_agrupado
            this.control_pintura_agrupado.forEach((item) => {
                item.check = this.todos_check_agrupado;
            });
        },
        SeleccionarOrdenPintura(item) {
            item.check = !item.check; // Cambia el estado directamente en el objeto
            // Verificar si todos los elementos tienen check en true
            this.$nextTick(() => {
                this.todos_check_agrupado = this.control_pintura_agrupado.every(
                    (item) => item.check
                );
            });
        },
        GeneraExcelControlPinturaMultiple() {
            let ids = this.control_pintura_agrupado
                .filter((item) => item.check)
                .map((item) => item.id);

            if (ids.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar al menos una orden de pintura.",
                });
                return;
            }

            // Abrir en nueva ventana pasando los IDs como parámetro de consulta
            window.open(
                `/GeneraExcelControlPinturaMultiple?ids=${ids.join(",")}`,
                "_blank"
            );
        },
        async descargarPDFMultiple() {
            let ids = this.control_pintura_agrupado
                .filter((item) => item.check)
                .map((item) => item.id);

            if (ids.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar al menos una orden de pintura.",
                });
                return;
            }

            // Ejecuta cada descarga de forma secuencial
            for (const id of ids) {
                await this.descargarPDFPintura(id);
            }
        },

        async descargarPDFMultiple2() {
            let ids = this.control_pintura_agrupado
                .filter((item) => item.check)
                .map((item) => item.id);

            if (ids.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar al menos una orden de pintura.",
                });
                return;
            }

            // Ejecuta cada descarga de forma secuencial
            for (const id of ids) {
                // await this.descargarPDFPintura2(id);
                await this.descargarPDFPintura3(id);
            }
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_pintura_agrupado = [];
            this.todos_check_agrupado = false;
            switch (this.estadoActivo) {
                case "en_proceso":
                    //buscar en this.control_pintura_agrupadoold los que esten en estado 2
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 2
                        );
                    break;
                case "creado":
                    //buscar en this.control_pintura_agrupadoold los que esten en estado 1
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 1
                        );
                    break;
                case "finalizado":
                    //buscar en this.control_pintura_agrupadoold los que esten en estado 3
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 3
                        );
                    break;
                case "todos":
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold;
                    break;
                case "borrador":
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 4
                        );
                    break;
            }
            this.control_pintura_agrupado.forEach((item) => {
                item.check = false;
            });
        },
        GenerarOrdenCorteMultiple() {
            // Buscar el primer elemento que tenga check en true
            let itemSeleccionado = this.control_pintura_agrupado.find(
                (item) => item.check
            );
            // Validar si se encontró un elemento
            if (!itemSeleccionado) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar una orden de pintura.",
                });
                return;
            }
            // Llamar a la función con el id único
            this.GenerarOrdenCorte(itemSeleccionado.id);
        },
        GenerarOrdenCorte(id_control_pintura) {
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
                    text: "¿Está seguro que desea generar la orden de corte?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, generar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_control_pintura: id_control_pintura,
                        };
                        vue_global.ajax_peticion(
                            "GenerarOrdenCorte",
                            registro,
                            [
                                (respuesta) => {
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
        ObtenerDatosXReferenciaPerfil(index, id_requerimiento_aluminio_perfil) {
            //con el index obtener el acabado
            let acabado_requerido =
                this.control_pintura_lines[index].acabado_requerido;
            //si el id_requerimiento_aluminio_perfil es 286 limpiar y no dejar seguir la funcion
            if (id_requerimiento_aluminio_perfil == 286) {
                this.control_pintura_lines[index].kg = 0;
                this.control_pintura_lines[index].perimetro = 0;
                this.control_pintura_lines[index].alias_sap = "";
                this.control_pintura_lines[index].codigo_acabado = "";
                this.control_pintura_lines[index].sistema = "";
                this.CalcularMetrosLineales(index);
                return;
            }
            let registro = {
                id_requerimiento_aluminio_perfil:
                    id_requerimiento_aluminio_perfil,
                acabado_requerido: acabado_requerido,
            };
            vue_global.ajax_peticion(
                "ObtenerDatosXReferenciaPerfil",
                registro,
                [
                    (respuesta) => {
                        let requerimiento_aluminio_perfiles =
                            respuesta.requerimiento_aluminio_perfiles;
                        if (requerimiento_aluminio_perfiles) {
                            //necesito guardar los siguientes datos: kg, perimetro, alias_sap, codigo_acabado y con eso calcular los metros_lineados, m2_total y kg_total
                            this.control_pintura_lines[index].kg =
                                requerimiento_aluminio_perfiles.kg_perfil;
                            this.control_pintura_lines[index].perimetro =
                                requerimiento_aluminio_perfiles.perimetro_perfil;
                            this.control_pintura_lines[index].alias_sap =
                                requerimiento_aluminio_perfiles.alias_sap;
                            this.control_pintura_lines[index].codigo_acabado =
                                requerimiento_aluminio_perfiles.codigo_acabado;
                            this.control_pintura_lines[index].sistema =
                                requerimiento_aluminio_perfiles.serie_perfil;
                            this.CalcularMetrosLineales(index);
                        } else {
                            this.control_pintura_lines[index].kg = 0;
                            this.control_pintura_lines[index].perimetro = 0;
                            this.control_pintura_lines[index].alias_sap = "";
                            this.control_pintura_lines[index].codigo_acabado =
                                "";
                            this.control_pintura_lines[index].sistema = "";
                            this.CalcularMetrosLineales(index);
                        }
                    },
                ]
            );
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    computed: {
        totalRecibirParaPintar() {
            if (this.tipoUser != "supervisor_pintura") return 0;
            return this.control_pintura_lines.reduce((total, item) => {
                const cantidadPendiente =
                    (parseFloat(item.cantidad_alistada) || 0) -
                    (parseFloat(item.total_recibe_pintura) || 0);
                return total + (cantidadPendiente > 0 ? cantidadPendiente : 0);
            }, 0);
        },
        totalEnviarPintadas() {
            if (this.tipoUser != "supervisor_pintura") return 0;
            return this.control_pintura_lines.reduce((total, item) => {
                const cantidadPendiente =
                    (parseFloat(item.total_recibe_pintura) || 0) -
                    (parseFloat(item.total_entregado_pintura) || 0);
                return total + (cantidadPendiente > 0 ? cantidadPendiente : 0);
            }, 0);
        },
    },
    mounted() {
        this.ObtenerRolUsuario();
        this.ListarControlPinturaAgrupado();
        this.ListarControlPinturaDetallado();
        this.CambiarVista("agrupado");
        this.ListarRadicadosControlPintura();
        this.ListarDatosInicialesControlPintura();
        // this.ListarRequerimientoAluminioPerfiles();
    },
});
