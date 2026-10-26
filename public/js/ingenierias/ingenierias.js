var vue_ingenierias = new Vue({
    el: "#app",
    name: "app",
    data: {
        arrayInputs: [],
        radicadosPendientes: [],
        radicadosSeleccionados: [],
        programadas: [],
        programadasOld: [],
        radicadosIngenieria: [],
        radicadosIngenieriaOld: [],
        radicadosIngenieriaEstadoOld: [],
        usuarios: [],
        arrayResponsables: [],
        listarAdjuntosIngenierias: [],
        listaAdjuntosNuevos: [],
        usuariosIngenieria: [],
        adjuntosOrdenProduccionGeneral: [],
        totalesItems: [],
        sistemasProduccion: [],
        // Las tarjetas de OPs crean registros vacíos al montarse; solo se montan si se abre la vista OPS
        vistaOps: false,

        confirmaciones: {
            diaAnulado: "",
            diaCrea: "",
            diaOkComercial: "",
            diaOkIngenieria: "",
            diaOkTecnico: "",
            horaAnulado: "",
            horaCrea: "",
            horaOkComercial: "",
            horaOkIngenieria: "",
            horaOkTecnico: "",
            mesAnulado: "",
            mesCrea: "",
            mesOkComercial: "",
            mesOkIngenieria: "",
            mesOkTecnico: "",
        },

        contadores: {
            suma_area: "",
            suma_valor: "",
            suma_pendientes: "",
            suma_programados: "",
            suma_mensual: "",
            // Desglose por estado que alimenta los indicadores de la cabecera.
            m2_pendientes: 0,
            valor_pendientes: 0,
            m2_programados: 0,
            valor_programados: 0,
        },

        detalleRadicadoPendiente: {
            codigo: "codigo prueba",
            obra: "obra prueba",
            fechaRadicado: "00-00-0000",
            fechaOkTecnico: "00-000-00",
            valor: "Valor prueba",
        },

        registro: {
            id: "",
            codigo: "",
            obra: "",
            valorRadicado: "",
            fechaRadicado: "",
        },

        //Informacion del radicado, detallada con sus descripciones (Parte visual)
        itemsContratosRadicados: [],
        adjuntosContrato: [],
        adjuntosRadicado: [],
        seguimientos: [],
        ordenes_produccion_adjuntos: [],

        registroRadicado: {
            id: "",
            idCliente: "",
            idContrato: "",
            idAsesor: "",
            idMedido: "",
            idLinea: "",
            idTipo: "",
            idUsuarioCrea: "",
            fechaCrea: "",
            valorRadicado: "",
            totalPlanos: "",
            observaciones: "",
            estado: "",
        },

        registroRadicadoData: {
            cliente: "",
            obra: "",
            asesor: "",
            medidoPor: "",
            valor: "",
            municipio: "",
            linea: "",
            codigoRadicado: "",
            descripcion: "",
            fechaRadicacion: "0000-00-00",
            idRadicado: "",
            id_responsable_revisa_ingenieria: 0,
        },

        registroSeguimiento: {
            idRadicado: "",
            descripcion: "",
            origenModulo: "Ingenieria",
        },

        registroAdjunto: {
            confecha: "",
        },

        registroPintura: {
            estadoModificar: true,
            idRadicado: "",
            cantidadBarras: "",
        },

        idUser: "",
        Tipouser: "",
        fechas: "",
        contadorProgamados: 0,
        contadorEnproceso: 0,
        contadorFinalizado: 0,
        contadorAprobado: 0,
        contadorNoAprobado: 0,
        contadorTotal: 0,
        contadorPendiente: 0,
        bandera: "ver",
        isPlano: false,

        registroAdjuntoIngenieria: {
            id_radicacion: "",
            tipo_documento: "",
        },

        //Registro para guardar la informacion de la Orden de produccion
        registroOrdenProduccion: {
            idOrdenProduccion: "",
            codigo: "",
            cantidadEstructuras: "",
        },

        //Formato que llena el encargado de Ok ingenieria antes de mandar a produccion
        registroRevisionIngenieria: {
            idRadicado: "",
            material: "",
            cristal: "",
            paneles: "",
            accesorios: "",
            estructura: "",
            detalles: "",
            correos: "",
            observaciones: "",
        },

        informacionFactura: {
            porcentaje_iva_sobre_utilidad: "",
            porcentaje_utilidad: "",
            porcentaje_imprevistos: "",
            porcentaje_administracion: "",
            porcentaje_descuento: "",
        },

        idUsuarioDB: "",
        EstadoLista: "",
        idUsuario: "",
        // ---------

        idOP: "", //Id de la orden de produccion enviada desde el componente del item (Se obtiene para poder guardar la OP y los archivos).

        //Listado Vidrio
        listadoVidrioNuevo: [],
        listadoVidrio: [],

        //Suspensiones del radicado
        // Radicado que pide la url (?id=), pendiente de abrir cuando llegue el listado
        idRadicadoUrl: "",
        idRadicadoSuspension: "",
        suspensiones: [],
        suspensionActiva: null,
        responsablesSuspension: [],
        archivosSuspension: [],
        registroSuspension: {
            idRadicado: "",
            motivoSuspension: "",
            idResponsable: "",
        },
        registroFinalizarSuspension: {
            idSuspension: "",
            decision: "",
            decisionTomada: "",
        },
    },
    computed: {
        // Roles que entran al modulo solo a resolver las suspensiones de las que
        // son responsables: ven el radicado suspendido y su informacion, y la
        // unica accion que tienen es finalizar la suspension.
        soloSuspensiones() {
            return (
                this.Tipouser == "jefe_desarrollo" ||
                this.Tipouser == "asistentecomercial"
            );
        },
        // Indicadores de cabecera: pendientes por programar (estado 1) +
        // programados (estado 2). Todo se deriva de contadores para que un solo
        // ListarRadicadosIngenieria mantenga las tarjetas sincronizadas.
        m2TotalIngenieria() {
            return (
                Number(this.contadores.m2_pendientes || 0) +
                Number(this.contadores.m2_programados || 0)
            );
        },
        valorTotalIngenieria() {
            return (
                Number(this.contadores.valor_pendientes || 0) +
                Number(this.contadores.valor_programados || 0)
            );
        },
        cantidadTotalIngenieria() {
            return (
                Number(this.contadores.suma_pendientes || 0) +
                Number(this.contadores.suma_programados || 0)
            );
        },
        porcentajeM2Pendientes() {
            if (!this.m2TotalIngenieria) {
                return 0;
            }
            return (
                (Number(this.contadores.m2_pendientes || 0) * 100) /
                this.m2TotalIngenieria
            );
        },
        porcentajeM2Programados() {
            if (!this.m2TotalIngenieria) {
                return 0;
            }
            return (
                (Number(this.contadores.m2_programados || 0) * 100) /
                this.m2TotalIngenieria
            );
        },
    },
    methods: {
        milesNumerosConDecimales(numero) {
            if (!numero || isNaN(numero)) {
                return numero;
            }
            const [parte1, parte2] = numero.toString().split(".");
            const resultadoParte1 = parte1
                .replace(/\D/g, "")
                .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
            const resultadoParte2 = parte2 !== undefined ? `,${parte2}` : "";
            return resultadoParte1 + resultadoParte2;
        },
        mostrarModalRevisa() {
            $("#ModalResponsableRevisar").modal("show");
        },
        ColocarFinalizaringenieria(id) {
            let idResponsableRevisa = $("#sel_responsable_revisa").val();
            if (
                idResponsableRevisa == null ||
                idResponsableRevisa == undefined ||
                idResponsableRevisa == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione responsable ",
                    timer: 1500,
                });
                return false;
            }
            this.registro.idResponsableRevisa = idResponsableRevisa;
            this.registro.id = id;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea cambiar a finalizado?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Finalizado !",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "ColocarFinalizaringenieria",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#ModalResponsableRevisar").modal(
                                            "hide"
                                        );
                                        this.volverMain();

                                        // this.listar(8);
                                        setTimeout(() => {
                                            $("#All").removeClass(
                                                "active show"
                                            );
                                            $("#home2").removeClass(
                                                "active show"
                                            );
                                            $("#home3").addClass("active show");
                                            this.FiltrarRadicadosIngenieriaPorEstado(
                                                8
                                            );
                                        }, 500);
                                        var destinatariosArray =
                                            respuesta.arrayCorreos;

                                        var consecutivo = respuesta.consecutivo;
                                        // var nombreObra = respuesta.nombreObra;
                                        var asunto =
                                            "Revisión en el módulo de ingeniería  radicado " +
                                            consecutivo +
                                            " en el estado Finalizado";
                                        this.EnvioCorreoResponsableRevisarIngenieria(
                                            destinatariosArray,
                                            asunto,
                                            consecutivo,
                                            id
                                        );

                                        setTimeout(() => {
                                            this.enviarMailOkIngenieria(id);
                                        }, 2000);

                                        this.arrayResponsables =
                                            respuesta.ingenierias_responsables;
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ColocarEnProcesoIngenieria(id) {
            this.registro.id = id;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea pasar a estado en proceso?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Cambiar en proceso ",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "ColocarEnProcesoIngenieria",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.MostrarRadicacion(id, "ver");
                                        setTimeout(() => {
                                            $("#All").removeClass(
                                                "active show"
                                            );
                                            $("#home2").addClass("active show");
                                        }, 500);
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        abrirModal() {
            $("#examplemodal").modal("hide");
            $("#modal_programacion").modal("show");
        },
        abrirModal2() {
            $("#examplemodal").modal("show");
            this.radicadosPendientes = [];
            this.radicadosSeleccionados = [];
            setTimeout(() => {
                this.listarRadicadosPendientes("null");
            }, 500);
        },
        obtenerPendienteRegistro(id) {
            $("#examplemodal").modal("show");
            this.radicadosPendientes = [];
            this.radicadosSeleccionados = [];
            setTimeout(() => {
                this.listarRadicadosPendientes(id);
            }, 500);
        },
        abrirModaldetalle() {
            $("#modal_detalle").modal("show");
        },
        listarRadicadosPendientes(id) {
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("ListarRadicadosPendientes", registro, [
                (respuesta) => {
                    this.radicadosPendientes = respuesta.radicadosPendientes;
                    this.$nextTick(() => {
                        if (id != null) {
                            setTimeout(() => {
                                // $("#card-1").click();
                                // $(".listaprueba").click();
                                var elementos =
                                    document.querySelectorAll(".listaprueba");
                                // Recorre cada elemento y simula un clic en cada uno de ellos
                                elementos.forEach(function (elemento) {
                                    elemento.click();
                                });
                            }, 1000);
                        }
                    });
                },
            ]);
        },
        esSeleccionado(reg) {
            return this.radicadosSeleccionados.includes(reg.id);
        },
        seleccionarRadicado(reg) {
            // Verificar si jQuery existe en el array
            var jqueryIndex = this.radicadosSeleccionados.indexOf(reg.id);
            if (jqueryIndex !== -1) {
                // Si jQuery existe, eliminarlo del array
                this.radicadosSeleccionados.splice(jqueryIndex, 1);
                $("#fec-" + reg.id).css("display", "");
                $("#icono-" + reg.id).css("display", "none");
                $("#div_conten_" + reg.id).css("visibility", "hidden");
                $("#div_conten_" + reg.id).css("display", "none");
            } else {
                // Si jQuery no existe, agregarlo al array
                this.radicadosSeleccionados.push(reg.id);
                $("#fec-" + reg.id).css("display", "none");
                $("#icono-" + reg.id).css("display", "");
                $("#div_conten_" + reg.id).css("visibility", "visible");
                $("#div_conten_" + reg.id).css("display", "");
            }
            $(".select2multi").select2({
                dropdownParent: $("#examplemodal"),
            });
        },
        seleccionarTodosRadicados() {
            for (
                let i = 0;
                i < vue_ingenierias.radicadosPendientes.length;
                i++
            ) {
                vue_ingenierias.seleccionarRadicado(
                    vue_ingenierias.radicadosPendientes[i]
                );
            }
        },
        formatoFecha(fechaString) {
            if (!fechaString) {
                return "";
            }

            // Convertir la fecha a la zona horaria de Colombia (UTC-5)
            var fecha = new Date(fechaString + "T00:00:00-05:00");

            var opcionesFecha = {
                year: "numeric",
                month: "short",
                day: "2-digit",
            };

            var fechaFormateada = new Intl.DateTimeFormat(
                "en-US",
                opcionesFecha
            ).format(fecha);

            return fechaFormateada;
        },

        milesNumerosConDecimales(numero) {
            if (numero == "" || numero == null || numero == undefined) {
                return numero;
            }
            numero = numero.toString();
            array = numero.split(".");
            var parte1 = array[0];
            var parte2 = array[1];
            if (parte1 != 0 && parte1 != null) {
                parte1 = parte1
                    .toString()
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
            } else if (numero == 0) {
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
                // return parte1+','+parte2;
            } else {
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
                // return parte1+','+parte2;
            }
        },
        ProgramarRadicadosIngenieria() {
            var ids = this.radicadosSeleccionados;
            var arrayResponsable = [];
            for (let index = 0; index < ids.length; index++) {
                const element = ids[index];
                var info = $("#sel_responsable_multi_" + element).select2(
                    "val"
                );

                // Convertir info a un array si no lo es
                // if (!Array.isArray(info)) {
                //     info = [info];
                // }

                // var infox=info.map(Number)
                var objecto = JSON.parse(
                    '{ "id":"' + element + '","idsResponsables":"' + info + '"}'
                );
                arrayResponsable.push(objecto);
            }
            var registro = {
                arrayString: JSON.stringify(ids),
                arrayStringResponsable: JSON.stringify(arrayResponsable),
            };

            // console.log(registro);
            // return false;
            // if (this.Tipouser == "admin") {
            //     console.log(registro);
            //     return false;
            // }
            // return false;

            vue_global.ajax_peticion("ProgramarRadicadosIngenieria", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        this.radicadosSeleccionados = [];
                        this.listarRadicadosPendientes();
                        // this.listar(2);
                        $("#examplemodal").modal("hide");
                        setTimeout(() => {
                            $("#pendientes_a").removeClass("active show");
                            $("#no_aprobados_a").removeClass("active show");
                            $("#Delivered").removeClass("active show");
                            $("#home2").removeClass("active show");
                            $("#home3").removeClass("active show");
                            $("#All").addClass("active show");
                            this.enviarMailResponsable(
                                JSON.stringify(arrayResponsable)
                            );
                            this.FiltrarRadicadosIngenieriaPorEstado(2);
                        }, 500);
                    }
                },
            ]);
        },
        ProgramarRadicadoIngenieria() {
            let idRadicado = this.radicadosPendientes[0].id;
            let idsResponsables = $(
                "#sel_responsable_multi_" + idRadicado
            ).val();
            if (
                idsResponsables == null ||
                idsResponsables == undefined ||
                idsResponsables == "" ||
                idsResponsables == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione responsable",
                    timer: 1500,
                });
                return false;
            }
            let registro = {
                idRadicado: idRadicado,
                idsResponsables: idsResponsables,
            };
            vue_global.ajax_peticion("ProgramarRadicadoIngenieria", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        this.listarRadicadosPendientes();

                        // this.listar(2);
                        $("#examplemodal").modal("hide");
                        let destinatariosArray = respuesta.destinatariosArray;
                        console.log(destinatariosArray);
                        let asunto = "Radicado Asignado";
                        let consecutivo = respuesta.consecutivo;

                        var CuerpoMensaje = `<p>Se le ha asignado un radicado con el consecutivo: <strong>${consecutivo}</strong>.</p>
                                            <p>Por favor, revisar los detalles del radicado y proceder según sea necesario.</p>`;
                        vue_global.enviar_correo_estandar(
                            destinatariosArray,
                            asunto,
                            CuerpoMensaje
                        );

                        var descripcion = `Asignación radicado ${consecutivo}.`;
                        vue_global.CrearMensajeSmsGlobal(
                            destinatariosArray,
                            descripcion
                        );

                        let tipoNotificacion = "alerta";
                        let tituloNotificacion = "Radicado Asignado";
                        let mensajeNotificacion = `Se le ha asignado el radicado ${consecutivo}.`;
                        let modulo = "ingenieria";
                        let idRegistro = idRadicado;

                        vue_global.nueva_notificacion(
                            tipoNotificacion,
                            tituloNotificacion,
                            mensajeNotificacion,
                            modulo,
                            destinatariosArray,
                            idRegistro
                        );

                        setTimeout(() => {
                            $("#pendientes_a").removeClass("active show");
                            $("#no_aprobados_a").removeClass("active show");
                            $("#Delivered").removeClass("active show");
                            $("#home2").removeClass("active show");
                            $("#home3").removeClass("active show");
                            $("#All").addClass("active show");
                            this.FiltrarRadicadosIngenieriaPorEstado(2);
                        }, 500);
                    }
                },
            ]);
        },
        filtrarTipoRadicado(estado) {
            this.programadas = [];
            vue_global.ajax_peticion("listarIngenierias", null, [
                (respuesta) => {
                    this.programadas = respuesta.programadas;
                    this.programadasOld = respuesta.programadas;
                },
            ]);

            this.programadas = this.programadasOld.filter(function (elemento) {
                return elemento.estado == estado;
            });

            vue_global.ajax_datatable_peticion("table_ingenierias");
        },
        Mostrar(id, accion) {
            // myModal
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarRadicadoIngeniria", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.registro = respuesta.programada;
                        var idsString = respuesta.programada.idsResponsables;
                        var arrayIds = idsString.split(",");
                        console.log(arrayIds);
                        $("#sel_edit_responsable_multi")
                            .val(arrayIds)
                            .trigger("change");
                        $("#myModal").modal("show");
                    }
                },
            ]);
        },
        Actualizar() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea actualizar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var id = this.registro.id;
                        var dato = $("#sel_edit_responsable_multi").select2(
                            "val"
                        );
                        var idsResponsables = JSON.stringify(dato);
                        var registro = {
                            id: id,
                            idsResponsables: idsResponsables,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarRadicadoIngeniria",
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
                                        $("#myModal").modal("hide");
                                        this.$nextTick(() => {
                                            this.FiltrarRadicadosIngenieriaPorEstado(
                                                2
                                            );
                                        });
                                        // this.listar(2);
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        //filtros main
        // filtrarArray(dato) {
        //     var arrayItems = this.radicadosIngenieria;
        //     if (dato == "start") {
        //         this.radicadosIngenieria = this.radicadosIngenieriaEstadoOld;
        //     } else {
        //         const result = arrayItems.filter((word) => word.estado == dato);
        //         this.radicadosIngenieria = result;
        //     }
        //     this.iniciarTabla("table_radicaciones");
        // },
        // busquedaTable() {
        //     console.log('llego');
        //     var dato = $("#txt_busqueda_datatable").val().toLowerCase();
        //     if (dato == "") {
        //         this.radicadosIngenieria = this.radicadosIngenieriaEstadoOld;
        //         this.iniciarTabla("table_ingenierias");
        //         return false;
        //     }
        //     if (this.radicadosIngenieriaEstadoOld.length == 0) {
        //         this.radicadosIngenieriaEstadoOld = this.radicadosIngenieria;
        //     }
        //     var personas = this.radicadosIngenieria;
        //     var personasFiltradas = $.grep(personas, function (persona) {
        //         for (var propiedad in persona) {
        //             if (persona[propiedad] != null) {
        //                 if (
        //                     persona[propiedad]
        //                         .toString()
        //                         .toLowerCase()
        //                         .indexOf(dato) !== -1
        //                 ) {
        //                     return true;
        //                 }
        //             }
        //         }
        //         return false;
        //     });
        //     this.radicadosIngenieria = personasFiltradas;
        //     this.iniciarTabla("table_ingenierias");
        // },
        busquedaTable() {
            let dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.radicadosIngenieria = this.radicadosIngenieriaEstadoOld;
                this.iniciarTabla("table_ingenierias");
                return false;
            }
            if (this.radicadosIngenieriaEstadoOld.length == 0) {
                this.radicadosIngenieriaEstadoOld = this.radicadosIngenieria;
            }
            let personas = this.radicadosIngenieriaEstadoOld;
            let personasFiltradas = $.grep(personas, function (persona) {
                for (let propiedad in persona) {
                    if (persona[propiedad] != null) {
                        if (
                            persona[propiedad]
                                .toString()
                                .toLowerCase()
                                .indexOf(dato) !== -1
                        ) {
                            return true;
                        }
                    }
                }
                return false;
            });
            this.radicadosIngenieria = personasFiltradas;
            this.iniciarTabla("table_ingenierias");
        },
        iniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        //fin filtros main
        ColocarOkingenieria(id) {
            this.registro.id = id;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea dar ok ingenieria?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, OK ingenieria!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "ColocarOkingenieria",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        // timer: 1500,
                                    });

                                    // respuesta.Tipo = "success";
                                    if (respuesta.Tipo == "success") {
                                        // this.enviarMailUsuariosCompras(id);
                                        this.volverMain();
                                        // this.listar(4);
                                        setTimeout(() => {
                                            $(
                                                "#All, #home1, #home3"
                                            ).removeClass("active show");
                                            $("#Delivered").addClass(
                                                "active show"
                                            );
                                        }, 500);
                                        var destinatariosArray =
                                            respuesta.arrayCorreos;
                                        if (destinatariosArray.length == 0) {
                                            destinatariosArray = [
                                                "heynerlbr@gmail.com",
                                            ];
                                        }
                                        var consecutivo = respuesta.consecutivo;
                                        // var nombreObra = respuesta.nombreObra;
                                        var asunto =
                                            "OK ingenieria en el radicado " +
                                            consecutivo;
                                        this.EnvioCorreoOKIngenieria(
                                            destinatariosArray,
                                            asunto,
                                            consecutivo,
                                            id
                                        );
                                        this.ActualizarRadicadoCompras(id);
                                        this.$nextTick(() => {
                                            this.FiltrarRadicadosIngenieriaPorEstado(
                                                4
                                            );
                                        });
                                    } else if (respuesta.Tipo == "warning") {
                                        this.volverMain();
                                        this.$nextTick(() => {
                                            this.FiltrarRadicadosIngenieriaPorEstado(
                                                8
                                            );
                                        });
                                        // this.listar(8);
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        // metodos de radicado
        formatearFechas(fecha) {
            var date = new Date(fecha);
            var options = { day: "2-digit", month: "short", year: "numeric" };
            var formatoFecha = new Intl.DateTimeFormat("en-US", options).format(
                date
            );
            return formatoFecha;
        },
        MostrarRadicacion(id, accion) {
            // alert("entro");
            var self = this;
            this.registroRadicado.id = id;
            vue_global.ajax_peticion("MostrarRadicado", this.registroRadicado, [
                (respuesta) => {
                    this.registroRadicadoData = respuesta.radicadoData;
                    var idCliente = respuesta.radicado.idCliente;
                    var idContrato = respuesta.radicado.idContrato;
                    var idMedido = respuesta.radicado.idMedido;
                    var idTipo = respuesta.radicado.idTipo;
                    var idAsesor = respuesta.radicado.idAsesor;
                    // if (respuesta.radicado.id_responsable_revisa_ingenieria!) {
                    self.registroRadicado.id_responsable_revisa_ingenieria =
                        respuesta.radicado.id_responsable_revisa_ingenieria;
                    // }
                    self.registroRadicado.idCliente = idCliente;
                    self.registroRadicado.idContrato = idContrato;
                    self.registroRadicado.idMedido = idMedido;
                    self.registroRadicado.idTipo = idTipo;
                    self.registroRadicado.idAsesor = idAsesor;
                    self.registroRadicado.valorRadicado =
                        respuesta.radicado.valorRadicado;
                    self.registroRadicado.totalPlanos =
                        respuesta.radicado.totalPlanos;
                    self.registroRadicado.observaciones =
                        respuesta.radicado.observaciones;
                    self.registroRadicado.estado = respuesta.radicado.estado;

                    self.registroPintura.cantidadBarras =
                        respuesta.radicadoData.cantidadBarrasPintura;
                    self.registroPintura.estadoModificar =
                        respuesta.radicadoData.cantidadBarrasPintura > 0
                            ? false
                            : true;

                    var nombresResponsables =
                        respuesta.radicado.nombresResponsables;
                    if (nombresResponsables && nombresResponsables != "") {
                        var arrayResponsable = nombresResponsables.split(",");
                    }
                    this.arrayResponsables = arrayResponsable;
                    // this.confirmaciones = respuesta.confirmaciones;

                    const meses = {
                        1: "Ene",
                        2: "Feb",
                        3: "Mar",
                        4: "Abr",
                        5: "May",
                        6: "Jun",
                        7: "Jul",
                        8: "Ago",
                        9: "Sep",
                        10: "Oct",
                        11: "Nov",
                        12: "Dic",
                    };

                    const objeto = respuesta.confirmaciones;

                    for (const key in objeto) {
                        if (key.startsWith("mes")) {
                            const valorNumerico = objeto[key];
                            if (valorNumerico >= 1 && valorNumerico <= 12) {
                                objeto[key] = meses[valorNumerico];
                            }
                        }
                    }

                    for (var key in respuesta.confirmaciones) {
                        if (this.confirmaciones.hasOwnProperty(key)) {
                            this.confirmaciones[key] =
                                respuesta.confirmaciones[key];
                        }
                    }

                    console.log(respuesta.ingenierias_responsables);
                    this.arrayResponsables = respuesta.ingenierias_responsables;

                    self.ListarArchivosRadicacion();
                    self.ListarItemsRadicado();
                    self.ListarAccesoriosRadicado();
                    self.ListarPerfilesRadicado();
                    self.ListarVidriosPanelesRadicado();
                    self.listarSeguimientos();
                    self.ListarSuspensionesRadicado(self.registroRadicado.id);
                    self.ListarAdjuntosOrdenProduccionGeneral();
                    self.TraerInformacionFactura(
                        this.registroRadicado.idContrato
                    );
                    self.TraerSistemasProduccion();

                    $("#div_main").css("display", "none");

                    self.AbrirTabDetalles();

                    if (accion == "ver") {
                        $(".accion").prop("disabled", true);
                        $("#div_detalles_vista").css("display", "");
                        setTimeout(() => {
                            this.ListarTotalItems();
                        }, 5000);
                    }
                },
            ]);
        },
        // Los tabs del detalle guardan el que quedo activo la ultima vez, asi
        // que al abrir un radicado siempre se vuelve a Detalles. Se cambian las
        // clases a mano en vez de simular el click del tab: es inmediato y no
        // depende de que bootstrap alcance a atender el evento.
        AbrirTabDetalles() {
            var enlace = $("#txt_a_detalle");
            var panel = $("#project-overview");
            if (enlace.length == 0 || panel.length == 0) {
                return false;
            }
            enlace.closest("ul").find("> li > .nav-link").removeClass("active show");
            enlace.addClass("active show");
            panel.parent().children(".tab-pane").removeClass("active show");
            panel.addClass("active show");
        },
        ListarArchivosRadicacion() {
            var idRadicado = this.registroRadicado.id;
            var registro = {
                idRadicado: idRadicado,
            };
            vue_global.ajax_peticion("ListarArchivosRadicaciones", registro, [
                (respuesta) => {
                    if (this.botonMostrar != "Nuevo") {
                        this.adjuntosClientesContrato =
                            respuesta.listarAdjuntosCliente;
                    }
                    this.adjuntosContrato = respuesta.listarAdjuntosContrato;
                    this.adjuntosRadicado = respuesta.listarAdjuntosRadicado;
                },
            ]);
        },
        ListarItemsRadicado() {
            this.itemsContratosRadicados = [];
            var registro = {
                idRadicado: this.registroRadicado.id,
            };

            vue_global.ajax_peticion("ListarItemsRadicado", registro, [
                (respuesta) => {
                    // Agregar cada elemento de la respuesta a la lista
                    respuesta.itemsRadicado.forEach((item, index) => {
                        // Retrasar la adición del elemento por 1 segundo
                        setTimeout(() => {
                            this.itemsContratosRadicados.push(item);
                        }, index * 100); // Multiplicar por el índice para agregar un segundo de retraso por cada elemento
                    });
                },
            ]);
        },

        ListarAccesoriosRadicado() {
            if ($.fn.dataTable.isDataTable("#table_accesorios")) {
                var table = $("#table_accesorios").DataTable();
                table.destroy();
            }
            var registro = {
                idRadicado: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarAccesoriosRadicado", registro, [
                (respuesta) => {
                    this.accesoriosRadicados = respuesta.accesoriosRadicados;
                    vue_global.ajax_datatable_peticion("table_accesorios");
                },
            ]);
        },
        ListarPerfilesRadicado() {
            if ($.fn.dataTable.isDataTable("#table_perfiles")) {
                var table = $("#table_perfiles").DataTable();
                table.destroy();
            }
            var registro = {
                idRadicado: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarPerfilesRadicado", registro, [
                (respuesta) => {
                    this.perfilesRadicados = respuesta.perfilesRadicados;
                    vue_global.ajax_datatable_peticion("table_perfiles");
                },
            ]);
        },
        ListarVidriosPanelesRadicado() {
            if ($.fn.dataTable.isDataTable("#table_vidrios")) {
                var table = $("#table_vidrios").DataTable();
                table.destroy();
            }
            var registro = {
                idRadicado: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarVidriosPanelesRadicado", registro, [
                (respuesta) => {
                    this.VidriosPanelesRadicados =
                        respuesta.VidriosPanelesRadicados;
                    vue_global.ajax_datatable_peticion("table_vidrios");
                },
            ]);
        },
        TraerSistemasProduccion() {
            vue_global.ajax_peticion("TraerSistemasProduccion", null, [
                (respuesta) => {
                    this.sistemasProduccion = respuesta.sistemas;
                },
            ]);
        },
        NuevoSeguimientoRadicado() {
            $("#ModalSeguimientos").modal("show");
        },
        listarSeguimientos() {
            var registro = {
                id: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarSeguimientos", registro, [
                (respuesta) => {
                    this.seguimientos = respuesta.seguimientos;
                },
            ]);
        },
        GuardarSeguimientoRadicado() {
            this.registroSeguimiento.idRadicado = this.registroRadicado.id;
            vue_global.ajax_peticion(
                "GuardarSeguimientoRadicado",
                this.registroSeguimiento,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            this.listarSeguimientos();
                        }
                        $("#ModalSeguimientos").modal("hide");
                    },
                ]
            );
        },
        obtenerContratosRadicadosPorClientes(idCliente, idContro) {
            var registro = {
                idCliente: idCliente,
            };
            vue_global.ajax_peticion(
                "obtenerContratosRadicadosPorClientes",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.contratos = respuesta.contratos;
                            $("#sel_contrato_fab")
                                .val(idContro)
                                .trigger("change");
                        }
                    },
                ]
            );
        },
        MostrarArchivoContrato(rutaUrl, extension) {
            if (extension == "dwg") {
                Swal.fire({
                    icon: "info",
                    title: "Información",
                    text: "Por favor descargue el archivo para visualizarlo",
                    timer: 1500,
                });
                return false;
            }
            if (
                extension != "pdf" &&
                extension != "png" &&
                extension != "jpg" &&
                extension != "PDF" &&
                extension != "jpeg"
            ) {
                $viewer = "https://view.officeapps.live.com/op/view.aspx?src=";
            } else {
                $viewer = "";
            }
            $("#frame_vale").attr("src", $viewer + rutaUrl);
            $("#iframeModal").modal("show");
        },
        volverMain() {
            this.botonMostrar = "";
            $("#div_main").css("display", "");
            $("#div_detalles_vista").css("display", "none");
        },
        guardarArchivoRadicacion() {
            vue_global.ajax_archivo_peticion(
                "guardarArchivoRadicacion",
                "file_imagen",
                this.registroRadicado,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            $("#ModalArchivo").modal("hide");
                            // this.ListarArchivosRadicacion();
                            this.ListarArchivosRadicacionesXtipodocumento(3);
                        }
                    },
                ]
            );
        },
        nuevoAdjunto() {
            $(".dropify-clear").click();
        },
        // fin metodos de radicado
        colocarBagde(texto) {
            if (texto == "") {
                return "";
            }
            var arrayTexto = texto.split(",");
            var par = "";
            for (let index = 0; index < arrayTexto.length; index++) {
                const element = arrayTexto[index];
                par +=
                    '<span class="badge bg-primary">' +
                    element +
                    "</span>&nbsp;";
            }
            return par;
        },
        enviarMailOkIngenieria(id) {
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("enviarMailOkIngenieria", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        var destinatarios = respuesta.arrayCorreos;
                        // destinatarios = ["heynerlbr@gmail.com"];
                        var consecutivo = respuesta.consecutivo;
                        var asunto =
                            "SKALA >> OK Ingenieria  Radicado " +
                            consecutivo +
                            "";

                        var CuerpoMensaje = `<p>Te informamos  que el radicado con el consecutivo [${consecutivo}] ha sido marcado como aprobado en el módulo de ingeniería.</p>`;

                        vue_global.enviar_correo_estandar(
                            destinatarios,
                            asunto,
                            CuerpoMensaje
                        );

                        var descripcion = `Radicado ${consecutivo} aprobado -ingeniería.`;
                        vue_global.CrearMensajeSmsGlobal(
                            destinatarios,
                            descripcion
                        );

                        let tipoNotificacion = "alerta";
                        let tituloNotificacion = "Radicado Finalizado";
                        let mensajeNotificacion = `El radicado ${consecutivo} ha sido marcado como finalizado en ingenieria.`;
                        let modulo = "ingenieria";
                        let idRegistro = id;

                        vue_global.nueva_notificacion(
                            tipoNotificacion,
                            tituloNotificacion,
                            mensajeNotificacion,
                            modulo,
                            destinatarios,
                            idRegistro
                        );
                    }
                    // }
                },
            ]);
        },
        enviarMailResponsable(arrayResponsable) {
            var registro = {
                arrayResponsable: arrayResponsable,
            };
            // return false;
            vue_global.ajax_peticion("enviarMailResponsable", registro, [
                (respuesta) => {},
            ]);
        },
        ListarArchivosRadicacionXTipoDocumento(tipo) {
            var idRadicado = this.registroRadicado.id;
            var registro = {
                idRadicado: idRadicado,
                tipo: tipo,
            };
            vue_global.ajax_peticion(
                "ListarArchivosRadicacionXTipoDocumento",
                registro,
                [
                    (respuesta) => {
                        $("#folderlist-data").css("display", "none");
                        $("#div_archivos_datos").css("display", "");
                        // $("#folder-id-" + tipo).click();
                        this.adjuntosContrato =
                            respuesta.listarAdjuntosContrato;
                        this.adjuntosRadicado = [];
                        this.listarAdjuntosIngenierias = [];
                    },
                ]
            );
        },
        ListarArchivosRadicacionesXtipodocumento(tipo) {
            var idRadicado = this.registroRadicado.id;
            var registro = {
                idRadicado: idRadicado,
                tipo: tipo,
            };
            vue_global.ajax_peticion(
                "ListarArchivosRadicacionesXtipodocumento",
                registro,
                [
                    (respuesta) => {
                        $("#folderlist-data").css("display", "none");
                        $("#div_archivos_datos").css("display", "");
                        this.adjuntosContrato = [];
                        this.adjuntosRadicado =
                            respuesta.listarAdjuntosRadicado;
                        this.listarAdjuntosIngenierias = [];
                    },
                ]
            );
        },
        volverCarpetasArchivos() {
            $("#div_archivos_datos").css("display", "none");
            $("#folderlist-data").css("display", "");
        },
        filtrarAdjunto(idCodigo) {
            this.isPlano = false;
            $(".folder").removeClass("active");
            $(`#folder-id-${idCodigo}`).addClass("active");
            switch (idCodigo) {
                case 1:
                    this.isPlano = false;
                    this.ListarArchivosRadicacionXTipoDocumento(1);
                    break;
                case 2:
                    this.isPlano = true;
                    this.registroAdjuntoIngenieria.tipo_documento = idCodigo;
                    this.ListarAdjuntosIngenieria();
                    break;
                case 3:
                    this.isPlano = false;
                    this.ListarArchivosRadicacionesXtipodocumento(0);
                    break;
                case 4:
                    this.isPlano = false;
                    this.ListarArchivosRadicacionXTipoDocumento(5);
                    break;
                case 5:
                    //accesorias
                    this.isPlano = true;
                    this.registroAdjuntoIngenieria.tipo_documento = idCodigo;
                    this.ListarAdjuntosIngenieria();
                    break;
                case 6:
                    //aluminio
                    this.isPlano = true;
                    this.registroAdjuntoIngenieria.tipo_documento = idCodigo;
                    this.ListarAdjuntosIngenieria();
                    break;
                case 7:
                    //Cristal
                    this.isPlano = true;
                    this.registroAdjuntoIngenieria.tipo_documento = idCodigo;
                    this.ListarAdjuntosIngenieria();
                    break;
                case 8:
                    this.isPlano = true;
                    this.registroAdjuntoIngenieria.tipo_documento = idCodigo;
                    this.ListarAdjuntosIngenieria();
                    break;
            }
        },
        ClickFolder(id) {
            this.isPlano = false;
            $("#folder-id-" + id).click();
            if (id == 2) {
                this.isPlano = true;
            }
        },
        calcularValorRadicado() {
            let suma = 0;

            this.$refs.compItemsContratosRadicados.forEach((comp) => {
                if (comp.estado == true && comp.item.idLinea != 6) {
                    if (comp.radioTipoPago == 1) {
                        suma += Number(comp.valorItemxArea);
                    } else if (comp.radioTipoPago == 2) {
                        suma += Number(comp.valorItemxCantidad);
                    }
                }

                if (comp.estado == true && comp.item.idLinea == 6) {
                    suma += Number(comp.valorItemxCantidad);
                }
            });

            let subtotal = suma;

            //Subtotal antes de aiu e ivax
            this.registroRadicado.valorRadicado = subtotal;
            this.registroRadicadoData.valorRadicado = subtotal;

            let aiu =
                this.informacionFactura.porcentaje_administracion +
                this.informacionFactura.porcentaje_imprevistos +
                this.informacionFactura.porcentaje_utilidad;

            let descuentos = this.informacionFactura.porcentaje_descuento;

            suma = suma + (suma * aiu) / 100;

            let monto_descuento = (descuentos / 100) * suma;

            suma = suma - monto_descuento;

            this.registroRadicado.valorRadicadoTotal = suma;
            this.registroRadicadoData.valorRadicadoTotal = suma;

            return {
                subtotal: subtotal,
                total: suma,
            };
        },
        ObtenerPrimeraLetra(dato) {
            if (dato != "" && dato != undefined) {
                var word = dato;
                var firstLetter = word.charAt(0).toUpperCase();
                return firstLetter;
            }
        },
        NoAprobar(id) {
            var self = this;
            Swal.fire({
                icon: "question",
                title: "Ingrese motivo para la no aprobación",
                input: "text",
                inputAttributes: {
                    autocapitalize: "off",
                },
                showCancelButton: true,
                confirmButtonText: "Guardar",
            }).then((result) => {
                if (result.isConfirmed) {
                    const motivo = result.value;
                    if (!motivo) {
                        // Puedes simplificar la condición
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor ingrese motivo para continuar",
                            timer: 1500,
                        });
                    } else {
                        this.AnularRadicado(id);
                        var registroSeguimiento = {
                            tipoSeguimiento: 1,
                            descripcion:
                                motivo + " (Cambio estado no aprobado)",
                            modulo: "ingenieria",
                            idRegistro: self.registroRadicado.id,
                        };
                        var file_imagen = "file_imagen_seguimiento";
                        vue_global.ajax_archivo_peticion(
                            "GuardarSeguimientoChats",
                            file_imagen,
                            registroSeguimiento,
                            [(respuesta) => {}]
                        );
                    }
                }
            });
        },
        // ===================== Suspensiones del radicado =====================
        // Trae el historial de suspensiones, la suspension activa (si la hay) y
        // los usuarios que pueden quedar como responsables.
        ListarSuspensionesRadicado(idRadicado = null, callback = null) {
            idRadicado = idRadicado || this.registroRadicado.id;
            if (!idRadicado) {
                return false;
            }
            vue_global.ajax_peticion(
                "ListarSuspensionesRadicado",
                { idRadicado: idRadicado },
                [
                    (respuesta) => {
                        if (respuesta.Tipo != "success") {
                            this.MensajeSuspension(respuesta);
                            return false;
                        }
                        this.suspensiones = respuesta.suspensiones || [];
                        this.suspensionActiva = respuesta.suspensionActiva || null;
                        this.responsablesSuspension =
                            respuesta.responsablesSuspension || [];
                        if (typeof callback == "function") {
                            callback();
                        }
                    },
                ]
            );
        },
        AbrirModalSuspender(idRadicado) {
            this.registroSuspension = {
                idRadicado: idRadicado,
                motivoSuspension: "",
                idResponsable: "",
            };
            // El modal necesita la lista de responsables, que llega con el historial.
            this.ListarSuspensionesRadicado(idRadicado, () => {
                this.$nextTick(() => {
                    $("#usuario-responsable-suspension")
                        .val("")
                        .trigger("change");
                    $("#modal_suspender_radicado").modal("show");
                });
            });
        },
        SuspenderRadicado() {
            this.registroSuspension.idResponsable = $(
                "#usuario-responsable-suspension"
            ).val();
            if (!this.registroSuspension.motivoSuspension.trim()) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese el motivo de la suspensión",
                });
                return false;
            }
            if (!this.registroSuspension.idResponsable) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione el responsable de la suspensión",
                });
                return false;
            }
            vue_global.ajax_peticion("SuspenderRadicado", this.registroSuspension, [
                (respuesta) => {
                    this.MensajeSuspension(respuesta);
                    if (respuesta.Tipo != "success") {
                        return false;
                    }
                    $("#modal_suspender_radicado").modal("hide");
                    this.AvisarSuspensionAlResponsable(
                        respuesta.correoSuspension
                    );
                    this.suspensiones = respuesta.suspensiones || [];
                    this.ActualizarEstadoRadicado(
                        this.registroSuspension.idRadicado,
                        respuesta.estadoRadicado
                    );
                },
            ]);
        },
        // Avisa por correo y por la campana al responsable de la suspension.
        // Los datos llegan del backend porque es el que conoce el correo del
        // usuario y el consecutivo del radicado.
        AvisarSuspensionAlResponsable(datos) {
            if (!datos || !datos.destinatariosArray || datos.destinatariosArray.length == 0) {
                return false;
            }

            vue_global.enviar_correo_estandar(
                datos.destinatariosArray,
                "Radicado suspendido " + datos.consecutivo,
                this.CuerpoCorreoSuspension(datos)
            );

            vue_global.nueva_notificacion(
                "alerta",
                "Radicado suspendido",
                `El radicado ${datos.consecutivo} fue suspendido y quedaste como responsable.`,
                "ingenieria",
                datos.destinatariosArray,
                datos.idRadicado
            );
        },
        // El motivo va de ultimo porque es el unico dato que puede crecer y asi
        // no desalinea las filas cortas de arriba.
        CuerpoCorreoSuspension(datos) {
            var filas = [
                ["Radicado", datos.consecutivo],
                ["Obra", datos.obra],
                ["Suspendido por", datos.quienSuspende],
                ["Fecha", datos.fecha],
                ["Motivo suspensión", datos.motivo],
            ];

            var celdas = filas
                .map(
                    (fila) =>
                        `<tr>
                            <td style="padding:10px 14px;border-bottom:1px solid #eff2f7;color:#878a99;font-size:13px;width:160px;vertical-align:top;">${fila[0]}</td>
                            <td style="padding:10px 14px;border-bottom:1px solid #eff2f7;color:#495057;font-size:14px;font-weight:500;">${fila[1]}</td>
                        </tr>`
                )
                .join("");

            return `
                <p style="font-size:15px;color:#495057;margin:0 0 6px;">Hola <strong>${datos.nombreResponsable}</strong>,</p>
                <p style="font-size:15px;color:#495057;line-height:1.6;margin:0 0 18px;">
                    El radicado <strong>${datos.consecutivo}</strong> fue <strong>suspendido</strong> y quedaste como responsable de su gestión.
                </p>
                <table style="width:100%;border-collapse:collapse;border:1px solid #eff2f7;border-radius:6px;margin-bottom:18px;">
                    ${celdas}
                </table>
                <table cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;margin:0 0 18px;">
                    <tr>
                        <td align="center">
                            <table cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                                <tr>
                                    <td style="background-color:#405189;border-radius:4px;">
                                        <a href="${window.location.origin}/ingenierias?id=${datos.idRadicado}"
                                            style="display:inline-block;padding:11px 24px;color:#ffffff;font-size:14px;font-weight:600;text-decoration:none;">
                                            Gestionar suspensión
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <p style="font-size:12px;color:#878a99;line-height:1.6;margin:0;">
                    El radicado permanecerá suspendido hasta que se defina si se habilita o se anula.
                    Puedes consultar el detalle en el módulo de Ingeniería, en la pestaña Suspensiones del radicado.
                </p>`;
        },
        AbrirModalFinalizarSuspension(idRadicado) {
            this.idRadicadoSuspension = idRadicado;
            this.VaciarArchivosSuspension();
            this.registroFinalizarSuspension = {
                idSuspension: "",
                decision: "",
                decisionTomada: "",
            };
            this.ListarSuspensionesRadicado(idRadicado, () => {
                if (!this.suspensionActiva) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "El radicado no tiene una suspensión activa",
                    });
                    return false;
                }
                this.registroFinalizarSuspension.idSuspension =
                    this.suspensionActiva.id;
                $("#modal_finalizar_suspension").modal("show");
            });
        },
        // Adjuntos que el usuario suelta en el dropzone y que todavia no se
        // guardan: se envian junto con la decision para que el backend los
        // guarde en la misma transaccion. Los eventos los dispara tools.js.
        AgregarArchivoSuspension(file) {
            var partes = file.name.split(".");
            var extension = partes.length > 1 ? partes.pop().toLowerCase() : "";
            this.archivosSuspension.push({
                nombre: partes.join("."),
                extension: extension,
                tamanomb: (file.size / 1048576).toFixed(2),
                file: file,
            });
        },
        RemoverArchivoSuspension(file) {
            var indice = this.archivosSuspension.findIndex(
                (item) => item.file === file
            );
            if (indice != -1) {
                this.archivosSuspension.splice(indice, 1);
            }
        },
        QuitarArchivoSuspension(item) {
            if (window.dropzoneAdjuntosSuspension) {
                // El evento removedfile lo saca de archivosSuspension.
                window.dropzoneAdjuntosSuspension.removeFile(item.file);
                return false;
            }
            this.RemoverArchivoSuspension(item.file);
        },
        ObtenerArchivosSuspension() {
            return this.archivosSuspension.map((item) => item.file);
        },
        VaciarArchivosSuspension() {
            if (window.dropzoneAdjuntosSuspension) {
                window.dropzoneAdjuntosSuspension.removeAllFiles(true);
            }
            this.archivosSuspension = [];
        },
        // decision: 'habilitar' devuelve el radicado a su estado anterior,
        // 'anular' lo anula con la anulación que ya existe en el sistema.
        FinalizarSuspensionRadicado(decision) {
            if (!this.registroFinalizarSuspension.decisionTomada.trim()) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese la decisión tomada",
                });
                return false;
            }
            this.registroFinalizarSuspension.decision = decision;
            vue_global.ajax_peticion_con_archivos(
                "FinalizarSuspensionRadicado",
                this.registroFinalizarSuspension,
                this.ObtenerArchivosSuspension(),
                "archivos",
                [
                    (respuesta) => {
                        this.MensajeSuspension(respuesta);
                        if (respuesta.Tipo != "success") {
                            return false;
                        }
                        $("#modal_finalizar_suspension").modal("hide");
                        this.VaciarArchivosSuspension();
                        this.suspensiones = respuesta.suspensiones || [];
                        this.suspensionActiva = null;
                        this.ActualizarEstadoRadicado(
                            this.idRadicadoSuspension,
                            respuesta.estadoRadicado
                        );
                    },
                ]
            );
        },
        // Refleja el nuevo estado sin recargar la pagina: el detalle cambia de
        // badge y el listado se vuelve a pedir, igual que en los demas cambios
        // de estado del modulo.
        ActualizarEstadoRadicado(idRadicado, estado) {
            if (this.registroRadicado.id == idRadicado) {
                this.registroRadicado.estado = estado;
            }
            this.ListarRadicadosIngenieria();
        },
        MensajeSuspension(respuesta) {
            Swal.fire({
                icon: respuesta.Tipo,
                title: respuesta.Titulo,
                text: respuesta.Respuesta,
                timer: respuesta.Tipo == "success" ? 1500 : undefined,
            });
        },
        formatoFechaSuspension(timestamp) {
            return vue_global.formatoFechaTimestamp(timestamp, true);
        },
        // "hace 12 dias" / "hoy": cuanto lleva suspendido el radicado.
        DiasSuspendido(timestamp) {
            if (!timestamp) {
                return "";
            }
            var inicio = new Date(timestamp);
            var dias = Math.floor(
                (Date.now() - inicio.getTime()) / (1000 * 60 * 60 * 24)
            );
            if (dias <= 0) {
                return "hoy";
            }
            if (dias == 1) {
                return "hace 1 día";
            }
            return "hace " + dias + " días";
        },
        // Nombre del estado del radicado, igual que los badges del listado. Se
        // usa para decir a donde vuelve el radicado si se habilita.
        NombreEstadoRadicado(estado) {
            var estados = {
                1: "Creado",
                2: "Programado",
                3: "Pendiente",
                4: "OK Ingeniería",
                6: "No Aprobado",
                7: "En proceso",
                8: "Finalizado",
                9: "En planta",
                10: "Suspendido",
                11: "Despachado",
            };
            return estados[estado] || "su estado anterior";
        },
        EsImagenAdjunto(extension) {
            var imagenes = ["png", "jpg", "jpeg", "gif", "webp", "bmp"];
            return imagenes.indexOf(String(extension).toLowerCase()) != -1;
        },
        // Las imagenes se abren con Fancybox (el visor que ya usa Cotizaciones) y
        // el resto de archivos con el modal a pantalla completa del modulo, que
        // es el mismo que usan contratos, items y adjuntos del radicado.
        VerAdjuntoSuspension(adjunto) {
            if (this.EsImagenAdjunto(adjunto.extension) && window.Fancybox) {
                Fancybox.show([
                    {
                        src: adjunto.url,
                        type: "image",
                        caption: adjunto.nombre,
                    },
                ]);
                return false;
            }
            this.MostrarArchivoContrato(adjunto.url, adjunto.extension);
        },
        // El badge solo dice si la suspension sigue abierta o ya se cerro; si se
        // cerro habilitando o anulando el radicado se ve en el bloque de cierre.
        textoEstadoSuspension(estado) {
            var estados = {
                1: "Pendiente",
                2: "Finalizado",
                3: "Finalizado",
            };
            return estados[estado] || "";
        },
        claseEstadoSuspension(estado) {
            var clases = {
                1: "bg-soft-secondary text-secondary",
                2: "bg-soft-success text-success",
                3: "bg-soft-success text-success",
            };
            return clases[estado] || "bg-soft-secondary text-secondary";
        },
        // ===================== Fin suspensiones =====================
        AnularRadicado(id) {
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("AnularRadicado", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        this.volverMain();
                        // Se queda en el tab en el que estaba y lo vuelve a listar
                        this.ListarRadicadosIngenieria();
                    }
                },
            ]);
        },
        convertirADosDigitos(numero) {
            return String(numero).padStart(2, "0");
        },
        convertirHora(hora24h) {
            const partes = hora24h.split(":");
            let horas = parseInt(partes[0], 10);
            const minutos = parseInt(partes[1], 10);
            let periodo = "AM";
            if (horas >= 12) {
                periodo = "PM";
                if (horas > 12) horas -= 12;
            }
            if (horas === 0) horas = 12;
            return `${String(horas).padStart(2, "0")}:${String(
                minutos
            ).padStart(2, "0")} ${periodo}`;
        },
        guardarArchivoIngenieria() {
            this.registroAdjuntoIngenieria.id_radicacion =
                this.registroRadicadoData.idRadicado;
            var archivo = "file_imagen";
            vue_global.ajax_archivo_peticion(
                "guardarArchivoIngenieria",
                archivo,
                this.registroAdjuntoIngenieria,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            $("#ModalArchivo").modal("hide");
                            $(".dropify-clear").click();
                            this.ListarAdjuntosIngenieria();
                        }
                    },
                ]
            );
        },
        ListarAdjuntosIngenieria() {
            this.registroAdjuntoIngenieria.id_radicacion =
                this.registroRadicadoData.idRadicado;
            vue_global.ajax_peticion(
                "ListarAdjuntosIngenieria",
                this.registroAdjuntoIngenieria,
                [
                    (respuesta) => {
                        this.adjuntosRadicado = [];
                        this.adjuntosContrato = [];
                        this.listarAdjuntosIngenierias =
                            respuesta.listarAdjuntosIngenierias;
                    },
                ]
            );
        },

        ListarAdjuntosOrdenProduccionGeneral() {
            this.adjuntosOrdenProduccionGeneral = [];

            const registro = {
                idRadicado: this.registroRadicadoData.idRadicado,
            };
            vue_global.ajax_peticion(
                "ListarAdjuntosOrdenProduccionGeneral",
                registro,
                [
                    (respuesta) => {
                        this.adjuntosOrdenProduccionGeneral =
                            respuesta.adjuntosOrdenProduccionGeneral;
                    },
                ]
            );
        },

        EliminarAdjuntoIngenieria(id, tipo_documento) {
            const registro = {
                idAdjunto: id,
            };

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea eliminar este adjunto?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Eliminar ",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "EliminarAdjuntoIngenieria",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        this.ListarAdjuntosOrdenProduccionGeneral();
                                        this.filtrarAdjunto(tipo_documento);
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        EnvioCorreoResponsableRevisarIngenieria(
            destinatariosArray,
            asunto,
            radicado,
            idRadicado
        ) {
            var CuerpoMensaje = `<p>Queremos informarte que tienes la responsabilidad de aprobar el radicado ${radicado} en el módulo de ingeniería.</p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );

            var descripcion = `Aprobar radicado ${radicado}  -ingeniería.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray, descripcion);

            let tipoNotificacion = "alerta";
            let tituloNotificacion = "Responsable radicado";
            let mensajeNotificacion = `Se ha asignado el radicado ${radicado} para su revisión.`;
            let modulo = "ingenieria";
            let idRegistro = idRadicado;

            vue_global.nueva_notificacion(
                tipoNotificacion,
                tituloNotificacion,
                mensajeNotificacion,
                modulo,
                destinatariosArray,
                idRegistro
            );
        },

        EnvioCorreoOKIngenieria(
            destinatariosArray,
            asunto,
            radicado,
            idRadicado
        ) {
            var CuerpoMensaje = `<p>Te informamos que se ha aprobado el radicado ${radicado} en el módulo de ingeniería.</p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );
            var descripcion = `Aprobado radicado ${radicado}  -ingeniería.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray, descripcion);

            let tipoNotificacion = "alerta";
            let tituloNotificacion = "Ok ingenieria";
            let mensajeNotificacion = `Se ha aprobado el radicado ${radicado} por ingenieria.`;
            let modulo = "ingenieria";
            let idRegistro = idRadicado;

            vue_global.nueva_notificacion(
                tipoNotificacion,
                tituloNotificacion,
                mensajeNotificacion,
                modulo,
                destinatariosArray,
                idRegistro
            );
        },
        formatearFecha(fecha) {
            const opciones = {
                year: "numeric",
                month: "short",
                day: "numeric",
            };
            return new Date(fecha).toLocaleDateString("en-GB", opciones);
        },

        enviarMailUsuariosCompras(id) {
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("enviarMailUsuariosCompras", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        var destinatarios = respuesta.arrayCorreos;
                        // destinatarios = ["heynerlbr@gmail.com"];
                        var consecutivo = respuesta.consecutivo;
                        var asunto =
                            "SKALA >> Información compras radicado  " +
                            consecutivo +
                            " OK ingeniría ";
                        var CuerpoMensaje = `<p>Te informamos  que el radicado con el consecutivo [${consecutivo}] ha sido marcado como ok ingenieria en el módulo de ingeniería.</p>`;
                        vue_global.enviar_correo_estandar(
                            destinatarios,
                            asunto,
                            CuerpoMensaje
                        );

                        var descripcion = `ok ingenieria radicado ${consecutivo}  -ingeniería.`;
                        vue_global.CrearMensajeSmsGlobal(
                            destinatarios,
                            descripcion
                        );

                        let tipoNotificacion = "alerta";
                        let tituloNotificacion = "Ok ingenieria";
                        let mensajeNotificacion = `Se ha aprobado el radicado ${consecutivo} por ingenieria.`;
                        let modulo = "ingenieria";
                        let idRegistro = id;

                        vue_global.nueva_notificacion(
                            tipoNotificacion,
                            tituloNotificacion,
                            mensajeNotificacion,
                            modulo,
                            destinatarios,
                            idRegistro
                        );
                    }
                },
            ]);
        },

        abrirModalOP(idOP) {
            this.registroOrdenProduccion.idOrdenProduccion = idOP;
            this.registroOrdenProduccion.codigo = "";
            this.registroOrdenProduccion.cantidadEstructuras = "";

            this.MostrarOrdenProduccion(idOP);
            this.ListarArchivosOrdenProduccion();

            $("#modal_orden_produccion").modal("show");
        },

        MostrarOrdenProduccion(idOP) {
            const registro = {
                idOrdenProduccion: idOP,
            };

            vue_global.ajax_peticion("MostrarOrdenProduccion", registro, [
                (respuesta) => {
                    this.registroOrdenProduccion.cantidadEstructuras =
                        respuesta.orden_produccion.cantidad_estructuras;
                    // Convertir el texto separado por comas en un array
                    const valores = respuesta.orden_produccion.orden_produccion
                        ? respuesta.orden_produccion.orden_produccion.split(",")
                        : [""]; // Si texto es vacío, agregar un elemento vacío

                    // Asignar el array resultante a arrayInputs
                    this.arrayInputs = valores;
                },
            ]);
        },

        agregarInput() {
            // Agregar un nuevo elemento vacío al array
            this.arrayInputs.push("");
        },
        EliminarInput(index) {
            // Eliminar el elemento correspondiente al índice
            this.arrayInputs.splice(index, 1);
        },

        GuardarOpItemIngenieria() {
            const ordenproduccion = this.arrayInputs.join(",");
            this.registroOrdenProduccion.codigo = ordenproduccion;

            let op = this.registroOrdenProduccion.codigo;
            let cantidad_estructuras =
                this.registroOrdenProduccion.cantidadEstructuras;

            this.registroOrdenProduccion.codigoRadicado =
                this.registroRadicadoData.codigoRadicado;

            if (op == null || op == undefined || op == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese código OP para continuar",
                    timer: 1500,
                });
                return false;
            }
            if (
                cantidad_estructuras == null ||
                cantidad_estructuras == undefined ||
                cantidad_estructuras == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese cantidad estructuras para continuar",
                    timer: 1500,
                });
                return false;
            }

            vue_global.ajax_peticion(
                "GuardarOpItemIngenieria",
                this.registroOrdenProduccion,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });

                        if (respuesta.Tipo == "success") {
                            $("#modal_orden_produccion").modal("hide");
                            this.$refs.compItemsContratosRadicados.forEach(
                                (comp) => {
                                    comp.ListarDetallesItem();
                                }
                            );
                        }
                    },
                ]
            );
        },

        ListarArchivosOrdenProduccion() {
            let registro = {
                id_orden_produccion:
                    this.registroOrdenProduccion.idOrdenProduccion,
            };

            vue_global.ajax_peticion(
                "ListarArchivosOrdenProduccion",
                registro,
                [
                    (respuesta) => {
                        this.ordenes_produccion_adjuntos =
                            respuesta.ordenes_produccion_adjuntos;
                    },
                ]
            );
        },

        EliminarAdjuntoOrdenProduccion(idAdjunto) {
            const registro = {
                idAdjunto: idAdjunto,
            };

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea eliminar este adjunto?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Eliminar ",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "EliminarAdjuntoOrdenProduccion",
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
                                        this.ListarArchivosOrdenProduccion();
                                    }
                                },
                            ]
                        );
                    }
                });

            // vue_global.ajax_peticion("EliminarAdjuntoOrdenProduccion", registro, [
            //     (respuesta) => {
            //         if (respuesta.Tipo == 'success') {
            //             this.ListarArchivosOrdenProduccion();
            //         }
            //     }
            // ])
        },

        watchOPAdjuntos(eventData) {
            console.error(eventData.mensaje);
        },

        MostrarRevision() {
            const registro = {
                idRadicado: this.registroRadicado.id,
            };

            vue_global.ajax_peticion("MostrarRevision", registro, [
                (respuesta) => {
                    $("#sel_material")
                        .val(respuesta.revision.revision_material)
                        .trigger("change");
                    $("#sel_cristal")
                        .val(respuesta.revision.revision_cristal)
                        .trigger("change");
                    $("#sel_paneles")
                        .val(respuesta.revision.revision_paneles)
                        .trigger("change");
                    $("#sel_accesorios")
                        .val(respuesta.revision.revision_accesorios)
                        .trigger("change");
                    $("#sel_estructura")
                        .val(respuesta.revision.revision_estructura)
                        .trigger("change");
                    $("#sel_detalles")
                        .val(respuesta.revision.revision_detalles)
                        .trigger("change");
                    this.registroRevisionIngenieria.observaciones =
                        respuesta.revision.revision_observaciones;
                },
            ]);
        },

        AbrirModalRevision() {
            this.MostrarRevision();
            if (this.Tipouser == "auxiliaringenieria") {
                $(".accionRevisa").prop("disabled", true);
            }
            $("#modal_revision").modal("show");
        },

        GuardarRevisionIngenieria() {
            this.registroRevisionIngenieria.idRadicado =
                this.registroRadicado.id;

            let material = this.registroRevisionIngenieria.material;
            let cristal = this.registroRevisionIngenieria.cristal;
            let paneles = this.registroRevisionIngenieria.paneles;
            let accesorios = this.registroRevisionIngenieria.accesorios;
            let estructura = this.registroRevisionIngenieria.estructura;
            let detalles = this.registroRevisionIngenieria.detalles;

            if (
                material == 0 ||
                cristal == 0 ||
                paneles == 0 ||
                accesorios == 0 ||
                estructura == 0 ||
                detalles == 0 ||
                material == "" ||
                cristal == "" ||
                paneles == "" ||
                accesorios == "" ||
                estructura == "" ||
                detalles == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Advertencia",
                    text: "Asegurese de llenar todos los campos",
                    timer: 1500,
                });

                return false;
            }

            vue_global.ajax_peticion(
                "GuardarRevisionIngenieria",
                this.registroRevisionIngenieria,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            $("#modal_revision").modal("hide");

                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                            });
                        }
                    },
                ]
            );
        },

        BajarRadicadoPlanta(idRadicado) {
            const registro = {
                idRadicado: idRadicado,
            };

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Alerta",
                    text: "¿Está seguro que desea bajar el radicado a planta?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Bajar ",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "BajarRadicadoPlanta",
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
                                        // this.ListarArchivosOrdenProduccion();
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        // Las filas del tab ya estan en el frontend; al backend solo se mandan
        // los ids para traer lo que no viene en el listado (acabado, dias y
        // descripcion). Mandar las filas completas se pasaba del limite del
        // POST (413) en tabs grandes como Despachos.
        ObtenerIdsExportarIngenieria() {
            const radicados = this.radicadosIngenieria;
            var registro = {
                ids: radicados.map((radicado) => radicado.id),
            };
            vue_global.ajax_peticion("ObtenerIdsExportarIngenieria", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        const extras = respuesta.datosExportar || {};
                        const datosExportar = radicados.map((radicado) => {
                            const extra = extras[radicado.id] || {};
                            return {
                                fecha_radicado: radicado.fechaRadicado,
                                fecha_ok_ingenieria: radicado.fechaOkIngenieria,
                                codigo: radicado.codigo,
                                obra: radicado.obra,
                                valor: radicado.valorRadicado,
                                acabado: extra.acabado || "",
                                dias_ok: extra.dias_ok ?? 0,
                                dias_ingenieria: extra.dias_ingenieria ?? 0,
                                dias_totales: extra.dias_totales ?? 0,
                                linea_trabajo: radicado.descripcionLineaIng || "",
                                responsable: radicado.nombresResponsables,
                                metros: radicado.suma_valor,
                                ciudad: radicado.nomMunicipio,
                                descripcion: extra.descripcion || "",
                            };
                        });
                        this.DescargarExcelIngenieria(datosExportar);
                    }
                },
            ]);
        },
        DescargarExcelIngenieria(datosExportar) {
            const encabezados = [
                "Fecha Radicado",
                "Fecha Ok Ingenieria",
                "Código",
                "Obra",
                "Valor",
                "Acabado",
                "Días Ok",
                "Días Ingeniería",
                "Días Totales",
                "Línea Trabajo",
                "Responsable",
                "Metros",
                "Ciudad",
                "Descripción",
            ];

            if (typeof ExcelJS === "undefined") {
                const script = document.createElement("script");
                script.src =
                    "https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js";
                script.onload = () =>
                    this.DescargarExcelIngenieria(datosExportar);
                document.head.appendChild(script);
                return;
            }

            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Radicados");

            // Establecer columnas en el orden correcto
            worksheet.columns = [
                { header: "Fecha Radicado", key: "fecha_radicado", width: 20 },
                {
                    header: "Fecha Ok Ingenieria",
                    key: "fecha_ok_ingenieria",
                    width: 22,
                },
                { header: "Código", key: "codigo", width: 20 },
                { header: "Obra", key: "obra", width: 25 },
                {
                    header: "Valor",
                    key: "valor",
                    width: 16,
                    style: {
                        numFmt: '"$"#,##0.00',
                        alignment: { horizontal: "right" },
                    },
                },
                { header: "Acabado", key: "acabado", width: 18 },
                { header: "Días Ok", key: "dias_ok", width: 12 },
                {
                    header: "Días Ingeniería",
                    key: "dias_ingenieria",
                    width: 18,
                },
                { header: "Días Totales", key: "dias_totales", width: 16 },
                { header: "Línea Trabajo", key: "linea_trabajo", width: 18 },
                { header: "Responsable", key: "responsable", width: 20 },
                {
                    header: "Metros",
                    key: "metros",
                    width: 14,
                    style: {
                        numFmt: "#,##0.00",
                        alignment: { horizontal: "right" },
                    },
                },
                { header: "Ciudad", key: "ciudad", width: 18 },
                { header: "Descripción", key: "descripcion", width: 25 },
            ];

            let totalMetros = 0;
            let totalValor = 0;

            // Agregar filas de datos
            datosExportar.forEach((registro) => {
                worksheet.addRow({
                    fecha_radicado: registro.fecha_radicado,
                    fecha_ok_ingenieria: registro.fecha_ok_ingenieria,
                    codigo: registro.codigo,
                    obra: registro.obra,
                    valor: parseFloat(registro.valor || 0),
                    acabado: registro.acabado,
                    dias_ok: registro.dias_ok,
                    dias_ingenieria: registro.dias_ingenieria,
                    dias_totales: registro.dias_totales,
                    linea_trabajo: registro.linea_trabajo,
                    responsable: registro.responsable,
                    metros: parseFloat(registro.metros || 0),
                    ciudad: registro.ciudad,
                    descripcion: registro.descripcion,
                });

                totalMetros += parseFloat(registro.metros || 0);
                totalValor += parseFloat(registro.valor || 0);
            });

            // Ajustar el ancho al contenido sin bajar del ancho inicial del encabezado
            const minColumnWidths = worksheet.columns.map(
                (column) => column.width || 10
            );

            worksheet.columns.forEach((column, index) => {
                let maxLength = String(column.header || "").length;

                column.eachCell({ includeEmpty: true }, (cell) => {
                    const cellValue =
                        cell.value === null || cell.value === undefined
                            ? ""
                            : String(cell.value);
                    maxLength = Math.max(maxLength, cellValue.length);
                });

                column.width = Math.max(minColumnWidths[index], maxLength + 2);
            });

            // Estilo de encabezado
            const headerRow = worksheet.getRow(1);
            headerRow.eachCell((cell) => {
                cell.font = { bold: true };
                cell.alignment = { horizontal: "center", vertical: "middle" };
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                };
                cell.border = {
                    top: { style: "thin" },
                    left: { style: "thin" },
                    bottom: { style: "thin" },
                    right: { style: "thin" },
                };
            });

            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/octet-stream",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = "Radicados-Ingenieria.xlsx";
                link.click();
            });
        },
        // DescargarExcelIngenieria(datosExportar) {
        //     const encabezados = [
        //         "Fecha Radicado",
        //         "Fecha Ok Ingenieria",
        //         "Código",
        //         "Obra",
        //         "Valor",
        //         "Acabado",
        //         "Días Ok",
        //         "Días Ingeniería",
        //         "Días Totales",
        //         "Línea Trabajo",
        //         "Responsable",
        //         "Metros",
        //         "Ciudad",
        //     ];

        //     if (typeof ExcelJS === "undefined") {
        //         const script = document.createElement("script");
        //         script.src =
        //             "https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js";
        //         script.onload = () =>
        //             this.DescargarExcelIngenieria(datosExportar);
        //         document.head.appendChild(script);
        //         return;
        //     }

        //     const workbook = new ExcelJS.Workbook();
        //     const worksheet = workbook.addWorksheet("Radicados");

        //     // Establecer columnas con alineación y formato
        //     worksheet.columns = [
        //         { header: "Código", key: "codigo", width: 20 },
        //         { header: "Fecha Radicado", key: "fecha_radicado", width: 20 },
        //         { header: "Obra", key: "obra", width: 20 },
        //         {
        //             header: "Fecha Ok Ingenieria",
        //             key: "fecha_ok_ingenieria",
        //             width: 22,
        //         },
        //         { header: "Acabado", key: "acabado", width: 18 },
        //         { header: "Días Ok", key: "dias_ok", width: 12 },
        //         {
        //             header: "Días Ingeniería",
        //             key: "dias_ingenieria",
        //             width: 18,
        //         },
        //         { header: "Días Totales", key: "dias_totales", width: 16 },
        //         { header: "Responsable", key: "responsable", width: 20 },
        //         { header: "Línea Trabajo", key: "linea_trabajo", width: 18 },
        //         { header: "Ciudad", key: "ciudad", width: 18 },
        //         {
        //             header: "Metros",
        //             key: "metros",
        //             width: 14,
        //             style: {
        //                 numFmt: "#,##0.00",
        //                 alignment: { horizontal: "right" },
        //             },
        //         },
        //         {
        //             header: "Valor",
        //             key: "valor",
        //             width: 16,
        //             style: {
        //                 numFmt: '"$"#,##0.00',
        //                 alignment: { horizontal: "right" },
        //             },
        //         },
        //     ];

        //     let totalMetros = 0;
        //     let totalValor = 0;

        //     // Agregar filas de datos
        //     datosExportar.forEach((registro) => {
        //         worksheet.addRow({
        //             codigo: registro.codigo,
        //             fecha_radicado:registro.fecha_radicado,
        //             obra: registro.obra,
        //             fecha_ok_ingenieria:registro.fecha_ok_ingenieria,
        //             acabado: registro.acabado,
        //             dias_ok: registro.dias_ok,
        //             dias_ingenieria: registro.dias_ingenieria,
        //             dias_totales: registro.dias_totales,
        //             responsable: registro.responsable,
        //             linea_trabajo: registro.linea_trabajo,
        //             ciudad: registro.ciudad,
        //             metros: parseFloat(registro.metros || 0),
        //             valor: parseFloat(registro.valor || 0),
        //         });

        //         totalMetros += parseFloat(registro.metros || 0);
        //         totalValor += parseFloat(registro.valor || 0);
        //     });

        //     // Fila de totales
        //     const totalRow = worksheet.addRow({
        //         codigo: "",
        //         fecha_radicado: "",
        //         obra: "",
        //         fecha_ok_ingenieria: "",
        //         acabado: "",
        //         dias_ok: "",
        //         dias_ingenieria: "",
        //         dias_totales: "",
        //         responsable: "",
        //         linea_trabajo: "",
        //         ciudad: "TOTALES",
        //         metros: totalMetros,
        //         valor: totalValor,
        //     });

        //     // Estilo de fila total
        //     totalRow.eachCell((cell) => {
        //         cell.font = { bold: true };
        //         cell.alignment = { horizontal: "center", vertical: "middle" };
        //         cell.fill = {
        //             type: "pattern",
        //             pattern: "solid",
        //             fgColor: { argb: "FFDDDDDD" }, // gris claro diferente al encabezado
        //         };
        //         cell.border = {
        //             top: { style: "thin" },
        //             left: { style: "thin" },
        //             bottom: { style: "thin" },
        //             right: { style: "thin" },
        //         };
        //     });

        //     // Aplicar estilo a la fila total
        //     // Aplicar estilo a la fila total desde Código hasta Valor (todas las columnas)
        //     totalRow.eachCell((cell, colNumber) => {
        //         const columnKey = worksheet.columns[colNumber - 1]?.key;
        //         const alignRight =
        //             columnKey === "metros" || columnKey === "valor";

        //         cell.font = { bold: true };
        //         cell.alignment = {
        //             horizontal: alignRight ? "right" : "center",
        //             vertical: "middle",
        //         };
        //         cell.fill = {
        //             type: "pattern",
        //             pattern: "solid",
        //             fgColor: { argb: "FFDDDDDD" }, // mismo gris del encabezado
        //         };
        //         cell.border = {
        //             top: { style: "thin" },
        //             left: { style: "thin" },
        //             bottom: { style: "thin" },
        //             right: { style: "thin" },
        //         };
        //     });

        //     // Estilos del encabezado
        //     const headerRow = worksheet.getRow(1);
        //     headerRow.eachCell((cell) => {
        //         cell.font = { bold: true };
        //         cell.alignment = { horizontal: "center", vertical: "middle" };
        //         cell.fill = {
        //             type: "pattern",
        //             pattern: "solid",
        //             fgColor: { argb: "FFDDDDDD" },
        //         };
        //         cell.border = {
        //             top: { style: "thin" },
        //             left: { style: "thin" },
        //             bottom: { style: "thin" },
        //             right: { style: "thin" },
        //         };
        //     });

        //     workbook.xlsx.writeBuffer().then((buffer) => {
        //         const blob = new Blob([buffer], {
        //             type: "application/octet-stream",
        //         });
        //         const link = document.createElement("a");
        //         link.href = URL.createObjectURL(blob);
        //         link.download = "Radicados-Ingenieria.xlsx";
        //         link.click();
        //     });
        // },
        ActualizarRadicadoCompras(idRadicado) {
            var registro = {
                id: idRadicado,
            };
            vue_global.ajax_peticion("ActualizarRadicadoCompras", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        let consecutivoRadicado = respuesta.consecutivoRadicado;
                        var correosResponsables = respuesta.correosResponsables;
                        var asunto = respuesta.asunto;
                        var cuerpoHmtl = respuesta.cuerpoHmtl;
                        vue_global.enviar_correo_estandar(
                            correosResponsables,
                            asunto,
                            cuerpoHmtl
                        );

                        var descripcion = `${asunto}  -ingeniería.`;
                        vue_global.CrearMensajeSmsGlobal(
                            correosResponsables,
                            descripcion
                        );

                        let tipoNotificacion = "alerta";
                        let tituloNotificacion = "Nuevo radicado - compras";
                        let mensajeNotificacion = `Se ha creado un nuevo radicado ${consecutivoRadicado} para compras.`;
                        let modulo = "ingenieria";
                        let idRegistro = idRadicado;

                        vue_global.nueva_notificacion(
                            tipoNotificacion,
                            tituloNotificacion,
                            mensajeNotificacion,
                            modulo,
                            correosResponsables,
                            idRegistro
                        );
                    }
                },
            ]);
        },

        ListarTotalItems() {
            let totalesItems = [];
            this.totalesItems = [];

            this.$refs.compItemsContratosRadicados.forEach((comp) => {
                setTimeout(() => {
                    const totalesItem = comp.ObtenerTotalesItem();
                    totalesItems.push(totalesItem);
                }, 1500);
            });

            this.totalesItems = totalesItems;
        },

        CalcularTotalEstructuras() {
            let cantidadTotal = 0;

            this.totalesItems.forEach((item) => {
                cantidadTotal += Number(item.cantidadTotalItem);
            });

            return "( " + cantidadTotal + " )";
        },

        TraerInformacionFactura(idContrato) {
            const registro = {
                idContrato: idContrato,
            };

            vue_global.ajax_peticion("TraerInformacionFactura", registro, [
                (respuesta) => {
                    for (var key in respuesta.informacionFactura) {
                        if (this.informacionFactura.hasOwnProperty(key)) {
                            this.informacionFactura[key] =
                                respuesta.informacionFactura[key];
                        }
                    }
                },
            ]);
        },

        NavegarOrdenesProduccion(tab) {
            switch (tab) {
                case "items":
                    this.vistaOps = false;
                    $("#items_radicado").css("display", "");
                    $("#ops_radicado").css("display", "none");
                    break;
                case "ops":
                    this.vistaOps = true;
                    $("#items_radicado").css("display", "none");
                    $("#ops_radicado").css("display", "");
                    break;
            }
        },
        CerrarModalNuevosAdjuntos() {
            if (this.listaAdjuntosNuevos.length == 0) {
                return $("#modal_nuevo_archivo").modal("hide");
            }
            let registro = {
                adjuntos: this.listaAdjuntosNuevos,
            };
            vue_global.ajax_peticion("EliminarAdjuntosNuevos", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.listaAdjuntosNuevos = [];
                        $("#modal_nuevo_archivo").modal("hide");
                    }
                },
            ]);
        },
        EliminarAdjuntoNuevo(id_adjunto) {
            let registro = {
                id_adjunto: id_adjunto,
            };
            vue_global.ajax_peticion("EliminarAdjuntoNuevo", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.listaAdjuntosNuevos =
                            this.listaAdjuntosNuevos.filter(
                                (item) => item.id != id_adjunto
                            );
                    }
                },
            ]);
        },
        ValidarListadoVidrio() {
            if (
                this.listadoVidrio.length > 0 &&
                this.listadoVidrioNuevo.length > 0
            ) {
                this.iniciarTabla("tabla-listado-actual");
                this.iniciarTabla("tabla-listado-nuevo");
                $("#modal_listado_vidrio").modal("show");
            } else {
                // this.GuardarAdjuntosNuevos();
                this.AgregarListadoVidrio(false);
            }
        },
        ReemplazarListadoVidrio() {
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
                    text: "¿Está seguro que desea reemplazar el listado actual de vidrio?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, reemplazar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_radicado: this.registroRadicadoData.idRadicado,
                            listado_vidrio: this.listadoVidrioNuevo,
                        };
                        vue_global.ajax_peticion(
                            "ReemplazarListadoVidrio",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        $("#modal_listado_vidrio").modal(
                                            "hide"
                                        );
                                        this.GuardarAdjuntosNuevos();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        AgregarListadoVidrio(confirmacion) {
            const ejecutarPeticion = () => {
                let registro = {
                    id_radicado: this.registroRadicadoData.idRadicado,
                    listado_vidrio: this.listadoVidrioNuevo,
                };

                vue_global.ajax_peticion("AgregarListadoVidrio", registro, [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            $("#modal_listado_vidrio").modal("hide");
                            this.GuardarAdjuntosNuevos();
                        }
                    },
                ]);
            };

            if (confirmacion == true) {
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
                        text: "¿Está seguro que desea agregar los nuevos registros al listado actual?",
                        icon: "warning",
                        showCancelButton: true,
                        showCloseButton: true,
                        cancelButtonText: "No, cancelar",
                        confirmButtonText: "Sí, agregar",
                        reverseButtons: true,
                    })
                    .then((result) => {
                        if (result.isConfirmed) {
                            ejecutarPeticion();
                        }
                    });
            } else {
                ejecutarPeticion();
            }
        },
        GuardarAdjuntosNuevos() {
            if (this.listaAdjuntosNuevos.length == 0) {
                return $("#modal_nuevo_archivo").modal("hide");
            }
            let tipo_documento = this.registroAdjuntoIngenieria.tipo_documento;
            if (
                tipo_documento == 5 ||
                tipo_documento == 6 ||
                tipo_documento == 7 ||
                tipo_documento == 8
            ) {
                vue_global.ajax_peticion("TraerEmailsRolCompras", null, [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            let destinatariosArray =
                                respuesta.destinatariosArray;
                            let asunto = "Actualización en Consolidados";
                            let nombre_consolidado = "";
                            let codigoRadicado =
                                this.registroRadicadoData.codigoRadicado;
                            switch (tipo_documento) {
                                case 5:
                                    //accesorias
                                    nombre_consolidado = "Accesorios";
                                    break;
                                case 6:
                                    //aluminio
                                    nombre_consolidado = "Aluminio";
                                    break;
                                case 7:
                                    //Cristal
                                    nombre_consolidado = "Cristal";
                                    break;
                                case 8:
                                    //Paneles
                                    nombre_consolidado = "Paneles";
                                    break;
                            }
                            var CuerpoMensaje = `<p>Le informamos que se ha actualizado el consolidado de <strong>${nombre_consolidado}</strong> correspondiente al radicado con código <strong>${codigoRadicado}</strong>.</p>`;
                            vue_global.enviar_correo_estandar(
                                destinatariosArray,
                                asunto,
                                CuerpoMensaje
                            );

                            var descripcion = `Actualizado consolidado, radicado ${codigoRadicado}  -ingeniería.`;
                            vue_global.CrearMensajeSmsGlobal(
                                destinatariosArray,
                                descripcion
                            );

                            let tipoNotificacion = "alerta";
                            let tituloNotificacion =
                                "Actualización consolidado";
                            let mensajeNotificacion = `Se ha actualizado el consolidado de ${nombre_consolidado} correspondiente al radicado ${codigoRadicado}.`;
                            let modulo = "ingenieria";
                            let idRegistro =
                                this.registroRadicadoData.idRadicado;

                            vue_global.nueva_notificacion(
                                tipoNotificacion,
                                tituloNotificacion,
                                mensajeNotificacion,
                                modulo,
                                destinatariosArray,
                                idRegistro
                            );

                            this.filtrarAdjunto(tipo_documento);
                            this.listaAdjuntosNuevos = [];
                            $("#modal_nuevo_archivo").modal("hide");
                            Swal.fire({
                                icon: "success",
                                title: "Éxito",
                                text: "Se guardo el registro correctamente",
                                timer: 1500,
                            });
                        }
                    },
                ]);
            } else {
                this.filtrarAdjunto(tipo_documento);
                this.listaAdjuntosNuevos = [];
                $("#modal_nuevo_archivo").modal("hide");
                Swal.fire({
                    icon: "success",
                    title: "Éxito",
                    text: "Se guardo el registro correctamente",
                    timer: 1500,
                });
            }
        },

        convertirFecha(fecha) {
            // Verifica si fecha es null o undefined
            if (fecha == null || fecha === undefined) {
                return "";
            }

            // Extrae solo la parte de la fecha si hay un componente de tiempo
            var fechaSinTiempo = fecha.split(" ")[0];

            var meses = {
                "01": "Ene",
                "02": "Feb",
                "03": "Mar",
                "04": "Abr",
                "05": "May",
                "06": "Jun",
                "07": "Jul",
                "08": "Ago",
                "09": "Sep",
                10: "Oct",
                11: "Nov",
                12: "Dic",
            };

            var partes = fechaSinTiempo.split("-");
            var anio = partes[0];
            var mes = meses[partes[1]];
            var dia = partes[2];

            return dia + " " + mes + ", " + anio;
        },
        // Trae unicamente los radicados del tab que se esta viendo. En la
        // primera carga EstadoLista va vacio y el backend decide el tab por
        // defecto segun el rol, por eso se sincroniza con lo que responde.
        ListarRadicadosIngenieria() {
            var registro = { estado: this.EstadoLista };
            vue_global.ajax_peticion("ListarRadicadosIngenieria", registro, [
                (respuesta) => {
                    this.radicadosIngenieria = respuesta.radicadosIngenieria;
                    this.radicadosIngenieriaOld = respuesta.radicadosIngenieria;
                    this.radicadosIngenieriaEstadoOld =
                        respuesta.radicadosIngenieria;
                    this.EstadoLista = respuesta.estadoLista;
                    this.usuarios = respuesta.usuariosProgramacion;
                    this.idUser = respuesta.idUser;
                    this.Tipouser = respuesta.Tipouser;
                    this.contadorPendiente = respuesta.contadorPendiente;
                    this.usuariosIngenieria = respuesta.usuariosIngenieria;
                    this.idUsuarioBD = respuesta.idUsuario;

                    this.contadores.suma_valor = respuesta.suma_valor;
                    this.contadores.suma_area = respuesta.suma_area;
                    this.contadores.suma_programados =
                        respuesta.totalProgramados;
                    this.contadores.suma_pendientes = respuesta.totalPendientes;
                    this.contadores.suma_mensual = respuesta.totalMensual;
                    this.contadores.m2_pendientes = respuesta.areaPendientes;
                    this.contadores.valor_pendientes = respuesta.valorPendientes;
                    this.contadores.m2_programados = respuesta.areaProgramados;
                    this.contadores.valor_programados = respuesta.valorProgramados;

                    // En nextTick: al conocerse el rol Vue rehace la barra de
                    // tabs (los v-if de cada uno) y, como los <li> no tienen key,
                    // reutiliza nodos y se llevaria por delante las clases que
                    // marcan el tab activo si se aplicaran antes.
                    this.$nextTick(() => {
                        this.ResaltarTabEstado(this.EstadoLista);
                    });
                    $("#txt_busqueda_datatable").val("");
                    vue_global.ajax_datatable_peticion("table_ingenierias");
                    this.AbrirRadicadoDeLaUrl();
                },
            ]);
        },
        // Enlace del correo de suspension: /ingenierias?id=123. Se entra por el
        // tab de Suspendidos, no por el que tocaria por rol.
        VerificarRuta() {
            var params = new URLSearchParams(window.location.search);
            var id = params.get("id");
            if (!id || !/^\d+$/.test(id)) {
                return false;
            }
            // Se limpia la url para que al recargar no vuelva a abrirse.
            history.replaceState(null, "", window.location.pathname);
            this.idRadicadoUrl = id;
            this.EstadoLista = 10;
        },
        // Abre el radicado que venia en la url, pero solo si sigue suspendido:
        // si ya lo resolvieron no esta en el listado y el usuario se queda en el
        // de suspendidos.
        AbrirRadicadoDeLaUrl() {
            if (!this.idRadicadoUrl) {
                return false;
            }
            var id = this.idRadicadoUrl;
            this.idRadicadoUrl = "";
            var radicado = this.radicadosIngenieria.find(
                (item) => item.id == id
            );
            if (!radicado) {
                return false;
            }
            this.MostrarRadicacion(radicado.id, "ver");
        },
        // Mueve el resaltado del tab al estado que se esta listando, para que
        // lo que se ve marcado y lo que trae el backend no se desfasen.
        ResaltarTabEstado(estado) {
            var tabs = {
                todos: "#todos",
                1: "#pendientes_a",
                2: "#All",
                7: "#home2",
                10: "#suspendidos_a",
                8: "#home3",
                4: "#Delivered",
                9: "#planta",
                11: "#despachados_a",
                6: "#no_aprobados_a",
            };
            if (!tabs[estado]) {
                return false;
            }
            for (var clave in tabs) {
                $(tabs[clave]).removeClass("active show");
            }
            $(tabs[estado]).addClass("active show");
        },
        FiltrarRadicadosIngenieriaPorEstado(estado) {
            this.EstadoLista = estado;
            this.fechas = "";
            this.ListarRadicadosIngenieria();
        },
        FormatearNumeros(number) {
            if (number > 999999.99) {
                // Dividir el número por 1 millón
                var millions = number / 1000000;
                // Convertir el número a string y aplicar separadores manualmente
                var formattedNumber = millions
                    .toFixed(0)
                    .replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                // Devolver el número formateado con el sufijo "M"
                return `${formattedNumber} M`;
            } else {
                return vue_global.formatear_numeros(number);
            }
        },
        FiltrarRadicadosPorFecha() {
            let rangoFechas = this.ConvertirFecha(this.fechas);
            if (rangoFechas.fechaInicio == "" && rangoFechas.fechaFin == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione rango de fecha",
                });
                return false;
            }
            if (rangoFechas.fechaFin == "") {
                rangoFechas.fechaFin = rangoFechas.fechaInicio;
            }
            this.radicadosIngenieria = this.radicadosIngenieriaEstadoOld.filter(
                (item) =>
                    item.fechaOkIngenieria >= rangoFechas.fechaInicio &&
                    item.fechaOkIngenieria <= rangoFechas.fechaFin
            );
            vue_global.ajax_datatable_peticion("table_ingenierias");
        },
        ConvertirFecha(fechaRango) {
            if (
                fechaRango == null ||
                fechaRango == undefined ||
                fechaRango == ""
            ) {
                return { fechaInicio: "", fechaFin: "" };
            }
            let fechas = fechaRango.split(" to ");

            let rangoFechas = {
                fechaInicio: "",
                fechaFin: "",
            };

            fechas.forEach((fecha, index) => {
                let meses = {
                    Jan: "01",
                    Feb: "02",
                    Mar: "03",
                    Apr: "04",
                    May: "05",
                    Jun: "06",
                    Jul: "07",
                    Aug: "08",
                    Sep: "09",
                    Oct: "10",
                    Nov: "11",
                    Dec: "12",
                };

                let partes = fecha.split(" ");
                let dia = partes[0].padStart(2, "0");
                let mes = meses[partes[1].replace(",", "")];
                let año = partes[2];

                if (index == 0) {
                    rangoFechas.fechaInicio = `${año}-${mes}-${dia}`;
                } else {
                    rangoFechas.fechaFin = `${año}-${mes}-${dia}`;
                }
            });

            return rangoFechas;
        },

        guardarRegistroPintura() {
            let registro = {
                idRadicado: this.registroRadicadoData.idRadicado,
                cantidadBarras: this.registroPintura.cantidadBarras,
            };

            vue_global.ajax_peticion("guardarRegistroPintura", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.registroPintura.estadoModificar = false;
                    }
                },
            ]);
        },

        AbrirModalParticipantes() {
            $("#modal-participantes").modal("show");
        },

        EliminarParticipante(id) {
            let registro = {
                id: id,
            };

            vue_global.ajax_peticion(
                "EliminarParticipanteIngenieria",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            $("#modal-participantes").modal("hide");
                            this.arrayResponsables = [];
                            this.arrayResponsables =
                                respuesta.ingenierias_responsables;
                        }
                    },
                ]
            );
        },

        AgregarParticipanteIngenieria() {
            const idUsuario = $("#usuario-ingenieria-participante").val();

            const registro = {
                idRadicado: this.registroRadicadoData.idRadicado,
                idUsuario: idUsuario,
            };

            vue_global.ajax_peticion(
                "AgregarParticipanteIngenieria",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            $("#modal-participantes").modal("hide");
                            this.arrayResponsables = [];
                            this.arrayResponsables =
                                respuesta.ingenierias_responsables;
                        }
                    },
                ]
            );
        },
    },
    created() {
        // this.listarRadicadosPendientes();
        this.VerificarRuta();
        this.ListarRadicadosIngenieria();
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");

        localStorage.setItem("modulo", "ingenieria");
        $("#sel_edit_responsable_multi").select2({
            dropdownParent: $("#myModal"),
        });
        $(".select2Revisa2").select2({
            dropdownParent: $("#ModalResponsableRevisar"),
        });
        $(".select2Revisa").select2({
            dropdownParent: $("#modal_revision"),
        });

        $(".select2Participantes").select2({
            dropdownParent: $("#modal-participantes"),
        });

        $(".select2Responsables").select2({
            dropdownParent: $("#modal_suspender_radicado"),
        });

        $(".dropify").dropify({
            messages: {
                default: "Subir Archivo",
                replace: "Subir Archivo",
                remove: "Eliminar",
                error: "Ups, ocurrió un error.",
            },
        });
        this.$nextTick(() => {
            if (window.localStorage.getItem("idCompartido") !== null) {
                var id = window.localStorage.getItem("idCompartido");
                var accion = "ver";
                console.log("soy este id" + id);

                this.MostrarRadicacion(id, accion);

                setTimeout(() => {
                    window.localStorage.removeItem("idCompartido");
                }, 100);
            }
        });
    },
});
