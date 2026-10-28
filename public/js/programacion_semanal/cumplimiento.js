// Cumplimiento de la programación semanal de producción.
// Por ahora solo frontend: áreas y líneas son reales (ListarCapacidadInstalada);
// las OP programadas y su resultado son de ejemplo hasta hacer el backend.
// Cada área programada de una OP se evalúa por separado; la OP se resume:
// cumplida (todas sus áreas), no cumplida (ninguna) o con novedad (el resto).
// En la semana en curso lo que aún no se hace queda "pendiente", no "no cumplida".

const MESES = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];
// Meta de cumplimiento en m²; queda fija hasta definir dónde se configura
const META_CUMPLIMIENTO = 85;

// OP de ejemplo: op → [radicado, obra, m², actividad actual]
const OPS_EJEMPLO = {
    "617212": ["3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", 88.9, "TROQUELADO"],
    "617210": ["3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", 98.4, "ENSAMBLE"],
    "617211": ["3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", 102.7, "ENSAMBLE"],
    "617213": ["3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", 64.1, "CORTE"],
    "617338": ["1020180010", "ALTTO SALITRE ETAPA 1", 72.4, "CORTE"],
    "617340": ["1020180010", "ALTTO SALITRE ETAPA 1", 84.6, "CORTE"],
    "617341": ["1020180010", "ALTTO SALITRE ETAPA 1", 91.2, "PINTURA"],
    "616759": ["3001841031", "EDIFICIO ARTIE 84-CON BENEFICIOS", 61.5, "CALIDAD"],
    "616760": ["3001841031", "EDIFICIO ARTIE 84-CON BENEFICIOS", 27.3, "ENSAMBLE"],
    "616833": ["1020021044", "CORAL ET1 - SUMINISTRO", 59.8, "CALIDAD"],
    "617140": ["3001970011", "RIVANA ET2 | HOTEL N3 SUMINISTRO", 51.0, "ENSAMBLE"],
    "617141": ["3001970011", "RIVANA ET2 | HOTEL N3 SUMINISTRO", 45.0, "TROQUELADO"],
    "607350500008": ["3002109005", "COLEGIO ALFONSO PUMAREJO", 3.1, "SILICONA"],
    "607350600005": ["3002109005", "COLEGIO ALFONSO PUMAREJO", 3.9, "SILICONA"],
    "607350700002": ["3002109005", "COLEGIO ALFONSO PUMAREJO", 7.6, "ENSAMBLE"],
    "617006": ["3002108004", "VELODROMO GIBRALTAR", 32.5, "TROQUELADO"],
    "617401": ["1020092007", "PROYECTO LUMINA", 41.3, "SIN INICIAR"],
    "617402": ["1020092007", "PROYECTO LUMINA", 39.8, "SIN INICIAR"],
    "617403": ["1020092007", "PROYECTO LUMINA", 38.0, "SIN INICIAR"],
};

// Programación evaluada de ejemplo por semana (-1 = anterior, 0 = actual):
// [op, área, línea, resultado] con resultado cumplida | novedad | no | pendiente
const EVALUACION_EJEMPLO = {
    "-1": [
        ["617212", "ENSAMBLE", "L6", "no"], ["617210", "ENSAMBLE", "L6", "cumplida"], ["617211", "ENSAMBLE", "L6", "cumplida"],
        ["617213", "CORTE", null, "cumplida"], ["617338", "TROQUELADO", null, "no"], ["617340", "CORTE", null, "cumplida"],
        ["617341", "PINTURA", null, "cumplida"], ["616759", "DESPACHO", null, "no"], ["616760", "ENSAMBLE", "L6", "cumplida"],
        ["616760", "CALIDAD", null, "novedad"], ["616833", "DESPACHO", null, "no"], ["617140", "ENSAMBLE", "L6", "novedad"],
        ["617141", "TROQUELADO", null, "cumplida"], ["607350500008", "ENSAMBLE", "L0", "novedad"], ["607350600005", "ENSAMBLE", "L0", "cumplida"],
        ["607350700002", "ENSAMBLE", "L0", "cumplida"], ["617006", "ENSAMBLE", "L1", "cumplida"], ["617006", "CALIDAD", null, "cumplida"],
        ["617401", "PINTURA", null, "cumplida"], ["617402", "PINTURA", null, "novedad"], ["617403", "PINTURA", null, "no"],
    ],
    "0": [
        ["617212", "TROQUELADO", null, "novedad"], ["617212", "ENSAMBLE", "L6", "pendiente"], ["617338", "CORTE", null, "cumplida"],
        ["616759", "CALIDAD", null, "cumplida"], ["616833", "CALIDAD", null, "novedad"], ["617140", "ENSAMBLE", "L6", "novedad"],
        ["607350500008", "ENSAMBLE", "L0", "cumplida"], ["617210", "ENSAMBLE", "L6", "pendiente"], ["617211", "ENSAMBLE", "L6", "pendiente"],
    ],
};
// Más OP y resultados generados para ver la pantalla con volumen real (datos_ejemplo.js)
DatosEjemploProgramacion.ops.forEach((op) => {
    OPS_EJEMPLO[op.op] = [op.rad, op.obra, op.m2, op.actividad];
});
EVALUACION_EJEMPLO["-1"].push(...DatosEjemploProgramacion.evaluacion["-1"]);
EVALUACION_EJEMPLO["0"].push(...DatosEjemploProgramacion.evaluacion["0"]);

