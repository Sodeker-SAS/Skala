// Cumplimiento de la programación semanal de producción.
// Áreas y líneas salen de Capacidad instalada; lo programado y su resultado, de ListarCumplimientoProgramacion.
// Cada área programada de una OP se evalúa por separado según la actividad de la OP: cumplida si ya pasó
// el área, con novedad si sigue dentro y no cumplida si no llegó (pendiente en la semana en curso).
// Una semana terminada se mide con la actividad en que quedó cada OP el domingo (corte semanal).
// La OP se resume: cumplida (todas sus áreas), no cumplida (ninguna) o con novedad (el resto).

const MESES = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];
// Filas del detalle que se pintan de entrada y en cada tramo al hacer scroll
const FILAS_POR_TRAMO = 100;

var vue_cumplimiento_programacion = new Vue({
    el: "#app",
    data: {
        areas: [],
        lineas: [],
        // Fecha de hoy en Bogotá según el servidor (AAAA-MM-DD)
        hoy: null,
        // 0 = semana actual, -1 = anterior; se entra viendo la actual
        desplazamiento: 0,
        // Respuesta del servidor por desplazamiento
        semanas: {},
        agrupacion: "op",
        filtro: "pendientes",
        radicadoDetalle: null,
        busqueda: "",
        cargando: true,
        limiteFilas: FILAS_POR_TRAMO,
    },
    computed: {
        semana() {
            return this.Semana(this.desplazamiento);
        },
        respuesta() {
            return this.semanas[this.desplazamiento] || null;
        },
        cargandoSemana() {
            return this.respuesta === null;
        },
        enCurso() {
            return this.respuesta ? this.respuesta.en_curso : this.desplazamiento == 0;
        },
        cortePendiente() {
            return this.respuesta ? this.respuesta.corte_pendiente : false;
        },
        // Una fila por área programada de cada OP
        evaluaciones() {
            return this.respuesta ? this.respuesta.evaluaciones : [];
        },
        hayDatos() {
            return this.evaluaciones.length > 0;
        },
        // Resumen por OP
        ops() {
            var porId = new Map();
            this.evaluaciones.forEach((evaluacion) => {
                var op = porId.get(evaluacion.id);
                if (!op) {
                    op = { id: evaluacion.id, op: evaluacion.op, rad: evaluacion.rad, obra: evaluacion.obra, m2: evaluacion.m2, actividad: evaluacion.actividad, areas: [] };
                    porId.set(evaluacion.id, op);
                }
                op.areas.push(evaluacion);
            });
            return [...porId.values()].map((op) => ({ ...op, estado: this.EstadoGrupo(op.areas.map((area) => area.resultado)) }));
        },
        radicados() {
            var porRadicado = new Map();
            this.ops.forEach((op) => {
                var radicado = porRadicado.get(op.rad);
                if (!radicado) {
                    radicado = { rad: op.rad, obra: op.obra, ops: [] };
                    porRadicado.set(op.rad, radicado);
                }
                radicado.ops.push(op);
            });
            return [...porRadicado.values()].map((radicado) => {
                var evaluaciones = radicado.ops.flatMap((op) => op.areas);
                var programado = evaluaciones.reduce((total, item) => total + item.m2, 0);
                var cumplido = evaluaciones.filter((item) => item.resultado == "cumplida").reduce((total, item) => total + item.m2, 0);
                var cumplidas = radicado.ops.filter((op) => op.estado == "cumplida").length;
                return {
                    ...radicado,
                    estado: this.EstadoGrupo(radicado.ops.map((op) => op.estado)),
                    cumplidas,
                    programado,
                    cumplido,
                    pctOps: Math.round((cumplidas / radicado.ops.length) * 100),
                };
            });
        },
        resumen() {
            var programado = this.evaluaciones.reduce((total, item) => total + item.m2, 0);
            var cumplido = this.evaluaciones.filter((item) => item.resultado == "cumplida").reduce((total, item) => total + item.m2, 0);
            var porEstado = (estado) => {
                var ops = this.ops.filter((op) => op.estado == estado);
                return { cantidad: ops.length, m2: ops.reduce((total, op) => total + op.m2, 0) };
            };
            return {
                programado,
                cumplido,
                pct: programado > 0 ? (cumplido / programado) * 100 : 0,
                cumplidas: porEstado("cumplida"),
                novedad: porEstado("novedad"),
                // En la semana en curso lo que falta es pendiente; en una terminada, no cumplido
                faltantes: porEstado(this.enCurso ? "pendiente" : "no"),
            };
        },
        // Tarjetas de resultado de las OP: cumplidas, con novedad y no cumplidas (o pendientes)
        resultadosOp() {
            var total = this.ops.length || 1;
            var items = [
                { clave: "cumplida", titulo: "Cumplidas", datos: this.resumen.cumplidas, detalle: "pasaron las áreas programadas", icono: "ri-checkbox-circle-line", claseIcono: "bg-soft-success text-success" },
                { clave: "novedad", titulo: "Con novedad", datos: this.resumen.novedad, detalle: "siguen dentro de un área", icono: "ri-error-warning-line", claseIcono: "bg-soft-warning text-warning" },
                this.enCurso
                    ? { clave: "pendiente", titulo: "Pendientes", datos: this.resumen.faltantes, detalle: "aún no llegan al área", icono: "ri-time-line", claseIcono: "bg-light text-muted" }
                    : { clave: "no", titulo: "No cumplidas", datos: this.resumen.faltantes, detalle: "no llegaron al área", icono: "ri-close-circle-line", claseIcono: "bg-soft-danger text-danger" },
            ];
            return items.map((item) => ({ ...item, cantidad: item.datos.cantidad, m2: item.datos.m2, pct: Math.round((item.datos.cantidad / total) * 100) }));
        },
        cumplimientoAreas() {
            return this.areas.map((area) => {
                var items = this.evaluaciones.filter((item) => item.area == area.codigo);
                var datos = this.Cumplimiento(items);
                var lineas = [];
                if (area.codigo == "ENSAMBLE") {
                    lineas = this.lineas
                        .map((linea) => ({ descripcion: linea.descripcion, ...this.Cumplimiento(items.filter((item) => item.linea == linea.descripcion)) }))
                        .filter((linea) => linea.programado > 0);
                }
                return { ...area, ...datos, lineas };
            });
        },
        // OP y radicados que coinciden con la búsqueda (antes del filtro de estado)
        opsBuscadas() {
            return this.ops.filter((op) => this.CoincideBusqueda(op));
        },
        radicadosBuscados() {
            return this.radicados.filter((radicado) => this.CoincideBusqueda({ rad: radicado.rad, obra: radicado.obra, areas: [] }) || radicado.ops.some((op) => this.CoincideBusqueda(op)));
        },
        filasOp() {
            return this.opsBuscadas.filter((op) => this.PasaFiltro(op.estado));
        },
        filasRadicado() {
            return this.radicadosBuscados.filter((radicado) => this.PasaFiltro(radicado.estado));
        },
        // Solo las filas que se pintan
        filasOpVisibles() {
            return this.filasOp.slice(0, this.limiteFilas);
        },
        filasRadicadoVisibles() {
            return this.filasRadicado.slice(0, this.limiteFilas);
        },
        filasSinPintar() {
            var total = this.agrupacion == "op" ? this.filasOp.length : this.filasRadicado.length;
            return Math.max(total - this.limiteFilas, 0);
        },
        conteos() {
            var lista = this.agrupacion == "op" ? this.opsBuscadas : this.radicadosBuscados;
            var cumplidas = lista.filter((item) => item.estado == "cumplida").length;
            return { pendientes: lista.length - cumplidas, cumplidas, todas: lista.length };
        },
        // Cambia cuando cambia lo que se lista; al cambiar, el detalle vuelve al primer tramo
        firmaVista() {
            return [this.desplazamiento, this.agrupacion, this.filtro, this.busqueda].join("|");
        },
        firmaTooltips() {
            return [this.firmaVista, this.limiteFilas, this.areas.length, this.cargandoSemana].join("|");
        },
    },
    watch: {
        firmaTooltips() {
            this.$nextTick(() => {
                this.CerrarTooltips();
            });
        },
        firmaVista() {
            this.limiteFilas = FILAS_POR_TRAMO;
            this.$nextTick(() => {
                $(".tabla-detalle").scrollTop(0);
            });
        },
    },
    created() {
        this.Listar();
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.IniciarTooltips();
        // Al recargar la página empieza siempre desde arriba, sin restaurar el scroll anterior
        if ("scrollRestoration" in history) {
            history.scrollRestoration = "manual";
        }
        window.scrollTo(0, 0);
    },
    methods: {
        // Áreas y líneas reales de Capacidad instalada; después, el cumplimiento de la semana
        Listar() {
            vue_global.ajax_peticion("ListarCapacidadInstalada", null, [
                (respuesta) => {
                    this.cargando = false;
                    if (respuesta.Tipo != "success") {
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        return;
                    }
                    this.areas = respuesta.areas;
                    this.lineas = respuesta.lineas;
                    this.CargarSemana(this.desplazamiento);
                },
            ]);
        },
        // Trae el cumplimiento de la semana; las ya consultadas no se vuelven a pedir
        CargarSemana(desplazamiento) {
            if (this.semanas[desplazamiento]) {
                return;
            }
            vue_global.ajax_peticion("ListarCumplimientoProgramacion", { desplazamiento }, [
                (respuesta) => {
                    if (respuesta.Tipo != "success") {
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        return;
                    }
                    this.hoy = respuesta.hoy;
                    this.$set(this.semanas, desplazamiento, respuesta);
                },
            ]);
        },
        // Semana de lunes a domingo a "desplazamiento" semanas de la actual; en pantalla solo el rango
        Semana(desplazamiento) {
            // Con la fecha del servidor; mientras llega, la del navegador
            var hoy = this.hoy ? new Date(Number(this.hoy.substr(0, 4)), Number(this.hoy.substr(5, 2)) - 1, Number(this.hoy.substr(8, 2))) : new Date();
            var lunes = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() - ((hoy.getDay() + 6) % 7) + desplazamiento * 7);
            var domingo = new Date(lunes.getFullYear(), lunes.getMonth(), lunes.getDate() + 6);
            var rango = "del " + lunes.getDate() + (lunes.getMonth() != domingo.getMonth() ? " " + MESES[lunes.getMonth()] : "") + " al " + domingo.getDate() + " " + MESES[domingo.getMonth()];
            if (domingo.getFullYear() != hoy.getFullYear()) {
                rango += " de " + domingo.getFullYear();
            }
            return { rango };
        },
        IrSemana(paso) {
            var destino = this.desplazamiento + paso;
            if (destino > 0) {
                return;
            }
            this.desplazamiento = destino;
            this.CargarSemana(destino);
        },
        // cumplida si todos lo son; no / pendiente si ninguno avanzó; novedad en otro caso
        EstadoGrupo(estados) {
            if (estados.every((estado) => estado == "cumplida")) return "cumplida";
            if (estados.every((estado) => estado == "no")) return "no";
            if (estados.every((estado) => estado == "pendiente")) return "pendiente";
            if (estados.every((estado) => estado == "no" || estado == "pendiente")) return this.enCurso ? "pendiente" : "no";
            return "novedad";
        },
        Cumplimiento(items) {
            var programado = items.reduce((total, item) => total + item.m2, 0);
            var cumplido = items.filter((item) => item.resultado == "cumplida").reduce((total, item) => total + item.m2, 0);
            var pct = programado > 0 ? Math.round((cumplido / programado) * 100) : 0;
            return { programado, cumplido, pct };
        },
        // Busca por N. OP, radicado, obra, áreas programadas y actividad
        CoincideBusqueda(op) {
            var texto = this.busqueda.trim().toLowerCase();
            if (texto == "") {
                return true;
            }
            var campos = [op.op, op.rad, op.obra, op.actividad ? this.NombreActividad(op.actividad) : ""].concat(op.areas.map((area) => this.NombreArea(area.area)));
            return campos.some((campo) => String(campo || "").toLowerCase().indexOf(texto) !== -1);
        },
        PasaFiltro(estado) {
            if (this.filtro == "cumplidas") return estado == "cumplida";
            if (this.filtro == "pendientes") return estado != "cumplida";
            return true;
        },
        NombreArea(codigo) {
            var area = this.areas.find((item) => item.codigo == codigo);
            return area ? area.nombre : codigo;
        },
        NombreActividad(codigo) {
            if (!codigo) return "";
            var area = this.areas.find((item) => item.codigo == codigo);
            if (area) return area.nombre;
            return codigo.charAt(0) + codigo.substring(1).toLowerCase();
        },
        EtiquetaEstado(estado) {
            return { cumplida: "Cumplida", novedad: "Con novedad", no: "No cumplida", pendiente: "Pendiente" }[estado];
        },
        ClaseEstado(estado) {
            return { cumplida: "bg-soft-success text-success", novedad: "bg-soft-warning text-warning", no: "bg-soft-danger text-danger", pendiente: "bg-light text-muted" }[estado];
        },
        // Ícono del resultado de cada área programada
        IconoResultado(resultado) {
            return {
                cumplida: "ri-checkbox-circle-fill text-success",
                novedad: "ri-time-line text-warning",
                no: "ri-close-circle-fill text-danger",
                pendiente: "ri-time-line text-muted",
            }[resultado];
        },
        VerRadicado(radicado) {
            this.radicadoDetalle = radicado;
            $("#modal_radicado").modal("show");
        },
        // Un solo tooltip delegado en #app (igual que en la programación): cada elemento crea el suyo
        // al pasar el mouse y el título se lee al mostrarlo, aunque Vue lo haya cambiado.
        IniciarTooltips() {
            $('#app [data-bs-toggle="tooltip"]').tooltip("dispose");
            $("#app").tooltip({
                selector: '[data-bs-toggle="tooltip"]',
                title: function () {
                    var titulo = this.getAttribute("title");
                    if (titulo) {
                        this.setAttribute("data-bs-original-title", titulo);
                        this.removeAttribute("title");
                    }
                    return this.getAttribute("data-bs-original-title") || "";
                },
            });
        },
        CerrarTooltips() {
            $(".tooltip").remove();
        },
        // Pinta el siguiente tramo de filas al acercarse al final del detalle
        CrecerTabla(evento) {
            var tabla = evento.target;
            if (this.filasSinPintar > 0 && tabla.scrollTop + tabla.clientHeight >= tabla.scrollHeight - 200) {
                this.limiteFilas += FILAS_POR_TRAMO;
            }
        },
        FormatoNumero(valor) {
            return (Number(valor) || 0).toLocaleString("es-CO", { maximumFractionDigits: 1 });
        },
    },
});
