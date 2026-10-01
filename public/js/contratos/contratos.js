var vue_contratos = new Vue({
    el: "#app",
    data: {
        itemSel: "",
        idUsuario: "",
        Tipouser: "",
        idActual: "",
        contratoSoloLectura: false,
        radioPrueba: null,
        contratos: [],
        contratosold: [],
        terceros: [],
        municipios: [],
        paises: [],
        obras: [],
        lineas: [],
        adjuntosContrato: [],
        listarContratoLegal: [],
        usuarios: [],
        seguimientos: [],
        productos: [],
        radicados: [],
        resumenes: [],
        adjuntosClientesContrato: [],
        // Adjuntos del cliente que el usuario agregó pero que todavía no se guardan.
        adjuntosClientePendientes: [],
        miembros: [],
        adjuntosTerceros: [],
        tiposIdentificacion: [],
        comentariosCliente: [],
        asesores: [],
        adjuntosAlistamiento: [],
        // Productos que van a ser ajustados.
        productosAjustes: [],
        productosAjusteSeleccionados: [],
        nuevosProductos: [],
        antiguosProductos: [],
        antiguosProductosOld: [],
        ordenesPorProducto: {},
        ordenesInstalacion: [], // OPs del contrato en el tab de Instalación.
        piezasPorOrden: {}, // Piezas de cada OP desplegada, por id de la OP.
        novedadesInstalacion: [], // Novedades de instalación del contrato agrupadas por OP.
        ordenesNovedadesAbiertas: {}, // OPs desplegadas en el panel de novedades, por código de OP.
        novedadesAbiertas: {}, // Novedades desplegadas, por código de novedad.
        remisionesPorProducto: [],
        referenciaRemisionActual: '',
        response_general_remision: {},
        response_detalle_articulos_remision: [],
        adicionalesCotizacion: [], //Array con los ids de los items cargados como adicional al contrato.
        ArchivosSeleccionados: [],
        preliquidacion: [],
        registro: {
            id: "",
            idCliente: "",
            idObra: "",
            idMunicipio: "",
            idPais: "",
            radicado: "",
            descripcion: "",
            estado: "",
            idLinea: "",
            nombreCliente: "",
            fechaInicio: "",
            fechaFin: "",
            ok_contratacion: "",
            ok_juridica: "",
            idAsesor: "",
            temporal: "0",
            postVenta: "",
            beneficios_tributarios: false,
            tipo_beneficio: "",
            porc_beneficio: "",
        },
        registroCliente: {
            nombres: "", 
            apellidos: "",
            identificacion: "",
            tipoIdentificacion: "",
            razonSocial: "",
            dv: "",
        },
        registroObraCliente: {
            idCliente: "",
            idMunicipio: "",
            idPais: "",
            direccion: "",
            nombre: "",
            nombreContacto: "",
            correoContacto: "",
            telefonoContacto: "",
            nombre_lugar_exterior: "",
        },
        registroAdjunto: {
            confecha: true,
        },
        registroSeguimiento: {
            id: "",
            descripcion: "",
            idResponsable: "",
            idUsuarioCrea: "",
            fechaCrea: "",
            tipoSeguimiento: "",
            idContrato: "",
            paraCliente: true,
            idCliente: "",
            nombreCliente: "",
            idTercero: "",
        },
        registroResumen: {
            id_contrato: "",
            modalidadCt: "",
            clausulaModalidadCt: "",
            valor: "",
            clausulaValor: "",
            formaPago: "",
            clausulaFormaPago: "",
            plazo: "",
            fechaInicio: "",
            fechaFin: "",
            clausulaPlazo: "",
            multas: "",
            clausulaMultas: "",
            penal: "",
            clausulaPenal: "",
            garantias: "",
            clausulaGarantias: "",
        },
        registroMiembro: {
            idContrato: "",
            idUsuario: "",
        },
        registroPostVenta: {
            descripcion: "",
            cantidad: "",
            valor: "",
            idContrato: "",
        },
        contratoInformacion: {},
        visualizarResumen: {
            clausulaFormaPago: "",
            clausulaGarantias: "",
            clausulaModalidadCt: "",
            clausulaMultas: "",
            clausulaPenal: "",
            clausulaPlazo: "",
            clausulaValor: "",
            formaPago: "",
            garantias: "",
            modalidadCt: "",
            multas: "",
            penal: "",
            plazo: "",
            valor: "",
        },
        codigoRadicacion: {
            id_contrato: "",
            codigoObra: "",
        },
        totalesContrato: {},
        // se muestra el total de AuthenticatorAssertionResponse, facturado, total radicado
        totalesEjecucion: {
            totalCotizacionInicial: "",
            totalAdicionales: "",
            totalDescontratados: "",
            totalAnticipos: "",
            totalFacturado: "",
            totalRadicado: "",
            porcentajeAdicionales: "",
            porcentajeEjecucion: "",
        },
        registroPreciosTotal: {
            porcentaje_descuento: "",
            porcentaje_administracion: "",
            porcentaje_imprevistos: "",
            porcentaje_utilidad: "",
            porcentaje_iva_sobre_utilidad: "",
        },
        registrokardex: {
            itemEntrada: "",
            itemSalida: "",
        },
        registroAprobacionCliente: {
            correoCliente: "hasbelcaro@gmail.com",
            telefonoCliente: "",
        },
        registroColor: {
            idContrato: "",
            colorNuevo: "",
            itemsSeleccionadosCambioColor: [], //Array con los ids de los items seleccionados para generar cambio de color.
        },
        botonMostrar: "",
        botonMostrarAdjunto: "",
        botonMostrarSeguimiento: "",
        botonMostrarResumen: "",
        botonMostrarMiembro: "",
        volver: "lista",
        mostrarImportarCrear: "No",
        ///
        modalidadEditor: null,
        valorEditor: null,
        formaEditor: null,
        plazoEditor: null,
        multasEditor: null,
        panelEditor: null,
        garantiaEditor: null,
        editando: "",
        // Bandera para mostrar el placeholder de productos
        // 1 -> mostrar 0 ->No mostrar
        cargandoProductos: 1,
        cargandoMiembros: 1,
        cargandoResumen: 0,
        // 0: cargando, 1: vacio, 2: lleno
        cargandoLista: "",
        //Bandera para mostrar los productos de las cotizaciones.
        // 0: Cargando Archivo, 1: Éxito, 2: Error, 3: Listo, 4: Listando.
        cargandoListaProductos: 3,
        copiar: "",
        autoCompleteJS: null,
        infoAutoComplete: null, //Objeto para traer la informacion del cliente cuando se crea de forma rapida desde el modulo.
        contratosCreados: "",
        contratosPendiente: "", //Contador de contratos que se encuentran en estado "PENDIENTE"
        contratosVerificados: "", //Contador de contratos que se encuentran en estado "VERIFICADO"
        VisualizarContratoR: false,
        mostrarFormularioResumen: 1,
        aplicaAIU: false,
        tipoIva: "",
        adjuntoTempNuevaCot: "",
        superaCostoDirectoNuevaCotizacion: false,
        estadoBtnAprobacionCorreo: false,
        estadoBtnCambioColorTotal:false,
        estadoBtnCambioColorParcial:false,
        mostrarDV: false,
        mostrarLugarExterior: false,
        seleccionFormatoCotizacion: 0,
        mostrarPreliquidacion: false, // Bandera para ocultar la prelidicacion del contrato
        fechas: "",
        rangoFechas: "",
        tipoProcedimientoSeleccionItem: "",


        preliquidacionManoObra: [], // lista de items de la liquidacion mano obra.
        descuentosContrato: [], // lista de descuentos del contrato.
        modalManoObraLiquidacion: false,

        historialCotizacion: [], // Lista de historial de cotizaciones del contrato.
        jsonHistorialCotizacion: {}, // Lista de historial de cotizaciones del contrato.
        estadoBtnCambioFormatoCotizacionTotal: false,
        estadoBtnCambioFormatoCotizacionParcial: false,
        registroFormatoCotizacion: {
            idContrato: "",
            idFormatoNuevo: "",
            itemsSeleccionadosCambioFormato: [], //Array con los ids de los items seleccionados para generar cambio de formato.
        },
    },
    computed: {
        totalArea() {
            return this.productos.reduce((sum, p) => sum + parseFloat(p.campo16 || 0), 0);
        },
        totalInstalado() {
            return this.totalArea * (80 / 100);
        },
        totalPendiente() {
            return this.totalArea * (1 - 80 / 100);
        },
        porcentajeInstalado() {
            return this.totalArea > 0 ? (this.totalInstalado / this.totalArea) * 100 : 0;
        },
        porcentajePendiente() {
            return this.totalArea > 0 ? (this.totalPendiente / this.totalArea) * 100 : 0;
        },
        totalEnInstalacion() {
            return this.totalPendiente / 2;
        },
        totalSinInstalar() {
            return this.totalPendiente / 2;
        },
        porcentajeEnInstalacion() {
            return this.porcentajePendiente / 2;
        },
        porcentajeSinInstalar() {
            return this.porcentajePendiente / 2;
        },
    },
    methods: {
        formatearNumero(value) {
            return parseFloat(value || 0).toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        },
        handleRadioChange() {},
        CancelarContrato() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro de que desea cancelar la creación de este contrato?",
                    text: "Los cambios no se guardarán y la creación del contrato se cancelará.",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Cancelar Creación",
                    cancelButtonText: "No, Continuar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "CancelarContrato",
                            this.registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        this.volverMain();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        toggleActive(event, id) {
            $(".resumentext").css("display", "none");
            setTimeout(() => {
                $("#" + id).css("display", "");
            }, 100);
            // Obtener todos los enlaces dentro de la clase "resumenop"
            var links = document.querySelectorAll(".resumenop");
            // Eliminar la clase "active" de todos los enlaces
            links.forEach(function (element) {
                element.classList.remove("active");
            });
            // Obtener todos los enlaces dentro de la clase "resumenop"
            var linkstext = document.querySelectorAll(".resumentext");
            // Eliminar la clase "active" de todos los enlaces
            linkstext.forEach(function (element) {
                element.classList.remove("active");
                element.classList.remove("show");
            });
            setTimeout(() => {
                $("." + event).addClass("active");
                $("#" + id).css("visibility", "visible");
                $("#" + id).addClass("active show");
            }, 200);
        },
        VisualizarContratoResumen() {
            this.registroResumen.id_contrato = this.registro.id;
            vue_global.ajax_peticion(
                "visualizarContratoLegal",
                this.registroResumen,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            if (respuesta.listarContratoLegal.length > 0) {
                                var url = respuesta.listarContratoLegal[0].url;
                                var extension =
                                    respuesta.listarContratoLegal[0].extension;
                                this.MostrarContratoLegal(url, extension);
                                this.VisualizarContratoR = true;
                            } else {
                                this.VisualizarContratoR = false;
                            }
                        } else {
                            this.VisualizarContratoR = false;
                        }
                        // Swal.fire({
                        //     icon: respuesta.Tipo,
                        //     title: respuesta.Titulo,
                        //     text: respuesta.Respuesta,
                        //     timer: 1500,
                        // });
                    },
                ]
            );
        },
        ocultarVisorContrato() {
            this.VisualizarContratoR = false;
        },
        MostrarContratoLegal(rutaUrl, extension) {
            let viewerUrl = "";
            if (
                ["pdf", "png", "jpg", "jpeg"].includes(extension.toLowerCase())
            ) {
                // Si es un PDF o una imagen, no necesitas un visor
                viewerUrl = "";
            } else if (
                ["mp4", "avi", "mov"].includes(extension.toLowerCase())
            ) {
                // Si es un video, puedes usar un visor de video o simplemente el enlace directo
                // Aquí se asume que extensiones como mp4, avi y mov son para videos
                // Cambia esta parte según tus necesidades para abrir videos en un visor especial
                viewerUrl = rutaUrl;
            } else {
                // En todos los demás casos, utiliza el visor de Office en línea
                viewerUrl =
                    "https://view.officeapps.live.com/op/view.aspx?src=";
            }
            $("#frame_legal").attr("src", viewerUrl + rutaUrl);
            // $("#iframeModal").modal("show");
        },
        handleAutoCompleteSelection(event) {
            // alert("entro 2");
            const feedback = event.detail;
            this.autoCompleteJS.input.blur();
            const selection = feedback.selection.value[feedback.selection.key];
            // alert(selection);
            this.autoCompleteJS.input.value = selection;
            const idTercero = feedback.selection.value.id;
            if (idTercero !== 0) {
                // Realiza las acciones necesarias aquí
                $("#sel_tercero").val(idTercero);
                // Si cambia el cliente los adjuntos en cola eran para el anterior.
                this.limpiarAdjuntosClientePendientes();
                this.registro.idCliente = idTercero;
                this.obtenerObrasTerceroContratos(idTercero, "");
                this.ListarAdjuntosTerceros(idTercero);
            }
        },
        async updateAutoComplete() {
            try {
                const host = window.location.origin;
                const source = await fetch(
                    host + "/ListarClientesContratosApi"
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
            } catch (error) {
                console.error(error);
            }
        },
        volverMain() {
            if (this.volver == "lista") {
                $("#div_detalles").css("display", "none");
                $("#div_main").css("display", "");
                $("#div_nuevo").css("display", "none");
                $("#div_nuevo").css("visibility", "hidden");
                this.Listar();
                this.botonMostrar = "";
            } else {
                $("#div_main").css("display", "none");
                $("#div_detalles").css("display", "");
                $("#div_detalles").css("visibility", "visible");
                $("#div_nuevo").css("display", "none");
                $("#div_nuevo").css("visibility", "hidden");
                this.volver = "lista";
                this.botonMostrar = "Ver";
                // listar;
            }
            // this.botonMostrar = "Ver";
            $("#barraSuperior").css("display", "none");
            $("#resumen_ver").css("display", "");
            this.comentariosCliente = [];
            this.adjuntosAlistamiento = [];
            this.adjuntosClientesContrato = [];
            this.adjuntosContrato = [];
            this.limpiarAdjuntosClientePendientes();
            this.VolverCarpetasAdjuntos();
        },
        volverDetalles() {
            this.volver = "detalles";
            $("#barraSuperior").css("display", "none");
            this.comentariosCliente = [];
            // this.adjuntosAlistamiento = [];
            // this.adjuntosClientesContrato = [];
            // this.adjuntosContrato = [];
        },
        vaciarCampos() {
            this.limpiarAdjuntosClientePendientes();
            this.registro.idCliente = "";
            this.registro.idObra = "";
            this.registro.idMunicipio = "";
            this.registro.radicado = "";
            this.registro.descripcion = "";
            this.registro.estado = "";
            this.registro.fechaFin = "";
            this.registro.postVenta = false;
            this.registro.beneficios_tributarios = false;
            (this.registro.tipo_beneficio = ""),
                (this.registro.porc_beneficio = ""),
                // $("#productosListaPrecios").val("");
                $("#autoComplete").val("");
            $("#sel_linea").val(0).trigger("change");
            $("#sel_tercero").val(0).trigger("change");
            $("#sel_registro_idObra").val(0).trigger("change");
            $("#sel_registro_idMunicipio").val(0).trigger("change");
            $("#sel_tipo_beneficio").val(0).trigger("change");
            $("#sel_asesor").val(0).trigger("change");
        },
        Nuevo() {
            this.botonMostrar = "Nuevo";
            this.contratoSoloLectura = false;
            this.vaciarCampos();
            this.obtenerIdCreacionContrato();
            $("#div_main").css("display", "none");
            $("#barraSuperior").css("display", "");
            $("#div_nuevo").css("display", "");
            $("#div_nuevo").css("visibility", "visible");
            $(".accion").prop("disabled", false);
            this.mostrarImportarCrear = "No";
            this.volver = "lista";
            this.adjuntosClientesContrato = [];
            this.productos = [];
            this.adjuntosContrato = [];
            this.listarContratoLegal = [];
            this.contratoInformacion.color = "";
            this.obras = [];
            $("#sel_asesores").css("display", "none");
            if (this.Tipouser != "asesor") {
                $("#sel_asesores").css("display", "");
            }
        },
        EditarContrato() {
            if (this.contratoSoloLectura) {
                this.NoAccion("permiso");
                return false;
            }
            this.botonMostrar = "Mostrar";
            this.editando = "contrato";
            $("#div_detalles").css("display", "none");
            $("#div_main").css("display", "none");
            $("#div_nuevo").css("display", "");
            $("#div_nuevo").css("visibility", "visible");
            $("#barraSuperior").css("display", "");
            $(".accion").prop("disabled", false);
            this.Mostrar(this.registro.id, "contenedor");
            this.volver = "detalles";
        },
        EditarResumen() {
            this.botonMostrar = "";
            $(".accion").prop("disabled", false);
            $(".accioncl").prop("disabled", false);
            this.modalidadEditor.isReadOnly = false;
            this.valorEditor.isReadOnly = false;
            this.formaEditor.isReadOnly = false;
            this.plazoEditor.isReadOnly = false;
            this.multasEditor.isReadOnly = false;
            this.panelEditor.isReadOnly = false;
            this.garantiaEditor.isReadOnly = false;
            $("#resumen_ver").hide();
            this.toggleActive("v1", "v-pills-1");
            $("#resumen_editar").show();
            this.VisualizarContratoResumen();
        },
        CrearResumen() {
            this.registroResumen.id_contrato = this.registro.id;
            vue_global.ajax_peticion(
                "GuardarResumenContrato",
                this.registroResumen,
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
            setTimeout(() => {
                this.MostrarResumenContrato(this.registro.id);
            }, 1000);
        },
        MostrarResumenContrato(id, accion) {
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarResumenContrato", registro, [
                (respuesta) => {
                    if (respuesta.resumen == null) {
                        this.registroResumen.modalidadCt = "";
                        this.registroResumen.clausulaModalidadCt = "";
                        this.registroResumen.valor = "";
                        this.registroResumen.clausulaValor = "";
                        this.registroResumen.formaPago = "";
                        this.registroResumen.clausulaFormaPago = "";
                        this.registroResumen.plazo = "";
                        this.registroResumen.clausulaPlazo = "";
                        this.registroResumen.multas = "";
                        this.registroResumen.clausulaMultas = "";
                        this.registroResumen.penal = "";
                        this.registroResumen.clausulaPenal = "";
                        this.registroResumen.garantias = "";
                        this.registroResumen.clausulaGarantias = "";
                    } else {
                        this.registroResumen.modalidadCt =
                            respuesta.resumen.modalidadCt;
                        this.registroResumen.clausulaModalidadCt =
                            respuesta.resumen.clausulaModalidadCt;
                        this.registroResumen.valor = respuesta.resumen.valor;
                        this.registroResumen.clausulaValor =
                            respuesta.resumen.clausulaValor;
                        this.registroResumen.formaPago =
                            respuesta.resumen.formaPago;
                        this.registroResumen.clausulaFormaPago =
                            respuesta.resumen.clausulaFormaPago;
                        this.registroResumen.plazo = respuesta.resumen.plazo;
                        this.registroResumen.clausulaPlazo =
                            respuesta.resumen.clausulaPlazo;
                        this.registroResumen.multas = respuesta.resumen.multas;
                        this.registroResumen.clausulaMultas =
                            respuesta.resumen.clausulaMultas;
                        this.registroResumen.penal = respuesta.resumen.penal;
                        this.registroResumen.clausulaPenal =
                            respuesta.resumen.clausulaPenal;
                        this.registroResumen.garantias =
                            respuesta.resumen.garantias;
                        this.registroResumen.clausulaGarantias =
                            respuesta.resumen.clausulaGarantias;
                        //
                        this.visualizarResumen.modalidadCt =
                            respuesta.resumen.modalidadCt;
                        this.visualizarResumen.clausulaModalidadCt =
                            respuesta.resumen.clausulaModalidadCt;
                        this.visualizarResumen.valor = respuesta.resumen.valor;
                        this.visualizarResumen.clausulaValor =
                            respuesta.resumen.clausulaValor;
                        this.visualizarResumen.formaPago =
                            respuesta.resumen.formaPago;
                        this.visualizarResumen.clausulaFormaPago =
                            respuesta.resumen.clausulaFormaPago;
                        this.visualizarResumen.plazo = respuesta.resumen.plazo;
                        this.visualizarResumen.clausulaPlazo =
                            respuesta.resumen.clausulaPlazo;
                        this.visualizarResumen.multas =
                            respuesta.resumen.multas;
                        this.visualizarResumen.clausulaMultas =
                            respuesta.resumen.clausulaMultas;
                        this.visualizarResumen.penal = respuesta.resumen.penal;
                        this.visualizarResumen.clausulaPenal =
                            respuesta.resumen.clausulaPenal;
                        this.visualizarResumen.garantias =
                            respuesta.resumen.garantias;
                        this.visualizarResumen.clausulaGarantias =
                            respuesta.resumen.clausulaGarantias;
                        // xxxxx
                        this.$nextTick(() => {
                            var editorElementValor = document.querySelector(
                                "#modalidad-ckeditor-classic"
                            );
                            if (editorElementValor) {
                                // El elemento existe, puedes continuar con la creación del editor CKEditor.
                            } else {
                                console.error(
                                    "Elemento del editor no encontrado en el DOM."
                                );
                            }
                            if (
                                respuesta.resumen.modalidadCt != null &&
                                respuesta.resumen.modalidadCt != "" &&
                                respuesta.resumen.modalidadCt != undefined
                            ) {
                                this.modalidadEditor.setData(
                                    respuesta.resumen.modalidadCt
                                );
                            }
                            if (
                                respuesta.resumen.valor != null &&
                                respuesta.resumen.valor != "" &&
                                respuesta.resumen.valor != undefined
                            ) {
                                this.valorEditor.setData(
                                    respuesta.resumen.valor
                                );
                            }
                            if (
                                respuesta.resumen.formaPago != null &&
                                respuesta.resumen.formaPago != "" &&
                                respuesta.resumen.formaPago != undefined
                            ) {
                                this.formaEditor.setData(
                                    respuesta.resumen.formaPago
                                );
                            }
                            if (
                                respuesta.resumen.plazo != null &&
                                respuesta.resumen.plazo != "" &&
                                respuesta.resumen.plazo != undefined
                            ) {
                                this.plazoEditor.setData(
                                    respuesta.resumen.plazo
                                );
                            }
                            if (
                                respuesta.resumen.multas != null &&
                                respuesta.resumen.multas != "" &&
                                respuesta.resumen.multas != undefined
                            ) {
                                this.multasEditor.setData(
                                    respuesta.resumen.multas
                                );
                            }
                            if (
                                respuesta.resumen.penal != null &&
                                respuesta.resumen.penal != "" &&
                                respuesta.resumen.penal != undefined
                            ) {
                                this.panelEditor.setData(
                                    respuesta.resumen.penal
                                );
                            }
                            if (
                                respuesta.resumen.garantias != null &&
                                respuesta.resumen.garantias != "" &&
                                respuesta.resumen.garantias != undefined
                            ) {
                                this.garantiaEditor.setData(
                                    respuesta.resumen.garantias
                                );
                            }
                            switch (accion) {
                                case "editar":
                                    this.modalidadEditor.isReadOnly = false;
                                    this.valorEditor.isReadOnly = false;
                                    this.formaEditor.isReadOnly = false;
                                    this.plazoEditor.isReadOnly = false;
                                    this.multasEditor.isReadOnly = false;
                                    this.panelEditor.isReadOnly = false;
                                    this.garantiaEditor.isReadOnly = false;
                                    $(".accioncl").prop("disabled", false);
                                    break;
                                case "ver":
                                    this.modalidadEditor.isReadOnly = true;
                                    this.valorEditor.isReadOnly = true;
                                    this.formaEditor.isReadOnly = true;
                                    this.plazoEditor.isReadOnly = true;
                                    this.multasEditor.isReadOnly = true;
                                    this.panelEditor.isReadOnly = true;
                                    this.garantiaEditor.isReadOnly = true;
                                    $(".accioncl").prop("disabled", true);
                                    break;
                            }
                        });
                    }
                },
            ]);
            this.botonMostrarResumen = "mostrar";
        },
        obtenerIdCreacionContrato() {
            vue_global.ajax_peticion("obtenerIdCreacionContrato", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.registro.id = respuesta.idCreacion;
                        this.registroAdjunto.idContrato = respuesta.idCreacion;
                    }
                },
            ]);
        },
        Guardar() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Confirmación de Guardado",
                    text: "¿Está seguro de que desea guardar los cambios en el registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Guardar",
                    cancelButtonText: "No, Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var idCliente = $("#sel_tercero").val();
                        var idObra = $("#sel_registro_idObra").val();
                        var idMunicipio = $("#sel_registro_idMunicipio").val();
                        var idPais = $("#sel_registro_id_pais").val();

                        var idLinea = $("#sel_linea").val();
                        var nombreCliente = $("#autoComplete").val();
                        var asesor = $("#sel_asesor").val();
                        if (
                            nombreCliente == "" ||
                            nombreCliente == null ||
                            nombreCliente == undefined
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione cliente",
                            });
                            return false;
                        }
                        if (
                            asesor == "" ||
                            asesor == null ||
                            asesor == undefined
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione Asesor",
                            });
                            return false;
                        }
                        if (
                            idObra == "" ||
                            idObra == null ||
                            idObra == undefined ||
                            idObra == 0
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione ubicacion",
                            });
                            return false;
                        }
                        if (
                            idMunicipio == "" ||
                            idMunicipio == null ||
                            idMunicipio == undefined ||
                            idMunicipio == 0
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione municipio",
                            });
                            return false;
                        }
                        if (
                            idLinea == "" ||
                            idLinea == null ||
                            idLinea == undefined ||
                            idLinea == 0
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione Línea",
                            });
                            return false;
                        }

                        // Solo aplica validacion para clientes diferentes a VENTANAR SAS - solo Ventanar puede crear contratos en valor $0 (sin cotizacion)
                        if (this.productos.length == 0 && idCliente != 796) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Debe tener ítems agregados para poder guardar",
                            });
                            return false;
                        }
                        
                        this.registro.idCliente = idCliente;
                        this.registro.idObra = idObra;
                        this.registro.idMunicipio = idMunicipio;
                        this.registro.idPais = idPais;
                        this.registro.idLinea = idLinea;
                        this.registro.nombreCliente = nombreCliente;
                        this.registro.idAsesor = asesor;
                        this.mostrarAlertaGuardando("Guardando contrato");
                        vue_global.ajax_peticion_con_archivos(
                            "CrearContrato",
                            this.registro,
                            this.obtenerAdjuntosClientePendientes(),
                            "adjuntosCliente",
                            [
                                (respuesta) => {
                                    this.cerrarAlertaGuardando();
                                    this.mostrarResultadoGuardado(respuesta);
                                    if (respuesta.Tipo == "success") {
                                        var destinatariosArray =
                                            respuesta.arrayCorreosContratos;
                                        var nombreTercero =
                                            respuesta.nombreTercero;
                                        var nombreObra = respuesta.nombreObra;
                                        var asunto = "Creación Contrato";
                                        // destinatariosArray = [
                                        //     "heynerlbr@gmail.com",
                                        //     "derinjos2436@hotmail.com",
                                        // ];
                                        this.EnvioCorreoAdjuntosCliente(
                                            respuesta
                                        );
                                        this.vaciarCampos();
                                        this.volver = "lista";
                                        this.volverMain();
                                        this.Listar();
                                        this.EnvioCorreoCreacionContrato(
                                            destinatariosArray,
                                            asunto,
                                            nombreTercero,
                                            nombreObra
                                        );
                                    }
                                },
                            ],
                            {
                                progreso: (porcentaje) =>
                                    this.actualizarProgresoGuardado(porcentaje),
                                error: (error) =>
                                    this.errorGuardado(
                                        error,
                                        "No se pudo guardar el contrato, intente nuevamente."
                                    ),
                            }
                        );
                    }
                });
        },
        Listar() {
            // if ($.fn.dataTable.isDataTable("#table_contratos")) {
            //     var table = $("#table_contratos").DataTable();
            //     table.destroy();
            // }
            $("#lista_vacia").css("visibility", "hidden");
            $("#lista_llena").css("visibility", "hidden");
            $("#lista_vacia").css("display", "none");
            $("#lista_llena").css("display", "none");
            this.cargandoLista = 0;
            vue_global.ajax_peticion("ListarContratos", null, [
                (respuesta) => {
                    this.contratos = respuesta.contratos;
                    this.contratosold = respuesta.contratos;
                    this.contratosCreados = this.contratosold.filter(
                        (objeto) =>
                            objeto.estado == "CREADO" &&
                            objeto.ok_contratacion != 1 &&
                            objeto.ok_juridica != 1
                    ).length;
                    this.contratosPendiente = this.contratosold.filter(
                        (objeto) =>
                            objeto.estado == "CREADO" &&
                            objeto.ok_contratacion == 1 &&
                            objeto.ok_juridica != 1
                    ).length;
                    this.contratosVerificados = this.contratosold.filter(
                        (objeto) =>
                            objeto.estado == "CREADO" &&
                            objeto.ok_contratacion == 1 &&
                            objeto.ok_juridica == 1
                    ).length;
                    this.terceros = respuesta.terceros;
                    this.municipios = respuesta.municipios;
                    this.paises = respuesta.paises;
                    this.obras = respuesta.obras;
                    this.lineas = respuesta.lineas;
                    this.Tipouser = respuesta.Tipouser;
                    this.idActual = respuesta.idActual;
                    this.usuarios = respuesta.usuarios;
                    this.tiposIdentificacion = respuesta.tiposIdentificacion;
                    this.cargandoProductos = 1;
                    this.cargandoMiembros = 1;
                    this.cargandoResumen = 0;
                    this.asesores = respuesta.asesores;
                    this.miembros = [];
                    this.productos = [];
                    if (this.contratos.length == 0) {
                        this.cargandoLista = 1;
                    } else {
                        this.cargandoLista = 2;
                    }
                    // $("#table_contratos").css("visibility", "visible");
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion("table_contratos");
                        // $("#table_contratos").DataTable({
                        //     order: [[3, "asc"]]  // "0" representa el índice de la columna de fecha, y "asc" indica orden ascendente
                        // });
                        $("#lista_vacia").css("visibility", "visible");
                        $("#lista_llena").css("visibility", "visible");
                        $("#lista_vacia").css("display", "");
                        $("#lista_llena").css("display", "");
                        // }, 500);
                    });
                    // if (
                    //     this.contratos.length > 0 ||
                    //     this.contratos.length == 0
                    // ) {
                    //     setTimeout(() => {
                    //         $("#layout-wrapper").css("display", "");
                    //         $("#cargando-skala").css("display", "none");
                    //     }, 1000);
                    // }
                },
            ]);
        },
        listarIdentificaciones(dato, tipoId) {
            if (dato == null) {
                return false;
            }
            let numero = dato.toString().replace(/[^\d]/g, "");
            let numeroCadena = numero.toString();
            // Separar el último dígito
            if (tipoId == 6) {
                var ultimoDigito = numeroCadena.slice(-1);
                // Eliminar el último dígito de la cadena
                numeroCadena = numeroCadena.slice(0, -1);
            }
            // Dividir la cadena en grupos de 3 dígitos desde el final
            let grupos = [];
            while (numeroCadena.length > 0) {
                grupos.unshift(numeroCadena.slice(-3));
                numeroCadena = numeroCadena.slice(0, -3);
            }
            // Unir los grupos con puntos y agregar el último dígito separado por "-"
            if (tipoId == 6) {
                var numeroFormateado = grupos.join(".") + "-" + ultimoDigito;
            } else {
                var numeroFormateado = grupos.join(".");
            }
            if (numero.length === 0) {
                return "";
            } else {
                return numeroFormateado;
            }
        },
        filtrarArray(dato) {
            var arrayItems = this.contratosold;
            if (dato == "start") {
                this.contratos = this.contratosold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.contratos = result;
            }
            this.iniciarTabla("table_contratos");
        },
        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.contratos = this.contratosold;
                this.iniciarTabla("table_contratos");
                return false;
            }
            if (this.contratosold.length == 0) {
                this.contratosold = this.contratos;
            }
            var personas = this.contratosold;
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
            this.contratos = personasFiltradas;
            this.iniciarTabla("table_contratos");
        },
        iniciarTabla(idtabla) {
            if ($.fn.dataTable.isDataTable("#" + idtabla)) {
                var table = $("#" + idtabla).DataTable();
                table.destroy();
            }
            this.$nextTick(() => {
                $("#" + idtabla).dataTable({
                    searching: false,
                    destroy: true,
                    bLengthChange: false,
                    bInfo: false,
                    bFilter: true,
                    order: [[0, "desc"]],
                    language: {
                        decimal: "",
                        emptyTable: "No hay información",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                        infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
                        infoFiltered: "(Filtrado de _MAX_ total entradas)",
                        infoPostFix: "",
                        thousands: ",",
                        lengthMenu: "Mostrar _MENU_ Entradas",
                        loadingRecords: "Cargando...",
                        processing: "Procesando...",
                        search: "Buscar:",
                        zeroRecords: "Sin resultados encontrados",
                        paginate: {
                            first: "Primero",
                            last: "Ultimo",
                            next: "Siguiente",
                            previous: "Anterior",
                        },
                    },
                });
            });
        },
        Filtrar(dato) {
            this.contratos = [];
            if (dato == "CREADO") {
                this.contratos = this.contratosold.filter((objeto) => {
                    return (
                        objeto.estado == "CREADO" &&
                        objeto.ok_contratacion != 1 &&
                        objeto.ok_juridica != 1
                    );
                });
            } else if (dato == "ANULADO") {
                this.contratos = this.contratosold.filter(
                    (objeto) => objeto.estado == "ANULADO"
                );
            } else if (dato == "PENDIENTE") {
                this.contratos = this.contratosold.filter((objeto) => {
                    return (
                        objeto.ok_contratacion == 1 &&
                        objeto.ok_juridica != 1 &&
                        objeto.estado != "ANULADO"
                    );
                });
            } else if (dato == "APROBADO") {
                this.contratos = this.contratosold.filter(
                    (objeto) => objeto.estado == "RADICADO"
                );
            } else if (dato == "VERIFICADO") {
                this.contratos = this.contratosold.filter((objeto) => {
                    return (
                        objeto.ok_contratacion == 1 &&
                        objeto.ok_juridica == 1 &&
                        objeto.estado == "CREADO"
                    );
                });
            } else if (dato == "FINALIZADO") {
                this.contratos = this.contratosold.filter(
                    (objeto) => objeto.estado == "FINALIZADO"
                );
            } else {
                this.contratos = this.contratosold;
            }
            vue_global.ajax_datatable_peticion("table_contratos");
        },
        NoAccion(dato) {
            let mensaje =
                dato == "editar"
                    ? "El contrato no puede ser modificado."
                    : "No tiene permisos para realizar esta acción.";
            Toastify({
                text: mensaje,
                duration: 3000, // Duración en milisegundos
                close: true, // Mostrar botón de cerrar
                gravity: "top", // Posición de la notificación
                backgroundColor: "#f06548",
            }).showToast();
        },
        Mostrar(id, accion) {
            var self = this;
            document.getElementById("txt_a_detalle").click();
            this.botonMostrar = "Mostrar";
            if (accion == "editar") {
                $("#barraSuperior").css("display", "");
            }
            $("#sel_asesores").css("display", "none");
            if (this.Tipouser == "contratacion" || this.Tipouser == "admin") {
                $("#sel_asesores").css("display", "");
            }
            this.cargandoListaProductos = 4;
            if (this.botonMostrar != "Nuevo") {
                // $("#file_cotizacion").css("display", "none");
            }
            this.botonMostrar = "Mostrar";
            this.registro.id = id;
            this.visualizarResumen = {
                clausulaFormaPago: "",
                clausulaGarantias: "",
                clausulaModalidadCt: "",
                clausulaMultas: "",
                clausulaPenal: "",
                clausulaPlazo: "",
                clausulaValor: "",
                formaPago: "",
                garantias: "",
                modalidadCt: "",
                multas: "",
                penal: "",
                plazo: "",
                valor: "",
            };
            this.vaciarCampos();
            vue_global.ajax_peticion("MostrarContrato", this.registro, [
                (respuesta) => {
                    this.registro.id = respuesta.contrato.id;
                    this.contratoSoloLectura = respuesta.soloLectura === true;
                    $("#txt_a_detalle").click();
                    if (accion == "editar") {
                        this.EditarContrato();
                        return false;
                    }
                    window.localStorage.setItem(
                        "idClienteCompartido",
                        respuesta.contrato.idCliente
                    );
                    window.localStorage.setItem(
                        "idObraCompartido",
                        respuesta.contrato.idObra
                    );
                    this.registro.idCliente = respuesta.contrato.idCliente;
                    this.registro.idObra = respuesta.contrato.idObra;
                    this.registro.idMunicipio = respuesta.contrato.idMunicipio;
                    this.registro.radicado = respuesta.contrato.radicado;
                    this.registro.descripcion = respuesta.contrato.descripcion;
                    this.registro.estado = respuesta.contrato.estado;
                    this.registro.idLinea = respuesta.contrato.idLinea;
                    this.registro.fechaCrea = respuesta.contrato.fechaCrea;
                    this.registro.fechaFin = respuesta.contrato.fechaFin;
                    this.registro.nombreCliente =
                        respuesta.contrato.nombreCliente;
                    this.registro.colorContrato = respuesta.contrato.color;
                    this.registro.ok_contratacion =
                        respuesta.contrato.ok_contratacion;
                    this.registro.ok_juridica = respuesta.contrato.ok_juridica;
                    this.registro.postVenta = respuesta.contrato.postVenta;
                    this.registro.beneficios_tributarios =
                        respuesta.contrato.beneficios_tributarios;
                    this.registro.tipo_beneficio =
                        respuesta.contrato.tipo_beneficio;
                    this.registro.porc_beneficio =
                        respuesta.contrato.porc_beneficio;
                    // $("#productosListaPrecios").val(
                    //     respuesta.contrato.nombreCliente
                    // );
                    $("#autoComplete").val(respuesta.contrato.nombreCliente);
                    this.contratoInformacion = respuesta.contratoInformacion[0];
                    $("#sel_tercero")
                        .val(respuesta.contrato.idCliente)
                        .trigger("change");
                    if (respuesta.contrato.idLinea == null) {
                        respuesta.contrato.idLinea = 0;
                    }
                    $("#sel_linea")
                        .val(respuesta.contrato.idLinea)
                        .trigger("change");
                    $("#sel_tipo_beneficio")
                        .val(respuesta.contrato.tipo_beneficio)
                        .trigger("change");
                    setTimeout(() => {
                        this.obtenerObrasTerceroContratos(
                            respuesta.contrato.idCliente,
                            respuesta.contrato.idObra
                        );
                        this.ListarProductosContratos(4);
                        this.ListarArchivosContrato();
                        this.ListarSeguimientoContrato();
                        this.ListarMiembroContrato();
                    }, 1000);
                    switch (accion) {
                        case "editar":
                            this.botonMostrar = "Ver";
                            $(".accion").prop("disabled", false);
                            $("#barraSuperior").css("display", "");
                            $("#btn_actualizar").show();
                            $("#div_main").css("display", "none");
                            $("#div_detalles").css("display", "");
                            $("#div_detalles").css("visibility", "visible");
                            $("#div_nuevo").css("display", "none");
                            $("#div_nuevo").css("visibility", "hidden");
                            break;
                        case "ver":
                            this.botonMostrar = "Ver";
                            $(".accion").prop("disabled", true);
                            $("#btn_actualizar").hide();
                            $("#div_main").css("display", "none");
                            $("#div_detalles").css("display", "");
                            $("#div_detalles").css("visibility", "visible");
                            $("#div_nuevo").css("display", "none");
                            $("#div_nuevo").css("visibility", "hidden");
                            break;
                        case "contenedor":
                            $(".accion").prop("disabled", false);
                            $("#btn_actualizar").show();
                            $("#div_main").css("display", "none");
                            $("#div_detalles").css("display", "none");
                            break;
                    }
                    $("#resumen_editar").hide();
                    //acciones del pusher
                    var pusher = new Pusher("dc8f658e4c02f648da59", {
                        cluster: "us2",
                    });
                    var channel = pusher.subscribe("skala-create");
                    channel.bind("StatusSkalaEvent", function (data) {
                        var respuesta = data;
                        if (self.registro.id == respuesta.idContrato) {
                            var mensaje = "Nuevo mensaje";
                            Toastify({
                                text: mensaje,
                                duration: 3000, // Duración en milisegundos
                                close: true, // Mostrar botón de cerrar
                                gravity: "top", // Posición de la notificación
                                backgroundColor: "#CEE3F4",
                            }).showToast();
                            setTimeout(() => {
                                self.ListarSeguimientoContrato();
                            }, 100);
                            // $(".modal-backdrop").remove();
                        }
                    });
                }, 
            ]);
            // this.evaluarObjetoVacio();
            setTimeout(() => {
                this.MostrarResumenContrato(this.registro.id, accion);
                this.mostrarTotalesContrato();
            }, 1000);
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
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "EliminarContrato",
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
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        CerrarModal() {
            $("#exampleModal").modal("hide");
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
                        var idCliente = $("#sel_tercero").val();
                        var idObra = $("#sel_registro_idObra").val();
                        var idMunicipio = $("#sel_registro_idMunicipio").val();
                        var idPais = $("#sel_registro_id_pais").val();
                        var idLinea = $("#sel_linea").val();
                        // var nombreCliente = $("#productosListaPrecios").val();
                        var nombreCliente = $("#autoComplete").val();
                        if (
                            idCliente == "" ||
                            idCliente == null ||
                            idCliente == undefined ||
                            idCliente == 0
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione cliente",
                            });
                            return false;
                        }
                        if (
                            idObra == "" ||
                            idObra == null ||
                            idObra == undefined ||
                            idObra == 0
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione ubicacion",
                            });
                            return false;
                        }
                        if (
                            idMunicipio == "" ||
                            idMunicipio == null ||
                            idMunicipio == undefined
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione municipio",
                            });
                            return false;
                        }
                        this.registro.idCliente = idCliente;
                        this.registro.idObra = idObra;
                        this.registro.idMunicipio = idMunicipio;
                        this.registro.idPais = idPais;
                        this.registro.idLinea = idLinea;
                        this.registro.nombreCliente = nombreCliente;
                        this.mostrarAlertaGuardando("Actualizando contrato");
                        vue_global.ajax_peticion_con_archivos(
                            "ActualizarContrato",
                            this.registro,
                            this.obtenerAdjuntosClientePendientes(),
                            "adjuntosCliente",
                            [
                                (respuesta) => {
                                    this.cerrarAlertaGuardando();
                                    this.mostrarResultadoGuardado(respuesta);
                                    if (respuesta.Tipo == "success") {
                                        // this.Listar();
                                        this.EnvioCorreoAdjuntosCliente(
                                            respuesta
                                        );
                                        this.volverMain();
                                        this.Mostrar(
                                            this.registro.id,
                                            "Editar"
                                        );
                                        this.botonMostrar = "Ver";
                                        // this.CerrarModal();
                                    }
                                },
                            ],
                            {
                                progreso: (porcentaje) =>
                                    this.actualizarProgresoGuardado(porcentaje),
                                error: (error) =>
                                    this.errorGuardado(
                                        error,
                                        "No se pudo actualizar el contrato, intente nuevamente."
                                    ),
                            }
                        );
                    }
                });
        },
        obtenerObrasTerceroContratos(idTercero, idObra) {
            var registro = {
                idTercero: idTercero,
            };
            vue_global.ajax_peticion("obtenerObrasTerceroContratos", registro, [
                (respuesta) => {
                    this.obras = respuesta.obras;
                    this.$nextTick(() => {
                        if (idObra != "") {
                            $("#sel_registro_idObra")
                                .val(idObra)
                                .trigger("change");
                            this.obtenerMunicipioObrasContratos(idObra);
                        }
                    });
                    if (respuesta.Tipo == "success") {
                    }
                },
            ]);
        },
        obtenerMunicipioObrasContratos(idObra) {
            if (idObra == null) {
                return false;
            }
            var registro = {
                idObra: idObra,
                idContrato: this.registro.id
            };
            vue_global.ajax_peticion(
                "obtenerMunicipioObrasContratos",
                registro,
                [
                    (respuesta) => {
                        var idMunicipio = respuesta.idMunicipio;
                        var idPais = respuesta.idPais;
                        $("#sel_registro_idMunicipio").val(idMunicipio).trigger("change");
                        $("#sel_registro_id_pais").val(idPais).trigger("change");
                    },
                ]
            );
        },
        NuevoCliente() {
            this.registroCliente.nombres = "";
            this.registroCliente.apellidos = "";
            this.registroCliente.identificacion = "";
        },
        async GuardarClienteContrato() {
            if (
                this.registroCliente.tipoIdentificacion != 6 &&
                this.registroCliente.nombres == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombres ",
                });
                return false;
            }
            if (
                this.registroCliente.tipoIdentificacion != 6 &&
                this.registroCliente.apellidos == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese apellidos",
                });
                return false;
            }
            if (
                this.registroCliente.identificacion == "" ||
                this.registroCliente.identificacion == null ||
                this.registroCliente.identificacion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese identificación",
                });
                return false;
            }
            await this.delay(1000);
            // return false;
            vue_global.ajax_peticion("GuardarClienteContrato", this.registroCliente,[
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            let nombreCliente = this.registroCliente.tipoIdentificacion == 6 ? this.registroCliente.razonSocial : this.registroCliente.nombres+' '+this.registroCliente.apellidos;
                            let identificacion = this.registroCliente.identificacion;
                            let destinatariosArray = respuesta.destinatariosArray;
                            let asunto = "Nuevo Cliente";
                            var CuerpoMensaje = `<p>Te informamos la creación de un nuevo cliente</p>
                                        <p> Identificación: ${identificacion}</p>
                                        <p> Nombre:  ${nombreCliente}  </p>`;
                            vue_global.enviar_correo_estandar(destinatariosArray, asunto, CuerpoMensaje);
                            var descripcion=`Creación nuevo cliente : ${nombreCliente}.`;
                            vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);

                            let tipoNotificacion = 'alerta';
                            let tituloNotificacion = 'Nuevo cliente';
                            let mensajeNotificacion = `Se ha creado un nuevo cliente: ${nombreCliente} - ${identificacion}`;
                            let modulo = 'contrato';

                            vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray);
                        }
                        this.terceros = respuesta.terceros;
                        $("#ModalTercero").modal("hide");
                        // alert(JSON.stringify(respuesta));
                        this.$nextTick(() => {
                            if (respuesta.idCreacion.id != "") {
                                // alert('RESPUESTA SUCCESS')
                                this.registro.idCliente =
                                    respuesta.idCreacion.id;
                                $("#sel_tercero")
                                    .val(respuesta.idCreacion.id)
                                    .trigger("change");
                                this.infoAutoComplete = respuesta.idCreacion;
                                // this.cargarBusquedax();
                                // this.updateAutoComplete();
                                this.autoCompleteJS.input.blur();
                                const selection = respuesta.idCreacion.nombre;
                                // alert(selection);
                                this.autoCompleteJS.input.value = selection;
                                // alert('info')
                                const idTercero = respuesta.idCreacion.id;
                                if (idTercero !== 0) {
                                    // Realiza las acciones necesarias aquí
                                    $("#sel_tercero").val(
                                        idTercero.trigger("change")
                                    );
                                    this.obtenerObrasTerceroContratos(
                                        idTercero,
                                        ""
                                    );
                                    this.ListarAdjuntosTerceros(idTercero);
                                }
                            }
                        });
                    },
                ]
            );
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
                            document.getElementById("autoComplete").setAttribute("placeholder", "Loading...");

                            const host = window.location.origin;
                            // Fetch External Data Source
                            const source = await fetch(
                                host + "/ListarClientesContratosApi"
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
                    keys: ["id", "nombre"],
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
                            info.innerHTML = `Mostrando <strong>${data.results.length}</strong>  fuera de <strong>${data.matches.length}</strong> resultados`;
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
        },
        delay(ms) {
            return new Promise((resolve) => setTimeout(resolve, ms));
        },
        NuevoObra() {
            var idTercero = $("#sel_tercero").val();
            if (idTercero == 0 || idTercero == null || idTercero == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione un cliente",
                    timer: 1500,
                });
                return false;
            }
            this.registroObraCliente.idTercero = idTercero;
            $("#ModalObra").modal("show");
            // this.registroObraCliente.idCliente = "";
            this.registroObraCliente.idMunicipio = "";
            this.registroObraCliente.direccion = "";
            this.registroObraCliente.nombre = "";
            this.registroObraCliente.nombreContacto = "";
            this.registroObraCliente.correoContacto = "";
            this.registroObraCliente.telefonoContacto = "";
            this.registroObraCliente.nombre_lugar_exterior = "";
            $("#sel_municipio_obra").val(0).trigger("change");
            $("#sel_pais_obra").val(0).trigger("change");
        },
        CrearObra() {
            this.registroObraCliente.idMunicipio = $("#sel_municipio_obra").val();
            this.registroObraCliente.idPais = $("#sel_pais_obra").val();
            if (
                this.registroObraCliente.nombre == "" ||
                this.registroObraCliente.nombre == null ||
                this.registroObraCliente.nombre == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombre ",
                });
                return false;
            }
            if (
                this.registroObraCliente.idMunicipio == "" ||
                this.registroObraCliente.idMunicipio == null ||
                this.registroObraCliente.idMunicipio == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione municipio",
                });
                return false;
            }
            if (
                this.registroObraCliente.direccion == "" ||
                this.registroObraCliente.direccion == null ||
                this.registroObraCliente.direccion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese dirección",
                });
                return false;
            }
            vue_global.ajax_peticion(
                "GuardarObraClienteContrato",
                this.registroObraCliente,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        this.obras = respuesta.obras;
                        $("#ModalObra").modal("hide");
                        this.$nextTick(() => {
                            if (respuesta.idCreacion != "") {
                                $("#sel_registro_idObra").val(respuesta.idCreacion).trigger("change");
                            }
                        });
                    },
                ]
            );
        },
        // archivos
        vaciarCamposAdjunto() {
            $(".dropify-clear").click();
            $("#txt_nombre_documento").val("");
            this.registroAdjunto.confecha = true;
            $("#txt_fecha_documento").val("");
        },
        NuevoAdjunto() {
            this.botonMostrarAdjunto = "Nuevo";
            this.vaciarCamposAdjunto();
        },
        GuardarArchivoContrato() {
            var nombre = $("#txt_nombre_documento").val();
            var fecha = $("#txt_fecha_documento").val();
            var confecha = this.registroAdjunto.confecha;
            var idContrato = this.registro.id;
            var registro = {
                nombre: nombre,
                idContrato: idContrato,
                fecha: fecha,
                confecha: confecha,
            };
            vue_global.ajax_archivo_peticion(
                "guardarArchivoContrato",
                "file_imagen",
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
                            $(".modal-backdrop").remove();
                            $("#ModalArchivo").modal("hide");
                            this.ListarArchivosContrato();
                        }
                    },
                ]
            );
        },
        ListarArchivosContrato() {
            // this.adjuntosClientesContrato = [];
            var idContrato = this.registro.id;
            var registro = {
                idContrato: idContrato,
            };
            vue_global.ajax_peticion("ListarArchivosContrato", registro, [
                (respuesta) => {
                    if (this.botonMostrar != "Nuevo") {
                        this.adjuntosClientesContrato =
                            respuesta.listarAdjuntosCliente;
                    }
                    this.adjuntosContrato = respuesta.listarAdjuntosContrato;
                    this.listarContratoLegal = respuesta.listarContratoLegal;
                },
            ]);
        },
        listarAdjuntosCliente() {
            this.adjuntosClientesContrato = [];
            var idCliente = this.registro.idCliente;
            var registro = {
                idCliente: idCliente,
            };
            vue_global.ajax_peticion("listarAdjuntosCliente", registro, [
                (respuesta) => {
                    this.adjuntosClientesContrato =
                        respuesta.listarAdjuntosCliente;
                },
            ]);
        },
        MostrarArchivoContrato(rutaUrl, extension) {
            vue_global.mostrar_archivo_frame_v2(rutaUrl, extension);
        },
        ActualizarArchivoContrato() {
            var id = this.registroAdjunto.id;
            var nombre = $("#txt_nombre_documento").val();
            var fecha = $("#txt_fecha_documento").val();
            var confecha = this.registroAdjunto.confecha;
            var idTercero = this.registro.id;
            var registro = {
                nombre: nombre,
                idTercero: idTercero,
                fecha: fecha,
                confecha: confecha,
                idAdjunto: id,
            };
            vue_global.ajax_archivo_peticion(
                "ActualizarArchivoContrato",
                "file_imagen",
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
                            this.ListarArchivosContrato();
                        }
                    },
                ]
            );
        },
        EliminarAdjuntoContrato(id) {
            var registro = {
                id: id,
                botonMostrar: this.botonMostrar,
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
                            "EliminarAdjuntoContrato",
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
                                        this.ListarArchivosContrato();
                                        this.ListarProductosContratos(true);
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        EliminarAdjuntoCliente(id) {
            // Los adjuntos ya cargados del cliente solo los puede eliminar un admin.
            if (this.Tipouser != "admin") {
                this.NoAccion("permiso");
                return false;
            }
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
                            "EliminarAdjuntoCliente",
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
                                        // this.ListarArchivosContrato();
                                        this.listarAdjuntosCliente();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarInformacionArchivoContrato(id) {
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion(
                "MostrarInformacionArchivoContrato",
                registro,
                [
                    (respuesta) => {
                        this.registroAdjunto.id = respuesta.adjunto.id;
                        $(".dropify-clear").click();
                        $("#txt_nombre_documento").val(
                            respuesta.adjunto.nombre
                        );
                        // if (respuesta.adjunto.confecha == 1) {
                        //     respuesta.adjunto.conFecha = true;
                        //     this.registroAdjunto.conFecha = true;
                        // }
                        this.registroAdjunto.conFecha =
                            respuesta.adjunto.conFecha;
                        $("#txt_fecha_documento").val(
                            respuesta.adjunto.fechaVigencia
                        );
                        this.botonMostrarAdjunto = "Mostrar";
                        $("#ModalArchivo").modal("show");
                    },
                ]
            );
        },
        //seguimientos
        NuevoSeguimientoContrato() {
            $("#ModalSeguimientos").modal("show");
            this.vaciarCamposSeguimientos();
            this.botonMostrarSeguimiento = "Nuevo";
        },
        vaciarCamposSeguimientos() {
            $("#sel_tipo_seguimiento").val(0).trigger("change");
            $("#sel_responsable_seguimiento").val(0).trigger("change");
            this.registroSeguimiento.descripcion = "";
            this.registroSeguimiento.paraCliente = false;
            setTimeout(() => {
                $(".select2Seguimiento").select2({
                    dropdownParent: $("#ModalSeguimientos"),
                });
            }, 100);
        },
        GuardarAlistamientoContrato() {
            var file_imagen = "file_alistamientos";
            var registro = {
                idContrato: this.registro.id,
            };
            vue_global.ajax_archivo_peticion(
                "GuardarAlistamientoContrato",
                file_imagen,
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
                            $("#modalAlistamientos").modal("hide");
                            this.filtrarAdjunto(5);
                        }
                    },
                ]
            );
        },
        GuardarSeguimientoContrato() {
            var tipoSeguimiento = $("#sel_tipo_seguimiento").val();
            var idResponsable = $("#sel_responsable_seguimiento").val();
            this.registroSeguimiento.idContrato = this.registro.id;
            this.registroSeguimiento.idCliente = this.registro.idCliente;
            this.registroSeguimiento.nombreCliente =
                this.registro.nombreCliente;
            if (
                this.registroSeguimiento.descripcion == "" ||
                this.registroSeguimiento.descripcion == null ||
                this.registroSeguimiento.descripcion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese descripción",
                });
                return false;
            }
            if (
                tipoSeguimiento == "" ||
                tipoSeguimiento == null ||
                tipoSeguimiento == undefined ||
                tipoSeguimiento == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione tipo seguimiento",
                });
                return false;
            }
            this.registroSeguimiento.idResponsable = idResponsable;
            this.registroSeguimiento.tipoSeguimiento = tipoSeguimiento;
            var file_imagen = "file_imagen_seguimiento";
            vue_global.ajax_archivo_peticion(
                "GuardarSeguimientoContrato",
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
                            var asunto = "Nuevo seguimiento";
                            var destinatariosArray =
                                respuesta.arrayCorreosContratos;
                            var nombreCrea = respuesta.nombreCrea;
                            var codigoContrato = respuesta.codigoContrato;
                            // destinatariosArray = [
                            //     "heynerlbr@gmail.com",
                            //     "derinjos2436@hotmail.com",
                            // ];
                            this.EnvioCorreoSeguimientoContrato(
                                destinatariosArray,
                                asunto,
                                codigoContrato,
                                nombreCrea
                            );
                            $("#ModalSeguimientos").modal("hide");
                            this.ListarSeguimientoContrato();
                            this.ListarComentariosCliente();
                            Pusher.logToConsole = true;
                        }
                    },
                ]
            );
        },
        ActualizarSeguimientoContrato() {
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
                        this.registroSeguimiento.idCliente =
                            this.registro.idCliente;
                        this.registroSeguimiento.nombreCliente =
                            this.registro.nombreCliente;
                        var tipoSeguimiento = $("#sel_tipo_seguimiento").val();
                        var idResponsable = $(
                            "#sel_responsable_seguimiento"
                        ).val();
                        if (
                            this.registroSeguimiento.descripcion == "" ||
                            this.registroSeguimiento.descripcion == null ||
                            this.registroSeguimiento.descripcion == undefined
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese descripción",
                            });
                            return false;
                        }
                        if (
                            tipoSeguimiento == "" ||
                            tipoSeguimiento == null ||
                            tipoSeguimiento == undefined ||
                            tipoSeguimiento == 0
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione tipo seguimiento",
                            });
                            return false;
                        }
                        this.registroSeguimiento.idResponsable = idResponsable;
                        this.registroSeguimiento.tipoSeguimiento =
                            tipoSeguimiento;
                        vue_global.ajax_peticion(
                            "ActualizarSeguimientoContrato",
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
                                        $("#ModalSeguimientos").modal("hide");
                                        this.ListarSeguimientoContrato();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ListarSeguimientoContrato() {
            this.seguimientos = [];
            var idContrato = this.registro.id;
            var registro = {
                idContrato: idContrato,
            };
            vue_global.ajax_peticion("ListarSeguimientoContrato", registro, [
                (respuesta) => {
                    this.seguimientos = respuesta.seguimientos;
                },
            ]);
        },
        EliminarSeguimientoContrato(id) {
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
                            "EliminarSeguimientoContrato",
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
                                        this.ListarSeguimientoContrato();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarSeguimientoContrato(id) {
            $("#ModalSeguimientos").modal("show");
            this.botonMostrarSeguimiento = "Mostrar";
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarSeguimientoContrato", registro, [
                (respuesta) => {
                    this.registroSeguimiento.id = respuesta.seguimiento.id;
                    this.registroSeguimiento.descripcion =
                        respuesta.seguimiento.descripcion;
                    this.registroSeguimiento.idResponsable =
                        respuesta.seguimiento.idResponsable;
                    this.registroSeguimiento.idUsuarioCrea =
                        respuesta.seguimiento.idUsuarioCrea;
                    this.registroSeguimiento.fechaCrea =
                        respuesta.seguimiento.fechaCrea;
                    this.registroSeguimiento.tipoSeguimiento =
                        respuesta.seguimiento.tipoSeguimiento;
                    this.registroSeguimiento.idContrato =
                        respuesta.seguimiento.idContrato;
                    $("#sel_tipo_seguimiento")
                        .val(respuesta.seguimiento.tipoSeguimiento)
                        .trigger("change");
                    $("#sel_responsable_seguimiento")
                        .val(respuesta.seguimiento.idResponsable)
                        .trigger("change");
                },
            ]);
        },
        ObtenerPrimeraLetra(dato) {
            if (dato != "" && dato != undefined) {
                var word = dato;
                var firstLetter = word.charAt(0).toUpperCase();
                return firstLetter;
            }
        },
        NuevoArchivoCompromiso(id) {
            this.registroSeguimiento.id = id;
            $("#ModalArchivoCompromiso").modal("show");
            $(".dropify-clear").click();
        },
        GuardarArchivoCompromiso() {
            var id = this.registroSeguimiento.id;
            var registro = {
                id: id,
            };
            vue_global.ajax_archivo_peticion(
                "GuardarArchivoCompromiso",
                "file_imagen_comprimiso",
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
                            $("#ModalArchivoCompromiso").modal("hide");
                            this.ListarSeguimientoContrato();
                        }
                    },
                ]
            );
        },
        NuevoImportar() { 
            $("#ModalImportacion").modal("show");
        },
        GuardarArchivoImportacion() {
            var formato_cotizacion = $("#sel_formato_cotizacion").val();
            var id = this.registro.id;
            var tipo_beneficio = this.registro.tipo_beneficio;
            var porcentaje = this.registro.porc_beneficio;
            var beneficios_tributarios = this.registro.beneficios_tributarios;
            var registro = {
                id: id,
                tipo_beneficio: tipo_beneficio,
                porcentaje: porcentaje,
                beneficios_tributarios: beneficios_tributarios,
                formato_cotizacion: formato_cotizacion,
            };
            this.MostrarMensajeCargando();
            vue_global.ajax_archivo_peticion(
                "GuardarArchivoImportacion",
                "file_imagen_importacion",
                registro,
                [
                    (respuesta) => {
                        $("#contendorAlertasCotizacion").html("");
                        if (respuesta.Tipo != "info") {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                            });
                        } else {
                            this.cargandoListaProductos = 3;
                            $("#file_imagen_importacion_creacion").val("");
                            this.ListarProductosContratos();
                            $("#contendorAlertasCotizacion").html(
                                respuesta.Respuesta
                            );
                        }
                        if (respuesta.Tipo == "success") {
                            Swal.close();
                            $("#ModalImportacion").modal("hide");
                            this.ListarProductosContratos();
                        }
                    },
                ]
            );
        },
        GuardarArchivoImportacionCreacion() {
            var formato_cotizacion = $("#sel_formato_cotizacion").val();
            $("#contendorAlertasCotizacion").html("");
            var id = this.registro.id;
            var linea = $("#sel_linea").val();
            if (linea == "0" || linea == undefined || linea == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Seleccione Línea para continuar",
                    timer: 1500,
                });
                return false;
            }
            var archivo = $("#file_imagen_importacion_creacion").val();
            if (archivo == "" || archivo == null || archivo == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "No se ha seleccionado ningún archivo.",
                    timer: 1500,
                });
                return false;
            }
            if (this.productos.length > 0) {
                Swal.fire({
                    title: "Ya existe una cotización para este contrato",
                    text: "¿Desea reemplazarla o agregarla como una cotización adicional?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Agregar",
                    cancelButtonText: "Reemplazar",
                }).then((result) => {
                    if (result.isConfirmed) {
                        // $("#file_cotizacion").css("display", "none");
                        this.cargandoListaProductos = 0;
                        // Opción 1 seleccionada
                        var tipo_beneficio = this.registro.tipo_beneficio;
                        var porcentaje = this.registro.porc_beneficio;
                        var beneficios_tributarios =
                            this.registro.beneficios_tributarios;
                        var registro = {
                            id: id,
                            linea: linea,
                            opcion: "agregar",
                            tipo_beneficio: tipo_beneficio,
                            porcentaje: porcentaje,
                            beneficios_tributarios: beneficios_tributarios,
                            formato_cotizacion: formato_cotizacion,
                        };
                        vue_global.ajax_archivo_peticion(
                            "GuardarArchivoImportacion",
                            "file_imagen_importacion_creacion",
                            registro,
                            [
                                (respuesta) => {
                                    $("#contendorAlertasCotizacion").html("");
                                    if (respuesta.Tipo != "info") {
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });
                                    } else {
                                        this.cargandoListaProductos = 3;
                                        $(
                                            "#file_imagen_importacion_creacion"
                                        ).val("");
                                        this.ListarProductosContratos();
                                        $("#contendorAlertasCotizacion").html(
                                            respuesta.Respuesta
                                        );
                                    }
                                    if (respuesta.Tipo == "success") {
                                        $(
                                            "#file_imagen_importacion_creacion"
                                        ).val("");
                                        this.ListarProductosContratos();
                                        this.ListarArchivosContrato();
                                        this.mostrarImportarCrear = "No";
                                    }
                                },
                            ]
                        );
                    } else if (result.dismiss === Swal.DismissReason.cancel) {
                        // $("#file_cotizacion").css("display", "none");
                        this.cargandoListaProductos = 0;
                        // Opción 2 seleccionada
                        var tipo_beneficio = this.registro.tipo_beneficio;
                        var porcentaje = this.registro.porc_beneficio;
                        var beneficios_tributarios = this.registro.beneficios_tributarios;
                        var registro = {
                            id: id,
                            linea: linea,
                            opcion: "reemplazar",
                            tipo_beneficio: tipo_beneficio,
                            porcentaje: porcentaje,
                            beneficios_tributarios: beneficios_tributarios,
                            formato_cotizacion: formato_cotizacion,
                        };
                        vue_global.ajax_archivo_peticion(
                            "GuardarArchivoImportacion",
                            "file_imagen_importacion_creacion",
                            registro,
                            [
                                (respuesta) => {
                                    $("#contendorAlertasCotizacion").html("");
                                    if (respuesta.Tipo != "info") {
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });
                                    } else {
                                        this.cargandoListaProductos = 3;
                                        $("#file_imagen_importacion_creacion").val("");
                                        this.ListarProductosContratos();
                                        $("#contendorAlertasCotizacion").html(respuesta.Respuesta);
                                    }
                                    if (respuesta.Tipo == "success") {
                                        $(
                                            "#file_imagen_importacion_creacion"
                                        ).val("");
                                        this.ListarProductosContratos();
                                        this.ListarArchivosContrato();
                                        this.mostrarImportarCrear = "No";
                                    }
                                },
                            ]
                        );
                    }
                });
            } else {
                if (archivo != "") {
                    // $("#file_cotizacion").css("display", "none");
                }
                this.cargandoListaProductos = 0;
                var tipo_beneficio = this.registro.tipo_beneficio;
                var porcentaje = this.registro.porc_beneficio;
                var beneficios_tributarios =
                    this.registro.beneficios_tributarios;
                var registro = {
                    id: id,
                    linea: linea,
                    option: "",
                    tipo_beneficio: tipo_beneficio,
                    porcentaje: porcentaje,
                    beneficios_tributarios: beneficios_tributarios,
                    formato_cotizacion: formato_cotizacion,
                };
                vue_global.ajax_archivo_peticion(
                    "GuardarArchivoImportacion",
                    "file_imagen_importacion_creacion",
                    registro,
                    [
                        (respuesta) => {
                            $("#contendorAlertasCotizacion").html("");
                            if (respuesta.Tipo != "info") {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                            } else {
                                this.cargandoListaProductos = 3;
                                // $("#file_cotizacion").css("display", "");
                                $("#file_imagen_importacion_creacion").val("");
                                this.ListarProductosContratos();
                                $("#contendorAlertasCotizacion").html(
                                    respuesta.Respuesta
                                );
                            }
                            if (respuesta.Tipo == "success") {
                                $("#file_imagen_importacion_creacion").val("");
                                this.ListarProductosContratos();
                                this.ListarArchivosContrato();
                                this.mostrarImportarCrear = "No";
                            }
                        },
                    ]
                );
            }
        },
        guardarCotizacion(registro) {
            var reg = registro;
            var registro = {
                id: id,
                linea: linea,
            };
            this.MostrarMensajeCargando();
            vue_global.ajax_archivo_peticion(
                "GuardarArchivoImportacion",
                "file_imagen_importacion_creacion",
                registro,
                [
                    (respuesta) => {
                        $("#contendorAlertasCotizacion").html("");
                        if (respuesta.Tipo != "info") {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                            });
                        } else {
                            this.cargandoListaProductos = 3;
                            $("#file_imagen_importacion_creacion").val("");
                            this.ListarProductosContratos();
                            $("#contendorAlertasCotizacion").html(
                                respuesta.Respuesta
                            );
                        }
                        if (respuesta.Tipo == "success") {
                            $("#file_imagen_importacion_creacion").val("");
                            setTimeout(() => {
                                Swal.close();
                            }, 2000);
                            this.ListarProductosContratos();
                            this.mostrarImportarCrear = "No";
                        }
                    },
                ]
            );
        },
        ListarProductosContratos(cargando) {
            var idContrato = this.registro.id;
            var registro = {
                idContrato: idContrato,
            };
            vue_global.ajax_peticion("ListarProductosContratos", registro, [
                (respuesta) => {
                    this.cargandoProductos = "0";
                    this.productos = respuesta.productos;
                    if (respuesta.Tipo == "success") {
                        if (this.productos.length == 0 && !cargando) {
                            this.cargandoListaProductos = 2;
                            setTimeout(() => {
                                // $("#file_cotizacion").css("display", "");
                                this.cargandoListaProductos = 3;
                            }, 3000);
                            return false;
                        }
                        if (!cargando) {
                            this.cargandoListaProductos = 1;
                        }
                        setTimeout(() => {
                            this.cargandoListaProductos = 3;
                        }, 3000);
                    } else {
                        this.cargandoListaProductos = 2;
                        setTimeout(() => {
                            this.cargandoListaProductos = 3;
                        }, 5000);
                    }
                },
            ]);
        },
        ObtenerinformacionControl() {
            this.ListarRadicadosContratos();
            this.ListarHistorialCotizacion();
        },
        ListarRadicadosContratos() {
            this.radicados = [];
            // return
            var idContrato = this.registro.id;
            var registro = {
                idContrato: idContrato,
            }; 
            vue_global.ajax_peticion("ListarRadicadosContratos", registro, [
                (respuesta) => { 
                    this.radicados = respuesta.radicados;
                    this.totalesEjecucion.totalRadicado = this.formatear_numeros(this.TotalRadicado());
                    this.totalesEjecucion.totalCotizacionInicial = this.formatear_numeros(respuesta.totalCotizacionInicial);
                    this.totalesEjecucion.totalAdicionales = this.formatear_numeros(respuesta.totalAdicionales);
                    this.totalesEjecucion.totalDescontratados = this.formatear_numeros(respuesta.totalDescontratados);
                    this.totalesEjecucion.porcentajeAdicionales = this.formatear_numeros((respuesta.totalAdicionales / respuesta.totalCotizacionInicial) * 100);
                    this.totalesEjecucion.porcentajeEjecucion = this.formatear_numeros((this.TotalRadicado() / respuesta.totalCotizacionInicial) * 100);
                },
            ]);
        },
        ListarHistorialCotizacion() {
            this.historialCotizacion = [];
            let idContrato = this.registro.id;
            let registro = {
                idContrato: idContrato,
            };
            vue_global.ajax_peticion("ListarHistorialCotizacion", registro, [
                (respuesta) => {
                    this.historialCotizacion = respuesta.historial;
                    this.cargandoHistorialCotizacion = 0;
                },
            ]);
        },
        TotalRadicado() {
            let totalRadicado = 0;
            this.radicados.forEach((rad) => {
                if (rad.estado != "6" && rad.estado_facturacion != 0) {
                    totalRadicado += Number(rad.valor_radicado_total);
                }
            });
            return totalRadicado;
        },
        MostrarRadicado(id, accion, estado) {
            // Llamar a tu función AJAX con el ID
            // this.$root.idCompartido = id;
            window.localStorage.setItem("idCompartido", id);
            // window.location.href = `/radicacion`;
            this.$nextTick(() => {
                console.log(estado.toString());
                window.open("/radicacion", "_blank");
            });
        },
        EliminarProductoContrato(id) {
            // this.registro.id = id;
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
                            "EliminarProductoContrato",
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
                                        this.ListarProductosContratos();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        VerResumen() {
            // this.botonMostrarResumen = "ver";
            this.botonMostrarResumen = "ver";
        },
        vaciarCamposMiembros() {
            $("#sel_miembro").val(0).trigger("change");
        },
        NuevoMiembroContrato() {
            this.vaciarCamposMiembros();
            $("#sel_miembro").prop("disabled", false);
            $("#ModalMiembro").modal("show");
            this.botonMostrarMiembro = "Nuevo";
        },
        GuardarMiembroContrato() {
            var idUsuario = $("#sel_miembro").val();
            this.registroMiembro.idContrato = this.registro.id;
            if (
                idUsuario == "" ||
                idUsuario == null ||
                idUsuario == undefined ||
                idUsuario == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione miembro",
                });
                return false;
            }
            this.registroMiembro.idUsuario = idUsuario;
            vue_global.ajax_peticion(
                "GuardarMiembroContrato",
                this.registroMiembro,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            $("#ModalMiembro").modal("hide");
                            this.ListarMiembroContrato();
                        }
                    },
                ]
            );
        },
        EliminarMiembroContrato(id) {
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
                        let registro = {
                            id: id,
                        }
                        vue_global.ajax_peticion("EliminarMiembroContrato", registro,[
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarMiembroContrato();
                                        $("#ModalParticipantes").modal("hide");
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ListarMiembroContrato() {
            var registro = {
                idContrato: this.registro.id,
            };
            vue_global.ajax_peticion("ListarMiembroContrato", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.cargandoMiembros = 0;
                        this.miembros = respuesta.miembros;
                    }
                },
            ]);
        },
        MostrarMiembroContrato(id, accion) {
            var registro = {
                id: id,
            };
            this.botonMostrarMiembro = "Editar";
            vue_global.ajax_peticion("MostrarMiembroContrato", registro, [
                (respuesta) => {
                    var idUsuario = respuesta.miembro.idUsuario;
                    $("#sel_miembro").val(idUsuario).trigger("change");
                    this.registroMiembro.id = respuesta.miembro.id;
                    if (respuesta.Tipo == "success") {
                        $("#ModalMiembro").modal("show");
                        switch (accion) {
                            case "Editar":
                                this.botonMostrarMiembro = "Editar";
                                $("#sel_miembro").prop("disabled", false);
                                break;
                            case "Ver":
                                this.botonMostrarMiembro = "Ver";
                                $("#sel_miembro").prop("disabled", true);
                                break;
                        }
                    }
                },
            ]);
        },
        ActualizarMiembroContrato() {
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
                        var idUsuario = $("#sel_miembro").val();
                        if (
                            idUsuario == "" ||
                            idUsuario == null ||
                            idUsuario == undefined ||
                            idUsuario == 0
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione miembro",
                            });
                            return false;
                        }
                        this.registroMiembro.idUsuario = idUsuario;
                        vue_global.ajax_peticion(
                            "ActualizarMiembroContrato",
                            this.registroMiembro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#ModalMiembro").modal("hide");
                                        this.ListarMiembroContrato();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        mostrarImportarCrearForm() {
            var valor = this.mostrarImportarCrear;
            switch (valor) {
                case "Si":
                    this.mostrarImportarCrear = "No";
                    break;
                case "No":
                    this.mostrarImportarCrear = "Si";
                    this.$nextTick(() => {
                        $(".dropify").dropify({
                            messages: {
                                default:
                                    "Arrastra y suelta un archivo aquí o haz clic",
                                replace:
                                    "Arrastra y suelta un archivo aquí o haz clic para reemplazar",
                                remove: "Eliminar",
                                error: "Ups, ocurrió un error.",
                            },
                        });
                        $("#file_imagen_importacion_creacion").click();
                    });
                    break;
            }
        },
        ListarAdjuntosTerceros(idTercero) {
            var registro = {
                idTercero: idTercero,
            };
            // if ($.fn.dataTable.isDataTable("#table_obras")) {
            //     var table = $("#table_obras").DataTable();
            //     table.destroy();
            // }
            vue_global.ajax_peticion("ListarAdjuntosTerceros", registro, [
                (respuesta) => {
                    this.adjuntosClientesContrato =
                        respuesta.listarAdjuntosCliente;
                },
            ]);
        },
        // Archivos que el usuario agregó al dropzone del cliente y que todavía no se
        // guardan. Se envían junto con el contrato para que el backend los guarde en
        // la misma transacción.
        agregarAdjuntoClientePendiente(file) {
            var nombre = file.name;
            var partes = nombre.split(".");
            var extension = partes.length > 1 ? partes.pop().toLowerCase() : "";
            this.adjuntosClientePendientes.push({
                nombre: partes.join("."),
                extension: extension,
                tamanomb: (file.size / 1048576).toFixed(2),
                file: file,
            });
        },
        removerAdjuntoClientePendiente(file) {
            var indice = this.adjuntosClientePendientes.findIndex(
                (item) => item.file === file
            );
            if (indice != -1) {
                this.adjuntosClientePendientes.splice(indice, 1);
            }
        },
        QuitarAdjuntoClientePendiente(item) {
            if (window.dropzoneAdjuntoCliente) {
                // El evento removedfile lo saca de adjuntosClientePendientes.
                window.dropzoneAdjuntoCliente.removeFile(item.file);
                return false;
            }
            this.removerAdjuntoClientePendiente(item.file);
        },
        obtenerAdjuntosClientePendientes() {
            return this.adjuntosClientePendientes.map((item) => item.file);
        },
        // Alerta de espera mientras se guarda el contrato. Se cierra sola cuando se
        // muestra el mensaje del resultado, tanto si sale bien como si sale mal.
        mostrarAlertaGuardando(titulo) {
            Swal.fire({
                title: titulo,
                text: "Por favor espere...",
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });
        },
        actualizarProgresoGuardado(porcentaje) {
            if (!Swal.isVisible()) {
                return false;
            }
            var contenedor = Swal.getHtmlContainer();
            if (!contenedor) {
                return false;
            }
            contenedor.textContent =
                porcentaje < 100
                    ? "Subiendo adjuntos " + porcentaje + "%"
                    : "Guardando la información, por favor espere...";
        },
        cerrarAlertaGuardando() {
            try {
                if (Swal.isVisible()) {
                    Swal.close();
                }
            } catch (e) {
                console.error("No se pudo cerrar la alerta de espera:", e);
            }
        },
        // El mensaje del resultado se muestra en un tick aparte para que el cierre de
        // la alerta de espera no interfiera y para que ningún problema de la alerta
        // interrumpa lo que falta hacer después de guardar.
        mostrarResultadoGuardado(respuesta) {
            setTimeout(() => {
                Swal.fire({
                    icon: respuesta.Tipo,
                    title: respuesta.Titulo,
                    text: respuesta.Respuesta,
                    timer: 1500,
                });
            }, 0);
        },
        errorGuardado(error, mensaje) {
            // Cuando no hay respuesta del servidor manejar_error_ajax ya avisó, si no
            // hay que cerrar la alerta de espera con el mensaje del error.
            if (error && error.response) {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: mensaje,
                });
                return false;
            }
            if (Swal.isVisible() && Swal.isLoading()) {
                Swal.close();
            }
        },
        limpiarAdjuntosClientePendientes() {
            if (window.dropzoneAdjuntoCliente) {
                window.dropzoneAdjuntoCliente.removeAllFiles(true);
            }
            this.adjuntosClientePendientes = [];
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
                "10": "Oct",
                "11": "Nov",
                "12": "Dic",
            };
            var partes = fechaSinTiempo.split("-");
            var anio = partes[0];
            var mes = meses[partes[1]];
            var dia = partes[2];
            return dia + " " + mes + ", " + anio;
        }
        ,
        reemplazarSaltosDeLinea(texto) {
            if (texto == null) {
                return texto;
            }
            var textoConSaltosSimples = texto.replace(/\n+/g, "\n");
            var textoConBr = textoConSaltosSimples.replace(/\n/g, "<br>");
            return textoConBr;
        },
        AprobarContrato() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea aprobar el contrato?",
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Aprobar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var registro = {
                            idContrato: this.registro.id,
                        };
                        vue_global.ajax_peticion("AprobarContrato", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    var destinatariosArray =
                                        respuesta.arrayCorreosContratos;
                                    if (
                                        this.contratoInformacion.postVenta == 1
                                    ) {
                                        destinatariosArray.push(
                                            "supervisorpostventabga@ventanar.com"
                                        );
                                    }
                                    var nombreTercero = respuesta.nombreTercero;
                                    var nombreObra = respuesta.nombreObra;
                                    var asunto = "Contrato Aprobado";
                                    // destinatariosArray = [
                                    //     "heynerlbr@gmail.com",
                                    //     "derinjos2436@hotmail.com",
                                    // ];
                                    vue_contratos.EnvioCorreoAprobacionContrato(
                                        destinatariosArray,
                                        asunto,
                                        nombreTercero,
                                        nombreObra
                                    );
                                    // this.Listar();
                                    // this.volverMain();
                                    this.registro.estado = "APROBADO";
                                    // this.volverMain();
                                    // this.Listar();
                                    // this.Mostrar(
                                    //     this.registro.id,
                                    //     "Editar"
                                    // );
                                    // this.CerrarModal();
                                }
                            },
                        ]);
                    }
                });
        },
        PendienteContrato() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea pasar a pendiente  el contrato?",
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Cambiar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var registro = {
                            idContrato: this.registro.id,
                        };
                        vue_global.ajax_peticion(
                            "PendienteContrato",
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
                                        // this.Listar();
                                        // this.volverMain();
                                        this.registro.estado = "PENDIENTE";
                                        // this.Mostrar(
                                        //     this.registro.id,
                                        //     "Editar"
                                        // );
                                        // this.CerrarModal();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        saveData(data) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    var clausula = $("#txt_cl_modalidad").val();
                    var registro = {
                        idContrato: this.registro.id,
                        modalidad: data,
                        clausula: clausula,
                    };
                    vue_global.ajax_peticion(
                        "guardarAutomaticoModalidad",
                        registro,
                        [
                            (respuesta) => {
                                $(".msg_cargando").html(" guardando ....");
                                setTimeout(() => {
                                    $(".msg_cargando").html("");
                                }, 1000);
                                resolve();
                            },
                        ]
                    );
                }, 1000);
            });
        },
        saveDataValor(data) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    var clausula = $("#txt_cl_valor").val();
                    var registro = {
                        idContrato: this.registro.id,
                        valor: data,
                        clausula: clausula,
                    };
                    vue_global.ajax_peticion(
                        "guardarAutomaticoValor",
                        registro,
                        [
                            (respuesta) => {
                                $(".msg_cargando").html("guardando ....");
                                setTimeout(() => {
                                    $(".msg_cargando").html("");
                                }, 1000);
                                resolve();
                            },
                        ]
                    );
                }, 1000);
            });
        },
        saveDataForma(data) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    var clausula = $("#txt_cl_forma").val();
                    var registro = {
                        idContrato: this.registro.id,
                        forma: data,
                        clausula: clausula,
                    };
                    vue_global.ajax_peticion(
                        "guardarAutomaticoForma",
                        registro,
                        [
                            (respuesta) => {
                                $(".msg_cargando").html("guardando ....");
                                setTimeout(() => {
                                    $(".msg_cargando").html("");
                                }, 1000);
                                resolve();
                            },
                        ]
                    );
                }, 1000);
            });
        },
        saveDataPlazo(data) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    var clausula = $("#txt_cl_plazo").val();
                    var registro = {
                        idContrato: this.registro.id,
                        plazo: data,
                        clausula: clausula,
                    };
                    vue_global.ajax_peticion(
                        "guardarAutomaticoPlazo",
                        registro,
                        [
                            (respuesta) => {
                                $(".msg_cargando").html("guardando ....");
                                setTimeout(() => {
                                    $(".msg_cargando").html("");
                                }, 1000);
                                resolve();
                            },
                        ]
                    );
                }, 1000);
            });
        },
        saveDataMultas(data) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    var clausula = $("#txt_cl_nultas").val();
                    var registro = {
                        idContrato: this.registro.id,
                        multas: data,
                        clausula: clausula,
                    };
                    vue_global.ajax_peticion(
                        "guardarAutomaticoMultas",
                        registro,
                        [
                            (respuesta) => {
                                $(".msg_cargando").html("guardando ....");
                                setTimeout(() => {
                                    $(".msg_cargando").html("");
                                }, 1000);
                                resolve();
                            },
                        ]
                    );
                }, 1000);
            });
        },
        saveDataClaPenal(data) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    var clausula = $("#txt_cl_penal").val();
                    var registro = {
                        idContrato: this.registro.id,
                        penal: data,
                        clausula: clausula,
                    };
                    vue_global.ajax_peticion(
                        "guardarAutomaticoClaPenal",
                        registro,
                        [
                            (respuesta) => {
                                $(".msg_cargando").html("guardando ....");
                                setTimeout(() => {
                                    $(".msg_cargando").html("");
                                }, 1000);
                                resolve();
                            },
                        ]
                    );
                }, 1000);
            });
        },
        saveDataGarantia(data) {
            return new Promise((resolve) => {
                setTimeout(() => {
                    var clausula = $("#txt_cl_garantia").val();
                    var registro = {
                        idContrato: this.registro.id,
                        garantias: data,
                        clausula: clausula,
                    };
                    vue_global.ajax_peticion(
                        "guardarAutomaticoGarantia",
                        registro,
                        [
                            (respuesta) => {
                                $(".msg_cargando").html("guardando ....");
                                setTimeout(() => {
                                    $(".msg_cargando").html("");
                                }, 1000);
                                resolve();
                            },
                        ]
                    );
                }, 1000);
            });
        },
        ActualizarResumen() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar el resumen?",
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Cambiar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // var registro = {
                        //     idContrato: this.registro.id,
                        // };
                        this.registroResumen.id_contrato = this.registro.id;
                        this.registroResumen.fechaInicio =
                            this.registro.fechaCrea;
                        this.registroResumen.fechaFin = this.registro.fechaFin;
                        vue_global.ajax_peticion(
                            "ActualizarResumenContrato",
                            this.registroResumen,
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
                                            this.MostrarResumenContrato(
                                                this.registro.id
                                            );
                                        }, 1000);
                                        $("#resumen_editar").hide();
                                        $("#resumen_ver").show();
                                        this.botonMostrar = "Ver";
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarMensajeCargando() {
            Swal.fire({
                // position: "top-end",
                icon: "info",
                title: "Cargando por favor espera",
                showConfirmButton: false,
                // timer: 1500
            });
        },
        AbrirModalRadicado(id, estado, codigo) {
            let registro = {
                idContrato: id,
                idLinea: this.registro.idLinea,
                idCliente: this.registro.idCliente,
            };
            vue_global.ajax_peticion("GetCodigoObra", registro, [
                (respuesta) => {
                    this.codigoRadicacion.codigoObra = respuesta.codigoObra;
                },
            ]);
            $(".alert-cod").css("display", "none");
            $("#ModalAprobacion").modal("show");
            this.codigoRadicacion.id_contrato = id;
            if (estado == "RADICADO") {
                this.codigoRadicacion.codigoObra = codigo;
                $(".accion-cod").prop("disabled", true);
                $(".alert-cod").css("display", "");
                $(".btn-cod-obra").css("display", "none");
                setTimeout(() => {
                    $(".alert-cod").css("display", "none");
                }, 2000);
            } else {
                this.codigoRadicacion.codigoObra = "";
                $(".accion-cod").prop("disabled", false);
                $(".btn-cod-obra").css("display", "");
            }
        },
        GuardarCodigoRadicacion() {
            var self = this;
            var fechaInicio = $("#txt_fecha_inicio_aprobar").val();
            var fechaFin = $("#txt_fecha_fin_aprobar").val();
            // alert(fechaFin);
            // alert(fechaInicio);
            // return false;
            if (fechaFin == "" || fechaFin == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "alerta",
                    text: "por favor selecciona la fecha de fin",
                });
                return false;
            }
            var registro = {
                id_contrato: this.codigoRadicacion.id_contrato,
                codigoObra: this.codigoRadicacion.codigoObra,
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                idLinea: this.registro.idLinea,
            };
            vue_global.ajax_peticion("GuardarCodigoRadicacion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        var asunto =
                            "Aprobación de contrato con código " +
                            this.codigoRadicacion.codigoObra;
                        var destinatariosArray =
                            respuesta.arrayCorreosContratos;
                        var codigoContrato = this.codigoRadicacion.codigoObra;
                        var nombreTercero = respuesta.nombreTercero;
                        var nombreObra = respuesta.nombreObra;
                        // destinatariosArray = [
                        //     "heynerlbr@gmail.com",
                        //     "derinjos2436@hotmail.com",
                        // ];
                        self.volverMain();
                        self.Listar();
                        self.EnvioCorreoAprobadoContrato(
                            destinatariosArray,
                            asunto,
                            codigoContrato,
                            nombreTercero,
                            nombreObra
                        );
                        $("#ModalAprobacion").modal("hide");
                    } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                    }
                },
            ]);
        },
        ListarComentariosCliente() {
            vue_global.ajax_peticion(
                "ListarComentariosCliente",
                this.registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            this.comentariosCliente =
                                respuesta.comentariosCliente;
                        }
                    },
                ]
            );
        },
        copiarTexto(fechaReg, descripcion, id) {
            var fecha = this.convertirFecha(fechaReg);
            $(`#btn_copiar${id}`).css("display", "none");
            $(`#txt_copiado${id}`).css("display", "");
            navigator.clipboard
                .writeText(fecha + " - " + descripcion)
                .then(() => {})
                .catch((error) => {
                    console.error("Error al copiar el texto: " + error);
                });
            setTimeout(() => {
                $(`#txt_copiado${id}`).css("display", "none");
                $(`#btn_copiar${id}`).css("display", "");
            }, 2000);
        },
        copiarTodo() {
            // Supongamos que tienes el array de objetos JSON llamado "datos"
            var datos = this.comentariosCliente;
            // Recorrer el array y concatenar los datos
            let resultado = "";
            datos.forEach((objeto) => {
                resultado += `${this.convertirFecha(objeto.fechaCrea)} - ${
                    objeto.descripcion
                }\n\n`;
            });
            navigator.clipboard
                .writeText(resultado)
                .then(() => {})
                .catch((error) => {
                    console.error("Error al copiar el texto: " + error);
                });
        },
        CerrarListaComentarios() {
            this.comentariosCliente = [];
        },
        mostrarTotalesContrato() {
            var idContrato = this.registro.id;
            var registro = {
                idContrato: idContrato,
            };
            vue_global.ajax_peticion("mostrarTotalesContrato", registro, [
                (respuesta) => { 
                    if (respuesta.Tipo == "success") {
                        this.totalesContrato = respuesta.totales;
                        $("#txt_porcentaje_descuento").val(
                            respuesta.totales.porcentaje_descuento
                        );
                        $("#txt_porcentaje_administracion").val(
                            respuesta.totales.porcentaje_administracion
                        );
                        $("#txt_porcentaje_imprevistos").val(
                            respuesta.totales.porcentaje_imprevistos
                        );
                        $("#txt_porcentaje_utilidad").val(
                            respuesta.totales.porcentaje_utilidad
                        );
                        $("#txt_porcentaje_iva_sobre_utilidad").val(
                            respuesta.totales.porcentaje_iva_sobre_utilidad
                        );
                        $("#txt_porcentaje_iva").val(
                            respuesta.totales.porcentaje_iva
                        );
                        $("#sel_tipo_iva").val(respuesta.totales.idTipoIva);
                        if (
                            respuesta.totales.porcentaje_administracion > 0 &&
                            respuesta.totales.porcentaje_imprevistos > 0 &&
                            respuesta.totales.porcentaje_utilidad > 0
                        ) {
                            this.aplicaAIU = true;
                        }
                        this.tipoIva = respuesta.totales.idTipoIva;
                    }
                },
            ]);
        },
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        ChangeTipoIva() {
            const tipoIva = $("#sel_tipo_iva").val();
            if (tipoIva == 1 || tipoIva == 2) {
                $("#txt_porcentaje_iva").val(19);
            } else {
                $("#txt_porcentaje_iva").val(0);
            }
            this.ActualizarValoresTotales();
        },
        ActualizarValoresTotales() {
            const idContrato = this.registro.id;
            var porcentaje_descuento = $("#txt_porcentaje_descuento").val();
            var porcentaje_iva_sobre_utilidad = $("#txt_porcentaje_iva_sobre_utilidad").val();
            var tipo_iva = $("#sel_tipo_iva").val();
            var porcentaje_iva = $("#txt_porcentaje_iva").val();
            var porcentaje_administracion = $("#txt_porcentaje_administracion").val();
            var porcentaje_imprevistos = $("#txt_porcentaje_imprevistos").val();
            var porcentaje_utilidad = $("#txt_porcentaje_utilidad").val();
            var base = $("#txt_base_dinero").val();
            if (base == "" && base == undefined) {
                return false;
            }
            base = base.split(".").join("");
            var registro = {
                base: base,
                idContrato: idContrato,
                porcentaje_descuento: porcentaje_descuento,
                porcentaje_administracion: porcentaje_administracion,
                porcentaje_imprevistos: porcentaje_imprevistos,
                porcentaje_utilidad: porcentaje_utilidad,
                porcentaje_iva_sobre_utilidad: porcentaje_iva_sobre_utilidad,
                porcentaje_iva: porcentaje_iva,
                tipo_iva: tipo_iva,
            };
            vue_global.ajax_peticion("ActualizarValoresTotales", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.mostrarTotalesContrato();
                    }
                },
            ]);
        },
        filtrarAdjunto(idCodigo) {
            $(".folder").removeClass("active");
            $(`#folder-id-${idCodigo}`).addClass("active");
            this.ArchivosSeleccionados = [];
            if (idCodigo == 2) {
                var idTercero = this.registro.idCliente;
                var registro = {
                    idTercero: idTercero,
                };
                vue_global.ajax_peticion("ListarAdjuntosTerceros", registro, [
                    (respuesta) => {
                        this.adjuntosClientesContrato =
                            respuesta.listarAdjuntosCliente;
                        this.adjuntosContrato = [];
                        this.adjuntosAlistamiento = [];
                        $("#div_adjuntos").css("display", "");
                        $("#folderlist-data").css("display", "none");
                        $("#btn_subir_alistamiento").css("display", "none");
                    },
                ]);
            } else if (idCodigo == 1) {
                var idContrato = this.registro.id;
                var registro = {
                    idContrato: idContrato,
                };
                vue_global.ajax_peticion("ListarArchivosContrato", registro, [
                    (respuesta) => {
                        // if (this.botonMostrar != "Nuevo") {
                        //     this.adjuntosClientesContrato =
                        //         respuesta.listarAdjuntosCliente;
                        // }
                        this.adjuntosContrato =
                            respuesta.listarAdjuntosContrato;
                        this.adjuntosClientesContrato = [];
                        this.adjuntosAlistamiento = [];
                        $("#div_adjuntos").css("display", "");
                        $("#folderlist-data").css("display", "none");
                        $("#btn_subir_alistamiento").css("display", "none");
                    },
                ]);
            } else if (idCodigo == 5) {
                if (this.registro.estado == "RADICADO") {
                    $("#btn_subir_alistamiento").css("display", "");
                }
                var idContrato = this.registro.id;
                var registro = {
                    idContrato: idContrato,
                };
                vue_global.ajax_peticion(
                    "ListarArchivosAlistamientoContrato",
                    registro,
                    [
                        (respuesta) => {
                            this.adjuntosAlistamiento =
                                respuesta.archivosAlistamiento;
                            this.adjuntosClientesContrato = [];
                            this.adjuntosContrato = [];
                            $("#div_adjuntos").css("display", "");
                            $("#folderlist-data").css("display", "none");
                        },
                    ]
                );
            }
        },
        NuevoAdjuntoAlistamiento() {
            if (this.contratoSoloLectura) {
                this.NoAccion("permiso");
                return false;
            }
            $(".dropify-clear").click();
            $("#modalAlistamientos").modal("show");
        },
        VolverCarpetasAdjuntos() {
            $("#btn_subir_alistamiento").css("display", "none");
            $("#div_adjuntos").css("display", "none");
            $("#folderlist-data").css("display", "");
        },
        generarBadgesColorContrato(cadena) {
            if (cadena == null || cadena == "") {
                return cadena;
            }
            var elementos = cadena.trim().split(/[yY]/);
            let resultado = "";
            elementos.forEach((elemento) => {
                resultado += `<span class="badge bg-success"> ${elemento.trim()}</span>&nbsp;`;
            });
            return resultado;
        },
        generarBadges(cadena) {
            if (cadena == null) {
                return cadena;
            }
            var elementos = cadena.trim().split(/[;:]/);
            let resultado = "";
            elementos.forEach((elemento) => {
                resultado += `<span class="badge text-info" style="background-color: #e8f0f7"> ${elemento.trim()}</span>&nbsp;`;
            });
            return resultado;
        },
        generarBadgesVidrios(cadena) {
            if (cadena == null) {
                return cadena;
            }
            var elementos = cadena.split(", ");
            let resultado = "";
            elementos.forEach((elemento) => {
                resultado += `<span class="text-info" style="background-color: #e8f0f7; border-radius: 3px; font-size: .8125rem; padding: 0px 10px 0px 10px;"> ${elemento.trim()}</span>&nbsp;`;
            });
            return resultado;
        },
        generarBadgesSerie(cadena) {
            if (cadena == null) {
                return cadena;
            }
            var elementos = cadena.split(",");
            let resultado = "";
            elementos.forEach((elemento) => {
                resultado += `<span class="text-info" style="background-color: #e8f0f7; border-radius: 3px; font-size: .8125rem; padding: 0px 5px 0px 5px;"> ${elemento.trim()}</span>&nbsp;`;
            });
            return resultado;
        },
        generarBadgesPintura(cadena) {
            if (cadena == null) {
                return cadena;
            }
            var elementos = cadena.trim().split(/[;:]/);
            let resultado = "";
            elementos.forEach((elemento) => {
                if (elemento.trim().toLowerCase().includes("pintura")) {
                    resultado += `<span class="badge text-dark">${elemento.trim()}</span>&nbsp;`;
                } else {
                    if (elemento != "") {
                        resultado += `<span class="badge text-dark">${elemento.trim()}</span>&nbsp;`;
                    }
                }
            });
            return resultado;
        },
        renderizarBadges(cadena) {
            return this.generarBadgesPintura(cadena);
        },
        ColocarOkContratacion(id) {
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    denyButton: "btn btn-primary",
                    cancelButton: "btn btn-danger mx-2",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡OK Contratación!",
                    text: "Por favor seleccione el proceso al que debe seguir el contrato",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    showDenyButton: true,
                    confirmButtonText: "Aprobación Directa",
                    denyButtonText: "Revisión Jurídica",
                    cancelButtonText: "Cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Aprobar directo
                        var registro = {
                            id: id,
                        };
                        // Swal.fire('Aprobar', '', 'success')
                        this.AbrirModalRadicado(id);
                    } else if (result.isDenied) {
                        // Enviar a jurídica
                        var registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "ColocarOkContratacion",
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
                                        var destinatariosArray =
                                            respuesta.arrayCorreosContratos;
                                        var nombreTercero =
                                            respuesta.nombreTercero;
                                        var nombreObra = respuesta.nombreObra;
                                        var asunto = "Contrato ok Contratación";
                                        // destinatariosArray = [
                                        //     "heynerlbr@gmail.com",
                                        //     "derinjos2436@hotmail.com",
                                        // ];
                                        vue_contratos.EnvioCorreoAprobacionContrato(
                                            destinatariosArray,
                                            asunto,
                                            nombreTercero,
                                            nombreObra
                                        );
                                        this.volverMain();
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        EnvioCorreoRespuesta(
            destinatariosArray,
            asunto,
            nombreTercero,
            nombreObra,
            comentario
        ) {
            var CuerpoMensaje = `<p><strong>Cliente: </strong> ${nombreTercero}</p>
                        <p><strong>Obra: </strong> ${nombreObra}</p>
                        <p><strong>Comentario: </strong> ${comentario}</p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );
            var descripcion=`Se creó un comentario en el cliente : ${nombreCliente}, obra : ${nombreObra}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);
        },
        // Notifica a contratación y contabilidad los adjuntos nuevos que se cargaron
        // para el cliente. Solo se envía si realmente se guardaron adjuntos.
        EnvioCorreoAdjuntosCliente(respuesta) {
            var informacion = respuesta.correoAdjuntosCliente;
            if (!informacion || !informacion.cliente) {
                return false;
            }
            var destinatariosArray = informacion.correos;
            if (!destinatariosArray || destinatariosArray.length == 0) {
                return false;
            }
            var cliente = informacion.cliente;
            // La cantidad se toma de lo que confirmó el backend, así el correo queda
            // bien aunque no venga el detalle de los nombres de los archivos.
            var archivos = informacion.archivos || [];
            var cantidad = respuesta.adjuntosGuardados || archivos.length;
            if (cantidad == 0) {
                return false;
            }
            var nombreCliente = (cliente.nombre || "").trim();
            // El asunto también se usa como título dentro del correo, por eso lleva
            // el cliente y la cantidad sin quedar demasiado largo.
            var asunto =
                cantidad == 1
                    ? "Nuevo documento para el cliente " + nombreCliente
                    : cantidad +
                      " nuevos documentos para el cliente " +
                      nombreCliente;
            var cantidadTexto =
                cantidad == 1
                    ? "<strong>1 documento nuevo</strong>"
                    : "<strong>" + cantidad + " documentos nuevos</strong>";
            var urlTercero =
                window.location.origin + "/terceros?cliente=" + cliente.id;
            var CuerpoMensaje = `
                <span style="display:block;margin-bottom:18px;">Se ${
                    cantidad == 1 ? "cargó" : "cargaron"
                } ${cantidadTexto} en los adjuntos del cliente <strong>${nombreCliente}</strong>. Puede consultarlos en el módulo de Clientes.</span>
                <span style="display:block;border:1px solid #e9ebec;border-radius:6px;padding:16px;margin-bottom:18px;background-color:#f8f9fa;">
                    <span style="display:block;margin-bottom:6px;"><span style="color:#878a99;">Cliente:</span> <strong>${nombreCliente}</strong></span>
                    <span style="display:block;margin-bottom:6px;"><span style="color:#878a99;">Identificación:</span> <strong>${
                        cliente.identificacion
                    }</strong></span>
                    <span style="display:block;"><span style="color:#878a99;">Cargado por:</span> ${
                        informacion.usuario
                    }</span>
                </span>
                <span style="display:block;text-align:center;">
                    <a href="${urlTercero}" style="background-color:#405189;color:#ffffff;text-decoration:none;padding:12px 30px;border-radius:6px;font-weight:500;display:inline-block;">Ver cliente en Skala</a>
                </span>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );
        },
        EnvioCorreoCreacionContrato(
            destinatariosArray,
            asunto,
            nombreTercero,
            nombreObra
        ) {
            var CuerpoMensaje = `<p>Te informamos que el contrato ha sido creado y está listo para su revisión. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>
                        <p><strong>Cliente: </strong> ${nombreTercero}</p>
                        <p><strong>Obra: </strong> ${nombreObra}</p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );
            var descripcion=`Se creó contrato, cliente : ${nombreTercero}, obra : ${nombreObra}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);

            // nueva notificacion
            let tipoNotificacion = 'alerta';
            let tituloNotificacion = 'Nuevo Contrato';
            let mensajeNotificacion = `Se ha creado un nuevo contrato: ${nombreObra} - ${nombreTercero}`;
            let modulo = 'contrato';
            let idRegistro = this.registro.id;

            vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray, idRegistro);
        },
        EnvioCorreoAprobacionContrato(
            destinatariosArray, 
            asunto,
            nombreTercero,
            nombreObra
        ) {
            var CuerpoMensaje = `<p>Te informamos que en el contrato ha se realizó un cambio y está listo para su revisión. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>
            <p><strong>Cliente: </strong> ${nombreTercero}</p>
            <p><strong>Obra: </strong> ${nombreObra}</p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );
            var descripcion=`En el contrato se realizó un cambio, cliente: ${nombreTercero}, obra : ${nombreObra}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);


            // nueva notificacion
            let tipoNotificacion = 'alerta';
            let tituloNotificacion = 'Cambios Contrato';
            let mensajeNotificacion = `Se ha cambiado el estado del contrato: ${nombreObra} - ${nombreTercero}`;
            let modulo = 'contrato';
            let idRegistro = this.registro.id;

            vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray, idRegistro);
        },
        ColocarOkJuridica(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro de generar Ok Jurídica?",
                    text: "El registro se actualizará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Ok Jurídica!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "ColocarOkJuridica",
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
                                        var destinatariosArray =
                                            respuesta.arrayCorreosContratos;
                                        var nombreTercero =
                                            respuesta.nombreTercero;
                                        var nombreObra = respuesta.nombreObra;
                                        var asunto = "Contrato Ok Jurídica";
                                        // destinatariosArray = [
                                        //     "heynerlbr@gmail.com",
                                        //     "derinjos2436@hotmail.com",
                                        // ];
                                        vue_contratos.EnvioCorreoAprobacionContrato(
                                            destinatariosArray,
                                            asunto,
                                            nombreTercero,
                                            nombreObra
                                        );

                                        // var descripcion=`${asunto}, cliente: ${nombreTercero}, obra : ${nombreObra}.`;
                                        // vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);

                                        this.volverMain();
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        EnvioCorreoSeguimientoContrato(
            destinatariosArray,
            asunto,
            codigoContrato,
            nombreTercero
        ) {
            var CuerpoMensaje = `<p>Te informamos de un nuevo seguimiento en el contrato </p>
                                <p>${codigoContrato}</p>
                                <p><strong>Usuario: </strong> ${nombreTercero}</p>
                                <p><strong>Seguimiento: </strong> ${this.registroSeguimiento.descripcion}</p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );
            var descripcion=`Nuevo seguimiento en el contrato: ${codigoContrato}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);

            // nueva notificacion
            let tipoNotificacion = 'seguimiento';
            let tituloNotificacion = `Nuevo seguimiento contrato`;
            let mensajeNotificacion = `Se ha creado un nuevo seguimiento en el contrato: ${codigoContrato}`;
            let modulo = 'contrato';
            let idRegistro = this.registro.id;

            vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray, idRegistro);
            
        },
        EnvioCorreoAprobadoContrato(
            destinatariosArray,
            asunto,
            codigoContrato,
            nombreTercero,
            nombreObra
        ) {
            var CuerpoMensaje = `<p>Te informamos que se aprobó el contrato</p>
                        <p> Con código ${codigoContrato}  </p>
                        <p> Cliente: ${nombreTercero}  </p>
                        <p> Obra:  ${nombreObra}  </p>`;
            vue_global.enviar_correo_estandar(
                destinatariosArray,
                asunto,
                CuerpoMensaje
            );
            var descripcion=`Se aprobó el contrato: ${codigoContrato}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);

            // nueva notificacion
            let tipoNotificacion = 'alerta';
            let tituloNotificacion = `Aprobación contrato`;
            let mensajeNotificacion = `Se ha aprobado el contrato: ${codigoContrato} - ${nombreObra}`;
            let modulo = 'contrato';
            let idRegistro = this.registro.id;

            vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray, idRegistro);
            
        },
        verificarFechaCercana(
            fechaInicio,
            fechaFinal,
            estado,
            contratacion,
            juridica
        ) {
            if (
                fechaInicio == null ||
                fechaInicio == "" ||
                fechaInicio == "null"
            ) {
                return "Sin definir";
            }
            // Convierte las fechas en objetos Date
            const fechaInicioObj = new Date(fechaInicio);
            const fechaFinalObj = new Date(fechaFinal);
            // Obtiene la fecha actual
            const fechaActual = new Date();
            // Calcula la diferencia en milisegundos entre las fechas
            const diferenciaEnMillisegundos = fechaFinalObj - fechaActual;
            // Calcula la diferencia en días
            const diferenciaEnDias =
                diferenciaEnMillisegundos / (1000 * 60 * 60 * 24);
            if (estado == "RADICADO" && contratacion == 1 && juridica == 1) {
                // return fechaFinal + "-" + fechaFinal;
                return `<p class="fs-11 mb-0">${fechaInicio}</p><p class="fs-11 mb-0">${fechaFinal}</p>`;
            }
            // Verifica si la fecha final está dentro del rango de los 30 días anteriores o superiores a la fecha actual
            if (diferenciaEnDias <= 30 && diferenciaEnDias >= -30) {
                // La fecha está dentro del rango de 30 días, devuelve un span en color rojo
                // return `<span class="text-danger">${fechaInicio} - ${fechaFinal}</span>`;
                return `<p class="fs-11 text-danger mb-0">${fechaInicio}</p><p class="fs-11 text-danger mb-0">${fechaFinal}</p>`;
            } else {
                // La fecha no está dentro del rango de 30 días, devuelve la fecha sin formato
                // var dato = fechaInicio + "-" + fechaFinal;
                var dato = `<p class="fs-11 mb-0">${fechaInicio}</p><p class="fs-11 mb-0">${fechaFinal}</p>`;
                if (fechaFinal == "null" || fechaFinal == null) {
                    dato = "";
                }
                return dato;
            }
        },
        verFormularioResumen(dato) {
            $(".resumen").removeClass("active");
            $(`#contact-id-${dato}`).addClass("active");
            this.mostrarFormularioResumen = dato;
        },
        // Ejemplo de uso
        handleChangeTipo() {
            var dato = this.registro.tipo_beneficio;
            var porcentaje = "";
            switch (dato) {
                case "1":
                    porcentaje = 90;
                    break;
                case "2":
                    porcentaje = 9.82335;
                    break;
                // Agrega más casos según sea necesario
            }
            this.registro.porc_beneficio = porcentaje;
        },
        AbrirModalLines() {
            $("#exampleModalPostVenta").modal("show");
            this.registroPostVenta.descripcion = "";
            this.registroPostVenta.cantidad = "";
            this.registroPostVenta.valor = "";
        },
        CrearPostVenta() {
            this.registroPostVenta.idContrato = this.registro.id;
            var cantidad = this.registroPostVenta.cantidad;
            cantidad = cantidad.split(".").join("");
            var precioUnitario = this.registroPostVenta.valor;
            precioUnitario = precioUnitario.split(".").join("");
            this.registroPostVenta.valor = precioUnitario;
            this.registroPostVenta.valorTotal = precioUnitario * cantidad;
            if (cantidad == null || cantidad == "" || cantidad == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingresar cantidad",
                    timer: 1500,
                });
                return false;
            }
            if (
                this.registroPostVenta.descripcion == null ||
                this.registroPostVenta.descripcion == "" ||
                this.registroPostVenta.descripcion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingresar descripción",
                    timer: 1500,
                });
                return false;
            }
            if (
                precioUnitario == null ||
                precioUnitario == "" ||
                precioUnitario == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingresar valor unitario",
                    timer: 1500,
                });
                return false;
            }
            // return false;
            vue_global.ajax_peticion("CrearPostVenta", this.registroPostVenta, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        this.ListarProductosContratos();
                        $("#exampleModalPostVenta").modal("hide");
                    }
                },
            ]);
        },
        // Abrir el modal en donde se haran los ajustes de cotización.
        AbrirModalAjustes(tipoProcedimiento) {
            this.productosAjustes = [];
            this.tipoProcedimientoSeleccionItem = tipoProcedimiento;
            $("#modal_items_ajustes").modal("show");
            this.productosAjustes = this.productos;
            // Busca los items que no han sido radicados
            this.productosAjustes = this.productos.filter((producto) => {
                let saldoCantidad = parseFloat(producto.saldoCantidad) || 0;
                let saldoM2 = parseFloat(producto.saldoM2) || 0;
                if (this.registro.idLinea != 2) {
                    return saldoCantidad > 0 && saldoM2 > 0;
                } else {
                    return saldoCantidad > 0;
                }
            });
            $("#btn-guardar-seleccionar").css("display", "");
            $("#btn-confirmar-descontratacion").css("display", "none");
            $("#btn-cancelar-descontratacion").css("display", "none");
        },

        AbrirModalPreliquidacionManoObra() {
            this.$nextTick(() => {
                this.modalManoObraLiquidacion = true;
                // $("#modal_pre_liquidacion_mano_obra").modal("show");
            });

            // const registro = {
            //     idContrato: this.registro.id,
            // }

            // vue_global.ajax_peticion("ListarManoObraContrato", registro, [
            //     (respuesta) => {
            //         if (respuesta.Tipo == 'success') {
            //             this.preliquidacionManoObra = respuesta.mano_obra;
            //         }
            //     }
            // ]);
        },
        CerrarModalPreLiquidacionManoObra(){
            this.modalManoObraLiquidacion = false;
            // $("#modal_pre_liquidacion_mano_obra").modal("hide");
        },
        ActualizarManoObraLiquidacion(){
            this.$refs.compManoObraLiquidaciones.ActualizarManoObraLiquidacion();
        },
        SeleccionarItemsContratos() {
            this.BucarItemsSeleccionados();
        },
        ConfirmarSeleccionarItems(tipoProcedimiento) {
            let validacionFallida = false;
            this.productosAjustes.forEach((item) => {
                const cantidadDescontratar = parseFloat(
                    item.cantidadDescontratar
                );
                const saldoCantidad = parseFloat(item.saldoCantidad);
                // Verificamos si campo10 es mayor que saldoCantidad y saldoM2
                if (
                    cantidadDescontratar > saldoCantidad ||
                    cantidadDescontratar < 0
                ) {
                    validacionFallida = true;
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: "Los valores ingresados no son válidos, verifique.",
                        timer: 1000,
                    });
                    return false;
                }
            });
            if (validacionFallida) {
                return;
            }
            const productos = this.productosAjustes.map((item) => ({
                idItem: item.id,
                idContrato: this.registro.id,
                seleccionParcial: item.descontratacionParcial,
                seleccionTotal: item.descontratacionTotal,
                cantidadItem: item.cantidadDescontratar,
                largoItem: item.campo10,
                altoItem: item.campo12, 
            }));
            let ruta = "";
            let mensaje = "";
            if (tipoProcedimiento === 'descontratacion') {
                ruta = "GuardarCambiosContratacion";
                mensaje = "Cambio realizado con éxito"
            } else if (tipoProcedimiento === 'liquidacionManoObra') {
                ruta = "GenerarLiquidacionManoObra";
                mensaje = "Liquidación generada con éxito"
            }
            vue_global.ajax_peticion(ruta, productos, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: mensaje,
                            timer: 1000,
                        });
                        this.cerrarModalAjustes();
                    }
                },
            ]); 
        },
        cerrarModalAjustes() {
            this.productosAjustes = [];
            this.productosAjusteSeleccionados = [];
            this.ListarProductosContratos();
            $("#modal_items_ajustes").modal("hide");
        },
        AbrirModalNuevaCotizacion() {
            $("#modal_items_nueva_cotizacion").modal("show");
            this.nuevosProductos = [];
            this.antiguosProductos = [];
            this.adjuntoTempNuevaCot = "";
            this.superaCostoDirectoNuevaCotizacion = false;
            
            // this.$nextTick(() => {
            //     $("#sel_formato_cotizacion_adicional").select2({
            //         dropdownParent: $("#modal_items_nueva_cotizacion"),
            //     });
            // });
        },
        BucarItemsSeleccionados() {
            for (let comp of this.$refs.compItemsContrato) {
                if (
                    comp.item &&
                    "descontratacionParcial" in comp.item &&
                    "descontratacionTotal" in comp.item &&
                    "cantidadDescontratar" in comp.item &&
                    (comp.item.descontratacionParcial == true ||
                        comp.item.descontratacionTotal == true ||
                        comp.item.cantidadDescontratar > 0)
                ) {
                    this.productosAjusteSeleccionados.push(comp.item);
                }
            }
            $("#btn-guardar-seleccionar").css("display", "none");
            $("#btn-confirmar-descontratacion").css("display", "");
            $("#btn-cancelar-descontratacion").css("display", "");
            Swal.fire({
                icon: "success",
                title: "Éxito",
                text: "Cambio realizado con éxito",
                timer: 1000,
            });
            this.productosAjustes = this.productosAjusteSeleccionados;
            $(".btnCancelar").css("display", "");
        },
        GuardarNuevaCotizacion() {
            let id = this.registro.id;
            let linea = this.registro.idLinea;
            let archivo = $("#file_nueva_cotizacion").val();
            if (archivo == "" || archivo == null || archivo == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "No se ha seleccionado ningún archivo.",
                    timer: 1500,
                });
                return false;
            }
            var registro = {
                id: id,
                linea: linea,
            }; 
            vue_global.ajax_archivo_peticion("GuardarNuevaCotizacion", "file_nueva_cotizacion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        $("#file_nueva_cotizacion").val("");
                        this.nuevosProductos = respuesta.nuevosProductos;
                        this.antiguosProductos = respuesta.antiguosProductos;
                        this.antiguosProductosOld = respuesta.antiguosProductos;
                        this.adjuntoTempNuevaCot = respuesta.idAdjunto;
                        this.superaCostoDirectoNuevaCotizacion = respuesta.superaCostoDirecto;
                    }
                },]
            );
        },
        GuardarNuevaCotizacionApu() {
            var formato_cotizacion = $("#file_nueva_cotizacion_apu").val();
            this.registro.opcion = "agregar";
            this.registro.formato_cotizacion = formato_cotizacion;
            var registro = this.registro;
            vue_global.ajax_archivo_peticion(
                "GuardarNuevaCotizacionApu",
                "file_nueva_cotizacion_apu",
                registro,
                [
                    (respuesta) => {
                        setTimeout(() => {
                            this.seleccionFormatoCotizacion = 3;
                        }, 1500);
                        if (respuesta.Tipo == "success") {
                            $("#file_nueva_cotizacion_apu").val("");
                            this.nuevosProductos = respuesta.nuevosProductos;
                            this.antiguosProductos = respuesta.antiguosProductos;
                            this.antiguosProductosOld = respuesta.antiguosProductos;
                            this.adjuntoTempNuevaCot = respuesta.idAdjunto;
                            this.superaCostoDirectoNuevaCotizacion = respuesta.superaCostoDirecto;
                        }
                    },
                ]
            );
        },
        CambiarSeleccion(tipoItem) {
            this.$refs.compItemsContratos.forEach((comp) => {
                if (comp.tipoItem === tipoItem) {
                    comp.checkCambio = false;
                }
            });
        },
        CerrarModalNuevo() {
            this.nuevosProductos = [];
            this.antiguosProductos = [];
            this.ListarProductosContratos();
        },
        GuardarCambioItems() {
            let i = 0;
            this.$refs.compItemsContratos.forEach((comp) => {
                if (
                    comp.idRelacion == this.itemSel &&
                    comp.tipoItem == "antiguo" &&
                    comp.estado == true
                ) {
                    i += 1;
                }
            });
            if (i == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Seleccione un item",
                    text: "Asegúrese de seleccionar un ítem para generar el cambio",
                    timer: 1500,
                });
                return false;
            }
            this.$refs.compItemsContratos.forEach((comp) => {
                if (
                    (comp.idui == this.itemSel &&
                        comp.tipoItem == "nuevo" &&
                        comp.estado == true) ||
                    (comp.idRelacion == this.itemSel &&
                        comp.tipoItem == "antiguo" &&
                        comp.estado == true)
                ) {
                    comp.estado = false;
                    comp.checkCambio = false;
                }
            });
            this.itemSel = "";
            // Obtén una lista de todos los elementos con la clase "accordion-button"
            const accordionButtons =
                document.querySelectorAll(".accordion-button");
            // Itera a través de los elementos con la clase "accordion-button"
            accordionButtons.forEach((accordionButton) => {
                // Verifica si el elemento padre (el elemento con clase "accordion-collapse") tiene la clase "show"
                const accordionCollapse = accordionButton
                    .closest(".accordion-item")
                    .querySelector(".accordion-collapse");
                if (accordionCollapse.classList.contains("show")) {
                    // Si el elemento con clase "accordion-collapse" tiene la clase "show", haz clic en el elemento "accordion-button"
                    accordionButton.click();
                }
            });
        },
        BuscarItemEditarRelacion() {
            this.$refs.compItemsContratos.forEach((comp) => {
                comp.checkCambio = false;
                if (
                    comp.tipoItem == "antiguo" &&
                    comp.idRelacion == this.itemSel &&
                    comp.estado == false
                ) {
                    comp.estado = true;
                    comp.checkCambio = true;
                }
            });
        },
        CambiarRelacion() {
            this.$refs.compItemsContratos.forEach((comp) => {
                if (comp.tipoItem == "antiguo" && comp.estado == true) {
                    comp.idRelacion = 0;
                }
            });
        },
        DesactivarRelacion() {
            this.$refs.compItemsContratos.forEach((comp) => {
                if (
                    comp.tipoItem == "antiguo" &&
                    comp.idRelacion == this.itemSel
                ) {
                    comp.idRelacion = 0;
                    comp.estado = true;
                    comp.checkCambio = false;
                }
            });
            this.itemSel = "";
        },
        FinalizarCambiosItems() {
            let cambios = [];
            let adicionales = [];
            this.$refs.compItemsContratos.forEach((comp) => {
                if (comp.tipoItem == "antiguo" && comp.idRelacion != 0) {
                    let movimiento = {
                        itemEntrada: comp.idRelacion,
                        itemSalida: comp.idItem,
                    };
                    cambios.push(movimiento);
                } else if (comp.tipoItem == "nuevo" && comp.estado == true) {
                    adicionales.push(comp.idItem);
                }
            });
            this.adicionalesCotizacion = adicionales;
            let registro = {
                idContrato: this.registro.id,
                cambios: cambios,
                adicionales: adicionales,
                idObra: this.registro.idObra,
            };
            vue_global.ajax_peticion("FinalizarCambiosItems", registro, [
                (respuesta) => {
                    this.AbrirModalAprobacionCliente();
                    if (respuesta.Tipo == "success") {

                        let destinatariosArray = respuesta.destinatariosArray;
                        let nombreObra = respuesta.nombreObra;
                        let codigoObra = this.registro.radicado;
                        let asunto = "Modificación Cotización"
                        let CuerpoMensaje = "Se ha realizado una modificación en la cotización del contrato <strong>" + codigoObra + "</strong> - <strong>" + nombreObra + "</strong>.<br><br>Ya puede revisar los cambios realizados.";
                        vue_global.enviar_correo_estandar(destinatariosArray, asunto, CuerpoMensaje);
                        var descripcion=`Modificación Cotización, ${codigoObra},nombre obra: ${nombreObra}.`;
                        vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);

                        // nueva notificacion
                        let tipoNotificacion = 'alerta';
                        let tituloNotificacion = `Modificación Cotización`;
                        let mensajeNotificacion = `Se ha realizado una modificación en la cotización del contrato: ${codigoObra} - ${nombreObra}`;
                        let modulo = 'contrato';
                        let idRegistro = this.registro.id;

                        vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray, idRegistro);
                        

                        this.ListarProductosContratos(4);
                        this.mostrarTotalesContrato();
                    }
                },
            ]);
        },
        CancelarCambiosItems() {
            let registro = {
                idAdjunto: this.adjuntoTempNuevaCot,
            };
            vue_global.ajax_peticion("CancelarCambiosItems", registro, [ 
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Cambios cancelados con éxito",
                            timer: 1500,
                        });
                        this.CerrarModalCambios();
                    }
                },
            ]);
        },
        CerrarModalCambios() {
            $("#modal_items_nueva_cotizacion").modal("hide");
            this.nuevosProductos = [];
            this.antiguosProductos = [];
            this.adjuntoTempNuevaCot = "";
        },
        AbrirModalAprobacionCliente() {
            $("#modal_items_nueva_cotizacion").modal("hide");
            $("#ModalAprobacionCliente").modal("show");
        },
        EnviarNotificacionCliente() {
            // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
            // Convierte el array de destinatarios a una cadena JSON
            const destinatariosJSON = JSON.stringify(
                this.registroAprobacionCliente.correoCliente
            );
            // Crea el objeto de correo
            const registroCorreo = {
                destinatariosArray: destinatariosJSON,
                asunto: "Solicitud aprobación cambios en proyecto",
                cuerpoHtml: `
                <!DOCTYPE html>
                <html>
                <head>
                    <style>
                    /* Estilos que no son críticos pueden ir aquí */
                    /* Algunos clientes de correo ignorarán esto */
                    </style>
                </head>
                <body>
                    <div style="width: 100%; font-family: 'Roboto', sans-serif; background-color: transparent; margin: 0; padding: 0;">
                    <table style="width: 100%; background-color: transparent; margin: 0;">
                        <tr>
                        <td></td>
                        <td style="display: block; max-width: 1200px; margin: 0 auto;">
                            <div style="max-width:1200px; margin: 0 auto; padding: 0px;">
                            <table style="width: 100%; border-radius: 3px; margin: 0; border: none;">
                                <tr>
                                <td style="color: #495057; padding: 10px; border-radius: 7px; background-color: #fff;">
                                    <!-- Contenido del correo -->
                                    <div style="text-align: center; margin-bottom: 15px;">
                                    <img src="https://skala.sodeker.com/storage/imagenes/logoSkala.png" alt="" height="50">
                                    </div>
                                    <p style="line-height: 1.5; font-size: 24px; text-align: center; font-weight: 500;"> Aprobación cambios proyecto. </p>
                                    <p style="color: #878a99; line-height: 1.5; font-size: 15px; text-align: center;"> Se generaron ajustes en el proyecto <strong>FACHADA VIVENTI PRINCIPAL</strong>. Se requiere de su aprobación para continuar con estos cambios. </p>
                                    <!-- Botón -->
                                    <table border="0" cellspacing="0" cellpadding="0" style="margin: 0 auto;">
                                    <tr>
                                        <td align="center" style="border-radius: 4px;" bgcolor="#3bad71">
                                        <a href="https://skala.sodeker.com/aprobarCambios" target="_blank" style="font-size: 16px; font-family: Helvetica, Arial, sans-serif; color: #ffffff; text-decoration: none; text-decoration: none; border-radius: 4px; padding: 12px 18px; border: 1px solid #3bad71; display: inline-block;">Ver cambios</a>
                                        </td>
                                    </tr>
                                    </table>
                                </td>
                                </tr>
                            </table>
                            <!-- Footer del correo -->
                            <div style="text-align: center; margin: 0 auto;">
                                <ul style="list-style: none; display: flex; justify-content: center; padding-top: 25px; margin-bottom: 20px; padding-left: 0;">
                                <li style="margin-right: 15px;">
                                    <a href="#" style="color: #495057;"></a>
                                </li>
                                <li style="margin-right: 15px;">
                                    <a href="https://sodeker.com/source/" style="color: #495057; text-decoration: none;">Sodeker.com</a>
                                </li>
                                <li>
                                    <a href="#" style="color: #495057; text-decoration: none;"></a>
                                </li>
                                </ul>
                                <p style="font-size: 14px; color: #98a6ad; margin: 0;"> 2023 Skala. Diseñado &amp; Desarrollado por Sodeker SAS </p>
                            </div>
                            </div>
                        </td>
                        </tr>
                    </table>
                    </div>
                </body>
                </html>`,
            };
            setTimeout(() => {
                $("#ModalAprobacionCliente").modal("hide");
            }, 1000);
            vue_global.ajax_peticion("enviarCorreoAprobacion", registroCorreo, [
                (respuesta) => {
                    // Aquí puedes agregar lógica adicional después de enviar el correo
                },
            ]);
        },
        CambiarEstadoBtnAprobacion(tipo) {
            if (tipo == "mail") {
                this.estadoBtnAprobacionCorreo =
                    !this.estadoBtnAprobacionCorreo;
            }
        },
        ImportarProductosApu() {
            $("#contendorAlertasCotizacion").html("");
            Swal.fire({
                title: "¿Quieres reemplazar o agregar?",
                showCancelButton: true,
                confirmButtonText: "Reemplazar",
                cancelButtonText: "Agregar",
                reverseButtons: true, // Para invertir el orden de los botones
            }).then((result) => {
                if (result.isConfirmed) {
                    var formato_cotizacion = $("#sel_formato_cotizacion").val();
                    this.registro.opcion = "reemplazar";
                    this.registro.formato_cotizacion = formato_cotizacion;
                    var registro = this.registro;
                    vue_global.ajax_archivo_peticion(
                        "ImportarProductosApu",
                        "file_apu",
                        registro,
                        [
                            (respuesta) => {
                                setTimeout(() => {
                                    this.seleccionFormatoCotizacion = 3;
                                }, 1500);
                                if (respuesta.Tipo == "success") {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    $("#contendorAlertasCotizacion").html("");
                                    this.ListarProductosContratos(true);
                                } else {
                                    if (respuesta.Tipo == "info") {
                                        $("#contendorAlertasCotizacion").html(
                                            respuesta.Respuesta
                                        );
                                        this.ListarProductosContratos(true);
                                    } else {
                                        $("#contendorAlertasCotizacion").html(
                                            ""
                                        );
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });
                                        this.ListarProductosContratos(true);
                                    }
                                }
                            },
                        ]
                    );
                    //   Swal.fire('Reemplazar', 'La acción de reemplazar ha sido seleccionada.', 'success');
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    var formato_cotizacion = $("#sel_formato_cotizacion").val();
                    this.registro.formato_cotizacion = formato_cotizacion;
                    this.registro.opcion = "agregar";
                    var registro = this.registro;
                    vue_global.ajax_archivo_peticion(
                        "ImportarProductosApu",
                        "file_apu",
                        registro,
                        [
                            (respuesta) => {
                                setTimeout(() => {
                                    this.seleccionFormatoCotizacion = 3;
                                }, 1500);
                                if (respuesta.Tipo == "success") {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    this.ListarProductosContratos(true);
                                } else {
                                    if (respuesta.Tipo == "info") {
                                        $("#contendorAlertasCotizacion").html(
                                            respuesta.Respuesta
                                        );
                                    } else {
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });
                                    }
                                }
                            },
                        ]
                    );
                }
            });
        },
        async EnvioCorreoRoleComprasAlistamiento() {
            try {
                var destinatariosArray = [];
                var asunto = "Actualización documento alistamiento";
                var nombreTercero = "";
                var nombreObra = "";
                var radicado = "Sin asignar";
                // Obtener el array de correos de forma asíncrona
                const respuesta = await vue_global.ajax_peticion_async(
                    "getCorreosCompras",
                    null
                );
                // Procesar la respuesta para obtener el array de correos
                var arrayCorreosRoleCompras = respuesta.arrayCorreosRoleCompras;
                if (arrayCorreosRoleCompras.length == 0) {
                    arrayCorreosRoleCompras = ["heynerlbr@gmail.com"];
                }
                const respuestaContrato = await vue_global.ajax_peticion_async(
                    "getInformacionContrato",
                    this.registro
                );
                // return false;
                var datosContrato = respuestaContrato.contratoInformacion;
                nombreTercero = datosContrato.nombreCliente;
                nombreObra = datosContrato.nombreObra;
                if (
                    datosContrato.radicado != null &&
                    datosContrato.radicado != ""
                ) {
                    radicado = datosContrato.radicado;
                }
                var CuerpoMensaje = `<p>Te informamos que se realizó una actualización del formato de alistamiento</p>
                    <p><strong>Cliente: </strong> ${nombreTercero}</p>
                    <p><strong>Obra: </strong> ${nombreObra}</p>         
                    <p><strong>Radicado: </strong> ${radicado}</p>`;
                vue_global.enviar_correo_estandar(
                    destinatariosArray,
                    asunto,
                    CuerpoMensaje
                );
                var descripcion=`Actualización formato alistamiento,Cliente: ${nombreTercero}, Obra: ${nombreObra}, radicado: ${radicado}.`;
                vue_global.CrearMensajeSmsGlobal(destinatariosArray,descripcion);

                // nueva notificacion
                let tipoNotificacion = 'alerta';
                let tituloNotificacion = `Actualización formato alistamiento`;
                let mensajeNotificacion = `Se ha realizado una actualización del formato de alistamiento del contrato: ${radicado} - ${nombreObra}`;
                let modulo = 'contrato';
                let idRegistro = this.registro.id;

                vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray, idRegistro);
            } catch (error) {}
        },
        AbrirModalTiempo() {
            const { radicado, fechaCrea, fechaInicio, fechaFin } = this.registro;
            const fechaIni = fechaInicio == "" || fechaInicio == null ? fechaCrea.split(" ")[0] : fechaInicio;
            $("#txt_codigo_os").val(radicado);
            $("#txt_fecha_inicio_os").val(fechaIni);
            $("#txt_fecha_fin_os").val(fechaFin);
            $("#modal_otrosi_tiempo").modal("show");
        },
        LiquidarContrato(id) {
            // console.log('liqCon', id);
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
                    text: "¿Está seguro de liquidar el contrato?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Liquidar",
                    cancelButtonText: "No, Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "LiquidarContrato",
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
                                        this.volverMain();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        enviarId(modulo) {
            this.$nextTick(() => {
                switch (modulo) {
                    case "terceros":
                        window.open("/terceros", "_blank");
                        break;
                    case "obras":
                        window.open("/obras", "_blank");
                        break;
                }
            });
        },
        ObtenerIdsExportarContratos() {
            var registro = {
                ids: JSON.stringify(this.contratos.map((c) => c.id)),
            };
            vue_global.ajax_peticion("ObtenerIdsExportarContratos", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.DescargarExcelContratos(respuesta.datosExportar);
                    }
                },
            ]);
        },
        DescargarExcelContratos(datosExportar) {
            if (typeof ExcelJS === "undefined") {
                const script = document.createElement("script");
                script.src =
                    "https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js";
                script.onload = () => this.DescargarExcelContratos(datosExportar);
                document.head.appendChild(script);
                return;
            }

            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Contratos");

            worksheet.columns = [
                { header: "Año", key: "anio", width: 10 },
                { header: "Ciudad", key: "ciudad", width: 18 },
                { header: "Nit", key: "nit", width: 16 },
                { header: "Cliente", key: "cliente", width: 28 },
                {
                    header: "Valor Antes IVA",
                    key: "valor_antes_iva",
                    width: 20,
                    style: { numFmt: '"$"#,##0.00', alignment: { horizontal: "right" } },
                },
                {
                    header: "Valor Total",
                    key: "valor",
                    width: 20,
                    style: { numFmt: '"$"#,##0.00', alignment: { horizontal: "right" } },
                },
                { header: "Código Obra", key: "codigo", width: 16 },
                { header: "Nombre Obra", key: "nombreObra", width: 28 },
                { header: "Fecha Inicio", key: "fechaInicio", width: 16 },
                { header: "Fecha Fin", key: "fechaFin", width: 16 },
                { header: "Asesor", key: "asesor", width: 20 },
                {
                    header: "Área Contratada",
                    key: "totalAreaContratada",
                    width: 18,
                    style: { numFmt: "#,##0.00", alignment: { horizontal: "right" } },
                },
                {
                    header: "Área Radicada",
                    key: "areaRadicada",
                    width: 16,
                    style: { numFmt: "#,##0.00", alignment: { horizontal: "right" } },
                },
                {
                    header: "Valor Total Radicado",
                    key: "valorTotalRadicado",
                    width: 22,
                    style: { numFmt: '"$"#,##0.00', alignment: { horizontal: "right" } },
                },
                {
                    header: "Valor Radicado Facturable",
                    key: "valorRadicadoFacturable",
                    width: 26,
                    style: { numFmt: '"$"#,##0.00', alignment: { horizontal: "right" } },
                },
                {
                    header: "Valor Radicado No Facturable",
                    key: "valorRadicadoNoFacturable",
                    width: 28,
                    style: { numFmt: '"$"#,##0.00', alignment: { horizontal: "right" } },
                },
                { header: "Primer Radicado", key: "consecutivo_radicado", width: 18 },
            ];

            const minColumnWidths = worksheet.columns.map((col) => col.width || 10);

            datosExportar.forEach((registro) => {
                const cliente = registro.cliente || registro.razonSocial || "";
                worksheet.addRow({
                    anio: registro.anio,
                    ciudad: registro.ciudad ? registro.ciudad.toUpperCase() : "",
                    nit: registro.nit,
                    cliente: cliente.toUpperCase(),
                    valor_antes_iva: parseFloat(registro.valor_antes_iva || 0),
                    valor: parseFloat(registro.valor || 0),
                    codigo: String(registro.codigo || ""),
                    nombreObra: registro.nombreObra,
                    fechaInicio: registro.fechaInicio,
                    fechaFin: registro.fechaFin,
                    asesor: registro.asesor ? registro.asesor.toUpperCase() : "",
                    totalAreaContratada: parseFloat(registro.totalAreaContratada || 0),
                    areaRadicada: parseFloat(registro.areaRadicada || 0),
                    valorTotalRadicado: parseFloat(registro.valorTotalRadicado || 0),
                    valorRadicadoFacturable: parseFloat(registro.valorRadicadoFacturable || 0),
                    valorRadicadoNoFacturable: parseFloat(registro.valorRadicadoNoFacturable || 0),
                    consecutivo_radicado: registro.consecutivo_radicado,
                });
            });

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

            const headerRow = worksheet.getRow(1);
            headerRow.eachCell((cell) => {
                cell.font = { bold: true, color: { argb: "FFFFFFFF" } };
                cell.alignment = { horizontal: "center", vertical: "middle" };
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FF405189" },
                };
                cell.border = {
                    top: { style: "thin" },
                    left: { style: "thin" },
                    bottom: { style: "thin" },
                    right: { style: "thin" },
                };
            });

            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], { type: "application/octet-stream" });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = "skala_contratos.xlsx";
                link.click();
            });
        },
        ObtenerIdsExportarContratosLines() {
            var registro = {
                registros: JSON.stringify(this.contratos),
            };
            vue_global.ajax_peticion_exportar("ObtenerIdsExportarContratos", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        window.open("/PreliquidacionExport", "_blank");
                    }
                },
            ]);
        },
        obtenerColorRandom(index) {
            const classes = ['bg-warning', 'bg-primary', 'bg-info'];
            return classes[index % classes.length];
        },
        AbrirModalParticipantes(){
            $("#ModalParticipantes").modal("show");
        },
        limpiarSeleccionArchivos() {
            this.ArchivosSeleccionados = [];
        },
        alternarSeleccionTodosLosArchivos() {
            if (this.todosLosArchivosSeleccionados) {
                this.ArchivosSeleccionados = [];
                return false;
            }
            this.ArchivosSeleccionados = this.archivosVisibles.slice();
        },
        DescargarSeleccionados() {
            var archivos = this.ArchivosSeleccionados.slice();
            archivos.forEach((item, indice) => {
                // Se separan las descargas porque el navegador ignora varias
                // seguidas cuando se disparan en el mismo instante.
                setTimeout(() => {
                    // Crea un elemento <a> temporalmente
                    const a = document.createElement("a");
                    a.href = item.url; // La URL del archivo a descargar
                    a.download = item.nombre || "archivo"; // El nombre deseado para el archivo descargado
                    document.body.appendChild(a); // Agrega el <a> al documento
                    a.click(); // Simula un clic para descargar
                    document.body.removeChild(a); // Elimina el <a> del documento
                }, indice * 400);
            });
            this.limpiarSeleccionArchivos();
        },
        AbrirModalCambioColor(){
            $("#ModalCambioColor").modal("show");
            this.registroColor.colorNuevo = "";
            this.registroColor.idContrato = this.registro.id;
            this.estadoBtnCambioColorParcial = false;
            this.estadoBtnCambioColorTotal = false;
        },
        CambiarEstadoBtnCambioColor(dato){
            if (dato == 'total') {
                this.estadoBtnCambioColorTotal = !this.estadoBtnCambioColorTotal;
                this.estadoBtnCambioColorParcial = false;
                // Limpiar el array de seleccionados
                this.registroColor.itemsSeleccionadosCambioColor = [];
                // Cambiar el estado de los items seleccionados (Se deselecciona)
                this.$refs.compItemContratoSeleccionar.forEach((comp) => {
                    if (comp.estadoSeleccion == true) {
                        comp.estadoSeleccion = false;
                    }
                });
            }else if(dato == 'parcial'){
                this.estadoBtnCambioColorParcial = !this.estadoBtnCambioColorParcial; 
                this.estadoBtnCambioColorTotal = false;
            }
        },
        GuardarCambioColor(){
            let registro = {
                idContrato: this.registroColor.idContrato,
                tipoCambio: this.estadoBtnCambioColorTotal ? 'total' : 'parcial',
                colorNuevo: this.registroColor.colorNuevo.toUpperCase(),
                itemsSeleccionadosCambioColor : this.registroColor.itemsSeleccionadosCambioColor
            }
            vue_global.ajax_peticion("GuardarCambioColor", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        this.ListarProductosContratos();
                        $("#ModalCambioColor").modal("hide");
                    }
                }
            ] )
        },
        VerPreliquidacion(){
            this.mostrarPreliquidacion = false;
            setTimeout(() => {
                $("#pagina_principal").css("display", "none");
                this.mostrarPreliquidacion = true;
            }, 100);
        },
        FiltrarFechas(fechas){
            this.rangoFechas = this.ConvertirFechaFiltro(fechas);
            const fechaInicio = this.rangoFechas.fechaInicio ? new Date(this.rangoFechas.fechaInicio) : null;
            const fechaFin = this.rangoFechas.fechaFin ? new Date(this.rangoFechas.fechaFin) : null;
            const contratosEnRango = this.contratosold.filter(contrato => {
                const fechaContrato = new Date(contrato.fechaCreaSinFormato);
                if (fechaInicio && fechaFin) {
                    return fechaContrato >= fechaInicio && fechaContrato <= fechaFin;
                } else if (fechaInicio) {
                    return fechaContrato.toDateString() === fechaInicio.toDateString();
                }
                return false;
            });
            this.contratos = contratosEnRango;
            this.iniciarTabla("table_contratos");
        },
        ConvertirFechaFiltro(fechaRango) {
            const fechas = fechaRango.split(' to ');
            let rangoFechas = {
                fechaInicio: "",
                fechaFin: ""
            };
            fechas.forEach((fecha, index) => {
                const meses = {
                    Jan: '01', Feb: '02', Mar: '03', Apr: '04', May: '05', Jun: '06',
                    Jul: '07', Aug: '08', Sep: '09', Oct: '10', Nov: '11', Dec: '12'
                };
                // Separar la fecha y remover la coma del mes si existe
                const partes = fecha.split(' ');
                const dia = partes[0].padStart(2, '0');
                const mes = meses[partes[1].replace(',', '')]; // Remover la coma del mes
                const año = partes[2];
                if (index == 0) {
                    rangoFechas.fechaInicio = `${año}-${mes}-${dia}`;
                }else{
                    rangoFechas.fechaFin = `${año}-${mes}-${dia}`;
                }
            });
            return rangoFechas;
        },

        AbrirModalDescuentos(){

            this.descuentosContrato = [];
            $("#modal-descuentos").modal("show");

            const registro = {
                idContrato: this.registro.id,
            };

            vue_global.ajax_peticion("ObtenerDescuentosContrato", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.descuentosContrato = respuesta.cotizaciones;
                    } else {

                    }
                }
            ]);    
        },

        GuardarDescuentosCotizaciones() {
            this.$refs.compCotizacionDescuentos.forEach((comp) => {
                comp.GuardarPorcentajeDescuento();
            });

            this.descuentosContrato = [];
            $("#modal-descuentos").modal("hide");

            this.mostrarTotalesContrato();
        },

        ExportarTablaCotizacion(){
            this.$refs.compManoObraLiquidaciones.ExportarTablaCotizacion();
        },
        ExportarRadicadosContrato() {
            const cdnUrl = "https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js";
            
            const run = () => {
                const workbook = new ExcelJS.Workbook();
                const ws = workbook.addWorksheet("Radicados");
            
                // === Estilos (mismos que obra) ===
                const HEADER_BG = "FF405189"; // #405189
                const WHITE = "FFFFFFFF";
                const BLACK = "FF000000";
                const headerCellStyle = (cell) => {
                cell.font = { bold: true, color: { argb: WHITE }, size: 12 };
                cell.alignment = { horizontal: "center", vertical: "middle" };
                cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: HEADER_BG } };
                cell.border = {
                    top: { style: "thin", color: { argb: BLACK } },
                    left: { style: "thin", color: { argb: BLACK } },
                    right: { style: "thin", color: { argb: BLACK } },
                    bottom: { style: "thin", color: { argb: BLACK } },
                };
                };
                const bodyBorder = {
                top: { style: "thin", color: { argb: BLACK } },
                left: { style: "thin", color: { argb: BLACK } },
                right: { style: "thin", color: { argb: BLACK } },
                bottom: { style: "thin", color: { argb: BLACK } },
                };
            
                // === Columnas (como tu tabla) ===
                ws.columns = [
                { header: "CÓDIGO",             key: "consecutivo",        width: 16 },
                { header: "FECHA",              key: "fecha",              width: 14 },
                { header: "TIPO",               key: "tipo",               width: 16 },
                { header: "ESTADO FACTURACIÓN", key: "estado_facturacion", width: 20 },
                { header: "VALOR",              key: "valor",              width: 18, style: { numFmt: "$#,##0.00" } },
                { header: "ESTADO",             key: "estado",             width: 18 },
                ];

                // Encabezado y vista
                ws.getRow(1).eachCell(headerCellStyle);
                ws.views = [{ state: "frozen", ySplit: 1 }];

                // ⚠️ FIX: calcular el rango de AutoFilter sin usar lastCell
                const lastColIdx = ws.columns.length;
                const lastColLetter = ws.getColumn(lastColIdx).letter; // p.ej. 'F'
                ws.autoFilter = { from: "A1", to: `${lastColLetter}1` };

                // === Helpers (todo texto en MAYÚSCULA) ===
                const tipoLabel = (idTipo) => {
                let txt = "";
                switch (Number(idTipo)) {
                    case 1: txt = "Fabricación"; break;
                    case 2: txt = "Requisición"; break;
                    case 3: txt = "Reposición"; break;
                    case 4: txt = "Suministros"; break;
                    case 5: txt = "Mantenimiento"; break;
                }
                return txt.toUpperCase();
                };
                const estadoFactLabel = (f) => (Number(f) === 1 ? "FACTURABLE" : "NO FACTURABLE");
                const estadoLabel = (e) => {
                e = Number(e);
                if (e === 0) return "PENDIENTE";
                if (e === 1) return "OK TÉCNICO";
                if (e === 4) return "OK INGENIERIA";
                if (e === 5) return "OK COMERCIAL";
                if (e === 6) return "ANULADO";
                if ([2,7,8].includes(e)) return "EN INGENIERÍA";
                if (e === 9) return "EN PLANTA";
                if (e === 11) return "DESPACHADO";
                return "";
                };

                // === Filas ===
                (this.radicados || []).forEach((item) => {
                    const row = ws.addRow({
                        // Si quieres también el código en MAYÚSCULA:
                        consecutivo: String(item.consecutivo || "").toUpperCase(),
                        // Si necesitas fecha real de Excel:
                        // fecha: new Date(item.fecha); ws.getColumn('B').numFmt = 'yyyy-mm-dd';
                        fecha: String(item.fecha || ""),
                        tipo: tipoLabel(item.idTipo),
                        estado_facturacion: estadoFactLabel(item.estado_facturacion),
                        valor: Number(item.valor_radicado_total || 0),
                        estado: estadoLabel(item.estado),
                    });

                    // Bordes
                    row.eachCell((cell) => { cell.border = bodyBorder; });

                    // Alineaciones
                    row.getCell("A").alignment = { horizontal: "center" };
                    row.getCell("B").alignment = { horizontal: "center" };
                    row.getCell("E").alignment = { horizontal: "right" };
                    row.getCell("C").alignment = { horizontal: "center" };
                    row.getCell("D").alignment = { horizontal: "center" };
                    row.getCell("F").alignment = { horizontal: "center" };

                });

                // Asegura formato moneda
                ws.getColumn("E").numFmt = "$#,##0.00";

                // Descargar
                const fechaColombia = new Date()
                .toLocaleDateString("es-CO", { timeZone: "America/Bogota", year: "numeric", month: "2-digit", day: "2-digit" })
                .replace(/\//g, "-");

                workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], { type: "application/octet-stream" });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = `radicados-contratos-${fechaColombia}.xlsx`;
                link.click();
                });
            };

            if (!window.ExcelJS) {
                const script = document.createElement("script");
                script.src = cdnUrl;
                script.onload = run;
                document.head.appendChild(script);
            } else {
                run();
            }
        },
        VerificarRuta() {
            const params = new URLSearchParams(window.location.search);
            const idContrato = params.get('id');

            if (idContrato && /^\d+$/.test(idContrato)) {
              // Limpiar la URL quitando el parámetro id
                history.replaceState(null, '', window.location.pathname);

              // Ejecutar la función para mostrar la cotización
                if (typeof this.Mostrar === "function") {
                this.Mostrar(idContrato,"ver");
                } else {
                console.log("No se encontró la función Mostrar");
                }
            }
        },
        AbrirModalCambioFormatoCotizacion() {
            $("#ModalCambioFormatoCotizacion").modal("show");
            this.registroFormatoCotizacion.idFormatoNuevo = 0;
            $("#sel_formato_cotizacion").val(0).trigger("change");
            this.estadoBtnCambioFormatoCotizacionTotal = false;
            this.estadoBtnCambioFormatoCotizacionParcial = false;
            this.registroFormatoCotizacion.itemsSeleccionadosCambioFormato = [];
        },
        CambiarEstadoBtnCambioFormatoCotizacion(dato) {
            if (dato == 'total') {
                this.estadoBtnCambioFormatoCotizacionTotal = true;
                this.estadoBtnCambioFormatoCotizacionParcial = false;
                // Cambiar el estado de los items seleccionados (Se seleccionan todos)
                this.$refs.compItemContratoSeleccionarFormato.forEach((comp) => {
                    comp.estadoSeleccion = true;
                    this.registroFormatoCotizacion.itemsSeleccionadosCambioFormato.push(comp.item.id);
                });
            }else if(dato == 'parcial'){
                this.estadoBtnCambioFormatoCotizacionParcial = true;
                this.estadoBtnCambioFormatoCotizacionTotal = false;
                this.registroFormatoCotizacion.itemsSeleccionadosCambioFormato = [];
                // Cambiar el estado de los items seleccionados (Se seleccionan todos)
                this.$refs.compItemContratoSeleccionarFormato.forEach((comp) => {
                    comp.estadoSeleccion = false;
                });
            }
        },
        GuardarCambioFormatoCotizacion() {
            this.registroFormatoCotizacion.idFormatoNuevo = $("#sel_formato_cotizacion").val();
            if (this.registroFormatoCotizacion.idFormatoNuevo == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, seleccione el formato de cotización.",
                    timer: 2000,
                });
                return false;
            }
            this.registroFormatoCotizacion.itemsSeleccionadosCambioFormato =
                this.$refs.compItemContratoSeleccionarFormato
                    .filter(comp => comp.estadoSeleccion == true)
                    .map(comp => comp.item.id);
            if (this.registroFormatoCotizacion.itemsSeleccionadosCambioFormato.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, seleccione los items para cambiar de formato de cotización.",
                    timer: 2000,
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
                    text: "¿Está seguro de que desea cambiar de formato de cotización a los item seleccionados?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Cambiar",
                    cancelButtonText: "No, Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            idContrato: this.registroFormatoCotizacion.idContrato,
                            idFormatoNuevo: this.registroFormatoCotizacion.idFormatoNuevo,
                            itemsSeleccionadosCambioFormato: this.registroFormatoCotizacion.itemsSeleccionadosCambioFormato
                        }
                        vue_global.ajax_peticion("ActualizarFormatoCotizacion", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    this.ListarProductosContratos();
                                    $("#ModalCambioFormatoCotizacion").modal("hide");
                                }
                            }
                        ])
                    }
                });
        },

        ListarOrdenesProduccionInstalacion() {
            this.ordenesInstalacion = [];
            this.piezasPorOrden = {};

            let registro = {
                idContrato: this.registro.id,
            };

            vue_global.ajax_peticion("listarOrdenesProduccionContrato", registro, [
                (respuesta) => {
                    this.ordenesInstalacion = respuesta;
                },
            ]);
        },

        ListarPiezasOrdenProduccion(orden) {
            // El clic también cierra el desplegable: solo se lista al abrirlo.
            if (document.getElementById("instalacion-orden-" + orden.id).classList.contains("show")) {
                return;
            }

            let registro = {
                ordenProduccion: orden.orden_produccion,
            };

            vue_global.ajax_peticion("listarPiezasOrdenProduccion", registro, [
                (respuesta) => {
                    this.$set(this.piezasPorOrden, orden.id, respuesta);
                },
            ]);
        },

        ListarNovedadesInstalacion() {
            this.novedadesInstalacion = [];

            let registro = {
                idContrato: this.registro.id,
            };

            vue_global.ajax_peticion("listarNovedadesInstalacionContrato", registro, [
                (respuesta) => {
                    // Como en novedades de producción: pendientes abiertas y finalizadas cerradas.
                    let abiertas = {};
                    respuesta.forEach((grupo) => {
                        grupo.novedades.forEach((novedad) => {
                            abiertas[novedad.codigo] = novedad.estado == 1;
                        });
                    });
                    this.ordenesNovedadesAbiertas = {};
                    this.novedadesAbiertas = abiertas;
                    this.novedadesInstalacion = respuesta;
                },
            ]);
        },

        totalNovedadesInstalacion(campo) {
            return this.novedadesInstalacion.reduce(
                (total, grupo) => total + (campo == "pendientes" ? grupo.pendientes : grupo.novedades.length),
                0
            );
        },

        ToggleOrdenNovedades(ordenProduccion) {
            this.$set(this.ordenesNovedadesAbiertas, ordenProduccion, !this.ordenesNovedadesAbiertas[ordenProduccion]);
        },

        ToggleNovedadInstalacion(codigo) {
            this.$set(this.novedadesAbiertas, codigo, !this.novedadesAbiertas[codigo]);
        },

        inicialesUsuario(nombre) {
            return (nombre || "?")
                .split(" ")
                .filter((parte) => parte)
                .slice(0, 2)
                .map((parte) => parte[0].toUpperCase())
                .join("");
        },

        // Mismo formato que las novedades de producción: "10 sept 2026, 03:30 PM".
        formatearFechaNovedad(fecha) {
            return fecha ? vue_global.formatoFechaTimestamp(fecha.replace(" ", "T"), true) : "";
        },

        // Ícono del adjunto según su tipo; las imágenes llevan ícono de imagen.
        iconoAdjuntoNovedad(extension) {
            switch ((extension || "").toLowerCase()) {
                case "jpg":
                case "jpeg":
                case "png":
                case "gif":
                case "webp":
                    return "ri-image-2-line";
                case "pdf":
                    return "ri-file-pdf-line";
                case "doc":
                case "docx":
                    return "ri-file-word-2-line";
                case "xls":
                case "xlsx":
                    return "ri-file-excel-2-line";
                case "ppt":
                case "pptx":
                    return "ri-file-ppt-2-line";
                case "zip":
                case "rar":
                    return "ri-folder-zip-line";
                case "mp4":
                case "avi":
                case "mov":
                    return "ri-video-line";
                default:
                    return "ri-file-line";
            }
        },

        MostrarAdjuntoNovedad(adjunto) {
            vue_global.mostrar_archivo_frame_v2(adjunto.url, adjunto.extension || "");
        },

        // Mismos rangos de color que tenía el diseño original de Instalación.
        colorPorcentajeInstalacion(porcentaje) {
            if (porcentaje >= 90) return "#14b8a6";
            if (porcentaje >= 50) return "#f7b84b";
            if (porcentaje > 0) return "#f06548";
            return "#d1d1d1";
        },

        // Área en m2 a partir de las medidas en mm, como en base de órdenes de producción.
        calcularAreaInstalacion(largo, alto, cantidad) {
            return this.formatear_numeros(((largo * alto) / 1000000) * cantidad);
        },

        listarOrdenesProduccionItemContrato(idItemContrato) {
            
            let registro = {
                idContratosLine: idItemContrato,
            };

            vue_global.ajax_peticion("listarOrdenesProduccionItemContrato", registro, [
                (respuesta) => {
                    this.$set(this.ordenesPorProducto, idItemContrato, respuesta);
                },
            ]);
        },

        listarRemisionesPorItemContrato(idContrato, referencia) {
            this.remisionesPorProducto = [];
            this.referenciaRemisionActual = referencia || '';

            let registro = {
                itemContratoId: idContrato,
            };

            vue_global.ajax_peticion("listarRemisionesPorItemContrato", registro, [
                (respuesta) => {
                    this.remisionesPorProducto = respuesta;
                },
            ]);
        },

        ListarInformacionGeneralRemision(idRemision) {

            let registro = {
                remisionId: idRemision,
            };

            vue_global.ajax_peticion("ObtenerInformacionGeneralRemision", registro, [
                (respuesta) => {
                    this.response_general_remision = respuesta;
                },
            ]);
        },

        listarDetalleArticulosRemision(idRemision) {

            let registro = {
                remisionId: idRemision,
            };

            vue_global.ajax_peticion("listarDetalleArticulosRemision", registro, [
                (respuesta) => {
                    this.response_detalle_articulos_remision = respuesta.map((detalle) => ({
                        ...detalle,
                        editandoCantidadRecibida: false,
                        cantidadRecibidaEditada: detalle.cantidad_recibida,
                    }));
                },
            ]);
        },

        PuedeEditarCantidadRecibida(detalle) {
            if (detalle.cantidad_estructuras == null) {
                return true;
            }
            return !(detalle.cantidad_recibida != null && detalle.cantidad_recibida >= detalle.cantidad_estructuras);
        },

        EsCantidadRecibidaValida(detalle) {
            let valor = detalle.cantidadRecibidaEditada;
            if (valor === "" || valor === null || valor === undefined) {
                return false;
            }
            let numero = Number(valor);
            if (isNaN(numero)) {
                return false;
            }
            if (numero < 0) {
                return false;
            }
            if (detalle.cantidad_estructuras != null && numero > detalle.cantidad_estructuras) {
                return false;
            }
            return true;
        },

        EditarCantidadRecibida(detalle) {
            detalle.cantidadRecibidaEditada = detalle.cantidad_recibida;
            detalle.editandoCantidadRecibida = true;
        },

        GuardarCantidadRecibida(detalle) {
            if (!this.EsCantidadRecibidaValida(detalle)) {
                return;
            }

            let registro = {
                id_remision_line: detalle.id_remision_line,
                orden_produccion: detalle.op,
                cantidad_recibida: detalle.cantidadRecibidaEditada,
            };

            vue_global.ajax_peticion("subirCantidadRecibida", registro, [
                (respuesta) => {
                    detalle.cantidad_recibida = detalle.cantidadRecibidaEditada;
                    detalle.editandoCantidadRecibida = false;
                },
            ]);
        },
    },
    computed: {
        // Archivos de la carpeta que se está viendo en la sección de adjuntos. Las
        // listas llegan vacías como "" desde el backend, por eso se validan.
        archivosVisibles() {
            var visibles = [];
            [
                this.adjuntosClientesContrato,
                this.adjuntosContrato,
                this.adjuntosAlistamiento,
            ].forEach((lista) => {
                if (Array.isArray(lista)) {
                    visibles = visibles.concat(lista);
                }
            });
            return visibles;
        },
        todosLosArchivosSeleccionados() {
            return (
                this.archivosVisibles.length > 0 &&
                this.ArchivosSeleccionados.length ==
                    this.archivosVisibles.length
            );
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    watch: {
        "registroCliente.identificacion": function (newValue) {
            // Patrón que permite solo números y letras (mayúsculas y minúsculas)
            let patron = /^[0-9a-zA-Z]+$/;
            // Verificar si el valor cumple con el patrón
            if (!patron.test(newValue)) {
                // Si no cumple, asignar el valor anterior
                this.registroCliente.identificacion =
                    this.registroCliente.identificacion.slice(0, -1);
            }
        },
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        /**
         * Cuando se carga la pagina necesito recibir
         */
        this.VerificarRuta();
        vue_global.ajax_peticion("buscarIdUsuarioCrea", null, [
            (respuesta) => {
                vue_contratos.idUsuario = respuesta.idUsuarioCrea;
            },
        ]);
        $(".select2").select2();
        $("#sel_municipio_obra").select2({
            dropdownParent: $("#ModalObra"),
        });

        $("#sel_pais_obra").select2({
            dropdownParent: $("#ModalObra"),
        });

        $(".select2Seguimiento").select2({
            dropdownParent: $("#ModalSeguimientos"),
        });
        $(".select2Miembro").select2({
            dropdownParent: $("#ModalMiembro"),
        });

        $(".select2Formato").select2({
            dropdownParent: $("#ModalCambioFormatoCotizacion"),
        });

        $("#sel_responsable").css("display", "none");
        $(".dropify").dropify({
            messages: {
                default: "Arrastra y suelta un archivo aquí o haz clic",
                replace:
                    "Arrastra y suelta un archivo aquí o haz clic para reemplazar",
                remove: "Eliminar",
                error: "Ups, ocurrió un error.",
            },
        });
        $(".dropify").dropify({
            messages: {
                default: "Arrastre y suelte un archivo aquí o haga clic",
                replace: "Arrastrar y soltar o hacer clic para reemplazar",
                remove: "Eliminar",
                error: "Ooops, sucedió algo malo.",
            },
        });
        this.Listar();
        // this.botonMostrarResumen = "ver";
        this.autoCompleteJS = new autoComplete({
            data: {
                src: async () => {
                    try {
                        // Loading placeholder text
                        document.getElementById("autoComplete").setAttribute("placeholder", "Loading...");

                        const host = window.location.origin;
                        // Fetch External Data Source
                        const source = await fetch(
                            host + "/ListarClientesContratosApi"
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
                keys: ["id", "nombre"],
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
                        info.innerHTML = `Mostrando <strong>${data.results.length}</strong>  fuera de <strong>${data.matches.length}</strong> resultados`;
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
});