var vue_cumplimiento_programacion = new Vue({
    el: "#app",
    data: {
        areas: [],
        lineas: [],
        // 0 = semana actual, -1 = anterior; se entra viendo la actual
        desplazamiento: 0,
        agrupacion: "op",
        filtro: "pendientes",
        radicadoDetalle: null,
        busqueda: "",
        meta: META_CUMPLIMIENTO,
        cargando: true,
    },
    computed: {
        semana() {
            return this.Semana(this.desplazamiento);
        },
        enCurso() {
            return this.desplazamiento == 0;
        },
        // Una fila por área programada de cada OP
        evaluaciones() {
            var filas = EVALUACION_EJEMPLO[String(this.desplazamiento)] || [];
            return filas.map(([op, area, linea, resultado]) => {
                var [rad, obra, m2, actividad] = OPS_EJEMPLO[op];
                return { op, area, linea, resultado, rad, obra, m2, actividad };
            });
        },
        hayDatos() {
            return this.evaluaciones.length > 0;
        },
        // Resumen por OP
        ops() {
            var lista = [];
            this.evaluaciones.forEach((evaluacion) => {
                var op = lista.find((item) => item.op == evaluacion.op);
                if (!op) {
                    op = { op: evaluacion.op, rad: evaluacion.rad, obra: evaluacion.obra, m2: evaluacion.m2, actividad: evaluacion.actividad, areas: [] };
                    lista.push(op);
                }
                op.areas.push(evaluacion);
            });
            return lista.map((op) => ({ ...op, estado: this.EstadoGrupo(op.areas.map((area) => area.resultado)) }));
        },
        radicados() {
            var lista = [];
            this.ops.forEach((op) => {
                var radicado = lista.find((item) => item.rad == op.rad);
                if (!radicado) {
                    radicado = { rad: op.rad, obra: op.obra, ops: [] };
                    lista.push(radicado);
                }
                radicado.ops.push(op);
            });
            return lista.map((radicado) => {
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
                // En la semana en curso lo que falta es pendiente; en una cerrada, no cumplido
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
        conteos() {
            var lista = this.agrupacion == "op" ? this.opsBuscadas : this.radicadosBuscados;
            var cumplidas = lista.filter((item) => item.estado == "cumplida").length;
            return { pendientes: lista.length - cumplidas, cumplidas, todas: lista.length };
        },
        firmaTooltips() {
            return [this.desplazamiento, this.agrupacion, this.filtro, this.busqueda, this.areas.length].join("|");
        },
    },
    watch: {
        firmaTooltips() {
            this.$nextTick(() => {
                this.IniciarTooltips();
            });
        },
    },
    created() {
        this.Listar();
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        // Al recargar la página empieza siempre desde arriba, sin restaurar el scroll anterior
        if ("scrollRestoration" in history) {
            history.scrollRestoration = "manual";
        }
        window.scrollTo(0, 0);
    },
    methods: {
        // Áreas y líneas reales de Capacidad instalada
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
                },
            ]);
        },
        // Semana de lunes a domingo a "desplazamiento" semanas de la actual; en pantalla solo el rango
        Semana(desplazamiento) {
            var hoy = new Date();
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
        // Busca por N. OP, radicado, obra, áreas programadas y actividad actual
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
        ClaseBarra(pct) {
            return pct < this.meta ? "bg-danger" : "bg-primary";
        },
        ClasePorcentaje(pct) {
            return pct < this.meta ? "text-danger" : "text-primary";
        },
        VerRadicado(radicado) {
            this.radicadoDetalle = radicado;
            $("#modal_radicado").modal("show");
            this.$nextTick(() => {
                this.IniciarTooltips();
            });
        },
        IniciarTooltips() {
            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
            $(".tooltip").remove();
            $('[data-bs-toggle="tooltip"]').tooltip();
        },
        FormatoNumero(valor) {
            return (Number(valor) || 0).toLocaleString("es-CO", { maximumFractionDigits: 1 });
        },
    },
});
