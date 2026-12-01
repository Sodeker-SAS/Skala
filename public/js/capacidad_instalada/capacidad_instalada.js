// Las áreas vienen de produccion_areas y las líneas de produccion_lineas; las líneas pueden ser muchas, por eso la tabla hace scroll.
// Cada área y línea guarda en "original" los valores cargados para resaltar lo que se modificó.
// Una línea en uso (órdenes, sistemas, familias o usuarios) no se elimina: solo se inactiva.
var vue_capacidad_instalada = new Vue({
    el: "#app",
    directives: {
        // Formato de miles con Cleave (misma configuración que vue_global.numeralFormatting).
        // Uso: v-miles="{ registro: objeto, campo: 'capacidad' }"; en el objeto queda el número sin formato.
        miles: {
            inserted(el, binding) {
                // Cleave dispara onValueChanged al crearse con el input vacío; se guarda el valor antes
                var valorInicial = binding.value.registro[binding.value.campo];
                el.miles = binding.value;
                el.cleave = new Cleave(el, {
                    numeral: true,
                    numeralDecimalMark: ",",
                    delimiter: ".",
                    numeralThousandsGroupStyle: "thousand",
                    numeralDecimalScale: 2,
                    numeralPositiveOnly: true,
                    onValueChanged: (e) => {
                        var crudo = e.target.rawValue;
                        el.miles.registro[el.miles.campo] = crudo === "" ? "" : Number(crudo);
                    },
                });
                el.cleave.setRawValue(String(valorInicial));
            },
            // Si el valor cambia desde fuera (recarga o restaurar), se refleja en el input
            update(el, binding) {
                el.miles = binding.value;
                var valor = binding.value.registro[binding.value.campo];
                var crudo = el.cleave.getRawValue();
                if ((crudo === "" ? "" : Number(crudo)) !== valor) {
                    el.cleave.setRawValue(String(valor));
                }
            },
            unbind(el) {
                if (el.cleave) {
                    el.cleave.destroy();
                }
            },
        },
    },
    data: {
        diasHabiles: "5,5",
        areas: [],
        lineas: [],
        // Llave para las filas nuevas (id null); las existentes usan su id
        siguienteLlave: -1,
        guardando: false,
        historial: [],
        totalHistorial: 0,
    },
    computed: {
        // Líneas que suman a la capacidad de Ensamble
        lineasActivas() {
            return this.lineas.filter((linea) => !linea.eliminada && linea.estado == 1);
        },
        capacidadEnsamble() {
            return this.lineasActivas.reduce((total, linea) => total + (Number(linea.capacidad) || 0), 0);
        },
        capacidadEnsambleOriginal() {
            return this.lineas
                .filter((linea) => linea.id !== null && linea.original.estado == 1)
                .reduce((total, linea) => total + (Number(linea.original.capacidad) || 0), 0);
        },
        // Cambia cuando cambian los botones visibles de las líneas, para reiniciar los tooltips
        firmaAcciones() {
            return this.lineas.map((linea) => [linea.llave, linea.editando, linea.eliminada, linea.estado].join(",")).join("|");
        },
        totalCambios() {
            var cambios = 0;
            this.areas.forEach((area) => {
                if (this.AreaModificada(area, "capacidad")) cambios++;
                if (this.AreaModificada(area, "porcentaje_alerta")) cambios++;
            });
            this.lineas.forEach((linea) => {
                if (linea.id === null || linea.eliminada || this.LineaModificada(linea)) cambios++;
            });
            return cambios;
        },
    },
    watch: {
        firmaAcciones() {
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
    },
    methods: {
        Listar() {
            vue_global.ajax_peticion("ListarCapacidadInstalada", null, [
                (respuesta) => {
                    if (respuesta.Tipo != "success") {
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        return;
                    }
                    this.areas = respuesta.areas.map((area) => {
                        var capacidad = Number(area.capacidad);
                        var porcentaje_alerta = Number(area.porcentaje_alerta);
                        return { ...area, capacidad, porcentaje_alerta, original: { capacidad, porcentaje_alerta } };
                    });
                    this.lineas = respuesta.lineas.map((linea) => {
                        var capacidad = Number(linea.capacidad);
                        var estado = Number(linea.estado);
                        return {
                            id: linea.id,
                            llave: linea.id,
                            descripcion: linea.descripcion,
                            capacidad,
                            estado,
                            en_uso: linea.en_uso,
                            editando: false,
                            eliminada: false,
                            original: { descripcion: linea.descripcion, capacidad, estado },
                        };
                    });
                },
            ]);
        },
        IniciarTooltips() {
            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
            $(".tooltip").remove();
            $('[data-bs-toggle="tooltip"]').tooltip();
        },
        // Al entrar al campo se selecciona el número para escribir encima sin borrarlo.
        // Con setTimeout para que el clic del mouse no quite la selección.
        SeleccionarContenido(event) {
            var input = event.target;
            setTimeout(() => {
                input.select();
            });
        },
        // El porcentaje de alerta es entero entre 1 y 100: solo dígitos y lo que pase de 100 queda en 100
        AsignarPorcentaje(area, event) {
            var digitos = event.target.value.replace(/\D/g, "");
            var valor = digitos === "" ? "" : Math.min(Number(digitos), 100);
            area.porcentaje_alerta = valor;
            event.target.value = valor;
        },
        FormatoNumero(valor) {
            return (Number(valor) || 0).toLocaleString("es-CO", { maximumFractionDigits: 1 });
        },
        AreaModificada(area, campo) {
            if (area.codigo == "ENSAMBLE" && campo == "capacidad") {
                return this.capacidadEnsamble != this.capacidadEnsambleOriginal;
            }
            return area[campo] !== area.original[campo];
        },
        AreaConCambios(area) {
            return this.AreaModificada(area, "capacidad") || this.AreaModificada(area, "porcentaje_alerta");
        },
        // Borde izquierdo: verde nueva, rojo eliminada, amarillo modificada
        ClaseLinea(linea) {
            if (linea.eliminada) {
                return "alert-danger alert-border-left linea-eliminada";
            }
            if (linea.id === null) {
                return "alert-success alert-border-left";
            }
            if (this.LineaModificada(linea)) {
                return "alert-warning alert-border-left" + (linea.estado == 0 ? " linea-inactiva" : "");
            }
            return linea.estado == 0 ? "linea-inactiva" : "";
        },
        // Sin campo: indica si la línea tiene algún cambio. Las nuevas y eliminadas se marcan aparte.
        LineaModificada(linea, campo) {
            if (linea.id === null || linea.eliminada) {
                return false;
            }
            if (campo) {
                return linea[campo] !== linea.original[campo];
            }
            return linea.descripcion !== linea.original.descripcion || linea.capacidad !== linea.original.capacidad || linea.estado !== linea.original.estado;
        },
        NuevaLinea() {
            var llave = this.siguienteLlave--;
            this.lineas.unshift({ id: null, llave: llave, descripcion: "", capacidad: "", estado: 1, en_uso: false, editando: true, eliminada: false, original: { descripcion: "", capacidad: "", estado: 1 } });
            this.EnfocarNombre(llave);
        },
        EditarLinea(linea) {
            if (linea.eliminada) {
                return;
            }
            linea.editando = true;
            this.EnfocarNombre(linea.llave);
        },
        EnfocarNombre(llave) {
            this.$nextTick(() => {
                this.$refs["nombreLinea" + llave][0].focus();
            });
        },
        // Con el check o Enter el nombre vuelve a mostrarse como texto
        ConfirmarLinea(linea) {
            var descripcion = linea.descripcion.trim().toUpperCase();
            if (descripcion == "") {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Por favor ingrese el nombre de la línea" });
                return false;
            }
            if (this.lineas.some((item) => item !== linea && !item.eliminada && item.descripcion.trim().toUpperCase() == descripcion)) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Ya existe la línea " + descripcion });
                return false;
            }
            linea.descripcion = descripcion;
            linea.editando = false;
        },
        EliminarLinea(linea) {
            if (linea.id === null) {
                this.lineas.splice(this.lineas.indexOf(linea), 1);
                return;
            }
            linea.editando = false;
            linea.eliminada = true;
        },
        RestaurarLinea(linea) {
            linea.eliminada = false;
        },
        CambiarEstadoLinea(linea, estado) {
            linea.estado = estado;
        },
        VerHistorial() {
            vue_global.ajax_peticion("ListarHistorialCapacidadInstalada", null, [
                (respuesta) => {
                    if (respuesta.Tipo != "success") {
                        Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                        return;
                    }
                    this.historial = respuesta.historial;
                    this.totalHistorial = respuesta.total;
                    $("#modal_historial").modal("show");
                },
            ]);
        },
        FormatoFecha(fecha) {
            return fecha ? fecha.substring(0, 16) : "";
        },
        DescripcionCambio(item) {
            var unidad = item.campo == "porcentaje_alerta" ? " %" : " m²";
            switch (item.accion) {
                case "CREAR":
                    return "Creada con " + item.valor_nuevo + unidad;
                case "ELIMINAR":
                    return "Eliminada (tenía " + item.valor_anterior + unidad + ")";
                case "ACTIVAR":
                    return "Activada";
                case "INACTIVAR":
                    return "Inactivada";
            }
            if (item.campo == "nombre") {
                return "Nombre: " + item.valor_anterior + " → " + item.valor_nuevo;
            }
            var campo = item.campo == "porcentaje_alerta" ? "Alerta" : "Capacidad";
            return campo + ": " + item.valor_anterior + unidad + " → " + item.valor_nuevo + unidad;
        },
        ClaseCambio(item) {
            if (item.accion == "CREAR" || item.accion == "ACTIVAR") {
                return "text-success";
            }
            if (item.accion == "ELIMINAR" || item.accion == "INACTIVAR") {
                return "text-danger";
            }
            return "";
        },
        Guardar() {
            var areaInvalida = this.areas.find((area) => area.codigo != "ENSAMBLE" && !(area.capacidad > 0));
            if (areaInvalida) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Ingrese la capacidad de " + areaInvalida.nombre });
                return false;
            }
            var alertaInvalida = this.areas.find((area) => !(area.porcentaje_alerta >= 1 && area.porcentaje_alerta <= 100));
            if (alertaInvalida) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "La alerta de " + alertaInvalida.nombre + " debe estar entre 1 y 100" });
                return false;
            }
            var lineas = this.lineas.filter((linea) => !linea.eliminada);
            if (lineas.some((linea) => linea.editando)) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Confirme el nombre de las líneas que está editando" });
                return false;
            }
            var lineaSinNombre = lineas.find((linea) => linea.descripcion.trim() == "");
            if (lineaSinNombre) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Ingrese el nombre de todas las líneas" });
                return false;
            }
            var lineaRepetida = lineas.find((linea, index) => lineas.findIndex((item) => item.descripcion == linea.descripcion) != index);
            if (lineaRepetida) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "La línea " + lineaRepetida.descripcion + " está repetida" });
                return false;
            }
            var lineaInvalida = lineas.find((linea) => !(linea.capacidad >= 0) || linea.capacidad === "");
            if (lineaInvalida) {
                Swal.fire({ icon: "warning", title: "Alerta", text: "Ingrese la capacidad de la línea " + lineaInvalida.descripcion });
                return false;
            }
            if (this.totalCambios == 0) {
                Swal.fire({ icon: "info", title: "Sin cambios", text: "No hay cambios por guardar" });
                return false;
            }

            var datos = {
                areas: this.areas.map((area) => ({ id: area.id, nombre: area.nombre, capacidad: area.capacidad, porcentaje_alerta: area.porcentaje_alerta })),
                lineas: this.lineas.map((linea) => ({ id: linea.id, descripcion: linea.descripcion, capacidad: linea.capacidad, estado: linea.estado, eliminada: linea.eliminada })),
            };
            this.guardando = true;
            vue_global.ajax_peticion("GuardarCapacidadInstalada", datos, [
                (respuesta) => {
                    this.guardando = false;
                    Swal.fire({ icon: respuesta.Tipo, title: respuesta.Titulo, text: respuesta.Respuesta });
                    if (respuesta.Tipo == "success") {
                        this.Listar();
                    }
                },
            ]);
        },
    },
});
