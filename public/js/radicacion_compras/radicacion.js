var vue_radicacion = new Vue({
    el: "#app",
    data: {
        //Objeto agregado por error de "extension"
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
        vidriosRadicados: [],
        panelesRadicados: [],
        VidriosPanelesRadicados: [],
        arrayAlmacen: {
            id: "",
            idCompras: "",
            almacen: "",
        },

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
        usuariosAlmacen: [],
        referencia_paneles_DB: [],
        solicitudes_materiales: [],
        solicitudes_materialesold: [],
        solicitudes_materiales_lines: [],
        solicitudes_materiales_linesold: [],
        registroSolicitud: {},
        registro: {},
        registroDetalle: {},

        idUsuario: "",
        botonMostrarSeguimiento: "",
        TipoUser: "",
        registroRadicado: {
            id: "",
            idCompras: "",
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
        cargandoRadicaciones: true,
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
        nombreTab: "",
        accionMostrarAccesorio: true,
        accionMostrarPerfiles: true,
        accionMostrarVidrios: true,
        accionMostrarPaneles: true,
        BtnMostrarOrdenCarpeta: false,
        idOrdenCarpeta: "",
        registroAlmacen: {
            accesorios: "",
            perfiles: "",
            vidrios: "",
            paneles: "",
        },
        idTipoFiltro: "todos",
        tabActivo: "en_proceso",
        todo_material_seleccionado: false,
        mostrarFiltros: false,
        mostrarComponenteSemanal: false,
        totalGeneral: 0,
        tabSolicitud: false,
        pestanaActivaCompras: 0,
        estadoActivoMaterial: "todos",
        todas_solicitudes_seleccionadas: false,
        solicitantes: [],
    },
    methods: {
        EnvioCorreoRespuesta(
            destinatariosArray,
            asunto,
            nombreTercero,
            nombreObra,
            comentario,
            codigoContrato
        ) {
            // Obtén el host actual
            let currentHost = window.location.host;
            // Define el nombre de la imagen (puedes cambiarlo según tus necesidades)
            let imageName = "logoSkala.png";
            // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
            let imgSrc = `http://${currentHost}/storage/imagenes/${imageName}`;
            var destinatariosArray = JSON.stringify(destinatariosArray);
            let registroCorreo = {
                destinatariosArray: destinatariosArray,
                asunto: asunto,
                cuerpoHtml: `<!DOCTYPE html>
                <html>
                <head>
                    <title>Notificación</title>
                    <style>
                        body {font-family: 'Arial', sans-serif; background-color: #eaf7f4; padding: 10px;}
                        .container {background-color: #ffff; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto;}
                        .header {text-align: center; margin-bottom: 25px;}
                    </style>
                </head>
                <body>
                    <div class="container" style="">
                        <div class="header">
                            <img src="${imgSrc}" alt="Logo de la Empresa" width="100">
                            <h2>¡Nueva Respuesta al seguimiento!</h2>
                        </div>
                        <p>Te informamos que se realizó una respuesta a tu seguimiento. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>
                        <p><strong>Cliente: </strong> ${nombreTercero}</p>
                        <p><strong>Obra: </strong> ${nombreObra}</p>
                        <p><strong>Radicado: </strong> ${codigoContrato}</p>
                        <p><strong>Comentario: </strong> ${comentario}</p>
                        </div>
                </body>
                </html>
                `,
            };
            // if (this.idActual == 2) {
            // } else {
            vue_global.ajax_peticion("enviarCorreoJuridica", registroCorreo, [
                (respuesta) => {},
            ]);
            // }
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
                // alert($("#sel_tercero").val());
                // this.obtenerObrasTerceroContratos(idTercero, "");

                // this.contratos = [];
                this.ObtenerClienteContrato(idProyecto, "");
            }
        },
        // async updateAutoComplete() {
        //     try {
        //         const source = await fetch(
        //             "https://skala.sodeker.com/ListarContratosApi"
        //         );
        //         const data = await source.json();
        //         // Clear existing data
        //         // alert(JSON.stringify(data));
        //         this.autoCompleteJS.data.src = () => Promise.resolve([]);
        //         // Update data source with new data
        //         this.autoCompleteJS.data.src = () => Promise.resolve(data);
        //         // Reinitialize autoComplete instanc
        //         this.autoCompleteJS.input.value = "";
        //         this.autoCompleteJS.init();
        //     } catch (error) {
        //         console.error(error);
        //     }
        // },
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
        ConvertirRangoFechas(fechaRango) {
            console.log(fechaRango);
            let rangoFechas = {
                fechaInicio: "",
                fechaFin: "",
            };
            if (!fechaRango) {
                return rangoFechas;
            }
            let fechas = fechaRango.split(" to ");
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
        Listar() {
            let registro = {
                gestionCompras: this.pestanaActivaCompras,
            };
            this.cargandoRadicaciones = true;
            this.radicaciones = [];
            this.radicacionesold = [];
            //destruir la tabla
            if ($.fn.dataTable.isDataTable("#table_radicaciones")) {
                let table = $("#table_radicaciones").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarRadicadosCompras", registro, [
                (respuesta) => {
                    this.cargandoRadicaciones = false;
                    if (respuesta.Tipo == "success") {
                        this.idUsuario = respuesta.idUsuario;
                        this.radicacionesold = respuesta.radicaciones;
                        this.TipoUser = respuesta.TipoUser;
                        this.AplicarFiltrosInternos();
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

        AbrirModalAlmacenes() {
            this.MostrarUsuariosAlmacen();
            $("#modal_almacenes").modal("show");
            $(".select2-almacen")
                .prop("disabled", true)
                .trigger("change.select2");
            $("#btn-editar-almacen").show();
            $("#btn-guardar-almacen").hide();
        },
        EditarModalAlmacenes() {
            $(".select2-almacen")
                .prop("disabled", false)
                .trigger("change.select2");
            $("#btn-editar-almacen").hide();
            $("#btn-guardar-almacen").show();
        },
        ListarUsuariosAlmacen() {
            vue_global.ajax_peticion("ListarUsuariosAlmacen", null, [
                (respuesta) => {
                    // console.log(respuesta);
                    this.usuariosAlmacen = respuesta.usuarios_almacen;
                },
            ]);
        },
        ActualizarUsuariosAlmacen() {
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
                    title: "Alerta",
                    text: "¿Está seguro de actualizar los responsables de almacén?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const accesorios = $("#sel_almacen_accesorios").val();
                        this.registroAlmacen.accesorios = accesorios;

                        const perfiles = $("#sel_almacen_perfiles").val();
                        this.registroAlmacen.perfiles = perfiles;

                        const vidrios = $("#sel_almacen_vidrios").val();
                        this.registroAlmacen.vidrios = vidrios;

                        const paneles = $("#sel_almacen_paneles").val();
                        this.registroAlmacen.paneles = paneles;

                        vue_global.ajax_peticion(
                            "ActualizarUsuariosAlmacen",
                            this.registroAlmacen,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#modal_almacenes").modal("hide");
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarUsuariosAlmacen() {
            vue_global.ajax_peticion("MostrarUsuariosAlmacen", null, [
                (respuesta) => {
                    // console.log(respuesta);
                    const usuariosAlmacen = respuesta.usuarios_almacen;
                    $("#sel_almacen_accesorios")
                        .val(usuariosAlmacen.id_user_accesorios)
                        .trigger("change");
                    $("#sel_almacen_perfiles")
                        .val(usuariosAlmacen.id_user_perfiles)
                        .trigger("change");
                    $("#sel_almacen_vidrios")
                        .val(usuariosAlmacen.id_user_vidrios)
                        .trigger("change");
                    $("#sel_almacen_paneles")
                        .val(usuariosAlmacen.id_user_paneles)
                        .trigger("change");
                },
            ]);
        },

        EnviarAlmacen(evento, id, idCompras) {
            const self = this;
            const idBoton = evento.target.id.split("-");
            // console.log('btn: ',idBoton[2]);
            // console.log('compras: ', idCompras);

            const registro = {
                id: id,
                idCompras: idCompras,
                almacen: idBoton[2],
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
                    text: "¿Está seguro de enviar a almacén?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, enviar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("EnviarAlmacen", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    this.volverMain();
                                    this.Listar();
                                }
                            },
                        ]);
                    }
                });
        },
        OkAlmacen(evento, id, idCompras) {
            const idBoton = evento.target.id.split("-");
            this.arrayAlmacen.almacen = idBoton[2];
            this.arrayAlmacen.id = id;
            this.arrayAlmacen.idCompras = idCompras;

            $("#modal_ok_almacen").modal("show");
        },
        GenerarOkAlmacen() {
            const registro = {
                id: this.arrayAlmacen.id,
                idCompras: this.arrayAlmacen.idCompras,
                almacen: this.arrayAlmacen.almacen,
            };

            vue_global.ajax_archivos_multiples_peticion(
                "GenerarOkAlmacen",
                "file_ordenes",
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
                            $("#modal_ok_almacen").modal("hide");
                            this.volverMain();
                            this.Listar();
                        }
                    },
                ]
            );
        },

        async EnvioCorreosAlmacen() {
            try {
                var destinatariosArray = [];
                var asunto = "Cambio de estado en el radicado";
                var nombreTercero = "";
                var nombreObra = "";
                var radicado = "Sin asignar";
                var tipo = "";

                const respuestaContrato = await vue_global.ajax_peticion_async(
                    "getInformacionRadicado",
                    this.registroRadicado
                );

                //  return false;
                var datosContrato = respuestaContrato.radicadoData;
                nombreTercero = datosContrato.cliente;
                nombreObra = datosContrato.obra;
                var idTipo = datosContrato.idTipo;

                if (
                    datosContrato.codigoRadicado != null &&
                    datosContrato.codigoRadicado != ""
                ) {
                    radicado = datosContrato.codigoRadicado;
                }

                // Obtén el host actual
                let currentHost = window.location.host;
                // Define el nombre de la imagen (puedes cambiarlo según tus necesidades)
                let imageName = "logoSkala.png";
                // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
                let imgSrc = `http://${currentHost}/storage/imagenes/${imageName}`;
                destinatariosArray = JSON.stringify(arrayCorreosRoleCompras);
                let registroCorreo = {
                    destinatariosArray: destinatariosArray,
                    asunto: asunto,
                    cuerpoHtml: `<!DOCTYPE html>
                    <html>
                    <head>
                        <title>Notificación</title>
                        <style>
                            body {font-family: 'Arial', sans-serif; background-color: #eaf7f4; padding: 10px;}
                            .container {background-color: #ffff; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto;}
                            .header {text-align: center; margin-bottom: 25px;}
                        </style>
                    </head>
                    <body>
                        <div class="container" style="">
                            <div class="header">
                                <img src="${imgSrc}" alt="Logo de la Empresa" width="100">
                                <h2>¡ Actualización de estado radicado !</h2>
                            </div>
                            <p>Te informamos que se realizó una actualización en el estado del radicado</p>
                            <p><strong>Cliente: </strong> ${nombreTercero}</p>
                            <p><strong>Obra: </strong> ${nombreObra}</p>
                            <p><strong>Tipo : </strong> ${tipo}</p>
                            <p><strong>Radicado: </strong> ${radicado}</p>
                            </div>
                    </body>
                    </html>
                    `,
                };

                const respuestaEnvioCorreo =
                    await vue_global.ajax_peticion_async(
                        "enviarCorreoJuridica",
                        registroCorreo
                    );

                let tipoNotificacion = "alerta";
                let tituloNotificacion = `Actulización radicado ${radicado}`;
                let mensajeNotificacion = `Se realizó una actualización en el estado del radicado ${radicado}`;
                let modulo = "radicado";

                vue_global.nueva_notificacion(
                    tipoNotificacion,
                    tituloNotificacion,
                    mensajeNotificacion,
                    modulo,
                    destinatariosArray
                );
            } catch (error) {}
        },

        // abrirModalItems() {
        //     this.radicados_items_seleccionados = [];
        //     var registro = {
        //         idContrato: this.registroRadicado.idContrato,
        //         idRadicado: this.registroRadicado.id,
        //     };
        //     vue_global.ajax_peticion("obtenerItemsContratoRadicado", registro, [
        //         (respuesta) => {
        //             if (respuesta.Tipo == "success") {
        //                 this.itemsContratos = respuesta.itemsContratos.filter(
        //                     (item) => item.saldoCantidad > 0
        //                 );
        //                 this.$nextTick(() => {
        //                     $("#modal_items").modal("show");
        //                 });
        //             }
        //         },
        //     ]);
        //     this.bandera = "editar";
        // },

        // NuevaCotizacion() {
        //     $("#modal_cargar_cotizacion").modal("show");
        //     return false;
        //     this.radicados_items_seleccionados = [];
        //     var registro = {
        //         idContrato: this.registroRadicado.idContrato,
        //         idRadicado: this.registroRadicado.id,
        //     };
        //     vue_global.ajax_peticion("obtenerItemsContratoRadicado", registro, [
        //         (respuesta) => {
        //             if (respuesta.Tipo == "success") {
        //                 this.itemsContratos = respuesta.itemsContratos;
        //                 this.$nextTick(() => {
        //                     $("#modal_items_seleccionar").modal("show");
        //                 });
        //             }
        //         },
        //     ]);
        //     this.bandera = "editar";
        // },

        // vaciarCamposRdicado() {
        //     $("#sel_proyecto").val(0).trigger("change");
        //     $("#sel_contrato_fab").val(0).trigger("change");
        //     $("#sel_asesor").val(0).trigger("change");
        //     $("#sel_medido_por").val(0).trigger("change");
        //     $("#sel_linea").val(0).trigger("change");
        //     $("#sel_tipo").val(0).trigger("change");
        //     $("#sel_linea_ing").val(0).trigger("change");
        //     this.registroRadicado.valorRadicado = "";
        //     this.registroRadicado.totalPlanos = "";
        //     this.registroRadicado.observaciones = "";
        // },

        // Nuevo() {
        //     this.botonMostrar = "Nuevo";
        //     $("#div_main").css("display", "none");
        //     $("#div_detalles").css("display", "block");
        //     $("#div_detalles").css("visibility", "visible");
        //     this.vaciarCamposRdicado();
        //     this.obtenerIdCreacionRadicacion();
        //     this.ListarReferenciasRadicacion();
        //     this.adjuntosClientesContrato = [];
        //     this.adjuntosContrato = [];
        //     this.adjuntosRadicado = [];
        //     this.accesoriosRadicados = [];
        //     this.perfilesRadicados = [];
        //     this.VidriosPanelesRadicados = [];
        //     this.adjuntosRadicadosAlistamiento = [];
        //     this.itemsContratosRadicados = [];
        //     this.adjuntosRadicacionSuministros = [];
        //     this.MostrarAlistamiento = false;

        //     this.registroRadicado.valorRadicadoTotal = "";
        //     this.registroRadicado.valorRadicado = "";
        //     $(".accion").prop("disabled", false);
        //     this.contratos = [];
        //     $("#autoComplete").val("");
        //     $("#sel_proyecto").val(0).trigger("change");
        //     $("#btn_nuevo_items").css("display", "none");
        //     $("#btn_nuevo_accesorios").css("display", "none");
        //     $("#btn_nuevo_perfiles").css("display", "none");
        //     $("#btn_nuevo_vidrios").css("display", "none");
        //     $("#btn_nuevo_panel").css("display", "none");
        // },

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

        // obtenerIdCreacionRadicacion() {
        //     vue_global.ajax_peticion("obtenerIdCreacionRadicacion", null, [
        //         (respuesta) => {
        //             if (respuesta.Tipo == "success") {
        //                 this.registroRadicado.id = respuesta.idCreacion;
        //             }
        //         },
        //     ]);
        // },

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
            // console.log("EnvioCorreoRespuesta");
            // Obtén el host actual
            let currentHost = window.location.host;
            // Define el nombre de la imagen (puedes cambiarlo según tus necesidades)
            let imageName = "logoSkala.png";
            // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
            let imgSrc = `http://${currentHost}/storage/imagenes/${imageName}`;
            var destinatariosArray = JSON.stringify(destinatariosArray);
            let registroCorreo = {
                destinatariosArray: destinatariosArray,
                asunto: asunto,
                cuerpoHtml: `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Notificación</title>
                <style>
                    body {
                        font-family: 'Arial', sans-serif;
                        background-color: #eaf7f4;
                        padding: 10px;
                    }
                    .container {
                        background-color: #ffff;
                        padding: 30px;
                        border-radius: 10px;
                        max-width: 600px;
                        margin: 0 auto;
                    }
                    .header {
                        text-align: center;
                        margin-bottom: 25px;
                    }
                </style>
            </head>
            <body>
                <div class="container" style="">
                    <div class="header">
                        <img src="${imgSrc}" alt="Logo de la Empresa" width="100">
                        <h2>¡Nuevo Radicado!</h2>
                    </div>
                    <p>Te informamos que se realizó un nuevo radicado. Asegúrate de revisar y confirmar cualquier detalle relevante.
                    </p>
                    <p><strong>Cliente: </strong> ${nombreTercero}</p>
                    <p><strong>Obra: </strong> ${nombreObra}</p>
                </div>
            </body>
            </html>
            `,
            };
            // if (this.idActual == 2) {
            // } else {
            vue_global.ajax_peticion("enviarCorreoJuridica", registroCorreo, [
                (respuesta) => {
                    let tipoNotificacion = "alerta";
                    let tituloNotificacion = `Nuevo radicado ${nombreObra}`;
                    let mensajeNotificacion = `Se realizó un nuevo radicado ${nombreObra}`;
                    let modulo = "radicado";

                    vue_global.nueva_notificacion(
                        tipoNotificacion,
                        tituloNotificacion,
                        mensajeNotificacion,
                        modulo,
                        destinatariosArray
                    );
                },
            ]);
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
                        this.solicitantes = respuesta.solicitantes;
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
                            // console.log(this.contrato);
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
        //filtros main
        FiltrarPorEstado(dato) {
            if (dato == "todos") {
                this.radicaciones = this.radicacionesold;
                vue_global.ajax_datatable_peticion("table_radicaciones");

                return false;
            }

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
        FiltrarPorTipoRadicado(dato) {
            if (dato == "todos") {
                this.radicaciones = this.radicacionesold;
                vue_global.ajax_datatable_peticion("table_radicaciones");
                return false;
            }
            var arrayItems = this.radicacionesold;
            if (dato == "start") {
                this.radicaciones = this.radicacionesold;
            } else {
                const result = arrayItems.filter((word) => word.idTipo == dato);
                this.radicaciones = result;
            }
            // this.iniciarTabla("table_radicaciones");
            vue_global.ajax_datatable_peticion("table_radicaciones");
        },
        FiltrarPorEstadoCompras(dato) {
            this.tabSolicitud = false;
            if (dato == "solicitudes") {
                this.tabSolicitud = true;
                //incializar select 2 para el select de solicitantes por id y nombre del contenedor div
                $("#sel_solicitante").select2({
                    dropdownParent: $("#filtros-solicitudes"),
                });
                vue_global.ajax_datatable_peticion("table_solicitudes");
                return false;
            }
            this.pestanaActivaCompras = dato;
            this.Listar();
        },
        AplicarFiltrosInternos() {
            let items = this.radicacionesold.slice();

            const fechas = $("#txt_rango_fechas").val();
            if (fechas) {
                const rangoFechas = this.ConvertirRangoFechas(fechas);
                if (rangoFechas.fechaInicio) {
                    if (!rangoFechas.fechaFin) {
                        rangoFechas.fechaFin = rangoFechas.fechaInicio;
                    }
                    items = items.filter((item) => {
                        if (!item.fechaCrea) {
                            return false;
                        }
                        const fecha = item.fechaCrea.substring(0, 10);
                        return (
                            fecha >= rangoFechas.fechaInicio &&
                            fecha <= rangoFechas.fechaFin
                        );
                    });
                }
            }

            const idTipo = $("#sel_tipo_filtro").val();
            if (idTipo && idTipo != "todos") {
                items = items.filter((item) => item.idTipo == idTipo);
            }

            const formato = $("#sel_formato_filtro").val();
            const estado_formato = $("#sel_estado_formato_filtro").val();
            const columnasFormato = {
                1: "existeAccesorios",
                2: "existePerfiles",
                3: "existeVidrios",
                4: "existePaneles",
            };
            if (formato && formato != "todos") {
                const columna = columnasFormato[parseInt(formato, 10)];
                if (columna) {
                    if (estado_formato != 1 && estado_formato != "1") {
                        items = items.filter((item) => {
                            const val = item[columna];
                            return (
                                val != null &&
                                val != 0 &&
                                [1, 2, 3, 4].includes(Number(val))
                            );
                        });
                    }
                    if (
                        estado_formato &&
                        estado_formato != "todos" &&
                        estado_formato != ""
                    ) {
                        switch (parseInt(estado_formato, 10)) {
                            case 1:
                                items = items.filter((item) => {
                                    const val = item[columna];
                                    return val == null || val == 0;
                                });
                                break;
                            case 2:
                                items = items.filter((item) =>
                                    [1, 2].includes(Number(item[columna]))
                                );
                                break;
                            case 3:
                                items = items.filter(
                                    (item) => Number(item[columna]) === 3
                                );
                                break;
                        }
                    }
                }
            }

            const dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato) {
                items = items.filter((persona) => {
                    for (const propiedad in persona) {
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
            }

            this.radicaciones = items;
            vue_global.ajax_datatable_peticion("table_radicaciones");
        },
        LimpiarFiltrosSolicitudes() {
            $("#txt_codigo_solicitud").val("");
            $("#txt_codigo_radicado").val("");
            $("#txt_referencia_material").val("");
            $("#txt_descripcion_material").val("");
            $("#sel_solicitante").val(0).trigger("change");
            this.$nextTick(() => {
                this.ListarSolicitudesMateriales();
            });
        },
        busquedaTable() {
            this.AplicarFiltrosInternos();
        },
        //fin filtros main
        Mostrar(id, accion, idSolicitud = null) {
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
            $("#txt_a_solicitudes").removeClass("active show");
            $("#project-activities").removeClass("fade active show");
            $("#project-documents").removeClass("fade active show");
            $("#project-solicitudes").removeClass("fade active show");
            $("#txt_a_detalle").addClass("active show");
            $("#project-overview").addClass("fade active show");
            if (this.tabSolicitud == true) {
                this.MostrarSolicitudMaterial(idSolicitud);
            }
            // alert("entro");
            var self = this;
            this.registroRadicado.id = id;
            vue_global.ajax_peticion("MostrarRadicado", this.registroRadicado, [
                (respuesta) => {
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

                    const idCliente = respuesta.radicado.idCliente;
                    const idContrato = respuesta.radicado.idContrato;
                    const idMedido = respuesta.radicado.idMedido;
                    const idTipo = respuesta.radicado.idTipo;
                    const idAsesor = respuesta.radicado.idAsesor;

                    const idCompras = respuesta.radicadoData.idCompras;
                    self.registroRadicado.idCompras = idCompras;
                    self.registroRadicado.existeAccesorios =
                        respuesta.radicadoData.existeAccesorios;
                    self.registroRadicado.existePerfiles =
                        respuesta.radicadoData.existePerfiles;
                    self.registroRadicado.existeVidrios =
                        respuesta.radicadoData.existeVidrios;
                    self.registroRadicado.existePaneles =
                        respuesta.radicadoData.existePaneles;

                    const gestionCompras = respuesta.radicado.gestion_compras;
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
                    //Activarlo al finalizar solicitudes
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
                    vue_global.numeralFormatting(".formato-miles");
                    if (this.tabSolicitud == true) {
                        $("#txt_a_solicitudes").addClass("active show");
                        $("#project-solicitudes").addClass("fade active show");
                        $("#txt_a_detalle").removeClass("active show");
                        $("#project-overview").removeClass("fade active show");
                    }
                },
            ]);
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
                        // setTimeout(() => {
                        //     self.volverMain();
                        //     self.scrollToTop();
                        // }, 2000);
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
            $("#sel_ref_vidrio").val(0).trigger("change");
            this.botonMostrarVidrio = "Nuevo";
            this.botonMostrarPanel = "Nuevo";
            this.accionMostrarVidrios = true;
            // console.log("entroo");
            this.vaciarCamposVidrios();
            $("#ModalVidrios").modal("show");
            $(".accionvidrio").prop("disabled", false);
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

        // Accesorios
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

        // Perfiles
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

        // Vidrios-Paneles
        ListarVidriosPanelesRadicado() {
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
            if (this.registroVidrio.tipo_opcion == "vidrio") {
                idReferencia = $("#sel_ref_vidrio").val();
            } else if (this.registroVidrio.tipo_opcion == "panel") {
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

            // this.
            // vue_global.ajax_peticion(
            //     "CrearVidriosPaneleRadicado",
            //     this.registroVidrio,
            //     [
            //         (respuesta) => {
            //             Swal.fire({
            //                 icon: respuesta.Tipo,
            //                 title: respuesta.Titulo,
            //                 text: respuesta.Respuesta,
            //                 timer: 1500,
            //             });
            //             if (respuesta.Tipo == "success") {
            //                 this.ListarVidriosPanelesRadicado();
            //                 $("#ModalVidrios").modal("hide");
            //             }
            //         },
            //     ]
            // );

            var eleccion = this.registroVidrio.tipo_opcion;
            var idArchivo = "";
            switch (eleccion) {
                case "vidrio":
                    idArchivo = "filevidrios";
                    break;
                case "panel":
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
        },
        MostrarVidriosPaneleRadicado(id, accion) {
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
                                case "vidrio":
                                    $("#filevidrios").val("");
                                    console.log(respuesta.vidrio.codigo);
                                    $("#sel_ref_vidrio")
                                        .val(respuesta.vidrio.codigo)
                                        .trigger("change");
                                    $("#ModalVidrios").modal("show");
                                    break;
                                case "panel":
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

                        if (this.registroVidrio.tipo_opcion == "vidrio") {
                            idReferencia = $("#sel_ref_vidrio").val();
                        } else if (this.registroVidrio.tipo_opcion == "panel") {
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
                        // vue_global.ajax_peticion(
                        //     "ActualizarVidriosPaneleRadicado",
                        //     this.registroVidrio,
                        //     [
                        //         (respuesta) => {
                        //             Swal.fire({
                        //                 icon: respuesta.Tipo,
                        //                 title: respuesta.Titulo,
                        //                 text: respuesta.Respuesta,
                        //                 timer: 1500,
                        //             });
                        //             if (respuesta.Tipo == "success") {
                        //                 this.ListarVidriosPanelesRadicado();
                        //                 $("#ModalVidrios").modal("hide");
                        //                 // this.registro.id = respuesta.idCreacion;
                        //                 // this.registroAdjunto.idContrato = respuesta.idCreacion;
                        //             }
                        //         },
                        //     ]
                        // );

                        var eleccion = this.registroVidrio.tipo_opcion;
                        var idArchivo = "";
                        switch (eleccion) {
                            case "vidrio":
                                idArchivo = "filevidrios";
                                break;
                            case "panel":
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
                                    this.Listar();
                                }
                            },
                        ]);
                    }
                });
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
            if (numero === null || numero === undefined || numero === "") {
                return null;
            }
            // Si ya es numérico no se reformatea (quitar "." rompería los decimales)
            if (typeof numero === "number") {
                return numero;
            }
            // Elimina todos los separadores de miles
            let noCommas = String(numero).replace(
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
                var asunto = "Cambio de estado en el radicado";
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

                if (
                    datosContrato.codigoRadicado != null &&
                    datosContrato.codigoRadicado != ""
                ) {
                    radicado = datosContrato.codigoRadicado;
                }

                // Obtén el host actual
                let currentHost = window.location.host;
                // Define el nombre de la imagen (puedes cambiarlo según tus necesidades)
                let imageName = "logoSkala.png";
                // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
                let imgSrc = `http://${currentHost}/storage/imagenes/${imageName}`;
                destinatariosArray = JSON.stringify(arrayCorreosRoleCompras);
                let registroCorreo = {
                    destinatariosArray: destinatariosArray,
                    asunto: asunto,
                    cuerpoHtml: `<!DOCTYPE html>
                    <html>
                    <head>
                        <title>Notificación</title>
                        <style>
                            body {font-family: 'Arial', sans-serif; background-color: #eaf7f4; padding: 10px;}
                            .container {background-color: #ffff; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto;}
                            .header {text-align: center; margin-bottom: 25px;}
                        </style>
                    </head>
                    <body>
                        <div class="container" style="">
                            <div class="header">
                                <img src="${imgSrc}" alt="Logo de la Empresa" width="100">
                                <h2>¡ Actualización de estado radicado !</h2>
                            </div>
                            <p>Te informamos que se realizó una actualización en el estado del radicado</p>
                            <p><strong>Cliente: </strong> ${nombreTercero}</p>
                            <p><strong>Obra: </strong> ${nombreObra}</p>
                            <p><strong>Tipo : </strong> ${tipo}</p>
                            <p><strong>Radicado: </strong> ${radicado}</p>
                            </div>
                    </body>
                    </html>
                    `,
                };

                const respuestaEnvioCorreo =
                    await vue_global.ajax_peticion_async(
                        "enviarCorreoJuridica",
                        registroCorreo
                    );
            } catch (error) {}
        },

        EnvioCorreoSeguimientoContrato(
            destinatariosArray,
            asunto,
            codigoContrato,
            nombreTercero,
            comentario
        ) {
            // Obtén el host actual
            let currentHost = window.location.host;
            // Define el nombre de la imagen (puedes cambiarlo según tus necesidades)
            let imageName = "logoSkala.png";
            // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
            let imgSrc = `http://${currentHost}/storage/imagenes/${imageName}`;
            var destinatariosArray = JSON.stringify(destinatariosArray);
            let registroCorreo = {
                destinatariosArray: destinatariosArray,
                asunto: asunto,
                cuerpoHtml: `<!DOCTYPE html>
                <html>
                <head>
                    <title>Notificación de seguimiento</title>
                    <style>
                        body {font-family: 'Arial', sans-serif; background-color: #eaf7f4; padding: 10px;}
                        .container {background-color: #ffff; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto;}
                        .header {text-align: center; margin-bottom: 25px;}
                    </style>
                </head>
                <body>
                    <div class="container" style="">
                        <div class="header">
                            <img src="${imgSrc}" alt="Logo de la Empresa" width="100">
                            <h2>¡Nuevo Seguimiento!</h2>
                        </div>
                        <p>Te informamos de un nuevo seguimiento en el radicado </p>
                        <p>${codigoContrato}</p>
                        <p><strong>Usuario: </strong> ${nombreTercero}</p>
                        <p><strong>Seguimiento: </strong> ${comentario}</p>
                        </div>
                </body>
                </html>
                `,
            };
            if (this.idActual == 2) {
            } else {
                vue_global.ajax_peticion(
                    "enviarCorreoJuridica",
                    registroCorreo,
                    [(respuesta) => {}]
                );
            }
        },

        filtrarAdjunto(idCodigo) {
            this.BtnMostrarOrdenCarpeta = false;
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
                        !comp.registroOrdenRadicacion.checkVistoPor ||
                        !comp.registroOrdenRadicacion.checkMedidoPor ||
                        !comp.registroOrdenRadicacion.checkAbreHacia ||
                        !comp.registroOrdenRadicacion.checkPisaVidrio ||
                        !comp.registroOrdenRadicacion.cerradura ||
                        !comp.registroOrdenRadicacion.cerradura ||
                        !comp.registroOrdenRadicacion.longitudManija
                    ) {
                        ordenes_radicacion_error.push(comp.item.campo2);
                    }
                });
            }

            return ordenes_radicacion_error;
        },

        filtrarPanelesTratamiento(dato) {
            var datos = this.referencia_paneles_DB;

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
                                case "vidrio":
                                    this.vidrios_adjuntos = respuesta.adjuntos;
                                    break;

                                case "panel":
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

        EnviarRadicadoAlmacen() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "Confirmación de envío",
                    text: "¿Está seguro de que desea enviar el radicado a almacén? Esta acción no se puede deshacer.",
                    icon: "info",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, Enviar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var registro = {
                            idRadicado: this.registroRadicado.id,
                            almacen:
                                this.TipoUser == "comprasVidrioPaneles"
                                    ? "vidrioPaneles"
                                    : "accesoriosPerfiles",
                        };

                        vue_global.ajax_peticion(
                            "EnviarRadicadoAlmacen",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });
                                        this.volverMain();
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        LimpiarFiltros() {
            $("#sel_tipo_filtro").val("todos").trigger("change");
            $("#sel_formato_filtro").val("todos").trigger("change");
            $("#sel_estado_formato_filtro").val("todos").trigger("change");
            $("#txt_rango_fechas").val("");
            $("#txt_busqueda_datatable").val("");
            this.radicaciones = this.radicacionesold;
            vue_global.ajax_datatable_peticion("table_radicaciones");
        },

        ListarSolicitudesMateriales() {
            let codigo_solicitud = $("#txt_codigo_solicitud").val();
            let codigo_radicado = $("#txt_codigo_radicado").val();
            let referencia_material = $("#txt_referencia_material").val();
            let descripcion_material = $("#txt_descripcion_material").val();
            let id_solicitante = $("#sel_solicitante").val();
            this.solicitudes_materiales = [];
            this.solicitudes_materialesold = [];
            if ($.fn.DataTable.isDataTable("#table_solicitudes")) {
                $("#table_solicitudes").DataTable().destroy();
            }
            let filtro = {
                codigo_solicitud: codigo_solicitud,
                codigo_radicado: codigo_radicado,
                referencia_material: referencia_material,
                descripcion_material: descripcion_material,
                id_solicitante: id_solicitante,
            };
            let registro = {
                tipoUser: null,
                idUsuario: null,
                filtro: filtro,
            };
            vue_global.ajax_peticion("ListarSolicitudesMateriales", registro, [
                (respuesta) => {
                    this.solicitudes_materialesold =
                        respuesta.solicitudes_materiales;
                    // ordenar por consecutivo numéricamente de mayor a menor
                    this.solicitudes_materiales.sort((a, b) => {
                        const A = parseInt(String(a.consecutivo).trim(), 10);
                        const B = parseInt(String(b.consecutivo).trim(), 10);
                      
                        if (Number.isNaN(A) && Number.isNaN(B)) return 0;
                        if (Number.isNaN(A)) return 1;   // A al final
                        if (Number.isNaN(B)) return -1;  // B al final
                      
                        return B - A; // descendente
                      });
                      
                    this.$nextTick(() => {
                        this.CambiarTabMateriales(this.estadoActivoMaterial);
                    });
                },
            ]);
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        MostrarSolicitudMaterial(id) {
            this.solicitudes_materiales_lines = [];
            this.solicitudes_materiales_linesold = [];
            this.registroSolicitud = {};
            this.todo_material_seleccionado = false;
            vue_global.ajax_peticion(
                "MostrarSolicitudMaterialAgrupado",
                { id: id },
                [
                    (respuesta) => {
                        this.registroSolicitud = respuesta.solicitud;
                        this.solicitudes_materiales_lines =
                            respuesta.materiales_agrupados;
                        this.solicitudes_materiales_linesold =
                            respuesta.materiales_agrupados;
                        console.log(this.solicitudes_materiales_linesold);
                        this.$nextTick(() => {
                            if (
                                Array.isArray(
                                    this.solicitudes_materiales_linesold
                                )
                            ) {
                                this.solicitudes_materiales_linesold.forEach(
                                    (material) => {
                                        const inputId = `#txt_mercado_${material.id}`;
                                        $(inputId).val(
                                            this.FormatearNumeroMostrar(
                                                material.cantidad_mercada
                                            )
                                        );
                                    }
                                );
                            }
                            vue_global.numeralFormatting(".formato-miles");
                        });
                    },
                ]
            );
        },
        CambiarTab(tab) {
            this.tabActivo = tab;
            this.solicitudes_materiales = [];

            if (!Array.isArray(this.solicitudes_materialesold)) {
                console.warn(
                    "solicitudes_materialesold no está definido o no es un array"
                );
                this.solicitudes_materialesold = [];
            }

            let filtrado = [];

            switch (this.tabActivo) {
                case "creado":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 1
                    );
                    break;
                case "en_proceso":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 2
                    );
                    break;
                case "finalizado":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "todos":
                    filtrado = this.solicitudes_materialesold.slice(); // copiar todo
                    break;
            }

            // Ordenar por consecutivo numéricamente
            filtrado.sort((a, b) => {
                return parseInt(a.consecutivo) - parseInt(b.consecutivo);
            });

            this.solicitudes_materiales = filtrado;
        },
        VolverListadoSolicitudes() {
            this.CambiarTab(this.tabActivo);

            $("#listado-principal-solicitud").css("display", "");
            $("#listado-detalles-solicitud").css("display", "none");
        },
        CambiarValorCantidad(material, tipo) {
            const $input = $("#txt_cantidad_enviar" + material.id);
            let valor = $input.val(); // Lee el valor actual del input
            let valorOriginal = String(valor);

            // Detectar si hay caracteres no permitidos
            if (/[^0-9.,\s]/.test(valorOriginal)) {
                console.log(valorOriginal);
                // Limpiar y actualizar el input antes de seguir
                valorOriginal = valorOriginal.replace(/[^0-9.,\s]/g, "");
            }

            // Ahora quitar puntos de miles y convertir coma a punto decimal
            let cantidad = valorOriginal
                .replace(/\./g, "") // quitar puntos (miles)
                .replace(",", "."); // cambiar coma por punto decimal

            cantidad = Number(cantidad);
            if (tipo == "sumar" && cantidad < material.cantidad_pendiente) {
                cantidad++;
            } else if (tipo == "restar" && cantidad > 0) {
                cantidad--;
            }
            console.log(cantidad);

            // Actualizar input en el DOM
            $input.val(this.FormatearNumeroMostrar(cantidad));

            // Actualizar el objeto material
            material.cantidad_enviar = cantidad;

            // Sincronizar con solicitudes_materiales_linesold
            const old = this.solicitudes_materiales_linesold.find(
                (m) => m.id == material.id
            );
            if (old) old.cantidad_enviar = cantidad;
        },
        ValidarCantidad(material) {
            let input = document.getElementById(
                `txt_cantidad_enviar${material.id}`
            );
            let valorOriginal = String(input.value || "");

            // Detectar si hay caracteres no permitidos
            if (/[^0-9.,\s]/.test(valorOriginal)) {
                console.log(valorOriginal);
                // Limpiar y actualizar el input antes de seguir
                valorOriginal = valorOriginal.replace(/[^0-9.,\s]/g, "");
                input.value = valorOriginal; // Mostrarlo limpio de inmediato
            }

            // Ahora quitar puntos de miles y convertir coma a punto decimal
            let cantidad = valorOriginal
                .replace(/\./g, "") // quitar puntos (miles)
                .replace(",", "."); // cambiar coma por punto decimal

            if (cantidad > material.cantidad_pendiente) {
                cantidad = material.cantidad_pendiente;
                input.value = this.FormatearNumeroMostrar(cantidad);
            }

            // Actualizar el objeto
            material.cantidad_enviar = cantidad;

            // También actualizar para reflejar los cambios
            const materialOriginal = this.solicitudes_materiales_linesold.find(
                (p) => p.id == material.id
            );
            if (materialOriginal) {
                materialOriginal.cantidad_enviar = cantidad;
            }
        },

        SeleccionarTodosMateriales() {
            const seleccion = this.todo_material_seleccionado;

            // Fusionamos ambas listas y filtramos solo los editables
            [
                ...this.solicitudes_materiales_lines,
                ...this.solicitudes_materiales_linesold,
            ]
                .filter((m) => m.estado !== 3)
                .forEach((m) => (m.seleccionado = seleccion));
        },
        SeleccionarMaterial(material) {
            const materialOld = this.solicitudes_materiales_linesold.find(
                (item) => item.id == material.id
            );
            if (materialOld) {
                materialOld.seleccionado = material.seleccionado;
            }

            // Validar si todos los materiales con estado diferente a 2 tienen seleccionado igual a true
            const todosSeleccionados = this.solicitudes_materiales_lines.every(
                (item) => item.estado == 3 || item.seleccionado == true
            );

            this.todo_material_seleccionado = todosSeleccionados;
        },
        EnviarMaterial(material) {
            if (material.cantidad_enviar == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Ingrese una cantidad mayor a 0 para continuar.",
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
                    title: "Confirmar envío",
                    text: `¿Desea enviar ${material.cantidad_enviar} unidad(es) del material "${material.referencia}"?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, enviar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let estado =
                            Number(material.cantidad_enviar) ==
                            Number(material.cantidad_pendiente)
                                ? 3
                                : 2;
                        let registro = {
                            id_solicitud_material_line: material.id,
                            cantidad: material.cantidad_enviar,
                            estado: estado,
                        };
                        vue_global.ajax_peticion("EnviarMaterial", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    material.estado = estado;
                                    this.registroSolicitud.estado =
                                        respuesta.estado_solicitud;
                                    material.cantidad_pendiente -= Number(
                                        material.cantidad_enviar || 0
                                    );

                                    // Reiniciar la cantidad a enviar
                                    material.cantidad_enviar =
                                        material.cantidad_pendiente;
                                    $("#txt_cantidad_enviar" + material.id).val(
                                        this.FormatearNumeroMostrar(
                                            material.cantidad_pendiente
                                        )
                                    );
                                    material.solicitudes_materiales_lines_detalles =
                                        respuesta.solicitudes_materiales_lines_detalles;
                                    if (
                                        material.estado == 3 ||
                                        materil.estado == 4
                                    ) {
                                        material.seleccionado = false;
                                    }

                                    // Buscar y actualizar también en la lista "old"
                                    const item =
                                        this.solicitudes_materiales_linesold.find(
                                            (i) => i.id == material.id
                                        );
                                    if (item) {
                                        item.estado = material.estado;
                                        item.cantidad_pendiente =
                                            material.cantidad_pendiente;
                                        item.cantidad_enviar =
                                            material.cantidad_enviar;
                                        item.solicitudes_materiales_lines_detalles =
                                            respuesta.solicitudes_materiales_lines_detalles;
                                        if (
                                            material.estado == 3 ||
                                            materil.estado == 4
                                        ) {
                                            item.seleccionado = false;
                                        }
                                    }
                                    this.verificarSeleccionGlobal();
                                    // this.ListarSolicitudesRadicado();
                                }
                            },
                        ]);
                    }
                });
        },
        VerDetalles(material) {
            this.registroDetalle = {};
            this.registroDetalle = material;
            $("#canvasDetalleMaterial").offcanvas("show");
        },
        EnviarMaterialSeleccionado() {
            const materialesSeleccionados =
                this.solicitudes_materiales_linesold.filter(
                    (material) => material.seleccionado
                );

            if (materialesSeleccionados.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No hay materiales seleccionados para enviar.",
                });
                return;
            }

            const conCantidadValida = materialesSeleccionados.every(
                (mat) =>
                    mat.cantidad_enviar > 0 &&
                    mat.cantidad_enviar <= mat.cantidad_pendiente
            );

            if (!conCantidadValida) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Verifique que todas las cantidades a enviar sean mayores a 0 y no excedan las pendientes.",
                });
                return;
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
                    text: `¿Desea enviar los materiales seleccionados?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, enviar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (!result.isConfirmed) return;

                    const registros = materialesSeleccionados.map((mat) => {
                        const estado =
                            Number(mat.cantidad_enviar) ==
                            Number(mat.cantidad_pendiente)
                                ? 3
                                : 2;
                        return {
                            id_solicitud_material_line: mat.id,
                            cantidad: mat.cantidad_enviar,
                            estado: estado,
                        };
                    });

                    vue_global.ajax_peticion(
                        "EnviarMaterialSeleccionado",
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
                                    registros.forEach((registro) => {
                                        const material =
                                            this.solicitudes_materiales_lines.find(
                                                (item) =>
                                                    item.id ==
                                                    registro.id_solicitud_material_line
                                            );
                                        const materialOld =
                                            this.solicitudes_materiales_linesold.find(
                                                (item) =>
                                                    item.id ==
                                                    registro.id_solicitud_material_line
                                            );

                                        if (material) {
                                            material.estado = registro.estado;
                                            material.cantidad_pendiente -=
                                                Number(registro.cantidad || 0);
                                            material.cantidad_enviar =
                                                material.cantidad_pendiente;
                                            $(
                                                "#txt_cantidad_enviar" +
                                                    material.id
                                            ).val(
                                                this.FormatearNumeroMostrar(
                                                    material.cantidad_pendiente
                                                )
                                            );
                                            material.seleccionado =
                                                registro.estado == 3
                                                    ? false
                                                    : true;

                                            const detalles =
                                                respuesta
                                                    .solicitudes_materiales_lines_detalles[
                                                    registro
                                                        .id_solicitud_material_line
                                                ];
                                            if (detalles) {
                                                material.solicitudes_materiales_lines_detalles =
                                                    detalles;
                                            }
                                        }

                                        if (materialOld && material) {
                                            materialOld.estado =
                                                material.estado;
                                            materialOld.cantidad_pendiente =
                                                material.cantidad_pendiente;
                                            materialOld.cantidad_enviar =
                                                material.cantidad_enviar;
                                            materialOld.seleccionado =
                                                material.seleccionado;
                                            materialOld.solicitudes_materiales_lines_detalles =
                                                material.solicitudes_materiales_lines_detalles;
                                        }
                                    });

                                    this.registroSolicitud.estado =
                                        respuesta.estado_solicitud;
                                    this.verificarSeleccionGlobal();
                                    // this.ListarSolicitudesRadicado();
                                }
                            },
                        ]
                    );
                });
        },
        verificarSeleccionGlobal() {
            const todosSeleccionados = this.solicitudes_materiales_lines.every(
                (item) =>
                    item.estado == 3 ||
                    item.estado == 4 ||
                    item.seleccionado == true
            );
            this.todo_material_seleccionado = todosSeleccionados;
        },
        MostrarFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
        },
        BuscarSolicitud() {
            let dato = $("#txt_busqueda_solicitud").val().toLowerCase();
            if (dato == "") {
                this.solicitudes_materiales = this.solicitudes_materialesold;
                return false;
            }
            if (this.solicitudes_materialesold.length == 0) {
                this.solicitudes_materialesold = this.solicitudes_materiales;
            }
            let personas = this.solicitudes_materialesold;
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
            this.solicitudes_materiales = personasFiltradas;
        },
        BuscarMaterial() {
            let dato = $("#txt_busqueda_material").val().toLowerCase();
            if (dato == "") {
                this.solicitudes_materiales_lines =
                    this.solicitudes_materiales_linesold;
                this.$nextTick(() => {
                    this.solicitudes_materiales_lines
                        .filter((material) => material.estado != 3)
                        .forEach((material) => {
                            $(`#txt_mercado_${material.id}`).val(
                                this.FormatearNumeroMostrar(
                                    material.cantidad_mercada
                                )
                            );
                        });
                    //Validar si todos tiene seleccionado igual a true
                    const todosSeleccionados =
                        this.solicitudes_materiales_lines.every(
                            (material) =>
                                material.estado == 3 ||
                                material.seleccionado == true
                        );
                    this.todo_material_seleccionado = todosSeleccionados;
                });
                return false;
            }
            if (this.solicitudes_materiales_linesold.length == 0) {
                this.solicitudes_materiales_linesold =
                    this.solicitudes_materiales_lines;
            }
            let personas = this.solicitudes_materiales_linesold;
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
            this.solicitudes_materiales_lines = personasFiltradas;
            this.$nextTick(() => {
                this.solicitudes_materiales_lines
                    .filter((material) => material.estado != 3)
                    .forEach((material) => {
                        $(`#txt_mercado_${material.id}`).val(
                            this.FormatearNumeroMostrar(
                                material.cantidad_mercada
                            )
                        );
                    });
                //Validar si todos tiene seleccionado igual a true
                const todosSeleccionados =
                    this.solicitudes_materiales_lines.every(
                        (material) =>
                            material.estado == 3 ||
                            material.seleccionado == true
                    );
                this.todo_material_seleccionado = todosSeleccionados;
            });
        },
        MostrarReporteSemanal() {
            this.mostrarComponenteSemanal = true;
            this.$nextTick(() => {
                this.$refs.compReporteSemanal.GenerarReporteSemanalOpe();
                $("#offcanvasReporteSemanal").offcanvas("show");
            });
        },
        exportarReporteSemanalOpe() {
            this.$refs.compReporteSemanal.exportarReporteSemanalOpe();
        },
        formatearNumero(numero) {
            // Redondear el número primero
            numero = Math.round(numero); // Redondeamos el número al entero más cercano
            return vue_global.FormatearNumeroMostrar(numero);
        },
        FormatearNumeroMostrar(numero) {
            // Redondear el número primero
            return vue_global.FormatearNumeroMostrar(numero);
        },
        // async GenerarPDFMateriales(encabezado, detalles) {
        //     if (!encabezado) return;

        //     // Ordenar los detalles por pendiente (mayor a menor)
        //     detalles = detalles.slice().sort((a, b) => {
        //         const pendienteA =
        //             Number(a.cantidad_solicitada || 0) -
        //             Number(a.cantidad_recibida || 0) -
        //             (Number(a.cantidad_mercadaold) || 0);
        //         const pendienteB =
        //             Number(b.cantidad_solicitada || 0) -
        //             Number(b.cantidad_recibida || 0) -
        //             (Number(b.cantidad_mercadaold) || 0);
        //         return pendienteB - pendienteA;
        //     });

        //     const ROWS_PER_PAGE = 36;
        //     const fechaHoy = new Date().toISOString().slice(0, 10);
        //     const fileName = `solicitud_materiales_${encabezado.fecha}.pdf`;
        //     const contenedorGlobal = document.createElement("div");

        //     const totalFinalHTML = `
        //         <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; border-top: 1px solid black; padding-top: 5px;">
        //             <div style="text-align: left;">
        //                 <p style="margin: 0;">Documento generado automáticamente</p>
        //             </div>
        //             <div style="text-align: right;">
        //                 <p style="margin: 0;">Skala - Sodeker SAS</p>
        //             </div>
        //         </div>
        //     `;

        //     // ------- FUNCIÓN: encabezado -------
        //     const construirEncabezado = (numPagina, totalPaginas) => `
        //         <div class="pagina">
        //             <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
        //                 <div style="text-align: left;">
        //                     <p style="margin: 0;">Solicitud Materiales: ${
        //                         encabezado.consecutivo
        //                     }</p>
        //                 </div>
        //                 <div style="text-align: center; flex-grow: 1;">
        //                     <p style="margin: 0;">Página ${numPagina} de ${totalPaginas}</p>
        //                 </div>
        //                 <div style="text-align: right;">
        //                     <p style="margin: 0;">Fecha de generación: ${fechaHoy}</p>
        //                 </div>
        //             </div>

        //             <div style="width: 100%; display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
        //                 <div style="flex: 1; display: flex; justify-content: flex-start; align-items: center; padding-top:5px">
        //                     <img src="/build/images/ventanar_logo_2.png" alt="Logo" style="width: 150px; height: auto;">
        //                 </div>
        //                 <div style="flex: 1; text-align: center; justify-content: center; padding-top:5px">
        //                     <p style="margin: 0; font-size: 12px;">${
        //                         encabezado.nombre_obra
        //                     }</p>
        //                     <p style="margin: 0; font-size: 14px; font-weight:bold;">${
        //                         encabezado.consecutivo_radicado ?? ""
        //                     }</p>
        //                 </div>
        //                 <div style="flex: 1; text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: flex-end;">
        //                     <p style="margin: 0; font-size: 9px;"> <strong>CODIGO:</strong>  </p>
        //                     <p style="margin: 0; font-size: 9px;"> <strong>VERSIÓN:</strong> </p>
        //                     <p style="margin: 0; font-size: 9px;"> <strong>FECHA:</strong>  </p>
        //                 </div>
        //             </div>

        //             <div style="width: 100%; display: flex;">
        //                 <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
        //                     <div style="padding:10px;">
        //                         <p style="margin: 0; font-size: 11px;"> <strong>FECHA</strong>
        //                             <br>${this.convertirFechaMostrar(
        //                                 encabezado.fecha
        //                             )}</p>
        //                     </div>
        //                 </div>
        //                 <div style="text-align: left; padding-left:10px; width: 50%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
        //                     <div style="padding:10px;">
        //                         <p style="margin: 0; font-size: 11px;"> <strong>SOLICITANTE</strong>
        //                             <br>${encabezado.nombre_solicitante}</p>
        //                     </div>
        //                 </div>
        //                 <div style="text-align: start; width: 50%; padding-left:10px; border: 1px solid black;">
        //                     <div style="padding:10px;">
        //                         <p style="margin: 0; font-size: 11px;"> <strong>SOLICITUD Nº</strong>
        //                             <br>${encabezado.consecutivo}</p>
        //                     </div>
        //                 </div>
        //             </div>

        //             <div style="width: 100%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
        //                 <div style="text-align: center; width: 100%;">
        //                     <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">SOLICITUD MATERIALES</p>
        //                 </div>
        //             </div>
        //         </div>
        //         <style>
        //             th { background-color: #f8f8f8; }
        //             tr:nth-child(even) { background-color: #f8f8f8; }
        //             tr:nth-child(odd) { background-color: #ffffff; }
        //             .pdf-page {
        //                 margin: 0;
        //                 padding: 0;
        //                 break-inside: avoid;
        //                 page-break-inside: avoid;
        //             }
        //         </style>
        //     `;

        //     // ------- FUNCIÓN: tabla -------
        //     const truncarTexto = (texto, maxLength = 50) =>
        //         texto
        //             ? texto.length > maxLength
        //                 ? texto.substring(0, maxLength) + "..."
        //                 : texto
        //             : "";

        //     const construirTabla = (filas) => {
        //         const filasHTML = filas
        //             .map(
        //                 (detalle) => `
        //             <tr>
        //                 <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; text-align: left; text-transform: uppercase;">
        //                     ${truncarTexto(detalle.referencia, 30)}
        //                 </td>
        //                 <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: left; text-transform: uppercase;">
        //                     ${truncarTexto(detalle.descripcion, 80)}
        //                 </td>
        //                 <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: right;">
        //                     ${
        //                         this.FormatearNumeroMostrar(
        //                             Number(detalle.cantidad_solicitada || 0) -
        //                                 Number(
        //                                     detalle.cantidad_recibida || 0
        //                                 ) -
        //                                 (Number(detalle.cantidad_mercadaold) ||
        //                                     0)
        //                         ) ?? ""
        //                     }
        //                 </td>
        //                 <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">&nbsp;</td>
        //             </tr>
        //         `
        //             )
        //             .join("");

        //         return `
        //             <table border="1" style="width: 100%; text-align: center; border-collapse: collapse;">
        //                 <thead>
        //                     <tr style=background-color: #ffffff">
        //                         <th style="width:18%;font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; text-align: left;">REFERENCIA</th>
        //                         <th style="width:57%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: left;">MATERIAL</th>
        //                         <th style="width:10%;font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">PENDIENTE</th>
        //                         <th style="width:10%;font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;"></th>
        //                     </tr>
        //                 </thead>
        //                 <tbody>${filasHTML}</tbody>
        //             </table>
        //         `;
        //     };

        //     // ------- Dividir detalles -------
        //     const chunks = [];
        //     for (let i = 0; i < detalles.length; i += ROWS_PER_PAGE) {
        //         chunks.push(detalles.slice(i, i + ROWS_PER_PAGE));
        //     }
        //     if (chunks.length === 0) chunks.push([]);
        //     const totalPaginas = chunks.length;

        //     // ------- Construir todas las páginas -------
        //     const paginasHTML = chunks
        //         .map((bloque, idx) => {
        //             const numeroPagina = idx + 1;
        //             const esUltima = numeroPagina === totalPaginas;
        //             return `
        //             <section class="pdf-page">
        //                 ${construirEncabezado(numeroPagina, totalPaginas)}
        //                 ${construirTabla(bloque)}
        //                 ${totalFinalHTML}
        //             </section>
        //             ${
        //                 esUltima
        //                     ? ""
        //                     : '<div class="html2pdf__page-break"></div>'
        //             }
        //         `;
        //         })
        //         .join("");

        //     // ------- Contenedor unificado (clave) -------
        //     const contenedor = document.createElement("div");
        //     contenedor.style.width = "195mm";
        //     contenedor.style.margin = "0 auto";
        //     contenedor.style.boxSizing = "border-box";
        //     contenedor.innerHTML = paginasHTML;

        //     // ------- Exportar PDF -------
        //     const opt = {
        //         margin: [5, 8, 5, 8],
        //         image: { type: "jpeg", quality: 0.98 },
        //         html2canvas: { scale: 1.8, scrollY: 0, useCORS: true },
        //         jsPDF: {
        //             unit: "mm",
        //             format: "letter",
        //             orientation: "portrait",
        //         },
        //         pagebreak: { mode: ["css", "legacy"] },
        //     };

        //     await html2pdf()
        //         .set(opt)
        //         .from(contenedor)
        //         .toPdf()
        //         .get("pdf")
        //         .then((pdf) => pdf.save(fileName));
        // },
        async GenerarPDFMateriales(encabezado, detalles) {
            if (!encabezado) return;

            // --- Configuración inicial ---
            const ROWS_PER_PAGE = 36;
            const fechaHoy = new Date().toISOString().slice(0, 10);
            const fechaFijaCabecera = "15-10-2025";
            const contenedorGlobal = document.createElement("div");
            const fileName = `solicitud_material_${encabezado.consecutivo}.pdf`;

            // Ordenar los detalles por pendiente (mayor a menor)
            detalles = detalles.slice().sort((a, b) => {
                const pendienteA =
                    (Number(a.cantidad_solicitada) || 0) -
                    (Number(a.cantidad_recibida) || 0) -
                    (Number(a.cantidad_mercadaold) || 0);
                const pendienteB =
                    (Number(b.cantidad_solicitada) || 0) -
                    (Number(b.cantidad_recibida) || 0) -
                    (Number(b.cantidad_mercadaold) || 0);
                return pendienteB - pendienteA;
            });

            // --- Pie de página ---
            const totalFinalHTML = `
        <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 15px; border-top: 1px solid black; padding-top: 3px;">
            <div style="text-align: left;">Documento generado automáticamente</div>
            <div style="text-align: right;">Skala - Sodeker SAS</div>
        </div>
    `;

            // --- Función Encabezado (idéntica a la de múltiples) ---
            const construirEncabezado = (numPagina, totalPaginas) => `
        <div class="pagina">
            <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                <div style="text-align: left;">
                    <p style="margin: 0;">Solicitud Materiales: ${
                        encabezado.consecutivo
                    }</p>
                </div>
                <div style="text-align: center; flex-grow: 1;">
                    <p style="margin: 0;">Página ${numPagina} de ${totalPaginas}</p>
                </div>
                <div style="text-align: right;">
                    <p style="margin: 0;">Fecha de generación: ${fechaHoy}</p>
                </div>
            </div>

            <div style="width: 100%; display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                <div style="width: 25%; display: flex; align-items: center; justify-content: center; border-right: 1px solid black;">
                    <img src="/build/images/ventanar_logo_2.png" style="width: 130px; height: auto;">
                </div>

                <div style="width: 50%; display: flex; align-items: center; justify-content: center; text-align: center; border-right: 1px solid black;">
                    <p style="margin: 0; font-size: 13px; font-weight: bold;">SALIDA DE ALMACÉN A PRODUCCIÓN</p>
                </div>

                <div style="width: 25%; padding: 5px 4px; text-align: right; display: flex; flex-direction: column; justify-content: end;">
                    <p style="margin: 0; font-size: 9px;"><strong>CÓDIGO:</strong> &nbsp;&nbsp;&nbsp;F-CMP-020</p>
                    <p style="margin: 0; font-size: 9px;"><strong>VERSIÓN:</strong> &nbsp;&nbsp;03</p>
                    <p style="margin: 0; font-size: 9px;"><strong>FECHA:</strong> &nbsp;&nbsp;&nbsp;&nbsp;${fechaFijaCabecera}</p>
                </div>
            </div>

            <div style="width: 100%; display: flex;">
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>SOLICITUD</strong><br>${
                            encabezado.consecutivo ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>FECHA</strong><br>${
                            encabezado.fecha ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>RADICADO</strong><br>${
                            encabezado.consecutivo_radicado ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>OBRA</strong><br>${
                            encabezado.nombre_obra ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>SOLICITANTE</strong><br>${
                            encabezado.nombre_solicitante ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: start; width: 16.66%; padding-left:4px; border: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>SISTEMA</strong><br>${
                            encabezado.sistemas_produccion ?? "SIN DEFINIR"
                        }</p>
                    </div>
                </div>
            </div>

            <div style="width: 100%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                <div style="text-align: center; width: 100%;">
                    <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">SOLICITUD MATERIALES</p>
                </div>
            </div>
        </div>
        <style>
            th { background-color: #f8f8f8; }
            tr:nth-child(odd) { background-color: #ffffff; }
            tr:nth-child(even) { background-color: #f8f8f8; }
            .pdf-page {
                margin: 0;
                padding: 0;
                break-inside: avoid;
                page-break-inside: avoid;
            }
        </style>
    `;

            // --- Función Tabla (idéntica a la de múltiples) ---
            const construirTabla = (filas) => {
                const truncarTexto = (texto, maxLength = 50) => {
                    if (!texto) return "";
                    texto = texto.toString().trim().toUpperCase();
                    return texto.length > maxLength
                        ? texto.substring(0, maxLength) + "..."
                        : texto;
                };
                const filasHTML = filas
                    .map((d, index) => {
                        const pendiente =
                            (Number(d.cantidad_solicitada) || 0) -
                            (Number(d.cantidad_recibida) || 0) -
                            (Number(d.cantidad_mercadaold) || 0);
                        return `
                <tr>
                    <td style="font-size: 9px; border-left: 1px solid black; border-bottom: 1px solid black; black; padding: 1px; text-align: center;">
                        ${index + 1}
                    </td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; text-align: left;">${truncarTexto(
                        d.referencia,
                        16
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: left;">${truncarTexto(
                        d.descripcion,
                        36
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; text-align: center;">${
                        d.codigo_sap ?? ""
                    }</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; text-align: right; ">${this.FormatearNumeroMostrar(
                        d.cantidad_solicitada ?? 0
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; text-align: right;">${this.FormatearNumeroMostrar(
                        d.cantidad_recibida ?? 0
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; text-align: right;">${this.FormatearNumeroMostrar(
                        pendiente
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;">&nbsp;</td>
                </tr>
            `;
                    })
                    .join("");

                return `
            <table border="1" style="width: 100%; text-align: center;">
                <thead>
                    <tr style="background-color: #ffffff">
                        <th style="width:3%; font-size: 9px; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; text-align: left;">&nbsp;</th>
                        <th style="width:14%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; text-align: left;">REFERENCIA</th>
                        <th style="width:31%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: left;">MATERIAL</th>
                        <th style="width:12%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: center;">CÓDIGO SAP</th>
                        <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">SOLICITADO</th>
                        <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">ENTREGADO</th>
                        <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">PENDIENTE</th>
                        <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">OBSERVACIONES</th>
                    </tr>
                </thead>
                <tbody>${filasHTML}</tbody>
            </table>
        `;
            };

            // --- Dividir en páginas ---
            const chunks = [];
            for (let i = 0; i < detalles.length; i += ROWS_PER_PAGE) {
                chunks.push(detalles.slice(i, i + ROWS_PER_PAGE));
            }
            if (chunks.length === 0) chunks.push([]);
            const totalPaginas = chunks.length;

            // --- Construir HTML final ---
            const paginasHTML = chunks
                .map((bloque, idx) => {
                    const numeroPagina = idx + 1;
                    return `
            <section class="pdf-page">
                ${construirEncabezado(numeroPagina, totalPaginas)}
                ${construirTabla(bloque)}
                ${totalFinalHTML}
            </section>
            ${
                numeroPagina !== totalPaginas
                    ? '<div class="html2pdf__page-break"></div>'
                    : ""
            }
        `;
                })
                .join("");

            const contenedor = document.createElement("div");
            contenedor.style.width = "195mm";
            contenedor.style.margin = "0 auto";
            contenedor.style.boxSizing = "border-box";
            contenedor.innerHTML = paginasHTML;

            // --- Configuración PDF ---
            const opt = {
                margin: [5, 8, 5, 8],
                image: { type: "jpeg", quality: 0.98 },
                html2canvas: { scale: 1.8, scrollY: 0, useCORS: true },
                jsPDF: {
                    unit: "mm",
                    format: "letter",
                    orientation: "portrait",
                },
                pagebreak: { mode: ["css", "legacy"] },
            };

            await html2pdf()
                .set(opt)
                .from(contenedor)
                .toPdf()
                .get("pdf")
                .then((pdf) => pdf.save(fileName));
        },
        async GenerarPDFMateriales2(encabezado, detalles) {
            if (!encabezado) return;

            // --- Configuración inicial ---
            const ROWS_PER_PAGE = 36;
            const fechaHoy = new Date().toISOString().slice(0, 10);
            const fechaFijaCabecera = "15-10-2025";
            const contenedorGlobal = document.createElement("div");
            const fileName = `solicitud_material_${encabezado.consecutivo}.pdf`;

            // Ordenar los detalles por pendiente (mayor a menor)
            detalles = detalles.slice().sort((a, b) => {
                const pendienteA =
                    (Number(a.cantidad_solicitada) || 0) -
                    (Number(a.cantidad_recibida) || 0) -
                    (Number(a.cantidad_mercadaold) || 0);
                const pendienteB =
                    (Number(b.cantidad_solicitada) || 0) -
                    (Number(b.cantidad_recibida) || 0) -
                    (Number(b.cantidad_mercadaold) || 0);
                return pendienteB - pendienteA;
            });

            // --- Pie de página ---
            const totalFinalHTML = `
        <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 15px; border-top: 1px solid black; padding-top: 3px;">
            <div style="text-align: left;">Documento generado automáticamente</div>
            <div style="text-align: right;">Skala - Sodeker SAS</div>
        </div>
    `;

            // --- Función Encabezado (idéntica a la de múltiples) ---
            const construirEncabezado = (numPagina, totalPaginas) => `
        <div class="pagina">
            <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                <div style="text-align: left;">
                    <p style="margin: 0;">Solicitud Materiales: ${
                        encabezado.consecutivo
                    }</p>
                </div>
                <div style="text-align: center; flex-grow: 1;">
                    <p style="margin: 0;">Página ${numPagina} de ${totalPaginas}</p>
                </div>
                <div style="text-align: right;">
                    <p style="margin: 0;">Fecha de generación: ${fechaHoy}</p>
                </div>
            </div>

            <div style="width: 100%; display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                <div style="width: 25%; display: flex; align-items: center; justify-content: center; border-right: 1px solid black;">
                    <img src="/build/images/ventanar_logo_2.png" style="width: 130px; height: auto;">
                </div>

                <div style="width: 50%; display: flex; align-items: center; justify-content: center; text-align: center; border-right: 1px solid black;">
                    <p style="margin: 0; font-size: 13px; font-weight: bold;">SALIDA DE ALMACÉN A PRODUCCIÓN</p>
                </div>

                <div style="width: 25%; padding: 5px 4px; text-align: right; display: flex; flex-direction: column; justify-content: end;">
                    <p style="margin: 0; font-size: 9px;"><strong>CÓDIGO:</strong> &nbsp;&nbsp;&nbsp;F-CMP-020</p>
                    <p style="margin: 0; font-size: 9px;"><strong>VERSIÓN:</strong> &nbsp;&nbsp;03</p>
                    <p style="margin: 0; font-size: 9px;"><strong>FECHA:</strong> &nbsp;&nbsp;&nbsp;&nbsp;${fechaFijaCabecera}</p>
                </div>
            </div>

            <div style="width: 100%; display: flex;">
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>SOLICITUD</strong><br>${
                            encabezado.consecutivo ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>FECHA</strong><br>${
                            encabezado.fecha ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>RADICADO</strong><br>${
                            encabezado.consecutivo_radicado ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>OBRA</strong><br>${
                            encabezado.nombre_obra ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>SOLICITANTE</strong><br>${
                            encabezado.nombre_solicitante ?? ""
                        }</p>
                    </div>
                </div>
                <div style="text-align: start; width: 16.66%; padding-left:4px; border: 1px solid black;">
                    <div style="padding:4px;">
                        <p style="margin: 0; font-size: 11px;"><strong>SISTEMA</strong><br>${
                            encabezado.sistemas_produccion ?? "SIN DEFINIR"
                        }</p>
                    </div>
                </div>
            </div>

            <div style="width: 100%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                <div style="text-align: center; width: 100%;">
                    <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">SOLICITUD MATERIALES</p>
                </div>
            </div>
        </div>
        <style>
            th { background-color: #f8f8f8; }
            tr:nth-child(odd) { background-color: #ffffff; }
            tr:nth-child(even) { background-color: #f8f8f8; }
            .pdf-page {
                margin: 0;
                padding: 0;
                break-inside: avoid;
                page-break-inside: avoid;
            }
        </style>
    `;

            // --- Función Tabla (idéntica a la de múltiples) ---
            const construirTabla = (filas) => {
                const truncarTexto = (texto, maxLength = 50) => {
                    if (!texto) return "";
                    texto = texto.toString().trim().toUpperCase();
                    return texto.length > maxLength
                        ? texto.substring(0, maxLength) + "..."
                        : texto;
                };
                const filasHTML = filas
                    .map((d, index) => {
                        const pendiente =
                            (Number(d.cantidad_solicitada) || 0) -
                            (Number(d.cantidad_recibida) || 0) -
                            (Number(d.cantidad_mercadaold) || 0);
                        return `
                <tr>
                    <td style="font-size: 9px; border-left: 1px solid black; border-bottom: 1px solid black; black; padding: 1px; text-align: center;">
                        ${index + 1}
                    </td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; text-align: left;">${d.referencia}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: left;">${d.descripcion}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; text-align: center;">${
                        d.codigo_sap ?? ""
                    }</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; text-align: right; ">${this.FormatearNumeroMostrar(
                        d.cantidad_solicitada ?? 0
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; text-align: right;">${this.FormatearNumeroMostrar(
                        d.cantidad_recibida ?? 0
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;  padding: 3px; text-align: right;">${this.FormatearNumeroMostrar(
                        pendiente
                    )}</td>
                    <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black;">&nbsp;</td>
                </tr>
            `;
                    })
                    .join("");

                return `
            <table border="1" style="width: 100%; text-align: center;">
                <thead>
                    <tr style="background-color: #ffffff">
                        <th style="width:3%; font-size: 9px; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; text-align: left;">&nbsp;</th>
                        <th style="width:14%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; text-align: left;">REFERENCIA</th>
                        <th style="width:45%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: left;">MATERIAL</th>
                        <th style="width:7%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: center;">CÓDIGO SAP</th>
                        <th style="width:7%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">SOLICITADO</th>
                        <th style="width:7%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">ENTREGADO</th>
                        <th style="width:7%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">PENDIENTE</th>
                        <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">OBSERVACIONES</th>
                    </tr>
                </thead>
                <tbody>${filasHTML}</tbody>
            </table>
        `;
            };

            // --- Dividir en páginas ---
            const chunks = [];
            for (let i = 0; i < detalles.length; i += ROWS_PER_PAGE) {
                chunks.push(detalles.slice(i, i + ROWS_PER_PAGE));
            }
            if (chunks.length === 0) chunks.push([]);
            const totalPaginas = chunks.length;

            // --- Construir HTML final ---
            const paginasHTML = chunks
                .map((bloque, idx) => {
                    const numeroPagina = idx + 1;
                    return `
            <section class="pdf-page">
                ${construirEncabezado(numeroPagina, totalPaginas)}
                ${construirTabla(bloque)}
                ${totalFinalHTML}
            </section>
            ${
                numeroPagina !== totalPaginas
                    ? '<div class="html2pdf__page-break"></div>'
                    : ""
            }
        `;
                })
                .join("");

            const contenedor = document.createElement("div");
            contenedor.style.width = "270mm";
            contenedor.style.margin = "0 auto";
            contenedor.style.boxSizing = "border-box";
            contenedor.innerHTML = paginasHTML;

            // --- Configuración PDF ---
            const opt = {
                margin: [5, 0, 5, 5],
                image: { type: "jpeg", quality: 0.98 },
                html2canvas: { scale: 2, scrollY: 0, useCORS: true },
                // jsPDF: {
                //     unit: "mm",
                //     format: "letter",
                //     orientation: "landscape",
                // },
                jsPDF: {
                    unit: "mm",
                    format: "a4",
                    orientation: "landscape",
                },
                pagebreak: { mode: ["css", "legacy"] },
            };

            await html2pdf()
                .set(opt)
                .from(contenedor)
                .toPdf()
                .get("pdf")
                .then((pdf) => pdf.save(fileName));
        },
        async ExportSolicitudMaterialesExcel(
            encabezado,
            detalles,
            logoUrl = "/build/images/ventanar_logo_2.png"
        ) {
            if (!encabezado) return;

            const wb = new ExcelJS.Workbook();
            wb.creator = "Skala - Sodeker SAS";
            wb.created = new Date();

            const ws = wb.addWorksheet("Solicitud Materiales", {
                pageSetup: {
                    paperSize: 9,
                    orientation: "landscape",
                    fitToPage: true,
                    fitToWidth: 1,
                    fitToHeight: 0,
                    margins: {
                        left: 0.3,
                        right: 0.3,
                        top: 0.5,
                        bottom: 0.5,
                        header: 0.2,
                        footer: 0.2,
                    },
                    printGridlines: false,
                },
                views: [{ state: "frozen", ySplit: 7, showGridLines: true }],
                properties: { defaultRowHeight: 18 },
                protection: { password: "sodeker2025", spinCount: 100000 },
            });

            const fechaGeneracion = new Date().toISOString().split("T")[0];
            const fechaFijaCabecera = "15/10/2025";

            // Ordenar detalles por pendiente
            detalles = detalles.slice().sort((a, b) => {
                const pendienteA =
                    (Number(a.cantidad_solicitada) || 0) -
                    (Number(a.cantidad_recibida) || 0) -
                    (Number(a.cantidad_mercadaold) || 0);
                const pendienteB =
                    (Number(b.cantidad_solicitada) || 0) -
                    (Number(b.cantidad_recibida) || 0) -
                    (Number(b.cantidad_mercadaold) || 0);
                return pendienteB - pendienteA;
            });

            // ----- COLUMNAS -----
            ws.columns = [
                { header: "", key: "A", width: 5 },
                { header: "", key: "B", width: 20 },
                { header: "", key: "C", width: 15 },
                { header: "", key: "D", width: 22 },
                { header: "", key: "E", width: 22 },
                { header: "", key: "F", width: 22 },
                { header: "", key: "G", width: 22 },
                { header: "", key: "H", width: 22 },
                { header: "", key: "I", width: 22 },
                { header: "", key: "J", width: 22 },
                { header: "", key: "K", width: 22 },
            ];

            // ----- FILA 1 -----
            ws.mergeCells("B1:C1");
            ws.getCell("B1").value = `Solicitud Materiales: ${
                encabezado?.consecutivo ?? ""
            }`;
            ws.getCell("B1").alignment = {
                vertical: "middle",
                horizontal: "left",
            };

            ws.mergeCells("J1:K1");
            ws.getCell("J1").value = `Fecha de generación: ${fechaGeneracion}`;
            ws.getCell("J1").alignment = {
                vertical: "middle",
                horizontal: "right",
            };

            // ----- BLOQUE LOGO -----
            ws.mergeCells("B2:C4");
            ws.getCell("B2").alignment = {
                vertical: "middle",
                horizontal: "center",
            };
            try {
                const base64 = await fetchAsBase64(logoUrl);
                const imgId = wb.addImage({ base64, extension: "png" });
                ws.addImage(imgId, "B2:C4");
            } catch (_) {}
            box(ws, "B2:C4");

            // ----- TÍTULO PRINCIPAL -----
            ws.mergeCells("D2:I4");
            ws.getCell("D2").value = "SALIDA DE ALMACEN A PRODUCCION";
            ws.getCell("D2").alignment = {
                vertical: "middle",
                horizontal: "center",
                wrapText: true,
            };
            ws.getCell("D2").font = { bold: true, size: 14 };
            box(ws, "D2:I4");

            // ----- CÓDIGO / VERSIÓN / FECHA -----
            ws.mergeCells("J2:K4");
            ws.getCell("J2").value = {
                richText: [
                    { text: "CÓDIGO:  ", font: { bold: true } },
                    { text: "F-CMP-020\n" },
                    { text: "VERSIÓN: ", font: { bold: true } },
                    { text: "03\n" },
                    { text: "FECHA:   ", font: { bold: true } },
                    { text: fechaFijaCabecera },
                ],
            };
            ws.getCell("J2").alignment = {
                vertical: "middle",
                horizontal: "left",
                indent: 26,
                wrapText: true,
            };
            ws.getCell("J2").font = { size: 9, name: "Calibri" };
            box(ws, "J2:K4");

            // ----- FILA 5 -----
            ws.mergeCells("B5:C5");
            ws.mergeCells("D5:F5");
            ws.mergeCells("G5:I5");
            ws.mergeCells("J5:K5");

            setRich(
                ws.getCell("B5"),
                "SOLICITUD Nº",
                encabezado?.consecutivo ?? ""
            );
            setRich(ws.getCell("C5"), "FECHA", encabezado?.fecha ?? "");
            setRich(
                ws.getCell("D5"),
                "RADICADO",
                encabezado?.consecutivo_radicado ?? ""
            );
            setRich(ws.getCell("G5"), "OBRA", encabezado?.nombre_obra ?? "");
            setRich(
                ws.getCell("J5"),
                "SOLICITANTE",
                encabezado?.nombre_solicitante ?? ""
            );

            ["C5", "D5", "E5", "F5", "G5", "H5", "I5"].forEach((addr) => {
                ws.getCell(addr).border = {
                    right: { style: "thin" },
                };
            });

            // Centrar RADICADO y OBRA
            ws.getCell("D5").alignment = {
                vertical: "middle",
                horizontal: "center",
                wrapText: true,
            };
            ws.getCell("G5").alignment = {
                vertical: "middle",
                horizontal: "center",
                wrapText: true,
            };

            ws.getRow(5).height = 26;
            box(ws, "B5:K5");

            // ----- FILA 6 -----
            ws.mergeCells("B6:K6");
            ws.getCell("B6").value = "SOLICITUD DE MATERIALES";
            ws.getCell("B6").font = { bold: true };
            ws.getCell("B6").alignment = {
                vertical: "middle",
                horizontal: "center",
            };
            ws.getRow(6).height = 22;
            box(ws, "B6:K6");

            // ----- FILA 7 (ENCABEZADO TABLA) -----
            ws.getCell("B7").value = "REFERENCIA";
            ws.mergeCells("C7:F7");
            ws.getCell("C7").value = "MATERIAL";
            ws.getCell("G7").value = "CÓDIGO SAP";
            ws.getCell("H7").value = "SOLICITADO";
            ws.getCell("I7").value = "ENTREGADO";
            ws.getCell("J7").value = "PENDIENTE";
            ws.getCell("K7").value = "OBSERVACIONES";

            [
                "B7",
                "C7",
                "D7",
                "E7",
                "F7",
                "G7",
                "H7",
                "I7",
                "J7",
                "K7",
            ].forEach((addr) => {
                const c = ws.getCell(addr);
                c.font = { bold: true };
                c.alignment = {
                    vertical: "middle",
                    horizontal: "center",
                    wrapText: true,
                };
                c.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFF2F2F2" },
                };
            });
            ws.getRow(7).height = 20;
            box(ws, "B7:K7");

            // ----- DETALLES -----
            let r = 8;
            detalles.forEach((d, i) => {
                ws.getCell(`B${r}`).value = (d?.referencia ?? "")
                    .toString()
                    .toUpperCase();
                ws.mergeCells(`C${r}:F${r}`);
                ws.getCell(`C${r}`).value = (d?.descripcion ?? "")
                    .toString()
                    .toUpperCase();
                ws.getCell(`G${r}`).value = d?.codigo_sap ?? "";
                ws.getCell(`H${r}`).value =
                    toNumber(d?.cantidad_solicitada) || 0;
                ws.getCell(`I${r}`).value =
                    toNumber(d?.cantidad_recibida) || 0;
                const pendiente =
                    (toNumber(d?.cantidad_solicitada) || 0) -
                    (toNumber(d?.cantidad_recibida) || 0) -
                    (toNumber(d?.cantidad_mercadaold) || 0);
                ws.getCell(`J${r}`).value = pendiente;
                ws.getCell(`K${r}`).value = d?.observacion ?? "";

                ["B", "C", "G", "K"].forEach(
                    (col) =>
                        (ws.getCell(`${col}${r}`).alignment = {
                            vertical: "middle",
                            horizontal: "left",
                            wrapText: true,
                        })
                );
                ["H", "I", "J"].forEach(
                    (col) =>
                        (ws.getCell(`${col}${r}`).alignment = {
                            vertical: "middle",
                            horizontal: "right",
                        })
                );

                if (i % 2 === 1)
                    ["B", "C", "D", "E", "F", "G", "H", "I", "J", "K"].forEach(
                        (col) => {
                            ws.getCell(`${col}${r}`).fill = {
                                type: "pattern",
                                pattern: "solid",
                                fgColor: { argb: "FFF8F8F8" },
                            };
                        }
                    );

                box(ws, `B${r}:K${r}`);
                r++;
            });

            // ----- DESCARGA -----
            const buffer = await wb.xlsx.writeBuffer();
            const blob = new Blob([buffer], {
                type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            a.download = `solicitud_material_${encabezado.consecutivo}.xlsx`;
            document.body.appendChild(a);
            a.click();
            URL.revokeObjectURL(url);
            document.body.removeChild(a);

            // ===== Helpers =====
            function box(sheet, range) {
                const [s, e] = range.split(":");
                const start = sheet.getCell(s),
                    end = sheet.getCell(e || s);
                for (let rr = start.row; rr <= end.row; rr++) {
                    for (let cc = start.col; cc <= end.col; cc++) {
                        const cell = sheet.getCell(rr, cc);
                        const isTop = rr === start.row,
                            isBottom = rr === end.row,
                            isLeft = cc === start.col,
                            isRight = cc === end.col;
                        cell.border = {
                            top: isTop
                                ? { style: "thin" }
                                : cell.border?.top || undefined,
                            bottom: isBottom
                                ? { style: "thin" }
                                : cell.border?.bottom || undefined,
                            left: isLeft
                                ? { style: "thin" }
                                : cell.border?.left || undefined,
                            right: isRight
                                ? { style: "thin" }
                                : cell.border?.right || undefined,
                        };
                    }
                }
            }

            function setRich(cell, label, value) {
                cell.value = {
                    richText: [
                        { text: `${label}\n`, font: { bold: true } },
                        { text: `${value ?? ""}` },
                    ],
                };
                cell.alignment = {
                    vertical: "middle",
                    horizontal: "left",
                    wrapText: true,
                };
            }

            async function fetchAsBase64(url) {
                const res = await fetch(url, { mode: "cors" });
                const blob = await res.blob();
                return await new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onloadend = () =>
                        resolve(reader.result.split(",")[1]);
                    reader.onerror = reject;
                    reader.readAsDataURL(blob);
                });
            }

            function toNumber(v) {
                if (typeof v === "number") return v;
                if (typeof v === "string") {
                    const n = Number(v);
                    return isNaN(n) ? 0 : n;
                }
                return v == null ? 0 : Number(v);
            }
        },

        MercarMaterialTotal(material) {
            // Mostrar una alerta de confirmación antes de mercar el material pendiente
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
                    text: "¿Está seguro que desea mercar este material?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, mercar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Recorre los detalles del material y asigna a 'mercado' el valor de 'solicitado'
                        // Se asegura que los valores sean numéricos para evitar errores de operaciones
                        const solicitado = Number(material.solicitado) || 0;
                        const entregado = Number(material.entregado) || 0;
                        material.mercado = solicitado - entregado;
                        if (Array.isArray(material.detalles)) {
                            material.detalles.forEach((detalle) => {
                                const solicitadoDetalle =
                                    Number(detalle.solicitado) || 0;
                                const entregadoDetalle =
                                    Number(detalle.entregado) || 0;
                                detalle.mercado =
                                    solicitadoDetalle - entregadoDetalle;
                            });
                        }
                        Swal.fire({
                            icon: "success",
                            title: "¡Alerta!",
                            text: "El material pendiente ha sido mercado correctamente.",
                            timer: 1500,
                        });
                    }
                });
        },
        AjustarMaterialMercado(material) {
            material.ajustar = true;
            // Recorre cada detalle del material y asigna el valor de detalle.mercado al input correspondiente
            this.$nextTick(() => {
                if (Array.isArray(material.detalles)) {
                    console.log("entro");
                    material.detalles.forEach((detalle) => {
                        const inputId = `#txt_mercado_${detalle.id}_${material.id}`;
                        console.log(detalle.mercado);
                        $(inputId).val(
                            this.FormatearNumeroMostrar(detalle.mercado)
                        );
                    });
                }
            });
        },
        ListarMaterialesSolicitados() {
            // let solicitudes_materiales_lines = [
            //     {
            //         id: 1,
            //         descripcion:
            //             "COR_348514 CALZO INTERIOR DE PRESION PARA VIDRIO 8+8 MARCA CORTIZO SAP 0400950001575",
            //         referencia: "COR_348514",
            //         solicitado: "50",
            //         mercado: "",
            //         entregado: "",
            //         ajustar: false,
            //         detalles: [
            //             {
            //                 id: 1,
            //                 consecutivo: "001",
            //                 orden_produccion: "2012000005",
            //                 nombre_solicitante: "Adriano Anaya",
            //                 solicitado: "10",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //             {
            //                 id: 2,
            //                 consecutivo: "002",
            //                 orden_produccion: "2012000006",
            //                 nombre_solicitante: "Misael Valbuena",
            //                 solicitado: "5",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //             {
            //                 id: 3,
            //                 consecutivo: "003",
            //                 orden_produccion: "2012000006",
            //                 nombre_solicitante: "Edinson Carreño",
            //                 solicitado: "35",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //         ],
            //     },
            //     {
            //         id: 2,
            //         descripcion:
            //             "Cierre automatico color negro SAP 0400950001604",
            //         referencia: "FEC37S",
            //         solicitado: "150",
            //         mercado: "",
            //         entregado: "",
            //         ajustar: false,
            //         detalles: [
            //             {
            //                 id: 1,
            //                 consecutivo: "001",
            //                 orden_produccion: "2012000005",
            //                 nombre_solicitante: "Adriano Anaya",
            //                 solicitado: "60",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //             {
            //                 id: 2,
            //                 consecutivo: "002",
            //                 orden_produccion: "2012000006",
            //                 nombre_solicitante: "Misael Valbuena",
            //                 solicitado: "50",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //             {
            //                 id: 3,
            //                 consecutivo: "003",
            //                 orden_produccion: "2012000006",
            //                 nombre_solicitante: "Edinson Carreño",
            //                 solicitado: "40",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //         ],
            //     },
            //     {
            //         id: 3,
            //         descripcion:
            //             "Calzos en plastico para vidrio (2 mm) SAP 0400200000107",
            //         referencia: "CV_6082",
            //         solicitado: "70",
            //         mercado: "",
            //         entregado: "",
            //         ajustar: false,
            //         detalles: [
            //             {
            //                 id: 1,
            //                 consecutivo: "001",
            //                 orden_produccion: "2012000005",
            //                 nombre_solicitante: "Adriano Anaya",
            //                 solicitado: "12",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //             {
            //                 id: 2,
            //                 consecutivo: "002",
            //                 orden_produccion: "2012000006",
            //                 nombre_solicitante: "Adriano Anaya",
            //                 solicitado: "32",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //             {
            //                 id: 3,
            //                 consecutivo: "003",
            //                 orden_produccion: "2012000006",
            //                 nombre_solicitante: "Edinson Carreño",
            //                 solicitado: "36",
            //                 mercado: "",
            //                 entregado: "",
            //             },
            //         ],
            //     },
            // ];
            // this.solicitudes_materiales_lines = solicitudes_materiales_lines;
        },
        GuardarAjusteMaterial(material) {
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
                    text: "¿Desea ajustar la cantidad de mercado para este material?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, ajustar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        if (Array.isArray(material.detalles)) {
                            let totalMercado = 0;
                            material.detalles.forEach((detalle) => {
                                const inputId = `#txt_mercado_${detalle.id}_${material.id}`;
                                const mercado = Number($(inputId).val()) || 0;
                                detalle.mercado = mercado;
                                totalMercado += mercado;
                            });
                            material.mercado = totalMercado;
                        }
                        material.ajustar = false;
                        Swal.fire({
                            icon: "success",
                            title: "¡Éxito!",
                            text: "El ajuste de mercado se realizó correctamente.",
                            timer: 1500,
                        });
                    }
                });
        },
        GuardarMercado(material) {
            if (
                material.estado == 1 &&
                (material.cantidad_mercada == "" ||
                    material.cantidad_mercada == undefined ||
                    material.cantidad_mercada == 0)
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "La cantidad a mercar no puede ser vacía o cero.",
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
                    title: "¿Está seguro?",
                    text: `¿Desea guardar lo mercado para el material ${material.referencia}?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            idSolicitud: this.registroSolicitud.id,
                            idMaterial: material.id,
                            cantidadMercada: material.cantidad_mercada,
                        };
                        vue_global.ajax_peticion(
                            "GuardarMaterialMercado",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 2000,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarSolicitudesMateriales();
                                        material.estado = 2;
                                        material.cantidad_mercadaold =
                                            material.cantidad_mercada;
                                        //Buscar el old y modificarlo tambien
                                        const old =
                                            this.solicitudes_materiales_linesold.find(
                                                (x) => x.id == material.id
                                            );
                                        if (old) {
                                            old.estado = 2;
                                            old.cantidad_mercada =
                                                material.cantidad_mercada;
                                            old.cantidad_mercadaold =
                                                material.cantidad_mercada;
                                        }
                                        //Recorrer respuesta.destinatariosSMS y por cada uno envie un mensaje
                                        const destinatariosSMS =
                                        respuesta.destinatariosSMS;
                                        const nombreCreador = respuesta.nombreCreador;
                                        const mensaje = `Skala, Se ha gestionado material para la solicitud ${this.registroSolicitud.consecutivo} creada por ${nombreCreador}. Por favor, verifique.`;
                                        if (
                                            destinatariosSMS &&
                                            destinatariosSMS.length > 0 &&
                                            (respuesta.is_recibido == 1 ||
                                                this.registroSolicitud.estado ==
                                                    1)
                                        ) {
                                            destinatariosSMS.forEach(
                                                (telefono) => {
                                                    this.sendSms(
                                                        telefono,
                                                        mensaje
                                                    );
                                                    console.log(telefono);
                                                }
                                            );
                                        }
                                        this.registroSolicitud.estado = 2; // Actualizar estado de la solicitud a Parcialmente Mercado
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        //Funcion de enviar sendSms(telefono, mensaje)
        sendSms(telefono, sms) {
            vue_global.ajax_peticion("sendSms", { telefono, sms }, [
                (respuesta) => {},
            ]);
        },
        MercarMaterialSeleccionado() {
            // tomar los seleccionados y luego recorrerlos y tomar la cantidad con el id y retornar uuna alerta si es 0 o vacio
            let materialesAMercar = this.solicitudes_materiales_linesold.filter(
                (m) =>
                    m.seleccionado &&
                    (m.cantidad_mercada != m.cantidad_mercadaold ||
                        m.estado == 1)
            );
            if (materialesAMercar.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No hay materiales seleccionados para mercar.",
                });
                return false;
            }
            for (let m of materialesAMercar) {
                console.log(m.cantidad_mercada);
                if (
                    m.cantidad_mercada == "" ||
                    m.cantidad_mercada == undefined ||
                    m.cantidad_mercada == 0
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `El material ${m.referencia} no tiene cantidad a mercar.`,
                    });
                    return false;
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
                    text: `¿Está seguro que desea mercar los materiales seleccionados?`,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, mercar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            idSolicitud: this.registroSolicitud.id,
                            materiales: materialesAMercar.map((m) => ({
                                idMaterial: m.id,
                                cantidadMercada: Number(m.cantidad_mercada),
                            })),
                        };
                        vue_global.ajax_peticion(
                            "MercarMaterialesSeleccionados",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 2000,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarSolicitudesMateriales();
                                        // Actualizar estado y selección en ambas listas (lines y linesold)
                                        // Actualizar estado y cantidad_mercadaold en ambas listas (lines y linesold) solo una vez por material seleccionado
                                        this.solicitudes_materiales_linesold.forEach(
                                            (m) => {
                                                if (m.seleccionado) {
                                                    m.estado = 2;
                                                    m.cantidad_mercadaold =
                                                        m.cantidad_mercada;
                                                    // Actualizar también en lines
                                                    const current =
                                                        this.solicitudes_materiales_lines.find(
                                                            (x) => x.id == m.id
                                                        );
                                                    if (current) {
                                                        current.estado = 2;
                                                        current.cantidad_mercada =
                                                            m.cantidad_mercada;
                                                        current.cantidad_mercadaold =
                                                            m.cantidad_mercada;
                                                    }
                                                }
                                            }
                                        );
                                        // this.todo_material_seleccionado = false;
                                        //Recorrer respuesta.destinatariosSMS y por cada uno envie un mensaje
                                        const destinatariosSMS =
                                        respuesta.destinatariosSMS;
                                        const nombreCreador = respuesta.nombreCreador;  
                                        const mensaje = `Skala, Se ha gestionado material para la solicitud ${this.registroSolicitud.consecutivo} creada por ${nombreCreador}. Por favor, verifique.`;
                                        if (
                                            destinatariosSMS &&
                                            destinatariosSMS.length > 0 &&
                                            (respuesta.is_recibido == 1 ||
                                                this.registroSolicitud.estado ==
                                                    1)
                                        ) {
                                            destinatariosSMS.forEach(
                                                (telefono) => {
                                                    this.sendSms(
                                                        telefono,
                                                        mensaje
                                                    );
                                                    console.log(telefono);
                                                }
                                            );
                                        }
                                        this.registroSolicitud.estado = 2; // Actualizar estado de la solicitud a Parcialmente Mercado
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ValidarCantidadMaterial(material) {
            let mercado = $("#txt_mercado_" + material.id).val();
            if (mercado == "" || mercado == undefined || mercado == 0) {
                material.cantidad_mercada = 0;
                // Actualizar también el objeto en la lista old
                const old = this.solicitudes_materiales_linesold.find(
                    (x) => x.id == material.id
                );
                if (old) {
                    old.cantidad_mercada = 0;
                }
                return false;
            }
            //Eliminar los puntos y reemplazar , por punto
            mercado = mercado.toString().replace(/\./g, "").replace(",", ".");
            mercado = Number(mercado);
            //Validar la cantidad mercada no puede ser mayor a la(cantidad_solicitada - cantidad_recibida) <= mercado
            let pendiente =
                Number(material.cantidad_solicitada) -
                Number(material.cantidad_recibida);
            if (mercado > pendiente) {
                material.cantidad_mercada = pendiente;
                $("#txt_mercado_" + material.id).val(
                    this.FormatearNumeroMostrar(pendiente)
                );
                // Actualizar también el objeto en la lista old
                const old = this.solicitudes_materiales_linesold.find(
                    (x) => x.id == material.id
                );
                if (old) {
                    old.cantidad_mercada = pendiente;
                }
            } else {
                material.cantidad_mercada = mercado;
                // Actualizar también el objeto en la lista old
                const old = this.solicitudes_materiales_linesold.find(
                    (x) => x.id == material.id
                );
                if (old) {
                    old.cantidad_mercada = mercado;
                }
            }
        },
        CambiarCantidadMaterial(material, tipo) {
            let mercado = $("#txt_mercado_" + material.id).val();
            mercado = mercado.toString().replace(/\./g, "").replace(",", ".");
            mercado = Number(mercado);
            let pendiente =
                Number(material.cantidad_solicitada) -
                Number(material.cantidad_recibida);

            if (tipo == "restar" && mercado > 0) {
                mercado--;
            } else if (tipo == "sumar" && mercado < pendiente) {
                mercado++;
            }

            // No permitir que mercado sea mayor que pendiente
            if (mercado > pendiente) {
                mercado = pendiente;
            }
            // No permitir que mercado sea menor que 0
            if (mercado < 0) {
                mercado = 0;
            }

            $("#txt_mercado_" + material.id).val(
                this.FormatearNumeroMostrar(mercado)
            );
            material.cantidad_mercada = mercado;

            // Actualizar también el objeto en la lista old
            const old = this.solicitudes_materiales_linesold.find(
                (x) => x.id == material.id
            );
            if (old) {
                old.cantidad_mercada = mercado;
            }
        },
        CambiarTabMateriales(estado) {
            //destruir la tabla
            if ($.fn.DataTable.isDataTable("#table_solicitudes")) {
                $("#table_solicitudes").DataTable().destroy();
            }
            this.estadoActivoMaterial = estado;
            this.solicitudes_materiales = [];

            let filtrado = [];

            switch (estado) {
                case "todos":
                    filtrado = this.solicitudes_materialesold.slice();
                    break;

                case "creado":
                    filtrado = this.solicitudes_materialesold.filter((item) => {
                        const est = Number(item.estado);
                        const ok = est === 1;
                        return ok;
                    });
                    break;

                case "en_proceso":
                    filtrado = this.solicitudes_materialesold.filter((item) => {
                        const est = Number(item.estado);
                        const ok = est === 2;
                        if (!ok) console.log("Excluido por estado ≠ 2:", item);
                        return ok;
                    });
                    break;

                case "entregado":
                    filtrado = this.solicitudes_materialesold.filter((item) => {
                        const est = Number(item.estado);
                        const ok = est === 3;
                        return ok;
                    });
                    break;
                default:
                    filtrado = [];
            }

            this.solicitudes_materiales = filtrado;


            // ordenar por consecutivo numéricamente de mayor a menor
            this.solicitudes_materiales.sort((a, b) => {
                const A = parseInt(String(a.consecutivo).trim(), 10);
                const B = parseInt(String(b.consecutivo).trim(), 10);
              
                if (Number.isNaN(A) && Number.isNaN(B)) return 0;
                if (Number.isNaN(A)) return 1;   // A al final
                if (Number.isNaN(B)) return -1;  // B al final
              
                return B - A; // descendente
              });
              

            this.$nextTick(() => {

                try {
                    vue_global.ajax_datatable_peticion("table_solicitudes");
                } catch (error) {
                    console.error("❌ Error al inicializar datatable:", error);
                }
            });
        },
        BuscarSolicitud(){
            this.estadoActivoMaterial = "todos";
            let dato = $("#txt_busqueda_solicitud").val().toLowerCase();
            // destruir la tabla si existe
            if ($.fn.DataTable.isDataTable("#table_solicitudes")) {
                $("#table_solicitudes").DataTable().destroy();
            }
            if (dato == "") {
                this.solicitudes_materiales = structuredClone(this.solicitudes_materialesold);
                // ordenar por consecutivo numéricamente de mayor a menor
                this.solicitudes_materiales.sort((a, b) => {
                    const A = parseInt(String(a.consecutivo).trim(), 10);
                    const B = parseInt(String(b.consecutivo).trim(), 10);
                  
                    if (Number.isNaN(A) && Number.isNaN(B)) return 0;
                    if (Number.isNaN(A)) return 1;   // A al final
                    if (Number.isNaN(B)) return -1;  // B al final
                  
                    return B - A; // descendente
                  });
                  
                this.$nextTick(() => {
                    vue_global.ajax_datatable_peticion("table_solicitudes");
                });
                return false;
            }
            if (this.solicitudes_materialesold.length == 0) {
                this.solicitudes_materialesold = structuredClone(this.solicitudes_materiales);
            }
            let personas = this.solicitudes_materialesold;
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
            this.solicitudes_materiales = personasFiltradas;
            // ordenar por consecutivo numéricamente de mayor a menor
            this.solicitudes_materiales.sort((a, b) => {
                const A = parseInt(String(a.consecutivo).trim(), 10);
                const B = parseInt(String(b.consecutivo).trim(), 10);
              
                if (Number.isNaN(A) && Number.isNaN(B)) return 0;
                if (Number.isNaN(A)) return 1;   // A al final
                if (Number.isNaN(B)) return -1;  // B al final
              
                return B - A; // descendente
              });
              
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion("table_solicitudes");
            });
        },
        ConsultarSolicitudesSeleccionadas(tipo) {
            let registro = {
                idsSolicitudes: this.solicitudes_materiales
                    .filter((s) => s.seleccionado == true)
                    .map((s) => s.id),
            };
            vue_global.ajax_peticion(
                "ConsultarSolicitudesSeleccionadas",
                registro,
                [
                    (respuesta) => {
                        if (tipo == "excel") {
                            this.GenerarExcelSolicitudesSeleccionadas(
                                respuesta.solicitudes
                            );
                        } else {
                            this.GenerarPDFSolicitudesSeleccionadas(
                                respuesta.solicitudes
                            );
                        }
                    },
                ]
            );
        },
        SeleccionarTodasSolicitudes() {
            //Recorrer solicitudes_materiales y poner seleccionado con el valor de this.todas_solicitudes_seleccionadas
            this.solicitudes_materiales.forEach((s) => {
                s.seleccionado = this.todas_solicitudes_seleccionadas;
            });
        },
        SeleccionarSolicitud() {
            // Verificar si todas las solicitudes estan seleccionadas
            this.todas_solicitudes_seleccionadas =
                this.solicitudes_materiales.every(
                    (s) => s.seleccionado == true
                );
        },
        async GenerarExcelSolicitudesSeleccionadas(solicitudes) {
            if (!solicitudes || solicitudes.length === 0) return;

            const wb = new ExcelJS.Workbook();
            wb.creator = "Skala - Sodeker SAS";
            wb.created = new Date();

            const logoUrl = "/build/images/ventanar_logo_2.png";
            const fechaGeneracion = new Date().toISOString().split("T")[0];
            const fechaFijaCabecera = "15/10/2025";

            for (const solicitud of solicitudes) {
                const encabezado = solicitud;
                const detalles = solicitud.materiales || [];

                // Ordenar por pendiente
                detalles.sort((a, b) => {
                    const pendienteA =
                        (Number(a.cantidad_solicitada) || 0) -
                        (Number(a.cantidad_recibida) || 0) -
                        (Number(a.cantidad_mercadaold) || 0);
                    const pendienteB =
                        (Number(b.cantidad_solicitada) || 0) -
                        (Number(b.cantidad_recibida) || 0) -
                        (Number(b.cantidad_mercadaold) || 0);
                    return pendienteB - pendienteA;
                });

                const nombreHoja = (
                    encabezado?.consecutivo +
                        " - " +
                        encabezado.consecutivo_radicado ?? "Solicitud"
                )
                    .toString()
                    .substring(0, 31);
                const ws = wb.addWorksheet(nombreHoja, {
                    pageSetup: {
                        paperSize: 9,
                        orientation: "landscape",
                        fitToPage: true,
                        fitToWidth: 1,
                        fitToHeight: 0,
                        margins: {
                            left: 0.3,
                            right: 0.3,
                            top: 0.5,
                            bottom: 0.5,
                            header: 0.2,
                            footer: 0.2,
                        },
                        printGridlines: false,
                    },
                    views: [
                        { state: "frozen", ySplit: 7, showGridLines: true },
                    ],
                    properties: { defaultRowHeight: 18 },
                    protection: { password: "sodeker2025", spinCount: 100000 },
                });

                // COLUMNAS
                ws.columns = [
                    { header: "", key: "A", width: 5 },
                    { header: "", key: "B", width: 20 },
                    { header: "", key: "C", width: 15 },
                    { header: "", key: "D", width: 22 },
                    { header: "", key: "E", width: 22 },
                    { header: "", key: "F", width: 22 },
                    { header: "", key: "G", width: 22 },
                    { header: "", key: "H", width: 22 },
                    { header: "", key: "I", width: 22 },
                    { header: "", key: "J", width: 22 },
                    { header: "", key: "K", width: 22 },
                ];

                // ---------- FILA 1 ----------
                ws.getRow(1).height = 25;
                ws.mergeCells("B1:C1");
                ws.getCell("B1").value = `Solicitud Materiales: ${
                    encabezado?.consecutivo ?? ""
                }`;
                ws.getCell("B1").font = { bold: false };
                ws.getCell("B1").alignment = {
                    vertical: "middle",
                    horizontal: "left",
                };

                ws.mergeCells("D1:I1"); // vacía
                ws.getCell("D1").value = "";
                ["B1", "C1", "D1", "E1", "F1", "G1", "H1", "I1"].forEach(
                    (c) => (ws.getCell(c).border = {})
                ); // sin líneas

                ws.mergeCells("J1:K1");
                ws.getCell(
                    "J1"
                ).value = `Fecha de generación: ${fechaGeneracion}`;
                ws.getCell("J1").alignment = {
                    vertical: "middle",
                    horizontal: "right",
                };

                // ---------- BLOQUE LOGO ----------
                ws.mergeCells("B2:C4");
                ws.getCell("B2").alignment = {
                    vertical: "middle",
                    horizontal: "center",
                };
                try {
                    const base64 = await fetchAsBase64(logoUrl);
                    const imgId = wb.addImage({ base64, extension: "png" });
                    ws.addImage(imgId, "B2:C4");
                } catch (_) {}
                box(ws, "B2:C4");

                // ---------- TITULO PRINCIPAL ----------
                ws.mergeCells("D2:I4");
                ws.getCell("D2").value = "SALIDA DE ALMACEN A PRODUCCION";
                ws.getCell("D2").alignment = {
                    vertical: "middle",
                    horizontal: "center",
                    wrapText: true,
                };
                ws.getCell("D2").font = { bold: true, size: 14 };
                box(ws, "D2:I4");

                // ---------- CÓDIGO / VERSIÓN / FECHA ----------
                ws.mergeCells("J2:K4");
                ws.getCell("J2").value = {
                    richText: [
                        { text: "CÓDIGO:  ", font: { bold: true } },
                        { text: "F-CMP-020\n" },
                        { text: "VERSIÓN: ", font: { bold: true } },
                        { text: "03\n" },
                        { text: "FECHA:   ", font: { bold: true } },
                        { text: fechaFijaCabecera },
                    ],
                };
                ws.getCell("J2").alignment = {
                    vertical: "middle",
                    horizontal: "left", // alineado a la izquierda
                    indent: 26, // visualmente hacia la derecha
                    wrapText: true,
                };
                ws.getCell("J2").font = { size: 9, name: "Calibri" };
                box(ws, "J2:K4");

                // ---------- FILA 5 ----------
                ws.mergeCells("D5:F5");
                ws.mergeCells("G5:I5");

                setRich(
                    ws.getCell("B5"),
                    "SOLICITUD Nº",
                    encabezado?.consecutivo ?? ""
                );
                setRich(
                    ws.getCell("C5"),
                    "FECHA",
                    encabezado?.fecha_texto ?? encabezado?.fecha ?? ""
                );
                setRich(
                    ws.getCell("D5"),
                    "RADICADO",
                    encabezado?.consecutivo_radicado ?? ""
                );
                setRich(
                    ws.getCell("H5"),
                    "OBRA",
                    encabezado?.nombre_obra ?? ""
                );
                setRich(
                    ws.getCell("J5"),
                    "SOLICITANTE",
                    encabezado?.nombre_solicitante ?? ""
                );
                setRich(
                    ws.getCell("K5"),
                    "SISTEMA",
                    encabezado?.sistemas_produccion ?? "SIN DEFINIR"
                );

                ["B5", "C5", "J5", "K5"].forEach((a) => {
                    ws.getCell(a).alignment = {
                        vertical: "top",
                        horizontal: "left",
                        wrapText: true,
                    };
                });
                ["D5", "E5", "F5", "H5", "I5"].forEach((a) => {
                    ws.getCell(a).alignment = {
                        vertical: "middle",
                        horizontal: "center",
                        wrapText: true,
                    };
                });

                ["B5", "C5", "D5", "H5", "J5"].forEach((addr) => {
                    ws.getCell(addr).border = {
                        top: { style: "thin" },
                        bottom: { style: "thin" },
                        left: { style: "thin" },
                        right: { style: "thin" },
                    };
                });
                box(ws, "B5:K5");

                // ---------- FILA 6 ----------
                ws.mergeCells("B6:K6");
                ws.getCell("B6").value = "SOLICITUD DE MATERIALES";
                ws.getCell("B6").font = { bold: true };
                ws.getCell("B6").alignment = {
                    vertical: "middle",
                    horizontal: "center",
                };
                ws.getRow(6).height = 22;
                box(ws, "B6:K6");

                // ---------- FILA 7 (ENCABEZADO TABLA) ----------
                ws.getCell("B7").value = "REFERENCIA";
                ws.mergeCells("C7:F7");
                ws.getCell("C7").value = "MATERIAL";
                ws.getCell("G7").value = "CÓDIGO SAP";
                ws.getCell("H7").value = "SOLICITADO";
                ws.getCell("I7").value = "ENTREGADO";
                ws.getCell("J7").value = "PENDIENTE";
                ws.getCell("K7").value = "OBSERVACIONES";

                [
                    "B7",
                    "C7",
                    "D7",
                    "E7",
                    "F7",
                    "G7",
                    "H7",
                    "I7",
                    "J7",
                    "K7",
                ].forEach((addr) => {
                    const c = ws.getCell(addr);
                    c.font = { bold: true };
                    c.alignment = {
                        vertical: "middle",
                        horizontal: "center",
                        wrapText: true,
                    };
                    c.fill = {
                        type: "pattern",
                        pattern: "solid",
                        fgColor: { argb: "FFF2F2F2" },
                    };
                });
                ws.getRow(7).height = 20;
                box(ws, "B7:K7");

                // ---------- DETALLES ----------
                let r = 8;
                detalles.forEach((d, i) => {
                    ws.getCell(`B${r}`).value = (d?.referencia ?? "")
                        .toString()
                        .toUpperCase();
                    ws.mergeCells(`C${r}:F${r}`);
                    ws.getCell(`C${r}`).value = (d?.descripcion ?? "")
                        .toString()
                        .toUpperCase();
                    ws.getCell(`G${r}`).value = d?.codigo_sap ?? "";
                    ws.getCell(`H${r}`).value =
                        toNumber(d?.cantidad_solicitada) || 0;
                    ws.getCell(`I${r}`).value =
                        toNumber(d?.cantidad_recibida) || 0;
                    const pendiente =
                        (toNumber(d?.cantidad_solicitada) || 0) -
                        (toNumber(d?.cantidad_recibida) || 0) -
                        (toNumber(d?.cantidad_mercadaold) || 0);
                    ws.getCell(`J${r}`).value = pendiente;
                    ws.getCell(`K${r}`).value = d?.observacion ?? "";

                    ["B", "C", "G", "K"].forEach(
                        (col) =>
                            (ws.getCell(`${col}${r}`).alignment = {
                                vertical: "middle",
                                horizontal: "left",
                                wrapText: true,
                            })
                    );
                    ["H", "I", "J"].forEach(
                        (col) =>
                            (ws.getCell(`${col}${r}`).alignment = {
                                vertical: "middle",
                                horizontal: "right",
                            })
                    );

                    ["B", "C", "F", "G", "H", "I", "J", "K"].forEach(
                        (col) =>
                            (ws.getCell(`${col}${r}`).border = {
                                right: { style: "thin" },
                            })
                    );

                    if (i % 2 === 1)
                        [
                            "B",
                            "C",
                            "D",
                            "E",
                            "F",
                            "G",
                            "H",
                            "I",
                            "J",
                            "K",
                        ].forEach((col) => {
                            ws.getCell(`${col}${r}`).fill = {
                                type: "pattern",
                                pattern: "solid",
                                fgColor: { argb: "FFF8F8F8" },
                            };
                        });

                    box(ws, `B${r}:K${r}`);
                    r++;
                });
            }

            // ---- DESCARGA FINAL ----
            const buffer = await wb.xlsx.writeBuffer();
            const blob = new Blob([buffer], {
                type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            a.download = `solicitud_material.xlsx`;
            document.body.appendChild(a);
            a.click();
            URL.revokeObjectURL(url);
            document.body.removeChild(a);

            // ---- HELPERS ----
            function box(sheet, range) {
                const [s, e] = range.split(":");
                const start = sheet.getCell(s),
                    end = sheet.getCell(e || s);
                for (let rr = start.row; rr <= end.row; rr++) {
                    for (let cc = start.col; cc <= end.col; cc++) {
                        const cell = sheet.getCell(rr, cc);
                        const isTop = rr === start.row,
                            isBottom = rr === end.row,
                            isLeft = cc === start.col,
                            isRight = cc === end.col;
                        cell.border = {
                            top: isTop
                                ? { style: "thin" }
                                : cell.border?.top || undefined,
                            bottom: isBottom
                                ? { style: "thin" }
                                : cell.border?.bottom || undefined,
                            left: isLeft
                                ? { style: "thin" }
                                : cell.border?.left || undefined,
                            right: isRight
                                ? { style: "thin" }
                                : cell.border?.right || undefined,
                        };
                    }
                }
            }

            function setRich(cell, label, value) {
                cell.value = {
                    richText: [
                        { text: `${label}\n`, font: { bold: true } },
                        { text: `${value ?? ""}` },
                    ],
                };
                cell.alignment = {
                    vertical: "middle",
                    horizontal: "center",
                    wrapText: true,
                };
            }

            async function fetchAsBase64(url) {
                const res = await fetch(url, { mode: "cors" });
                const blob = await res.blob();
                return await new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onloadend = () =>
                        resolve(reader.result.split(",")[1]);
                    reader.onerror = reject;
                    reader.readAsDataURL(blob);
                });
            }

            function toNumber(v) {
                if (typeof v === "number") return v;
                if (typeof v === "string") {
                    const n = Number(v);
                    return isNaN(n) ? 0 : n;
                }
                return v == null ? 0 : Number(v);
            }
        },
        async GenerarPDFSolicitudesSeleccionadas(solicitudes) {
            if (!solicitudes || solicitudes.length === 0) return;

            const ROWS_PER_PAGE = 36;
            const fechaHoy = new Date().toISOString().slice(0, 10);
            const fechaFijaCabecera = "15-10-2025";
            const contenedorGlobal = document.createElement("div");

            for (let index = 0; index < solicitudes.length; index++) {
                const solicitud = solicitudes[index];
                const encabezado = solicitud;
                const detalles = solicitud.materiales || [];

                // Ordenar por pendiente (mayor a menor)
                detalles.sort((a, b) => {
                    const pendienteA =
                        (Number(a.cantidad_solicitada) || 0) -
                        (Number(a.cantidad_recibida) || 0) -
                        (Number(a.cantidad_mercadaold) || 0);
                    const pendienteB =
                        (Number(b.cantidad_solicitada) || 0) -
                        (Number(b.cantidad_recibida) || 0) -
                        (Number(b.cantidad_mercadaold) || 0);
                    return pendienteB - pendienteA;
                });

                // ----- BLOQUE FINAL (PIE DE PÁGINA) -----
                const totalFinalHTML = `
            <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 15px; border-top: 1px solid black; padding-top: 3px;">
                <div style="text-align: left;">Documento generado automáticamente</div>
                <div style="text-align: right;">Skala - Sodeker SAS</div>
            </div>
        `;

                // ----- FUNCIÓN ENCABEZADO -----
                const construirEncabezado = (numPagina, totalPaginas) => `
                <div class="pagina" >
                    <div style="width: 100%; display: flex; justify-content: space-between; font-size: 9px; margin-top: 20px; padding-top: 5px; align-items: center;">
                        <div style="text-align: left;">
                            <p style="margin: 0;">Solicitud Materiales: ${
                                encabezado.consecutivo
                            }</p>
                        </div>
                        <div style="text-align: center; flex-grow: 1;">
                            <p style="margin: 0;">Página ${numPagina} de ${totalPaginas}</p>
                        </div>
                        <div style="text-align: right;">
                            <p style="margin: 0;">Fecha de generación: ${fechaHoy}</p>
                        </div>
                    </div>
                    <div style="width: 100%; display: flex; justify-content: space-between; text-align: center; gap: 20px; margin-bottom: 5px; border: 1px solid black;">
                        <div style="width: 25%; display: flex; align-items: center; justify-content: center; border-right: 1px solid black;">
                            <img src="/build/images/ventanar_logo_2.png" style="width: 130px; height: auto;">
                        </div>

                        <div style="width: 50%; display: flex; align-items: center; justify-content: center; text-align: center; border-right: 1px solid black;">
                            <p style="margin: 0; font-size: 13px; font-weight: bold;">SALIDA DE ALMACEN A PRODUCCION</p>
                        </div>

                        <div style="width: 25%; padding: 5px 4px; text-align: right; display: flex; flex-direction: column; justify-content: end;">
                            <p style="margin: 0; font-size: 9px;"><strong>CÓDIGO:</strong> &nbsp;&nbsp;&nbsp;F-CMP-020</p>
                            <p style="margin: 0; font-size: 9px;"><strong>VERSIÓN:</strong> &nbsp;&nbsp;03</p>
                            <p style="margin: 0; font-size: 9px;"><strong>FECHA:</strong> &nbsp;&nbsp;&nbsp;&nbsp;${fechaFijaCabecera}</p>
                        </div>
                    </div>

                    <div style="width: 100%; display: flex;">
                        <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                            <div style="padding:4px;">
                                <p style="margin: 0; font-size: 11px;"> <strong>SOLICITUD</strong>
                                    <br>${encabezado.consecutivo ?? ""}</p>
                            </div>
                        </div>
                        <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                            <div style="padding:4px;">
                                <p style="margin: 0; font-size: 11px;"> <strong>FECHA</strong>
                                    <br>${encabezado.fecha ?? ""}</p>
                            </div>
                        </div>
                        <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                            <div style="padding:4px;">
                                <p style="margin: 0; font-size: 11px;"> <strong>RADICADO</strong>
                                    <br>${
                                        encabezado.consecutivo_radicado ?? ""
                                    }</p>
                            </div>
                        </div>
                        <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                            <div style="padding:4px;">
                                <p style="margin: 0; font-size: 11px;"> <strong>OBRA</strong>
                                    <br>${encabezado.nombre_obra ?? ""}</p>
                            </div>
                        </div>
                        <div style="text-align: left; padding-left:4px; width: 16.66%; border-top: 1px solid black; border-bottom: 1px solid black; border-left: 1px solid black;">
                            <div style="padding:4px;">
                                <p style="margin: 0; font-size: 11px;"> <strong>SOLICITANTE</strong>
                                    <br>${
                                        encabezado.nombre_solicitante ?? ""
                                    }</p>
                            </div>
                        </div>
                        <div style="text-align: start; width: 16.66%; padding-left:4px; border: 1px solid black;">
                            <div style="padding:4px;">
                                <p style="margin: 0; font-size: 11px;"> <strong>SISTEMA</strong>
                                    <br>${
                                        encabezado.sistemas_produccion ??
                                        "SIN DEFINIR"
                                    }</p>
                            </div>
                        </div>
                    </div>
                    <div style="width: 100%; display: flex; border: 1px solid black; margin-top:5px; margin-bottom:5px;">
                        <div style="text-align: center; width: 100%;">
                            <p style="margin: 0; font-size: 11px; padding:5px; font-weight:bold;">SOLICITUD MATERIALES</p>
                        </div>
                    </div>
                </div>
                <style>
                    th { background-color: #f8f8f8; }
                    tr:nth-child(odd) { background-color: #ffffff; }
                    tr:nth-child(even) { background-color: #f8f8f8; }
                    /* nuevo: normaliza y evita cortes raros */
                    .pdf-page {
                        margin: 0;            /* evita que el margin colapse distinto en la 2ª hoja */
                        padding: 0;
                        break-inside: avoid;
                        page-break-inside: avoid;
                    }
                </style>
            `;

                // ----- FUNCIÓN TABLA -----
                const construirTabla = (filas) => {
                    const truncarTexto = (texto, maxLength = 50) => {
                        if (!texto) return "";
                        console.log(texto, maxLength);
                        // Normaliza: quita espacios y convierte a mayúsculas ANTES de truncar
                        texto = texto.toString().trim().toUpperCase();
                        return texto.length > maxLength
                            ? texto.substring(0, maxLength) + "..."
                            : texto;
                    };
                    const filasHTML = filas
                        .map((d, index) => {
                            const pendiente =
                                (Number(d.cantidad_solicitada) || 0) -
                                (Number(d.cantidad_recibida) || 0) -
                                (Number(d.cantidad_mercadaold) || 0);
                            return `
                    <tr>
                        <td style="font-size: 9px; border-left: 1px solid black; border-bottom: 1px solid black; black; padding: 1px; text-align: center;">
                            ${index + 1}
                        </td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; border-left: 1px solid black; padding: 3px; text-align: left; text-transform: uppercase;">${truncarTexto(
                            d.referencia,
                            16
                        )}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: left; text-transform: uppercase;">${truncarTexto(
                            d.descripcion,
                            36
                        )}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: center;">${
                            d.codigo_sap ?? ""
                        }</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: right;">${this.FormatearNumeroMostrar(
                            d.cantidad_solicitada ?? 0
                        )}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: right;">${this.FormatearNumeroMostrar(
                            d.cantidad_recibida ?? 0
                        )}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px; text-align: right;">${this.FormatearNumeroMostrar(
                            pendiente
                        )}</td>
                        <td style="font-size: 9px; border-bottom: 1px solid black; border-right: 1px solid black; padding: 3px;">
                            &nbsp;
                        </td>
                    </tr>
                `;
                        })
                        .join("");

                    return `
                        <table border="1" style="width: 100%; padding-left:20px; padding-right:20px; text-align: center;">
                            <thead>
                                <tr style="background-color: #ffffff">
                                    <th style="width:3%; font-size: 9px; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 2px; word-wrap: break-word; text-align: left;">&nbsp;</th>
                                    <th style="width:14%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; border-left: 1px solid black; padding: 3px; word-wrap: break-word; text-align: left;">REFERENCIA</th>
                                    <th style="width:31%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: left;">MATERIAL</th>
                                    <th style="width:12%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: center;">CÓDIGO SAP</th>
                                    <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">SOLICITADO</th>
                                    <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">ENTREGADO</th>
                                    <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; text-align: right;">PENDIENTE</th>
                                    <th style="width:10%; font-size: 9px; border-right: 1px solid black; border-bottom: 1px solid black; border-top: 1px solid black; padding: 3px; word-wrap: break-word;">OBSERVACIONES</th>
                                </tr>
                            </thead>
                            <tbody>${filasHTML}</tbody>
                        </table>
                    `;
                };

                // ----- DIVIDIR DETALLES -----
                const chunks = [];
                for (let i = 0; i < detalles.length; i += ROWS_PER_PAGE) {
                    chunks.push(detalles.slice(i, i + ROWS_PER_PAGE));
                }
                if (chunks.length === 0) chunks.push([]);
                const totalPaginas = chunks.length;

                // ----- CONSTRUIR PÁGINAS -----
                const paginasHTML = chunks
                    .map((bloque, idx) => {
                        const numeroPagina = idx + 1;
                        return `
                <section class="pdf-page">
                    ${construirEncabezado(numeroPagina, totalPaginas)}
                    ${construirTabla(bloque)}
                    ${totalFinalHTML}
                </section>
                ${
                    numeroPagina !== totalPaginas
                        ? '<div class="html2pdf__page-break"></div>'
                        : ""
                }
            `;
                    })
                    .join("");

                contenedorGlobal.innerHTML +=
                    index === 0
                        ? paginasHTML
                        : `<div class="html2pdf__page-break"></div>${paginasHTML}`;
            }

            // ----- CONFIGURACIÓN PDF -----
            const opt = {
                margin: [5, 8, 5, 8], // márgenes laterales más pequeños
                image: { type: "jpeg", quality: 0.98 },
                html2canvas: {
                    scale: 1.8, // escala un poco menor (reduce desbordes)
                    scrollY: 0, // evita que tome desplazamiento vertical
                    useCORS: true, // si usas logos o imágenes
                },
                jsPDF: {
                    unit: "mm",
                    format: "letter",
                    orientation: "portrait",
                },
                pagebreak: { mode: ["css", "legacy"] },
            };

            // 🔹 Crear contenedor con ancho controlado (igual que en GenerarPDFMateriales)
            const contenedor = document.createElement("div");
            contenedor.style.width = "195mm"; // ancho real para carta
            contenedor.style.margin = "0 auto"; // centra el contenido
            contenedor.style.boxSizing = "border-box"; // evita que el padding sume ancho
            contenedor.innerHTML = contenedorGlobal.innerHTML; // pasa todo el contenido generado

            const fileName = `solicitud_material.pdf`;

            await html2pdf()
                .set(opt)
                .from(contenedor)
                .toPdf()
                .get("pdf")
                .then((pdf) => {
                    pdf.save(fileName);
                });
        },
        AbrirModalReporteOrdenes() {
            $("#filtrosReporteOrdenesProduccion").modal("show");
        },
        GenerarReporteOrdenesProduccion() {
            let fechas = $("#txt_rango_fechas_reporte").val();
            let rangoFechas = this.ConvertirRangoFechas(fechas);
            if(rangoFechas.fechaFin == null || rangoFechas.fechaFin == undefined || rangoFechas.fechaFin == "") {
                rangoFechas.fechaFin = rangoFechas.fechaInicio;
            }
            if (rangoFechas.fechaInicio == "" || rangoFechas.fechaFin == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione rango de fecha para continuar",
                });
                return false;
            }
            let registro = {
                fechaInicio: rangoFechas.fechaInicio,
                fechaFin: rangoFechas.fechaFin,
            };
            vue_global.ajax_peticion("GenerarReporteOrdenesProduccion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.GenerarExcelOrdenesProduccion(respuesta.ordenes_produccion);
                        $("#filtrosReporteOrdenesProduccion").modal("hide");
                    }else{
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                        });
                    }
                }
            ]);
        },
        GenerarExcelOrdenesProduccion(ordenes) {
            console.log(ordenes);
            const columns = [
                { header: "Fecha", key: "fecha_ok_ingenieria", type: "string" },
                { header: "Responsable", key: "responsable", type: "string" },
                { header: "Radicado", key: "consecutivo_radicado", type: "number" },
                { header: "OP", key: "orden_produccion", type: "number" },
                { header: "Ancho (mm)", key: "largo", type: "number" },
                { header: "Alto (mm)", key: "alto", type: "number" },
                { header: "Perfiles", key: "cantidad_perfiles_total", type: "number" },
                { header: "Color", key: "color_aluminio", type: "string" },
                { header: "Descripción", key: "descripcion", type: "string" },
                { header: "Sistema", key: "sistema_descripcion", type: "string" },
                { header: "Cantidad OP", key: "cantidad_estructuras", type: "number" },
                { header: "Obra", key: "nombreObra", type: "string" },
                { header: "Asesor", key: "asesor", type: "string" },
                { header: "Observaciones", key: "observaciones", type: "string" },
                { header: "Cliente", key: "cliente", type: "string" },
                { header: "Tipo", key: "tipo", type: "string" },
                { header: "M2", key: "area", type: "number" }, // AHORA ES NUMBER
            ];
        
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Ordenes Produccion");
        
            worksheet.columns = columns.map(col => ({
                header: col.header,
                key: col.key,
            }));
            // === ACTIVAR FILTROS ===
            worksheet.autoFilter = {
                from: { row: 1, column: 1 },
                to: { row: 1, column: columns.length }
            };
        
            // === AGREGAR FILAS ===
            ordenes.forEach(orden => {
                worksheet.addRow({
                    fecha_ok_ingenieria: orden.fecha_ok_ingenieria || "",
                    responsable: "",
                    consecutivo_radicado: Number(orden.consecutivo_radicado) || null,
                    orden_produccion: Number(orden.orden_produccion) || null,
                    largo: Number(orden.largo) || null,
                    alto: Number(orden.alto) || null,
                    cantidad_perfiles_total: Number(orden.cantidad_perfiles_total) || null,
                    color_aluminio: orden.color_aluminio ?? "",
                    descripcion: orden.descripcion ?? "",
                    sistema_descripcion: orden.sistema_descripcion ?? "",
                    cantidad_estructuras: Number(orden.cantidad_estructuras) || null,
                    nombreObra: orden.nombreObra ?? "",
                    asesor: "",
                    observaciones: "",
                    cliente: "",
                    tipo: "",
                    area: orden.area ? Number(orden.area) : null, // <-- NUMÉRICO REAL
                });
            });
        
            // === FORMATO NUMÉRICO ===
            columns.forEach(col => {
                if (col.type === "number") {
        
                    // Formato especial para AREA (máx 2 decimales)
                    if (col.key === "area") {
                        worksheet.getColumn(col.key).numFmt = "0.##";
                    } 
                    // Formato para números enteros
                    else {
                        worksheet.getColumn(col.key).numFmt = "0";
                    }
        
                    // Asegurar que sean números dentro de Excel
                    worksheet.getColumn(col.key).eachCell({ includeEmpty: true }, (cell, rowNumber) => {
                        if (rowNumber > 1 && cell.value !== null && cell.value !== "") {
                            cell.value = Number(cell.value);
                        }
                    });
                }
            });
        
            // === ESTILOS ENCABEZADO ===
            const headerRow = worksheet.getRow(1);
            headerRow.eachCell((cell) => {
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                };
                cell.font = { bold: true };
                cell.alignment = { vertical: "middle", horizontal: "center", wrapText: true };
            });
        
            // === AJUSTE DE ANCHO DE COLUMNAS ===
            worksheet.columns.forEach(column => {
                let maxLength = column.header.length;
        
                column.eachCell({ includeEmpty: true }, (cell) => {
                    const value = cell.value ? cell.value.toString() : "";
                    if (value.length > maxLength) maxLength = value.length;
                });
        
                column.width = maxLength + 5;
            });
        
            // === DESCARGAR ARCHIVO ===
            workbook.xlsx.writeBuffer().then((data) => {
                const blob = new Blob([data], { type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" });
                const url = window.URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = "Ordenes_Produccion.xlsx";
                a.click();
            });
        },
        

    },
    computed: {
        totalMaterialSeleccionado() {
            // Buscar cuantos registros de solicitudes_materiales_linesold tienen seleccionado true
            let total = this.solicitudes_materiales_linesold.filter(
                (m) =>
                    m.seleccionado &&
                    (m.cantidad_mercada != m.cantidad_mercadaold ||
                        m.estado == 1)
            ).length;
            return total;
        },
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        this.Listar();
        this.ListarUsuariosAlmacen();
        this.ListarSolicitudesMateriales();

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

        // Almacenes
        $(".select2-almacen").select2({
            dropdownParent: $("#modal_almacenes"),
        });
        $(".select2Filtro").select2({
            dropdownParent: $("#filtros-compras"),
        });

        this.$nextTick(() => {
            if (window.localStorage.getItem("idCompartido") !== null) {
                var id = window.localStorage.getItem("idCompartido");
                var accion = "ver";
                let modulo = window.localStorage.getItem("moduloCompartido");
                console.log("soy este id" + id);

                this.Mostrar(id, accion);

                setTimeout(() => {
                    window.localStorage.removeItem("idCompartido");
                    window.localStorage.removeItem("moduloCompartido");
                    console.log("soy este modulo" + modulo);
                    if (modulo == "control-pintura") {
                        const adjuntoBtn =
                            document.getElementById("txt_a_adjuntos");
                        if (adjuntoBtn) adjuntoBtn.click();
                        const aluminioBtn =
                            document.getElementById("folder-id-6");
                        if (aluminioBtn) aluminioBtn.click();
                        // Esperar a que el DOM actualice después del click
                        setTimeout(() => {
                            const folderBtn =
                                document.getElementById("folder-id-1");

                            if (folderBtn) {
                                folderBtn.classList.remove("active");
                                folderBtn.removeAttribute("style"); // si acaso hay estilos inline
                                console.log(
                                    "Le quité la clase 'active' y estilos al id folder-id-1 (post-click)"
                                );
                            }
                        }, 300); // Tiempo adicional después del click
                    }
                }, 100);
            }
        });
    },
    created() {
        // Obtener el ID de la URL
        this.obtenerDatosIniciales();
    },
});
