// Programación semanal de producción.
// Por ahora solo frontend: áreas, líneas y capacidades son reales (ListarCapacidadInstalada);
// las OP, la carga "en curso", el arrastre y las programaciones son de ejemplo hasta hacer el backend.
// Semanas: se edita la última semana abierta (la actual o la siguiente). Al abrir la siguiente,
// la actual y las anteriores quedan en solo lectura. No se navega más allá de la semana siguiente.

// Iniciales de cada área en los botones de "Programar en"
const INICIALES_AREA = { PINTURA: "P", CORTE: "C", TROQUELADO: "T", ENSAMBLE: "E", SILICONA: "S", CALIDAD: "CA", DESPACHO: "D" };
const MESES = ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"];

// Datos de ejemplo de la maqueta: [op, radicado, obra, ciudad, sistema, m², actividad, línea planeada, días en planta]
const OPS_EJEMPLO = [
    ["617212", "3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", "Bogotá", "UNITIZED", 88.9, "TROQUELADO", "L6", 41],
    ["617210", "3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", "Bogotá", "UNITIZED", 98.4, "ENSAMBLE", "L6", 41],
    ["617211", "3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", "Bogotá", "UNITIZED", 102.7, "ENSAMBLE", "L6", 41],
    ["617213", "3001687038", "MINISTERIOS MANZANA 6 (SUMINISTRO)", "Bogotá", "UNITIZED", 64.1, "CORTE", "L6", 41],
    ["617338", "1020180010", "ALTTO SALITRE ETAPA 1", "Bogotá", "VERONA", 72.4, "CORTE", "L4", 36],
    ["617340", "1020180010", "ALTTO SALITRE ETAPA 1", "Bogotá", "VERONA", 84.6, "CORTE", "L4", 36],
    ["617341", "1020180010", "ALTTO SALITRE ETAPA 1", "Bogotá", "VERONA", 91.2, "PINTURA", "L4", 36],
    ["616759", "3001841031", "EDIFICIO ARTIE 84-CON BENEFICIOS", "Bogotá", "NOVA MILANO", 61.5, "CALIDAD", "L6", 65],
    ["616760", "3001841031", "EDIFICIO ARTIE 84-CON BENEFICIOS", "Bogotá", "NOVA MILANO", 27.3, "ENSAMBLE", "L6", 65],
    ["616833", "1020021044", "CORAL ET1 - SUMINISTRO", "Bogotá", "SERIE35", 59.8, "CALIDAD", "L6", 59],
    ["617140", "3001970011", "RIVANA ET2 | HOTEL N3 SUMINISTRO", "Medellín", "TOSCANA", 51.0, "ENSAMBLE", "L6", 37],
    ["617141", "3001970011", "RIVANA ET2 | HOTEL N3 SUMINISTRO", "Medellín", "TOSCANA", 45.0, "TROQUELADO", "L6", 37],
    ["607350500008", "3002109005", "COLEGIO ALFONSO PUMAREJO", "Villavicencio", "ROMAOX", 3.1, "SILICONA", "L0", 57],
    ["607350600005", "3002109005", "COLEGIO ALFONSO PUMAREJO", "Villavicencio", "ROMAOX", 3.9, "SILICONA", "L0", 57],
    ["607350700002", "3002109005", "COLEGIO ALFONSO PUMAREJO", "Villavicencio", "ROMAOX", 7.6, "ENSAMBLE", "L0", 57],
    ["617006", "3002108004", "VELODROMO GIBRALTAR", "Bogotá", "SVELTE50", 32.5, "TROQUELADO", "L1", 48],
    ["617401", "1020092007", "PROYECTO LUMINA", "Bucaramanga", "3890", 41.3, "SIN INICIAR", "L0", 12],
    ["617402", "1020092007", "PROYECTO LUMINA", "Bucaramanga", "3890", 39.8, "SIN INICIAR", "L0", 12],
    ["617403", "1020092007", "PROYECTO LUMINA", "Bucaramanga", "3890", 38.0, "SIN INICIAR", "L0", 12],
].map(([op, rad, obra, ciudad, sistema, m2, actividad, linea, dias]) => ({ op, rad, obra, ciudad, sistema, m2, actividad, linea, dias }))
    // Más OP generadas para ver la pantalla con volumen real (datos_ejemplo.js)
    .concat(DatosEjemploProgramacion.ops);

