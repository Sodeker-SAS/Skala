var vue_radicacion = new Vue({
    el: "#app",
    data: {
        //Objeto agregado por error de "extension"
        arrayids: [],
        item: {},
        saldosM2: [],
        radicaciones: [],
        radicacionesold: [],
        lineas: [],
        usuarios: [],
        asesores: [],
        contratos: [],
        clientes: [],
        contrato: [],
        adjuntosClientesContrato: [],
        adjuntosContrato: [],
        adjuntos: [],
        adjuntosRadicado: [],
        itemsContratos: [],
        itemsContratosRadicados: [],
        accesoriosRadicados: [],
        perfilesRadicados: [],
        VidriosPanelesRadicados: [],
        vidriosSAP: [],
        seguimientos: [],
        adjuntosRadicadosAlistamiento: [],
        adjuntosRadicacionSuministros: [],
        confirmaciones: [],
        perfiles: [],
        listarAdjuntosIngenierias: [],
        accesorios: [],
        acabados: [],
        tiposRadicados: [],
        lineasIngenieria: [],
        accesorios_adjuntos: [],
        perfiles_adjuntos: [],
        vidrios_adjuntos: [],
        paneles_adjuntos: [],
        referencia_paneles_DB: [],
        registro: {},
        idUsuario: "",
        botonMostrarSeguimiento: "",
        TipoUser: "",
        registroRadicado: {
            id: "",
            idCliente: "",
            idContrato: "",
            idAsesor: "",
            idMedido: "",
            idLinea: "",
            idTipo: "",
            idLineaIng: "",
            idUsuarioCrea: "",
            fechaCrea: "",
            valorRadicado: "",
            totalPlanos: "",
            observaciones: "",
            tipo: "",
            valorRadicadoxM2: "",
            valorRadicadoxCantidad: "",
            valorRadicadoTotal: "",
            //Informacion orden reposicion
            radicadoMaterial: "",
            op: "",
            pedidoVidrio: "",
            descripcionOcurrido: "",
            responsable: "",
            cargo: "",
            quienReporta: "",
        },
        //Informacion del radicado, detallada con sus descripciones (Parte visual)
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
            estado: "",
            idRadicado: "",
            idLinea: "",
            idTipo: "",
            idLineaIng: "",
            valorRadicadoxM2: "",
            valorRadicadoxCantidad: "",
            valorRadicadoTotal: "",
            //Informacion orden reposicion
            radicadoMaterial: "",
            op: "",
            pedidoVidrio: "",
            descripcionOcurrido: "",
            responsable: "",
            cargo: "",
            quienReporta: "",
        },
        // ---------
        registroSeguimiento: {
            idRadicado: "",
            descripcion: "",
            tipoSeguimiento: "",
            idResponsable: "",
        },
        registroAccesorio: {
            referencia: "",
            fechaCrea: "",
            descripcion: "",
            cantidad: "",
            observaciones: "",
            idRadicacion: "",
            totalPlanos: "",
        },
        registroPerfil: {
            referencia: "",
            fechaCrea: "",
            descripcion: "",
            acabado: "",
            longitud: "",
            cantidad: "",
            planos: "",
            observaciones: "",
            idRadicacion: "",
        },
        registroVidrio: {
            // codigo: "",
            // idReferencia: "",
            referencia: "",
            fechaCrea: "",
            tratamiento: "",
            descripcion: "",
            cantidad: "",
            ancho: "",
            alto: "",
            tipoBordes: "",
            planos: "",
            per: "",
            boq: "",
            observaciones: "",
            idRadicacion: "",
        },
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
        informacionFactura: {
            porcentaje_iva_sobre_utilidad: "",
            porcentaje_utilidad: "",
            porcentaje_imprevistos: "",
            porcentaje_administracion: "",
            porcentaje_descuento: "",
        },
        botonMostrar: "",
        cargandoLista: "",
        botonMostrarObra: "",
        //agregar items
        radicados_items_seleccionados: [],
        botonMostrarAccesorio: "",
        botonMostrarPerfil: "",
        botonMostrarVidrio: "",
        tipo: "",
        MostrarAlistamiento: false,
        // Bandera para saber si esta en Ver o en Editar
        // Se utiliza en el componente de items
        bandera: "",
        autoCompleteJS: null,
        //Habilitar o deshabilitar check "Seleccionar Todos" Items contratos
        isDisabled: false,
        registroFiltro: {
            fechaInicio: "",
            fechaFin: "",
            estado: "",
            tipo: "",
        },
        seleccionadoEstado: "",
        seleccionadoTipo: "",
        show_metros: "",
        show_valor: "",
        show_cantidad: "",
        nombreTab: "",
        accionMostrarAccesorio: true,
        accionMostrarPerfiles: true,
        accionMostrarVidrios: true,
        accionMostrarPaneles: true,
        BtnMostrarOrdenCarpeta: false,
        BtnMostrarRemisionCarpeta: false,
        idOrdenCarpeta: "",
        moduloActivo: "todos",
    },
    methods: {
        guardarIdsParaExportar() {
            var registro = {
                ids: JSON.stringify(this.arrayids),
            };
            vue_global.ajax_peticion("guardarIdsParaExportarOps", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        window.open("/radicacionesOpsExport", "_blank");
                    }
                },
            ]);
        },
        obtenerRegistrosPorModuloFiltro(modulo) {
            if ($.fn.dataTable.isDataTable("#table_radicaciones")) {
                var table = $("#table_radicaciones").DataTable();
                table.destroy();
            }
            this.moduloActivo = modulo;
            this.radicaciones = [];
            this.radicacionesold = [];
            this.show_cantidad = "";
            this.show_metros = "";
            this.show_valor = "";
            var registro = {
                modulo: modulo,
            };
            vue_global.ajax_peticion(
                "obtenerRegistrosPorModuloFiltro",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.idUsuario = respuesta.idUsuario;
                            this.radicaciones = respuesta.radicaciones;
                            this.radicacionesold = respuesta.radicaciones;
                            // this.TipoUser = respuesta.TipoUser;
                            this.show_metros = respuesta.sumaArea;
                            this.show_valor = respuesta.sumaMetros;
                            this.show_cantidad = respuesta.contadorRegistros;
                            vue_global.ajax_datatable_peticion(
                                "table_radicaciones"
                            );
                            if (
                                this.radicaciones.length > 0 ||
                                this.radicaciones.length == 0
                            ) {
                                $("#layout-wrapper").css("display", "");
                                $("#cargando-skala").css("display", "none");
                            }
                            this.$nextTick(() => {
                                let ids = this.radicaciones.map(
                                    (objeto) => objeto.id
                                );
                                this.arrayids = ids;
                                $("#text_rango_fechas").val("");
                                $("#sel_tipo_filtro")
                                    .val("todos")
                                    .trigger("change");
                                $("#sel_estado_filtro")
                                    .val("todos")
                                    .trigger("change");
                                $("#txt_codigo_radicado").val("");
                            });
                        }
                    },
                ]
            );
            this.scrollToTop();
        },
        scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: "smooth",
            });
        },
        showLoading() {
            Swal.fire({
                title: "Cargando",
                text: "Por favor, espere...",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });
        },
        hideLoading() {
            Swal.close();
        },
        obtenerFiltrosMultiples() {
            // alert("llega");
            var rango = $("#text_rango_fechas").val();
            let tipo = $("#sel_tipo_filtro").val();
            let estado = $("#sel_estado_filtro").val();
            let consecutivo = $("#txt_codigo_radicado").val();
            if (rango != "") {
                const fechasSeparadas = rango.split(" to ");
                if (fechasSeparadas.length == 1) {
                    fechasSeparadas[1] = fechasSeparadas[0];
                }

                // Convertir las fechas al formato Y-m-d
                const fechaInicio = new Date(fechasSeparadas[0]);
                const fechaFin = new Date(fechasSeparadas[1]);
                const formatoFecha = {
                    year: "numeric",
                    month: "2-digit",
                    day: "2-digit",
                };
                const fechaInicioFormateada = fechaInicio
                    .toLocaleDateString("en-US", formatoFecha)
                    .replace(/\//g, "-");
                const fechaFinFormateada = fechaFin
                    .toLocaleDateString("en-US", formatoFecha)
                    .replace(/\//g, "-");
                var reordenarFechaInicio = fechaInicioFormateada.split("-");
                var inicio =
                    reordenarFechaInicio[2] +
                    "-" +
                    reordenarFechaInicio[0] +
                    "-" +
                    reordenarFechaInicio[1];
                var reordenarFechaFin = fechaFinFormateada.split("-");
                var fin =
                    reordenarFechaFin[2] +
                    "-" +
                    reordenarFechaFin[0] +
                    "-" +
                    reordenarFechaFin[1];
                this.registroFiltro.fechaInicio = inicio;
                this.registroFiltro.fechaFin = fin;
            } else {
                this.registroFiltro.fechaInicio = "";
                this.registroFiltro.fechaFin = "";
            }
            let registro = {
                fechaInicio: this.registroFiltro.fechaInicio,
                fechaFin: this.registroFiltro.fechaFin,
                tipo: tipo,
                estado: estado,
                consecutivo: consecutivo,
            };

            this.showLoading();
            // return false;
            vue_global.ajax_peticion(
                "obtenerFiltrosMultiples_produccion",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.idUsuario = respuesta.idUsuario;
                            this.radicaciones = respuesta.radicaciones;
                            this.radicacionesold = respuesta.radicaciones;
                            this.TipoUser = respuesta.TipoUser;
                            this.show_metros = respuesta.sumaArea;
                            this.show_valor = respuesta.sumaMetros;
                            this.show_cantidad = respuesta.contadorRegistros;
                            vue_global.ajax_datatable_peticion(
                                "table_radicaciones"
                            );
                            this.$nextTick(() => {
                                let ids = Array.isArray(this.radicaciones)
                                    ? this.radicaciones.map(
                                          (objeto) => objeto.id
                                      )
                                    : [];
                                this.arrayids = ids;
                                this.hideLoading();
                            });

                            // if (
                            //     this.radicaciones.length > 0 ||
                            //     this.radicaciones.length == 0
                            // ) {
                            //     $("#layout-wrapper").css("display", "");
                            //     $("#cargando-skala").css("display", "none");
                            // }
                        }
                    },
                ]
            );
        },
        filtrarRangoFechaRadicadoProduccion() {
            var rango = $("#text_rango_fechas").val();
            if (rango == null || rango == undefined || rango == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione rango de fecha para continuar",
                });
                return false;
            }
            // Separar las dos fechas
            const fechasSeparadas = rango.split(" to ");
            if (fechasSeparadas.length == 1) {
                fechasSeparadas[1] = fechasSeparadas[0];
            }

            // Convertir las fechas al formato Y-m-d
            const fechaInicio = new Date(fechasSeparadas[0]);
            const fechaFin = new Date(fechasSeparadas[1]);
            const formatoFecha = {
                year: "numeric",
                month: "2-digit",
                day: "2-digit",
            };
            const fechaInicioFormateada = fechaInicio
                .toLocaleDateString("en-US", formatoFecha)
                .replace(/\//g, "-");
            const fechaFinFormateada = fechaFin
                .toLocaleDateString("en-US", formatoFecha)
                .replace(/\//g, "-");
            var reordenarFechaInicio = fechaInicioFormateada.split("-");
            var inicio =
                reordenarFechaInicio[2] +
                "-" +
                reordenarFechaInicio[0] +
                "-" +
                reordenarFechaInicio[1];
            var reordenarFechaFin = fechaFinFormateada.split("-");
            var fin =
                reordenarFechaFin[2] +
                "-" +
                reordenarFechaFin[0] +
                "-" +
                reordenarFechaFin[1];
            if (inicio == null || inicio == undefined || inicio == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione fecha inicio",
                });
                return false;
            }
            this.registroFiltro.fechaInicio = inicio;
            this.registroFiltro.fechaFin = fin;
            var registro = {
                inicio: inicio,
                fin: fin,
            };
            if ($.fn.dataTable.isDataTable("#table_radicaciones")) {
                var table = $("#table_radicaciones").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion(
                "filtrarRangoFechaRadicadoProduccion",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.idUsuario = respuesta.idUsuario;
                            this.radicaciones = respuesta.radicaciones;
                            this.radicacionesold = respuesta.radicaciones;
                            this.TipoUser = respuesta.TipoUser;
                            vue_global.ajax_datatable_peticion(
                                "table_radicaciones"
                            );
                            if (
                                this.radicaciones.length > 0 ||
                                this.radicaciones.length == 0
                            ) {
                                $("#layout-wrapper").css("display", "");
                                $("#cargando-skala").css("display", "none");
                            }
                        }
                    },
                ]
            );
        },
        Listar(idTipo) {
            // if ($.fn.dataTable.isDataTable("#table_radicaciones")) {
            //     var table = $("#table_radicaciones").DataTable();
            //     table.destroy();
            // }
            this.registroFiltro.tipo = idTipo;
            var registro = {
                idTipo: idTipo,
            };
            vue_global.ajax_peticion("ListarRadicados_produccion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.idUsuario = respuesta.idUsuario;
                        this.radicaciones = respuesta.radicaciones;
                        this.radicacionesold = respuesta.radicaciones;
                        this.TipoUser = respuesta.TipoUser;
                        this.show_metros = respuesta.sumaArea;
                        this.show_valor = respuesta.sumaMetros;
                        this.show_cantidad = respuesta.contadorRegistros;
                        vue_global.ajax_datatable_peticion(
                            "table_radicaciones"
                        );
                        if (
                            this.radicaciones.length > 0 ||
                            this.radicaciones.length == 0
                        ) {
                            $("#layout-wrapper").css("display", "");
                            $("#cargando-skala").css("display", "none");
                        }
                        this.$nextTick(() => {
                            let ids = this.radicaciones.map(
                                (objeto) => objeto.id
                            );
                            this.arrayids = ids;
                            $("#text_rango_fechas").val("");
                            $("#sel_tipo_filtro")
                                .val("todos")
                                .trigger("change");
                            $("#sel_estado_filtro")
                                .val("todos")
                                .trigger("change");
                            $("#txt_codigo_radicado").val("");
                        });
                        $(".filtrox").prop("disabled", false);

                        // if (this.TipoUser == "asistenteproduccion") {
                        //     $(".filtrox").prop("disabled", true);
                        // }
                    }
                },
            ]);
            this.scrollToTop();
        },
        listarPorEstado(estado) {
            // if ($.fn.dataTable.isDataTable("#table_radicaciones")) {
            //     var table = $("#table_radicaciones").DataTable();
            //     table.destroy();
            // }
            this.registroFiltro.estado = estado;
            var registro = {
                estado: estado,
            };
            if ($.fn.dataTable.isDataTable("#table_radicaciones")) {
                var table = $("#table_radicaciones").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("Listarporestado_produccion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.idUsuario = respuesta.idUsuario;
                        this.radicaciones = respuesta.radicaciones;
                        this.radicacionesold = respuesta.radicaciones;
                        this.TipoUser = respuesta.TipoUser;
                        vue_global.ajax_datatable_peticion(
                            "table_radicaciones"
                        );
                        // this.$nextTick(() => {
                        // });
                        if (
                            this.radicaciones.length > 0 ||
                            this.radicaciones.length == 0
                        ) {
                            $("#layout-wrapper").css("display", "");
                            $("#cargando-skala").css("display", "none");
                        }
                    }
                },
            ]);
            this.scrollToTop();
        },
        //filtros main
        filtrarArray(dato) {
            var arrayItems = this.radicacionesold;
            if (dato == "start") {
                this.radicaciones = this.radicacionesold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.radicaciones = result;
            }
            // this.iniciarTabla("table_radicaciones");
            vue_global.ajax_datatable_peticion("table_radicaciones");
        },
        busquedaTable() {
            const dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.radicaciones = this.radicacionesold;
                vue_global.ajax_datatable_peticion("table_radicaciones");
                return false;
            }
            if (this.radicacionesold.length == 0) {
                this.radicacionesold = this.radicaciones;
            }
            var personas = this.radicacionesold;

            var personasFiltradas = $.grep(personas, function (persona) {
                for (var propiedad in persona) {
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
            this.radicaciones = personasFiltradas;
            vue_global.ajax_datatable_peticion("table_radicaciones");
        },
        enviarId(id, accion, estado) {
            // Llamar a tu función AJAX con el ID
            // this.$root.idCompartido = id;
            window.localStorage.setItem("idCompartido", id);
            // window.location.href = `/radicacion`;
            this.$nextTick(() => {
                switch (estado.toString()) {
                    case "0":
                        window.open("/radicacion", "_blank");
                        break;
                    case "1":
                        window.open("/radicacion", "_blank");
                        break;
                    case "2":
                        window.open("/radicacion", "_blank");
                        break;
                    case "3":
                        window.open("/radicacion", "_blank");
                        break;
                    case "4":
                        window.open("/ingenierias", "_blank");
                        break;
                    case "5":
                        window.open("/radicacion", "_blank");
                        break;
                    case "6":
                        window.open("/radicacion", "_blank");
                        break;
                    case "7":
                        window.open("/ingenierias", "_blank");
                        break;
                    case "8":
                        window.open("/ingenierias", "_blank");
                        break;
                    case "9":
                        window.open("/ingenierias", "_blank");
                        break;
                }
            });
        },
        mostrarPrimeros30Caracteres(texto) {
            if (texto == null || texto == "") {
                return "";
            }

            var texto = texto.toString();
            if (texto.length <= 30) {
                // Si el texto es igual o tiene menos de 30 caracteres, devolverlo sin cambios.
                return texto;
            } else {
                // Si el texto tiene más de 30 caracteres, devolver los primeros 30 y agregar "..." al final.
                return texto.substring(0, 30) + "...";
            }
        },
        redondear(numero) {
            if (isNaN(numero) || numero === null || numero === "") {
                return 0;
            }
            return Math.round(numero * 100) / 100;
        },
        async updateAutoComplete() {
            try {
                const source = await fetch(
                    "https://skala.sodeker.com/ListarContratosApi"
                );
                const data = await source.json();
                // Clear existing data
                // alert(JSON.stringify(data));
                this.autoCompleteJS.data.src = () => Promise.resolve([]);
                // Update data source with new data
                this.autoCompleteJS.data.src = () => Promise.resolve(data);
                // Reinitialize autoComplete instanc
                this.autoCompleteJS.input.value = "";
                this.autoCompleteJS.init();
            } catch (error) {}
        },
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        obtenerDatosIniciales() {
            vue_global.ajax_peticion(
                "obtenerDatosInicialesRadicado_produccion",
                null,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.lineas = respuesta.lineas;
                            this.usuarios = respuesta.usuarios;
                            this.asesores = respuesta.asesores;
                            this.contratos = respuesta.contratos;
                            this.clientes = respuesta.clientes;
                        }
                    },
                ]
            );
        },
        formatearFechas(fecha) {
            if (fecha == undefined) {
                return "";
            }
            var meses = {
                "01": "Jan",
                "02": "Feb",
                "03": "Mar",
                "04": "Apr",
                "05": "May",
                "06": "Jun",
                "07": "Jul",
                "08": "Aug",
                "09": "Sep",
                10: "Oct",
                11: "Nov",
                12: "Dec",
            };
            var partes = fecha.split("-");
            var anio = partes[0];
            var mes = meses[partes[1]];
            var dia = partes[2];
            return dia + " " + mes + ", " + anio;
        },
        formatearFecha(fecha) {
            const opciones = {
                year: "numeric",
                month: "short",
                day: "numeric",
            };
            return new Date(fecha).toLocaleDateString("en-GB", opciones);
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
            // alert(`${String(horas).padStart(2, '0')}:${String(minutos).padStart(2, '0')} ${periodo}`);
            return `${String(horas).padStart(2, "0")}:${String(
                minutos
            ).padStart(2, "0")} ${periodo}`;
        },
        convertirADosDigitos(numero) {
            return String(numero).padStart(2, "0");
        },

        Mostrar(id, accion) {
            $("#autoComplete").val("");
            $("#sel_proyecto").val(0).trigger("change");
            (this.confirmaciones = {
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
            }),
                $("#txt_a_seguimientos").removeClass("active show");
            $("#txt_a_adjuntos").removeClass("active show");
            $("#project-activities").removeClass("fade active show");
            $("#project-documents").removeClass("fade active show");
            $("#txt_a_detalle").addClass("active show");
            $("#project-overview").addClass("fade active show");
            // alert("entro");
            var self = this;
            this.registroRadicado.id = id;
            vue_global.ajax_peticion("MostrarRadicado", this.registroRadicado, [
                (respuesta) => {
                    for (var key in respuesta.radicadoData) {
                        if (this.registroRadicadoData.hasOwnProperty(key)) {
                            if (key === "fechaRadicacion") {
                                var fechaFormateada = this.formatearFechas(
                                    respuesta.radicadoData[key]
                                );
                                this.registroRadicadoData[key] =
                                    fechaFormateada;
                            } else {
                                this.registroRadicadoData[key] =
                                    respuesta.radicadoData[key];
                            }
                        }
                    }

                    // this.registroRadicadoData.valorRadicadoTotal = respuesta.radicadoData.valorRadicadoTotal;

                    if (this.registroRadicadoData.idTipo == 4) {
                        $("#suministros_vista").addClass("fade active show");
                        this.ListarArchivosRadicacionSuministros();
                    } else if (this.registroRadicadoData.idTipo == 3) {
                        $("#tapa_reposicion_vista").addClass(
                            "fade active show"
                        );
                        // $(".select2radmate").select2();
                    } else {
                        $("#fabricacion_items_vista").addClass(
                            "fade active show"
                        );
                        $("#suministros_vista").removeClass("fade active show");
                        $("#tapa_reposicion_vista").removeClass(
                            "fade active show"
                        );
                    }

                    if (respuesta.Tipo == "success") {
                        $("#autoComplete").val(respuesta.radicadoData.obra);
                        $("#sel_proyecto")
                            .val(respuesta.radicado.idContrato)
                            .trigger("change");
                    }

                    var idCliente = respuesta.radicado.idCliente;
                    var idContrato = respuesta.radicado.idContrato;
                    var idMedido = respuesta.radicado.idMedido;
                    var idTipo = respuesta.radicado.idTipo;
                    var idAsesor = respuesta.radicado.idAsesor;

                    var gestionCompras = respuesta.radicado.gestion_compras;
                    self.registroRadicado.gestionCompras = gestionCompras;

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

                    // Formatea las fechas que se visualizaran en la card CONFIRMACIONES
                    // Se convierten los numeros del mes a texto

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
                    //  --------
                    self.ListarArchivosRadicacion();
                    self.ListarArchivosRadicacionAlistamiento();
                    self.ListarItemsRadicado();
                    self.ListarReferenciasRadicacion();
                    self.ListarAccesoriosRadicado();
                    self.ListarPerfilesRadicado();
                    self.ListarVidriosPanelesRadicado();
                    self.listarSeguimientos();
                    self.TraerInformacionFactura(idContrato);

                    // self.ActualizarValoresRadicadoTotales();

                    // this.calcularValorRadicadoCondescuentos();
                    // Eliminar select2 si ya existe
                    if ($("#sel_ref_vidrio").data("select2")) {
                        $("#sel_ref_vidrio").select2("destroy");
                    }

                    $("#sel_ref_vidrio").select2({
                        dropdownParent: $("#ModalVidrios"),
                    });

                    $("#div_main").css("display", "none");
                    if (accion == "ver") {
                        this.bandera = "ver";
                        $(".accion").prop("disabled", true);
                        self.botonMostrar = "";
                        $("#div_detalles_vista").css("display", "");
                        $("#div_detalles").css("display", "none");
                    } else {
                        this.bandera = "editar";
                        $(".accion").prop("disabled", false);
                        self.botonMostrar = "Mostrar";
                        $("#div_detalles_vista").css("display", "none");
                        $("#div_detalles").css("display", "");
                        $("#sel_tercero").val(idCliente).trigger("change");
                        setTimeout(() => {
                            self.ObtenerClienteContrato(idContrato, "");
                            setTimeout(() => {
                                $("#sel_medido_por")
                                    .val(idMedido)
                                    .trigger("change");
                                $("#sel_tipo").val(idTipo).trigger("change");
                                $("#sel_asesor")
                                    .val(idAsesor)
                                    .trigger("change");
                                self.calcularValorRadicado();
                            }, 2000);
                        }, 1000);
                        $(".select2radmate").select2();
                    }
                },
            ]);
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
        ListarArchivosRadicacionAlistamiento() {
            var idRadicado = this.registroRadicado.id;
            var registro = {
                idRadicado: idRadicado,
            };
            vue_global.ajax_peticion(
                "ListarArchivosRadicacionAlistamiento",
                registro,
                [
                    (respuesta) => {
                        this.adjuntosRadicadosAlistamiento =
                            respuesta.listarAdjuntosRadicado;
                    },
                ]
            );
        },
        ListarItemsRadicado() {
            this.itemsContratosRadicados = [];
            var registro = {
                idRadicado: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarItemsRadicado", registro, [
                (respuesta) => {
                    // this.itemsContratosRadicados = respuesta.itemsRadicado;

                    // Filtrar los elementos que aún no existen en this.itemsContratosRadicados
                    const nuevosItems = respuesta.itemsRadicado.filter(
                        (itemRadicado) => {
                            // Verificar si el elemento con el mismo id ya existe en this.itemsContratosRadicados
                            return !this.itemsContratosRadicados.some(
                                (itemContrato) =>
                                    itemContrato.id === itemRadicado.id
                            );
                        }
                    );

                    // Agregar los nuevos elementos a this.itemsContratosRadicados
                    // this.itemsContratosRadicados = [
                    //     ...this.itemsContratosRadicados,
                    //     ...nuevosItems,
                    // ];

                    nuevosItems.forEach((currentItem, index) => {
                        setTimeout(() => {
                            this.itemsContratosRadicados.push(currentItem);
                        }, index * 100); // 1000 milisegundos (1 segundo) de retraso por cada elemento
                    });
                },
            ]);
        },
        ListarReferenciasRadicacion() {
            vue_global.ajax_peticion("ListarReferenciasRadicacion", null, [
                (respuesta) => {
                    console.log(respuesta);
                    this.tiposRadicados = respuesta.tipos_radicados;
                    this.lineasIngenieria = respuesta.lineas_ingenieria;
                    this.accesorios = respuesta.accesorios;
                    this.perfiles = respuesta.perfiles;
                    this.vidriosSAP = respuesta.vidrios;
                    this.acabados = respuesta.acabados;
                    this.referencia_paneles_DB =
                        respuesta.referencia_paneles_DB;
                },
            ]);
        },
        ListarAccesoriosRadicado() {
            // if ($.fn.dataTable.isDataTable("#table_accesorios")) {
            //     var table = $("#table_accesorios").DataTable();
            //     table.destroy();
            // }
            var registro = {
                idRadicado: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarAccesoriosRadicado", registro, [
                (respuesta) => {
                    this.accesoriosRadicados = respuesta.accesoriosRadicados;
                    vue_global.ajax_datatable_peticion("table_accesorios");
                    // this.$nextTick(() => {
                    // });
                },
            ]);
        },

        ListarPerfilesRadicado() {
            // if ($.fn.dataTable.isDataTable("#table_perfiles")) {
            //     var table = $("#table_perfiles").DataTable();
            //     table.destroy();
            // }
            var registro = {
                idRadicado: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarPerfilesRadicado", registro, [
                (respuesta) => {
                    this.perfilesRadicados = respuesta.perfilesRadicados;
                    vue_global.ajax_datatable_peticion("table_perfiles");
                    // this.$nextTick(() => {
                    // });
                },
            ]);
        },
        ListarVidriosPanelesRadicado() {
            // if ($.fn.dataTable.isDataTable("#table_vidrios")) {
            //     var table = $("#table_vidrios").DataTable();
            //     table.destroy();
            // }
            this.VidriosPanelesRadicados = [];
            var registro = {
                idRadicado: this.registroRadicado.id,
                tipo_opcion: this.registroVidrio.tipo_opcion,
            };
            vue_global.ajax_peticion("ListarVidriosPanelesRadicado", registro, [
                (respuesta) => {
                    this.VidriosPanelesRadicados =
                        respuesta.VidriosPanelesRadicados;
                    vue_global.ajax_datatable_peticion("table_vidrios");
                    // this.$nextTick(() => {
                    // });
                },
            ]);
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
        TraerInformacionFactura(idContrato) {
            const registro = {
                idContrato: idContrato,
            };

            vue_global.ajax_peticion("TraerInformacionFactura", registro, [
                (respuesta) => {
                    console.log("TraerInformacionFactura");
                    console.log(respuesta);
                    for (var key in respuesta.informacionFactura) {
                        if (this.informacionFactura.hasOwnProperty(key)) {
                            this.informacionFactura[key] =
                                respuesta.informacionFactura[key];
                        }
                    }
                },
            ]);
        },
        ObtenerClienteContrato(idContrato, idContro) {
            var registro = {
                idContrato: idContrato,
            };
            vue_global.ajax_peticion("ObtenerClienteContrato", registro, [
                (respuesta) => {
                    // if (respuesta.Tipo == "success") {
                    //     this.contratos = respuesta.contratos;
                    // }
                    $("#sel_tercero")
                        .val(respuesta.contrato.idCliente)
                        .trigger("change");
                    $("#sel_asesor")
                        .val(respuesta.contrato.idUsuarioCrea)
                        .trigger("change");
                    $("#sel_linea")
                        .val(respuesta.contrato.idLinea)
                        .trigger("change");

                    let idLinea = $("#sel_linea").val();
                    let idAsesor = $("#sel_asesor").val();
                    let idCliente = $("#sel_tercero").val();

                    this.registroRadicado.idLinea = idLinea;
                    this.registroRadicado.idAsesor = idAsesor;
                    this.registroRadicado.idCliente = idCliente;

                    this.TraerInformacionFactura(idContrato);
                    // console.warn(respuesta.contrato.idUsuarioCrea);
                    // console.error(respuesta.contrato.idLinea);
                },
            ]);
        },
        calcularValorRadicado() {
            let suma = 0;
            this.$refs.compItemsContratosRadicados.forEach((comp) => {
                if (comp.estado == true) {
                    if (comp.radioTipoPago == 1) {
                        suma += Number(comp.valorItemxArea);
                    } else if (comp.radioTipoPago == 2) {
                        suma += Number(comp.valorItemxCantidad);
                    }
                }
            });

            //Subtotal antes de aiu e ivax
            this.registroRadicado.valorRadicado = suma;

            let aiu =
                this.informacionFactura.porcentaje_administracion +
                this.informacionFactura.porcentaje_imprevistos +
                this.informacionFactura.porcentaje_utilidad;
            let descuentos = this.informacionFactura.porcentaje_descuento;

            suma = suma + (suma * aiu) / 100;

            let monto_descuento = (descuentos / 100) * suma;

            suma = suma - monto_descuento;

            // suma = suma + suma * (this.informacionFactura.porcentaje_administracion / 100) +
            //     suma * (this.informacionFactura.porcentaje_imprevistos / 100) +
            //     suma * (this.informacionFactura.porcentaje_utilidad / 100) -
            //     suma * (this.informacionFactura.porcentaje_descuento / 100);
            this.registroRadicado.valorRadicadoTotal =
                this.formatear_numeros(suma);
            this.registroRadicadoData.valorRadicadoTotal =
                this.formatear_numeros(suma);
        },

        TraerInformacionFactura(idContrato) {
            const registro = {
                idContrato: idContrato,
            };

            vue_global.ajax_peticion("TraerInformacionFactura", registro, [
                (respuesta) => {
                    console.log("TraerInformacionFactura");
                    console.log(respuesta);
                    for (var key in respuesta.informacionFactura) {
                        if (this.informacionFactura.hasOwnProperty(key)) {
                            this.informacionFactura[key] =
                                respuesta.informacionFactura[key];
                        }
                    }
                },
            ]);
        },

        ListarArchivosRadicacionSuministros() {
            var idRadicado = this.registroRadicado.id;
            var registro = {
                idRadicado: idRadicado,
            };
            vue_global.ajax_peticion(
                "ListarArchivosRadicacionSuministros",
                registro,
                [
                    (respuesta) => {
                        this.adjuntosRadicacionSuministros =
                            respuesta.listarAdjuntosRadicado;
                    },
                ]
            );
        },
        ListarArchivosContrato(tipo) {
            this.adjuntos = [];
            this.listarAdjuntosIngenierias = [];
            this.BtnMostrarRemisionCarpeta = false;
            $(".foldercolorx").css({
                "background-color": "",
                color: "",
            });
            $(".folder").removeClass("active");
            setTimeout(() => {
                $(`#folder-id-${tipo}`).addClass("active");

                $(`#folder-id-${tipo}`).css({
                    "background-color": `rgba(var(--vz-success-rgb), 0.15)`,
                    color: `var(--vz-success)`,
                });
            }, 200);

            var idRadicado = this.registroRadicado.id;
            var registro = {
                idRadicado: idRadicado,
                tipo: tipo,
            };
            vue_global.ajax_peticion("ListarArchivosRadicacion", registro, [
                (respuesta) => {
                    console.log(tipo);
                    switch (tipo.toString()) {
                        case "9":
                            this.BtnMostrarRemisionCarpeta = true;
                            this.BtnMostrarOrdenCarpeta = false;
                            break;
                    }
                    // alert(respuesta.adjuntosContrato)
                    $("#folderlist-data").css("display", "none");
                    $("#div_archivos_datos").css("display", "");
                    this.adjuntos = respuesta.adjuntos;
                },
            ]);
        },
        MostrarArchivoContrato(rutaUrl, extension) {
            $("#ModalAccesorios").modal("hide");
            $("#ModalPerfiles").modal("hide");
            $("#ModalVidrios").modal("hide");
            $("#ModalPaneles").modal("hide");

            // console.log(rutaUrl);
            // console.log(extension);

            vue_global.mostrar_archivo_frame_v2(rutaUrl, extension);
            // const allowedExtensions = ["pdf", "png", "jpg", "jpeg"];
            // const viewerBaseUrl =
            //     "https://view.officeapps.live.com/op/view.aspx?src=";
            // const $viewer = allowedExtensions.includes(extension.toLowerCase())
            //     ? ""
            //     : viewerBaseUrl;
            // $("#frame_vale").attr("src", $viewer + rutaUrl);
            // $("#iframeModal").modal("show");
        },
        filtrarAdjunto(idCodigo) {
            this.BtnMostrarOrdenCarpeta = false;
            this.BtnMostrarRemisionCarpeta = false;
            //captura para las carpetas de orden
            this.idOrdenCarpeta = idCodigo;
            this.isPlano = false;

            $(".foldercolorx").css({
                "background-color": "",
                color: "",
            });

            $(".folder").removeClass("active");

            setTimeout(() => {
                $(`#folder-id-${idCodigo}`).addClass("active");
                $(`#folder-id-${idCodigo}`).css({
                    "background-color": `rgba(var(--vz-success-rgb), 0.15)`,
                    color: `var(--vz-success)`,
                });
            }, 200);

            switch (idCodigo) {
                case 5:
                    //accesorias
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(5);

                    break;
                case 6:
                    //aluminio
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(6);
                    break;
                case 7:
                    //Cristal
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(7);
                    break;

                case 8:
                    //paneles
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(8);
                    break;

                case 51:
                    //Cristal
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(51);
                    this.BtnMostrarOrdenCarpeta = true;
                    break;
                case 61:
                    //Cristal
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(61);
                    this.BtnMostrarOrdenCarpeta = true;
                    break;
                case 71:
                    //Cristal
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(71);
                    this.BtnMostrarOrdenCarpeta = true;

                    break;
                case 81:
                    //Cristal
                    this.isPlano = true;
                    this.ListarAdjuntosXtipoDocumentoRadicacion(81);
                    this.BtnMostrarOrdenCarpeta = true;
                    break;
            }
        },
        ListarAdjuntosXtipoDocumentoRadicacion(tipo) {
            let registro = {
                id_radicacion: this.registroRadicado.id,
                tipo_documento: tipo,
            };
            vue_global.ajax_peticion(
                "ListarAdjuntosXtipoDocumentoRadicacion",
                registro,
                [
                    (respuesta) => {
                        this.adjuntosRadicado = [];
                        this.adjuntosContrato = [];
                        this.adjuntos = [];
                        this.listarAdjuntosIngenierias =
                            respuesta.listarAdjuntosIngenierias;
                    },
                ]
            );
        },

        mostrarMensajeDeCarga() {
            Swal.fire({
                title: "Cargando",
                text: "Por favor, espere...",
                onBeforeOpen: () => {
                    Swal.showLoading();
                },
                imageUrl: "imagenes/circle_loading.gif",
                imageHeight: 200,
                showCancelButton: false, // Elimina el botón de "Cancelar"
                showConfirmButton: false, // Elimina el botón de "Aceptar"
            });
        },

        vaciarCamposRemisionCarpeta() {
            $("#fileordenescarpetas").val("");
        },

        CrearAdjuntoRemisionCarpetaRadicado() {
            var registro = {
                idTipoDocumento: 9,
                idRadicacion: this.registroRadicado.id,
            };
            this.mostrarMensajeDeCarga();
            vue_global.ajax_archivos_multiples_peticion(
                "CrearAdjuntoRemisionCarpetaRadicado",
                "fileremisionescarpetas",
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
                            $("#ModalRemisionesCarpetas").modal("hide");
                            this.ListarArchivosContrato(9);
                            setTimeout(() => {
                                Swal.close();
                            }, 1000);
                        }
                    },
                ]
            );
        },

        GenerarOkProduccion(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    denyButton: "btn btn-primary",
                    cancelButton: "btn btn-danger mx-2",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Ok Producción",
                    text: "Cambiar a estado de ok producción",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí!",
                    cancelButtonText: "No!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var registro = {
                            id: id,
                        };

                        vue_global.ajax_peticion(
                            "GenerarOkProduccion",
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
                                        this.Mostrar(
                                            this.registroRadicado.id,
                                            "ver"
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        volverMain() {
            // location.reload();
            this.itemsContratosRadicados = [];
            this.informacionFactura = {
                porcentaje_iva_sobre_utilidad: "",
                porcentaje_utilidad: "",
                porcentaje_imprevistos: "",
                porcentaje_administracion: "",
                porcentaje_descuento: "",
            };
            this.botonMostrar = "";
            // $("#div_detalles").css("display", "block");
            $("#div_main").css("display", "");
            $("#div_detalles").css("display", "none");
            $("#div_detalles_vista").css("display", "none");
        },
        MostrarVidriosPaneleRadicado(id, accion) {
            this.listarVidriosxContrato();
            this.registroVidrio.id = id;
            var self = this;
            vue_global.ajax_peticion(
                "MostrarVidriosPaneleRadicado",
                this.registroVidrio,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            // this.registroVidrio.codigo = respuesta.vidrio.codigo;
                            this.registroVidrio.id = respuesta.vidrio.id;
                            this.registroVidrio.referencia =
                                respuesta.vidrio.codigo;
                            this.registroVidrio.fechaCrea =
                                respuesta.vidrio.fechaCrea;
                            this.registroVidrio.tratamiento =
                                respuesta.vidrio.tratamiento;
                            this.registroVidrio.descripcion =
                                respuesta.vidrio.descripcion;
                            this.registroVidrio.cantidad =
                                respuesta.vidrio.cantidad;
                            this.registroVidrio.ancho = respuesta.vidrio.ancho;
                            this.registroVidrio.alto = respuesta.vidrio.alto;
                            this.registroVidrio.tipoBordes =
                                respuesta.vidrio.tipoBordes;
                            this.registroVidrio.planos =
                                respuesta.vidrio.planos;
                            this.registroVidrio.per = respuesta.vidrio.per;
                            this.registroVidrio.boq = respuesta.vidrio.boq;
                            this.registroVidrio.observaciones =
                                respuesta.vidrio.observaciones;

                            this.ListarArchivosVidriosPanlesRadicado();

                            switch (respuesta.vidrio.tipo_opcion) {
                                case "1":
                                    $("#filevidrios").val("");
                                    console.log(respuesta.vidrio.codigo);
                                    $("#sel_ref_vidrio")
                                        .val(respuesta.vidrio.codigo)
                                        .trigger("change");
                                    $("#ModalVidrios").modal("show");
                                    break;
                                case "2":
                                    $("#filepaneles").val("");
                                    $("#sel_ref_vidrio_panel")
                                        .val(respuesta.vidrio.codigo)
                                        .trigger("change");
                                    $("#ModalPaneles").modal("show");
                                    break;
                            }

                            switch (accion) {
                                case "editar":
                                    self.botonMostrarVidrio = "Mostrar";
                                    $(".accionvidrio").prop("disabled", false);

                                    self.accionMostrarVidrios = true;
                                    self.accionMostrarPaneles = true;
                                    break;
                                case "ver":
                                    self.botonMostrarVidrio = "Ver";
                                    $(".accionvidrio").prop("disabled", true);
                                    self.accionMostrarVidrios = false;
                                    self.accionMostrarPaneles = false;
                                    break;
                            }
                        }
                    },
                ]
            );
        },
        EliminarVidriosPaneleRadicado(id) {
            this.registroVidrio.id = id;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar este registro?",
                    text: "El registro se eliminara permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "EliminarVidriosPaneleRadicado",
                            this.registroVidrio,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarVidriosPanelesRadicado();
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        ingresarTab(parametro) {
            console.log(parametro);
            $("#btn_nuevo_items").css("display", "none");
            $("#btn_nuevo_accesorios").css("display", "none");
            $("#btn_nuevo_perfiles").css("display", "none");
            $("#btn_nuevo_vidrios").css("display", "none");
            $("#btn_nuevo_panel").css("display", "none");
            switch (parametro) {
                case "items":
                    $("#btn_nuevo_items").css("display", "");
                    // $("#btn_nuevo_accesorios").css("display", "none");
                    // $("#btn_nuevo_perfiles").css("display", "none");
                    // $("#btn_nuevo_vidrios").css("display", "none");
                    break;
                case "accesorios":
                    $("#btn_nuevo_accesorios").css("display", "");
                    // $("#btn_nuevo_items").css("display", "none");
                    // $("#btn_nuevo_perfiles").css("display", "none");
                    // $("#btn_nuevo_vidrios").css("display", "none");
                    break;
                case "perfiles":
                    $("#btn_nuevo_perfiles").css("display", "");
                    // $("#btn_nuevo_items").css("display", "none");
                    // $("#btn_nuevo_accesorios").css("display", "none");
                    // $("#btn_nuevo_vidrios").css("display", "none");
                    break;
                case "vidrios":
                    $("#btn_nuevo_vidrios").css("display", "");
                    this.nombreTab = "Vidrios";
                    this.listarVidriosxContrato();
                    this.registroVidrio.tipo_opcion = "1";
                    this.ListarVidriosPanelesRadicado();
                    // $("#btn_nuevo_items").css("display", "none");
                    // $("#btn_nuevo_accesorios").css("display", "none");
                    // $("#btn_nuevo_perfiles").css("display", "none");
                    break;
                case "paneles":
                    this.nombreTab = "Paneles";
                    $("#btn_nuevo_panel").css("display", "");
                    this.registroVidrio.tipo_opcion = "2";
                    this.ListarVidriosPanelesRadicado();
                    // $("#btn_nuevo_items").css("display", "none");
                    // $("#btn_nuevo_accesorios").css("display", "none");
                    // $("#btn_nuevo_perfiles").css("display", "none");
                    // $("#btn_nuevo_vidrios").css("display", "");
                    break;

                default:
                    $("#btn_nuevo_items").css("display", "none");
                    $("#btn_nuevo_accesorios").css("display", "none");
                    $("#btn_nuevo_perfiles").css("display", "none");
                    $("#btn_nuevo_vidrios").css("display", "none");
                    $("#btn_nuevo_panel").css("display", "none");
                    break;
            }

            // if (parametro == "items") {
            //     $("#btn_nuevo_items").css("display", "");
            //     $("#btn_nuevo_accesorios").css("display", "none");
            //     $("#btn_nuevo_perfiles").css("display", "none");
            //     $("#btn_nuevo_vidrios").css("display", "none");
            // } else if (parametro == "accesorios") {
            //     $("#btn_nuevo_items").css("display", "none");
            //     $("#btn_nuevo_accesorios").css("display", "");
            //     $("#btn_nuevo_perfiles").css("display", "none");
            //     $("#btn_nuevo_vidrios").css("display", "none");
            // } else if (parametro == "perfiles") {
            //     $("#btn_nuevo_items").css("display", "none");
            //     $("#btn_nuevo_accesorios").css("display", "none");
            //     $("#btn_nuevo_perfiles").css("display", "");
            //     $("#btn_nuevo_vidrios").css("display", "none");
            // } else if (parametro == "vidrios") {
            //     $("#btn_nuevo_items").css("display", "none");
            //     $("#btn_nuevo_accesorios").css("display", "none");
            //     $("#btn_nuevo_perfiles").css("display", "none");
            //     $("#btn_nuevo_vidrios").css("display", "");
            // } else {
            //     $("#btn_nuevo_items").css("display", "none");
            //     $("#btn_nuevo_accesorios").css("display", "none");
            //     $("#btn_nuevo_perfiles").css("display", "none");
            //     $("#btn_nuevo_vidrios").css("display", "none");
            // }
        },

        listarVidriosxContrato() {
            var idRadicado = this.registroRadicado.id;
            var idContrato = this.registroRadicado.idContrato;
            var registro = {
                idRadicado: idRadicado,
                idContrato: idContrato,
            };
            vue_global.ajax_peticion("listarVidriosxContrato", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.vidriosSAP = respuesta.vidrios;
                    }
                },
            ]);
        },
        ListarArchivosVidriosPanlesRadicado() {
            var tipo_opcion = this.registroVidrio.tipo_opcion;
            var id = this.registroVidrio.id;
            var registro = {
                id: id,
                tipo_opcion: tipo_opcion,
            };
            vue_global.ajax_peticion(
                "ListarArchivosVidriosPanlesRadicado",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            switch (tipo_opcion) {
                                case "1":
                                    this.vidrios_adjuntos = respuesta.adjuntos;
                                    break;

                                case "2":
                                    this.paneles_adjuntos = respuesta.adjuntos;
                                    break;

                                default:
                                    this.vidrios_adjuntos = respuesta.adjuntos;
                                    this.paneles_adjuntos = respuesta.adjuntos;
                                    break;
                            }
                        }
                    },
                ]
            );
        },
        MostrarAccesorioRadicado(id, accion) {
            var self = this;
            this.registroAccesorio.id = id;
            vue_global.ajax_peticion(
                "MostrarAccesorioRadicado",
                this.registroAccesorio,
                [
                    (respuesta) => {
                        // console.log(respuesta);
                        if (respuesta.Tipo == "success") {
                            this.ListarArchivosAccesoriosRadicado(id);

                            this.registroAccesorio.referencia =
                                respuesta.accesorio.referencia;
                            $("#sel_ref_accesorio")
                                .val(respuesta.accesorio.referencia)
                                .trigger("change");
                            this.registroAccesorio.fechaCrea =
                                respuesta.accesorio.fechaCrea;
                            this.registroAccesorio.descripcion =
                                respuesta.accesorio.descripcion;
                            this.registroAccesorio.cantidad =
                                respuesta.accesorio.cantidad;
                            this.registroAccesorio.observaciones =
                                respuesta.accesorio.observaciones;
                            this.registroAccesorio.totalPlanos =
                                respuesta.accesorio.totalPlanos;

                            $("#ModalAccesorios").modal("show");

                            $("#fileAccesorios").val("");
                            // console.log(accion);
                            switch (accion) {
                                case "editar":
                                    self.botonMostrarAccesorio = "Mostrar";
                                    $(".accionaccesorios").prop(
                                        "disabled",
                                        false
                                    );
                                    self.accionMostrarAccesorio = true;
                                    break;
                                case "ver":
                                    self.botonMostrarAccesorio = "Ver";
                                    $(".accionaccesorios").prop(
                                        "disabled",
                                        true
                                    );
                                    self.accionMostrarAccesorio = false;
                                    break;
                            }
                        }
                    },
                ]
            );
        },
        EliminarAccesorioRadicado(id) {
            this.registroAccesorio.id = id;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar este registro?",
                    text: "El registro se eliminara permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "EliminarAccesorioRadicado",
                            this.registroAccesorio,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarAccesoriosRadicado();
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        eliminarArchivoModuloRadicado(id, tipo) {
            let registro = {
                id: id,
            };

            vue_global.ajax_peticion(
                "EliminarArchivoModuloRadicadoRemision",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.ListarArchivosContrato(9);
                        }
                    },
                ]
            );
        },
        pruebax() {
            var myHeaders = new Headers();
            myHeaders.append(
                "Cookie",
                "did=G4LbGDi1Bn_skSrU3dM1P_Wf9v10MYpYoG5se6_x_iisFRSoqYVDaLVWSuy29K4pVw_EwPSAx9P2fOTmA3bHgg",
                "application/json"
            );

            var requestOptions = {
                method: "GET",
                headers: myHeaders,
                redirect: "follow",
            };

            fetch(
                "https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all",
                requestOptions
            )
                .then((response) => response.text())
                .then((result) => console.log(result))
                .catch((error) => console.log("error", error));

            // const url =
            //     "https://cors-anywhere.herokuapp.com/https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all";
            // fetch(url, { method: "GET" })
            //     .then((response) => response.json())
            //     .then((data) => console.log(data))
            //     .catch((error) => console.error("Error:", error));

            // const url =
            //     "https://cors-anywhere.herokuapp.com/https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all";
            // fetch(url, { method: "GET" })
            //     .then((response) => response.json())
            //     .then((data) => console.log(data))
            //     .catch((error) => console.error("Error:", error));

            // const url =
            //     "https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all";

            // fetch(url, { method: "GET" })
            //     .then((response) => {
            //         if (!response.ok) {
            //             throw new Error(
            //                 `Error: ${response.status} - ${response.statusText}`
            //             );
            //         }
            //         return response.json();
            //     })
            //     .then((data) => console.log(data))
            //     .catch((error) => {
            //         console.error("Error:", error);
            //         // Imprimir el cuerpo de la respuesta para investigar más
            //         response
            //             .text()
            //             .then((text) => console.error("Response Body:", text));
            //     });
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
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        // this.calcularValorRadicado();
        this.Listar(null);
        $(".select2").select2();
        $(".select2Seguimiento").select2({
            dropdownParent: $("#ModalSeguimientos"),
        });
        $(".select2accesorio").select2({
            dropdownParent: $("#ModalAccesorios"),
        });
        $(".select2perfiles").select2({
            dropdownParent: $("#ModalPerfiles"),
        });
        $(".select2vidrio").select2({
            dropdownParent: $("#ModalVidrios"),
        });
        $(".select2Filtro").select2({
            dropdownParent: $("#filtros"),
        });

        this.autoCompleteJS = new autoComplete({
            data: {
                src: async () => {
                    try {
                        // Loading placeholder text
                        document
                            .getElementById("autoComplete")
                            .setAttribute("placeholder", "Loading...");
                        // Fetch External Data Source
                        const source = await fetch(
                            "https://skala.sodeker.com/ListarContratosApi"
                        );
                        const data = await source.json();
                        // Post Loading placeholder text
                        document
                            .getElementById("autoComplete")
                            .setAttribute(
                                "placeholder",
                                this.autoCompleteJS.placeHolder
                            );
                        // Returns Fetched data
                        return data;
                    } catch (error) {
                        return [];
                    }
                },
                keys: ["id", "descripcion"],
                cache: true,
                filter: (list) => {
                    // Filter duplicates
                    // in case of multiple data keys usage
                    const filteredResults = Array.from(
                        new Set(list.map((value) => value.match))
                    ).map((food) => {
                        return list.find((value) => value.match === food);
                    });
                    return filteredResults;
                },
            },
            placeHolder: "Buscar cliente",
            resultsList: {
                element: (list, data) => {
                    const info = document.createElement("p");
                    if (data.results.length > 0) {
                        info.innerHTML = `Mostrando <strong>${data.results.length}</strong> fuera de <strong>${data.matches.length}</strong> resultados`;
                    } else {
                        info.innerHTML = `Encontrado <strong>${data.matches.length}</strong> resultados coincidentes para <strong>"${data.query}"</strong>`;
                    }
                    list.prepend(info);
                },
                noResults: true,
                maxResults: 15,
                tabSelect: true,
            },
            resultItem: {
                element: (item, data) => {
                    // Modify Results Item Style
                    item.style =
                        "display: flex; justify-content: space-between;";
                    // Modify Results Item Content
                    item.innerHTML = `
                    <span style="text-overflow: ellipsis; white-space: nowrap; overflow: hidden;">
                        ${data.match}
                    </span>
                    <span style="display: flex; align-items: center; font-size: 13px; font-weight: 100; text-transform: uppercase; color: rgba(0,0,0,.2);">
                        ${data.key}
                    </span>`;
                },
                highlight: true,
            },
            events: {
                input: {
                    focus: () => {
                        if (this.autoCompleteJS.input.value.length)
                            this.autoCompleteJS.start();
                    },
                },
            },
        });
        this.updateAutoComplete();
        this.autoCompleteJS.input.addEventListener(
            "selection",
            this.handleAutoCompleteSelection
        );
        // Obtén la fecha actual
        const fechaActual = new Date();
        // Establece la fecha al primer día del mes actual
        fechaActual.setDate(1);
        // Obtiene el primer día del mes actual en formato Y-m-d
        const primerDiaMes = fechaActual.toISOString().split("T")[0];

        // Obtiene la fecha actual en formato Y-m-d
        const fechaActualFormateada = new Date().toISOString().split("T")[0];
        // Combina las fechas en el formato deseado
        const rangoFechas = `${this.formatearFecha(
            primerDiaMes
        )} to ${this.formatearFecha(fechaActualFormateada)}`;
        // Asigna el valor al atributo data-default-date
        document
            .getElementById("text_rango_fechas")
            .setAttribute("data-default-date", rangoFechas);
        document.getElementById("text_rango_fechas").value = rangoFechas;
    },
    created() {
        this.obtenerDatosIniciales();
    },
});
