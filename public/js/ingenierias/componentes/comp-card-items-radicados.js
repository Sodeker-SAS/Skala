Vue.component("card-items-radicados", {
    data: function () {
        return {
            accionMarcar: "",
            registro: {
                id: "",
                cantidad: "",
                largo: "",
                alto: "",
                area: "",
                areaSupera: "",
                saldo: "",
            },
            areaM2: {
                idItem: "",
                area: "",
            }, 
            vidriosItem: [],
            VidriosSeleccionados: [],
            detallesItem: [],
            usuariosIngenieria:[],

            botonMostrar: "",
            bandera: "ver",
            vidriosVista: "",
            valorItem: "",
            //Directiva para mostrar/ocultar los campos "LARGO Y ALTO"
            mostrarCampos: false,
            estadoFlecha: false,
            //Directiva para determinar si en un item el area ingresada es superior a la contratada (saldoM2)
            superaSaldoM2: false,
            idLineaContrato: "",
            mostrarSelMultiple: "",
            // VALOR PRUEBA
            valorItem: "",
            valorItemxArea: "",
            valorItemxCantidad: "",
            radioTipoPago: this.item.tipoLiquidacion,
            registroItemOpIngenieria: {
                id: "",
                Op: "",
                cantidad_estructuras: "",
            },
            adjuntosItemDetalle: {},
            idUsuario: "",

            registroOrdenRadicacion: {
                checkVistoPor: "",
                checkMedidoPor:"",
                checkAbreHacia: "",
                checkPisaVidrio: "",
                checkVano: "",
                checkDesague: "",
                checkAlfajia: "",
                pisaVidrio: "",
                alfajia: "",
                cerradura: "",
                longitudManija: "",
                observaciones: "",
            },

            estado:"", //Estado para determinar si fue anulado
            Tipouser: "",

        };
    },
    // import Componente2 from './Componente2.vue'; // Importa Componente2
    methods: {
        ElegirItemContrato() {
            // Obtener el elemento
            var tarjeta = "tarjeta_" + this.idSeguimientoUI;
            var id = this.idSeguimientoUI;

            var elemento = document.getElementById(tarjeta);
            if (this.accionMarcar == "") {
                this.accionMarcar = "marcar";
            }
            var accion = this.accionMarcar;
            switch (accion) {
                case "marcar":
                    elemento.classList.add("border-left", "border-info");
                    elemento.style.cssText = "border-left: 4px solid #b9e2f1;";
                    this.accionMarcar = "desmarcar";
                    vue_ingenierias.radicados_items_seleccionados.push(id);
                    break;
                case "desmarcar":
                    // Quitar una clase
                    elemento.classList.remove("border-left", "border-info");
                    elemento.style.removeProperty("border-left");
                    this.accionMarcar = "marcar";
                    // Verificar si el número 5 existe en el array
                    if (
                        $.inArray(
                            id,
                            vue_ingenierias.radicados_items_seleccionados
                        ) !== -1
                    ) {
                        // Eliminar el número 5 del array utilizando $.grep()
                        numeros = $.grep(
                            vue_ingenierias.radicados_items_seleccionados,
                            function (valor) {
                                return valor !== id;
                            }
                        );
                        vue_ingenierias.radicados_items_seleccionados = numeros;
                    }
                    break;
            }
        },
        
        //Funcion para mostrar el valor de los campos: Cantidad, largo, alto, area del item. En caso de que el radicado ya se haya creado.
        mostrarArea() {
            let registro = {
                idRadicado: vue_ingenierias.registroRadicadoData.idRadicado,
                idItem: this.idSeguimientoUI,
            };
            vue_global.ajax_peticion("mostrarAreaItem", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        for (var key in respuesta.registroItem) {
                            if (this.registro.hasOwnProperty(key)) {
                                this.registro[key] =
                                    respuesta.registroItem[key];
                            }
                        }
                    }
                },
            ]);
        },

        obtenerArea() {
            var id = this.idSeguimientoUI;
            var saldoArea = this.saldoArea;
            var cantidad = $("#rCantidad_" + id).val();
            var largo = $("#rLargo_" + id).val();
            var alto = $("#rAlto_" + id).val();
            var area =
                cantidad > 0
                    ? ((largo * alto) / 1000000) * cantidad
                    : (largo * alto) / 1000000;
            this.registro.area = area.toFixed(2);
            var precioxMetro = this.informacionItem.precioMetro;
            var totalItem = area.toFixed(2) * precioxMetro;
            this.valorItem = totalItem;
            vue_ingenierias.calcularValorRadicado();
            if (Number(this.registro.area) > Number(saldoArea)) {
                // alert("supera");
                this.registro.areaSupera = true;
            } else {
                this.registro.areaSupera = false;
            }
            // this.validarSaldoArea();
            // this.ActualizarItemRadicado(id);
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        ListarVidriosItem() {
            var id_item = this.idSeguimientoUI;
            var vidrios = this.vidrios;

            if (vidrios) {
                this.vidriosItem = vidrios.split(", ");
            }
            
            var registro = {
                idRadicado: vue_ingenierias.registroRadicado.id,
                idItem: id_item,
            };
            if (this.bandera == "ver") {
                vue_global.ajax_peticion("ListarVidriosItems", registro, [
                    (respuesta) => {
                        console.log(respuesta.VidriosSeleccionados);
                        this.vidriosVista = respuesta.VidriosSeleccionados;
                    },
                ]);
            } else {
                vue_global.ajax_peticion("ListarVidriosItems", registro, [
                    (respuesta) => {
                        // console.log(respuesta.VidriosSeleccionados);
                        this.VidriosSeleccionados = respuesta.VidriosSeleccionados.split(",");
                        const coincidentes = this.VidriosSeleccionados.filter(
                            (item) => this.vidriosItem.includes(item)
                        );
                        // Filtrar elementos que no coinciden en ambos arrays
                        const noCoincidentes = this.vidriosItem.filter(
                            (item) => !this.VidriosSeleccionados.includes(item)
                        );
                        // this.VidriosSeleccionados = coincidentes;
                        this.vidriosItem = noCoincidentes;
                        // Verificar si el array contiene un solo elemento que es una cadena vacía
                        if (
                            this.VidriosSeleccionados.length == 1 &&
                            Array.isArray(this.VidriosSeleccionados[0]) &&
                            this.VidriosSeleccionados[0].length == 1 &&
                            this.VidriosSeleccionados[0][0] == ""
                        ) {
                            this.VidriosSeleccionados = [];
                        }
                    },
                ]);
            }
            // alert(this.vidriosItem);
        },
        handleSelectionChange() {
            alert(1);
        },
        generarRegistro(valores) {
            this.registroVidrios.vidrios = valores;
            this.registroVidrios.idRadicado =
                vue_ingenierias.registroRadicado.id;
            this.registroVidrios.idItem = this.idSeguimientoUI;
        },
        Eliminar() {
            Swal.fire({
                title: "¿Estás seguro?",
                text: "Esta acción eliminará el registro permanentemente",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
            }).then((result) => {
                // Si el usuario hace clic en "Sí, eliminar"
                if (result.isConfirmed) {
                    var registro = {
                        idItem: this.idSeguimientoUI,
                        idRadicado: vue_ingenierias.registroRadicado.id,
                        idItemContrato: this.item.idItemContrato,
                    };
                    vue_global.ajax_peticion("EliminarItemRadicado", registro, [
                        (respuesta) => {
                            vue_ingenierias.ListarItemsRadicado();
                            vue_ingenierias.registroRadicado.valorRadicadoxCantidad =
                                respuesta.valorRadicadoxCantidad;
                            vue_ingenierias.registroRadicado.valorRadicadoxM2 =
                                respuesta.valorRadicadoxM2;
                        },
                    ]);
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // Si el usuario hace clic en "Cancelar" o en cualquier lugar fuera del diálogo
                    console.log("Eliminación cancelada");
                }
            });
        },
        ocultarMostrarCampos() {
            if (this.mostrarCampos) {
                this.registro.largo = "";
                this.registro.alto = "";
                // this.registro.area = "";
            }
            this.mostrarCampos = !this.mostrarCampos;
            setTimeout(() => {
                this.obtenerArea();
            }, 1000);
        },
        // Funcion para cambiar el icono de la flecha (desplegar item) cuando cambie de estado
        // Si el item esta abierto, mostrar flecha hacia arriba, si esta cerrado - Mostrar flecha hacia abajo
        cambiarIconoFlecha() {
            this.estadoFlecha = !this.estadoFlecha;
        },

        validarSaldo(saldoCantidad, saldoArea) {
            this.item.saldoCantidadItem = saldoCantidad;
            this.item.saldoM2Item = saldoArea;
            // Si la cantidad es negativa, significa que se esta radicando una cantidad superior a la contrataada
            // (Se muestra alerta)
            if (this.item.saldoCantidadItem < 0) {
                this.superaSaldoM2 = true;
            } else {
                this.superaSaldoM2 = false;
            }
        },

        calcularTotales(area, cantidad) {
            this.valorItemxArea = area * this.informacionItem.precioMetro;
            this.valorItemxCantidad =
                cantidad * this.informacionItem.precioUnitario;
            let registro = {
                idItemContrato: this.item.idItemContrato,
                idRadicacion: this.item.idRadicacion,
                valorArea: this.valorItemxArea,
                valorCantidad: this.valorItemxCantidad,
            };
            // Se guardan los valores en base de datos.
            vue_global.ajax_peticion("GuardarValoresItem", registro, [
                (respuesta) => {
                    vue_ingenierias.calcularValorRadicado();
                    // vue_ingenierias.registroRadicado.valorRadicadoxCantidad =
                    //     respuesta.valorRadicadoxCantidad;
                    // vue_ingenierias.registroRadicado.valorRadicadoxM2 =
                    //     respuesta.valorRadicadoxM2;
                },
            ]);
        },

        mostrarTotales() {
            this.valorItemxArea = this.item.valorxM2;
            this.valorItemxCantidad = this.item.valorxCantidad;
        },

        CrearDetalleItem() {
            let registro = {
                idItem: this.idSeguimientoUI,
            };
            vue_global.ajax_peticion("CrearDetalleItem", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.ListarDetallesItem();
                    }
                },
            ]);
        },

        ListarDetallesItem() {
            let registro = {
                idItem: this.idSeguimientoUI,
                idItemContrato: this.item.idItemContrato,
            };
            // Se traen los detalles del item que se encuentran en la base de datos
            // Cantidad, Largo, Alto. Área
            vue_global.ajax_peticion("ListarDetallesItem", registro, [
                (respuesta) => {
                    this.detallesItem = respuesta.detallesItem;
                    if (this.item.saldoCantidadItem < 0 || (respuesta.cantidadProducto > this.item.saldoCantidadItem && this.bandera == "ver")) {
                        this.superaSaldoM2 = true;
                    } else {
                        this.superaSaldoM2 = false;
                    }
                },
            ]);
        },

        onListarDetallesItem() {
            this.ListarDetallesItem();
        },

        handleRadioPagos() {
            const registroIemContrato = {
                tipoPago: this.radioTipoPago,
                itemContrato: this.item.idItemContrato,
            };
            console.log(registroIemContrato);
        },

        setOpItem(id) {
            this.registroItemOpIngenieria.id = id;
            $("#Modal_lines_ingenieria_" + this.idSeguimientoUI).modal("show");
            this.ListarOpItemIngenieria(id);
        },

        GuardarOpItemIngenieria() {
            var archivo = "file_imagen" + this.idSeguimientoUI;
            var op = $("#txt_orden_produccion" + this.idSeguimientoUI).val();
            var cantidad_estructuras = $(
                "#txt_cantidad_estructuras_" + this.idSeguimientoUI
            ).val();
            if (op == null || op == undefined || op == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese op para continuar",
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
            this.registroItemOpIngenieria.op = op;
            this.registroItemOpIngenieria.cantidad_estructuras =
                cantidad_estructuras;
            vue_global.ajax_archivo_peticion(
                "GuardarOpItemIngenieria",
                archivo,
                this.registroItemOpIngenieria,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });

                        if (respuesta.Tipo == "success") {
                            this.ListarOpItemIngenieria(
                                this.registroItemOpIngenieria.id
                            );
                            $(
                                "#txt_orden_produccion" + this.idSeguimientoUI
                            ).val("");
                            $(
                                "#txt_cantidad_estructuras_" +
                                    this.idSeguimientoUI
                            ).val("");

                            $("#" + archivo).val("");
                            $(".dropify-clear").click();
                        }
                    },
                ]
            );
        },

        ListarOpItemIngenieria(id) {
            $(".dropify-clear").click();
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("ListarOpItemIngenieria", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.adjuntosItemDetalle =
                            respuesta.adjuntosItemDetalle;
                    }
                },
            ]);
        },

        mostrar_archivo_frame(url, extension) {
            $("#Modal_lines_ingenieria_" + this.idSeguimientoUI).modal("hide");
            vue_global.mostrar_archivo_frame(url, extension);
        },

        GuardarOrdenRadicacion() {
            
            let registro = {
                id: this.idSeguimientoUI,
                abre_hacia: this.registroOrdenRadicacion.checkAbreHacia,
                pisa_vidrio_por: this.registroOrdenRadicacion.checkPisaVidrio,
                vano: this.registroOrdenRadicacion.checkVano,
                desague: this.registroOrdenRadicacion.checkDesague,
                alfajia: this.registroOrdenRadicacion.checkAlfajia,
                pisa_vidrio_descripcion: this.registroOrdenRadicacion.pisaVidrio,
                alfajia_descripcion: this.registroOrdenRadicacion.alfajia,
                cerradura: this.registroOrdenRadicacion.cerradura,
                longitud_manija: this.registroOrdenRadicacion.longitudManija,
                observaciones: this.registroOrdenRadicacion.observaciones,
            };

            vue_global.ajax_peticion("GuardarOrdenRadicacion", registro, [
                (respuesta) => {

                }
            ])
            
        },

        MostrarOrdenRadicacion(){
            // console.warn("entro");
            let registro = {
                id: this.idSeguimientoUI,
            }

            vue_global.ajax_peticion("MostrarOrdenRadicacion", registro, [
                (respuesta) => {
                    this.registroOrdenRadicacion.checkVistoPor = respuesta.ordenRadicacion.visto_por;
                    this.registroOrdenRadicacion.checkMedidoPor = respuesta.ordenRadicacion.medido_por;
                    this.registroOrdenRadicacion.checkAbreHacia = respuesta.ordenRadicacion.abre_hacia;
                    this.registroOrdenRadicacion.checkPisaVidrio = respuesta.ordenRadicacion.pisa_vidrio_por;
                    this.registroOrdenRadicacion.checkVano = respuesta.ordenRadicacion.vano;
                    this.registroOrdenRadicacion.checkDesague = respuesta.ordenRadicacion.desague;
                    this.registroOrdenRadicacion.checkAlfajia = respuesta.ordenRadicacion.alfajia;
                    this.registroOrdenRadicacion.pisaVidrio = respuesta.ordenRadicacion.pisa_vidrio_descripcion;
                    this.registroOrdenRadicacion.alfajia = respuesta.ordenRadicacion.alfajia_descripcion;
                    this.registroOrdenRadicacion.cerradura = respuesta.ordenRadicacion.cerradura;
                    this.registroOrdenRadicacion.longitudManija = respuesta.ordenRadicacion.longitud_manija;
                    this.registroOrdenRadicacion.observaciones = respuesta.ordenRadicacion.observaciones;
                }
            ])
        },

        // Anular(){

        //     let registro = {
        //         id: this.idSeguimientoUI,
        //         idRadicado: vue_radicacion.registroRadicado.id,
        //         idItemContrato: this.item.idItemContrato,
        //     }

        //     const swalWithBootstrapButtons = Swal.mixin({
        //         customClass: {
        //             confirmButton: "btn btn-success",
        //             cancelButton: "btn btn-danger",
        //         },
        //         buttonsStyling: false,
        //     });
        //     swalWithBootstrapButtons
        //         .fire({
        //             title: "¿Está seguro que desea anular este item?",
        //             text: "El item sera anulado permanentemente",
        //             icon: "warning",
        //             showCancelButton: true,
        //             showCloseButton: true,
        //             confirmButtonText: "SI, Anular!",
        //             cancelButtonText: "No, cancelar!",
        //             reverseButtons: true,
        //         })
        //         .then((result) => {
        //             if (result.isConfirmed) {
        //                 vue_global.ajax_peticion("AnularItemRadicado",registro,[
        //                     (respuesta) => {
        //                         Swal.fire({
        //                             icon: respuesta.Tipo,
        //                             title: respuesta.Titulo,
        //                             text: respuesta.Respuesta,
        //                             timer: 1500,
        //                         }).then((result) => {
        //                             this.estado = false;

        //                             vue_radicacion.registroRadicado.valorRadicadoxCantidad = respuesta.valorRadicadoxCantidad;
        //                             vue_radicacion.registroRadicado.valorRadicadoxM2 = respuesta.valorRadicadoxM2;
        //                             let valorRadicado = vue_radicacion.calcularValorRadicado(); 

        //                             let registroValor = {
        //                                 idRadicado: vue_radicacion.registroRadicado.id,
        //                                 valorRadicado: valorRadicado,
        //                             }

        //                             console.warn(json.stringify(registroValor));

        //                             vue_global.ajax_peticion("CambiarValorRadicado", registroValor, [
                                        
        //                             ]);
        //                         });
        //                     },]
        //                 );
        //             }
        //         });
        // },

        botonPrueba(){
            $("#input_arc").click()
        },

        abrirModalOP(idOP){
            vue_ingenierias.abrirModalOP(idOP);
        },

        notificarCambio(){
            this.$emit('watchOrdenProduccionAdjuntos', {mensaje: "Se genero cambio"})
        },

        // MostrarOrdenProduccion(idOrdenProduccion){
        //     vue_ingenierias.MostrarOrdenProduccion(idOrdenProduccion);
        // }


        Anular(){

            let registro = {
                id: this.idSeguimientoUI,
                idRadicado: vue_ingenierias.registroRadicado.id,
                idItemContrato: this.item.idItemContrato,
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
                    title: "¿Está seguro que desea anular este item?",
                    text: "El item sera anulado permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Anular!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("AnularItemRadicado",registro,[
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                }).then((result) => {
                                    this.estado = false;

                                    let valorRadicado = vue_ingenierias.calcularValorRadicado(); 

                                    let registroValor = {
                                        idRadicado: vue_ingenierias.registroRadicado.id,
                                        valorRadicado: valorRadicado,
                                    }

                                    vue_global.ajax_peticion("CambiarValorRadicado", registroValor, [
                                        
                                    ]);
                                });
                            },]
                        );
                    }
                });
        },
        

        TraerEstadoItem(){
            let registro = {
                id: this.idSeguimientoUI
            }

            vue_global.ajax_peticion("TraerEstadoItem", registro, [
                (respuesta) => {
                    let estado = respuesta.estado;

                    if (estado == 1) {
                        this.estado = true
                    }else{
                        this.estado = false
                    }
                }
            ])
        },

        AbrirModalFinalizarActividad(){
            $("#ModalResponsableRevisar" + this.idSeguimientoUI).modal("show");
        },

        FinalizarActividadIngenieria(){
            
            let idResponsableRevisa = $("#sel_responsable_revisa" + this.idSeguimientoUI).val();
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
            
            const registro = {
                idItemRadicado: this.idSeguimientoUI,
                idResponsableRevisa: idResponsableRevisa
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
                        vue_global.ajax_peticion("FinalizarActividadIngenieria", registro, [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#ModalResponsableRevisar" + this.idSeguimientoUI).modal("hide");
                                        vue_ingenierias.ListarItemsRadicado();
                                        
                                        // var destinatariosArray =
                                        //     respuesta.arrayCorreos;

                                        // var consecutivo = respuesta.consecutivo;
                                        // // var nombreObra = respuesta.nombreObra;
                                        // var asunto =
                                        //     "Revisión en el módulo de ingeniería  radicado " +
                                        //     consecutivo +
                                        //     " en el estado Finalizado";
                                        // this.EnvioCorreoResponsableRevisarIngenieria(
                                        //     destinatariosArray,
                                        //     asunto,
                                        //     consecutivo
                                        // );

                                        // setTimeout(() => {
                                        //     this.enviarMailOkIngenieria(id);
                                        // }, 2000);

                                        // this.arrayResponsables =
                                        //     respuesta.ingenierias_responsables;
                                    }
                                },
                            ]
                        );
                    }
                });

        },

        AnularDetalleItem(idDetalle){
            const registro = {
                id: idDetalle,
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
                    title: "¿Está seguro que desea anular esta estructura?",
                    text: "La estructura sera anulada permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Anular!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("AnularDetalleItem",registro,[
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                }).then((result) => {
                                    this.ListarDetallesItem();

                                });
                            },]
                        );
                    }
                });
        },

        ObtenerTotalesItem(){

            let areaTotalItem = 0;
            let cantidadTotalItem = 0;

            if ((this.idLinea == 1 || this.idLinea == 3 || this.idLinea == 5)) {

                if (this.bandera == 'editar') {
                    this.$refs.compFormularioItem.forEach(comp => {
                        areaTotalItem += Number(comp.registro.area);
                        cantidadTotalItem += Number(comp.registro.cantidad);
                    });

                }else {

                    if (this.estado == true) {
                        this.detallesItem.forEach(item => {
                            areaTotalItem += Number(item.area);
                            cantidadTotalItem += Number(item.cantidad);
                        });
                    }

                }
                
            } else {
                cantidadTotalItem = this.registro.cantidad;
            }
            
            const totalesItem = {
                referenciaItem: this.item.campo6,
                areaTotalItem: areaTotalItem,
                cantidadTotalItem: cantidadTotalItem,
            }

            console.warn(JSON.stringify(totalesItem));

            return totalesItem;
        }
    },
    computed: {
        idSeguimientoUI() {
            this.bandera = vue_ingenierias.bandera;
            return this.idui;
        },
        informacionItem() {
            let registro = {
                areaTotal: this.item.campo16,
                cantidadTotal: this.item.campo14,
                precioUnitario: this.item.campo18,
                precioTotal: this.item.campo20,
                precioMetro: this.item.campo22,
            };
            return registro;
        },
        saldoArea() {
            return this.item.saldoM2;
        },
        vidrios() {
            // alert(1);
            if (this.bandera == "editar") {
                this.mostrarSelMultiple = 1;
                // $("#contenedor_select" + this.idSeguimientoUI).css("display", "");
            }
            return this.item.campo24;
        },
        randomColor() {
            var randomNumber = Math.floor(Math.random() * 2) + 1;
            if (randomNumber == 1) {
                var clase = "danger";
            } else {
                var clase = "warning";
            }
            return clase;
        },
        randomColor2() {
            var randomNumber = Math.floor(Math.random() * 10) + 1;
            if (randomNumber == 1) {
                var clase = "danger";
            } else if (randomNumber == 2) {
                var clase = "success";
            } else if (randomNumber == 3) {
                var clase = "dark";
            } else if (randomNumber == 4) {
                var clase = "primary";
            } else if (randomNumber == 5) {
                var clase = "info";
            } else if (randomNumber == 6) {
                var clase = "secondary";
            } else {
                var clase = "warning";
            }
            return clase;
        },
        idLinea() {
            return vue_ingenierias.registroRadicadoData.idLinea;
        },
    },
    props: ["item", "idui", "adjuntosop", "estadoradicado", "sololectura"],
    mounted() {
        this.mostrarTotales();
        this.MostrarOrdenRadicacion();
        $("#sel_multiple" + this.idSeguimientoUI).select2();
        this.ListarDetallesItem();
        var id_item = this.idSeguimientoUI;
        this.botonMostrar = vue_ingenierias.botonMostrar;
        setTimeout(() => {
            switch (this.botonMostrar) {
                case "Ver":
                    $(".accion").prop("disabled", true);
                    break;
                default:
                    $(".accion").prop("disabled", false);
                    this.botonMostrar = "Mostrar";
                    break;
            }
        }, 1000);
        // SOlo listar los vidrios si es linea ventaneria!!.
        let idLinea = vue_ingenierias.registroRadicadoData.idLinea;
        if (idLinea == 1 || idLinea == 3) {
            this.ListarVidriosItem();
        }
        $("#sel_multiple" + this.idSeguimientoUI).select2();
        // ========= GUARDAR CAMBIOS DE LOS VIDRIOS SELECCIONADOS EN EL ITEM ========= //
        const selectElement = $(`#sel_multiple${this.idSeguimientoUI}`);
        // Configurar select2 en el elemento select
        selectElement.select2();
        // Obtener los valores seleccionados inicialmente
        const initialSelection = selectElement.val();
        // Guardar los valores seleccionados en una variable
        let selectedValues = initialSelection ? initialSelection.slice() : [];
        // Manejar el evento change del select para actualizar los valores seleccionados
        selectElement.on("change", function () {
            selectedValues = selectElement.val() || [];
            // var valores = JSON.stringify(selectedValues)
            var registroVidrios = {
                idRadicado: vue_ingenierias.registroRadicado.id,
                idItem: id_item,
                vidrios: selectedValues,
            };
            // alert(registroVidrios.idItem);
            // return false;
            vue_global.ajax_peticion("ActualizarVidrios", registroVidrios, [
                (respuesta) => {},
            ]);
        });
        // ========= FIN GUARDAR CAMBIOS DE LOS VIDRIOS SELECCIONADOS EN EL ITEM ========= //
        // this.agregarArea();
        this.mostrarArea();
        // this.validarSaldoArea();
        // if (this.bandera == "editar") {
        //     $("#contenedor_select" + this.idSeguimientoUI).css("display", "");
        // }
        setTimeout(() => {
            this.TraerEstadoItem();
            if (this.bandera == "ver") {
                // $('#tarjeta_radicado_'+this.idSeguimientoUI).css("display", "");
                this.idLineaContrato =
                    vue_ingenierias.registroRadicadoData.idLinea;
            } else {
                $("#contenedor_select" + this.idSeguimientoUI).css(
                    "display",
                    ""
                );
            }
        }, 1000);

        $(".dropify").dropify({
            messages: {
                default: "suelta un archivo aquí o haz clic",
                replace: " suelta un archivo aquí o haz clic para reemplazar",
                remove: "Eliminar",
                error: "Ups, ocurrió un error.",
            },
        });

        $("#sel_responsable_revisa" + this.idSeguimientoUI).select2({
            dropdownParent: $("#ModalResponsableRevisar"+ this.idSeguimientoUI),
        });

        this.usuariosIngenieria = vue_ingenierias.usuariosIngenieria;

        this.Tipouser = vue_ingenierias.Tipouser

    },

    template: /* vue-html */`
    <div class="">
        <div class="modal fade" :id="'ModalResponsableRevisar' + idSeguimientoUI" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalgridLabel">Finalizar {{idSeguimientoUI}}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    
                            <div class="row ">
                            
                                <div class="col-md-12">
                                
                                        <label for="txt_nombre_obra" class="form-label">Seleccione encargado de ok ingeniería</label>
                                        <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                            <select :id="'sel_responsable_revisa' + idSeguimientoUI" class="select2Revisa form-control custom-select " style="width:100%; height:36px !important;">
                                                <option value="0">Seleccione...</option>
                                                <option v-for="reg in usuariosIngenieria" :value="reg.id">
                                                    {{ reg.name }}
                                                </option>   
                                            
                                            </select>
                                        </div>
                                
                                </div>
                            </div>
                    
                    </div>
                    <div class="modal-footer">  
                        <button class="btn btn-sm btn-success" @click="FinalizarActividadIngenieria()" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                        <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card team-box" style="background-color: #ffff;" :class="{ 'text-muted alert-danger alert-border-left': estado == false, 'card team-box alert-success alert-border-left': item.finalizoTarea == 1}"   :id="'tarjeta_radicado_'+idSeguimientoUI" v-if="idLinea != 2">
            <div class="accordion-item border-0">
                <div class="accordion-header" id="headingFour" :class="{'alert-danger alert-border-left': superaSaldoM2}">
                    <a class="accordion-button p-2 shadow-none" data-bs-toggle="collapse" :href="'#collapseFour'+idSeguimientoUI" aria-expanded="true" @click="cambiarIconoFlecha()">
                        <div class="row align-items-center team-row pt-2 w-100">
                            <div class="row px-4">
                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-3">
                                            <strong>Item:&nbsp;</strong>
                                            <span v-text="item.campo2">1</span>
                                        </div>
                                        <div class="col-8 px-4 d-flex">
                                            <strong>Serie:&nbsp;</strong>
                                            <p v-text="item.campo4" class="text-truncate mb-0">FACHADA FLOTADA SISTEMA CW50</p>
                                        </div>
                                        <div class="col-1 d-flex justify-content-end">
                                            <a>
                                                <i :id="'iconoFlecha'+idSeguimientoUI" v-bind:class="this.estadoFlecha ? 'las la-angle-up':'las la-angle-down'"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">
                                            <strong>Tipo:&nbsp;</strong>
                                            <span v-text="item.campo6">FF-1:FF-2</span>
                                        </div>
                                        <div class="col-9 px-4 d-flex">
                                            <strong>Ubicación:&nbsp;</strong>
                                            <p v-text="item.campo8" class="text-truncate mb-0">Piso 3 a piso 3 parcial</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div :id="'collapseFour'+idSeguimientoUI" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                    <div class="accordion-body px-4">
                        <div class="row">
                            <div class="col-12">
                                <div class="row border-top-dashed border-top pt-2">
                                    <div class="col-3">
                                        <strong>L: </strong>
                                        <span v-text="formatear_numeros(item.campo10)">4.320 X</span>
                                    </div>
                                    <div class="col-5">
                                        <strong>Cantidad: </strong>
                                        <span v-text="formatear_numeros(item.campo14)">1</span>
                                    </div>
                                    <div class="col-4">
                                        <strong>Precio $/m2: </strong>
                                        $ <span v-text="formatear_numeros(item.campo22)"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <strong>H: </strong>
                                        <span v-text="formatear_numeros(item.campo12)">23.310</span>
                                    </div>
                                    <div class="col-5">
                                        <strong>Saldo Cant: </strong>
                                        <span v-text="formatear_numeros(item.saldoCantidadItem)"></span>
                                    </div>
                                    <div class="col-4">
                                        <strong>Precio Unitario: </strong>
                                        $ <span v-text=" formatear_numeros(item.campo18)"></span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                                    <div class="col-3">
                                        <strong>Área: </strong>
                                        <span v-text="formatear_numeros(item.campo16)">100,70</span>
                                    </div>
                                    <div class="col-5">
                                        <strong>Saldo m2: </strong>
                                        <span v-text="formatear_numeros(item.saldoM2Item)"></span>
                                    </div>
                                    <div class="col-4">
                                        <strong>Precio Total:</strong>
                                        $ <span v-text="formatear_numeros(item.campo20)"> </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong>Descripción</strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.campo26">[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176) FIJOS Y (36)
                                    CORREDERAS TOSCANA
                                    DISEÑO
                                    (XO) CON ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong>Vidrio</strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9" :id="'contenedor_select'+idSeguimientoUI" style="display: none">
                                <div class="form-group">
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select :id="'sel_multiple'+idSeguimientoUI" class="form-control custom-select" name="states[]" multiple="multiple">
                                            <option :value="reg" v-for="reg in VidriosSeleccionados" selected >
                                                {{reg}}
                                            </option>
                                            <option :value="item" v-for="item in vidriosItem">
                                                {{item}}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9" v-if="this.bandera == 'ver'">
                                <span v-text="vidriosVista">LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC, LAMINADO
                                    CRUDO INCOLORO 4MM + PVB
                                    TRASLUCENT WHITE 0.38 + INCOLORO 4MM BPM</span>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong>Color</strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9" v-if="this.bandera == 'ver' || !this.estado">
                                <span v-text="item.color">COLOR ALUMINIO</span>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3" v-if="item.campo28 != null">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong>Observación</strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.campo28">[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176) FIJOS Y (36)
                                    CORREDERAS TOSCANA
                                    DISEÑO
                                    (XO) CON ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                            </div>
                        </div>

                        <div class="row pb-2 mb-2" v-if="item.linea_8">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong >Color</strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.linea_8"></span>
                            </div>
                        </div>
                        <!--v-if="bandera != 'ver'"-->
                        <div class="row mb-3 mt-3" v-if="bandera != 'ver'">
                            <div class="col-3" style="padding-right: 15px; padding-left: 20px">
                                <label>Cantidad</label>
                            </div>
                            <div class="col-3" style="padding-right: 15px">
                                <label>Largo</label>
                            </div>
                            <div class="col-3" style="padding-right: 15px">
                                <label>Alto</label>
                            </div>
                            <div class="col-3 d-flex justify-content-between align-items-center mb-2" style="padding-right: 10px">
                                <label>Área</label>
                                <button @click="CrearDetalleItem()" v-if="!sololectura" class="btn btn-sm btn-soft-info" style="margin-right: 13px">
                                    Agregar<i class="bx bx-plus"></i>
                                </button>
                            </div>
                            <formulario-radicacion v-for="reg in detallesItem" 
                                v-bind:key="reg.id"
                                v-bind:idui="reg.id"
                                v-bind:data = reg
                                v-bind:bandera = "bandera"
                                v-bind:item = item
                                @listarDetallesItem = "onListarDetallesItem"
                                @validarSaldoItem = "validarSaldo"
                                @calcularTotalesItem = "calcularTotales"
                            ></formulario-radicacion>
                        </div>
                        <div class="row mb-3 border-bottom-dashed border-bottom py-3" v-if="bandera == 'ver'">
                            <table class="table table-sm table-hover table-nowrap align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3" scope="col">#</th>
                                        <th class="px-3" scope="col">Cantidad</th>
                                        <th class="px-3" scope="col">Largo</th>
                                        <th class="px-3" scope="col">Alto</th>
                                        <th class="px-3" scope="col">Área</th>
                                        <th class="px-3" scope="col">Notas</th>
                                        <!--<th class="px-3 text-center" scope="col" v-if="estadoradicado == 7 || estadoradicado == 4 || Tipouser == 'admin'">Acciones</th>-->
                                    </tr>
                                </thead> 
                                <tbody>
                                    <tr v-for="(reg, index) in detallesItem">
                                        <td class="px-3" v-text="index + 1"></td>
                                        <td class="px-3" v-text="formatear_numeros(reg.cantidad)"></td>
                                        <td class="px-3" v-text="formatear_numeros(reg.largo)"></td>
                                        <td class="px-3" v-text="formatear_numeros(reg.alto)"></td>
                                        <td class="px-3" v-text="formatear_numeros(reg.area)"></td>
                                        <td class="px-3" v-text="reg.notas"></td>
                                        <!--<td class="text-center">
                                            <button class="btn  btn-sm" :class="[reg.orden_produccion ? 'btn-success' : 'btn-soft-info', 'btn-sm']" @click="abrirModalOP(reg.id)" v-if="(estadoradicado == 4 && estado == true && reg.estado && Tipouser == 'auxiliaringenieria') || Tipouser == 'admin'">OP</button>
                                            <button class="btn  btn-sm btn-soft-danger" @click="AnularDetalleItem(reg.id)" v-if="reg.estado && estadoradicado == 7"> <i class="ri-indeterminate-circle-line" ></i></button>
                                            <div v-if="!reg.estado && estadoradicado == 7">
                                                <span class="text-danger d-block p-1 px-2">
                                                    <i class="ri-indeterminate-circle-line align-bottom me-1"></i> Anulado
                                                </span>
                                            </div>
                                        </td> -->
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row mb-3 mt-3">
                            <div class="accordion custom-accordionwithicon" :id="'accordionBordered' + idSeguimientoUI">
                                <div class="accordion-item mt-2">
                                    <h2 class="accordion-header" :id="'accordionborderedExample2' + idSeguimientoUI" >
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_borderedExamplecollapse2' + idSeguimientoUI" aria-expanded="false" :aria-controls="'accor_borderedExamplecollapse2' + idSeguimientoUI">
                                            Orden de Radicación
                                            <span class="badge border border-info text-info" style="margin-left: 15px" v-if="registroOrdenRadicacion.checkAbreHacia > 0 && registroOrdenRadicacion.checkAlfajia > 0 && registroOrdenRadicacion.checkDesague > 0 && registroOrdenRadicacion.checkVano > 0 && registroOrdenRadicacion.checkPisaVidrio > 0 && registroOrdenRadicacion.cerradura && registroOrdenRadicacion.longitudManija">Terminado</span>
                                            <span class="badge border border-danger text-danger" style="margin-left: 15px" v-else>Pendiente</span>
                                        </button>
                                    </h2>
                                    <div :id="'accor_borderedExamplecollapse2' + idSeguimientoUI" class="accordion-collapse collapse show" :aria-labelledby="'accordionborderedExample2' + idSeguimientoUI" :data-bs-parent="'#accordionBordered' + idSeguimientoUI">
                                        <div class="accordion-body">
                                            <div class="row mb-2 mt-3">
                                                <div class="col-4">
                                                    <div class="form-gropup">
                                                        <h6 class="mb-1 fw-semibold mx-1">Visto por</h6> 
                                                        <!-- Base Radios -->
                                                        <div class="d-flex">
                                                            <div class="form-check mb-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault11' + idSeguimientoUI" :id="'flexRadioDefault11' + idSeguimientoUI" value="1" v-model="registroOrdenRadicacion.checkVistoPor" @change="GuardarOrdenRadicacion()"   :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault11' + idSeguimientoUI">
                                                                    Fuera
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault11' + idSeguimientoUI" value="2" :id="'flexRadioDefault12' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkVistoPor" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault12' + idSeguimientoUI">
                                                                    Dentro
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault11' + idSeguimientoUI" value="3" :id="'flexRadioDefault60' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkVistoPor" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault60' + idSeguimientoUI">
                                                                    N/A
                                                                </label>
                                                            </div>

                                                            <p class="text-uppercase mx-2" v-if="registroOrdenRadicacion.checkVistoPor == 1 && bandera == 'ver'">FUERA</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkVistoPor == 2 && bandera == 'ver'">DENTRO</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkVistoPor == 3 && bandera == 'ver'">N/A</p>
                                                        
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-gropup">
                                                        <h6 class="mb-1 fw-semibold mx-1">Medido por</h6> 
                                                        <!-- Base Radios -->
                                                        <div class="d-flex">
                                                            <div class="form-check mb-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault12' + idSeguimientoUI" :id="'flexRadioDefault13' + idSeguimientoUI" value="1" v-model="registroOrdenRadicacion.checkMedidoPor" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault13' + idSeguimientoUI">
                                                                    Fuera
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault12' + idSeguimientoUI" value="2" :id="'flexRadioDefault14' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkMedidoPor" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault14' + idSeguimientoUI">
                                                                    Dentro
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault12' + idSeguimientoUI" value="3" :id="'flexRadioDefault61' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkMedidoPor" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault61' + idSeguimientoUI">
                                                                    N/A
                                                                </label>
                                                            </div>

                                                            <p class="text-uppercase mx-2" v-if="registroOrdenRadicacion.checkMedidoPor == 1 && bandera == 'ver'">FUERA</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkMedidoPor == 2 && bandera == 'ver'">DENTRO</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkMedidoPor  == 3 && bandera == 'ver'">N/A</p>
                                                        
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-4">
                                                    <div class="form-gropup">
                                                        <h6 class="mb-1 fw-semibold mx-1">Abre hacia</h6> 
                                                        <!-- Base Radios -->
                                                        <div class="d-flex">
                                                            <div class="form-check mb-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault1' + idSeguimientoUI" :id="'flexRadioDefault1' + idSeguimientoUI" value="1" v-model="registroOrdenRadicacion.checkAbreHacia"  @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault1' + idSeguimientoUI">
                                                                    Fuera
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault1' + idSeguimientoUI" value="2" :id="'flexRadioDefault2' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkAbreHacia" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault2' + idSeguimientoUI">
                                                                    Dentro
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault1' + idSeguimientoUI" value="3" :id="'flexRadioDefault62' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkAbreHacia" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault62' + idSeguimientoUI">
                                                                    N/A
                                                                </label>
                                                            </div>

                                                            <p class="text-uppercase mx-2" v-if="registroOrdenRadicacion.checkAbreHacia == 1 && bandera == 'ver'">FUERA</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkAbreHacia == 2 && bandera == 'ver'">DENTRO</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkAbreHacia  == 3 && bandera == 'ver'">N/A</p>
                                                        
                                                        </div>
                                                    </div>
                                                </div>



                                                
                                                
                                            </div>

                                            <div class="row mt-3">
                                                
                                                <div class="col-4">
                                                    <div class="form-gropup">
                                                        <h6 class="mb-1 fw-semibold mx-1">Pisa vidrio por</h6> 
                                                        <!-- Base Radios -->
                                                        <div class="d-flex">
                                                            <div class="form-check mb-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault2' + idSeguimientoUI" value="1" :id="'flexRadioDefault3' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkPisaVidrio" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault3' + idSeguimientoUI">
                                                                    Fuera
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault2' + idSeguimientoUI" value="2" :id="'flexRadioDefault4' + idSeguimientoUI"  v-model="registroOrdenRadicacion.checkPisaVidrio" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault4' + idSeguimientoUI">
                                                                    Dentro
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault2' + idSeguimientoUI" value="3" :id="'flexRadioDefault63' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkPisaVidrio" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault63' + idSeguimientoUI">
                                                                    N/A
                                                                </label>
                                                            </div>

                                                            <p class="text-uppercase mx-2" v-if="registroOrdenRadicacion.checkPisaVidrio == 1 && bandera == 'ver'">FUERA</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkPisaVidrio == 2 && bandera == 'ver'">DENTRO</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkPisaVidrio  == 3 && bandera == 'ver'">N/A</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="form-gropup">
                                                        <h6 class="mb-1 fw-semibold mx-1">Vano</h6> 
                                                        <!-- Base Radios -->
                                                        <div class="d-flex">
                                                            <div class="form-check mb-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault3' + idSeguimientoUI" value="1" :id="'flexRadioDefault5' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkVano" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault5' + idSeguimientoUI">
                                                                    Concreto
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault3' + idSeguimientoUI" value="2" :id="'flexRadioDefault6' + idSeguimientoUI"  v-model="registroOrdenRadicacion.checkVano" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault6' + idSeguimientoUI">
                                                                    Est. Metalica
                                                                </label>
                                                            </div>

                                                            <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                <input class="form-check-input" type="radio" :name="'flexRadioDefault3' + idSeguimientoUI" value="3" :id="'flexRadioDefault64' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkVano" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                <label class="form-check-label" :for="'flexRadioDefault64' + idSeguimientoUI">
                                                                    N/A
                                                                </label>
                                                            </div>

                                                            <p class="text-uppercase mx-2" v-if="registroOrdenRadicacion.checkVano == 1 && bandera == 'ver'">CONCRETO</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkVano == 2 && bandera == 'ver'">EST. METALICA</p>
                                                            <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkVano  == 3 && bandera == 'ver'">N/A</p>
                                                        
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div class="d-flex">
                                                        <div class="form-gropup">
                                                            <h6 class="mb-1 fw-semibold mx-1">Desagüe</h6> 
                                                            <!-- Base Radios -->
                                                            <div class="d-flex">
                                                                <div class="form-check mb-2" v-if="bandera != 'ver'">
                                                                    <input class="form-check-input" type="radio" :name="'flexRadioDefault4' + idSeguimientoUI" value="1" :id="'flexRadioDefault7' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkDesague" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                    <label class="form-check-label" :for="'flexRadioDefault7' + idSeguimientoUI">
                                                                        Si
                                                                    </label>
                                                                </div>

                                                                <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                    <input class="form-check-input" type="radio" :name="'flexRadioDefault4' + idSeguimientoUI" value="2" :id="'flexRadioDefault8' + idSeguimientoUI"  v-model="registroOrdenRadicacion.checkDesague" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                    <label class="form-check-label" :for="'flexRadioDefault8' + idSeguimientoUI">
                                                                        No
                                                                    </label>
                                                                </div>

                                                                <p class="text-uppercase mx-2" v-if="registroOrdenRadicacion.checkDesague == 1 && bandera == 'ver'">SI</p>
                                                                <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkDesague == 2 && bandera == 'ver'">NO</p>
                                                                <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkDesague  != 1 && registroOrdenRadicacion.checkDesague != 2 && bandera == 'ver'">N/A</p>
                                                            
                                                            </div>
                                                        </div>


                                                        <div class="form-gropup" style="margin-left: 30px">
                                                            <h6 class="mb-1 fw-semibold mx-1">Alfajía</h6> 
                                                            <!-- Base Radios -->
                                                            <div class="d-flex">
                                                                <div class="form-check mb-2" v-if="bandera != 'ver'">
                                                                    <input class="form-check-input" type="radio" :name="'flexRadioDefault5' + idSeguimientoUI" value="1" :id="'flexRadioDefault9' + idSeguimientoUI" v-model="registroOrdenRadicacion.checkAlfajia" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                    <label class="form-check-label" :for="'flexRadioDefault9' + idSeguimientoUI">
                                                                        Si
                                                                    </label>
                                                                </div>

                                                                <div class="form-check mx-2" v-if="bandera != 'ver'">
                                                                    <input class="form-check-input" type="radio" :name="'flexRadioDefault5' + idSeguimientoUI" value="2" :id="'flexRadioDefault10' + idSeguimientoUI"  v-model="registroOrdenRadicacion.checkAlfajia" @change="GuardarOrdenRadicacion()" :disabled="bandera == 'ver'">
                                                                    <label class="form-check-label1" :for="'flexRadioDefault10' + idSeguimientoUI">
                                                                        No
                                                                    </label>
                                                                </div>

                                                                <p class="text-uppercase mx-2" v-if="registroOrdenRadicacion.checkAlfajia == 1 && bandera == 'ver'">SI</p>
                                                                <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkAlfajia == 2 && bandera == 'ver'">NO</p>
                                                                <p class="text-uppercase mx-2" v-else-if="registroOrdenRadicacion.checkAlfajia  != 1 && registroOrdenRadicacion.checkAlfajia  != 2 && bandera == 'ver'">N/A</p>
                                                            </div>
                                                        </div>


                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row mt-3">
                                                <div class="col-2 mt-2">
                                                    <div class="form-group">
                                                        <h6 class="mb-1 fw-semibold">Cerradura</h6> 
                                                        <input type="text" class="form-control accion" v-model="registroOrdenRadicacion.cerradura" @change="GuardarOrdenRadicacion()" v-if="bandera != 'ver'">
                                                        <p class="text-uppercase mx-1" v-text="(registroOrdenRadicacion.cerradura)" v-else>LIQUID FORT</p>
                                                    </div>
                                                
                                                </div>


                                                <div class="col-2 mt-2">
                                                    <div class="form-group">
                                                        <h6 class="mb-1 fw-semibold">Altura Manija</h6> 
                                                        <input type="text" class="form-control accion" v-model="registroOrdenRadicacion.longitudManija" @change="GuardarOrdenRadicacion()" v-if="bandera != 'ver'">
                                                        <p class="text-uppercase mx-1" v-text="registroOrdenRadicacion.longitudManija" v-else></p>
                                                    </div>
                                                
                                                </div>

                                                <div class="col-8">
                                                    <div class="form-group">
                                                        <h6 class="mb-1 fw-semibold">Observaciones</h6> 
                                                        <textarea class="form-control" cols="30" rows="2" v-model="registroOrdenRadicacion.observaciones" @change="GuardarOrdenRadicacion()" v-if="bandera != 'ver'"></textarea>
                                                        <p class="text-uppercase mx-1" v-text="registroOrdenRadicacion.observaciones" v-else>FORMATO 3/40 VIDRIO CON LIQUID FORT</p>
                                                    </div>
                                                </div>
                                            
                                            </div>


                                            <!--<div class="row mt-3">
                                                <div class="form-group">
                                                    <h6 class="mb-1 fw-semibold">Observaciones</h6> 
                                                    <textarea class="form-control" cols="30" rows="2" v-model="registroOrdenRadicacion.observaciones" @change="GuardarOrdenRadicacion()" v-if="bandera != 'ver'"></textarea>
                                                    <p class="text-uppercase mx-1" v-text="registroOrdenRadicacion.observaciones" v-else>FORMATO 3/40 VIDRIO CON LIQUID FORT</p>
                                                </div>
                                            </div>-->


                                        </div> 
                                    </div>
                                </div>
                            </div>
                        
                        
                        </div>
                        <div class="row mb-3" v-if="bandera == 'editar'">
                            <div class="col-lg-6">
                                <div class="form-check card-radio">
                                    <input :id="'check_liquidacion01'+idSeguimientoUI" :name="'check_liquidacion'+idSeguimientoUI" type="radio" class="form-check-input"
                                        value="1" v-model="radioTipoPago" @change="handleRadioPagos" v-bind:disabled="this.item.tipoLiquidacion != 0">
                                    <label class="form-check-label" :for="'check_liquidacion01'+idSeguimientoUI">
                                        <span class="fs-20 float-end mt-2 text-wrap d-block fw-semibold" v-text="' $ ' + formatear_numeros(valorItemxArea)">0</span>
                                        <span class="fs-14 mb-1 text-wrap d-block">Valor m2</span>
                                        <span class="text-muted fw-normal text-wrap d-block">Clic para liquidar por m2</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-check card-radio">
                                    <input :id="'check_liquidacion02'+idSeguimientoUI" :name="'check_liquidacion'+idSeguimientoUI" type="radio" class="form-check-input"
                                        value="2" v-model="radioTipoPago" @change="handleRadioPagos" v-bind:disabled="this.item.tipoLiquidacion != 0">
                                    <label class="form-check-label" :for="'check_liquidacion02'+idSeguimientoUI">
                                        <span class="fs-20 float-end mt-2 text-wrap d-block fw-semibold" v-text="' $ ' + formatear_numeros(valorItemxCantidad)">0</span>
                                        <span class="fs-14 mb-1 text-wrap d-block">Valor Cantidad</span>
                                        <span class="text-muted fw-normal text-wrap d-block">Clic para liquidar por cantidad</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-1" v-if="superaSaldoM2">
                            <div class="alert alert-danger alert-border-left alert-dismissible fade shadow show" role="alert">
                                <i class="ri-error-warning-line me-3 align-middle"></i>
                                <strong>Alerta</strong> - La cantidad radicada es superior a la contratada
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="row align-items-center gy-3">
                    <div class="col-sm">
                        <div class="d-flex flex-wrap my-n1">
                            <div v-if="estado == true && estadoradicado == 7 && item.finalizoTarea == 0">
                                <a href="#" class="link-success d-block p-1 px-2" @click="AbrirModalFinalizarActividad()">
                                    <i class=" ri-checkbox-circle-line align-bottom me-1"></i> Finalizar
                                </a>
                            </div>
                            <div v-if="estado == true && item.finalizoTarea == 0 && !sololectura && (Tipouser == 'admin' || Tipouser == 'ingenieria' || Tipouser == 'lideringenieria' || Tipouser == 'asistentecomercial' || Tipouser == 'liderproduccion' || Tipouser == 'asistenteproduccion')">
                                <a href="#" class="link-danger d-block p-1 px-2" @click="Anular()">
                                    <i class="ri-indeterminate-circle-line align-bottom me-1"></i> Anular
                                </a>
                            </div>

                            <div v-if="!estado">
                                <span class="text-danger d-block p-1 px-2">
                                    <i class="ri-indeterminate-circle-line align-bottom me-1"></i> Anulado
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-auto px-5">
                        <div class="d-flex align-items-center gap-2 text-muted" v-if="this.bandera == 'ver'">
                            <div>Total :</div>
                            <h5 class="fs-14 mb-0">$
                                <span class="product-line-price" v-if="item.tipoLiquidacion==1">{{formatear_numeros(item.valorxM2)}}</span>
                                <span class="product-line-price" v-else-if="item.tipoLiquidacion==2">{{formatear_numeros(item.valorxCantidad)}}</span>
                                <span class="product-line-price" v-else>0</span>
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card team-box" v-if="idLinea == 2">
            <div class="card-body px-4">
                <div class="row align-items-center team-row">
                    <div class="row">
                        <div class="col-1">
                            <strong >Item</strong>
                            <span v-text="item.campo2">1</span>
                        </div>
                        <div class="col-2">
                            <strong >Código</strong>
                            <span v-text="item.campo6">CODIGO ARKETIPO</span>
                        </div>
                        <div class="col-2">
                            <strong>Cantidad</strong>
                            <span v-text="item.campo14">CANTIDAD</span>
                        </div>
                        <div class="col-3">
                            <strong>Precio Unit.</strong>
                            <span v-text="formatear_numeros(item.campo18)">PRECIO UNITARIO</span>
                        </div>
                        <div class="col-3">
                            <strong>Precio Total.</strong>
                            <span v-text="formatear_numeros(item.campo20)"></span>
                        </div>
                        <div class="col-1">
                            <div v-if="!sololectura && (Tipouser == 'admin' || Tipouser == 'ingenieria' || Tipouser == 'lideringenieria' || Tipouser == 'asistentecomercial' || Tipouser == 'liderproduccion' || Tipouser == 'asistenteproduccion')">
                                <a href="#" class="link-danger d-block p-1 px-2" @click="Anular()">
                                    <i class="ri-indeterminate-circle-line align-bottom me-1"></i> Anular
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
`,
});