// Cumplimiento de la programación semanal de producción.
// Áreas y líneas salen de Capacidad instalada; lo programado y su resultado, de ListarCumplimientoProgramacion.
// Cada área programada de una OP se evalúa por separado según la actividad de la OP: cumplida si ya pasó
// el área y no cumplida si no, también en la semana en curso (el aviso superior indica que se actualiza).
// Una semana terminada se mide con la actividad en que quedó cada OP el domingo (corte semanal).
// La OP es cumplida si pasó todas sus áreas y no cumplida en otro caso. Aparte, puede tener novedades de
// producción abiertas (hoy, o al cierre del domingo en una semana terminada): una OP cumplida o no cumplida
// puede estar además «con novedad». Los % de las OP se calculan solo entre cumplidas y no cumplidas.

const MESES = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];
// Actividades cuyo proceso tiene estado (0/null sin empezar, 1 en proceso, 2 finalizado, 3 devolución)
const ACTIVIDADES_CON_ESTADO = ["CORTE", "TROQUELADO", "ENSAMBLE", "SILICONA", "CALIDAD", "DESPACHO", "VIDRIO"];
// Filas del detalle que se pintan de entrada y en cada tramo al hacer scroll
const FILAS_POR_TRAMO = 100;

// La semana que se ve queda en la URL (?semana=AAAA-SS) para que al refrescar se vuelva a ella.
// Se guarda la clave y no el desplazamiento, así el enlace sigue apuntando a la misma semana otro día.
function DesplazamientoDeUrl(maximo) {
    var coincidencia = /^(\d{4})-(\d{2})$/.exec(new URLSearchParams(location.search).get("semana") || "");
    if (!coincidencia) {
        return 0;
    }
    var anio = Number(coincidencia[1]);
    var numero = Number(coincidencia[2]);
    // Lunes de la semana ISO: la semana 1 es la que contiene el 4 de enero
    var cuatroEnero = new Date(anio, 0, 4);
    var lunesSemana = new Date(anio, 0, 4 - ((cuatroEnero.getDay() + 6) % 7) + (numero - 1) * 7);
    var hoy = new Date();
    var lunesActual = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() - ((hoy.getDay() + 6) % 7));
    return Math.min(Math.round((lunesSemana - lunesActual) / 604800000), maximo);
}
function GuardarSemanaEnUrl(clave, esActual) {
    var url = new URL(location.href);
    if (esActual) {
        url.searchParams.delete("semana");
    } else {
        url.searchParams.set("semana", clave);
    }
    history.replaceState(null, "", url);
}