// Carga de ejemplo que ya está en curso en cada área y línea (m²)
const CARGA_EN_CURSO_AREA = { PINTURA: 1240, CORTE: 1010, TROQUELADO: 860, CALIDAD: 1190, DESPACHO: 2450 };
const CARGA_EN_CURSO_LINEA = { L0: 420, L1: 510, L2: 600, L3: 90, L4: 330, L5: 300, L6: 780 };

// Programación de ejemplo de la semana anterior y de la actual: { op: [áreas] }, arrastre de la anterior
const EJEMPLO_ANTERIOR = { "617212": ["ENSAMBLE"], "617338": ["TROQUELADO"], "616759": ["DESPACHO"], "616833": ["DESPACHO"], "617140": ["ENSAMBLE"], "607350500008": ["ENSAMBLE"], "617006": ["ENSAMBLE", "CALIDAD"] };
const EJEMPLO_ACTUAL = { "617212": ["TROQUELADO", "ENSAMBLE"], "617338": ["CORTE"], "616759": ["CALIDAD"], "616833": ["CALIDAD"], "617140": ["ENSAMBLE"], "607350500008": ["ENSAMBLE"], "617210": ["ENSAMBLE"], "617211": ["ENSAMBLE"] };
const ARRASTRE_ACTUAL = ["617212", "617338", "616759", "616833", "617140", "607350500008"];
Object.assign(EJEMPLO_ANTERIOR, DatosEjemploProgramacion.programacion["-1"]);
Object.assign(EJEMPLO_ACTUAL, DatosEjemploProgramacion.programacion["0"]);
ARRASTRE_ACTUAL.push(...DatosEjemploProgramacion.arrastre);

