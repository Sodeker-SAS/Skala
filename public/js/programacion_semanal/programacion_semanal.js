// Programación semanal de producción.
// Áreas, líneas y capacidades salen de Capacidad instalada; las OP abiertas, de ListarOpsProgramacion; cada
// semana, lo programado y el arrastre, de ListarProgramacionSemana.
// Carga "en curso": m² de las OP con su área en proceso que no están programadas en esa área esta semana;
// solo en la semana editable, porque es una foto de hoy. Ensamble la reparte por la línea planeada de la OP.
// Semanas: se edita la última semana abierta (la actual o la siguiente). Al abrir la siguiente,
// la actual y las anteriores quedan en solo lectura. No se navega más allá de la semana siguiente.
// En la semana editable se listan las OP abiertas más las programadas que ya se cerraron (solo consulta);
// en las demás, solo lo que se programó, con los m² y la actividad que tenía la OP al programarla.

// Iniciales de cada área en los botones de "Programar en"
const INICIALES_AREA = { PINTURA: "P", CORTE: "C", TROQUELADO: "T", ENSAMBLE: "E", SILICONA: "S", CALIDAD: "CA", DESPACHO: "D" };
const MESES = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];

// Filas que se pintan de entrada y en cada tramo al hacer scroll: con miles de OP, pintarlas todas hace lento cada clic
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

// Select2 en los selects que maneja Vue (orden y líneas). Las filas de la tabla aparecen y desaparecen al
// filtrar, buscar o pintar más tramos, así que cada select se inicia al aparecer y se destruye al irse.
// Select2 avisa los cambios con eventos de jQuery, que el @change de Vue no escucha: al elegir una opción
// se dispara el change nativo y el @change sigue leyendo $event.target.value como antes.
function IniciarSelect2(select, opciones) {
    var $select = $(select);
    var $modal = $select.closest(".modal");
    $select.select2({
        width: opciones.ancho || "resolve",
        minimumResultsForSearch: Infinity,
        dropdownParent: $modal.length ? $modal : $(document.body),
        dropdownCssClass: "select2-programacion-opciones",
    });
    $select.next(".select2-container").addClass("select2-programacion");
    $select.on("select2:select", () => select.dispatchEvent(new Event("change")));
    select.textoSelect2 = TextoSelect2(select);
}
// Vue cambió el valor o el texto de la opción elegida (por ejemplo, los m² libres de una línea):
// se redibuja solo lo que muestra Select2
function RefrescarSelect2(select) {
    var texto = TextoSelect2(select);
    if (texto !== select.textoSelect2) {
        select.textoSelect2 = texto;
        $(select).trigger("change.select2");
    }
}
function TextoSelect2(select) {
    var opcion = select.options[select.selectedIndex];
    return select.value + "|" + (opcion ? opcion.text : "");
}