var vue_cumplimiento_programacion = new Vue({
    el: "#app",
    data: {
        areas: [],
        lineas: [],
        // Fecha de hoy en Bogotá según el servidor (AAAA-MM-DD)
        hoy: null,
        // 0 = semana actual, -1 = anterior; arranca en la semana de la URL (la actual si no trae)
        desplazamiento: DesplazamientoDeUrl(0),
        // Respuesta del servidor por desplazamiento
        semanas: {},
        agrupacion: "op",
        filtro: "no",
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
                    op = { id: evaluacion.id, op: evaluacion.op, rad: evaluacion.rad, obra: evaluacion.obra, m2: evaluacion.m2, actividad: evaluacion.actividad, estado_actividad: evaluacion.estado_actividad, novedades: evaluacion.novedades, areas: [] };
                    porId.set(evaluacion.id, op);
                }
                op.areas.push(evaluacion);
            });
            return [...porId.values()].map((op) => ({ ...op, estado: this.EstadoOp(op) }));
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
                    estado: radicado.ops.every((op) => op.estado == "cumplida") ? "cumplida" : "no",
                    novedades: radicado.ops.reduce((total, op) => total + op.novedades, 0),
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
            var resumir = (ops) => ({ cantidad: ops.length, m2: ops.reduce((total, op) => total + op.m2, 0) });
            var porEstado = (estado) => resumir(this.ops.filter((op) => op.estado == estado));
            return {
                programado,
                cumplido,
                pct: programado > 0 ? (cumplido / programado) * 100 : 0,
                cumplidas: porEstado("cumplida"),
                faltantes: porEstado("no"),
                // Independiente del resultado: cumplidas o no cumplidas con novedades abiertas
                novedad: resumir(this.ops.filter((op) => op.novedades > 0)),
            };
        },
        // Tarjetas de las OP: cumplidas y no cumplidas (suman el total, con su %) y, aparte, con novedad (sin %)
        resultadosOp() {
            var total = this.ops.length || 1;
            var items = [
                { clave: "cumplida", titulo: "Cumplidas", datos: this.resumen.cumplidas, conPct: true, detalle: "pasaron las áreas programadas", icono: "ri-checkbox-circle-line", claseIcono: "bg-soft-success text-success" },
                { clave: "no", titulo: "No cumplidas", datos: this.resumen.faltantes, conPct: true, detalle: "no han pasado sus áreas programadas", icono: "ri-close-circle-line", claseIcono: "bg-soft-danger text-danger" },
                { clave: "novedad", titulo: "Con novedad", datos: this.resumen.novedad, conPct: false, detalle: "tienen novedades abiertas", icono: "ri-error-warning-line", claseIcono: "bg-soft-warning text-warning" },
            ];
            return items.map((item) => ({ ...item, cantidad: item.datos.cantidad, m2: item.datos.m2, pct: item.conPct ? Math.round((item.datos.cantidad / total) * 100) : null }));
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
            return { no: lista.length - cumplidas, cumplidas, todas: lista.length };
        },
        // Cambia cuando cambia lo que se lista; al cambiar, el detalle vuelve al primer tramo
        firmaVista() {
            return [this.desplazamiento, this.agrupacion, this.filtro, this.busqueda].join("|");
        },
        firmaTooltips() {
            return [this.firmaVista, this.limiteFilas, this.areas.length, this.cargandoSemana].join("|");
        },
        // Se exporta la semana que se ve, solo si tiene algo programado
        puedeExportar() {
            return !this.cargandoSemana && this.hayDatos;
        },
    },
    watch: {
        desplazamiento() {
            GuardarSemanaEnUrl(this.semana.clave, this.desplazamiento == 0);
        },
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
        // Si la URL traía una semana fuera de alcance (o inválida), queda la que realmente se muestra
        GuardarSemanaEnUrl(this.semana.clave, this.desplazamiento == 0);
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
            var jueves = new Date(lunes.getFullYear(), lunes.getMonth(), lunes.getDate() + 3);
            var numero = Math.ceil(((jueves - new Date(jueves.getFullYear(), 0, 1)) / 86400000 + 1) / 7);
            var rango = "del " + lunes.getDate() + (lunes.getMonth() != domingo.getMonth() ? " " + MESES[lunes.getMonth()] : "") + " al " + domingo.getDate() + " " + MESES[domingo.getMonth()];
            if (domingo.getFullYear() != hoy.getFullYear()) {
                rango += " de " + domingo.getFullYear();
            }
            return { clave: jueves.getFullYear() + "-" + String(numero).padStart(2, "0"), rango };
        },
        // Excel de lo programado en la semana que se ve, con su resultado
        Exportar() {
            if (!this.puedeExportar) {
                return;
            }
            vue_global.ajax_peticion_exportar("ExportarProgramacionSemana", { clave: this.semana.clave }, [() => {}], "Programacion_semanal_" + this.semana.clave + ".xlsx");
        },
        IrSemana(paso) {
            var destino = this.desplazamiento + paso;
            if (destino > 0) {
                return;
            }
            this.desplazamiento = destino;
            this.CargarSemana(destino);
        },
        // Cumplida solo si pasó todas sus áreas programadas; las novedades van aparte
        EstadoOp(op) {
            return op.areas.every((area) => area.resultado == "cumplida") ? "cumplida" : "no";
        },
        TituloNovedades(item) {
            return item.novedades == 1 ? "1 novedad abierta" : item.novedades + " novedades abiertas";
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
            if (this.filtro == "no") return estado == "no";
            return true;
        },
        NombreArea(codigo) {
            var area = this.areas.find((item) => item.codigo == codigo);
            return area ? area.nombre : codigo;
        },
        // Actividad con el estado de su proceso: "Troquelado · en proceso". Pintura, Despachado y las
        // actividades que no son procesos no llevan estado.
        TextoActividad(op) {
            var nombre = this.NombreActividad(op.actividad);
            if (!ACTIVIDADES_CON_ESTADO.includes(op.actividad)) {
                return nombre;
            }
            var estado = { 0: "sin empezar", 1: "en proceso", 2: "finalizado", 3: "devolución" }[op.estado_actividad || 0];
            return estado ? nombre + " · " + estado : nombre;
        },
        NombreActividad(codigo) {
            if (!codigo) return "";
            var area = this.areas.find((item) => item.codigo == codigo);
            if (area) return area.nombre;
            return codigo.charAt(0) + codigo.substring(1).toLowerCase();
        },
        EtiquetaEstado(estado) {
            return { cumplida: "Cumplida", no: "No cumplida" }[estado];
        },
        ClaseEstado(estado) {
            return { cumplida: "bg-soft-success text-success", no: "bg-soft-danger text-danger" }[estado];
        },
        // Ícono del resultado de cada área programada
        IconoResultado(resultado) {
            return {
                cumplida: "ri-checkbox-circle-fill text-success",
                no: "ri-close-circle-fill text-danger",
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
