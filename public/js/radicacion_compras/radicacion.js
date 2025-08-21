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
            let idTipo = $("#sel_tipo_filtro").val();
            let formato = $("#sel_formato_filtro").val();
            let fechas = $("#txt_rango_fechas").val();
            let estado_formato = $("#sel_estado_formato_filtro").val();
            let rangoFechas = this.ConvertirRangoFechas(fechas);
            if (!rangoFechas.fechaFin) {
                rangoFechas.fechaFin = rangoFechas.fechaInicio;
            }
            let registro = {
                fechaInicio: rangoFechas.fechaInicio
                    ? rangoFechas.fechaInicio
                    : "",
                fechaFin: rangoFechas.fechaFin ? rangoFechas.fechaFin : "",
                idTipo: idTipo ? idTipo : "",
                formato: formato ? formato : "",
                estado_formato: estado_formato ? estado_formato : "",
            };
            this.radicaciones = [];
            this.radicacionesold = [];
            //destruir la tabla
            if ($.fn.dataTable.isDataTable("#table_radicaciones")) {
                let table = $("#table_radicaciones").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarRadicadosCompras", registro, [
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
            if (dato == "todos") {
                this.radicaciones = this.radicacionesold;
                vue_global.ajax_datatable_peticion("table_radicaciones");
                return false;
            }
            if (dato == "solicitudes") {
                this.tabSolicitud = false;
                let arrayItems = this.radicacionesold;
                const result = arrayItems.filter(
                    (word) => word.conSolicitudes === 1
                );
                this.tabSolicitud = true;
                this.radicaciones = result;
                vue_global.ajax_datatable_peticion("table_radicaciones");
                return false;
            }
            let arrayItems = this.radicacionesold;
            const result = arrayItems.filter(
                (word) => word.gestionCompras == dato
            );
            this.radicaciones = result;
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
        //fin filtros main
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
            $("#txt_a_solicitudes").removeClass("active show");
            $("#project-activities").removeClass("fade active show");
            $("#project-documents").removeClass("fade active show");
            $("#project-solicitudes").removeClass("fade active show");
            $("#txt_a_detalle").addClass("active show");
            $("#project-overview").addClass("fade active show");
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
                    $("#listado-principal-solicitud").css("display", "");
                    $("#listado-detalles-solicitud").css("display", "none");
                    if (this.tabSolicitud == true) {
                        $("#txt_a_solicitudes").addClass("active show");
                        $("#project-solicitudes").addClass("fade active show");
                        $("#txt_a_detalle").removeClass("active show");
                        $("#project-overview").removeClass("fade active show");
                        this.ListarSolicitudesRadicado();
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
            // Elimina todos los separadores de miles
            let noCommas = numero.replace(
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
            this.Listar();
            // this.radicaciones = this.radicacionesold;
            // vue_global.ajax_datatable_peticion("table_radicaciones");
        },

        ListarSolicitudesRadicado() {
            let registro = {
                id_radicado: this.registroRadicado.id,
            };
            this.solicitudes_materiales = [];
            this.solicitudes_materialesold = [];
            vue_global.ajax_peticion("ListarSolicitudesRadicado", registro, [
                (respuesta) => {
                    this.solicitudes_materiales =
                        respuesta.solicitudes_materiales;
                    this.solicitudes_materialesold =
                        respuesta.solicitudes_materiales;
                    this.CambiarTab(this.tabActivo);
                },
            ]);
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        MostrarSolicitudMaterial(id) {
            this.todo_material_seleccionado = false;

            this.registroSolicitud = {};
            this.solicitudes_materiales_lines = [];
            this.solicitudes_materiales_linesold = [];
            this.registroSolicitud = this.solicitudes_materiales.find(
                (solicitud) => solicitud.id == id
            );
            // this.btnMostrarSolicitud = "ver";
            vue_global.ajax_peticion("MostrarSolicitudMaterial", { id: id }, [
                (respuesta) => {
                    this.solicitudes_materiales_lines =
                        respuesta.solicitudes_materiales_lines;
                    this.solicitudes_materiales_linesold =
                        respuesta.solicitudes_materiales_lines;
                    this.$nextTick(() => {
                        this.solicitudes_materiales_lines.forEach(
                            (material) => {
                                const inputId = `#txt_cantidad_enviar${material.id}`;
                                $(inputId).val(material.cantidad_enviar);
                            }
                        );
                        $("#listado-principal-solicitud").css(
                            "display",
                            "none"
                        );
                        $("#listado-detalles-solicitud").css("display", "");
                    });
                },
            ]);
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
                case "gestionado":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 3
                    );
                    break;
                case "finalizado":
                    filtrado = this.solicitudes_materialesold.filter(
                        (item) => item.estado == 4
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
        VolerListadoSolicitudes() {
            this.CambiarTab(this.tabActivo);

            $("#listado-principal-solicitud").css("display", "");
            $("#listado-detalles-solicitud").css("display", "none");
        },
        CambiarValorCantidad(material, tipo) {
            const $input = $("#txt_cantidad_enviar" + material.id);
            let valor = parseFloat($input.val()) || 0; // Lee el valor actual del input

            if (tipo == "sumar" && valor < material.cantidad_pendiente) {
                valor++;
            } else if (tipo == "restar" && valor > 0) {
                valor--;
            }

            // Actualizar input en el DOM
            $input.val(valor);

            // Actualizar el objeto material
            material.cantidad_enviar = valor;

            // Sincronizar con solicitudes_materiales_linesold
            const old = this.solicitudes_materiales_linesold.find(
                (m) => m.id == material.id
            );
            if (old) old.cantidad_enviar = valor;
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
                input.value = this.formatearNumero(cantidad);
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
            this.solicitudes_materiales_lines.forEach((material) => {
                if (material.estado != 3 && material.estado != 4) {
                    material.seleccionado = this.todo_material_seleccionado;
                }
            });
            this.solicitudes_materiales_linesold.forEach((material) => {
                if (material.estado != 3 && material.estado != 4) {
                    material.seleccionado = this.todo_material_seleccionado;
                }
            });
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
                (item) =>
                    item.estado == 3 ||
                    item.estado == 4 ||
                    item.seleccionado == true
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
                                        material.cantidad_pendiente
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
                                    this.ListarSolicitudesRadicado();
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
                                            ).val(material.cantidad_pendiente);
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
                                    this.ListarSolicitudesRadicado();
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
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        this.Listar();
        this.ListarUsuariosAlmacen();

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
