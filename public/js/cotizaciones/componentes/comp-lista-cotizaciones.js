Vue.component("comp-lista-cotizaciones", {
    name: "comp-lista-cotizaciones",
    data: function () {
        return {
            cotizaciones: [],
            todosCotizaciones: [],
            clientes: [],
            todosClientes: [],
            obras: [],
            todosObras: [],
            ciudades: [],
            todosCiudades: [],
            creadores: [],
            clasificacionCotizaciones: [],
            clasificacionObras: [],
            rangosPrecios: [],
            registroFiltros: {
                codigo: "",
                fechaCreacionDesde: "",
                fechaCreacionHasta: "",
                fechaAprobacionDesde: "",
                fechaAprobacionHasta: "",
                idCliente: null,
                idObra: null,
                idCiudad: null,
                idCreador: null,
                idClasificacionCotizacion: null,
                idClasificacionObra: null,
                idRangoPrecios: null,
                estado: 1,
            },
            isUpdating: false,
        };
    },
    methods: {
        NuevaCotizacion() {
            vue_cotizaciones.tipoVista = "crear";
        },

        // Solo se pueden editar cotizaciones en estado Borrador (0) o Creado (1)
        EsCotizacionEditable(estado) {
            return estado == 0 || estado == 1;
        },

        EditarCotizacion(idCotizacion) {
            const cotizacion = this.cotizaciones.find((item) => item.id_cotizacion == idCotizacion);

            if (cotizacion && !this.EsCotizacionEditable(cotizacion.estado)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cotización no editable',
                    text: 'Solo se pueden editar cotizaciones en estado Borrador o Creado. Para trabajar sobre esta cotización utilice la opción Duplicar o Crear nueva versión.',
                    confirmButtonText: 'Aceptar',
                });
                return;
            }

            vue_cotizaciones.tipoVista = "editar";
            vue_cotizaciones.idCotizacion = idCotizacion;
        },

        MostrarCotizacion(idCotizacion) {
            vue_cotizaciones.tipoVista = "ver";
            vue_cotizaciones.idCotizacion = idCotizacion;
        },

        ListarCotizaciones() {
            // Vaciar el arreglo antes de cargar nuevos datos
            this.cotizaciones = [];
            this.todosCotizaciones = [];
            // Parámetros para la petición con las varibles de los filtros
            const registro = {
                filtros: this.registroFiltros,
            };
            // Reiniciar la tabla DataTable si ya está inicializada
            if ($.fn.dataTable.isDataTable("#table-cotizaciones")) {
                let table = $("#table-cotizaciones").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarCotizaciones", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.todosCotizaciones = respuesta.cotizaciones;
                        this.cotizaciones = respuesta.cotizaciones;
                        this.$nextTick(() => {
                            vue_global.ajax_datatable_peticion("table-cotizaciones", 25, false);
                            this.VerificarRuta();
                            // Inicializar tooltips
                            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                            $('[data-bs-toggle="tooltip"]').tooltip();
                        });
                    }
                },
            ]);
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        EmpezarRevisionCotizacion(idCotizacion) {
            Swal.fire({
                icon: "warning",
                title: "¿Está seguro de empezar la revisión?",
                text: "La revisión de la cotización se iniciará.",
                showCancelButton: true,
                confirmButtonText: "Aceptar",
                cancelButtonText: "Cancelar",
            }).then((result) => {
                if (result.isConfirmed) {
                    const registro = {
                        idCotizacion: idCotizacion,
                        estado: 2, // Estado 2 para "En revisión"
                    };

                    vue_global.ajax_peticion(
                        "CambiarEstadoCotizacion",
                        registro,
                        [
                            (respuesta) => {
                                if (respuesta.status == "success") {
                                    this.MostrarCotizacion(idCotizacion);
                                } else {
                                    Swal.fire({
                                        icon: "error",
                                        title: "Error",
                                        text: respuesta.mensaje,
                                        confirmButtonText: "Aceptar",
                                    });
                                }
                            },
                        ]
                    );
                }
            });
        },

        FiltrarCotizacionesEstado(estado) {
            this.registroFiltros.estado = estado;
            this.ListarCotizaciones();
        },
        VerificarRuta() {
            const params = new URLSearchParams(window.location.search);
            const idCotizacion = params.get("id");
            const crear = params.get("crear");

            if (idCotizacion && /^\d+$/.test(idCotizacion)) {
                history.replaceState(null, "", window.location.pathname);
                if (typeof this.MostrarCotizacion === "function") {
                    this.MostrarCotizacion(idCotizacion);
                } else {
                    console.log("No se encontró la función MostrarCotizacion");
                }
            } else if (crear === '1') {
                history.replaceState(null, "", window.location.pathname);
                const idTercero = params.get("id_tercero");
                const idObra = params.get("id_obra");
                const idSolicitud = params.get("id_solicitud");
                if (idTercero || idObra || idSolicitud) {
                    vue_cotizaciones.datosPrecargados = {
                        idTercero: idTercero ? parseInt(idTercero) : null,
                        idObra: idObra ? parseInt(idObra) : null,
                        idSolicitud: idSolicitud ? parseInt(idSolicitud) : null,
                    };
                }
                this.NuevaCotizacion();
            }
        },
        AbrirFiltros(event) {
            const filtroContainer = document.getElementById("filter-container");
            const boton = event.currentTarget.getBoundingClientRect();

            if (filtroContainer.style.display === "block") {
                filtroContainer.style.display = "none";
            } else {
                filtroContainer.style.display = "block";
                filtroContainer.style.position = "absolute";
                filtroContainer.style.top = (window.scrollY + boton.bottom) + "px";
            }

            this.$nextTick(() => {
                this.InicializarSelect2();
                this.InicializarFlatpickr();
            });
        },
        InicializarSelect2() {
            // Verificar si ya existe y destruirlo para los filtros
            if ($.fn.select2 && $.fn.select2.isSelect2) {
                $(".select2Filtros").select2("destroy");
            }
            // Inicializar Select2 para los filtros
            $(".select2Filtros").select2({
                dropdownParent: $("#filter-container"),
            });
        },
        InicializarFlatpickr() {
            flatpickr("[data-provider='flatpickr']", {
                mode: "range",
                dateFormat: "d M, Y",
                locale: {
                    months: {
                        shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                        longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
                    },
                    weekdays: {
                        shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                        longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']
                    }
                }
            });
        },
        LimpiarFiltros() {
            // Reiniciar los valores en el objeto registroFiltros
            this.registroFiltros = {
                codigo: "",
                fechaCreacionDesde: "",
                fechaCreacionHasta: "",
                fechaAprobacionDesde: "",
                fechaAprobacionHasta: "",
                idCliente: null,
                idObra: null,
                idCiudad: null,
                idCreador: null,
                idClasificacionCotizacion: null,
                idClasificacionObra: null,
                idRangoPrecios: null,
            };
            // Limpiar los campos del formulario
            document.getElementById("txt_filtro_codigo").value = "";
            document.getElementById("sel_fecha_creacion")._flatpickr.clear();
            document.getElementById("sel_fecha_aprobacion")._flatpickr.clear();
            $("#sel_filtro_cliente").val("").trigger("change");
            $("#sel_filtro_obra").val("").trigger("change");
            $("#sel_filtro_ciudad").val("").trigger("change");
            $("#sel_filtro_creador").val("").trigger("change");
            $("#sel_filtro_clasificacion_cotizacion").val("").trigger("change");
            $("#sel_filtro_clasificacion_obra").val("").trigger("change");
            $("#sel_filtro_rango_precios").val("").trigger("change");
        },
        CerrarFiltros() {
            const filtroContainer = document.getElementById("filter-container");
            filtroContainer.style.display = "none";
        },
        AplicarFiltros() {
            this.registroFiltros.estado = "todos";
            // Actualizar el objeto registroFiltros con los valores actuales de los campos
            this.registroFiltros.codigo = document.getElementById("txt_filtro_codigo").value;

            // Fecha Creación
            const fechaCreacion = document.getElementById("sel_fecha_creacion").value;
            if (fechaCreacion) {
                const fechas = fechaCreacion.split(" to ");
                const desde = fechas[0] ? new Date(fechas[0]).toISOString().split("T")[0] : "";
                const hasta = fechas[1] ? new Date(fechas[1]).toISOString().split("T")[0] : desde;
                this.registroFiltros.fechaCreacionDesde = desde;
                this.registroFiltros.fechaCreacionHasta = hasta;
            } else {
                this.registroFiltros.fechaCreacionDesde = "";
                this.registroFiltros.fechaCreacionHasta = "";
            }

            // Fecha Aprobación
            const fechaAprobacion = document.getElementById("sel_fecha_aprobacion").value;
            if (fechaAprobacion) {
                const fechas = fechaAprobacion.split(" to ");
                const desde = fechas[0] ? new Date(fechas[0]).toISOString().split("T")[0] : "";
                const hasta = fechas[1] ? new Date(fechas[1]).toISOString().split("T")[0] : desde;
                this.registroFiltros.fechaAprobacionDesde = desde;
                this.registroFiltros.fechaAprobacionHasta = hasta;
            } else {
                this.registroFiltros.fechaAprobacionDesde = "";
                this.registroFiltros.fechaAprobacionHasta = "";
            }

            this.registroFiltros.idCliente = parseInt($("#sel_filtro_cliente").val()) || null;
            this.registroFiltros.idObra = parseInt($("#sel_filtro_obra").val()) || null;
            this.registroFiltros.idCiudad = parseInt($("#sel_filtro_ciudad").val()) || null;
            this.registroFiltros.idCreador = parseInt($("#sel_filtro_creador").val()) || null;
            this.registroFiltros.idClasificacionCotizacion = parseInt($("#sel_filtro_clasificacion_cotizacion").val()) || null;
            this.registroFiltros.idClasificacionObra = parseInt($("#sel_filtro_clasificacion_obra").val()) || null;
            this.registroFiltros.idRangoPrecios = parseInt($("#sel_filtro_rango_precios").val()) || null;
            // Ejecutar la Funcion de listar cotizaciones con los nuevos filtros
            this.CerrarFiltros();
            this.ListarCotizaciones();
        },
        ObtenerDatosFiltros() {
            // Vaciar los arreglos de ( Clientes, Obras, Ciudades, Creadores, Clasificaciones, Rangos de Precios )
            this.clientes = [];
            this.todosClientes = [];
            this.obras = [];
            this.todosObras = [];
            this.ciudades = [];
            this.todosCiudades = [];
            this.creadores = [];
            this.clasificacionCotizaciones = [];
            this.clasificacionObras = [];
            this.rangosPrecios = [];

            vue_global.ajax_peticion("ObtenerDatosFiltrosCotizaciones", null, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.clientes = respuesta.clientes;
                        this.todosClientes = respuesta.clientes;
                        this.obras = respuesta.obras;
                        this.todosObras = respuesta.obras;
                        this.ciudades = respuesta.ciudades;
                        this.todosCiudades = respuesta.ciudades;
                        this.creadores = respuesta.creadores;
                        this.clasificacionCotizaciones = respuesta.clasificacionCotizaciones;
                        this.clasificacionObras = respuesta.clasificacionObras;
                        this.rangosPrecios = respuesta.rangosPrecios;
                    }
                }
            ]);
        },
        BuscarCotizaciones() {
            const termino = document.getElementById("txt_busqueda_datatable").value.toLowerCase();
            // Destruir la tabla si está inicializada
            if ($.fn.dataTable.isDataTable("#table-cotizaciones")) {
                $("#table-cotizaciones").DataTable().destroy();
            }
            if (termino == "") {
                this.cotizaciones = this.todosCotizaciones.slice();
            } else {
                this.cotizaciones = this.todosCotizaciones.filter(cotizacion => {
                    return Object.values(cotizacion).some(valor =>
                    String(valor).toLowerCase().includes(termino)
                    );
                });
            }
            // Inicializar la tabla nuevamente
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion("table-cotizaciones", 25, false);
                $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                $('[data-bs-toggle="tooltip"]').tooltip();
            });
        },
        InicializarOnChange() {
            this.isUpdating = false;

            // --- CLIENTE ---
            $("#sel_filtro_cliente").on("change", () => {
                if (this.isUpdating) return;
                const clienteSeleccionado = $("#sel_filtro_cliente").val();
                this.isUpdating = true;

                if (clienteSeleccionado == "") {
                    this.clientes = this.todosClientes.slice();
                    this.obras = this.todosObras.slice();
                    this.ciudades = this.todosCiudades.slice();
                    $("#sel_filtro_obra").val("").trigger("change");
                    $("#sel_filtro_ciudad").val("").trigger("change");
                } else {
                    // Filtrar obras del cliente
                    this.obras = this.todosObras.filter(o => o.idCliente == clienteSeleccionado);

                    // Filtrar ciudades de esas obras
                    const ciudadesIds = [...new Set(this.obras.map(o => o.idCiudad))];
                    this.ciudades = this.todosCiudades.filter(c => ciudadesIds.includes(c.id));

                    // Reset valores si no están seleccionados
                    if (!this.obras.find(o => o.id == $("#sel_filtro_obra").val())) {
                        $("#sel_filtro_obra").val("").trigger("change");
                    }
                    if (!this.ciudades.find(c => c.id == $("#sel_filtro_ciudad").val())) {
                        $("#sel_filtro_ciudad").val("").trigger("change");
                    }

                    console.log("sel cliente:", this.obras, this.ciudades, clienteSeleccionado);
                    // verificar si la ciudad y la obra tienen solo un registro si es asi seleccionarlo
                    if (this.obras.length == 1) {
                        $("#sel_filtro_obra").val(this.obras[0].id).trigger("change");
                    }
                    if (this.ciudades.length == 1) {
                        $("#sel_filtro_ciudad").val(this.ciudades[0].id).trigger("change");
                    }
                }


                // Refrescar select2
                this.$nextTick(() => {
                    $(".select2Filtros").select2("destroy");
                    $(".select2Filtros").select2({ dropdownParent: $("#filter-container") });

                    this.isUpdating = false;
                });
            });

            // --- OBRA ---
            $("#sel_filtro_obra").on("change", () => {
                if (this.isUpdating) return;
                const obraSeleccionada = $("#sel_filtro_obra").val();
                this.isUpdating = true;

                if (obraSeleccionada == "") {
                    this.ciudades = this.todosCiudades.slice();
                    if ($("#sel_filtro_ciudad").val() != "") {
                        $("#sel_filtro_ciudad").val("").trigger("change");
                    }
                } else {
                    const obra = this.todosObras.find(o => o.id == obraSeleccionada);
                    if (obra) {
                        // Filtrar ciudad de la obra (solo si no estaba seleccionada)
                        if ($("#sel_filtro_ciudad").val() == "") {
                            this.ciudades = this.todosCiudades.filter(c => c.id == obra.idCiudad);
                            $("#sel_filtro_ciudad").val(obra.idCiudad).trigger("change");
                        }

                        // Filtrar cliente de la obra (solo si no estaba seleccionado)
                        if ($("#sel_filtro_cliente").val() == "") {
                            this.clientes = this.todosClientes.filter(c => c.id == obra.idCliente);
                            $("#sel_filtro_cliente").val(obra.idCliente).trigger("change");
                        }

                        console.log("sel obra:", this.ciudades, obraSeleccionada);
                    }
                }


            // Refrescar select2
                this.$nextTick(() => {
                    $(".select2Filtros").select2("destroy");
                    $(".select2Filtros").select2({ dropdownParent: $("#filter-container") });

                    this.isUpdating = false;
                
                });
            });

            // --- CIUDAD ---
            $("#sel_filtro_ciudad").on("change", () => {
                if (this.isUpdating) return;
                const ciudadSeleccionada = $("#sel_filtro_ciudad").val();
                this.isUpdating = true;

                if (ciudadSeleccionada == "") {
                    const obraSeleccionada = $("#sel_filtro_obra").val();
                    const clienteSeleccionado = $("#sel_filtro_cliente").val();

                    if (obraSeleccionada == "" && clienteSeleccionado == "") {
                        // 🔹 Solo resetear todo si NO hay cliente ni obra seleccionados
                        this.obras = this.todosObras.slice();
                        this.clientes = this.todosClientes.slice();
                        $("#sel_filtro_obra").val("").trigger("change");
                        $("#sel_filtro_cliente").val("").trigger("change");
                    }
                } else {
                    // ✅ Filtrado normal cuando se selecciona una ciudad
                    const obraSeleccionada = $("#sel_filtro_obra").val();
                    const clienteSeleccionado = $("#sel_filtro_cliente").val();

                    if (obraSeleccionada == "" || clienteSeleccionado == "") {
                        this.obras = this.todosObras.filter(o => o.idCiudad == ciudadSeleccionada);

                        if (obraSeleccionada == "" && this.obras.length == 1) {
                            $("#sel_filtro_obra").val(this.obras[0].id).trigger("change");
                        }

                        const clientesIds = [...new Set(this.obras.map(o => o.idCliente))];
                        if (clienteSeleccionado == "") {
                            this.clientes = this.todosClientes.filter(c => clientesIds.includes(c.id));
                            if (this.clientes.length == 1) {
                                $("#sel_filtro_cliente").val(this.clientes[0].id).trigger("change");
                            }
                        }

                        console.log("sel ciudad:", this.obras, this.clientes, ciudadSeleccionada);
                    }
                }


                // Refrescar select2
                this.$nextTick(() => {
                    $(".select2Filtros").select2("destroy");
                    $(".select2Filtros").select2({ dropdownParent: $("#filter-container") });

                    this.isUpdating = false;
                });
            });
        },
        formatoFechaTimestamp(timestamp, trueFalse = false) {
            return vue_global.formatoFechaTimestamp(timestamp, trueFalse);
        },


    },
    computed: {
        cantidadCotizacionesCreado() {
            return this.todosCotizaciones.filter(
                (cotizacion) => cotizacion.estado == 1
            ).length;
        },
        cantidadCotizacionesEnRevision() {
            return this.todosCotizaciones.filter(
                (cotizacion) => cotizacion.estado == 2
            ).length;
        },
        totalValorCotizacionesCreado() {
            return this.todosCotizaciones
                .filter((cotizacion) => cotizacion.estado == 1)
                .reduce(
                    (total, cotizacion) =>
                        total + parseFloat(cotizacion.total || 0),
                    0
                );
        },
        totalValorCotizacionesEnRevision() {
            return this.todosCotizaciones
                .filter((cotizacion) => cotizacion.estado == 2)
                .reduce(
                    (total, cotizacion) =>
                        total + parseFloat(cotizacion.total || 0),
                    0
                );
        },
        totalValorCotizacionesAprobado() {
            return this.todosCotizaciones
                .filter((cotizacion) => cotizacion.estado == 3)
                .reduce(
                    (total, cotizacion) =>
                        total + parseFloat(cotizacion.total || 0),
                    0
                );
        },
        totalValorCotizacionesNoAprobado() {
            return this.todosCotizaciones
                .filter((cotizacion) => cotizacion.estado == 4)
                .reduce(
                    (total, cotizacion) =>
                        total + parseFloat(cotizacion.total || 0),
                    0
                );
        },
        totalFiltros() {
            // Contar filtros activos, excluyendo 'estado', 'fechaCreacionHasta' y 'fechaAprobacionHasta'
            return Object.entries(this.registroFiltros)
                .filter(([key, value]) =>
                    key != 'estado' &&
                    key != 'fechaCreacionHasta' &&
                    key != 'fechaAprobacionHasta' &&
                    value
                )
            .length;
        },
    },
    props: ["tipoUser"],
    mounted() {
        this.ListarCotizaciones();
        this.ObtenerDatosFiltros();
        this.InicializarOnChange();
    },
    template: /* vue-html */ `
    <div id="lista-cotizaciones">

        <div class="row h-100" id="indicadores-estados">
            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body" style="margin-left: 0px !important; margin-right: 0px !important;">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-info text-info rounded-circle fs-3">
                                    <i class="ri-stack-line align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Creado</p>
                                    <h4 class=" mb-0">$ <span class="counter-value" data-target="19523.25">{{ formatear_numeros(totalValorCotizacionesCreado) }}</span>
                                </h4>
                            </div>
                            <div class="flex-shrink-0 align-self-end">
                                <span class="badge bg-success-subtle text-success">
                                    <i class="ri-arrow-up-s-fill align-middle me-1"></i>  <span></span>
                                </span>
                            </div>
                        </div>
                    </div>
                <!-- end card body -->
                </div>
                <!-- end card -->
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body" style="margin-left: 0px !important; margin-right: 0px !important;">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-warning text-warning rounded-circle fs-3">
                                    <i class="ri-time-line align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">En revisión</p>
                                    <h4 class=" mb-0">$ <span class="counter-value" data-target="19523.25">{{ formatear_numeros(totalValorCotizacionesEnRevision) }}</span>
                                </h4>
                            </div>
                            <div class="flex-shrink-0 align-self-end">
                                <span class="badge bg-success-subtle text-success">
                                    <i class="ri-arrow-up-s-fill align-middle me-1"></i> <span></span>
                                </span>
                            </div>
                        </div>
                    </div>
                <!-- end card body -->
                </div>
                <!-- end card -->
            </div>
            <!-- end col -->
            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body" style="margin-left: 0px !important; margin-right: 0px !important;">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-success text-success rounded-circle fs-3">
                                    <i class="ri-checkbox-circle-line align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">Aprobado -</p>
                                    <h4 class=" mb-0">$ <span class="counter-value" data-target="14799.44">{{ formatear_numeros(totalValorCotizacionesAprobado) }}</span>
                                </h4>
                            </div>
                            <div class="flex-shrink-0 align-self-end">
                                <span class="badge bg-danger-subtle text-danger">
                                    <i class="ri-arrow-down-s-fill align-middle me-1"></i> <span></span>
                                </span>
                            </div>
                        </div>
                    </div>
                <!-- end card body -->
                </div>
                <!-- end card -->
            </div>
            <!-- end col -->
            <div class="col-lg-3 col-md-6">
                <div class="card">
                    <div class="card-body" style="margin-left: 0px !important; margin-right: 0px !important;">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-soft-danger text-danger rounded-circle fs-3">
                                    <i class=" ri-close-circle-line align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">No aprobado</p>
                                    <h4 class=" mb-0">$ <span class="counter-value" data-target="14799.44">{{ formatear_numeros(totalValorCotizacionesNoAprobado) }}</span>
                                </h4>
                            </div>
                            <div class="flex-shrink-0 align-self-end">
                                <span class="badge bg-danger-subtle text-danger">
                                    <i class="ri-arrow-down-s-fill align-middle me-1"></i> <span></span>
                                </span>
                            </div>
                        </div>
                    </div>
                <!-- end card body -->
                </div>
                <!-- end card -->
            </div>
        </div>

        <div class="card">
            <div class="card-header border-0">
                <div class="d-flex align-items-center">
                    <h5 class="card-title mb-0 flex-grow-1">Cotizaciones</h5>
                    <button type="button" id="btn_nuevo_radicado" class="btn btn-sm btn-success waves-effect waves-light ms-auto" data-bs-toggle="modal" data-bs-target="#modal_radicacion" @click="NuevaCotizacion()">
                        <i class="ri-add-line align-bottom"></i> Nuevo
                    </button>
                </div>
            </div>
            <div class="card-body border  border-end-0 border-start-0 py-2 mb-2" style="margin-left: 0px !important; margin-right: 0px !important;">
                <div class="row">
                    <div class="d-flex align-items-center col-8 ps-0">
                        <ul class="nav nav-tabs nav-tabs-custom nav-success border-0" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link py-2 " :class="{ active: registroFiltros.estado == '0' }" style="cursor: pointer;" data-bs-toggle="tab" id="filtro-borrador" role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('0')">
                                <i class="ri-edit-line me-1 align-bottom"></i> Borrador
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link py-2 " :class="{ active: registroFiltros.estado == '1' }" style="cursor: pointer;" data-bs-toggle="tab" id="filtro-creado"  role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('1')">
                                <i class="ri-stack-line me-1 align-bottom"></i> Creado <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-show="cantidadCotizacionesCreado > 0">{{ cantidadCotizacionesCreado }}</span>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link py-2 " :class="{ active: registroFiltros.estado == '2' }" style="cursor: pointer;" data-bs-toggle="tab" id="filtro-en-revision"  role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('2')">
                                <i class="ri-time-line me-1 align-bottom"></i> En revisión <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-show="cantidadCotizacionesEnRevision > 0">{{ cantidadCotizacionesEnRevision }}</span>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link py-2 Pickups" :class="{ active: registroFiltros.estado == '3' }" style="cursor: pointer;" data-bs-toggle="tab" id="filtro-aprobado"  role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('3')">
                                <i class="ri-checkbox-circle-line me-1 align-bottom"></i> Aprobado
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link py-2 Pickups" :class="{ active: registroFiltros.estado == '4' }" style="cursor: pointer;" data-bs-toggle="tab" id="filtro-no-aprobado"  role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('4')">
                                <i class="ri-close-circle-line me-1 align-bottom"></i> No Aprobado </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link All py-2" :class="{ active: registroFiltros.estado == 'todos' }" style="cursor: pointer;" data-bs-toggle="tab" id="filtro-todos"  role="tab" aria-selected="false" tabindex="-1" @click="FiltrarCotizacionesEstado('todos')">
                                <i class="ri-apps-2-line me-1 align-bottom"></i> Todos </a>
                            </li>
                        </ul>
                    </div>
                    <div class="d-flex align-items-center justify-content-end col-4">
                        <div class="search-box" style="width: 280px !important;">
                            <input type="text" id="txt_busqueda_datatable" placeholder="Buscar" class="form-control search w-100" @keyup="BuscarCotizaciones">
                            <i class="ri-search-line search-icon"></i>
                        </div>
                        <button type="button" class="btn ms-2" :class="totalFiltros > 0 ? 'btn-soft-primary' : 'btn-primary'" @click="AbrirFiltros($event)">
                            <i class="ri-filter-3-line align-middle"></i> Filtros <span v-if="totalFiltros > 0">( {{ totalFiltros }} )</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body px-0 pt-2">
                <div id="lista_llena">
                <div class="table-responsive">
                    <table id="table-cotizaciones" class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
                    <thead class="text-muted table-light">
                        <tr>
                        <th>Código</th>
                        <th>Solicitud</th>
                        <th>Creado</th>
                        <th v-show="registroFiltros.estado == '3'">Aprobado</th>
                        <th>Obra</th>
                        <th>Cliente</th>
                        <th>Asesor</th>
                        <th>Total</th>
                        <th>Estado </td>
                        <th class="all"> Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="list form-check-all" id="tboby">
                        <tr style="cursor: pointer" v-for="(item, index) in cotizaciones">
                        <td class="text-uppercase " style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            <div>
                                <div class="lh-1">
                                    <span class="fs-13 text-info">{{(!item.codigo) ? 'Sin Código' : item.codigo }}</span>
                                </div>
                                <div class="lh-1">
                                    <span class="fs-12 text-muted">{{ item.version_actual ? 'V' + (item.version_actual.toString().padStart(3, '0')) : 'Sin versión' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            <span class="badge bg-soft-primary text-primary fs-12" v-if="item.codigo_solicitud">#{{ item.codigo_solicitud }}</span>
                            <span class="text-muted" v-else>—</span>
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            <div>
                                <div class="lh-1">
                                    <span class="fs-12">{{ formatoFechaTimestamp(item.fecha_creacion).split(' ').slice(0, 3).join(' ') }}</span>
                                </div>
                                <div class="lh-1">
                                    <span class="fs-11 text-muted">{{ formatoFechaTimestamp(item.fecha_creacion, true).split(' ').slice(3).join(' ') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)" v-show="registroFiltros.estado == '3'">
                            <div v-if="item.fecha_aprobacion">
                                <div class="lh-1">
                                    <span class="fs-12">{{ formatoFechaTimestamp(item.fecha_aprobacion).split(' ').slice(0, 3).join(' ') }}</span>
                                </div>
                                <div class="lh-1">
                                    <span class="fs-11 text-muted">{{ formatoFechaTimestamp(item.fecha_aprobacion, true).split(' ').slice(3).join(' ') }}</span>
                                </div>
                            </div>
                            <div v-else>
                                <span>Sin definir</span>
                            </div>
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            {{ item.obra }}
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            {{ item.cliente }}
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            {{ item.asesor }}
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            $ {{ formatear_numeros(item.total) }}
                        </td>
                        <td class="text-uppercase" style="cursor:pointer;" @click="MostrarCotizacion(item.id_cotizacion)">
                            <span class="badge bg-soft-dark text-dark" v-if="item.estado == 0">BORRADOR</span>
                            <span class="badge bg-soft-info text-info" v-if="item.estado == 1">CREADO</span>
                            <span class="badge bg-soft-warning text-warning" v-if="item.estado == 2">EN REVISIÓN</span>
                            <span class="badge bg-soft-success text-success" v-if="item.estado == 3">APROBADO</span>
                            <span class="badge bg-soft-danger text-danger" v-if="item.estado == 4">RECHAZADO</span>
                            <span class="badge bg-danger" v-if="item.estado == 5">ANULADO</span>
                        </td>
                        <td>
                            <a class="link-primary" href="#!" style="margin-inline: 5px" v-if="EsCotizacionEditable(item.estado)" @click="EditarCotizacion(item.id_cotizacion)" data-bs-toggle="tooltip" data-bs-placement="top" title="Editar">
                            <i class="ri-pencil-line align-middle fs-16"></i>
                            </a>
                            <a class="link-primary" href="#!" style="margin-inline: 5px" data-bs-toggle="tooltip" data-bs-placement="top" title="Empezar revisión" v-if="tipoUser == 'admin' && item.estado == 1" @click="EmpezarRevisionCotizacion(item.id_cotizacion)">
                            <i class="ri-time-line align-middle fs-16"></i>
                            </a>
                        </td>
                        </tr>
                    </tbody>
                    </table>
                </div>
                </div>
            </div>
        </div>

        <!-- Sección para los filtros -->
        <div class="filter-container" id="filter-container" style="display: none;
            position: absolute;
            top: 305px;
            right: 12px;
            width: 800px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 16px;
            z-index: 1000;
            text-align: left;">
            <h6 class="fs-14">Seleccionar Filtros</h6>

            <hr>
            <div class="mb-3">
                <div class="row g-3">
                    <!-- Filtro de Código -->
                    <div class="col-4">
                        <label class="form-label">Código</label>
                        <input type="text" class="form-control" placeholder="Código" id="txt_filtro_codigo">
                    </div>
                    <!-- Filtro de Fecha Creación -->
                    <div class="col-4">
                        <label class="form-label">Fecha Creación</label>
                        <input id="sel_fecha_creacion" type="text" data-provider="flatpickr" data-date-format="d M, Y" data-range-date="true"
                            placeholder="Seleccione fecha" aria-describedby="basic-addon1" readonly="readonly" class="form-control flatpickr-input">
                    </div>
                    <!-- Filtro de Fecha Aprobación -->
                    <div class="col-4">
                        <label class="form-label">Fecha Aprobación</label>
                        <input id="sel_fecha_aprobacion" type="text" data-provider="flatpickr" data-date-format="d M, Y" data-range-date="true"
                            placeholder="Seleccione fecha" aria-describedby="basic-addon1" readonly="readonly" class="form-control flatpickr-input">
                    </div>
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <div class="row g-3">
                    <!-- Filtro de Cliente -->
                    <div class="col-4">
                        <label class="form-label">Cliente</label>
                        <select class="form-select select2Filtros" id="sel_filtro_cliente">
                            <option value="">Seleccione...</option>
                            <option v-for="cliente in clientes" :value="cliente.id">{{ cliente.nombreCompletoBusqueda }}</option>
                        </select>
                    </div>
                    <!-- Filtro de Obra -->
                    <div class="col-4">
                        <label class="form-label">Obra</label>
                        <select class="form-select select2Filtros" id="sel_filtro_obra">
                            <option value="">Seleccione...</option>
                            <option v-for="obra in obras" :value="obra.id">{{ obra.nombre }}</option>
                        </select>
                    </div>
                    <!-- Filtro de Ciudad -->
                    <div class="col-4">
                        <label class="form-label">Ciudad</label>
                        <select class="form-select select2Filtros" id="sel_filtro_ciudad">
                            <option value="">Seleccione...</option>
                            <option v-for="ciudad in ciudades" :value="ciudad.id">{{ ciudad.municipio + ' - ' + ciudad.departamento }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <div class="row g-3">
                    <!-- Filtro de Clasificación Cotización -->
                    <div class="col-4">
                        <label class="form-label">Clasificación Cotización</label>
                        <select class="form-select select2Filtros" id="sel_filtro_clasificacion_cotizacion">
                            <option value="">Seleccione...</option>
                            <option v-for="clasificacion in clasificacionCotizaciones" :value="clasificacion.id">{{ clasificacion.nombre }}</option>
                        </select>
                    </div>
                    <!-- Filtro de Clasificación Obra -->
                    <div class="col-4">
                        <label class="form-label">Clasificación Obra</label>
                        <select class="form-select select2Filtros" id="sel_filtro_clasificacion_obra">
                            <option value="">Seleccione...</option>
                            <option v-for="clasificacion in clasificacionObras" :value="clasificacion.id">{{ clasificacion.nombre }}</option>
                        </select>
                    </div>
                    <!-- Filtro de Rango Precios -->
                    <div class="col-4">
                        <label class="form-label">Rango Precios</label>
                        <select class="form-select select2Filtros" id="sel_filtro_rango_precios">
                            <option value="">Seleccione...</option>
                            <option v-for="rango in rangosPrecios" :value="rango.id">{{ rango.descripcion }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr>

            <div class="mb-3">
                <div class="row g-3">
                    <!-- Filtro de Creador -->
                    <div class="col-6">
                        <label class="form-label">Creador</label>
                        <select class="form-select select2Filtros" id="sel_filtro_creador">
                            <option value="">Seleccione...</option>
                            <option v-for="creador in creadores" :value="creador.id">{{ creador.name }}</option>
                        </select>
                    </div>
                </div>
            </div>

            <hr>

            <!-- Botones -->
            <div class="d-flex justify-content-between mt-3">
                <button class="btn btn-light" @click="CerrarFiltros">Cerrar</button>
                <div>
                    <button class="btn btn-danger" @click="LimpiarFiltros">Limpiar</button>
                    <button class="btn btn-primary" @click="AplicarFiltros">Aplicar</button>
                </div>
            </div>
        </div>

    </div>
    `,
});