var vue_programacion_semanal = new Vue({
    el: "#app",
    directives: {
        select2: {
            inserted(select, binding) {
                IniciarSelect2(select, binding.value || {});
            },
            componentUpdated(select) {
                RefrescarSelect2(select);
            },
            unbind(select) {
                if ($(select).hasClass("select2-hidden-accessible")) {
                    $(select).off("select2:select").select2("destroy");
                }
            },
        },
    },
    data: {
        areas: [],
        lineas: [],
        // OP abiertas: { id, op, rad, obra, ciudad, sistema, m2, actividad, id_linea, linea, dias }
        ops: [],
        agrupacion: "op",
        filtro: "todas",
        busqueda: "",
        // Fecha de hoy en Bogotá según el servidor (AAAA-MM-DD); las semanas se calculan con ella
        hoy: null,
        // 0 = semana actual, -1 = anterior, 1 = siguiente; arranca en la semana de la URL
        desplazamiento: DesplazamientoDeUrl(1),
        // Por semana (clave AAAA-SS): { areas: {id OP: [códigos]}, lineas: {id OP: id línea}, arrastre: {id OP: [áreas sin terminar] | false}, original }
        programaciones: {},
        // Por semana: OP programadas que devolvió el servidor (datos de la OP, foto de m² y actividad, áreas)
        opsProgramadas: {},
        // Por semana: OP que vienen de la semana anterior sin terminar sus áreas { id OP: [códigos] }
        arrastres: {},
        ultimaSemanaAbierta: null,
        // Solo admin, líder y asistente de producción programan y abren semanas
        puedeEditar: false,
        // Orden de cada pestaña: campo y si va de mayor a menor
        orden: {
            op: { campo: "radicado", desc: false },
            radicado: { campo: "dias", desc: true },
        },
        // Copia de las OP del radicado que se edita en el modal
        borradorRadicado: null,
        cargando: true,
        // Cuántas filas de la tabla se pintan; crece con el scroll y vuelve al inicio al cambiar la vista
        limiteFilas: FILAS_POR_TRAMO,
    },
    computed: {
        semanaActual() {
            return this.Semana(0);
        },
        semana() {
            return this.Semana(this.desplazamiento);
        },
        semanaAnterior() {
            return this.Semana(this.desplazamiento - 1);
        },
        programacion() {
            return this.programaciones[this.semana.clave] || null;
        },
        // cargando | editable | por-abrir | solo-lectura | sin-programacion
        estadoSemana() {
            if (this.ultimaSemanaAbierta === null) {
                return "cargando";
            }
            if (this.desplazamiento == 1 && this.ultimaSemanaAbierta == this.semanaActual.clave) {
                return "por-abrir";
            }
            if (!this.programacion) {
                return "cargando";
            }
            if (this.semana.clave == this.ultimaSemanaAbierta) {
                return "editable";
            }
            return (this.opsProgramadas[this.semana.clave] || []).length > 0 ? "solo-lectura" : "sin-programacion";
        },
        soloLectura() {
            return this.estadoSemana != "editable" || !this.puedeEditar;
        },
        // OP que se listan en la semana que se ve
        opsVista() {
            return this.OpsDeSemana(this.semana.clave);
        },
        opsFiltradasBusqueda() {
            var texto = this.busqueda.trim().toLowerCase();
            if (texto == "") {
                return this.opsVista;
            }
            return this.opsVista.filter((op) => (op.op + " " + op.rad + " " + op.obra).toLowerCase().indexOf(texto) !== -1);
        },
        filasOp() {
            if (!this.programacion) {
                return [];
            }
            return this.opsFiltradasBusqueda
                .map((op) => ({
                    ...op,
                    areasProgramadas: this.programacion.areas[op.id],
                    lineaProgramada: this.programacion.lineas[op.id],
                    arrastre: !!this.programacion.arrastre[op.id],
                    cambiada: this.OpCambiada(op.id),
                }))
                .filter((fila) => this.PasaFiltro(fila.areasProgramadas.length > 0, fila.areasProgramadas.length == 0))
                .sort(this.Comparador(this.CriteriosOp(), this.orden.op));
        },
        filasRadicado() {
            if (!this.programacion) {
                return [];
            }
            var grupos = [];
            this.opsFiltradasBusqueda.forEach((op) => {
                var grupo = grupos.find((item) => item.rad == op.rad);
                if (!grupo) {
                    grupo = { rad: op.rad, obra: op.obra, ciudad: op.ciudad, ops: [] };
                    grupos.push(grupo);
                }
                grupo.ops.push(op);
            });
            return grupos
                .map((grupo) => {
                    var programadas = grupo.ops.filter((op) => this.programacion.areas[op.id].length > 0).length;
                    var conteo = {};
                    grupo.ops.forEach((op) => {
                        conteo[op.actividad] = (conteo[op.actividad] || 0) + 1;
                    });
                    return {
                        ...grupo,
                        m2: grupo.ops.reduce((total, op) => total + op.m2, 0),
                        actividades: Object.keys(conteo).map((codigo) => ({ codigo, cantidad: conteo[codigo] })),
                        programadas,
                        diasMax: Math.max(...grupo.ops.map((op) => op.dias)),
                        arrastre: grupo.ops.some((op) => this.programacion.arrastre[op.id]),
                        cambiada: grupo.ops.some((op) => this.OpCambiada(op.id)),
                        tieneEnsamble: grupo.ops.some((op) => this.programacion.areas[op.id].includes("ENSAMBLE")),
                        lineaComun: this.LineaComun(grupo.ops.map((op) => ({ areas: this.programacion.areas[op.id], linea: this.programacion.lineas[op.id] }))),
                    };
                })
                .filter((fila) => this.PasaFiltro(fila.programadas > 0, fila.programadas < fila.ops.length))
                .sort(this.Comparador(this.CriteriosRadicado(), this.orden.radicado));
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
        // Cambia cuando cambia lo que se lista; al cambiar, la tabla vuelve al primer tramo
        firmaVista() {
            return [this.agrupacion, this.filtro, this.busqueda, this.semana.clave, this.ordenActual.campo, this.ordenActual.desc].join("|");
        },
        // Opciones del selector "Ordenar por" según la pestaña
        opcionesOrden() {
            var criterios = this.agrupacion == "op" ? this.CriteriosOp() : this.CriteriosRadicado();
            return Object.keys(criterios).map((valor) => ({ valor, texto: criterios[valor].texto }));
        },
        ordenActual() {
            return this.orden[this.agrupacion];
        },
        totalOpsMostradas() {
            return this.agrupacion == "op" ? this.filasOp.length : this.filasRadicado.reduce((total, fila) => total + fila.ops.length, 0);
        },
        conteos() {
            var conteo = { todas: this.opsVista.length, sin: 0, programadas: 0, m2: 0 };
            if (!this.programacion) {
                return conteo;
            }
            this.opsVista.forEach((op) => {
                var areas = this.programacion.areas[op.id];
                if (areas.length == 0) {
                    conteo.sin++;
                } else {
                    conteo.programadas++;
                    conteo.m2 += op.m2;
                }
            });
            return conteo;
        },
        totalCambios() {
            if (!this.programacion) {
                return 0;
            }
            return this.opsVista.filter((op) => this.OpCambiada(op.id)).length;
        },
        lineasActivas() {
            return this.lineas.filter((linea) => linea.estado == 1);
        },
        areaEnsamble() {
            return this.areas.find((area) => area.codigo == "ENSAMBLE") || { porcentaje_alerta: 90 };
        },
        cargas() {
            return this.programacion ? this.Cargas(this.programacion) : { areas: {}, lineas: {}, enCursoAreas: {}, enCursoLineas: {} };
        },
        medidoresLineas() {
            return this.lineasActivas.map((linea) => ({
                ...linea,
                medidor: this.Medidor(this.cargas.enCursoLineas[linea.id] || 0, this.cargas.lineas[linea.id] || 0, Number(linea.capacidad), this.areaEnsamble.porcentaje_alerta),
            }));
        },
        panelAreas() {
            return this.areas.map((area) => {
                var esEnsamble = area.codigo == "ENSAMBLE";
                var capacidad = esEnsamble ? this.lineasActivas.reduce((total, linea) => total + Number(linea.capacidad), 0) : Number(area.capacidad);
                var medidor = this.Medidor(this.cargas.enCursoAreas[area.codigo] || 0, this.cargas.areas[area.codigo] || 0, capacidad, area.porcentaje_alerta);
                var lineaExcede = esEnsamble && this.medidoresLineas.some((linea) => linea.medidor.nivel == "excede");
                return { ...area, esEnsamble, capacidad, medidor, lineaExcede };
            });
        },
        // Línea con más m² libres, para sugerir a dónde mover OP
        mejorLinea() {
            var conTope = this.medidoresLineas.filter((linea) => linea.medidor.nivel != "sin-tope");
            return conTope.sort((a, b) => b.medidor.libre - a.medidor.libre)[0] || null;
        },
        alertasCapacidad() {
            var alertas = [];
            this.panelAreas.forEach((area) => {
                if (!area.esEnsamble && area.medidor.nivel == "excede") {
                    alertas.push(area.nombre + " supera su tope en " + this.FormatoNumero(-area.medidor.libre) + " m². Quite áreas a algunas OP o déjelas para la semana siguiente.");
                }
            });
            this.medidoresLineas.forEach((linea) => {
                if (linea.medidor.nivel == "excede") {
                    var sugerencia = this.mejorLinea && this.mejorLinea.id != linea.id ? " Reasigne OP a la línea " + this.mejorLinea.descripcion + " (libres " + this.FormatoNumero(this.mejorLinea.medidor.libre) + " m²)" : " Reasigne OP a otra línea";
                    alertas.push("Ensamble · línea " + linea.descripcion + " supera su tope en " + this.FormatoNumero(-linea.medidor.libre) + " m²." + sugerencia + " o déjelas para la semana siguiente.");
                }
            });
            return alertas;
        },
        // Línea y m² libres ("L4 · 1.000"): sin la palabra "libres" para que la columna Línea quepa sin scroll horizontal
        opcionesLinea() {
            return this.medidoresLineas.map((linea) => ({
                id: linea.id,
                texto: linea.descripcion + (linea.medidor.nivel == "sin-tope" ? "" : " · " + this.FormatoNumero(Math.max(linea.medidor.libre, 0))),
            }));
        },
        // Impacto del borrador del modal en las áreas y líneas que cambian de carga
        impactoRadicado() {
            if (!this.borradorRadicado || !this.programacion) {
                return [];
            }
            var reemplazos = {};
            this.borradorRadicado.ops.forEach((op) => {
                reemplazos[op.id] = { areas: op.areas, linea: op.lineaProgramada };
            });
            var despues = this.Cargas(this.programacion, reemplazos);
            var impacto = [];
            // Programar una OP en proceso pasa su carga de "en curso" a "programada": se compara el total
            this.panelAreas.forEach((area) => {
                if (area.esEnsamble) {
                    return;
                }
                var codigo = area.codigo;
                var antes = (this.cargas.enCursoAreas[codigo] || 0) + (this.cargas.areas[codigo] || 0);
                var enCurso = despues.enCursoAreas[codigo] || 0;
                var ahora = despues.areas[codigo] || 0;
                if (Math.abs(antes - enCurso - ahora) > 0.001 || (this.cargas.areas[codigo] || 0) != ahora) {
                    impacto.push({ clave: "a" + codigo, nombre: area.nombre, antes, medidor: this.Medidor(enCurso, ahora, area.capacidad, area.porcentaje_alerta) });
                }
            });
            this.medidoresLineas.forEach((linea) => {
                var antes = (this.cargas.enCursoLineas[linea.id] || 0) + (this.cargas.lineas[linea.id] || 0);
                var enCurso = despues.enCursoLineas[linea.id] || 0;
                var ahora = despues.lineas[linea.id] || 0;
                if (Math.abs(antes - enCurso - ahora) > 0.001 || (this.cargas.lineas[linea.id] || 0) != ahora) {
                    impacto.push({ clave: "l" + linea.id, nombre: "Ensamble · " + linea.descripcion, antes, medidor: this.Medidor(enCurso, ahora, Number(linea.capacidad), this.areaEnsamble.porcentaje_alerta) });
                }
            });
            return impacto;
        },
        // Cambia cuando cambian los botones visibles, para cerrar los tooltips que queden abiertos
        firmaTooltips() {
            return [this.firmaVista, this.estadoSemana, this.limiteFilas, this.conteos.programadas, this.totalCambios].join("|");
        },
        // Se exporta lo guardado de la semana que se ve, solo si tiene algo programado
        puedeExportar() {
            return (this.opsProgramadas[this.semana.clave] || []).length > 0;
        },
        tituloExportar() {
            if (!this.puedeExportar) {
                return "No hay programación registrada para exportar en esta semana";
            }
            if (this.totalCambios > 0) {
                return "Exporta lo guardado: " + (this.totalCambios == 1 ? "1 OP con cambios sin guardar no saldrá" : this.totalCambios + " OP con cambios sin guardar no saldrán") + " en el archivo";
            }
            return "Descargar la programación de la semana en Excel";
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
                $(".tabla-programacion").scrollTop(0);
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
        // Áreas, líneas y capacidades reales de Capacidad instalada; después, las OP abiertas
        Listar() {
            vue_global.ajax_peticion("ListarCapacidadInstalada", null, [
                (respuesta) => {
                    if (respuesta.Tipo != "success") {
                        this.cargando = false;
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        return;
                    }
                    this.areas = respuesta.areas.map((area) => ({
                        ...area,
                        capacidad: Number(area.capacidad),
                        porcentaje_alerta: Number(area.porcentaje_alerta),
                        abreviatura: INICIALES_AREA[area.codigo] || area.nombre.charAt(0),
                    }));
                    this.lineas = respuesta.lineas;
                    this.ListarOps();
                },
            ]);
        },
        ListarOps() {
            vue_global.ajax_peticion("ListarOpsProgramacion", null, [
                (respuesta) => {
                    this.cargando = false;
                    if (respuesta.Tipo != "success") {
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        return;
                    }
                    this.ops = respuesta.ops;
                    this.CargarSemana(this.desplazamiento);
                },
            ]);
        },
        // Trae la semana y lo programado. Si ya está cargada no la vuelve a pedir, para no perder
        // cambios sin guardar al navegar entre semanas; "forzar" la recarga después de guardar o abrir.
        CargarSemana(desplazamiento, forzar = false) {
            if (!forzar && this.hoy && this.programaciones[this.Semana(desplazamiento).clave]) {
                return;
            }
            vue_global.ajax_peticion("ListarProgramacionSemana", { desplazamiento }, [
                (respuesta) => {
                    if (respuesta.Tipo != "success") {
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        return;
                    }
                    this.hoy = respuesta.hoy;
                    this.puedeEditar = respuesta.puede_editar;
                    // Si la semana abierta cambió (otra persona abrió la siguiente), lo cargado ya no vale
                    if (this.ultimaSemanaAbierta !== null && this.ultimaSemanaAbierta != respuesta.ultima_abierta) {
                        this.programaciones = {};
                        this.opsProgramadas = {};
                        this.arrastres = {};
                    }
                    this.ultimaSemanaAbierta = respuesta.ultima_abierta;
                    var clave = respuesta.semana.clave;
                    this.$set(this.opsProgramadas, clave, respuesta.programadas);
                    this.$set(this.arrastres, clave, respuesta.arrastre || {});
                    this.$set(this.programaciones, clave, this.ProgramacionDeSemana(clave));
                },
            ]);
        },
        // En la semana editable, las OP abiertas más las programadas que ya se cerraron;
        // en las demás, solo las programadas
        OpsDeSemana(clave) {
            var programadas = this.opsProgramadas[clave] || [];
            if (clave != this.ultimaSemanaAbierta) {
                return programadas;
            }
            var abiertas = new Set(this.ops.map((op) => op.id));
            return this.ops.concat(programadas.filter((op) => !abiertas.has(op.id)).map((op) => ({ ...op, cerrada: true })));
        },
        ProgramacionDeSemana(clave) {
            var programadas = {};
            (this.opsProgramadas[clave] || []).forEach((op) => {
                programadas[op.id] = op;
            });
            var arrastre = this.arrastres[clave] || {};
            var programacion = { areas: {}, lineas: {}, arrastre: {}, original: {} };
            this.OpsDeSemana(clave).forEach((op) => {
                var guardada = programadas[op.id];
                programacion.areas[op.id] = guardada ? guardada.areas.slice() : [];
                programacion.lineas[op.id] = guardada && guardada.areas.includes("ENSAMBLE") ? guardada.id_linea_programada : null;
                programacion.arrastre[op.id] = arrastre[op.id] || false;
            });
            programacion.original = this.Copia(programacion);
            return programacion;
        },
        Copia(programacion) {
            var copia = { areas: {}, lineas: {} };
            Object.keys(programacion.areas).forEach((op) => {
                copia.areas[op] = programacion.areas[op].slice();
                copia.lineas[op] = programacion.lineas[op];
            });
            return copia;
        },
        // Semana de lunes a domingo a "desplazamiento" semanas de la actual.
        // En pantalla solo se muestra el rango ("del 26 oct al 1 nov"); la clave AAAA-SS es interna.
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
        IrSemana(paso) {
            var destino = this.desplazamiento + paso;
            if (destino > 1) {
                return;
            }
            this.borradorRadicado = null;
            this.desplazamiento = destino;
            this.CargarSemana(destino);
        },
        // Excel de lo guardado en la semana que se ve (los cambios sin guardar no salen)
        ExportarSemana() {
            if (!this.puedeExportar) {
                return;
            }
            vue_global.ajax_peticion_exportar("ExportarProgramacionSemana", { clave: this.semana.clave }, [() => {}], "Programacion_semanal_" + this.semana.clave + ".xlsx");
        },
        IrSemanaEditable() {
            this.desplazamiento = this.ultimaSemanaAbierta == this.semanaActual.clave ? 0 : 1;
            this.CargarSemana(this.desplazamiento);
        },
        AbrirSemanaSiguiente() {
            if (this.TotalCambiosSemana(this.ultimaSemanaAbierta) > 0) {
                Swal.fire({ icon: "warning", title: "Cambios sin guardar", text: "Guarde la programación de la semana " + this.semanaActual.rango + " antes de abrir la siguiente." });
                return;
            }
            Swal.fire({
                title: "¿Abrir la programación de la semana " + this.semana.rango + "?",
                text: "La semana " + this.semanaActual.rango + " y las anteriores quedarán en solo lectura.",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Sí, abrir",
                cancelButtonText: "Cancelar",
            }).then((resultado) => {
                if (!resultado.isConfirmed) {
                    return;
                }
                vue_global.ajax_peticion("AbrirSemanaProgramacion", { clave: this.semana.clave }, [
                    (respuesta) => {
                        if (respuesta.Tipo != "success") {
                            Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                            return;
                        }
                        // La semana actual pasa a solo lectura: se vuelve a cargar todo
                        this.programaciones = {};
                        this.opsProgramadas = {};
                        this.arrastres = {};
                        this.CargarSemana(this.desplazamiento, true);
                    },
                ]);
            });
        },
        TotalCambiosSemana(clave) {
            var programacion = this.programaciones[clave];
            if (!programacion) {
                return 0;
            }
            return this.OpsDeSemana(clave).filter((op) => this.OpCambiada(op.id, programacion)).length;
        },
        // Criterios de orden: texto del selector, sentido por defecto y valor a comparar
        CriteriosOp() {
            return {
                radicado: { texto: "Radicado", desc: false, valor: (fila) => fila.rad },
                proceso: { texto: "Proceso (actividad actual)", desc: false, valor: (fila) => this.PosicionProceso(fila.actividad) },
                dias: { texto: "Días en planta", desc: true, valor: (fila) => fila.dias },
                m2: { texto: "m²", desc: true, valor: (fila) => fila.m2 },
                arrastre: { texto: "Arrastre primero", desc: true, valor: (fila) => (fila.arrastre ? 1 : 0) },
                sinProgramar: { texto: "Sin programar primero", desc: false, valor: (fila) => fila.areasProgramadas.length },
                op: { texto: "N. OP", desc: false, valor: (fila) => fila.op },
            };
        },
        CriteriosRadicado() {
            return {
                dias: { texto: "Días en planta (la OP más antigua)", desc: true, valor: (fila) => fila.diasMax },
                radicado: { texto: "Radicado", desc: false, valor: (fila) => fila.rad },
                obra: { texto: "Obra", desc: false, valor: (fila) => fila.obra },
                m2: { texto: "m² total", desc: true, valor: (fila) => fila.m2 },
                ops: { texto: "Cantidad de OP", desc: true, valor: (fila) => fila.ops.length },
                avance: { texto: "Avance de programación", desc: false, valor: (fila) => fila.programadas / fila.ops.length },
                arrastre: { texto: "Arrastre primero", desc: true, valor: (fila) => (fila.arrastre ? 1 : 0) },
            };
        },
        // Orden del proceso: sin iniciar, las áreas en su orden y Silicona después de Ensamble
        PosicionProceso(actividad) {
            if (actividad == "SIN INICIAR") return -1;
            if (actividad == "SILICONA") return this.PosicionActividad("ENSAMBLE") + 0.5;
            var posicion = this.PosicionActividad(actividad);
            return posicion === -1 ? 99 : posicion;
        },
        // Compara por el criterio elegido y, si empatan, por radicado y número para un orden estable
        Comparador(criterios, orden) {
            var criterio = criterios[orden.campo] || Object.values(criterios)[0];
            var sentido = orden.desc ? -1 : 1;
            var comparar = (a, b) => (typeof a == "string" ? a.localeCompare(b, "es", { numeric: true }) : a - b);
            return (a, b) => comparar(criterio.valor(a), criterio.valor(b)) * sentido || comparar(a.rad, b.rad) || comparar(String(a.op || ""), String(b.op || ""));
        },
        CambiarOrden(campo) {
            var criterios = this.agrupacion == "op" ? this.CriteriosOp() : this.CriteriosRadicado();
            this.orden[this.agrupacion] = { campo, desc: criterios[campo].desc };
        },
        InvertirOrden() {
            this.ordenActual.desc = !this.ordenActual.desc;
        },
        PasaFiltro(programada, sinProgramar) {
            switch (this.filtro) {
                case "sin":
                    return sinProgramar;
                case "programadas":
                    return programada;
            }
            return true;
        },
        OpCambiada(op, programacion = this.programacion) {
            var actual = programacion.areas[op].slice().sort().join(",");
            var original = programacion.original.areas[op].slice().sort().join(",");
            return actual != original || programacion.lineas[op] != programacion.original.lineas[op];
        },
        // Área sugerida según la actividad actual de la OP
        Sugerida(op) {
            if (op.actividad == "SIN INICIAR") return "PINTURA";
            if (op.actividad == "SILICONA") return "ENSAMBLE";
            return op.actividad;
        },
        // La línea planeada de la OP si está activa; si no, la primera activa
        LineaPorDefecto(op) {
            var planeada = this.lineas.find((linea) => linea.estado == 1 && linea.id == op.id_linea);
            if (planeada) {
                return planeada.id;
            }
            return this.lineasActivas.length > 0 ? this.lineasActivas[0].id : null;
        },
        // Línea que comparten las OP con Ensamble: id, "MIX" si difieren o null si no hay
        LineaComun(items) {
            var lineas = [...new Set(items.filter((item) => item.areas.includes("ENSAMBLE")).map((item) => item.linea))];
            if (lineas.length == 0) return null;
            return lineas.length == 1 ? lineas[0] : "MIX";
        },
        // todas | algunas | ninguna: cuántas OP de la lista tienen el área
        // Posición de la actividad actual en el orden de las áreas; Silicona sigue en Ensamble, Sin iniciar no empezó
        PosicionActividad(actividad) {
            var codigo = actividad == "SILICONA" ? "ENSAMBLE" : actividad;
            return this.areas.findIndex((area) => area.codigo == codigo);
        },
        // La OP ya pasó por las áreas anteriores a su actividad actual. Cuadra con los estado_* de la OP
        // (ninguno queda finalizado en la actividad actual ni después) y cubre Pintura, que no tiene estado.
        PasoPorArea(op, codigo) {
            var posicionArea = this.areas.findIndex((area) => area.codigo == codigo);
            return posicionArea !== -1 && this.PosicionActividad(op.actividad) > posicionArea;
        },
        // finalizada | todas | algunas | ninguna, sobre las OP que aún no pasan por el área.
        // items: [{ op, areas }]
        EstadoArea(items, codigo) {
            var pendientes = items.filter((item) => !this.PasoPorArea(item.op, codigo));
            if (pendientes.length == 0) return "finalizada";
            var conArea = pendientes.filter((item) => item.areas.includes(codigo)).length;
            if (conArea == 0) return "ninguna";
            return conArea == pendientes.length ? "todas" : "algunas";
        },
        // Botones de área: marcada (azul relleno), en algunas OP (ámbar suave),
        // sugerida (borde celeste punteado), sin marcar (blanco con borde gris) o ya recorrida (letra muy tenue y deshabilitada)
        ClaseBotonArea(area, estado, sugerida) {
            if (estado == "finalizada") return "btn-light boton-area-finalizada";
            if (estado == "todas") return "btn-primary";
            if (estado == "algunas") return "boton-area-parcial";
            return sugerida ? "btn-outline-info boton-area-sugerida" : "boton-area-libre";
        },
        TituloBotonArea(area, estado, sugerida) {
            if (estado == "finalizada") return area.nombre + " · ya pasó por esta área";
            if (estado == "algunas") return area.nombre + " · solo algunas OP";
            return area.nombre + (sugerida && estado == "ninguna" ? " · sugerida" : "");
        },
        NombreActividad(codigo) {
            var area = this.areas.find((item) => item.codigo == codigo);
            if (area) return area.nombre;
            return codigo.charAt(0) + codigo.substring(1).toLowerCase();
        },
        // Activa o quita el área en una lista de OP (areas y linea por OP)
        // Las OP que ya pasaron por el área, o que se cerraron, no se tocan
        AlternarArea(items, codigo) {
            items = items.filter((item) => !item.op.cerrada && !this.PasoPorArea(item.op, codigo));
            if (items.length == 0) {
                return;
            }
            var quitar = this.EstadoArea(items, codigo) == "todas";
            items.forEach((item) => {
                var indice = item.areas.indexOf(codigo);
                if (quitar && indice !== -1) {
                    item.areas.splice(indice, 1);
                }
                if (!quitar && indice === -1) {
                    item.areas.push(codigo);
                }
                if (codigo == "ENSAMBLE") {
                    item.asignarLinea(quitar ? null : item.linea || this.LineaPorDefecto(item.op));
                }
            });
        },
        // Envuelve las OP de la programación para que AlternarArea las modifique directamente
        ItemsProgramacion(ops) {
            return ops.map((op) => ({
                op,
                areas: this.programacion.areas[op.id],
                linea: this.programacion.lineas[op.id],
                asignarLinea: (linea) => {
                    this.programacion.lineas[op.id] = linea;
                },
            }));
        },
        AlternarAreaOp(fila, codigo) {
            if (this.soloLectura) return;
            this.AlternarArea(this.ItemsProgramacion([this.OpPorId(fila.id)]), codigo);
        },
        AlternarAreaRadicado(fila, codigo) {
            if (this.soloLectura) return;
            this.AlternarArea(this.ItemsProgramacion(fila.ops), codigo);
        },
        AsignarLineaOp(fila, valor) {
            if (this.soloLectura) return;
            this.programacion.lineas[fila.id] = Number(valor);
        },
        AsignarLineaRadicado(fila, valor) {
            if (this.soloLectura) return;
            fila.ops.forEach((op) => {
                if (!op.cerrada && this.programacion.areas[op.id].includes("ENSAMBLE")) {
                    this.programacion.lineas[op.id] = Number(valor);
                }
            });
        },
        EstadoAreaOp(op, areas, codigo) {
            return this.EstadoArea([{ op, areas }], codigo);
        },
        EstadoAreaRadicado(fila, codigo) {
            return this.EstadoArea(fila.ops.map((op) => ({ op, areas: this.programacion.areas[op.id] })), codigo);
        },
        EstadoAreaBorrador(codigo) {
            return this.EstadoArea(this.borradorRadicado.ops.map((op) => ({ op, areas: op.areas })), codigo);
        },
        OpPorId(id) {
            return this.opsVista.find((op) => op.id == id);
        },
        // Modal de detalle: se edita una copia y se aplica al confirmar
        AbrirRadicado(fila) {
            this.borradorRadicado = {
                rad: fila.rad,
                obra: fila.obra,
                ciudad: fila.ciudad,
                sistema: fila.ops[0].sistema,
                m2: fila.m2,
                arrastre: fila.ops.filter((op) => this.programacion.arrastre[op.id]).length,
                ops: fila.ops.map((op) => ({
                    ...op,
                    areas: this.programacion.areas[op.id].slice(),
                    lineaProgramada: this.programacion.lineas[op.id],
                    lineaOriginal: this.programacion.original.lineas[op.id],
                    arrastre: !!this.programacion.arrastre[op.id],
                })),
            };
            $("#modal_radicado").modal("show");
        },
        ItemsBorrador() {
            return this.borradorRadicado.ops.map((op) => ({
                op,
                areas: op.areas,
                linea: op.lineaProgramada,
                asignarLinea: (linea) => {
                    op.lineaProgramada = linea;
                },
            }));
        },
        AlternarAreaBorrador(op, codigo) {
            if (this.soloLectura) return;
            var items = this.ItemsBorrador().filter((item) => op === null || item.op === op);
            this.AlternarArea(items, codigo);
        },
        AsignarLineaBorrador(op, valor) {
            if (this.soloLectura) return;
            this.borradorRadicado.ops.forEach((item) => {
                if ((op === null || item === op) && !item.cerrada && item.areas.includes("ENSAMBLE")) {
                    item.lineaProgramada = Number(valor);
                }
            });
        },
        AplicarRadicado() {
            this.borradorRadicado.ops.forEach((op) => {
                this.programacion.areas[op.id] = op.areas.slice();
                this.programacion.lineas[op.id] = op.areas.includes("ENSAMBLE") ? op.lineaProgramada : null;
            });
            $("#modal_radicado").modal("hide");
        },
        DescripcionLinea(id) {
            var linea = this.lineas.find((item) => item.id == id);
            return linea ? linea.descripcion : "";
        },
        // m² programados y en curso por área y por línea; "reemplazos" cambia algunas OP (para el modal).
        // En curso: la OP tiene en proceso el área de su actividad y no está programada ahí esta semana.
        Cargas(programacion, reemplazos = null) {
            var areas = {};
            var lineas = {};
            var enCursoAreas = {};
            var enCursoLineas = {};
            var conEnCurso = this.estadoSemana == "editable";
            this.opsVista.forEach((op) => {
                var reemplazo = reemplazos && reemplazos[op.id];
                var seleccion = reemplazo ? reemplazo.areas : programacion.areas[op.id];
                var linea = reemplazo ? reemplazo.linea : programacion.lineas[op.id];
                seleccion.forEach((codigo) => {
                    areas[codigo] = (areas[codigo] || 0) + op.m2;
                    if (codigo == "ENSAMBLE" && linea) {
                        lineas[linea] = (lineas[linea] || 0) + op.m2;
                    }
                });
                var areaActual = op.actividad == "SILICONA" ? "ENSAMBLE" : op.actividad;
                if (conEnCurso && op.en_proceso && !seleccion.includes(areaActual)) {
                    enCursoAreas[areaActual] = (enCursoAreas[areaActual] || 0) + op.m2;
                    if (areaActual == "ENSAMBLE" && op.id_linea) {
                        enCursoLineas[op.id_linea] = (enCursoLineas[op.id_linea] || 0) + op.m2;
                    }
                }
            });
            return { areas, lineas, enCursoAreas, enCursoLineas };
        },
        // Tooltip de la insignia de arrastre: semana de origen y áreas que la OP no terminó
        TituloArrastre(id) {
            var pendientes = this.programacion && this.programacion.arrastre[id];
            var texto = "Viene de la semana " + this.semanaAnterior.rango;
            return Array.isArray(pendientes) ? texto + " sin terminar: " + pendientes.map((codigo) => this.NombreActividad(codigo)).join(", ") : texto;
        },
        // Carga contra el tope: nivel sin-tope | ok | cerca | excede
        Medidor(enCurso, programado, capacidad, alerta) {
            var carga = enCurso + programado;
            if (!(capacidad > 0)) {
                return { carga, capacidad: 0, nivel: "sin-tope", libre: 0, pct: 0, anchoEnCurso: 0, anchoProgramado: 0, texto: "Sin tope configurado" };
            }
            var pct = (carga / capacidad) * 100;
            var nivel = pct > 100 ? "excede" : pct >= alerta ? "cerca" : "ok";
            var libre = capacidad - carga;
            var anchoEnCurso = Math.min((enCurso / capacidad) * 100, 100);
            var anchoProgramado = Math.max(Math.min(pct, 100) - anchoEnCurso, 0);
            var texto = nivel == "excede" ? "Excede " + this.FormatoNumero(-libre) + " m²" : nivel == "cerca" ? "Cerca del tope · quedan " + this.FormatoNumero(libre) + " m²" : "Disponible " + this.FormatoNumero(libre) + " m²";
            return { carga, capacidad, nivel, libre, pct: Math.round(pct), anchoEnCurso, anchoProgramado, texto };
        },
        ClaseNivel(nivel) {
            return { excede: "danger", cerca: "warning", ok: "primary", "sin-tope": "secondary" }[nivel];
        },
        // Un solo tooltip delegado en #app: Bootstrap crea la instancia de cada elemento solo cuando el
        // mouse pasa por encima, en vez de reiniciar miles de tooltips en cada cambio.
        // El título se lee al mostrarlo: Bootstrap mueve "title" a data-bs-original-title y, si Vue
        // lo vuelve a poner porque cambió, aquí se toma el nuevo y se quita para que no salga el nativo.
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
        // Cierra los tooltips abiertos, por si su elemento cambió o salió de la tabla
        CerrarTooltips() {
            $(".tooltip").remove();
        },
        // Pinta el siguiente tramo de filas al acercarse al final de la tabla
        CrecerTabla(evento) {
            var tabla = evento.target;
            if (this.filasSinPintar > 0 && tabla.scrollTop + tabla.clientHeight >= tabla.scrollHeight - 200) {
                this.limiteFilas += FILAS_POR_TRAMO;
            }
        },
        FormatoNumero(valor) {
            return (Number(valor) || 0).toLocaleString("es-CO", { maximumFractionDigits: 1 });
        },
        Guardar() {
            if (this.soloLectura) return;
            var sinLinea = this.opsVista.filter((op) => this.programacion.areas[op.id].includes("ENSAMBLE") && !this.programacion.lineas[op.id]);
            if (sinLinea.length > 0) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Seleccione la línea de ensamble de las OP " + sinLinea.map((op) => op.op).join(", ") });
                return false;
            }
            if (this.totalCambios == 0) {
                Swal.fire({ icon: "info", title: "Sin cambios", text: "No hay cambios por guardar" });
                return false;
            }
            // Solo las OP que cambiaron, con sus áreas completas: el servidor compara contra lo guardado
            var cambios = this.opsVista
                .filter((op) => !op.cerrada && this.OpCambiada(op.id))
                .map((op) => ({ id_orden_produccion: op.id, areas: this.programacion.areas[op.id].slice(), id_linea: this.programacion.lineas[op.id] }));
            var guardar = () => {
                vue_global.ajax_peticion("GuardarProgramacionSemana", { clave: this.semana.clave, cambios }, [
                    (respuesta) => {
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        if (respuesta.Tipo == "success") {
                            // Recarga lo guardado, que incluye lo que hayan guardado otros en otras OP
                            this.CargarSemana(this.desplazamiento, true);
                        }
                    },
                ]);
            };
            if (this.alertasCapacidad.length > 0) {
                Swal.fire({
                    title: "Hay capacidad excedida",
                    text: "La programación supera el tope en " + this.alertasCapacidad.length + (this.alertasCapacidad.length == 1 ? " área o línea" : " áreas o líneas") + ". ¿Desea guardarla de todas formas?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Guardar",
                    cancelButtonText: "Revisar",
                }).then((resultado) => {
                    if (resultado.isConfirmed) guardar();
                });
                return;
            }
            guardar();
        },
    },
});
