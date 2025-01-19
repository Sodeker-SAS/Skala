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
        adjuntosConsolidadoCristal: [], // Lista de adjuntos de consolidado de cristal de la orden de producción seleccionada

        ordenesProduccionAgrupado: [], // Lista de ordenes de producción agrupado
        ordenesProduccionAgrupadoSinPaginas: [], // Lista de ordenes de producción agrupado sin paginar
        ordenProduccionAgrupadoSeleccionada: {}, // Orden de producción agrupado seleccionada para ver detalles

        operariosCorte: [], // Lista de operarios de corte
        operariosTroquelado: [], // Lista de operarios de troquelado
        operariosEnsamble: [], // Lista de operarios de ensamble
        operariosSupervisores: [], // Lista de operarios supervisores
        totalPorLineasProduccion: [], // Total de órdenes por línea de producción

        // ! Reportes
        registrosReporteSemanal: [],
        registrosReporteSemanalSinPaginas: [],
        reporteSemanalOpe: [],
        totalGeneral: 0,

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
        totalAreaPorLineasProduccion: 0,
        totalCantidadPorLineasProduccion: 0,

        activeAccordions: [],
        activeAccordionsObra: [],
        mostrarFiltros: false,
        sinResultadosBusqueda: false,
        tipoVista: '',
        tipoUser: '',
        idUsuario: 0,

        isReporte: false,
        tituloHeader: 'BASE ORDENES PRODUCCIÓN',

        radicadosLineasProducion: [],
        paginaActualRadicadosLineasProducion: 0,
        totalPaginasRadicadosLineasProducion: 0,
        cantidadRadicadosLineasProducion: 0,


        // bandera para mostrar los componentes de reportes e informes
        mostrarReporteContratos: false,
        mostrarReporteSistemas: false,

    },
    methods: {

        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                    this.idUsuario = respuesta.idUsuario;
                }
            ])

            setTimeout(() => {
                if (this.tipoUser == "supervisor_pintura") {
                    console.log("supervisor_pintura");

                    this.tipoVista = 'agrupado';
                } else {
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

        ListarBaseOrdenesProduccionAgrupado() {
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

        seleccionarOrdenProduccion(idOrden) {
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
            } else if (tipo == 'individual') {
                const index = this.multiplesOrdenesSeleccionadas.indexOf(orden);
                if (index > -1) {
                    this.multiplesOrdenesSeleccionadas.splice(index, 1);
                } else {
                    this.multiplesOrdenesSeleccionadas.push(orden);
                }
            }
        },

        estadoGeneralOrden(estado_corte, estado_troquelado, estado_ensamble, estado_liquidacion_ensamble, estado_silicona, estado_calidad, estado_despacho, estadoGeneral) {
            if ((!estado_corte && !estado_troquelado && !estado_ensamble && !estado_liquidacion_ensamble && !estado_silicona && !estado_calidad && !estado_despacho) && estadoGeneral != 3) {
                estado = 'pendiente';
            } else if ((estado_corte || estado_troquelado || estado_ensamble || estado_liquidacion_ensamble || estado_silicona || estado_calidad || estado_despacho) && estadoGeneral != 3) {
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
            } else {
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

        NavegarBase(dato) {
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

            if (dato == 'volver') {
                this.isReporte = false;
                this.tituloHeader = 'BASE ORDENES PRODUCCIÓN';
                this.mostrarReporteContratos = false;
                this.mostrarReporteSistemas = false;
            }

            this.VerTodo();
        },

        seleccionarRegistroPintura(idRegistro) {
            this.ordenProduccionAgrupadoSeleccionada = this.ordenesProduccionAgrupado[this.paginaActual].find(orden => orden.id == idRegistro);

        },

        AgregarPintura() {
            let registro = {
                fecha: this.registroControlPintura.fecha,
                cantidad: this.registroControlPintura.cantidad,
            }
            this.controlesPintura.push(registro);
            this.registroControlPintura.cantidad = '';
        },

        LimpiarRegistrosPintura() {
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
                this.ordenesProduccion = [];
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
                        Swal.fire({
                            title: 'Cargando...',
                            html: 'Por favor espera un momento',
                            allowOutsideClick: false, // Evita que se cierre haciendo clic fuera
                            didOpen: () => {
                                Swal.showLoading(); // Muestra el loader
                            },
                            timer: 2000, // Tiempo en milisegundos (2 segundos)
                            timerProgressBar: true // Muestra la barra de progreso del tiempo
                        });
                        ordenesFiltradas = this.ordenesProduccionSinPaginas.filter((orden) => orden.estado !== 3);
                        this.registrosReporteSemanalSinPaginas = ordenesFiltradas;
                        actualizarResultados(ordenesFiltradas);
                        break;
                    case 'obras':
                        this.mostrarReporteContratos = true;
                        this.tituloHeader = 'Reporte de obras';
                        break;
                    case 'sistemas':
                        this.mostrarReporteSistemas = true;
                        this.tituloHeader = 'Reporte de sistemas';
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

        VerTodo() {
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

        calcularAreaTotal() {
            let areaTotal = 0;
            this.ordenesProduccion.forEach(pagina => {
                pagina.forEach(orden => {
                    areaTotal += parseFloat(orden.area * orden.cantidad_estructuras);
                });
            });

            return this.formatear_numeros(areaTotal);
        },

        calcularCantidadTotal() {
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

        AbrirReportes(tipo) {
            this.isReporte = true;
            switch (tipo) {
                case 'semanal':
                    this.tituloHeader = 'Reporte semanal';

                    const ordenesFiltradas = this.ordenesProduccionSinPaginas.filter((orden) => {
                        const ordenSinFinzalizar = orden.estado != 3;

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

        exportarOrdenesProduccionRadicados() {
            let fileName = "Ordenes_Produccion_Radicados";

            // Aplanar el array de this.ordenesProduccion para consolidar todas las órdenes
            const todasLasOrdenes = this.radicadosLineasProducion.flatMap(pagina => pagina); // Aplanar las páginas

            // Filtrar los datos para incluir solo las columnas necesarias
            const datosFiltrados = todasLasOrdenes.map((item) => ({
                "RAD.": item.consecutivo_radicado,
                "NO.ESTRUC.": item.numero_estructura,
                "NO.OP": item.orden_produccion,
                "NOMBRE OBRA": item.nombre_obra,
                "CIUDAD": item.nombre_municipio,
                // "ACTIVIDAD": item.area,
                "DESCRIPCIÓN": item.descripcion,
                "COLOR": item.color_aluminio,
                "CANT.": item.cantidad_estructuras,
                "SISTEMA": item.sistema_produccion,
                "ANCHO": item.largo,
                "ALTO": item.alto,
                "AREA UNIT": item.area,
                "AREA TOTAL": item.area * item.cantidad_estructuras,
                "LINEA": item.linea_produccion,
                "FECHA INICIO PLANTA": item.fecha_ok_ingenieria,
                // "FECHA FIN PINTURA": item.,
                // "CANT PINTURA": ,
                "FECHA INICIO CORTE": 0,
                "FECHA FIN CORTE": 0,
                "CORTES": 0,
                "NUM PERFILES": 0,
                "CORTADOR": 0,
                "FECHA INICIO TROQUELADO": 0,
                "FECHA FIN TROQUELADO": 0,
                "PIEZAS": 0,
                "FECHA INICIO ENSAMBLE": 0,
                "FECHA FIN ENSAMBLE": 0,
                "ENSAMBLADOR": 0,
            }));

            // Crear un libro de trabajo
            const workbook = XLSX.utils.book_new();

            // Convertir los datos filtrados a una hoja de cálculo
            const worksheet = XLSX.utils.json_to_sheet(datosFiltrados);

            // Agregar la hoja al libro de trabajo
            XLSX.utils.book_append_sheet(workbook, worksheet, "Ordenes Producción");

            // Descargar el archivo Excel
            XLSX.writeFile(workbook, `${fileName}.xlsx`);
        },
        GenerarReporteSemanalOpe() {
            this.reporteSemanalOpe = [];
            vue_global.ajax_peticion("GenerarReporteSemanalOpe", null, [
                (respuesta) => {
                    this.reporteSemanalOpe = respuesta.reporteSemanalOpe;
                    this.totalGeneral = respuesta.totalGeneral;
                    // // Selecciona el elemento del offcanvas
                    // const offcanvasElement = document.getElementById('offcanvasReporteSemanal');

                    // // Crea una instancia de Bootstrap Offcanvas
                    // const offcanvas = new bootstrap.Offcanvas(offcanvasElement);

                    // // Abre el offcanvas
                    // offcanvas.show();
                    // Mostrar el offcanvas con jQuery
                    $("#offcanvasReporteSemanal").offcanvas('show');

                    // this.ordenesProduccion = [];  // Aquí almacenaremos los resultados encontrados
                    // let idsNoEncontrados = []; // Array para almacenar los IDs que no se encontraron

                    // // Recorrer el array 'reporteSemanalOpe'
                    // respuesta.reporteSemanalOpe.forEach(actividad => {
                    //     // Verificar si tiene IDs de ordenes
                    //     if (actividad.ids_ordenes.length > 0) {
                    //         // Filtrar las órdenes de 'this.ordenesProduccionSinPaginas' que coincidan con los IDs
                    //         const ordenesEncontradas = this.ordenesProduccionSinPaginas.filter(orden =>
                    //             actividad.ids_ordenes.some(id => Number(id) == Number(orden.id)) // Convertimos ambos a number para compararlos
                    //         );

                    //         // Si no se encuentran órdenes, agregamos los IDs que no fueron encontrados
                    //         actividad.ids_ordenes.forEach(id => {
                    //             if (!this.ordenesProduccionSinPaginas.some(orden => Number(id) == Number(orden.id))) {
                    //                 idsNoEncontrados.push(id);
                    //             }
                    //         });

                    //         // Guardamos las órdenes encontradas en this.ordenesProduccion
                    //         ordenesEncontradas.forEach(orden => {
                    //             this.ordenesProduccion.push(orden); // Aquí guardamos cada orden completa
                    //         });
                    //     }
                    // });

                    // // Ordenar this.ordenesProduccion por fecha_ok_ingenieria donde la más antigua esté de primera
                    // this.ordenesProduccion.sort(function (a, b) {
                    //     return new Date(a.fecha_ok_ingenieria) - new Date(b.fecha_ok_ingenieria);
                    // });

                    // // Calcular la cantidad total de órdenes
                    // this.cantidarOrdenesProduccion = this.ordenesProduccion.length;

                    // // Paginación de this.ordenesProduccion
                    // this.ordenesProduccion = this.chunkArray(this.ordenesProduccion, this.limit);
                    // this.totalPaginas = this.ordenesProduccion.length;

                    // // Mostrar en consola los IDs que no fueron encontrados
                    // console.log('IDs no encontrados:', idsNoEncontrados);

                    // console.log('filtro generado');

                }
            ]);
        },
        exportarReporteSemanalOpe() {
            const fecha = new Date();
            const fechaActual = fecha.getFullYear() + '-' + String(fecha.getMonth() + 1).padStart(2, '0') + '-' + String(fecha.getDate()).padStart(2, '0');
            const fileName = `Reporte_Semanal_${fechaActual}.xlsx`;

            // Datos jerárquicos
            const data = this.reporteSemanalOpe;

            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Reporte Semanal");

            // Ajustar ancho de columnas y encabezados
            worksheet.getColumn(2).width = 40; // Columna B (Actividad)
            worksheet.getColumn(3).width = 30; // Columna C (Área x Cantidad)

            // Fila de encabezado en las columnas B y C
            worksheet.getRow(1).values = ["", "ACTIVIDAD", "ÁREA X CANTIDAD (M2)"];
            worksheet.getRow(1).font = { name: 'Arial', size: 12, bold: true }; // Fuente Arial 12 y en negrita
            worksheet.getRow(1).alignment = { vertical: "middle", horizontal: "center" };

            // Aplicar color azul solo a la columna "Actividad"
            worksheet.getCell("B1").fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: { argb: '4F81BD' }  // Color de fondo azul para la columna "Actividad"
            };

            // Aplicar color azul solo a la columna "Área x Cantidad (m2)"
            worksheet.getCell("C1").fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: { argb: '4F81BD' }  // Color de fondo azul para la columna "Área x Cantidad (m2)"
            };

            worksheet.addRow(["", "", ""]);

            // Formato de número para la columna C
            const formatNumber = '#,##0.00'; // Este formato incluye dos decimales

            // Procesar datos jerárquicos
            data.forEach((actividad) => {
                // Agregar actividad principal en negrita
                const actividadRow = worksheet.addRow(["", actividad.nombre_actividad.toUpperCase(), actividad.total]);
                actividadRow.font = { name: 'Arial', size: 12, bold: true };  // Fuente Arial 12 en negrita
                actividadRow.alignment = { vertical: "middle", horizontal: "left" };
                worksheet.getCell(`C${actividadRow.number}`).alignment = { vertical: "middle", horizontal: "right" };
                worksheet.getCell(`C${actividadRow.number}`).numFmt = formatNumber; // Formato numérico

                // Aplicar color de fondo a la actividad
                worksheet.getCell(`B${actividadRow.number}`).fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: { argb: '4F81BD' }  // Color de fondo azul para la actividad
                };
                worksheet.getCell(`C${actividadRow.number}`).fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: { argb: '4F81BD' }  // Color de fondo azul para la actividad
                };

                // Agregar obras dentro de la actividad con estilo "text-muted"
                actividad.obras.forEach((obra) => {
                    const obraRow = worksheet.addRow(["", obra.nombre_obra.toUpperCase(), obra.total]);
                    obraRow.font = { name: 'Arial', size: 12, italic: false }; // Estilo "text-muted"
                    obraRow.alignment = { vertical: "middle", horizontal: "left" };
                    worksheet.getCell(`C${obraRow.number}`).alignment = { vertical: "middle", horizontal: "right" };
                    worksheet.getCell(`C${obraRow.number}`).numFmt = formatNumber;  // Formato numérico

                    // Agregar sistemas dentro de la obra, sin estilo especial
                    obra.sistemas.forEach((sistema) => {
                        const sistemaRow = worksheet.addRow(["", String(sistema.nombre_sistema).toUpperCase(), sistema.total]);
                        sistemaRow.font = { name: 'Arial', size: 11, italic: false, color: { argb: 'FF808080' } };  // Normal (sin negrita ni color)
                        sistemaRow.alignment = { vertical: "middle", horizontal: "left" };
                        worksheet.getCell(`C${sistemaRow.number}`).alignment = { vertical: "middle", horizontal: "right" };
                        worksheet.getCell(`C${sistemaRow.number}`).numFmt = formatNumber;  // Formato numérico
                    });
                });

                // Agregar una fila vacía entre actividades
                worksheet.addRow(["", "", ""]);
            });

            // Agregar fila total usando this.totalGeneral en la columna C
            const totalRow = worksheet.addRow(["", "TOTAL", this.totalGeneral]);
            totalRow.font = { name: 'Arial', size: 12, bold: true };  // Fuente Arial 12 en negrita
            totalRow.alignment = { vertical: "middle", horizontal: "left" };  // Centrar el total general
            worksheet.getCell(`C${totalRow.number}`).alignment = { vertical: "middle", horizontal: "right" };
            worksheet.getCell(`C${totalRow.number}`).numFmt = formatNumber;  // Formato numérico

            // Aplicar color de fondo amarillo solo a las celdas de las columnas B y C en la fila total
            worksheet.getCell(`B${totalRow.number}`).fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: { argb: '4F81BD' }  // Color de fondo amarillo para la columna "Actividad"
            };

            worksheet.getCell(`C${totalRow.number}`).fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: { argb: '4F81BD' }  // Color de fondo amarillo para la columna "Área x Cantidad (m2)"
            };

            // Descargar el archivo
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = fileName;
                link.click();
            });
        },
        toggleAccordion(index) {
            const isActive = this.isAccordionActive(index);
            if (isActive) {
                // Si el acordeón ya está activo, lo cerramos
                this.activeAccordions = this.activeAccordions.filter(i => i != index);
            } else {
                // Si no está activo, lo abrimos
                this.activeAccordions.push(index);
            }
        },
        isAccordionActive(index) {
            // Verifica si el acordeón con este índice está activo
            return this.activeAccordions.includes(index);
        },
        toggleAccordionObra(index) {
            const isActive = this.isAccordionActiveObra(index);
            if (isActive) {
                // Si el acordeón ya está activo, lo cerramos
                this.activeAccordionsObra = this.activeAccordionsObra.filter(i => i != index);
            } else {
                // Si no está activo, lo abrimos
                this.activeAccordionsObra.push(index);
            }
        },
        isAccordionActiveObra(index) {
            // Verifica si el acordeón con este índice está activo
            return this.activeAccordionsObra.includes(index);
        },
        FiltrarOrdenesXActividad(ids_ordenes, id_obra, id_sistema_produccion) {
            this.ordenesProduccion = [];
            // Filtrar las órdenes en base a los ids_ordenes
            const ordenesEncontradas = this.ordenesProduccionSinPaginas.filter(orden =>
                ids_ordenes.includes(Number(orden.id)) // Comparar como números para evitar discrepancias
            );

            this.ordenesProduccion.push(...ordenesEncontradas);

            if (id_obra != null) {
                this.ordenesProduccion = this.ordenesProduccion.filter(orden =>
                    orden.id_obra == id_obra
                );
            }
            // Opcional: Filtrar por id_sistema si se proporciona
            if (id_sistema_produccion != null) {
                if (id_sistema_produccion == 1) {
                    id_sistema_produccion = null;
                }
                console.log(id_sistema_produccion);
                this.ordenesProduccion = this.ordenesProduccion.filter(orden =>
                    orden.id_sistema_produccion == id_sistema_produccion
                );
            }

            // Ordenar this.ordenesProduccion por fecha_ok_ingenieria donde la más antigua esté de primera
            this.ordenesProduccion.sort(function (a, b) {
                return new Date(a.fecha_ok_ingenieria) - new Date(b.fecha_ok_ingenieria);
            });

            // Calcular la cantidad total de órdenes
            this.cantidarOrdenesProduccion = this.ordenesProduccion.length;
            // Paginación de this.ordenesProduccion
            this.ordenesProduccion = this.chunkArray(this.ordenesProduccion, this.limit);
            this.totalPaginas = this.ordenesProduccion.length;
            this.paginaActual = 0;

            // Ocultar el offcanvas con jQuery
            $("#offcanvasReporteSemanal").offcanvas('hide');
        },
        ExportarOrdenesProduccion() {
            const fileName = `Reporte_base_ordenes.xlsx`;
            const data = this.ordenesProduccion;

            // Aplanar los subarreglos de `ordenesProduccion` en un único arreglo
            const todasLasOrdenes = data.flat();

            // Crear un libro de trabajo y una hoja de cálculo
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Reporte Base Ordenes");

            // Encabezado del reporte
            const encabezado = [
                { header: 'CÓDIGO OBRA', key: 'codigo_obra', width: 20 },
                { header: 'NOMBRE OBRA', key: 'nombre_obra', width: 30 },
                { header: 'EST.', key: 'numero_estructura', width: 10 },
                { header: 'N. OP', key: 'codigo_radicado', width: 15 },
                { header: 'FECHA ELAB', key: 'fecha_elaboracion', width: 20 },
                { header: 'DÍAS', key: 'dias', width: 10 },
                { header: 'CIUDAD', key: 'nombre_municipio', width: 20 },
                { header: 'SISTEMA', key: 'sistema_produccion', width: 20 },
                { header: 'COLOR', key: 'color_aluminio', width: 20 },
                { header: 'DESCRIPCIÓN', key: 'descripcion', width: 30 },
                { header: 'REMISIÓN', key: 'remision', width: 20 },
                { header: 'CANT.', key: 'cantidad', width: 20 },
                { header: 'LARGO', key: 'largo', width: 20 },
                { header: 'ALTO', key: 'alto', width: 20 },
                { header: 'UNIT.', key: 'unidad', width: 20 },
                { header: 'TOTAL', key: 'total', width: 20 },
                { header: 'LÍNEA', key: 'linea', width: 20 },
                { header: 'CORTADOR/ES', key: 'cortador', width: 20 },
                { header: 'ENSAMBLADOR/ES', key: 'ensamblador', width: 20 },
                { header: 'ACTIVIDAD', key: 'actividad', width: 20 },
            ];

            // Agregar encabezados a la hoja de cálculo
            worksheet.columns = encabezado;

            // Estilo del encabezado (color de fondo y centrado)
            worksheet.getRow(1).eachCell((cell) => {
                cell.font = { bold: true, color: { argb: 'FFFFFF' } }; // Texto en negrita y blanco
                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: '4F81BD' } }; // Color de fondo azul
                cell.alignment = { horizontal: 'center', vertical: 'middle' }; // Centrado
            });

            // Insertar los datos de las órdenes de producción
            const ordenes = todasLasOrdenes.map(orden => {
                const dias = orden.fecha_despacho
                    ? this.calcularCantidadDias(orden.fecha_ok_ingenieria, orden.fecha_despacho)
                    : this.calcularCantidadDias(orden.fecha_ok_ingenieria, null);

                const color_aluminio = orden.color_aluminio
                    ? orden.color_aluminio
                    : orden.color_aluminio_import
                        ? orden.color_aluminio_import
                        : 'SIN DEFINIR';

                // const remision = orden.all_remisiones ? orden.all_remisiones.join(', ') : 'SIN DEFINIR';
                const remision = Array.isArray(orden.all_remisiones) && orden.all_remisiones.length > 0
                    ? orden.all_remisiones.join(', ')
                    : 'SIN DEFINIR';


                const cortadores = orden.cortadores && orden.cortadores.length > 0
                    ? orden.cortadores.map(cortador => cortador.name).join(', ')
                    : 'SIN DEFINIR';

                const ensambladores = orden.ensambladores && orden.ensambladores.length > 0
                    ? orden.ensambladores.map(ensamblador => ensamblador.name).join(', ')
                    : 'SIN DEFINIR';

                const actividad = this.determinarActividad(orden);

                return {
                    codigo_obra: (orden.consecutivo_radicado || ''),
                    nombre_obra: (orden.nombre_obra || '').toUpperCase(),
                    numero_estructura: this.completarConCeros(orden.numero_estructura),
                    codigo_radicado: (orden.orden_produccion || ''),
                    fecha_elaboracion: (orden.fecha_ok_ingenieria || ''),
                    dias: dias,
                    nombre_municipio: (orden.nombre_municipio || '').toUpperCase(),
                    sistema_produccion: (orden.sistema_produccion || '').toUpperCase(),
                    color_aluminio: color_aluminio.toUpperCase(),
                    descripcion: (orden.descripcion || '').toUpperCase(),
                    remision: remision.toUpperCase(),
                    cantidad: (orden.cantidad_estructuras || '').toString().toUpperCase(),
                    largo: (orden.largo || ''),
                    alto: (orden.alto || ''),
                    unidad: this.calcularArea('unitario', orden.largo, orden.alto, 1),
                    total: this.calcularArea('total', orden.largo, orden.alto, orden.cantidad_estructuras),
                    linea: (orden.linea_produccion || '').toUpperCase(),
                    cortador: cortadores.toUpperCase(),
                    ensamblador: ensambladores.toUpperCase(),
                    actividad: actividad.toUpperCase(),
                };
            });

            // Agregar las filas de datos
            const dataRows = worksheet.addRows(ordenes);

            // Centrando contenido en las columnas especificadas
            const centeredKeys = ['codigo_obra', 'numero_estructura', 'codigo_radicado', 'fecha_elaboracion', 'dias', 'sistema_produccion', 'remision', 'cantidad', 'largo', 'alto', 'unidad', 'total', 'linea', 'actividad'];
            dataRows.forEach(row => {
                centeredKeys.forEach(key => {
                    row.getCell(key).alignment = { horizontal: 'center', vertical: 'middle' };
                });
            });

            // Ajustar el ancho de las columnas al contenido
            worksheet.columns.forEach(column => {
                let maxWidth = 10; // Ancho mínimo
                column.eachCell({ includeEmpty: true }, cell => {
                    const cellValue = cell.value ? cell.value.toString().length : 0;
                    if (cellValue > maxWidth) {
                        maxWidth = cellValue;
                    }
                });
                // Para la columna 'NOMBRE OBRA', añadir un margen mayor
                if (column.key == 'nombre_obra') {
                    column.width = maxWidth + 5; // Añade un margen adicional de 5
                } else {
                    column.width = maxWidth + 2; // Añade un margen general
                }
            });

            // Calcular los totales
            const totalCantidad = this.calcularCantidadTotal();
            const totalArea = this.calcularAreaTotal();

            // Agregar una fila con los totales
            const totalRow = worksheet.addRow({
                codigo_obra: '',
                nombre_obra: '',
                numero_estructura: '',
                codigo_radicado: '',
                fecha_elaboracion: '',
                dias: '',
                nombre_municipio: '',
                sistema_produccion: '',
                color_aluminio: '',
                descripcion: '',
                remision: '',
                cantidad: `Total: ${totalCantidad}`,
                largo: '',
                alto: '',
                unidad: '',
                total: `Total: ${totalArea}`,
                linea: '',
                cortador: '',
                ensamblador: '',
                actividad: ''
            });

            // Estilo de la fila de totales
            totalRow.eachCell((cell) => {
                cell.font = { bold: true, color: { argb: 'FFFFFF' } }; // Texto en negrita y blanco
                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: '4F81BD' } }; // Color de fondo azul
                cell.alignment = { horizontal: 'center', vertical: 'middle' }; // Centrado
            });
            // Ajustar el ancho de las columnas "CANT." y "TOTAL" al contenido de los totales
            const cantidadText = `Total: ${totalCantidad}`;
            const totalText = `Total: ${totalArea}`;
            worksheet.getColumn('cantidad').width = cantidadText.length + 2; // Ajuste dinámico con un pequeño margen
            worksheet.getColumn('total').width = totalText.length + 2; // Ajuste dinámico con un pequeño margen
            // Crear el archivo Excel
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = fileName;
                a.click();
                URL.revokeObjectURL(url);
            });
        },

        determinarActividad(orden) {
            if (orden.estado_silicona >= 1) {
                return "Silicona";
            } else if (orden.estado_despacho >= 1) {
                return "Despacho";
            } else if (orden.estado_calidad >= 1) {
                return "Calidad";
            } else if (orden.estado_ensamble >= 1) {
                return "Ensamble";
            } else if (orden.estado_troquelado >= 1) {
                return "Troquelado";
            } else if (orden.estado_corte >= 1) {
                return "Corte";
            }
            return "Sin definir";
        },
        ObtenerInformacionPorLineaProduccion() {
            vue_global.ajax_peticion("ObtenerInformacionPorLineaProduccion", null, [
                (respuesta) => {
                    // Suponiendo que `respuesta.totalPorLineasProduccion` es tu array original:
                    this.totalPorLineasProduccion = respuesta.totalPorLineasProduccion
                        .map(item => ({
                            ...item, // Copiar las propiedades existentes
                            nombre: `Línea ${item.linea.replace('L', '')}` // Agregar el campo "nombre"
                        }))
                        .sort((a, b) => {
                            // Ordenar según el número después de la "L" en el campo "linea"
                            const numA = parseInt(a.linea.replace('L', ''), 10);
                            const numB = parseInt(b.linea.replace('L', ''), 10);
                            return numA - numB;
                        });

                    // Almacenar los valores de total_area y total_cant en las variables respectivas
                    this.totalAreaPorLineasProduccion = this.totalPorLineasProduccion.reduce((acc, item) => acc + (parseFloat(item.total_area) || 0), 0);
                    this.totalCantidadPorLineasProduccion = this.totalPorLineasProduccion.reduce((acc, item) => acc + (parseFloat(item.total_cant) || 0), 0);
                    //mostrar este offcanvans offcanvasReporteLineasProduccion
                    $("#offcanvasReporteLineasProduccion").offcanvas('show');
                }
            ]);
        },
        ExportarReporteLineasProduccion() {
            const fileName = `Reporte_lineas_produccion.xlsx`;
            const data = this.totalPorLineasProduccion;

            // Crear un libro de trabajo y una hoja de cálculo
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Reporte Lineas Producción");

            // Encabezado del reporte
            const encabezado = [
                { header: 'LÍNEA', key: 'nombre', width: 20 },
                { header: 'ÁREA TOTAL', key: 'total_area', width: 20 },
                { header: 'CANTIDAD TOTAL', key: 'total_cant', width: 20 },
            ];

            // Agregar encabezados a la hoja de cálculo
            worksheet.columns = encabezado;

            // Estilo del encabezado (color de fondo y centrado)
            worksheet.getRow(1).eachCell((cell) => {
                cell.font = { bold: true, color: { argb: 'FFFFFF' } }; // Texto en negrita y blanco
                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: '4F81BD' } }; // Color de fondo azul
                cell.alignment = { horizontal: 'center', vertical: 'middle' }; // Centrado
            });

            // Insertar los datos de las líneas de producción con formateo
            const lineas = data.map(linea => {
                return {
                    nombre: linea.nombre,
                    total_area: this.formatear_numeros(linea.total_area),  // Formatear total_area
                    total_cant: this.formatear_numeros(linea.total_cant),  // Formatear total_cant
                };
            });

            // Agregar las filas de datos
            const dataRows = worksheet.addRows(lineas);

            // Centrando contenido en las columnas especificadas
            const centeredKeys = ['nombre', 'total_area', 'total_cant'];
            dataRows.forEach(row => {
                centeredKeys.forEach(key => {
                    row.getCell(key).alignment = { horizontal: 'center', vertical: 'middle' };
                });
            });

            // Ajustar el ancho de las columnas al contenido
            worksheet.columns.forEach(column => {
                let maxWidth = 10; // Ancho mínimo
                column.eachCell({ includeEmpty: true }, cell => {
                    const cellValue = cell.value ? cell.value.toString().length : 0;
                    if (cellValue > maxWidth) {
                        maxWidth = cellValue;
                    }
                });
                column.width = maxWidth + 2; // Añade un margen general
            });

            // Formatear los totales usando la función 'formatear_numeros'
            const totalAreaFormateado = this.formatear_numeros(this.totalAreaPorLineasProduccion);
            const totalCantFormateado = this.formatear_numeros(this.totalCantidadPorLineasProduccion);

            // Agregar fila de totales
            const totalRow = worksheet.addRow({
                nombre: 'TOTAL',
                total_area: totalAreaFormateado,
                total_cant: totalCantFormateado
            });

            // Estilo de la fila de totales (mismo color de fondo que el encabezado)
            totalRow.eachCell((cell) => {
                cell.font = { bold: true, color: { argb: 'FFFFFF' } }; // Texto en negrita y blanco
                cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: '4F81BD' } }; // Color de fondo azul
                cell.alignment = { horizontal: 'center', vertical: 'middle' }; // Centrado
            });

            // Crear el archivo Excel
            workbook.xlsx.writeBuffer().then((buffer) => {
                // Crear una copia del buffer del archivo para no afectar el original
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = fileName;
                a.click();
                URL.revokeObjectURL(url);
            });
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
        // this.ObtenerInformacionPorLineaProduccion();
        $(".select2").select2();
        window.addEventListener('keydown', this.comandosTeclado);
        // this.ObtenerInformacionRadicadosPorLineaProduccion();
    },
    beforeDestroy() {
        // Eliminar el listener al desmontar el componente
        window.removeEventListener('keydown', this.comandosTeclado);
    },
});
