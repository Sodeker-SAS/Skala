var vue_control_pintura = new Vue({
    el: "#app",
    data: {
        idPintura: 0,
        radicados: [],
        radicadosold: [],
        obras: [],
        acabados: [],
        control_pintura_lines: [],
        radicados_seleccionados: [],
        requerimiento_aluminio_perfiles: [],
        requerimiento_aluminios: [],
        ordenes_pintura_con_radicados: [],
        ordenes_pintura_con_radicadosold: [],
        radicados_orden_corte: [],
        radicados_orden_corteold: [],
        control_corte: [],
        control_corteold: [],
        radicados_filtro: [],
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
        seleccionados_con_radicados: [],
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
        todos_check_corte: false,
        estadoActivo: "en_proceso",
        navDetallesOrden: "recibe_pintura",
        guardando: false,
        fecha_ultima_actualizacion: "",
        isMobile: false,
        mostrarFiltros: false,
        todos_detalles_seleccionado: false,
        conOrdenPintura: true,
        todos_seleccionados_orden_corte: false,
    },
    methods: {
        AbrirModalRadicados() {
            // 1. Abrir el modal
            $("#modal_radicados").modal("show");

            // 2. Reiniciar todos los checks en radicados y radicadosold
            this.radicados = this.radicadosold.map((item) => {
                item.check = false;
                return { ...item }; // asegúrate de copiar el objeto si es necesario
            });

            this.radicadosold = this.radicadosold.map((item) => {
                item.check = false;
                return item;
            });

            this.cantidad_seleccionados = 0;
            this.radicados_seleccionados = [];

            // 3. Inicializar select2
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
                    title: "¡Alerta!",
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
                                    // this.requerimiento_aluminios =
                                    //     respuesta.requerimiento_aluminio;
                                    // let referencias =
                                    //     this.requerimiento_aluminios;
                                    // if (referencias.length > 0) {
                                    //     for (
                                    //         let i = 0;
                                    //         i < referencias.length;
                                    //         i++
                                    //     ) {
                                    //         let item = referencias[i];
                                    //         let id_radicado = item.id_radicado;
                                    //         let id_requerimiento =
                                    //             item.id_requerimiento_aluminio_perfil;

                                    //         // Clave única para verificar existencia
                                    //         let claveUnica = `${id_radicado}-${id_requerimiento}`;
                                    //         // idsExistentes.add(claveUnica); // Agregar al Set para futuras verificaciones
                                    //         let longitud = item.longitud;
                                    //         let cantidad = Number(
                                    //             item.cantidad
                                    //         );
                                    //         let kg_perfil = Number(
                                    //             item.kg_perfil
                                    //         );
                                    //         let perimetro_perfil = Number(
                                    //             item.perimetro_perfil
                                    //         );
                                    //         let metros_lineales =
                                    //             (longitud / 1000) * cantidad;

                                    //         console.log(metros_lineales);

                                    //         if (
                                    //             metros_lineales !== null &&
                                    //             metros_lineales !== undefined
                                    //         ) {
                                    //             metros_lineales =
                                    //                 metros_lineales % 1 !== 0
                                    //                     ? Number(
                                    //                           metros_lineales.toFixed(
                                    //                               2
                                    //                           )
                                    //                       )
                                    //                     : metros_lineales;
                                    //         } else {
                                    //             metros_lineales = 0; // Evita errores si es inválido
                                    //         }

                                    //         let m2_total =
                                    //             (perimetro_perfil / 1000) *
                                    //             metros_lineales;
                                    //         if (
                                    //             m2_total !== null &&
                                    //             m2_total !== undefined
                                    //         ) {
                                    //             m2_total =
                                    //                 m2_total % 1 !== 0
                                    //                     ? Number(
                                    //                           m2_total.toFixed(
                                    //                               2
                                    //                           )
                                    //                       )
                                    //                     : m2_total;
                                    //         } else {
                                    //             m2_total = 0;
                                    //         }
                                    //         let kg_total =
                                    //             kg_perfil * metros_lineales;
                                    //         if (
                                    //             kg_total !== null &&
                                    //             kg_total !== undefined
                                    //         ) {
                                    //             kg_total =
                                    //                 kg_total % 1 !== 0
                                    //                     ? Number(
                                    //                           kg_total.toFixed(
                                    //                               2
                                    //                           )
                                    //                       )
                                    //                     : kg_total;
                                    //         } else {
                                    //             kg_total = 0;
                                    //         }
                                    //         let codigo_sap =
                                    //             item.alias_sap &&
                                    //             item.codigo_acabado
                                    //                 ? item.alias_sap +
                                    //                   longitud +
                                    //                   item.codigo_acabado
                                    //                 : "";

                                    //         this.control_pintura_lines.push({
                                    //             id: this.generarIdUnico(),
                                    //             codigo_orden: "",
                                    //             consecutivo_radicado:
                                    //                 item.consecutivo_radicado,
                                    //             id_radicado: id_radicado,
                                    //             nombre_obra: item.nombre_obra,
                                    //             referencia_perfil:
                                    //                 item.referencia_perfil,
                                    //             id_requerimiento_aluminio_perfil:
                                    //                 id_requerimiento,
                                    //             acabado_inicial: "",
                                    //             id_acabado_inicial: "",
                                    //             sistema: item.serie_perfil,
                                    //             acabado_requerido: item.acabado,
                                    //             medida: this.FormatearNumeroConDecimalesMostrar(
                                    //                 item.longitud
                                    //             ),
                                    //             cantidad_alistada:
                                    //                 this.FormatearNumeroConDecimalesMostrar(
                                    //                     cantidad
                                    //                 ),
                                    //             metros_lineales:
                                    //                 this.FormatearNumeroConDecimalesMostrar(
                                    //                     metros_lineales
                                    //                 ),
                                    //             m2_total:
                                    //                 this.FormatearNumeroConDecimalesMostrar(
                                    //                     m2_total
                                    //                 ),
                                    //             kg_total:
                                    //                 this.FormatearNumeroConDecimalesMostrar(
                                    //                     kg_total
                                    //                 ),
                                    //             cantidad_recibida: "",
                                    //             observaciones: "",
                                    //             estado_recibe_pintura: null,
                                    //             estado_pintura: null,
                                    //             estado_almacen: null,
                                    //             codigo_sap: codigo_sap,
                                    //             kg: item.kg_perfil,
                                    //             perimetro:
                                    //                 item.perimetro_perfil,
                                    //             longitud: item.longitud,
                                    //             alias_sap: item.alias_sap,
                                    //             codigo_acabado:
                                    //                 item.cogdio_acabado,
                                    //             id_requerimiento_aluminio:
                                    //                 item.id,
                                    //             // url_plano: item.url_plano,
                                    //         });
                                    //         // }
                                    //     }
                                    // }
                                    this.requerimiento_aluminios =
                                        respuesta.requerimiento_aluminio;
                                    let referencias =
                                        this.requerimiento_aluminios;

                                    // Crear un conjunto de IDs ya agregados
                                    let idsExistentes = new Set(
                                        this.control_pintura_lines.map(
                                            (item) =>
                                                item.id_requerimiento_aluminio
                                        )
                                    );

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
                                            let id_requerimiento_aluminio =
                                                item.id; // ID único de requerimiento_aluminio

                                            // Si el ID ya existe, continuar con el siguiente
                                            if (
                                                idsExistentes.has(
                                                    id_requerimiento_aluminio
                                                )
                                            ) {
                                                continue;
                                            }

                                            // Agregar el ID al Set para futuras validaciones
                                            idsExistentes.add(
                                                id_requerimiento_aluminio
                                            );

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

                                            metros_lineales = metros_lineales
                                                ? Number(
                                                      metros_lineales.toFixed(2)
                                                  )
                                                : 0;

                                            let m2_total =
                                                (perimetro_perfil / 1000) *
                                                metros_lineales;
                                            m2_total = m2_total
                                                ? Number(m2_total.toFixed(2))
                                                : 0;

                                            let kg_total =
                                                kg_perfil * metros_lineales;
                                            kg_total = kg_total
                                                ? Number(kg_total.toFixed(2))
                                                : 0;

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
                                                kg: item.kg_perfil,
                                                perimetro:
                                                    item.perimetro_perfil,
                                                longitud: item.longitud,
                                                alias_sap: item.alias_sap,
                                                codigo_acabado:
                                                    item.codigo_acabado,
                                                id_requerimiento_aluminio:
                                                    id_requerimiento_aluminio,
                                                seleccionado: false,
                                            });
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
            this.todos_detalles_seleccionado = false;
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
                    title: "¡Alerta!",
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

                if (item.acabado_requerido == null || item.acabado_requerido == 0 || item.acabado_requerido == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "No se puede guardar la solicitud, ya que hay detalles sin acabado requerido.",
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
                    title: "¡Alerta!",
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
                if (item.acabado_requerido == null || item.acabado_requerido == 0 || item.acabado_requerido == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "No se puede actualizar la solicitud, ya que hay detalles sin acabado requerido.",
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
                    title: "¡Alerta!",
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
            // Flujo: recibe pintura -> pinta -> almacen accesorios
            this.AgregarAcordionDetalle("Recibir Para Pintar", 1, detalle);
            this.AgregarAcordionDetalle("Enviar Pintadas", 2, detalle);
            if (
                this.registroDetalle.estado_pintura == 1 ||
                this.registroDetalle.estado_pintura == 2
            ) {
                this.AgregarAcordionDetalle("Control Almacen", 3, detalle);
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
                    this.$nextTick(() => {
                        if (
                            window.localStorage.getItem("idOrdenPintura") !=
                            null
                        ) {
                            console.log('entro');
                            
                            var id =
                                window.localStorage.getItem("idOrdenPintura");
                            var accion = "Ver";
                            console.log("soy este id" + id);

                            console.log(id);

                            this.MostrarControl(id, accion, "pc");

                            setTimeout(() => {
                                window.localStorage.removeItem(
                                    "idOrdenPintura"
                                );
                            }, 100);
                        }
                    });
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
            this.todos_detalles_seleccionado = false;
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
                        // $("#card-superior-detallado-movil").css("display", "");
                        $("#card-superior-detallado-movil").removeClass("oculto");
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
                    title: "¡Alerta!",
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
        AgregarAcordionDetalle(nombre_acordion, id_proceso, detalle) {
            // Un solo acordeon por proceso: si ya existe no se vuelve a agregar.
            if (
                this.control_pintura_detalle.some(
                    (item) => item.id_proceso == id_proceso
                )
            ) {
                return;
            }
            this.control_pintura_detalle.push({
                nombre_acordion: nombre_acordion,
                id_proceso: id_proceso,
                detalle: detalle,
            });
        },
        AplicarEstadosLinea(estados) {
            // Los estados y totales llegan recalculados por el servidor a partir
            // de las firmas guardadas, no se acumulan en el navegador.
            if (
                !estados ||
                typeof estados !== "object" ||
                !estados.id_control_pintura_line
            ) {
                return null;
            }

            // Un estado sin iniciar se mantiene en null: el boton de recibir/enviar
            // todo y RecibirTodaLaOrden lo comparan contra null, y un NaN los deja
            // sin lineas que procesar.
            const aEstado = (valor) =>
                valor === null || valor === undefined || valor === ""
                    ? null
                    : parseInt(valor);

            const aplicar = (item) => {
                if (!item) return;
                item.estado_recibe_pintura = aEstado(
                    estados.estado_recibe_pintura
                );
                item.estado_pintura = aEstado(estados.estado_pintura);
                item.estado_almacen = aEstado(estados.estado_almacen);
                item.total_recibe_pintura =
                    parseFloat(estados.total_recibe_pintura) || 0;
                item.total_entregado_pintura =
                    parseFloat(estados.total_entregado_pintura) || 0;
                item.total_entregado_almacen =
                    parseFloat(estados.total_entregado_almacen) || 0;
            };

            let detalle = this.control_pintura_detallado.find(
                (item) => item.id == estados.id_control_pintura_line
            );
            aplicar(detalle);
            aplicar(
                this.control_pintura_lines.find(
                    (item) => item.id == estados.id_control_pintura_line
                )
            );
            return detalle;
        },
        ActualizarDatosDetalle(estados) {
            let detalle = this.AplicarEstadosLinea(estados);
            if (!detalle) return;

            // Flujo: recibe pintura -> pinta -> almacen accesorios.
            if ([1, 2].includes(detalle.estado_recibe_pintura)) {
                this.AgregarAcordionDetalle("Enviar Pintadas", 2, detalle);
            }
            if ([1, 2].includes(detalle.estado_pintura)) {
                this.AgregarAcordionDetalle("Control Almacen", 3, detalle);
            }
        },

        VolverMovil() {
            $("#card-agrupado-movil").css("display", "");
            $("#card-movil").css("display", "");
            // $("#barra-superior-agrupado-movil").css("display", "");
            $("#card-detallado-movil").css("display", "none");
            // $("#card-superior-detallado-movil").css("display", "none");
            $("#card-superior-detallado-movil").addClass("oculto");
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
                    title: "¡Alerta!",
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
                        } else if (
                            this.tipoUser == "supervisor_pintura" &&
                            this.navDetallesOrden == "en_pintura"
                        ) {
                            cantidad_recibida =
                                totalRecibePintura - totalEntregadoPintura;
                            idProceso = 2;
                        } else {
                            cantidad_recibida =
                                totalEntregadoPintura - totalEntregadoAlmacen;
                            idProceso = 3;
                        }

                        let registro = {
                            id_control_pintura_line: id_control_pintura_line,
                            cantidad_recibida: cantidad_recibida,
                            observacion: observacion,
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
                                        this.AplicarEstadosLinea(respuesta.estados);
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        /**
         * Confirma de una sola vez todas las lineas pendientes de la orden.
         *
         * Antes se mandaba una peticion por linea. En ordenes de decenas de perfiles eso
         * eran decenas de POST en paralelo, cada uno recargando ademas los dos listados y
         * abriendo su propia alerta; con conexiones lentas se caia alguna sin que la vista
         * se enterara, y el encabezado se quedaba en 2 porque ninguna peticion alcanzaba a
         * ver las lineas que cerraban las otras. Ahora va todo en un solo envio.
         */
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

            // Mismo criterio que muestra el boton: solo las lineas sin iniciar que de
            // verdad tienen algo pendiente del proceso anterior.
            const idProceso = this.procesoLoteActual;
            if (idProceso == 0) return;

            const lineas = this.lineasPendientesLote.map((item) => item.id);

            if (lineas.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Sin pendientes",
                    text: "No hay líneas pendientes por confirmar.",
                    timer: 2000,
                });
                return;
            }

            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: alertText,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: confirmButtonText,
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (!result.isConfirmed) return;

                    this.guardando = true;
                    // La cantidad de cada linea la calcula el servidor: es lo que quede
                    // pendiente, que es justo lo que significa el boton.
                    let registro = {
                        id_control_pintura: this.registro.id_control_pintura,
                        id_proceso: idProceso,
                        lineas: lineas,
                        observacion: "",
                    };
                    vue_global.ajax_peticion(
                        "GuardarEntregasPerfilesLote",
                        registro,
                        [
                            (respuesta) => {
                                this.guardando = false;
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text:
                                        respuesta.Tipo == "success"
                                            ? "La cantidad de piezas se confirmó correctamente."
                                            : respuesta.Respuesta,
                                    timer: 2000,
                                });
                                if (respuesta.Tipo != "success") return;

                                (respuesta.estados || []).forEach((estados) =>
                                    this.AplicarEstadosLinea(estados)
                                );
                                if (respuesta.estado_control_pintura != null) {
                                    this.registro.estado =
                                        respuesta.estado_control_pintura;
                                }
                                this.ListarControlPinturaAgrupado();
                                this.ListarControlPinturaDetallado();
                            },
                        ]
                    );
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
                if (metros_lineales !== null && metros_lineales !== undefined) {
                    metros_lineales =
                        metros_lineales % 1 !== 0
                            ? Number(metros_lineales.toFixed(2))
                            : metros_lineales;
                } else {
                    metros_lineales = 0; // Evita errores si es inválido
                }
                let m2_total = (perimetro / 1000) * metros_lineales;
                if (m2_total !== null && m2_total !== undefined) {
                    m2_total =
                        m2_total % 1 !== 0
                            ? Number(m2_total.toFixed(2))
                            : m2_total;
                } else {
                    m2_total = 0; // Evita errores si es inválido
                }
                let kg_total = kg * metros_lineales;

                if (kg_total !== null && kg_total !== undefined) {
                    kg_total =
                        kg_total % 1 !== 0
                            ? Number(kg_total.toFixed(2))
                            : kg_total;
                } else {
                    kg_total = 0; // Evita errores si es inválido
                }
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
                            this.ListarFechaUltimaActualizacion();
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
        /**
         * Numero a partir de lo que hay en el item, que puede venir ya formateado para
         * mostrar (punto de miles y coma decimal) o crudo desde el servidor.
         */
        aNumero(valor) {
            if (typeof valor == "string") {
                // El punto solo es separador de miles cuando agrupa de a tres o cuando
                // hay una coma decimal; asi un "14.5" crudo del servidor sigue siendo 14,5
                // y un "1.234" ya formateado para mostrar sigue siendo 1234.
                if (valor.includes(",") || /^-?\d{1,3}(\.\d{3})+$/.test(valor)) {
                    valor = valor.replace(/\./g, "").replace(",", ".");
                }
            }
            return parseFloat(valor) || 0;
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
                const protocol = window.location.protocol; // "http:" o "https:"
                const host = window.location.host;         // ejemplo: "localhost:8000" o "miapp.com"
                const logoPath = "/build/images/ventanar_logo_2.png";
                const LOGO_URL = `${protocol}//${host}${logoPath}`;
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
                    let totalKgPintura = 0;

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

                    totalKgPintura += totalM2 / 8;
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
                        totalKgPintura:
                            this.FormatearNumeroConDecimalesMostrar(
                                totalKgPintura
                            ),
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
                        totalKgPintura: "",
                    });
                });

                let datos = datosAgrupados;

                let TotalMedida = 0,
                    TotalCantidadAlistada = 0,
                    TotalM2Unidad = 0,
                    TotalM2Total = 0,
                    TotalKg = 0,
                    TotalKgPintura = 0;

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
                TotalKgPintura += TotalM2Total / 8;

                // Dividir los datos en grupos de 23 filas
                let paginas = [];
                let totalPaginas = Math.ceil(datos.length / 23);
                for (let i = 0; i < datos.length; i += 23) {
                    let filasHTML = "";
                    let datosPagina = datos.slice(i, i + 23);
                    let numeroPagina = paginas.length + 1;

                    // Generar filas con datos
                    datosPagina.forEach((dato, index) => {
                        console.log(dato);

                        if (dato.es_fila_vacia) {
                            console.log("entra aqui vacia");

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
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
              </tr>
              `;
                        } else if (dato.es_total_radicado) {
                            console.log("entra aqui");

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
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">${
                    dato.totalKgPintura || ""
                }</td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
              </tr>
              `;
                        } else {
                            console.log("entra aqui normal");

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
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word; font-weight: bold;">
                    ${
                        isNaN(
                            parseFloat(
                                dato.m2_total.toString().replace(",", ".")
                            )
                        )
                            ? ""
                            : (
                                  parseFloat(
                                      dato.m2_total.toString().replace(",", ".")
                                  ) / 8
                              )
                                  .toFixed(2)
                                  .replace(".", ",")
                    }
                </td>
                <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;font-weight: bold;">${
                    dato.observaciones || ""
                }</td>
              </tr>
              `;
                        }
                    });

                    // Rellenar con filas vacías si hay menos de 24 datos
                    //         for (let j = datosPagina.length; j < 23; j++) {
                    //             filasHTML += `
                    // <tr>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;">&nbsp;</td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
                    //   <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; word-wrap: break-word;"></td>
                    // </tr>
                    // `;
                    //         }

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
                      <img src="${LOGO_URL}" alt="Logo" style="width: 150px; height: auto;">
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
                          <th style="font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">KG PINT</th>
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
            <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; font-weight: bold;">
            ${(() => {
                let total = this.CalcularTotal(
                    "m2_total",
                    "control_pintura_lines"
                )
                    .toString()
                    .replace(/\./g, "") // Elimina separadores de miles
                    .replace(",", "."); // Reemplaza la coma decimal por un punto

                let resultado = parseFloat(total) / 8;
                return isNaN(resultado)
                    ? ""
                    : resultado.toFixed(2).replace(".", ",");
            })()}
                </td>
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
            if (this.estadoActivo == "corte") {
                this.ExportarExcelControlCorte();
                return;
            }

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

        SeleccionarTodosControlCorte() {
            this.control_corte.forEach((item) => {
                item.check = this.todos_check_corte;
            });
        },
        SeleccionarControlCorte() {
            this.todos_check_corte =
                this.control_corte.length > 0 &&
                this.control_corte.every((item) => item.check);
        },
        ExportarExcelControlCorte() {
            // Solo los radicados seleccionados que siguen visibles con los filtros aplicados
            const registros = this.control_corte.filter((item) => item.check);

            if (registros.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar al menos un radicado de corte.",
                });
                return;
            }

            const ids_radicados = [
                ...new Set(registros.map((item) => item.id_radicado)),
            ];

            vue_global.ajax_peticion(
                "ListarDatosExportarControlCorte",
                { ids_radicados },
                [
                    (respuesta) => {
                        if (respuesta.Tipo != "success") {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                            });
                            return;
                        }
                        this.GenerarLibroExcelControlCorte(
                            registros,
                            respuesta.datos_corte
                        );
                    },
                ]
            );
        },
        GenerarLibroExcelControlCorte(registros, datos_corte) {
            const estados = {
                1: { texto: "Creado", fondo: "DBEAFE", color: "1E40AF" },
                2: { texto: "En Proceso", fondo: "FEF3C7", color: "92400E" },
                3: { texto: "Finalizado", fondo: "DCFCE7", color: "166534" },
                4: { texto: "Devolución", fondo: "FEE2E2", color: "991B1B" },
            };
            const columnas = [
                { header: "Consecutivo", key: "consecutivo", width: 17, centrar: true },
                { header: "Radicado", key: "radicado", width: 16, centrar: true },
                { header: "Obra", key: "obra", width: 42 },
                { header: "Estado", key: "estado", width: 15, centrar: true },
                { header: "Órdenes Pintura", key: "ordenes_pintura", width: 24 },
                { header: "Cantidad OP", key: "cantidad_op", width: 16, centrar: true },
                { header: "Cortadores", key: "cortadores", width: 48 },
            ];
            const colorPrincipal = "405189";
            const borde = { style: "thin", color: { argb: "D9DEE8" } };
            const bordes = { top: borde, left: borde, bottom: borde, right: borde };

            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Control Corte", {
                views: [{ state: "frozen", ySplit: 3 }],
            });
            worksheet.columns = columnas.map(({ key, width }) => ({ key, width }));

            // Título y subtítulo
            const fecha = new Date();
            const fechaTexto = fecha.toLocaleDateString("es-CO");
            worksheet.mergeCells(1, 1, 1, columnas.length);
            const titulo = worksheet.getCell(1, 1);
            titulo.value = "CONTROL CORTE";
            titulo.font = { bold: true, size: 15, color: { argb: "FFFFFF" } };
            titulo.fill = { type: "pattern", pattern: "solid", fgColor: { argb: colorPrincipal } };
            titulo.alignment = { horizontal: "center", vertical: "middle" };
            worksheet.getRow(1).height = 28;

            worksheet.mergeCells(2, 1, 2, columnas.length);
            const subtitulo = worksheet.getCell(2, 1);
            subtitulo.value = `Generado el ${fechaTexto} · ${registros.length} radicados`;
            subtitulo.font = { italic: true, size: 10, color: { argb: "5B6478" } };
            subtitulo.fill = { type: "pattern", pattern: "solid", fgColor: { argb: "EEF0F7" } };
            subtitulo.alignment = { horizontal: "center", vertical: "middle" };
            worksheet.getRow(2).height = 18;

            // Encabezados
            const encabezado = worksheet.getRow(3);
            encabezado.values = columnas.map((columna) => columna.header);
            encabezado.height = 22;
            encabezado.eachCell((cell) => {
                cell.font = { bold: true, color: { argb: "FFFFFF" } };
                cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: "2F3B6B" } };
                cell.alignment = { horizontal: "center", vertical: "middle" };
                cell.border = bordes;
            });

            // Datos
            registros.forEach((item, index) => {
                const extra = datos_corte[item.id_radicado] || {};
                const estado = estados[item.estado];
                const fila = worksheet.addRow({
                    consecutivo: item.consecutivo || "",
                    radicado: item.consecutivo_radicado || "",
                    obra: (item.nombre_obra || "").toUpperCase(),
                    estado: estado ? estado.texto : "",
                    ordenes_pintura: item.orden_pintura || "Sin Orden Pintura",
                    cantidad_op: extra.cantidad_op ?? 0,
                    cortadores: (extra.cortadores || "Sin definir").toUpperCase(),
                });

                fila.eachCell({ includeEmpty: true }, (cell, colNumber) => {
                    const columna = columnas[colNumber - 1];
                    cell.border = bordes;
                    cell.alignment = {
                        vertical: "middle",
                        horizontal: columna.centrar ? "center" : "left",
                        wrapText: !columna.centrar,
                    };
                    if (index % 2 == 1) {
                        cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: "F7F8FC" } };
                    }
                });

                if (estado) {
                    const celdaEstado = fila.getCell("estado");
                    celdaEstado.fill = { type: "pattern", pattern: "solid", fgColor: { argb: estado.fondo } };
                    celdaEstado.font = { bold: true, color: { argb: estado.color } };
                }
                if (!item.orden_pintura) {
                    fila.getCell("ordenes_pintura").font = { italic: true, color: { argb: "8A8FA3" } };
                }
                if (!extra.cortadores) {
                    fila.getCell("cortadores").font = { italic: true, color: { argb: "8A8FA3" } };
                }
            });

            worksheet.autoFilter = {
                from: { row: 3, column: 1 },
                to: { row: 3, column: columnas.length },
            };

            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                const fechaArchivo = [
                    fecha.getFullYear(),
                    String(fecha.getMonth() + 1).padStart(2, "0"),
                    String(fecha.getDate()).padStart(2, "0"),
                ].join("-");
                link.download = `Control_Corte_${fechaArchivo}.xlsx`;
                link.click();
                setTimeout(() => URL.revokeObjectURL(link.href), 1000);
            });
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
                // await this.descargarPDFPintura2(id);
                await this.descargarPDFPintura(id);
            }
        },
        CambiarNav(nav) {
            this.estadoActivo = nav;
            this.control_pintura_agrupado = [];
            this.todos_check_agrupado = false;

            switch (this.estadoActivo) {
                case "en_proceso":
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 2
                        );
                    break;
                case "creado":
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 1
                        );
                    break;
                case "finalizado":
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 3
                        );
                    break;
                case "todos":
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.slice();
                    break;
                case "borrador":
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold.filter(
                            (item) => item.estado == 4
                        );
                    break;
                case "corte":
                    this.control_corteold.forEach((item) => {
                        item.check = false;
                    });
                    this.control_corte = this.control_corteold;
                    this.todos_check_corte = false;
                    break;
            }

            // Ordenar por consecutivo numérico
            this.control_pintura_agrupado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.control_pintura_agrupado.forEach((item) => {
                item.check = false;
            });
            this.mostrarFiltros = false;
            $("#sel_obra").val("todos").trigger("change");
            $("#txt_cod_rad_filtro").val("");
        },

        // GenerarOrdenCorteMultiple() {
        //     // Obtener todos los elementos seleccionados
        //     let seleccionados = this.control_pintura_agrupado.filter(
        //         (item) => item.check && !item.orden_corte
        //     );

        //     // Validar si hay al menos uno seleccionado
        //     if (seleccionados.length == 0) {
        //         Swal.fire({
        //             icon: "warning",
        //             title: "Alerta",
        //             text: "Debe seleccionar al menos una orden de pintura.",
        //         });
        //         return;
        //     }

        //     let idsSeleccionados = seleccionados.map((item) => item.id);
        //     console.log("IDs seleccionados:", idsSeleccionados);

        //     // Filtrar los elementos detallados correspondientes a los seleccionados
        //     let encontrados = this.control_pintura_detallado.filter((item) =>
        //         idsSeleccionados.includes(item.id_control_pintura)
        //     );
        //     console.log(
        //         "Elementos encontrados en control_pintura_detallado:",
        //         encontrados
        //     );

        //     // Verificar si alguno de los ids seleccionados tiene más de un radicado distinto
        //     let tieneMultiplesRadicados = idsSeleccionados.some(
        //         (idSeleccionado) => {
        //             // Filtrar elementos relacionados al id actual
        //             let relacionados = encontrados.filter(
        //                 (item) => item.id_control_pintura == idSeleccionado
        //             );

        //             // Obtener radicados únicos
        //             let radicadosUnicos = new Set(
        //                 relacionados.map((item) => item.id_radicado)
        //             );

        //             console.log(
        //                 `id_control_pintura ${idSeleccionado} tiene radicados:`,
        //                 [...radicadosUnicos]
        //             );

        //             return radicadosUnicos.size > 1;
        //         }
        //     );

        //     console.log(
        //         "¿Algún id_control_pintura tiene múltiples radicados?",
        //         tieneMultiplesRadicados
        //     );

        //     // Si hay al menos uno con múltiples radicados, abrir el modal
        //     if (tieneMultiplesRadicados) {
        //         $("#selecionar_radicado_orden_corte").modal("show");
        //     } else {
        //         console.log("No se encontraron múltiples radicados.");
        //         // Llamar a la función con el array de IDs (si se desea proceder directamente)
        //         // this.GenerarOrdenCorte(idsSeleccionados);
        //     }
        // },
        GenerarOrdenCorteMultiple() {
            this.seleccionados_con_radicados = [];
            // Obtener todos los elementos seleccionados
            let seleccionados = this.control_pintura_agrupado.filter(
                (item) =>
                    item.check && (!item.orden_corte || item.orden_corte == 1)
            );
            // Validar si hay al menos uno seleccionado
            if (seleccionados.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar al menos una orden de pintura.",
                });
                return;
            }

            let idsSeleccionados = seleccionados.map((item) => item.id);
            console.log("IDs seleccionados:", idsSeleccionados);

            // Filtrar los elementos detallados correspondientes a los seleccionados
            let encontrados = this.control_pintura_detallado.filter(
                (item) =>
                    idsSeleccionados.includes(item.id_control_pintura) &&
                    !item.orden_corte
            );
            console.log(
                "Elementos encontrados en control_pintura_detallado:",
                encontrados
            );

            let tieneMultiplesRadicados = false;

            // Enriquecer los seleccionados con los radicados únicos relacionados
            let seleccionadosConRadicados = seleccionados.map((item) => {
                // Obtener todos los registros relacionados a este id
                let relacionados = encontrados.filter(
                    (detalle) => detalle.id_control_pintura == item.id
                );

                // Filtrar radicados únicos (que no sean nulos)
                let radicadosUnicos = [];
                let radicadoSet = new Set();

                relacionados.forEach((detalle) => {
                    if (
                        detalle.id_radicado &&
                        !radicadoSet.has(detalle.id_radicado)
                    ) {
                        radicadoSet.add(detalle.id_radicado);
                        radicadosUnicos.push({
                            id_radicado: detalle.id_radicado,
                            consecutivo_radicado: detalle.consecutivo_radicado,
                            nombre_obra: detalle.nombre_obra,
                            seleccionado: true,
                        });
                    }
                });

                // Verificar si hay más de un radicado
                if (radicadosUnicos.length > 1) {
                    tieneMultiplesRadicados = true;
                }

                // Agregar el array de radicados al item
                return {
                    ...item,
                    radicados: radicadosUnicos,
                    todo_seleccionado: true,
                };
            });

            console.log(
                "Datos enriquecidos con radicados únicos:",
                seleccionadosConRadicados
            );

            // Si hay al menos uno con múltiples radicados, abrir el modal
            if (tieneMultiplesRadicados) {
                // Guardar el array enriquecido si necesitas usarlo luego
                this.seleccionados_con_radicados = seleccionadosConRadicados;

                $("#selecionar_radicado_orden_corte").modal("show");
            } else {
                console.log("No se encontraron múltiples radicados.");
                this.GenerarOrdenCorte(idsSeleccionados, "todos");
            }
        },
        SeleccionarTodosRadicados(item) {
            item.radicados.forEach((radicado) => {
                radicado.seleccionado = item.todo_seleccionado;
            });
        },
        ActualizarEstadoSeleccionados(item) {
            // Si todos los radicados están seleccionados
            item.todo_seleccionado = item.radicados.every(
                (r) => r.seleccionado
            );
        },
        GenerarOrdenCorteRadicadosSeleccionados() {
            let ids_control_pintura = [];

            this.seleccionados_con_radicados.forEach((item) => {
                let radicados_seleccionados = item.radicados
                    .filter((radicado) => radicado.seleccionado)
                    .map((radicado) => radicado.id_radicado); // Extraer solo los IDs

                if (radicados_seleccionados.length > 0) {
                    ids_control_pintura.push({
                        id_control_pintura: item.id,
                        radicados: radicados_seleccionados,
                    });
                }
            });

            this.GenerarOrdenCorte(ids_control_pintura, "seleccionados");
        },
        GenerarOrdenCorte(radicados_seleccionados, tipo) {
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
                            radicados_seleccionados: radicados_seleccionados,
                            tipo: tipo,
                        };
                        vue_global.ajax_peticion(
                            "GenerarOrdenCorte",
                            registro,
                            [
                                (respuesta) => {
                                    let opcionesSwal = {
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                    };
                                    if (respuesta.Tipo == "success") {
                                        opcionesSwal.timer = 1500;
                                    }

                                    Swal.fire(opcionesSwal);
                                    if (respuesta.Tipo == "success") {
                                        // this.ListarControlPinturaDetallado();
                                        this.ListarControlPinturaAgrupado();
                                        this.ListarControlCorte();
                                        $("#modal_generar_orden_corte").modal(
                                            "hide"
                                        );
                                    }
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
        ListarFechaUltimaActualizacion() {
            this.fecha_ultima_actualizacion = "";
            vue_global.ajax_peticion("ListarFechaUltimaActualizacion", null, [
                (respuesta) => {
                    this.fecha_ultima_actualizacion =
                        respuesta.fecha_ultima_actualizacion;
                },
            ]);
        },
        formatearFecha(fechaStr) {
            // Asegúrate que tenga el formato compatible con Date
            const fecha = new Date(fechaStr.replace(" ", "T"));

            if (isNaN(fecha)) {
                return "";
            }

            const dia = String(fecha.getDate()).padStart(2, "0");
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
            const mes = meses[fecha.getMonth()];
            const anio = fecha.getFullYear();

            let horas = fecha.getHours();
            const minutos = String(fecha.getMinutes()).padStart(2, "0");
            const ampm = horas >= 12 ? "PM" : "AM";
            horas = horas % 12 || 12; // convierte 0 a 12

            return `${dia} ${mes} ${anio} ${horas}:${minutos} ${ampm}`;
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
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
            $("#sel_obra").val("todos").trigger("change");
            $("#txt_cod_rad_filtro").val("");
        },
        // FiltrarOrdenesPintura() {
        //     let id_radicado = $("#sel_obra").val();
        //     let acabado_requerido =
        //         $("#sel_acabado_requerido").val()?.toLowerCase().trim() ||
        //         "todos";
        //     let consecutivo_radicado =
        //         $("#txt_cod_rad_filtro").val()?.toLowerCase().trim() || "";
        //     this.estadoActivo = "todos";
        //     if (
        //         (id_radicado && id_radicado != "todos") ||
        //         consecutivo_radicado != "" ||
        //         acabado_requerido != "todos"
        //     ) {
        //         let registro = {
        //             id_radicado: id_radicado,
        //             acabado_requerido: acabado_requerido,
        //             consecutivo_radicado: consecutivo_radicado,
        //         };
        //         vue_global.ajax_peticion("FiltrarOrdenesPintura", registro, [
        //             (respuesta) => {
        //                 this.control_pintura_agrupado =
        //                     respuesta.control_pintura_agrupado;
        //             },
        //         ]);
        //     } else {
        //         this.control_pintura_agrupado =
        //             this.control_pintura_agrupadoold;
        //     }
        // },
        FiltrarOrdenesPintura() {
            let id_radicado = $("#sel_obra").val();
            let consecutivo_radicado =
                $("#txt_cod_rad_filtro").val()?.toLowerCase().trim() || "";
            let acabado_requerido =
                $("#sel_acabado_requerido").val()?.toLowerCase().trim() ||
                "todos";

            // this.estadoActivo = this.estadoActivo || "todos";

            if (this.estadoActivo == "corte") {
                // Filtrado local sobre control_corteold
                this.control_corte = this.control_corteold.filter((item) => {
                    let matchRadicado =
                        id_radicado === "todos" ||
                        item.id_radicado == id_radicado;
                    let matchConsecutivo =
                        consecutivo_radicado === "" ||
                        item.consecutivo_radicado
                            ?.toLowerCase()
                            .includes(consecutivo_radicado);
                    return matchRadicado && matchConsecutivo;
                });
                this.SeleccionarControlCorte();
            } else {
                // Filtrado remoto por AJAX
                this.estadoActivo = "todos";
                if (
                    (id_radicado && id_radicado != "todos") ||
                    consecutivo_radicado != "" ||
                    acabado_requerido != "todos"
                ) {
                    let registro = {
                        id_radicado: id_radicado,
                        acabado_requerido: acabado_requerido,
                        consecutivo_radicado: consecutivo_radicado,
                    };
                    vue_global.ajax_peticion(
                        "FiltrarOrdenesPintura",
                        registro,
                        [
                            (respuesta) => {
                                this.control_pintura_agrupado =
                                    respuesta.control_pintura_agrupado;
                            },
                        ]
                    );
                } else {
                    this.control_pintura_agrupado =
                        this.control_pintura_agrupadoold;
                }
            }
        },
        SeleccionarTodosDetalles() {
            this.control_pintura_lines.forEach((item) => {
                item.seleccionado = this.todos_detalles_seleccionado;
            });
        },
        SeleccionarDetalle() {
            // Verificar si todos están seleccionados
            const todosSeleccionados = this.control_pintura_lines.every(
                (line) => line.seleccionado
            );
            this.todos_detalles_seleccionado = todosSeleccionados;
        },
        EliminarDetallesSeleccionados() {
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
                    text: "¿Está seguro que desea eliminar los detalles seleccionados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        //eliminar del array this.control_pintura_lines los qeu esten seleccionados
                        this.control_pintura_lines =
                            this.control_pintura_lines.filter(
                                (item) => !item.seleccionado
                            );
                        //reiniciar el check
                        this.todos_detalles_seleccionado = false;
                    }
                });
        },
        AbrirModalGenerarOrdenCorte() {
            this.ordenes_pintura_con_radicados = [];
            this.ordenes_pintura_con_radicadosold = [];
            this.radicados_orden_corte = [];
            this.radicados_orden_corteold = [];
            this.radicados_filtro = [];
            this.LimpiarFiltrosOrdenCorte();

            vue_global.ajax_peticion("ObtenerDatosInicialesOrdenCorte", null, [
                (respuesta) => {
                    this.ordenes_pintura_con_radicados =
                        respuesta.ordenes_pintura || [];
                    this.ordenes_pintura_con_radicadosold =
                        respuesta.ordenes_pintura || [];
                    this.radicados_orden_corteold = respuesta.radicados || [];

                    const hayRadicados =
                        this.radicados_orden_corteold.length > 0;

                    this.conOrdenPintura = hayRadicados;

                    this.radicados_orden_corte =
                        this.radicados_orden_corteold.filter(
                            (item) => item.existeOrdenPintura == hayRadicados
                        );

                    this.radicados_filtro = this.radicados_orden_corte;
                    $("#modal_generar_orden_corte").modal("show");
                    $("#sel_obra_orden_corte").select2({
                        dropdownParent: $("#modal_generar_orden_corte"),
                    });
                },
            ]);
        },
        CambiarTabOrdenCorte(valor) {
            this.conOrdenPintura = valor;
            this.radicados_orden_corte = [];
            this.radicados_filtro = [];
            this.LimpiarFiltrosOrdenCorte();

            if (valor == true) {
                // Solo actualiza si hay datos
                for (
                    let i = 0;
                    i < this.ordenes_pintura_con_radicados.length;
                    i++
                ) {
                    let orden = this.ordenes_pintura_con_radicados[i];
                    orden.todos_seleccionados = false;

                    for (let j = 0; j < orden.radicados.length; j++) {
                        orden.radicados[j].seleccionado = false;
                    }
                }
            } else {
                // Solo actualiza si hay datos
                for (let i = 0; i < this.radicados_orden_corteold.length; i++) {
                    let radicado = this.radicados_orden_corteold[i];
                    if (radicado.existeOrdenPintura == false) {
                        radicado.seleccionado = false;
                    }
                }
                this.todos_seleccionados_orden_corte = false;
            }

            // Filtrar en una sola pasada
            const filtrados = [];
            for (let i = 0; i < this.radicados_orden_corteold.length; i++) {
                if (
                    this.radicados_orden_corteold[i].existeOrdenPintura == valor
                ) {
                    filtrados.push(this.radicados_orden_corteold[i]);
                }
            }
            this.radicados_orden_corte = filtrados;
            this.radicados_filtro = filtrados;

            // Reinicializar select2 solo si está presente en DOM
            const $selectObra = $("#sel_obra_orden_corte");
            if ($selectObra.length > 0) {
                $selectObra.select2("destroy");
                $selectObra.select2({
                    dropdownParent: $("#modal_generar_orden_corte"),
                });
            }
        },

        SeleccionarTodosRadicadosOrdenCorte() {
            this.radicados_orden_corte.forEach((item) => {
                item.seleccionado = this.todos_seleccionados_orden_corte;
            });
        },
        SeleccionarRadicadoOrdenCorte(item) {
            // item.seleccionado = !item.seleccionado; // Cambia el estado directamente en el objeto
            // Verificar si todos los elementos tienen check en true
            this.$nextTick(() => {
                this.todos_seleccionados_orden_corte =
                    this.radicados_orden_corte.every(
                        (item) => item.seleccionado
                    );
            });
        },
        SeleccionarRadicadoOrdenPintura(item) {
            this.$nextTick(() => {
                console.log("Radicado seleccionado:", item);

                // Buscar la orden de pintura correspondiente por id_control_pintura
                let control_pintura = this.ordenes_pintura_con_radicados.find(
                    (orden) => orden.id == item.id_control_pintura
                );

                console.log("Orden encontrada:", control_pintura);

                if (control_pintura) {
                    // Verificar si todos los radicados están seleccionados
                    const todosSeleccionados = control_pintura.radicados.every(
                        (radicado) => radicado.seleccionado == true
                    );

                    // Asignar el estado a todos_seleccionados
                    control_pintura.todos_seleccionados = todosSeleccionados;

                    console.log("¿Todos seleccionados?:", todosSeleccionados);
                }
            });
        },

        SeleccionarTodosRadicadosOrdenPintura(item) {
            this.$nextTick(() => {
                console.log("Cambio en checkbox general de la orden:", item);

                // Buscar la orden de pintura correspondiente por id
                let control_pintura = this.ordenes_pintura_con_radicados.find(
                    (orden) => orden.id == item.id
                );

                console.log(
                    "Orden encontrada para seleccionar todos:",
                    control_pintura
                );

                if (control_pintura) {
                    // Cambiar el estado de todos los radicados
                    control_pintura.radicados.forEach((radicado) => {
                        radicado.seleccionado = item.todos_seleccionados;
                    });

                    console.log(
                        "Estado de radicados después de selección:",
                        control_pintura.radicados
                    );
                }
            });
        },
        FiltrarRadicadosOrdenCorte() {
            let consecutivo_radicado = $("#txt_radicado_orden_corte")
                .val()
                .trim();
            let id_radicado = $("#sel_obra_orden_corte").val();

            if (this.conOrdenPintura) {
                // Filtrar órdenes que contengan al menos un radicado coincidente
                this.ordenes_pintura_con_radicados =
                    this.ordenes_pintura_con_radicadosold.filter((orden) => {
                        return orden.radicados.some((rad) => {
                            const matchConsecutivo =
                                !consecutivo_radicado ||
                                rad.consecutivo
                                    .toLowerCase()
                                    .includes(
                                        consecutivo_radicado.toLowerCase()
                                    );
                            const matchIdRadicado =
                                !id_radicado ||
                                id_radicado == 0 ||
                                rad.id.toString() == id_radicado.toString();
                            return matchConsecutivo && matchIdRadicado;
                        });
                    });
            } else {
                this.radicados_orden_corte =
                    this.radicados_orden_corteold.filter((item) => {
                        if (item.existeOrdenPintura != false) return false;

                        const matchConsecutivo =
                            !consecutivo_radicado ||
                            item.consecutivo_radicado
                                .toLowerCase()
                                .includes(consecutivo_radicado.toLowerCase());

                        const matchIdRadicado =
                            !id_radicado ||
                            id_radicado == 0 ||
                            item.id_radicado.toString() ==
                                id_radicado.toString();

                        return matchConsecutivo && matchIdRadicado;
                    });
            }
        },
        GenerarOrdenCorteRadicados() {
            let radicados_seleccionados = [];
            let tipo = "";
            if (this.conOrdenPintura) {
                for (
                    let i = 0;
                    i < this.ordenes_pintura_con_radicados.length;
                    i++
                ) {
                    const radicados =
                        this.ordenes_pintura_con_radicados[i].radicados;
                    for (let j = 0; j < radicados.length; j++) {
                        const radicado = radicados[j];
                        if (radicado.seleccionado == true) {
                            radicados_seleccionados.push({
                                id_radicado: radicado.id,
                                id_control_pintura: radicado.id_control_pintura,
                            });
                        }
                    }
                }
                tipo = "conOrdenPintura";
            } else {
                for (let i = 0; i < this.radicados_orden_corte.length; i++) {
                    const item = this.radicados_orden_corte[i];
                    if (item.seleccionado == true) {
                        radicados_seleccionados.push({
                            id_radicado: item.id_radicado,
                            id_control_pintura: null,
                        });
                    }
                }
                tipo = "sinOrdenPintura";
            }

            this.GenerarOrdenCorte(radicados_seleccionados, tipo);
        },
        LimpiarFiltrosOrdenCorte() {
            $("#txt_radicado_orden_corte").val("");
            $("#sel_obra_orden_corte").val(0).trigger("change");
        },
        ListarControlCorte() {
            vue_global.ajax_peticion("ListarControlCorte", null, [
                (respuesta) => {
                    respuesta.control_corte.forEach((item) => {
                        item.check = false;
                    });
                    this.control_corte = respuesta.control_corte;
                    this.control_corteold = respuesta.control_corte;
                    this.todos_check_corte = false;
                },
            ]);
        },
        MostrarAdjuntosCompras(idRadicado) {
            let url = "/radicacion-compras";
            window.localStorage.setItem("idCompartido", idRadicado);
            window.localStorage.setItem("moduloCompartido", "control-pintura");
            window.open(url, "_blank");
        },
        MostrarDetallesOrdenPintura(idOrdenPintura) {
            let url = "/control-pintura";
            window.localStorage.setItem("idOrdenPintura", idOrdenPintura);
            // window.localStorage.setItem("moduloCompartido", "control-pintura");
            window.open(url, "_blank");
        },
    },
    created() {
        this.ListarControlPinturaAgrupado();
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
        totalSeleccionadoDetalles() {
            return this.control_pintura_lines.reduce((total, item) => {
                return item.seleccionado ? total + 1 : total;
            }, 0);
        },
        /**
         * Proceso sobre el que trabaja el boton masivo segun el rol y la pestaña
         * abierta. 0 = el rol no opera en esta pantalla.
         */
        procesoLoteActual() {
            if (this.tipoUser == "supervisor_pintura") {
                if (this.navDetallesOrden == "recibe_pintura") return 1;
                if (this.navDetallesOrden == "en_pintura") return 2;
                return 0;
            }
            if (this.tipoUser == "almacen_aluminio") return 3;
            return 0;
        },
        /**
         * Lineas que el boton masivo puede firmar ahora mismo: sin iniciar y con
         * cantidad pendiente del proceso anterior.
         *
         * Las dos condiciones van sobre la MISMA linea a proposito. Antes el v-if del
         * boton preguntaba por separado "hay alguna sin almacen" y "hay alguna pintada",
         * y bastaba con que fueran lineas distintas para que el boton apareciera sin
         * nada que firmar: el servidor las omitia todas y respondia "Sin cambios".
         *
         * La base de cada proceso es la misma cascada que aplica el servidor: el 1
         * recibe contra lo alistado, el 2 contra lo que recibio el 1 y el 3 contra lo
         * que entrego el 2.
         */
        lineasPendientesLote() {
            const proceso = this.procesoLoteActual;
            if (proceso == 0) return [];

            const campoEstado = {
                1: "estado_recibe_pintura",
                2: "estado_pintura",
                3: "estado_almacen",
            }[proceso];

            return (this.control_pintura_lines || []).filter((item) => {
                if (item[campoEstado] != null) return false;
                const base =
                    proceso == 1
                        ? this.aNumero(item.cantidad_alistada)
                        : proceso == 2
                        ? this.aNumero(item.total_recibe_pintura)
                        : this.aNumero(item.total_entregado_pintura);
                const firmado =
                    proceso == 1
                        ? this.aNumero(item.total_recibe_pintura)
                        : proceso == 2
                        ? this.aNumero(item.total_entregado_pintura)
                        : this.aNumero(item.total_entregado_almacen);
                return base - firmado > 0.0001;
            });
        },
    },
    mounted() {
        this.ListarDatosInicialesControlPintura();
        this.ListarControlPinturaDetallado();
        this.esDispositivoMovil();
        this.ListarFechaUltimaActualizacion();
        this.ObtenerRolUsuario();
        this.ListarControlCorte();
        this.CambiarVista("agrupado");
        this.ListarRadicadosControlPintura();
        this.$nextTick(() => {
            $(".select2").select2({
                dropdownParent: $("#filtros"),
            });
        });
        // this.ListarRequerimientoAluminioPerfiles();
    },
});
