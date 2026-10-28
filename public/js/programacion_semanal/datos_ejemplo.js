// Datos de ejemplo compartidos por Programación y Cumplimiento (solo frontend, hasta hacer el backend).
// Genera OP adicionales con un generador con semilla, así salen siempre iguales en las dos vistas.
var DatosEjemploProgramacion = (function () {
    // Generador pseudoaleatorio con semilla (mulberry32)
    function Aleatorio(semilla) {
        return function () {
            semilla = (semilla + 0x6d2b79f5) | 0;
            var t = Math.imul(semilla ^ (semilla >>> 15), 1 | semilla);
            t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
            return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
        };
    }
    var azar = Aleatorio(20261028);
    var elegir = (lista) => lista[Math.floor(azar() * lista.length)];
    var entre = (minimo, maximo) => minimo + Math.floor(azar() * (maximo - minimo + 1));

    var OBRAS = [
        "TORRES DEL PARQUE ET2", "MIRADOR DE LA COLINA", "CENTRO EMPRESARIAL NORTE", "CONJUNTO ALAMEDA REAL", "HOSPITAL REGIONAL SUR",
        "UNIVERSIDAD CAMPUS ESTE", "EDIFICIO PORTAL 93", "RESERVA DEL BOSQUE", "PLAZA COMERCIAL LAS AMERICAS", "CLINICA SANTA LUCIA",
        "TORRE EMPRESARIAL 26", "VILLAS DEL LAGO", "COLEGIO SAN MARCOS", "HOTEL BAHIA AZUL", "CONDOMINIO LOS PINOS",
        "OFICINAS CALLE 100", "PARQUE RESIDENCIAL ARBOLEDA", "BIBLIOTECA MUNICIPAL", "EDIFICIO MONTE VERDE", "CENTRO LOGISTICO OCCIDENTE",
        "APARTAMENTOS LA FLORESTA", "TERMINAL INTERMUNICIPAL", "CASA CLUB CAMPESTRE", "TORRE MEDICA CENTRAL", "NUEVO HORIZONTE ET3",
    ];
    var CIUDADES = ["Bogotá", "Medellín", "Cali", "Bucaramanga", "Barranquilla", "Villavicencio", "Pereira"];
    var SISTEMAS = ["UNITIZED", "VERONA", "NOVA MILANO", "SERIE35", "TOSCANA", "ROMAOX", "SVELTE50", "3890", "MARQUESINA", "PASAMANOS"];
    var LINEAS = ["L0", "L1", "L2", "L3", "L4", "L5", "L6"];
    // Actividad actual con más peso en las áreas intermedias
    var ACTIVIDADES = ["SIN INICIAR", "PINTURA", "PINTURA", "CORTE", "CORTE", "TROQUELADO", "TROQUELADO", "ENSAMBLE", "ENSAMBLE", "ENSAMBLE", "SILICONA", "CALIDAD", "CALIDAD", "DESPACHO"];
    var ORDEN_AREAS = ["PINTURA", "CORTE", "TROQUELADO", "ENSAMBLE", "CALIDAD", "DESPACHO"];

    // Área sugerida según la actividad (igual que en la programación)
    var Sugerida = (actividad) => (actividad == "SIN INICIAR" ? "PINTURA" : actividad == "SILICONA" ? "ENSAMBLE" : actividad);

    // OP agrupadas en radicados de 1 a 8 OP
    var ops = [];
    var numeroOp = 618000;
    while (ops.length < 181) {
        var rad = String(entre(1019000000, 3003000000));
        var obra = elegir(OBRAS);
        var ciudad = elegir(CIUDADES);
        var sistema = elegir(SISTEMAS);
        var linea = elegir(LINEAS);
        var cantidad = entre(1, 8);
        for (var i = 0; i < cantidad && ops.length < 181; i++) {
            numeroOp += entre(1, 4);
            ops.push({
                op: String(numeroOp),
                rad,
                obra,
                ciudad,
                sistema,
                m2: Math.round((2 + azar() * 118) * 10) / 10,
                actividad: elegir(ACTIVIDADES),
                linea,
                dias: entre(3, 90),
            });
        }
    }

    // Programación de ejemplo: el área sugerida y, a veces, también la siguiente
    var programacion = { "-1": {}, 0: {} };
    var arrastre = [];
    var evaluacion = { "-1": [], 0: [] };
    ops.forEach((op) => {
        var area = Sugerida(op.actividad);
        var siguiente = ORDEN_AREAS[ORDEN_AREAS.indexOf(area) + 1];
        var areas = azar() < 0.25 && siguiente ? [area, siguiente] : [area];
        var lineaDe = (codigo) => (codigo == "ENSAMBLE" ? op.linea : null);

        // Semana anterior: ~45 % programadas; cumplida 60 %, con novedad 20 %, no cumplida 20 %
        if (azar() < 0.45) {
            programacion["-1"][op.op] = areas;
            areas.forEach((codigo) => {
                var r = azar();
                evaluacion["-1"].push([op.op, codigo, lineaDe(codigo), r < 0.6 ? "cumplida" : r < 0.8 ? "novedad" : "no"]);
            });
        }
        // Semana actual: ~40 % programadas; cumplida 35 %, con novedad 30 %, pendiente 35 %
        if (azar() < 0.4) {
            programacion[0][op.op] = areas;
            areas.forEach((codigo) => {
                var r = azar();
                evaluacion[0].push([op.op, codigo, lineaDe(codigo), r < 0.35 ? "cumplida" : r < 0.65 ? "novedad" : "pendiente"]);
            });
            if (azar() < 0.3) {
                arrastre.push(op.op);
            }
        }
    });

    return { ops, programacion, arrastre, evaluacion };
})();
