var vue_radicacion = new Vue({
    el: "#app",
    data: {
        //Objeto agregado por error de "extension"
        item: {},
        saldosM2: [],
        radicaciones: [],
        radicacionesold: [],
        radicacionesEstadoold: [],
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
        listarAdjuntosIngenierias: [],
        confirmaciones: [],
        perfiles: [],
        accesorios: [],
        acabados: [],
        tiposRadicados: [],
        lineasIngenieria: [],
        accesorios_adjuntos: [],
        perfiles_adjuntos: [],
        vidrios_adjuntos: [],
        paneles_adjuntos: [],
        referencia_paneles_DB: [],
        referencia_paneles_DB_s: [],
        totalesItems: [],
        registro: {},

        idUsuario: "",
        botonMostrarSeguimiento: "",
        TipoUser: "",
        fechas: [],
        rangoFechas: "",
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
            ValorRadicadoTotalConDescuentos: "",
            estadoFacturacion: true,
            okComercialAutomatico: true,
        },
        //Informacion del radicado, detallada con sus descripciones (Parte visual)
        registroRadicadoData: {
            cliente: "",
            obra: "",
            asesor: "",
            medidoPor: "",
            radicadoPor: "",
            valor: "",
            municipio: "",
            linea: "",
            codigoRadicado: "",
            descripcion: "",
            fechaRadicacion: "0000-00-00",
            estado: "",
            gestionCompras: "",
            idRadicado: "",
            idLinea: "",
            idTipo: "",
            idLineaIng: "",
            valorRadicadoxM2: "",
            valorRadicadoxCantidad: "",
            valorRadicadoTotal: "",
            valorRadicado: "",
            //Informacion orden reposicion
            radicadoMaterial: "",
            op: "",
            pedidoVidrio: "",
            descripcionOcurrido: "",
            responsable: "",
            cargo: "",
            quienReporta: "",
            estadoFacturacion: "",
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
            tipo_opcion: "",
            id_maestra_referencia_contrato_vidrio: "",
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
            ok_comercial_automatico: "",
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
        permisoEditarRadicado: false,
        autoCompleteJS: null,
        //Habilitar o deshabilitar check "Seleccionar Todos" Items contratos
        isDisabled: false,
        nombreTab: "",
        accionMostrarAccesorio: true,
        accionMostrarPerfiles: true,
        accionMostrarVidrios: true,
        accionMostrarPaneles: true,
        BtnMostrarOrdenCarpeta: false,
        BtnMostrarRemisionCarpeta: false,
        idOrdenCarpeta: "",
        filtroControlItems: "",
        estadosActividadClass: {
            pendiente: "bg-light text-body",
            en_proceso: "bg-warning text-light",
            finalizado: "bg-success text-light",
        },
    },
    computed: {
        /**
         * Roles que no cargan ni eliminan las ordenes de compra del radicado
         * (accesorios, aluminio, cristal y paneles), asi el radicado sea suyo.
         */
        puedeGestionarOrdenesCompra() {
            return ![
                "directorobra",
                "coordinador_obra",
                "residente_obra",
                "supervisorObra",
                "asesor",
                "encargado_post_venta",
            ].includes(this.TipoUser);
        },
        /**
         * Solo se puede editar un radicado propio (o de los roles que gestionan todos)
         * y mientras el radicado no haya avanzado en el proceso.
         */
        puedeEditarRadicado() {
            if (!this.permisoEditarRadicado) {
                return false;
            }

            if (this.TipoUser == "admin" || this.TipoUser == "asistentecomercial") {
                return true;
            }

            const datos = this.registroRadicadoData;

            return (
                datos.estado == 0 ||
                (datos.estado == 1 &&
                    datos.idTipo != 1 &&
                    datos.gestionCompras != 1)
            );
        },
        itemsContratosRadicadosFiltrados() {
            const busqueda = (this.filtroControlItems || "")
                .toString()
                .trim()
                .toLowerCase();

            if (!busqueda) return this.itemsContratosRadicados;

            return this.itemsContratosRadicados.filter((item) => {
                const itemTexto = (item?.campo2 ?? "").toString().toLowerCase();
                const tipoTexto = (item?.campo6 ?? "").toString().toLowerCase();
                const ubicacionTexto = (item?.campo8 ?? "")
                    .toString()
                    .toLowerCase();
                const totalOrdenesTexto = (item?.total_ordenes_item ?? "")
                    .toString()
                    .toLowerCase();

                return (
                    itemTexto.includes(busqueda) ||
                    tipoTexto.includes(busqueda) ||
                    ubicacionTexto.includes(busqueda) ||
                    totalOrdenesTexto.includes(busqueda)
                );
            });
        },
    },
    watch: {
        filtroControlItems() {
            this.$nextTick(() => {
                this.reinicializarTooltips();
            });
        },
    },
    methods: {
        reinicializarTooltips() {
            const $tooltips = $('[data-bs-toggle="tooltip"]');
            if ($tooltips.length === 0) return;

            $tooltips.each(function () {
                const inst = bootstrap.Tooltip.getInstance(this);
                if (inst) {
                    inst.dispose();
                }
            });

            $tooltips.tooltip();
        },
        handleChangeVidrio(event) {
            const selectedId = event.target.value; // Get the selected value (ID)
            console.log("Selected ID:", selectedId);

            // You can perform any additional logic here, such as updating data or making API calls
        },

        EnvioCorreoRespuesta(
            destinatariosArray,
            asunto,
            nombreTercero,
            nombreObra,
            comentario,
            codigoContrato
        ) {
            var CuerpoMensaje = `<p>Te informamos que se realizó una respuesta a tu seguimiento. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>
            <p><strong>Cliente: </strong> ${nombreTercero}</p>
            <p><strong>Obra: </strong> ${nombreObra}</p>
            <p><strong>Radicado: </strong> ${codigoContrato}</p>
            <p><strong>Comentario: </strong> ${comentario}</p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );

            var descripcion = `Se realizó una respuesta a tu seguimiento. Cliente: ${nombreTercero}, Obra: ${nombreObra}, Radicado: ${codigoContrato}`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray, descripcion);
        },

        handleAutoCompleteSelection(event) {
            const feedback = event.detail;
            this.autoCompleteJS.input.blur();
            const selection = feedback.selection.value[feedback.selection.key];

            // console.warn(feedback);
            this.autoCompleteJS.input.value = selection;

            const idProyecto = feedback.selection.value.id;
            // console.error(feedback);

            if (idProyecto !== 0) {
                // Realiza las acciones necesarias aquí
                $("#sel_proyecto").val(idProyecto);
                this.registroRadicado.idContrato = idProyecto;
                this.ObtenerClienteContrato(idProyecto, "");
            }
        },

        async updateAutoComplete() {
            try {
                let host = window.location.origin;

                const source = await fetch(host + "/ListarContratosApi");
                const data = await source.json();
                // Clear existing data
                // alert(JSON.stringify(data));
                this.autoCompleteJS.data.src = () => Promise.resolve([]);
                // Update data source with new data
                this.autoCompleteJS.data.src = () => Promise.resolve(data);
                // Reinitialize autoComplete instanc
                this.autoCompleteJS.input.value = "";
                this.autoCompleteJS.init();
            } catch (error) {
                console.error(error);
            }
        },

        cargarBusquedax() {
            // if (this.autoCompleteJS) {
            //     this.autoCompleteJS.destroy();
            // }
            this.autoCompleteJS = new autoComplete({
                data: {
                    src: async () => {
                        try {
                            // Loading placeholder text
                            document
                                .getElementById("autoComplete")
                                .setAttribute("placeholder", "Loading...");

                            let host = window.location.origin;

                            // Fetch External Data Source
                            const source = await fetch(
                                host + "/ListarContratosApi"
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
                            console.error(error);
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
                            return list.find((value) => value.match == food);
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
                        item.style =
                            "display: flex; justify-content: space-between;";
                        // Modify Results Item Content
                        item.innerHTML = `<span style="text-overflow: ellipsis; white-space: nowrap; overflow: hidden;">${data.match}</span>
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
        },

        delay(ms) {
            return new Promise((resolve) => setTimeout(resolve, ms));
        },

        abrirModalItems() {
            let lineaIngenieria = $("#sel_linea_ing").val();

            if (lineaIngenieria == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione línea de ingeniería",
                    timer: 1500,
                });
                return false;
            }

            this.radicados_items_seleccionados = [];

            let radicacionObraCompensar = false;

            if (this.registroRadicado.idContrato == 880) {
                radicacionObraCompensar = true;
            }

            var registro = {
                idContrato: this.registroRadicado.idContrato,
                idRadicado: this.registroRadicado.id,
                idLineaIng: lineaIngenieria,
                radicacionObraCompensar: radicacionObraCompensar,
            };
            vue_global.ajax_peticion("obtenerItemsContratoRadicado", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.itemsContratos = respuesta.itemsContratos;
                        this.$nextTick(() => {
                            $("#modal_items").modal("show");
                        });
                    }
                },
            ]);
            this.bandera = "editar";
        },

        NuevaCotizacion() {
            $("#modal_cargar_cotizacion").modal("show");
            return false;
        },

        vaciarCamposSeguimiento() {
            this.seguimientos.descripcion = "";
        },

        vaciarCamposRdicado() {
            $("#sel_proyecto").val(0).trigger("change");
            $("#sel_contrato_fab").val(0).trigger("change");
            $("#sel_asesor").val(0).trigger("change");
            $("#sel_medido_por").val(0).trigger("change");
            $("#sel_linea").val(0).trigger("change");
            $("#sel_tipo").val(0).trigger("change");
            $("#sel_linea_ing").val(0).trigger("change");
            this.registroRadicado.valorRadicado = "";
            this.registroRadicado.totalPlanos = "";
            this.registroRadicado.observaciones = "";
        },

        Nuevo() {
            this.botonMostrar = "Nuevo";
            $("#div_main").css("display", "none");
            $("#div_detalles").css("display", "block");
            $("#div_detalles").css("visibility", "visible");
            this.vaciarCamposRdicado();
            //this.vaciarCamposSeguimiento();
            console.log("modal");
            this.obtenerIdCreacionRadicacion();
            this.ListarReferenciasRadicacion();
            this.adjuntosClientesContrato = [];
            this.adjuntosContrato = [];
            this.adjuntosRadicado = [];
            this.accesoriosRadicados = [];
            this.perfilesRadicados = [];
            this.VidriosPanelesRadicados = [];
            this.adjuntosRadicadosAlistamiento = [];
            this.itemsContratosRadicados = [];
            this.adjuntosRadicacionSuministros = [];
            this.MostrarAlistamiento = false;

            this.registroRadicado.valorRadicadoTotal = "";
            this.registroRadicado.valorRadicado = "";
            this.registroRadicado.estadoFacturacion = true;
            $(".accion").prop("disabled", false);
            this.contratos = [];
            this.totalesItems = [];
            $("#autoComplete").val("");
            $("#sel_proyecto").val(0).trigger("change");
            $("#btn_nuevo_items").css("display", "none");
            $("#btn_nuevo_accesorios").css("display", "none");
            $("#btn_nuevo_perfiles").css("display", "none");
            $("#btn_nuevo_vidrios").css("display", "none");
            $("#btn_nuevo_panel").css("display", "none");
        },

        volverMain() {
            location.reload();
            this.itemsContratosRadicados = [];
            this.VidriosPanelesRadicados = [];
            this.accesoriosRadicados = [];
            this.perfilesRadicados = [];
            this.adjuntosRadicacionSuministros = [];
            this.informacionFactura = {
                porcentaje_iva_sobre_utilidad: "",
                porcentaje_utilidad: "",
                porcentaje_imprevistos: "",
                porcentaje_administracion: "",
                porcentaje_descuento: "",
            };
            this.botonMostrar = "";

            $("#table_accesorios").DataTable().destroy();
            $("#table_perfiles").DataTable().destroy();
            $("#table_vidrios").DataTable().destroy();

            $("#div_main").css("display", "");
            $("#div_detalles").css("display", "none");
            $("#div_detalles_vista").css("display", "none");
        },

        obtenerIdCreacionRadicacion() {
            vue_global.ajax_peticion("obtenerIdCreacionRadicacion", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.registroRadicado.id = respuesta.idCreacion;
                    }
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
                    this.referencia_paneles_DB_s =
                        respuesta.referencia_paneles_DB;
                },
            ]);
        },

        async CrearRadicado(dato) {
            var idCliente = $("#sel_tercero").val();
            var idContrato = $("#sel_proyecto").val();
            var idAsesor = $("#sel_asesor").val();
            var idMedido = $("#sel_medido_por").val();
            var idLinea = $("#sel_linea").val();
            var idTipo = $("#sel_tipo").val();
            var idLineaIng = $("#sel_linea_ing").val();

            if (idCliente == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione Cliente",
                    timer: 1500,
                });
                return false;
            }
            if (idContrato == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione contrato",
                    timer: 1500,
                });
                return false;
            }
            if (idAsesor == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione asesor",
                    timer: 1500,
                });
                return false;
            }
            if (idMedido == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione medido por",
                    timer: 1500,
                });
                return false;
            }
            if (idLinea == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione línea",
                    timer: 1500,
                });
                return false;
            }
            if (idTipo == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione tipo",
                    timer: 1500,
                });
                return false;
            }
            if (idLineaIng == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione línea de ingeniería",
                    timer: 1500,
                });
                return false;
            }

            // Si el radicado es linea ventaneria vivienda el valor no puede ser superior a 150.000.000
            const topeValorRadicadoVivienda = 150000000;
            let topeValorRadicadoViviendaSinFormato =
                this.revertirFormatoNumero(
                    this.registroRadicado.valorRadicadoTotal
                );

            if (
                idTipo == 1 &&
                idLinea == 1 &&
                topeValorRadicadoViviendaSinFormato > topeValorRadicadoVivienda
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "El valor radicado no puede ser superior a $150.000.000 para vivienda",
                    timer: 1500,
                });
                return false;
            }
            // ---- Fin validacion valor radicado vivienda

            if (
                idTipo == 1 &&
                idLinea != 2 &&
                idLinea != 7 &&
                idLinea != 6 &&
                idTipo != 5
            ) {
                let validarOrdenes = this.ValidarOrdenesRadicacion();

                if (validarOrdenes.length > 0 && idTipo == 1) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text:
                            "Complete todas las órdenes de radicación antes de continuar. ITEMS: " +
                            validarOrdenes,
                        timer: 2000,
                    });
                    return false;
                }

                // -----

                let validarTipoLiquidacion = this.ValidarTipoLiquidación();

                if (validarTipoLiquidacion.length > 0 && idTipo == 1) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text:
                            "Seleccione el tipo de liquidación antes de continuar. ITEMS: " +
                            validarTipoLiquidacion,
                        timer: 2000,
                    });

                    return false;
                }
            }

            this.registroRadicado.idCliente = idCliente;
            this.registroRadicado.idContrato = idContrato;
            this.registroRadicado.idAsesor = idAsesor;
            this.registroRadicado.idMedido = idMedido;
            this.registroRadicado.idLinea = idLinea;
            this.registroRadicado.idTipo = idTipo;
            this.registroRadicado.idLineaIng = idLineaIng;

            if (this.registroRadicado.idCliente != 796) {
                if (
                    (!this.registroRadicado.valorRadicadoTotal ||
                        this.registroRadicado.valorRadicadoTotal == 0 ||
                        this.registroRadicado.valorRadicadoTotal < 0 ||
                        this.registroRadicado.valorRadicadoTotal == "") &&
                    this.registroRadicado.idTipo != 1
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor ingrese el valor radicado",
                        timer: 1500,
                    });
                    return false;
                }

                if (
                    !this.registroRadicado.valorRadicadoTotal &&
                    this.registroRadicado.idTipo != 3
                ) {
                    this.registroRadicado.valorRadicadoTotal = 0;
                }
            }
            //Se quita el formato de miles para enviarlo a la base de datos en Limpio
            let numeroSinFormato = this.revertirFormatoNumero(
                this.registroRadicado.valorRadicadoTotal
            );
            this.registroRadicado.valorRadicadoTotal = numeroSinFormato;
            if (dato != "actualizar") {
                this.registroRadicado.tipo = null;
            } else {
                this.registroRadicado.tipo = dato;
            }

            if (dato != "actualizar" && this.registroRadicado.tipo == 4) {
                await this.ActualizarItemsContrato();
            }

            // Validar que el radicado sea de obra diferente a cliente VENTANAR SAS
            // Se verifica que ningun item tenga alerta por cantidad o area, en caso de tener alerta no se aplica ok Automatico
            if (
                this.registroRadicado.idTipo == 1 &&
                this.registroRadicado.idCliente != 796
            ) {
                this.registroRadicado.okComercialAutomatico = true;
                this.$refs.compItemsContratosRadicados.forEach((comp) => {
                    if (
                        comp.superaSaldoM2 == true ||
                        comp.superaSaldoCantidad == true ||
                        comp.item.formato_cotizacion == 2
                    ) {
                        this.registroRadicado.okComercialAutomatico = false;
                    }
                });
            } else {
                this.registroRadicado.okComercialAutomatico = false;
            }

            // Validar que el radicado sea de obra COMPENSAR para solicitar aprobacion de asistente comercial
            if (this.registroRadicado.idContrato == 880) {
                this.registroRadicado.okComercialAutomatico = false;
            }

            vue_global.ajax_peticion("CrearRadicado", this.registroRadicado, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });

                    if (respuesta.Tipo == "success") {
                        this.registroRadicado.id = respuesta.idRadicacion;
                        this.registroRadicado.idContrato = respuesta.idContrato;
                        let consecutivoRadicado = respuesta.consecutivoRadicado;

                        this.$nextTick(() => {
                            var destinatariosArray = respuesta.arrayCorreos;
                            var nombreTercero = respuesta.nombreTercero;
                            var nombreObra = respuesta.nombreObra;
                            var asunto = "Creación Radicado";

                            if (
                                this.registroRadicado.tipo != "actualizar" &&
                                this.registroRadicado.idTipo == 1
                            ) {
                                this.EnvioCorreoCreacionRadicado(
                                    destinatariosArray,
                                    asunto,
                                    nombreTercero,
                                    nombreObra,
                                    consecutivoRadicado
                                );
                            }

                            if (this.registroRadicado.tipo != "actualizar") {
                                let tipoNotificacion = "alerta";
                                let tituloNotificacion = "Nuevo Radicado";
                                let mensajeNotificacion = `Se creo un nuevo radicado con el consecutivo ${consecutivoRadicado} para la obra ${nombreObra}`;
                                let modulo = "radicado";
                                let idRegistro = this.registroRadicado.id;

                                vue_global.nueva_notificacion(
                                    tipoNotificacion,
                                    tituloNotificacion,
                                    mensajeNotificacion,
                                    modulo,
                                    destinatariosArray,
                                    idRegistro
                                );
                            }

                            this.volverMain();
                            this.Listar(null);
                        });
                    }
                },
            ]);
        },

        ActualizarItemsContrato() {
            this.$refs.compItemsContratosRadicados.forEach((comp) => {
                // console.log('comp', comp.radioTipoPago, comp.item.idItemContrato);

                const registroIemContrato = {
                    tipoPago: comp.radioTipoPago,
                    itemContrato: comp.item.idItemContrato,
                };
                // console.log('comppnent', registroIemContrato);

                vue_global.ajax_peticion(
                    "ActualizarTipoLiquidacion",
                    registroIemContrato,
                    [
                        (respuesta) => {
                            // console.log(respuesta);
                        },
                    ]
                );
            });
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        EnvioCorreoCreacionRadicado(
            destinatariosArray,
            asunto,
            nombreTercero,
            nombreObra
        ) {
            var CuerpoMensaje = `<p>Te informamos que se realizó un nuevo radicado. Asegúrate de revisar y confirmar cualquier detalle relevante.
            </p>
            <p><strong>Cliente: </strong> ${nombreTercero}</p>
            <p><strong>Obra: </strong> ${nombreObra}</p>`;

            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );

            var descripcion = `Nuevo radicado realizado. Cliente: ${nombreTercero}, Obra: ${nombreObra}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray, descripcion);
        },

        EnvioCorreoOkAutomatico(
            destinatariosArray,
            asunto,
            nombreTercero,
            nombreObra
        ) {
            var CuerpoMensaje = `<p>Te informamos que se realizó un nuevo radicado. Asegúrate de revisar y confirmar cualquier detalle relevante.
            </p>
            <p><strong>Cliente: </strong> ${nombreTercero}</p>
            <p><strong>Obra: </strong> ${nombreObra}</p>`;

            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );

            var descripcion = `Nuevo radicado realizado. Cliente: ${nombreTercero}, Obra: ${nombreObra}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray, descripcion);
        },

        obtenerDatosIniciales() {
            vue_global.ajax_peticion("obtenerDatosInicialesRadicado", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.lineas = respuesta.lineas;
                        this.usuarios = respuesta.usuarios;
                        this.asesores = respuesta.asesores;
                        this.contratos = respuesta.contratos;
                        this.clientes = respuesta.clientes;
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
                    $("#sel_tercero")
                        .val(respuesta.contrato.idCliente)
                        .trigger("change");
                    $("#sel_asesor")
                        .val(parseInt(respuesta.contrato.idAsesor))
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
                    this.EliminarItemsRadicados(idContrato);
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

        EliminarItemsRadicados(idContrato) {
            const registro = {
                idContrato: idContrato,
            };

            vue_global.ajax_peticion("EliminarItemsRadicados", registro, [
                (respuesta) => {},
            ]);
        },

        obtenerinformacionContratoRadicado(idContrato) {
            var registro = {
                idContrato: idContrato,
            };
            vue_global.ajax_peticion(
                "obtenerinformacionContratoRadicado",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.contrato = respuesta.contrato;

                            $("#sel_asesor")
                                .val(respuesta.contrato.idUsuarioCrea)
                                .trigger("change");
                            this.MostrarAlistamiento =
                                respuesta.MostrarAlistamiento;
                            setTimeout(() => {
                                if (this.botonMostrar == "Nuevo") {
                                    $("#sel_asesor")
                                        .val(respuesta.contrato.idUsuarioCrea)
                                        .trigger("change");
                                }
                                $("#sel_linea")
                                    .val(respuesta.contrato.idLinea)
                                    .trigger("change");
                                this.registroRadicado.idLinea =
                                    respuesta.contrato.idLinea;
                            }, 2000);
                        }
                    },
                ]
            );
        },

        Listar(idTipo) {
            var registro = {
                idTipo: idTipo,
            };
            this.fechas = [];
            this.rangoFechas = [];
            $("#txt_busqueda_datatable").val("");
            vue_global.ajax_peticion("ListarRadicados", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.idUsuario = respuesta.idUsuario;
                        this.radicaciones = respuesta.radicaciones;
                        this.radicacionesold = respuesta.radicaciones;
                        this.radicacionesEstadoold = respuesta.radicaciones;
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
            ]);
            this.scrollToTop();
        },

        FiltrarPorEstado(dato) {
            this.fechas = [];
            this.rangoFechas = [];
            $("#txt_busqueda_datatable").val("");
            if (dato == "todos") {
                this.radicaciones = this.radicacionesold;
                this.radicacionesEstadoold = this.radicacionesold;
                vue_global.ajax_datatable_peticion("table_radicaciones");

                return false;
            }

            var arrayItems = this.radicacionesold;
            if (dato == "start") {
                this.radicaciones = this.radicacionesold;
                this.radicacionesEstadoold = this.radicaciones;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.radicaciones = result;
                this.radicacionesEstadoold = result;
            }

            vue_global.ajax_datatable_peticion("table_radicaciones");
        },

        FiltrarPorTipoRadicado(dato) {
            this.fechas = [];
            this.rangoFechas = [];
            $("#txt_busqueda_datatable").val("");
            if (dato == "todos") {
                this.radicaciones = this.radicacionesold;
                this.radicacionesEstadoold = this.radicacionesold;
                vue_global.ajax_datatable_peticion("table_radicaciones");

                return false;
            }

            var arrayItems = this.radicacionesold;
            if (dato == "start") {
                this.radicaciones = this.radicacionesold;
                this.radicacionesEstadoold = this.radicacionesold;
            } else {
                const result = arrayItems.filter((word) => word.idTipo == dato);
                this.radicaciones = result;
                this.radicacionesEstadoold = result;
            }
            vue_global.ajax_datatable_peticion("table_radicaciones");
        },

        FiltrarPorEstadoCompras(dato) {
            this.fechas = [];
            this.rangoFechas = [];
            $("#txt_busqueda_datatable").val("");
            if (dato == "todos") {
                this.radicaciones = this.radicacionesold;
                this.radicacionesEstadoold = this.radicacionesold;
                vue_global.ajax_datatable_peticion("table_radicaciones");

                return false;
            }

            var arrayItems = this.radicacionesold;
            const result = arrayItems.filter(
                (word) => word.gestionCompras == dato
            );
            this.radicaciones = result;
            this.radicacionesEstadoold = result;
            vue_global.ajax_datatable_peticion("table_radicaciones");
        },

        busquedaTable() {
            this.fechas = [];
            this.rangoFechas = [];
            const dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.radicaciones = this.radicacionesEstadoold;
                vue_global.ajax_datatable_peticion("table_radicaciones");
                return false;
            }
            if (this.radicacionesEstadoold.length == 0) {
                this.radicacionesEstadoold = this.radicaciones;
            }
            var personas = this.radicacionesEstadoold;
            // console.log('Personas', personas);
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

        Mostrar(id, accion) {
            $("#autoComplete").val("");
            $("#sel_proyecto").val(0).trigger("change");

            $("#Vidrios-Paneles_vista").removeClass("fade active show");
            $("#Accesorios_vista").removeClass("fade active show");
            $("#Perfiles_vista").removeClass("fade active show");
            $("#suministros_vista").removeClass("fade active show");
            $("#tapa_reposicion_vista").removeClass("fade active show");

            $("#btn_navegar_items_vista").addClass("active");
            $("#btn_navegar_accesorios_vista").removeClass("active");
            $("#btn_navegar_perfiles_vista").removeClass("active");
            $("#btn_navegar_vidrios_vista").removeClass("active");
            $("#btn_navegar_orden_reposicion_vista").removeClass("active");
            $("#btn_navegar_suministros_vista").removeClass("active");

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
                ok_comercial_automatico: "",
            }),
                $("#txt_a_seguimientos").removeClass("active show");
            $("#txt_a_adjuntos").removeClass("active show");
            $("#project-activities").removeClass("fade active show");
            $("#project-documents").removeClass("fade active show");
            $("#project-control").removeClass("fade active show");
            $("#txt_a_detalle").addClass("active show");
            $("#project-overview").addClass("fade active show");
            // alert("entro");
            var self = this;
            this.registroRadicado.id = id;
            vue_global.ajax_peticion("MostrarRadicado", this.registroRadicado, [
                (respuesta) => {
                    this.permisoEditarRadicado =
                        respuesta.puedeEditarRadicado === true;
                    for (var key in respuesta.radicadoData) {
                        if (this.registroRadicadoData.hasOwnProperty(key)) {
                            if (key == "fechaRadicacion") {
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

                    if (this.registroRadicadoData.idTipo == 4) {
                        $("#suministros_vista").addClass("fade active show");
                        this.ListarArchivosRadicacionSuministros();
                    } else if (this.registroRadicadoData.idTipo == 3) {
                        // $("#tapa_reposicion_vista").addClass("fade active show");
                        // $("#btn_navegar_orden_reposicion_vista").addClass("active");
                        // $("#btn_navegar_orden_reposicion_vista").click();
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
                    // self.registroRadicado.estadoFacturacion = respuesta.radicado.estadoFacturacion;
                    self.registroRadicado.estadoFacturacion =
                        respuesta.radicado.estadoFacturacion == 1
                            ? false
                            : true;
                    self.registroRadicado.radicadoMaterial =
                        respuesta.radicado.radicado_material_reponer;
                    self.registroRadicado.op =
                        respuesta.radicado.orden_produccion;
                    self.registroRadicado.pedidoVidrio =
                        respuesta.radicado.pedido_vidrio;
                    self.registroRadicado.descripcionOcurrido =
                        respuesta.radicado.descripcion_ocurrido;
                    self.registroRadicado.responsable =
                        respuesta.radicado.responsable;
                    self.registroRadicado.cargo = respuesta.radicado.cargo;
                    self.registroRadicado.quienReporta =
                        respuesta.radicado.quien_reporta;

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

                    // Eliminar select2 si ya existe
                    if ($("#sel_ref_vidrio").data("select2")) {
                        $("#sel_ref_vidrio").select2("destroy");
                    }

                    $("#sel_ref_vidrio").select2({
                        dropdownParent: $("#ModalVidrios"),
                    });

                    $("#div_main").css("display", "none");
                    if (accion != "ver" && !this.puedeEditarRadicado) {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "No tiene permisos para editar este radicado",
                            timer: 1500,
                        });
                        accion = "ver";
                    }
                    if (accion == "ver") {
                        this.bandera = "ver";
                        $(".accion").prop("disabled", true);
                        self.botonMostrar = "";
                        $("#div_detalles_vista").css("display", "");
                        $("#div_detalles").css("display", "none");

                        setTimeout(() => {
                            this.totalesItems = [];
                            this.ListarTotalItems();
                        }, 5000);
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

        Eliminar(id) {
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
                            "EliminarRadicado",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                    }).then((result) => {
                                        this.Listar(null);
                                    });
                                },
                            ]
                        );
                    }
                });
        },

        EliminarAdjuntoRadicado(id) {
            // this.registroObra.id = id;
            // console.log('doc rad',id);
            // if (this.TipoUser != "admin" && this.registro.estado != "" && this.TipoUser != "asistentecomercial") {
            //     this.NoAccion("permiso");
            //     return false;
            // }

            var registro = {
                id: id,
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
                    title: "¿Está seguro que desea eliminar este adjunto?",
                    text: "El adjunto se eliminará permanentemente",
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
                            "EliminarAdjuntoRadicado",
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
                                        this.ListarArchivosRadicacion();
                                    }
                                },
                            ]
                        );
                    }
                });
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

        ListarArchivosContratosCrear(id) {
            this.BtnMostrarRemisionCarpeta = false;
            this.adjuntos = [];
            this.listarAdjuntosIngenierias = [];
            this.adjuntosContrato = [];
            this.adjuntosRadicacionSuministros = [];

            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("ListarArchivosContratosCrear", registro, [
                (respuesta) => {
                    this.adjuntosContrato = respuesta.listarAdjuntosContrato;

                    console.log(id);
                    switch (id.toString()) {
                        case "9":
                            this.BtnMostrarRemisionCarpeta = true;
                            break;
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
                    $("#btn_subir_planos").css("display", "none");
                    switch (tipo.toString()) {
                        case "9":
                            this.BtnMostrarRemisionCarpeta = true;
                            this.BtnMostrarOrdenCarpeta = false;
                            break;
                        case "2":
                            $("#btn_subir_planos").css("display", "");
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
            //     ?
            //     : viewerBaseUrl;
            // $("#frame_vale").attr("src", $viewer + rutaUrl);
            // $("#iframeModal").modal("show");
        },

        Actualizar() {
            var self = this;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        self.CrearRadicado("actualizar");
                    }
                });
        },

        GuardarSeleccionarItemsContratos() {
            // Convierte en un array todos los items seleccionados, para poder enviarlos al controllador.
            var arrayCheck = JSON.stringify(this.radicados_items_seleccionados);
            var registro = {
                idRadicado: this.registroRadicado.id,
                arrayCheck: arrayCheck,
            };
            vue_global.ajax_peticion(
                "GuardarSeleccionarItemsContratos",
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
                            this.itemsContratos = [];
                            $("#modal_items").modal("hide");
                            this.ListarItemsRadicado();
                            //Quitar check "Seleccionar Todos" Items Contratos
                            document.getElementById(
                                "check_sel_todo"
                            ).checked = false;
                        }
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
                                    itemContrato.id == itemRadicado.id
                            );
                        }
                    );

                    nuevosItems.forEach((currentItem, index) => {
                        setTimeout(() => {
                            this.itemsContratosRadicados.push(currentItem);
                        }, index * 100); // 1000 milisegundos (1 segundo) de retraso por cada elemento
                    });
                },
            ]);
        },
        // accesorios
        vaciarCamposAccesorio() {
            this.registroAccesorio.referencia = "";
            this.registroAccesorio.fechaCrea = "";
            this.registroAccesorio.descripcion = "";
            this.registroAccesorio.cantidad = "";
            this.registroAccesorio.observaciones = "";
            this.registroAccesorio.totalPlanos = "";
        },

        vaciarCamposPerfil() {
            this.registroPerfil.referencia = "";
            this.registroPerfil.fechaCrea = "";
            this.registroPerfil.descripcion = "";
            this.registroPerfil.acabado = "";
            this.registroPerfil.longitud = "";
            this.registroPerfil.cantidad = "";
            this.registroPerfil.planos = "";
            this.registroPerfil.observaciones = "";
            $("#sel_acabado").val(0).trigger("change");
        },

        vaciarCamposVidrios() {
            this.registroVidrio.codigo = "";
            this.registroVidrio.fechaCrea = "";
            this.registroVidrio.tratamiento = "";
            this.registroVidrio.descripcion = "";
            this.registroVidrio.cantidad = "";
            this.registroVidrio.ancho = "";
            this.registroVidrio.alto = "";
            this.registroVidrio.tipoBordes = "NA";
            this.registroVidrio.planos = "NO";
            this.registroVidrio.per = "NO";
            this.registroVidrio.boq = "NO";
            this.registroVidrio.observaciones = "";
        },

        vaciarCamposPaneles() {
            this.registroVidrio.codigo = "";
            this.registroVidrio.referencia = "";
            this.registroVidrio.fechaCrea = "";
            this.registroVidrio.tratamiento = "";
            this.registroVidrio.descripcion = "";
            this.registroVidrio.cantidad = "";
            this.registroVidrio.ancho = "";
            this.registroVidrio.alto = "";
            this.registroVidrio.tipoBordes = "NA";
            this.registroVidrio.planos = "NO";
            this.registroVidrio.per = "NO";
            this.registroVidrio.boq = "NO";
            this.registroVidrio.observaciones = "";
        },

        NuevoAccesorio() {
            this.botonMostrarAccesorio = "Nuevo";
            this.accionMostrarAccesorio = true;
            this.vaciarCamposAccesorio();
            $("#sel_ref_accesorio").val(0).trigger("change");
            this.accesorios_adjuntos = [];
            // console.log("entroo");
            $("#ModalAccesorios").modal("show");
            $(".accionaccesorios").prop("disabled", false);
        },

        NuevoPerfil() {
            this.botonMostrarPerfil = "Nuevo";
            this.accionMostrarPerfiles = true;
            this.vaciarCamposPerfil();
            this.perfiles_adjuntos = [];
            // console.log("entroo");
            $("#ModalPerfiles").modal("show");
            $(".accionperfil").prop("disabled", false);
        },

        NuevoVidrios() {
            $(".sel_vidrio_modal").css("display", "");
            $("#sel_ref_vidrio").val(0).trigger("change");
            this.botonMostrarVidrio = "Nuevo";
            this.botonMostrarPanel = "Nuevo";
            this.accionMostrarVidrios = true;
            // console.log("entroo");
            this.vaciarCamposVidrios();

            this.ListarReferenciasRadicacion();
            $("#ModalVidrios").modal("show");
            $(".accionvidrio").prop("disabled", false);
            $("#txt_descripcion_vidrio_vista").css("display", "none");
        },

        NuevoPanel() {
            $("#sel_ref_vidrio_panel").val(0).trigger("change");
            this.botonMostrarPanel = "Nuevo";
            this.botonMostrarVidrio = "Nuevo";
            this.accionMostrarPaneles = true;
            // console.log("entroo");
            this.vaciarCamposPaneles();
            $("#ModalPaneles").modal("show");
            $(".accionpanel").prop("disabled", false);
        },

        ListarAccesoriosRadicado() {
            this.accesoriosRadicados = [];

            var registro = {
                idRadicado: this.registroRadicado.id,
            };
            vue_global.ajax_peticion("ListarAccesoriosRadicado", registro, [
                (respuesta) => {
                    this.accesoriosRadicados = respuesta.accesoriosRadicados;
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion("table_accesorios");
                    });
                },
            ]);
        },

        CrearAccesorioRadicado() {
            this.registroAccesorio.idRadicacion = this.registroRadicado.id;
            if (
                this.registroAccesorio.referencia == "" ||
                this.registroAccesorio.referencia == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese referencia",
                    timer: 1500,
                });
                return false;
            }
            if (
                this.registroAccesorio.cantidad == "" ||
                this.registroAccesorio.cantidad == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese cantidad",
                    timer: 1500,
                });
                return false;
            }
            vue_global.ajax_archivos_multiples_peticion(
                "CrearAccesorioRadicado",
                "fileAccesorios",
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
                            $("#ModalAccesorios").modal("hide");
                            this.ListarAccesoriosRadicado();
                        }
                    },
                ]
            );
        },

        MostrarAccesorioRadicado(id, accion) {
            console.warn("entro accesorio");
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
        ActualizarAccesorioRadicado() {
            this.registroAccesorio.idRadicacion = this.registroRadicado.id;
            var self = this;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        if (
                            this.registroAccesorio.referencia == "" ||
                            this.registroAccesorio.referencia == null
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese referencia",
                                timer: 1500,
                            });
                            return false;
                        }
                        if (
                            this.registroAccesorio.cantidad == "" ||
                            this.registroAccesorio.cantidad == null
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese cantidad",
                                timer: 1500,
                            });
                            return false;
                        }
                        vue_global.ajax_archivos_multiples_peticion(
                            "ActualizarAccesorioRadicado",
                            "fileAccesorios",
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
                                        $("#ModalAccesorios").modal("hide");
                                        this.ListarAccesoriosRadicado();
                                        // this.registro.id = respuesta.idCreacion;
                                        // this.registroAdjunto.idContrato = respuesta.idCreacion;
                                    }
                                },
                            ]
                        );
                    }
                });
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
        //perfiles
        ListarPerfilesRadicado() {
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
        CrearPerfilRadicado() {
            this.registroPerfil.idRadicacion = this.registroRadicado.id;

            var referencia = $("#sel_ref_perfiles").val();
            this.registroPerfil.referencia = referencia;

            if (
                this.registroPerfil.referencia == "" ||
                this.registroPerfil.referencia == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese referencia",
                    timer: 1500,
                });
                return false;
            }

            if (
                this.registroPerfil.cantidad == "" ||
                this.registroPerfil.cantidad == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese cantidad",
                    timer: 1500,
                });
                return false;
            }

            this.registroPerfil.idAcabado = $("#sel_acabado").val();
            vue_global.ajax_archivos_multiples_peticion(
                "CrearPerfilRadicado",
                "fileperfiles",
                this.registroPerfil,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            this.ListarPerfilesRadicado();
                            $("#ModalPerfiles").modal("hide");
                        }
                    },
                ]
            );
        },
        MostrarPerfilRadicado(id, accion) {
            var self = this;
            this.registroPerfil.id = id;
            vue_global.ajax_peticion(
                "MostrarPerfilRadicado",
                this.registroPerfil,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.ListarArchivosPerfilesRadicado(id);
                            this.registroPerfil.referencia =
                                respuesta.perfil.referencia;
                            $("#sel_ref_perfiles")
                                .val(respuesta.perfil.referencia)
                                .trigger("change");
                            this.registroPerfil.fechaCrea =
                                respuesta.perfil.fechaCrea;
                            this.registroPerfil.descripcion =
                                respuesta.perfil.descripcion;
                            this.registroPerfil.acabado =
                                respuesta.perfil.acabado;
                            this.registroPerfil.longitud =
                                respuesta.perfil.longitud;
                            this.registroPerfil.cantidad =
                                respuesta.perfil.cantidad;
                            this.registroPerfil.planos =
                                respuesta.perfil.planos;
                            this.registroPerfil.observaciones =
                                respuesta.perfil.observaciones;

                            $("#fileperfiles").val("");
                            $("#sel_acabado")
                                .val(respuesta.perfil.idAcabado)
                                .trigger("change");
                            $("#ModalPerfiles").modal("show");
                            switch (accion) {
                                case "editar":
                                    self.botonMostrarPerfil = "Mostrar";
                                    $(".accionperfil").prop("disabled", false);
                                    self.accionMostrarPerfiles = true;
                                    break;
                                case "ver":
                                    self.botonMostrarPerfil = "Ver";
                                    $(".accionperfil").prop("disabled", true);
                                    self.accionMostrarPerfiles = false;
                                    break;
                            }
                        }
                    },
                ]
            );
        },
        ActualizarPerfilRadicado() {
            this.registroPerfil.idRadicacion = this.registroRadicado.id;
            var self = this;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.registroPerfil.idRadicacion =
                            this.registroRadicado.id;

                        var referencia = $("#sel_ref_perfiles").val();
                        this.registroPerfil.referencia = referencia;

                        if (
                            this.registroPerfil.referencia == "" ||
                            this.registroPerfil.referencia == null
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese referencia",
                                timer: 1500,
                            });
                            return false;
                        }
                        if (
                            this.registroPerfil.cantidad == "" ||
                            this.registroPerfil.cantidad == null
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese cantidad",
                                timer: 1500,
                            });
                            return false;
                        }
                        this.registroPerfil.idAcabado = $("#sel_acabado").val();
                        vue_global.ajax_archivos_multiples_peticion(
                            "ActualizarPerfilRadicado",
                            "fileperfiles",
                            this.registroPerfil,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarPerfilesRadicado();
                                        $("#ModalPerfiles").modal("hide");
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        EliminarPerfilRadicado(id) {
            this.registroPerfil.id = id;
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
                            "EliminarPerfilRadicado",
                            this.registroPerfil,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarPerfilesRadicado();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        //vidrios-paneles
        ListarVidriosPanelesRadicado() {
            // this.VidriosPanelesRadicados = [];

            var registro = {
                idRadicado: this.registroRadicado.id,
                tipo_opcion: this.registroVidrio.tipo_opcion,
            };

            vue_global.ajax_peticion("ListarVidriosPanelesRadicado", registro, [
                (respuesta) => {
                    this.VidriosPanelesRadicados =
                        respuesta.VidriosPanelesRadicados;
                    vue_global.ajax_datatable_peticion("table_vidrios");
                },
            ]);
        },
        CrearVidriosPaneleRadicado() {
            this.registroVidrio.idRadicacion = this.registroRadicado.id;
            let idReferencia = "";

            var tipo_opcion = this.registroVidrio.tipo_opcion;
            console.log(tipo_opcion);

            setTimeout(() => {
                if (tipo_opcion == "1") {
                    idReferencia = $("#sel_ref_vidrio").val();
                } else if (tipo_opcion == "2") {
                    idReferencia = $("#sel_ref_vidrio_panel").val();
                }
            }, 100);

            setTimeout(() => {
                console.log(idReferencia);

                this.registroVidrio.referencia = idReferencia;

                if (
                    this.registroVidrio.referencia == "" ||
                    this.registroVidrio.referencia == null
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor ingrese Referencia",
                        timer: 1500,
                    });
                    return false;
                }
                if (
                    this.registroVidrio.cantidad == "" ||
                    this.registroVidrio.cantidad == null
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor ingrese cantidad",
                        timer: 1500,
                    });
                    return false;
                }

                var eleccion = this.registroVidrio.tipo_opcion;
                var idArchivo = "";

                switch (eleccion) {
                    case "1":
                        idArchivo = "filevidrios";
                        break;
                    case "2":
                        idArchivo = "filepaneles";
                        break;
                }

                vue_global.ajax_archivos_multiples_peticion(
                    "CrearVidriosPaneleRadicado",
                    idArchivo,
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
                                $("#ModalVidrios").modal("hide");
                                $("#ModalPaneles").modal("hide");
                            }
                        },
                    ]
                );
            }, 500);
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
                                    // $("#sel_ref_vidrio").val(respuesta.vidrio.codigo).trigger("change");
                                    $("#sel_ref_vidrio")
                                        .val(
                                            respuesta.vidrio
                                                .id_maestra_referencia_contrato_vidrio
                                        )
                                        .trigger("change");
                                    $("#txt_descripcion_vidrio_vista").css(
                                        "display",
                                        ""
                                    );
                                    $("#ModalVidrios").modal("show");
                                    $(".sel_vidrio_modal").css(
                                        "display",
                                        "none"
                                    );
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
                                    $(".sel_vidrio_modal").css("display", "");
                                    $("#txt_descripcion_vidrio_vista").css(
                                        "display",
                                        "none"
                                    );
                                    self.accionMostrarVidrios = true;
                                    self.accionMostrarPaneles = true;
                                    break;
                                case "ver":
                                    self.botonMostrarVidrio = "Ver";
                                    $(".accionvidrio").prop("disabled", true);
                                    $(".sel_vidrio_modal").css(
                                        "display",
                                        "none"
                                    );
                                    self.accionMostrarVidrios = false;
                                    self.accionMostrarPaneles = false;
                                    break;
                            }
                        }
                    },
                ]
            );
        },
        ActualizarVidriosPaneleRadicado() {
            var self = this;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.registroVidrio.idRadicacion =
                            this.registroRadicado.id;

                        if (this.registroVidrio.tipo_opcion == "1") {
                            idReferencia = $("#sel_ref_vidrio").val();
                        } else if (this.registroVidrio.tipo_opcion == "2") {
                            idReferencia = $("#sel_ref_vidrio_panel").val();
                        }
                        this.registroVidrio.referencia = idReferencia;
                        if (
                            this.registroVidrio.referencia == "" ||
                            this.registroVidrio.referencia == null
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese referencia",
                                timer: 1500,
                            });
                            return false;
                        }
                        if (
                            this.registroVidrio.cantidad == "" ||
                            this.registroVidrio.cantidad == null
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese cantidad",
                                timer: 1500,
                            });
                            return false;
                        }

                        var eleccion = this.registroVidrio.tipo_opcion;
                        var idArchivo = "";
                        switch (eleccion) {
                            case "1":
                                idArchivo = "filevidrios";
                                break;
                            case "2":
                                idArchivo = "filepaneles";
                                break;
                        }

                        vue_global.ajax_archivos_multiples_peticion(
                            "ActualizarVidriosPaneleRadicado",
                            idArchivo,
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
                                        $("#ModalVidrios").modal("hide");
                                        $("#ModalPaneles").modal("hide");
                                        // this.registro.id = respuesta.idCreacion;
                                        // this.registroAdjunto.idContrato = respuesta.idCreacion;
                                    }
                                },
                            ]
                        );
                    }
                });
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

        scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: "smooth",
            });
            // console.log("scroll");
        },

        GenerarOkComercial(id) {
            var registro = {
                id: id,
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
                    title: "¿Está seguro que desea aprobar el radicado?",
                    text: "Se generará el Ok Comercial",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Aprobar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "GenerarOkComercial",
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
                                        this.Listar(null);
                                        // $("#btn_ok_comercial").css("display", "none");
                                        this.registroRadicadoData.estado = 5;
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
                                                const valorNumerico =
                                                    objeto[key];
                                                if (
                                                    valorNumerico >= 1 &&
                                                    valorNumerico <= 12
                                                ) {
                                                    objeto[key] =
                                                        meses[valorNumerico];
                                                }
                                            }
                                        }
                                        for (var key in respuesta.confirmaciones) {
                                            if (
                                                this.confirmaciones.hasOwnProperty(
                                                    key
                                                )
                                            ) {
                                                this.confirmaciones[key] =
                                                    respuesta.confirmaciones[
                                                        key
                                                    ];
                                            }
                                        }

                                        if (
                                            this.registroRadicadoData.idTipo ==
                                            1
                                        ) {
                                            this.EnvioCorreoRoleCompras(
                                                "comercial"
                                            );
                                        } else {
                                            if (
                                                this.registroRadicadoData
                                                    .idLinea != 2 &&
                                                this.registroRadicadoData
                                                    .idLinea != 6
                                            ) {
                                                this.GenerarOkTecnico(
                                                    this.registroRadicadoData
                                                        .idRadicado
                                                );
                                            }
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        GenerarOkTecnico(id) {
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
                    title: "¡Ok Técnico!",
                    text: "Por favor selecione el proceso al que debe seguir el radicado",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    showDenyButton: true,
                    confirmButtonText: "Ingeniería",
                    denyButtonText: "Compras",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (!result.isDismissed) {
                        var registro = {
                            id: id,
                            enviado: result.isConfirmed
                                ? 1
                                : result.isDenied
                                ? 2
                                : null,
                        };

                        vue_global.ajax_peticion("GenerarOkTecnico", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    this.Listar(null);
                                    // this.Mostrar();
                                    // $("#btn_ok_tecnico").css("display", "none");
                                    this.registroRadicadoData.estado = 1;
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
                                            if (
                                                valorNumerico >= 1 &&
                                                valorNumerico <= 12
                                            ) {
                                                objeto[key] =
                                                    meses[valorNumerico];
                                            }
                                        }
                                    }
                                    for (var key in respuesta.confirmaciones) {
                                        if (
                                            this.confirmaciones.hasOwnProperty(
                                                key
                                            )
                                        ) {
                                            this.confirmaciones[key] =
                                                respuesta.confirmaciones[key];
                                        }
                                    }

                                    this.EnvioCorreoRoleCompras("oktecnico");

                                    let consecutivoRadicado =
                                        respuesta.consecutivoRadicado;

                                    if (respuesta.envio == 2) {
                                        this.ActualizarRadicadoCompras(
                                            id,
                                            consecutivoRadicado
                                        );
                                    }
                                }
                            },
                        ]);
                    }
                });
        },

        GenerarOkCompras(id) {
            var registro = {
                id: id,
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
                    title: "¿Está seguro que desea finalizar?",
                    text: "Se generará el Ok Compras",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Finalizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("GenerarOkCompras", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    this.volverMain();
                                    this.Listar(null);
                                }
                            },
                        ]);
                    }
                });
        },

        AnularRadicado(id) {
            var registro = {
                id: id,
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
                    title: "¿Está seguro que desea anular el radicado?",
                    text: "Se generará la anulación del radicado",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Anular!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("AnularRadicado", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    this.Listar(null);
                                    this.registroRadicadoData.estado = 6;

                                    this.$refs.compItemsContratosRadicados.forEach(
                                        (comp) => {
                                            // console.log('comp', comp.radioTipoPago, comp.item.idItemContrato);

                                            let registroAnular = {
                                                id: comp.idSeguimientoUI,
                                                idRadicado: id,
                                                idItemContrato:
                                                    comp.item.idItemContrato,
                                            };

                                            vue_global.ajax_peticion(
                                                "AnularItemRadicado",
                                                registroAnular,
                                                [(respuesta) => {}]
                                            );
                                        }
                                    );
                                }
                            },
                        ]);
                    }
                });
        },
        // formatearFechas(fecha) {
        //     if (fecha == undefined) {
        //         return "";
        //     }
        //     var meses = {
        //         "01": "Jan",
        //         "02": "Feb",
        //         "03": "Mar",
        //         "04": "Apr",
        //         "05": "May",
        //         "06": "Jun",
        //         "07": "Jul",
        //         "08": "Aug",
        //         "09": "Sep",
        //         10: "Oct",
        //         11: "Nov",
        //         12: "Dec",
        //     };
        //     var partes = fecha.split("-");
        //     var anio = partes[0];
        //     var mes = meses[partes[1]];
        //     var dia = partes[2];
        //     return dia + " " + mes + ", " + anio;
        // },
        formatearFechas(fecha) {
            if (!fecha) return "";
            fecha = String(fecha);
            // Si la fecha incluye hora, solo toma la parte de la fecha
            var partesFecha = fecha.split(" ")[0]; // Toma solo la parte de la fecha antes de la hora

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

            var partes = partesFecha.split("-");
            var anio = partes[0];
            var mes = meses[partes[1]];
            var dia = partes[2];
            return dia + " " + mes + ", " + anio;
        },
        NuevoSeguimientoRadicado() {
            $("#ModalSeguimientos").modal("show");
            console.log("modal");
            //this.vaciarCamposSeguimiento();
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
            var tipoSeguimiento = $("#sel_tipo_seguimiento").val();
            this.registroSeguimiento.idRadicado = this.registroRadicado.id;
            this.registroSeguimiento.tipoSeguimiento = tipoSeguimiento;
            if (tipoSeguimiento == 2) {
                var responsable = $("#sel_responsable_seguimiento").val();
                this.registroSeguimiento.idResponsable = responsable;
            }
            var file_imagen = "file_imagen_seguimiento";
            vue_global.ajax_archivo_peticion(
                "GuardarSeguimientoRadicado",
                file_imagen,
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
                            var asunto = "Nuevo seguimiento Radicación";
                            var destinatariosArray =
                                respuesta.arrayCorreosContratos;
                            var nombreCrea = respuesta.nombreCrea;
                            var comentario = respuesta.comentario;
                            var codigoContrato = respuesta.codigoContrato;
                            // destinatariosArray = [
                            //     "heynerlbr@gmail.com",
                            //     "derinjos2436@hotmail.com",
                            // ];

                            this.EnvioCorreoSeguimientoContrato(
                                destinatariosArray,
                                asunto,
                                codigoContrato,
                                nombreCrea,
                                comentario
                            );

                            // let tipoNotificacion = 'alerta';
                            // let tituloNotificacion = 'Nuevo seguimiento';
                            // let mensajeNotificacion = `Se creo un nuevo radicado con el consecutivo ${consecutivoRadicado} para la obra ${nombreObra}`;
                            // let modulo = 'radicado';

                            // vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray);

                            //this.vaciarCamposSeguimiento();
                            $("#ModalSeguimientos").modal("hide");
                            this.listarSeguimientos();
                        }
                    },
                ]
            );
        },
        mostrarRegistros() {
            // console.log(this.saldosM2);
            // Aquí puedes hacer lo que necesites con el array de registros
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
                        this.adjuntosContrato =
                            respuesta.listarAdjuntosContrato;
                        this.adjuntosRadicado = [];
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
                    },
                ]
            );
        },
        volverCarpetasArchivos() {
            $("#div_archivos_datos").css("display", "none");
            $("#folderlist-data").css("display", "");
        },
        //Esta funcion Selecciona todos los ITEMS de los contratos, Ejecutando en cada componente la funcion "ElegirItemContrato()"
        ejecutarElegirItemContratoEnTodos() {
            // console.log($("#check_sel_todo").val());
            for (let ref in this.$refs) {
                if (ref.startsWith("card-")) {
                    // Acceder al primer elemento del array para obtener el componente
                    let componente = this.$refs[ref][0];
                    if (typeof componente.ElegirItemContrato == "function") {
                        componente.ElegirItemContrato();
                    } else {
                        // console.warn(
                        //     `El componente con ref ${ref} no tiene el método ElegirItemContrato`
                        // );
                    }
                }
            }
        },
        calcularValorRadicado() {
            let suma = 0;
            let descuento = 0;

            // Si no hay items seleccionados, el valor radicado es 0
            if (this.itemsContratosRadicados.length == 0) {
                this.registroRadicado.valorRadicado = 0;
                this.registroRadicadoData.valorRadicado = 0;
                this.registroRadicado.valorRadicadoTotal = "0,00";
                this.registroRadicadoData.valorRadicadoTotal = "0,00";
                return {
                    subtotal: 0,
                    total: 0,
                };
            }

            this.$refs.compItemsContratosRadicados.forEach((comp) => {
                if (comp.estado == true && comp.item.idLinea != 6) {
                    if (comp.radioTipoPago == 1) {
                        let porcentajeDescuentoItem =
                            comp.item.porcentaje_descuento;
                        let descuentoItem =
                            (porcentajeDescuentoItem / 100) *
                            Number(comp.valorItemxArea);

                        descuento += descuentoItem;
                        suma += Number(comp.valorItemxArea);
                    } else if (comp.radioTipoPago == 2) {
                        let porcentajeDescuentoItem =
                            comp.item.porcentaje_descuento;
                        let descuentoItem =
                            (porcentajeDescuentoItem / 100) *
                            Number(comp.valorItemxCantidad);

                        descuento += descuentoItem;
                        suma += Number(comp.valorItemxCantidad);
                    }
                }

                if (comp.estado == true && comp.item.idLinea == 6) {
                    let valor_descuento_item = comp.item.porcentaje_descuento;
                    let total =
                        (valor_descuento_item / 100) *
                        Number(comp.valorItemxCantidad);

                    suma += total;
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

            // PRIMERO se aplica el descuento al total de los items
            suma = suma - descuento;

            // Luego se aplica el AIU
            suma = suma + (suma * aiu) / 100;

            this.registroRadicado.valorRadicadoTotal =
                this.formatear_numeros(suma);
            this.registroRadicadoData.valorRadicadoTotal =
                this.formatear_numeros(suma);

            return {
                subtotal: subtotal,
                total: suma,
            };
        },

        CalcularTotalDescuento() {
            if (
                !this.$refs.compItemsContratosRadicados ||
                !Array.isArray(this.$refs.compItemsContratosRadicados)
            ) {
                return; // No hacer nada si no existe o no es un array
            }

            let descuento = 0;
            let suma = 0;

            this.$refs.compItemsContratosRadicados.forEach((comp) => {
                if (
                    comp.estado == true &&
                    comp.item.idLinea != 6 &&
                    comp.item.idLinea != 2
                ) {
                    if (comp.item.tipoLiquidacion == 1) {
                        let porcentajeDescuentoItem =
                            comp.item.porcentaje_descuento;
                        let descuentoItem =
                            (porcentajeDescuentoItem / 100) *
                            Number(comp.valorItemxArea);

                        descuento += descuentoItem;
                        suma += Number(comp.valorItemxArea);
                    } else if (comp.item.tipoLiquidacion == 2) {
                        let porcentajeDescuentoItem =
                            comp.item.porcentaje_descuento;
                        let descuentoItem =
                            (porcentajeDescuentoItem / 100) *
                            Number(comp.valorItemxCantidad);

                        descuento += descuentoItem;
                        suma += Number(comp.valorItemxCantidad);
                    }
                }

                if (
                    comp.estado == true &&
                    (comp.item.idLinea == 6 || comp.item.idLinea == 2)
                ) {
                    let valor_descuento_item = comp.item.porcentaje_descuento;
                    let total =
                        (valor_descuento_item / 100) *
                        Number(comp.valorItemxCantidad);
                    descuento += total;

                    suma += total;
                }
            });

            return this.formatear_numeros(descuento);
        },

        milesNumerosConDecimales(numero) {
            if (numero == "" || numero == null || numero == undefined) {
                return numero;
            }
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
        revertirFormatoNumero(
            numero,
            decimalSeparator = ",",
            thousandSeparator = "."
        ) {
            // Validaciones básicas
            if (
                numero == null ||
                numero == undefined ||
                numero == "" ||
                (typeof numero != "string" && typeof numero != "number")
            ) {
                return null;
            }

            // Si ya es numérico no se reformatea (quitar "." rompería los decimales)
            if (typeof numero === "number") {
                return numero;
            }

            // Convertir a string
            let numeroStr = String(numero);
            // Elimina todos los separadores de miles
            let noCommas = numeroStr.replace(
                new RegExp("\\" + thousandSeparator, "g"),
                ""
            );
            // Reemplaza el separador decimal con un punto (si es diferente)
            let standardNumber = noCommas.replace(decimalSeparator, ".");
            // Convierte la cadena a un número y devuélvela
            return parseFloat(standardNumber);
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
            if (horas == 0) horas = 12;
            // alert(`${String(horas).padStart(2, '0')}:${String(minutos).padStart(2, '0')} ${periodo}`);
            return `${String(horas).padStart(2, "0")}:${String(
                minutos
            ).padStart(2, "0")} ${periodo}`;
        },
        convertirADosDigitos(numero) {
            return String(numero).padStart(2, "0");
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

                    break;
                case "accesorios":
                    $("#btn_nuevo_accesorios").css("display", "");

                    break;
                case "perfiles":
                    $("#btn_nuevo_perfiles").css("display", "");

                    break;
                case "vidrios":
                    $("#btn_nuevo_vidrios").css("display", "");
                    this.nombreTab = "Vidrios";
                    this.listarVidriosxContrato();
                    this.registroVidrio.tipo_opcion = "1";
                    this.ListarVidriosPanelesRadicado();

                    break;
                case "paneles":
                    this.nombreTab = "Paneles";
                    $("#btn_nuevo_panel").css("display", "");
                    this.registroVidrio.tipo_opcion = "2";
                    this.ListarVidriosPanelesRadicado();

                    break;

                default:
                    $("#btn_nuevo_items").css("display", "none");
                    $("#btn_nuevo_accesorios").css("display", "none");
                    $("#btn_nuevo_perfiles").css("display", "none");
                    $("#btn_nuevo_vidrios").css("display", "none");
                    $("#btn_nuevo_panel").css("display", "none");
                    break;
            }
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

        ActualizarValoresRadicadoTotales() {
            var idRadicado = this.registroRadicado.id;
            var idContrato = this.registroRadicado.idContrato;
            var registro = {
                idRadicado: idRadicado,
                idContrato: idContrato,
            };
            vue_global.ajax_peticion(
                "ActualizarValoresRadicadoTotales",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.registroRadicadoData.valorRadicadoTotal =
                                respuesta.valorRadicadoTotal;
                        }
                    },
                ]
            );
        },

        async EnvioCorreoRoleCompras(lugar) {
            try {
                var destinatariosArray = [];

                var nombreTercero = "";
                var nombreObra = "";
                var radicado = "Sin asignar";
                var tipo = "";

                // Obtener el array de correos de forma asíncrona
                const respuesta = await vue_global.ajax_peticion_async(
                    "getCorreosCompras",
                    null
                );

                // Procesar la respuesta para obtener el array de correos
                var arrayCorreosRoleCompras = respuesta.arrayCorreosRoleCompras;

                // if (arrayCorreosRoleCompras.length == 0) {
                // arrayCorreosRoleCompras = ["heynerlbr@gmail.com"];
                // }
                const respuestaContrato = await vue_global.ajax_peticion_async(
                    "getInformacionRadicado",
                    this.registroRadicado
                );

                //  return false;
                var datosContrato = respuestaContrato.radicadoData;
                nombreTercero = datosContrato.cliente;
                nombreObra = datosContrato.obra;
                var idTipo = datosContrato.idTipo;

                var lugar = lugar;

                switch (idTipo) {
                    case 1:
                        tipo = "Fabricación";
                        break;
                    case 2:
                        tipo = "Requisición";
                        break;
                    case 3:
                        tipo = "Reposición";
                        break;
                    case 4:
                        tipo = "Suministros";
                        break;
                }

                if (lugar == "comercial" && idTipo != 4) {
                    return false;
                }

                if (lugar == "oktecnico" && idTipo == 4) {
                    return false;
                }
                // idTipo == 1Fabricación
                // idTipo == 2Requisición
                // idTipo == 3Reposición
                // idTipo == 4Suministros

                if (
                    datosContrato.codigoRadicado != null &&
                    datosContrato.codigoRadicado != ""
                ) {
                    radicado = datosContrato.codigoRadicado;
                }

                var asunto = "";
                var estado = "";
                let tituloNotificacion = "";
                switch (lugar) {
                    case "oktecnico":
                        asunto = `Ok tecnico en el radicado ${radicado}`;
                        estado = "Ok tecnico";
                        tituloNotificacion = `Ok tecnico ${radicado}`;
                        break;
                    case "comercial":
                        estado = "Ok tecnico";
                        asunto = `Ok comercial en el radicado ${radicado}`;
                        tituloNotificacion = `Ok comercial ${radicado}`;
                        break;

                    default:
                        asunto = "Cambio de estado en el radicado";
                        break;
                }

                var CuerpoMensaje = `<p>Te informamos que el radicado ${radicado} cambio de estado a ${estado}  </p>
                            <p><strong>Cliente: </strong> ${nombreTercero}</p>
                            <p><strong>Obra: </strong> ${nombreObra}</p>
                            <p><strong>Tipo : </strong> ${tipo}</p>`;

                console.warn("arrayCorreosRoleCompras", destinatariosArray);
                vue_global.enviar_correo_estandar(
                    destinatariosArray,
                    asunto,
                    CuerpoMensaje
                );

                var descripcion = `Cambio de estado radicado ${radicado}. Cliente: ${nombreTercero}, Obra: ${nombreObra}, Tipo : ${tipo}.`;
                vue_global.CrearMensajeSmsGlobal(
                    destinatariosArray,
                    descripcion
                );

                let tipoNotificacion = "alerta";
                let mensajeNotificacion = `Cambio de estado radicado ${radicado} a ${estado}.`;
                let modulo = "radicado";
                let idRegistro = this.registroRadicado.id;

                vue_global.nueva_notificacion(
                    tipoNotificacion,
                    tituloNotificacion,
                    mensajeNotificacion,
                    modulo,
                    arrayCorreosRoleCompras,
                    idRegistro
                );
            } catch (error) {
                console.error("Error en EnvioCorreoRoleCompras:", error);
            }
        },

        EnvioCorreoSeguimientoContrato(
            destinatariosArray,
            asunto,
            codigoContrato,
            nombreTercero,
            comentario
        ) {
            var CuerpoMensaje = `<p>Te informamos de un nuevo seguimiento en el radicado </p>
            <p>${codigoContrato}</p>
            <p><strong>Usuario: </strong> ${nombreTercero}</p>
            <p><strong>Seguimiento: </strong> ${comentario}</p>`;

            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );

            var descripcion = `Nuevo seguimiento ${codigoContrato}. Cliente: ${nombreTercero}`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray, descripcion);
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

        ListarAdjuntosIngenieria(tipo) {
            let registro = {
                id_radicacion: this.registroRadicado.id,
                tipo_documento: tipo,
            };
            vue_global.ajax_peticion("ListarAdjuntosIngenieria", registro, [
                (respuesta) => {
                    this.adjuntosRadicado = [];
                    this.adjuntosContrato = [];
                    this.adjuntos = [];
                    this.listarAdjuntosIngenierias =
                        respuesta.listarAdjuntosIngenierias;
                },
            ]);
        },

        calcularValorRadicadoCondescuentos() {
            // let registro = {
            //     id_radicacion: this.registroRadicado.id,
            // }

            console.log(this.registroRadicado);
            vue_global.ajax_peticion(
                "calcularValorRadicadoCondescuentos",
                this.registroRadicado,
                [
                    (respuesta) => {
                        console.log(respuesta);

                        if (respuesta.Tipo == "success") {
                            this.registroRadicado.ValorRadicadoTotalConDescuentos =
                                respuesta.ValorRadicadoTotalConDescuentos;
                        }
                    },
                ]
            );
        },

        ListarArchivosAccesoriosRadicado(idAccesorio) {
            var registro = {
                idAccesorio: idAccesorio,
            };
            vue_global.ajax_peticion(
                "ListarArchivosAccesoriosRadicado",
                registro,
                [
                    (respuesta) => {
                        this.accesorios_adjuntos =
                            respuesta.accesorios_adjuntos;
                    },
                ]
            );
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
        eliminarArchivoModuloRadicado(id, tabla) {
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
                        var registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "eliminarArchivoModuloRadicado",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        switch (tabla) {
                                            case "accesorios":
                                                this.ListarArchivosAccesoriosRadicado(
                                                    this.registroAccesorio.id
                                                );
                                                break;

                                            case "perfiles":
                                                this.ListarArchivosPerfilesRadicado(
                                                    this.registroPerfil.id
                                                );
                                                break;

                                            case "vidrios":
                                                this.ListarArchivosVidriosPanlesRadicado();
                                                break;
                                            case "paneles":
                                                this.ListarArchivosVidriosPanlesRadicado();
                                                break;
                                            case "orden":
                                                this.ListarAdjuntosXtipoDocumentoRadicacion(
                                                    this.idOrdenCarpeta
                                                );
                                                break;
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ListarArchivosPerfilesRadicado(idPerfil) {
            var registro = {
                idPerfil: idPerfil,
            };
            vue_global.ajax_peticion(
                "ListarArchivosPerfilesRadicado",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.perfiles_adjuntos =
                                respuesta.perfiles_adjuntos;
                        }
                    },
                ]
            );
        },

        ValidarOrdenesRadicacion() {
            let ordenes_radicacion_error = [];

            // Check if there are components to validate
            if (
                this.$refs.compItemsContratosRadicados &&
                this.$refs.compItemsContratosRadicados.length > 0
            ) {
                this.$refs.compItemsContratosRadicados.forEach((comp) => {
                    if (
                        comp.item.formato_cotizacion != 2 &&
                        (!comp.registroOrdenRadicacion.checkVistoPor ||
                            !comp.registroOrdenRadicacion.checkMedidoPor ||
                            !comp.registroOrdenRadicacion.checkAbreHacia ||
                            !comp.registroOrdenRadicacion.checkPisaVidrio ||
                            !comp.registroOrdenRadicacion.checkVano ||
                            !comp.registroOrdenRadicacion.checkAlfajia ||
                            !comp.registroOrdenRadicacion.cerradura ||
                            !comp.registroOrdenRadicacion.longitudManija ||
                            !comp.registroOrdenRadicacion.checkDesague)
                    ) {
                        ordenes_radicacion_error.push(comp.item.campo2);
                    }
                });
            }

            return ordenes_radicacion_error;
        },

        ValidarTipoLiquidación() {
            let tipo_liquidacion_error = [];

            if (
                this.$refs.compItemsContratosRadicados &&
                this.$refs.compItemsContratosRadicados.length > 0
            ) {
                this.$refs.compItemsContratosRadicados.forEach((comp) => {
                    if (comp.radioTipoPago != 1 && comp.radioTipoPago != 2) {
                        tipo_liquidacion_error.push(comp.item.campo2);
                    }
                });
            }

            return tipo_liquidacion_error;
        },

        filtrarPanelesTratamiento(dato) {
            var datos = this.referencia_paneles_DB_s;

            let tratamientoFiltrado = datos
                .filter((item) => item.descripcion.includes(dato))
                .find((item) => item.descripcion.includes(dato));

            console.log(tratamientoFiltrado);
            this.registroVidrio.tratamiento = tratamientoFiltrado.tratamiento;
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

        CrearAdjuntoOrdenCarpetaRadicado() {
            var registro = {
                idTipoDocumento: this.idOrdenCarpeta,
                idRadicacion: this.registroRadicado.id,
            };
            this.mostrarMensajeDeCarga();
            vue_global.ajax_archivos_multiples_peticion(
                "CrearAdjuntoOrdenCarpetaRadicado",
                "fileordenescarpetas",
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
                            $("#ModalOrdenesCarpetas").modal("hide");
                            this.ListarAdjuntosXtipoDocumentoRadicacion(
                                this.idOrdenCarpeta
                            );
                            setTimeout(() => {
                                Swal.close();
                            }, 1000);
                        }
                    },
                ]
            );
        },
        vaciarCamposOrdenCarpeta() {
            $("#fileordenescarpetas").val("");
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

        ActualizarRadicadoCompras(idRadicado, consecutivoRadicado) {
            var registro = {
                id: idRadicado,
            };
            vue_global.ajax_peticion("ActualizarRadicadoCompras", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        var correosResponsables = respuesta.correosResponsables;
                        var asunto = respuesta.asunto;
                        var cuerpoHmtl = respuesta.cuerpoHmtl;

                        if (correosResponsables.length > 0) {
                            vue_global.enviar_correo_estandar(
                                correosResponsables,
                                asunto,
                                cuerpoHmtl
                            );
                            // var descripcion=`Nuevo seguimiento ${codigoContrato}. Cliente: ${nombreTercero}`;
                            vue_global.CrearMensajeSmsGlobal(
                                destinatariosArray,
                                asunto
                            );

                            let tipoNotificacion = "alerta";
                            let tituloNotificacion = asunto;
                            let mensajeNotificacion = `Se ha habilitado el radicado ${consecutivoRadicado} para gestionar.`;
                            let modulo = "radicado";

                            vue_global.nueva_notificacion(
                                tipoNotificacion,
                                tituloNotificacion,
                                mensajeNotificacion,
                                modulo,
                                destinatariosArray
                            );
                        }
                    }
                },
            ]);
        },

        nuevoAdjunto() {
            $(".dropify-clear").click();
        },

        GuardarArchivoPlanos() {
            let registro = {
                id_radicacion: this.registroRadicado.id,
                tipo_documento: "2",
            };

            var archivo = "file_imagen";
            vue_global.ajax_archivo_peticion(
                "guardarArchivoIngenieria",
                archivo,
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
                            $("#ModalArchivo").modal("hide");
                            $(".dropify-clear").click();
                            this.ListarAdjuntosIngenieria(2);
                        }
                    },
                ]
            );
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
        FiltrarRadicadosPorFecha() {
            this.rangoFechas = [];
            $("#txt_busqueda_datatable").val("");
            this.rangoFechas = this.ConvertirFecha(this.fechas);
            if (this.rangoFechas.fechaInicio == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione rango de fecha",
                });
                return false;
            }
            if (this.rangoFechas.fechaFin == "") {
                this.rangoFechas.fechaFin = this.rangoFechas.fechaInicio;
            }
            this.radicaciones = this.radicacionesEstadoold.filter(
                (item) =>
                    item.fechaCrea >= this.rangoFechas.fechaInicio &&
                    item.fechaCrea <= this.rangoFechas.fechaFin
            );
            vue_global.ajax_datatable_peticion("table_radicaciones");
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
        ObtenerDatosExportarRadicados() {
            var registro = {
                registros: JSON.stringify(this.radicaciones),
            };
            vue_global.ajax_peticion(
                "ObtenerDatosExportarRadicados",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            window.open("/RadicadosExport", "_blank");
                        }
                    },
                ]
            );
        },
        ExportarRadicaciones() {
            const cdnUrl =
                "https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js";

            if (!window.ExcelJS) {
                const script = document.createElement("script");
                script.src = cdnUrl;
                script.onload = () => this.generarRadicacionesExcel();
                document.head.appendChild(script);
            } else {
                this.generarRadicacionesExcel();
            }
        },

        async generarRadicacionesExcel() {
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Radicaciones");

            const tieneTipo3 = this.radicaciones.some((r) => r.idTipo == 3);

            const headers = [
                { header: "Código", key: "codigo", width: 20 },
                { header: "Fecha", key: "fecha", width: 20 },
                { header: "Tipo", key: "tipo", width: 20 },
                { header: "Línea", key: "linea", width: 20 },
                { header: "Contrato", key: "contrato", width: 30 },
                {
                    header: "Asesor / Medido por",
                    key: "asesor_medido_por",
                    width: 30,
                },
            ];

            if (tieneTipo3) {
                headers.push(
                    {
                        header: "Material a Reponer",
                        key: "material_a_reponer",
                        width: 25,
                    },
                    {
                        header: "Orden Producción",
                        key: "orden_produccion",
                        width: 25,
                    },
                    {
                        header: "Pedido Vidrio",
                        key: "pedido_vidrio",
                        width: 25,
                    },
                    {
                        header: "Descripción Ocurrido",
                        key: "descripcion_ocurrido",
                        width: 30,
                    },
                    { header: "Responsable", key: "responsable", width: 25 },
                    { header: "Cargo", key: "cargo", width: 20 },
                    { header: "Quien Reporta", key: "quien_reporta", width: 25 }
                );
            }

            headers.push(
                { header: "Valor", key: "valor", width: 20 },
                { header: "Estado", key: "estado", width: 20 },
                { header: "Facturable", key: "facturable", width: 20 }
            );

            worksheet.columns = headers;

            const estiloEncabezado = {
                font: { bold: true, size: 12 },
                alignment: { horizontal: "center", vertical: "middle" },
                fill: {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                },
            };

            worksheet
                .getRow(1)
                .eachCell((cell) => Object.assign(cell, estiloEncabezado));

            for (const item of this.radicaciones) {
                const tipo =
                    [
                        "Fabricación",
                        "Requisición",
                        "Reposición",
                        "Suministro",
                        "Mantenimiento",
                    ][item.idTipo - 1] || "";
                const linea =
                    item.idLinea === 1
                        ? "Ventaneria vivienda"
                        : item.idLinea === 2
                        ? "Arketipo"
                        : item.idLinea === 3
                        ? "Ventaneria Institucional"
                        : item.idLinea === 4
                        ? "PVC"
                        : item.idLinea === 5
                        ? "Exp Ventaneria"
                        : item.idLinea === 6
                        ? "Exp Arketipo"
                        : "";

                const estado =
                    item.estado === 0
                        ? "PENDIENTE"
                        : item.estado === 1
                        ? "OK TÉCNICO"
                        : item.estado === 2
                        ? "EN INGENIERÍA"
                        : item.estado === 4
                        ? "OK INGENIERIA"
                        : item.estado === 5
                        ? "OK COMERCIAL"
                        : item.estado === 6
                        ? "ANULADO"
                        : item.estado === 7 || item.estado === 8
                        ? "EN INGENIERÍA"
                        : item.estado === 9
                        ? "EN PLANTA"
                        : item.estado === 11
                        ? "DESPACHADO"
                        : "";

                const asesorNombre = (item.nombreAsesor || "").toUpperCase();
                const medidoNombre = (item.nombreMedido || "").toUpperCase();
                const asesorMedido = `${asesorNombre}${
                    asesorNombre && medidoNombre ? " / " : ""
                }${medidoNombre}`;

                const valorNumerico = parseFloat(item.valorRadicado);
                const valor = isNaN(valorNumerico) ? 0 : valorNumerico;

                const fila = {
                    codigo: item.consecutivo,
                    fecha: this.formatearFechas(item.fechaCrea),
                    tipo: tipo.toUpperCase(),
                    linea: linea.toUpperCase(),
                    contrato: (item.obra || "").toUpperCase(),
                    asesor_medido_por: asesorMedido,
                    valor,
                    estado: estado.toUpperCase(),
                    facturable: (item.estado_facturacion || "").toUpperCase(),
                };

                if (tieneTipo3 && item.idTipo == 3) {
                    Object.assign(fila, {
                        material_a_reponer: (
                            item.radicado_material_reponer || ""
                        ).toUpperCase(),
                        orden_produccion: (
                            item.orden_produccion || ""
                        ).toUpperCase(),
                        pedido_vidrio: (item.pedido_vidrio || "").toUpperCase(),
                        descripcion_ocurrido: (
                            item.descripcion_ocurrido || ""
                        ).toUpperCase(),
                        responsable: (item.responsable || "").toUpperCase(),
                        cargo: (item.cargo || "").toUpperCase(),
                        quien_reporta: (item.quien_reporta || "").toUpperCase(),
                    });
                }

                worksheet.addRow(fila);
            }

            const colValor = worksheet.getColumn("valor");
            colValor.numFmt = "$#,##0.00";
            colValor.alignment = { horizontal: "right" };

            const inputFecha = $("#text_rango_fechas").val(); // Esto ya es un string
            console.log(inputFecha);
            let fechaRango = "";

            if (
                !inputFecha ||
                inputFecha.trim() == "" ||
                inputFecha.includes("undefined") ||
                inputFecha.toLowerCase().includes("wed")
            ) {
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, "0");
                const day = String(now.getDate()).padStart(2, "0");
                fechaRango = `${year}-${month}-${day}`;
            } else {
                fechaRango = inputFecha.trim();
            }

            const buffer = await workbook.xlsx.writeBuffer();
            const blob = new Blob([buffer], {
                type: "application/octet-stream",
            });
            const link = document.createElement("a");
            link.href = URL.createObjectURL(blob);
            link.download = `radicaciones-${fechaRango}.xlsx`;
            link.click();
        },
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        this.Listar(null);
        $(".select2").select2();

        $(".select2Seguimiento").select2({
            dropdownParent: $("#ModalSeguimientos"),
        });

        $("#sel_acabado").select2({
            dropdownParent: $("#ModalPerfiles"),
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

        $("#sel_ref_vidrio").select2({
            dropdownParent: $("#ModalVidrios"),
        });

        $("#sel_ref_vidrio_panel").select2({
            dropdownParent: $("#ModalPaneles"),
        });

        this.autoCompleteJS = new autoComplete({
            data: {
                src: async () => {
                    try {
                        // Loading placeholder text
                        document
                            .getElementById("autoComplete")
                            .setAttribute("placeholder", "Loading...");

                        let host = window.location.origin;

                        // Fetch External Data Source
                        const source = await fetch(
                            host + "/ListarContratosApi"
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
                        console.error(error);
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
                        return list.find((value) => value.match == food);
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
                    // console.log("resultItem");
                    // console.log(item);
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

        this.$nextTick(() => {
            if (window.localStorage.getItem("idCompartido") !== null) {
                var id = window.localStorage.getItem("idCompartido");
                var accion = "ver";
                console.log("soy este id" + id);

                this.Mostrar(id, accion);

                setTimeout(() => {
                    window.localStorage.removeItem("idCompartido");
                }, 100);
            }
        });
    },
    created() {
        // Obtener el ID de la URL

        this.obtenerDatosIniciales();
    },
});
