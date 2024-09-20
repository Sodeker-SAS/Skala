var vue_base_ordenes_produccion = new Vue({
    el: "#app",
    provide() {
        return {
            cambiarEstadoOrden: this.cambiarEstadoOrden,
            ListarBaseOrdenesProduccionDetallado: this.ListarBaseOrdenesProduccionDetallado,
        }
    },
    data: {
        registroRadicadoData: {},
        ordenesProduccion: [], // Lista de ordenes de producción detallado
        ordenProduccionSeleccionada: {}, // Orden de producción seleccionada para ver detalles
        adjuntosIngenieria: [], // Lista de adjuntos de ingeniería de la orden de producción seleccionada
        adjuntosPlanosProduccion: [], // Lista de adjuntos de planos de producción de la orden de producción seleccionada
        adjuntosConsolidadoAccesorios: [], // Lista de adjuntos de consolidado de accesorios de la orden de producción seleccionada
        adjuntosConsolidadoAluminio: [], // Lista de adjuntos de consolidado de aluminio de la orden de producción seleccionada
        adjuntosConsolidadoCristal:[], // Lista de adjuntos de consolidado de cristal de la orden de producción seleccionada

        ordenesProduccionAgrupado: [], // Lista de ordenes de producción agrupado
        ordenProduccionAgrupadoSeleccionada: {}, // Orden de producción agrupado seleccionada para ver detalles

        registroControlPintura: {
            fecha: '06 Sept, 2024',
            cantidad: '',
        },

        controlesPintura: [],

        estadosActividadClass: {
            pendiente: "bg-light text-body",
            en_proceso: "bg-warning text-light",
            finalizado: "bg-success text-light",
        },

        estadosGeneralClass: {
            pendiente: "alert-light alert-border-left",
            en_proceso: "alert-warning alert-border-left",
            finalizado: "alert-success alert-border-left",
        },
        cantidarOrdenesProduccion: 0,
        pagina: 1,
        limit: 10, // Número de registros por página
        paginaActual: 0,
        totalPaginas: 0,
        totalPaginasAgrupado: 0,
        cantidadRegistrosAgrupados: 0,

    },
    methods: {
        ListarBaseOrdenesProduccionDetallado() {
            vue_global.ajax_peticion("ListarBaseOrdenesProduccion", null, [
                (respuesta) => {
                    this.cantidarOrdenesProduccion = respuesta.cantidadTotalOrdenesProduccion;
                    this.ordenesProduccion = respuesta.base_ordenes_produccion;
                    this.ordenesProduccion = this.chunkArray(respuesta.base_ordenes_produccion, this.limit);
                    this.totalPaginas = this.ordenesProduccion.length;
                }
            ])
            
        },

        ListarBaseOrdenesProduccionAgrupado(){
            vue_global.ajax_peticion("ListarBaseOrdenesProduccionAgrupado", null, [
                (respuesta) => {
                    this.ordenesProduccionAgrupado = respuesta.ordenes_pintura;
                    this.cantidadRegistrosAgrupados = respuesta.ordenes_pintura.length;
                    this.ordenesProduccionAgrupado = this.chunkArray(respuesta.ordenes_pintura, this.limit);
                    this.totalPaginasAgrupado = this.ordenesProduccionAgrupado.length;
                }
            ])
        },

        // funcion para separar los registros en grupos de acuerdo al tamaño de la pagina
        chunkArray(array, size) {
            const chunkedArr = [];
            for (let i = 0; i < array.length; i += size) {
                chunkedArr.push(array.slice(i, i + size));
            }
            return chunkedArr;
        },

        // funcion para cambiar de pagina
        cambiarPagina(tipoCambio) {
            switch (tipoCambio) {
                case 'primera':
                    this.paginaActual = 0;
                    break;
                case 'anterior':
                    if (this.paginaActual > 0) {
                        this.paginaActual--;
                    }
                    break;
                case 'siguiente':
                    if (this.paginaActual < this.totalPaginas - 1) {
                        this.paginaActual++;
                    }
                    break;
                case 'ultima':
                    this.paginaActual = this.totalPaginas - 1;
                    break;
                default:
                    break;
            }
        },

        seleccionarOrdenProduccion(idOrden){
            this.ordenProduccionSeleccionada = this.ordenesProduccion[this.paginaActual].find(orden => orden.id == idOrden);
            this.listarAdjuntosIngenieria();
        },

        estadoGeneralOrden(estado_pintura, estado_corte, estado_troquelado, estado_ensamble, estadoGeneral) {
            if (!estado_pintura && !estado_corte && !estado_troquelado && !estado_ensamble) {
                estado = 'pendiente';
            } else if ((estado_pintura || estado_corte || estado_troquelado || estado_ensamble) && estadoGeneral != 3) {
                estado = 'en_proceso';
            }
            
            if (estadoGeneral == 3) {
                estado = 'finalizado';
            }

            return this.estadosGeneralClass[estado];
        },

        listarAdjuntosIngenieria() {

            if (this.adjuntosIngenieria.length > 0) {
                return;
            }

            const registro = {
                idItemRadicado: this.ordenProduccionSeleccionada.id_item_radicado
            };

            vue_global.ajax_peticion("ListarAdjuntosIngenieriaOrdenProduccion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {

                        if (respuesta.adjuntosIngenieria.length == 0) {
                            return;
                        }

                        this.adjuntosIngenieria = respuesta.adjuntosIngenieria;
                        this.adjuntosIngenieria.forEach(adjunto => {
                            switch (adjunto.tipo_documento) {
                                case 2:
                                    this.adjuntosPlanosProduccion.push(adjunto);
                                    break;
                            
                                case 5:
                                    this.adjuntosConsolidadoAccesorios.push(adjunto);
                                    break;
                                case 6:
                                    this.adjuntosConsolidadoAluminio.push(adjunto);
                                    break;
                                case 7:
                                    this.adjuntosConsolidadoCristal.push(adjunto);
                                    break;
                            }
                        });
                    }
                }
            ]);
        },

        enviarOrdenProduccionDespacho() {
            const registro = {
                idOrdenProduccion: this.ordenProduccionSeleccionada.id
            };

            vue_global.ajax_peticion("EnviarOrdenProduccionDespacho", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        swal.fire({
                            title: 'Orden de producción enviada a despacho',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false
                        });

                        this.ordenesProduccion[this.paginaActual].forEach((orden) => {
                            if (orden.id == this.ordenProduccionSeleccionada.id) {
                                orden.estado = 3;
                            }
                        });
                    }
                }
            ]);
        },

        cambiarEstadoOrden(tipoEstado, estado, idOrden) {
            this.ordenesProduccion[this.paginaActual].forEach((orden) => {
                if (orden.id == idOrden) {
                    switch (tipoEstado) {
                        case 'pintura':
                            orden.estado_pintura = estado;
                            break;
                        case 'corte':
                            orden.estado_corte = estado;
                            break;
                        case 'troquelado':
                            orden.estado_troquelado = estado;
                            break;
                        case 'ensamble':
                            orden.estado_ensamble = estado;
                            break;
                        case 'general':
                            orden.estado = estado;
                            break;
                    }
                }
            });
        },

        completarConCeros(numero) {
            if (!numero) {
                return '000';
            }else {
                return numero.toString().padStart(3, '0');
            }
        },

        calcularCantidadDias(fecha) {
            // Obtener la fecha actual
            const fechaActual = new Date();
            
            // Convertir la fecha ingresada en un objeto Date
            const fechaIngresada = new Date(fecha);
            
            // Calcular la diferencia en milisegundos
            const diferenciaEnMilisegundos = Math.abs(fechaActual - fechaIngresada);
            
            // Convertir milisegundos a días
            const milisegundosPorDia = 1000 * 60 * 60 * 24;
            const diferenciaEnDias = Math.ceil(diferenciaEnMilisegundos / milisegundosPorDia);
            
            return diferenciaEnDias;
        },

        calcularArea(tipo, largo, alto, cantidad) {
            let area = 0;
            switch (tipo) {
                case 'unitario':
                    area = (largo * alto) / 1000000;
                    break;
                case 'total':
                    area = ((largo * alto) / 1000000) * cantidad;
                    break;
            }

            return this.formatear_numeros(area);
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        
        NavegarBase(dato){
            if (dato == 'agrupado') {
                $("#agrupado").css("display", "");
                $("#detallado").css("display", "none");
                this.ListarBaseOrdenesProduccionAgrupado();
            }

            if (dato == 'detallado') {
                $("#agrupado").css("display", "none");
                $("#detallado").css("display", "");
                this.ListarBaseOrdenesProduccionDetallado();
                
            }
        },

        seleccionarRegistroPintura(idRegistro){
            this.ordenProduccionAgrupadoSeleccionada = this.ordenesProduccionAgrupado[this.paginaActual].find(orden => orden.id == idRegistro);
            
        },

        AgregarPintura(){
            let registro = {
                fecha: this.registroControlPintura.fecha,
                cantidad: this.registroControlPintura.cantidad,
            }
            this.controlesPintura.push(registro);
            this.registroControlPintura.cantidad = '';
        },

        LimpiarRegistrosPintura(){
            this.controlesPintura = [];
            this.registroControlPintura.cantidad = '';
        }
        
    }, 

    computed: {
    }, 
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarBaseOrdenesProduccionDetallado();
    },
});
