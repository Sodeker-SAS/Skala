var vue_base_ordenes_produccion = new Vue({
    el: "#app",
    provide() {
        return {
            cambiarEstadoOrden: this.cambiarEstadoOrden,
            ListarBaseOrdenesProduccionDetallado: this.ListarBaseOrdenesProduccionDetallado,
            getOrdenesProduccion: () => this.ordenesProduccion // Hacer que sea dinámico
        }
    },
    data: {
        registroRadicadoData: {},
        ordenesProduccionSinPaginas: [], // Lista de ordenes de producción sin paginar
        ordenesProduccion: [], // Lista de ordenes de producción detallado
        ordenProduccionSeleccionada: {}, // Orden de producción seleccionada para ver detalles
        multiplesOrdenesSeleccionadas: [],
        adjuntosIngenieria: [], // Lista de adjuntos de ingeniería de la orden de producción seleccionada
        adjuntosPlanosProduccion: [], // Lista de adjuntos de planos de producción de la orden de producción seleccionada
        adjuntosConsolidadoAccesorios: [], // Lista de adjuntos de consolidado de accesorios de la orden de producción seleccionada
        adjuntosConsolidadoAluminio: [], // Lista de adjuntos de consolidado de aluminio de la orden de producción seleccionada
        adjuntosConsolidadoCristal:[], // Lista de adjuntos de consolidado de cristal de la orden de producción seleccionada

        ordenesProduccionAgrupado: [], // Lista de ordenes de producción agrupado
        ordenesProduccionAgrupadoSinPaginas: [], // Lista de ordenes de producción agrupado sin paginar
        ordenProduccionAgrupadoSeleccionada: {}, // Orden de producción agrupado seleccionada para ver detalles

        operariosCorte: [], // Lista de operarios de corte
        operariosTroquelado: [], // Lista de operarios de troquelado
        operariosEnsamble: [], // Lista de operarios de ensamble
        operariosSupervisores: [], // Lista de operarios supervisores

        // ! Reportes
        registrosReporteSemanal: [],
        registrosReporteSemanalSinPaginas: [],

        registroControlPintura: {
            fecha: '06 Sept, 2024',
            cantidad: '',
        },

        registroFiltro: {
            codigoRadicado: '',
            fecha: '',
            numeroOrden: '',
            actividad: '',
            sistema: ''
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

        mostrarFiltros: false,
        sinResultadosBusqueda: false,
        tipoVista: '',
        tipoUser: '',

        isReporte: false,
        tituloHeader: 'BASE ORDENES PRODUCCIÓN',

    },
    methods: {

        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                }
            ])
            
            setTimeout(() => {
                if (this.tipoUser == "supervisor_pintura") {
                    console.log("supervisor_pintura");
                    
                    this.tipoVista = 'agrupado';
                }else {
                    console.log("otro");
                    
                    this.tipoVista = 'detallado';
                }
                this.ListarBaseOrdenesProduccionDetallado();
                this.ListarBaseOrdenesProduccionAgrupado();
            }, 500);

        },

        AbrirOffcanvas() {
            // Selecciona el elemento del offcanvas
            const offcanvasElement = document.getElementById('offcanvasRight');
            
            // Crea una instancia de Bootstrap Offcanvas
            const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
            
            // Abre el offcanvas
            offcanvas.show();
        },

        ListarBaseOrdenesProduccionDetallado() {
            vue_global.ajax_peticion("ListarBaseOrdenesProduccion", null, [
                (respuesta) => {
                    this.cantidarOrdenesProduccion = respuesta.cantidadTotalOrdenesProduccion;
                    this.ordenesProduccion = respuesta.base_ordenes_produccion;
                    this.ordenesProduccionSinPaginas = respuesta.base_ordenes_produccion;
                    this.ordenesProduccion = this.chunkArray(respuesta.base_ordenes_produccion, this.limit);
                    this.totalPaginas = this.ordenesProduccion.length;
                    this.operariosCorte = respuesta.operariosCorte;
                    this.operariosTroquelado = respuesta.operariosTroquelado;
                    this.operariosEnsamble = respuesta.operariosEnsamble;
                    this.operariosSupervisores = respuesta.operariosSupervisores;
                    this.sinResultadosBusqueda = false;
                }
            ])
            
        }, 

        ListarBaseOrdenesProduccionAgrupado(){
            vue_global.ajax_peticion("ListarBaseOrdenesProduccionAgrupado", null, [
                (respuesta) => {
                    this.ordenesProduccionAgrupadoSinPaginas = respuesta.ordenes_pintura;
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
            if (this.multiplesOrdenesSeleccionadas.length > 0 || this.isReporte == true) {
                return false;
            }
            this.ordenProduccionSeleccionada = this.ordenesProduccion[this.paginaActual].find(orden => orden.id == idOrden);
            this.listarAdjuntosIngenieria();
            this.AbrirOffcanvas(); 
        },
        
        seleccionarMultiplesOrdenesProduccion(orden, tipo) {
            if (tipo == 'todos') {
                // Verificar si se seleccionaron todos los registros
                let estadoSeleccionTodos = $("#check-box-seleccionar-todos").is(":checked");
                // Si se seleccionaron todos los registros, se agregan todos los id a la lista de multiplesOrdenesSeleccionadas
                if (estadoSeleccionTodos) {
                    this.multiplesOrdenesSeleccionadas = [];
                    this.ordenesProduccion.forEach(pagina => {
                        pagina.forEach(orden => {
                            this.multiplesOrdenesSeleccionadas.push(orden); 
                        });
                    });
                } else {
                    this.multiplesOrdenesSeleccionadas = [];
                }
            } else if (tipo == 'individual'){
                const index = this.multiplesOrdenesSeleccionadas.indexOf(orden);
                if (index > -1) {
                    this.multiplesOrdenesSeleccionadas.splice(index, 1);
                }else{
                    this.multiplesOrdenesSeleccionadas.push(orden);
                }
            }
        },

        estadoGeneralOrden(estado_corte, estado_troquelado, estado_ensamble, estado_liquidacion_ensamble, estado_silicona, estado_calidad, estado_despacho, estadoGeneral) {
            if ((!estado_corte && !estado_troquelado && !estado_ensamble && !estado_liquidacion_ensamble && !estado_silicona && !estado_calidad && !estado_despacho) && estadoGeneral != 3) {
                estado = 'pendiente';
            } else if (( estado_corte || estado_troquelado || estado_ensamble || estado_liquidacion_ensamble || estado_silicona || estado_calidad || estado_despacho) && estadoGeneral != 3) {
                estado = 'en_proceso';
            }
            
            if (estadoGeneral == 3) {
                estado = 'finalizado';
            }

            return this.estadosGeneralClass[estado];
        },

        listarAdjuntosIngenieria() {
            this.adjuntosIngenieria = [];
            this.adjuntosPlanosProduccion = [];
            this.adjuntosConsolidadoAccesorios = [];
            this.adjuntosConsolidadoAluminio = [];
            this.adjuntosConsolidadoCristal = [];
            
            if (this.adjuntosIngenieria.length > 0) {
                return;
            }

            const registro = {
                idItemRadicado: this.ordenProduccionSeleccionada.id_item_radicado,
                idRadicado: this.ordenProduccionSeleccionada.id_radicado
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
            this.ordenesProduccion.forEach((orden) => {
                orden.forEach((orden) => {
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
                            case 'calidad':
                                orden.estado_calidad = estado;
                                break;
                        }
                    }
                });
            });
        },

        completarConCeros(numero) {
            if (!numero) {
                return '000';
            }else {
                return numero.toString().padStart(3, '0');
            }
        },

        calcularCantidadDias(fechaInicio, fechaFin) {
            if (!fechaInicio) {
                return '';
            }

            const fechaInicioDate = new Date(fechaInicio);
            const fechaFinDate = fechaFin ? new Date(fechaFin) : new Date();
            const diferenciaFechas = fechaFinDate - fechaInicioDate;
            const dias = Math.floor(diferenciaFechas / (1000 * 60 * 60 * 24));
            return dias;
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
                $("#card-ordenes-produccion-pc").css("display", "none");
                this.ListarBaseOrdenesProduccionAgrupado();
                this.tipoVista = 'agrupado';
            }

            if (dato == 'detallado') {
                $("#agrupado").css("display", "none");
                $("#card-ordenes-produccion-pc").css("display", "");
                this.ListarBaseOrdenesProduccionDetallado();
                this.tipoVista = 'detallado';
            }

            this.VerTodo();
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
        },

        configurarFlatpickr() {
            $('#fecha_filtro_ordenes').flatpickr(vue_global.configurarFlatpickr('range'));
        },

        filtrarOrdenes(filtroRapido = null) {
            const { codigoRadicado, fecha, numeroOrden, actividad, sistema } = this.registroFiltro;
            
            const cumpleFiltro = (orden, filtros) => {
                return (
                    (filtros.codigoRadicado ? orden.consecutivo_radicado.includes(filtros.codigoRadicado) : true) &&
                    (filtros.fecha ? this.filtrarPorFecha(orden.fecha_ok_ingenieria, filtros.fecha) : true) &&
                    (filtros.numeroOrden ? orden.orden_produccion.includes(filtros.numeroOrden) : true) &&
                    (filtros.sistema && filtros.sistema != '0' ? orden.sistema_produccion.includes(filtros.sistema) : true) &&
                    (filtros.actividad && filtros.actividad != '0' ? this.filtrarPorActividad(orden, filtros.actividad) : true)
                );
            };
        
            const actualizarResultados = (ordenesFiltradas) => {
                this.sinResultadosBusqueda = ordenesFiltradas.length === 0;
                this.ordenesProduccion = this.chunkArray(ordenesFiltradas, this.limit);
                this.totalPaginas = this.ordenesProduccion.length;
                this.cantidarOrdenesProduccion = ordenesFiltradas.length;
                this.paginaActual = 0;
            };
        
            if (!filtroRapido) {
                if (this.tipoVista === 'detallado') {
                    let ordenesFiltradas = this.ordenesProduccionSinPaginas.filter((orden) => cumpleFiltro(orden, this.registroFiltro));
        
                    if (ordenesFiltradas.length === 0) {
                        vue_global.ajax_peticion("FiltrarOrdenesProduccion", this.registroFiltro, [(respuesta) => {
                            ordenesFiltradas = respuesta.ordenesProduccion.filter((orden) => cumpleFiltro(orden, this.registroFiltro));
                            actualizarResultados(ordenesFiltradas);
                        }]);
                    } else {
                        actualizarResultados(ordenesFiltradas);
                    }
                } else if (this.tipoVista === 'agrupado') {
                    const radicadosFiltrados = this.ordenesProduccionAgrupadoSinPaginas.filter((orden) => codigoRadicado ? orden.consecutivo.includes(codigoRadicado) : true);
                    this.sinResultadosBusqueda = radicadosFiltrados.length === 0;
                    this.ordenesProduccionAgrupado = this.chunkArray(radicadosFiltrados, this.limit);
                    this.totalPaginas = this.ordenesProduccionAgrupado.length;
                    this.cantidadRegistrosAgrupados = radicadosFiltrados.length;
                    this.paginaActual = 0;
                }
            } else {
                let ordenesFiltradas;
                switch (filtroRapido) {
                    case 'todos':
                        ordenesFiltradas = this.ordenesProduccionSinPaginas;
                        actualizarResultados(ordenesFiltradas);
                        break;
                    case 'pendientes':
                        ordenesFiltradas = this.ordenesProduccionSinPaginas.filter((orden) => orden.estado !== 3);
                        this.registrosReporteSemanalSinPaginas = ordenesFiltradas;
                        actualizarResultados(ordenesFiltradas);
                        break;
                    default:
                        break;
                }
            }
        },        

        filtrarPorFecha(fechaOrden, rangoFecha) {
            if (!rangoFecha) return true;
        
            const [startDate, endDate] = rangoFecha.split(' to ').map(date => new Date(date));
            const fechaOrdenDate = new Date(fechaOrden);
        
            if (endDate) {
                return fechaOrdenDate >= startDate && fechaOrdenDate <= endDate;
            } else {
                return fechaOrdenDate.toDateString() == startDate.toDateString();
            }
        },

        filtrarPorActividad(orden, actividad) {
            switch (actividad) {
                case 'corte':
                return orden.estado_corte == '1' || orden.estado_corte == '2';
                case 'troquelado':
                return orden.estado_troquelado == '1' || orden.estado_troquelado == '2';
                case 'ensamble':
                return orden.estado_ensamble == '1' || orden.estado_ensamble == '2';
                case 'calidad':
                return orden.estado_calidad == '1' || orden.estado_calidad == '2';
                case 'despacho':
                return orden.estado_despacho == '1' || orden.estado_despacho == '2';
                default:
                return true; // En caso de que no se seleccione ninguna actividad
            }
        },

        
        VerTodo(){
            this.registroFiltro = {
                codigoRadicado: '',
                fecha: '',
                numeroOrden: '',
                actividad: '',
                sistema: ''
            };
            this.filtrarOrdenes();
            this.mostrarFiltros = false;
            this.sinResultadosBusqueda = false;
        },
        
        calcularAreaTotal(){
            let areaTotal = 0;
            this.ordenesProduccion.forEach(pagina => {
                pagina.forEach(orden => {
                    areaTotal += parseFloat(orden.area * orden.cantidad_estructuras);
                });
            });
            
            return this.formatear_numeros(areaTotal);
        },

        calcularCantidadTotal(){
            let cantidadTotal = 0;
            this.ordenesProduccion.forEach(pagina => {
                pagina.forEach(orden => {
                    cantidadTotal += parseInt(orden.cantidad_estructuras);
                });
            });
            
            return this.formatear_numeros(cantidadTotal)
        },

        AbrirFiltros() {
            this.mostrarFiltros = !this.mostrarFiltros;
            if (this.mostrarFiltros) {
                this.$nextTick(() => {
                    document.getElementById('txt_cod_rad_filtro').focus();
                });
            }
        },

        comandosTeclado(event) {
            // Verifica si se presionó Shift + F
            if (event.shiftKey && event.key.toLowerCase() == 'f') {
                event.preventDefault(); // Evitar que la letra 'F' se escriba en el input
                this.AbrirFiltros();
            }
        },

        AbrirReportes(tipo){
            this.isReporte = true;
            switch (tipo) {
                case 'semanal':
                    this.tituloHeader = 'Reporte semanal';

                    const ordenesFiltradas = this.ordenesProduccionSinPaginas.filter((orden) => {
                        const ordenSinFinzalizar =  orden.estado != 3;
                
                        return ordenSinFinzalizar;
                    });
                    this.sinResultadosBusqueda = false;
                    // Actualizar la lista paginada después de filtrar
                    this.registrosReporteSemanalSinPaginas = ordenesFiltradas;
                    this.ordenesProduccion = this.chunkArray(ordenesFiltradas, this.limit);
                    this.totalPaginas = this.ordenesProduccion.length;
                    this.cantidarOrdenesProduccion = ordenesFiltradas.length;
                    this.paginaActual = 0;
                    break;
                default:
                    break;
            }
        },
    }, 

    computed: {
    }, 
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ObtenerRolUsuario();
        this.configurarFlatpickr();
        $(".select2").select2();
        window.addEventListener('keydown', this.comandosTeclado);
    },
    beforeDestroy() {
        // Eliminar el listener al desmontar el componente
        window.removeEventListener('keydown', this.comandosTeclado);
    },
});