var vue_programacion_semanal = new Vue({
    el: "#app",
    data: {
        areas: [],
        lineas: [],
        ops: OPS_EJEMPLO,
        agrupacion: "op",
        filtro: "todas",
        busqueda: "",
        // 0 = semana actual, -1 = anterior, 1 = siguiente
        desplazamiento: 0,
        // Por semana (clave AAAA-SS): { areas: {op: [códigos]}, lineas: {op: id}, arrastre: {op: bool}, original }
        programaciones: {},
        ultimaSemanaAbierta: null,
        // Orden de cada pestaña: campo y si va de mayor a menor
        orden: {
            op: { campo: "radicado", desc: false },
            radicado: { campo: "dias", desc: true },
        },
        // Copia de las OP del radicado que se edita en el modal
        borradorRadicado: null,
        cargando: true,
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
        // editable | por-abrir | solo-lectura | sin-programacion
        estadoSemana() {
            if (this.semana.clave == this.ultimaSemanaAbierta) {
                return "editable";
            }
            if (this.desplazamiento == 1 && this.ultimaSemanaAbierta == this.semanaActual.clave) {
                return "por-abrir";
            }
            return this.programacion ? "solo-lectura" : "sin-programacion";
        },
        soloLectura() {
            return this.estadoSemana != "editable";
        },
        opsFiltradasBusqueda() {
            var texto = this.busqueda.trim().toLowerCase();
            if (texto == "") {
                return this.ops;
            }
            return this.ops.filter((op) => (op.op + " " + op.rad + " " + op.obra).toLowerCase().indexOf(texto) !== -1);
        },
        filasOp() {
            if (!this.programacion) {
                return [];
            }
            return this.opsFiltradasBusqueda
                .map((op) => ({
                    ...op,
                    areasProgramadas: this.programacion.areas[op.op],
                    lineaProgramada: this.programacion.lineas[op.op],
                    arrastre: !!this.programacion.arrastre[op.op],
                    cambiada: this.OpCambiada(op.op),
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
                    var programadas = grupo.ops.filter((op) => this.programacion.areas[op.op].length > 0).length;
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
                        arrastre: grupo.ops.some((op) => this.programacion.arrastre[op.op]),
                        cambiada: grupo.ops.some((op) => this.OpCambiada(op.op)),
                        tieneEnsamble: grupo.ops.some((op) => this.programacion.areas[op.op].includes("ENSAMBLE")),
                        lineaComun: this.LineaComun(grupo.ops.map((op) => ({ areas: this.programacion.areas[op.op], linea: this.programacion.lineas[op.op] }))),
                    };
                })
                .filter((fila) => this.PasaFiltro(fila.programadas > 0, fila.programadas < fila.ops.length))
                .sort(this.Comparador(this.CriteriosRadicado(), this.orden.radicado));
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
            var conteo = { todas: this.ops.length, sin: 0, programadas: 0, m2: 0 };
            if (!this.programacion) {
                return conteo;
            }
            this.ops.forEach((op) => {
                var areas = this.programacion.areas[op.op];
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
            return this.ops.filter((op) => this.OpCambiada(op.op)).length;
        },
        lineasActivas() {
            return this.lineas.filter((linea) => linea.estado == 1);
        },
        areaEnsamble() {
            return this.areas.find((area) => area.codigo == "ENSAMBLE") || { porcentaje_alerta: 90 };
        },
        cargas() {
            return this.programacion ? this.Cargas(this.programacion) : { areas: {}, lineas: {} };
        },
        medidoresLineas() {
            return this.lineasActivas.map((linea) => ({
                ...linea,
                medidor: this.Medidor(CARGA_EN_CURSO_LINEA[linea.descripcion] || 0, this.cargas.lineas[linea.id] || 0, Number(linea.capacidad), this.areaEnsamble.porcentaje_alerta),
            }));
        },
        panelAreas() {
            return this.areas.map((area) => {
                var esEnsamble = area.codigo == "ENSAMBLE";
                var capacidad = esEnsamble ? this.lineasActivas.reduce((total, linea) => total + Number(linea.capacidad), 0) : Number(area.capacidad);
                var enCurso = esEnsamble ? this.lineasActivas.reduce((total, linea) => total + (CARGA_EN_CURSO_LINEA[linea.descripcion] || 0), 0) : CARGA_EN_CURSO_AREA[area.codigo] || 0;
                var medidor = this.Medidor(enCurso, this.cargas.areas[area.codigo] || 0, capacidad, area.porcentaje_alerta);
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
        opcionesLinea() {
            return this.medidoresLineas.map((linea) => ({
                id: linea.id,
                texto: linea.descripcion + (linea.medidor.nivel == "sin-tope" ? "" : " · " + this.FormatoNumero(Math.max(linea.medidor.libre, 0)) + " libres"),
            }));
        },
        // Impacto del borrador del modal en las áreas y líneas que cambian de carga
        impactoRadicado() {
            if (!this.borradorRadicado || !this.programacion) {
                return [];
            }
            var reemplazos = {};
            this.borradorRadicado.ops.forEach((op) => {
                reemplazos[op.op] = { areas: op.areas, linea: op.lineaProgramada };
            });
            var despues = this.Cargas(this.programacion, reemplazos);
            var impacto = [];
            this.panelAreas.forEach((area) => {
                if (area.esEnsamble) {
                    return;
                }
                var antes = this.cargas.areas[area.codigo] || 0;
                var ahora = despues.areas[area.codigo] || 0;
                if (antes != ahora) {
                    var enCurso = CARGA_EN_CURSO_AREA[area.codigo] || 0;
                    impacto.push({ clave: "a" + area.codigo, nombre: area.nombre, antes: enCurso + antes, medidor: this.Medidor(enCurso, ahora, area.capacidad, area.porcentaje_alerta) });
                }
            });
            this.medidoresLineas.forEach((linea) => {
                var antes = this.cargas.lineas[linea.id] || 0;
                var ahora = despues.lineas[linea.id] || 0;
                if (antes != ahora) {
                    var enCurso = CARGA_EN_CURSO_LINEA[linea.descripcion] || 0;
                    impacto.push({ clave: "l" + linea.id, nombre: "Ensamble · " + linea.descripcion, antes: enCurso + antes, medidor: this.Medidor(enCurso, ahora, Number(linea.capacidad), this.areaEnsamble.porcentaje_alerta) });
                }
            });
            return impacto;
        },
        // Cambia cuando cambian los botones visibles, para reiniciar los tooltips
        firmaTooltips() {
            var conEnsamble = this.programacion ? this.ops.filter((op) => this.programacion.areas[op.op].includes("ENSAMBLE")).length : 0;
            return [this.agrupacion, this.filtro, this.busqueda, this.semana.clave, this.estadoSemana, this.totalOpsMostradas, this.areas.length, conEnsamble, this.conteos.programadas, this.totalCambios, this.ordenActual.campo, this.ordenActual.desc].join("|");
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
        // Áreas, líneas y capacidades reales de Capacidad instalada
        Listar() {
            vue_global.ajax_peticion("ListarCapacidadInstalada", null, [
                (respuesta) => {
                    this.cargando = false;
                    if (respuesta.Tipo != "success") {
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
                    this.CrearProgramacionesEjemplo();
                    this.$nextTick(() => {
                        this.IniciarTooltips();
                    });
                },
            ]);
        },
        CrearProgramacionesEjemplo() {
            var anterior = this.Semana(-1).clave;
            var actual = this.Semana(0).clave;
            this.$set(this.programaciones, anterior, this.NuevaProgramacion(EJEMPLO_ANTERIOR, []));
            this.$set(this.programaciones, actual, this.NuevaProgramacion(EJEMPLO_ACTUAL, ARRASTRE_ACTUAL));
            this.ultimaSemanaAbierta = actual;
        },
        NuevaProgramacion(areasPorOp, arrastre) {
            var programacion = { areas: {}, lineas: {}, arrastre: {}, original: {} };
            this.ops.forEach((op) => {
                programacion.areas[op.op] = (areasPorOp[op.op] || []).slice();
                programacion.lineas[op.op] = programacion.areas[op.op].includes("ENSAMBLE") ? this.LineaPorDefecto(op) : null;
                programacion.arrastre[op.op] = arrastre.includes(op.op);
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
            var hoy = new Date();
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
        },
        IrSemanaEditable() {
            this.desplazamiento = this.ultimaSemanaAbierta == this.semanaActual.clave ? 0 : 1;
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
                // Ejemplo: llegan como arrastre las OP que estaban programadas en la semana actual
                var actual = this.programaciones[this.semanaActual.clave];
                var arrastre = this.ops.filter((op) => actual && actual.areas[op.op].length > 0).map((op) => op.op);
                this.$set(this.programaciones, this.semana.clave, this.NuevaProgramacion({}, arrastre));
                this.ultimaSemanaAbierta = this.semana.clave;
            });
        },
        TotalCambiosSemana(clave) {
            var programacion = this.programaciones[clave];
            if (!programacion) {
                return 0;
            }
            return this.ops.filter((op) => this.OpCambiada(op.op, programacion)).length;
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
        LineaPorDefecto(op) {
            var planeada = this.lineas.find((linea) => linea.estado == 1 && linea.descripcion == op.linea);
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
        // Ejemplo: la OP ya pasó por las áreas anteriores a su actividad actual.
        // Con el backend esto saldrá de los estados finalizados de cada área de la OP.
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
        // Las OP que ya pasaron por el área no se tocan
        AlternarArea(items, codigo) {
            items = items.filter((item) => !this.PasoPorArea(item.op, codigo));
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
                areas: this.programacion.areas[op.op],
                linea: this.programacion.lineas[op.op],
                asignarLinea: (linea) => {
                    this.programacion.lineas[op.op] = linea;
                },
            }));
        },
        AlternarAreaOp(fila, codigo) {
            if (this.soloLectura) return;
            this.AlternarArea(this.ItemsProgramacion([this.OpPorNumero(fila.op)]), codigo);
        },
        AlternarAreaRadicado(fila, codigo) {
            if (this.soloLectura) return;
            this.AlternarArea(this.ItemsProgramacion(fila.ops), codigo);
        },
        AsignarLineaOp(fila, valor) {
            if (this.soloLectura) return;
            this.programacion.lineas[fila.op] = Number(valor);
        },
        AsignarLineaRadicado(fila, valor) {
            if (this.soloLectura) return;
            fila.ops.forEach((op) => {
                if (this.programacion.areas[op.op].includes("ENSAMBLE")) {
                    this.programacion.lineas[op.op] = Number(valor);
                }
            });
        },
        EstadoAreaOp(op, areas, codigo) {
            return this.EstadoArea([{ op, areas }], codigo);
        },
        EstadoAreaRadicado(fila, codigo) {
            return this.EstadoArea(fila.ops.map((op) => ({ op, areas: this.programacion.areas[op.op] })), codigo);
        },
        EstadoAreaBorrador(codigo) {
            return this.EstadoArea(this.borradorRadicado.ops.map((op) => ({ op, areas: op.areas })), codigo);
        },
        OpPorNumero(numero) {
            return this.ops.find((op) => op.op == numero);
        },
        // Modal de detalle: se edita una copia y se aplica al confirmar
        AbrirRadicado(fila) {
            this.borradorRadicado = {
                rad: fila.rad,
                obra: fila.obra,
                ciudad: fila.ciudad,
                sistema: fila.ops[0].sistema,
                m2: fila.m2,
                arrastre: fila.ops.filter((op) => this.programacion.arrastre[op.op]).length,
                ops: fila.ops.map((op) => ({
                    ...op,
                    areas: this.programacion.areas[op.op].slice(),
                    lineaProgramada: this.programacion.lineas[op.op],
                    lineaOriginal: this.programacion.original.lineas[op.op],
                    arrastre: !!this.programacion.arrastre[op.op],
                })),
            };
            $("#modal_radicado").modal("show");
            this.$nextTick(() => {
                this.IniciarTooltips();
            });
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
                if ((op === null || item === op) && item.areas.includes("ENSAMBLE")) {
                    item.lineaProgramada = Number(valor);
                }
            });
        },
        AplicarRadicado() {
            this.borradorRadicado.ops.forEach((op) => {
                this.programacion.areas[op.op] = op.areas.slice();
                this.programacion.lineas[op.op] = op.areas.includes("ENSAMBLE") ? op.lineaProgramada : null;
            });
            $("#modal_radicado").modal("hide");
        },
        DescripcionLinea(id) {
            var linea = this.lineas.find((item) => item.id == id);
            return linea ? linea.descripcion : "";
        },
        // m² programados por área y por línea; "reemplazos" cambia algunas OP (para el modal)
        Cargas(programacion, reemplazos = null) {
            var areas = {};
            var lineas = {};
            this.ops.forEach((op) => {
                var reemplazo = reemplazos && reemplazos[op.op];
                var seleccion = reemplazo ? reemplazo.areas : programacion.areas[op.op];
                var linea = reemplazo ? reemplazo.linea : programacion.lineas[op.op];
                seleccion.forEach((codigo) => {
                    areas[codigo] = (areas[codigo] || 0) + op.m2;
                    if (codigo == "ENSAMBLE" && linea) {
                        lineas[linea] = (lineas[linea] || 0) + op.m2;
                    }
                });
            });
            return { areas, lineas };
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
        IniciarTooltips() {
            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
            $(".tooltip").remove();
            $('[data-bs-toggle="tooltip"]').tooltip();
        },
        FormatoNumero(valor) {
            return (Number(valor) || 0).toLocaleString("es-CO", { maximumFractionDigits: 1 });
        },
        Guardar() {
            if (this.soloLectura) return;
            var sinLinea = this.ops.filter((op) => this.programacion.areas[op.op].includes("ENSAMBLE") && !this.programacion.lineas[op.op]);
            if (sinLinea.length > 0) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Seleccione la línea de ensamble de las OP " + sinLinea.map((op) => op.op).join(", ") });
                return false;
            }
            if (this.totalCambios == 0) {
                Swal.fire({ icon: "info", title: "Sin cambios", text: "No hay cambios por guardar" });
                return false;
            }
            var guardar = () => {
                // Solo frontend: la programación queda guardada en memoria hasta conectar el backend
                this.programacion.original = this.Copia(this.programacion);
                Swal.fire({ icon: "success", title: "Éxito", text: "Programación de la semana " + this.semana.rango + " guardada (aún no se envía al servidor)." });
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
