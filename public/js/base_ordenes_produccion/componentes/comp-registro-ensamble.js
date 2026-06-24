Vue.component("comp-registro-ensamble", {
    inject: [
        "cambiarEstadoOrden",
        "ListarBaseOrdenesProduccionDetallado",
        "getOrdenesProduccion",
    ],
    data: function () {
        return {
            ordenesProduccion: this.getOrdenesProduccion(),
            botonMostrar: 0,
            botonActualizar: 0,
            mostrarContenedores: 0,
            inputDisabled: false,
            registroActualizar: "",
            finalizado: false,
            mostrarContenedor: "tabla",
            bandera: 0,
            registro: {
                fechaInicio: "",
                fechaFin: "",
                cantidadDias: 0,
                idsEnsambladores: [],
                observaciones: "",
            },
            listaRegistros: [],
            todosListaRegistrosMultiplesOrdenes: [],
            usuarios: [],
            listasUsuarios: [],
            estadosActividadClass: {
                pendiente: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
                devolucion: "alert-danger alert-border-left",
            },

            informacionObtenida: false,
            estado: 0,
            formularioCalidad: "",
        };
    },
    methods: {
        FinalizarEnsamble(id) {
            const registro = {
                id: id,
                ordenes: this.ordenesSeleccionadas,
            };
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que deseas finalizar estos registros?",
                    text: "El sistema tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, finalizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "FinalizarEnsambleOrden",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });

                                        if (
                                            this.ordenesSeleccionadas.length > 0
                                        ) {
                                            this.ordenesSeleccionadas.forEach(
                                                (orden) => {
                                                    this.cambiarEstadoOrden(
                                                        "ensamble",
                                                        2,
                                                        orden.id,
                                                        9
                                                    );
                                                }
                                            );
                                            this.finalizado = true;
                                        } else {
                                            this.ListarDetallesEnsamble();
                                            this.orden.estado_ensamble =
                                                respuesta.ordenProduccion.estado_ensamble;
                                            if (
                                                this.orden.actividad == 4 ||
                                                this.orden.actividad == 3 ||
                                                this.orden.actividad == 2 ||
                                                this.orden.actividad == 1
                                            ) {
                                                this.orden.actividad = 9;
                                            }
                                        }
                                    }
                                    vue_base_ordenes_produccion.InicializarComponentes();
                                },
                            ]
                        );
                    }
                });
        },

        mostrarTabla() {
            this.mostrarContenedor = "tabla";
            this.mostrarContenedores = 0;
            this.$nextTick(() => {
                this.Vaciar();
            });
        },

        mostrarFormulario(tipo = "mostrar") {
            const fechaInicioPicker = flatpickr(
                "#sel_fecha_inicio_ensamble" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            const fechaFinPicker = flatpickr(
                "#sel_fecha_fin_ensamble" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaFinPicker.setDate(null); // Limpiar la fecha
            this.mostrarContenedor = "formulario";
            this.mostrarContenedores = 1;

            if (tipo == "nuevo") {
                this.$nextTick(() => {
                    this.Vaciar();
                });
            }
        },

        configurarFlatpickr() {
            $(".flatpickr" + this.orden.id).flatpickr(
                vue_global.configurarFlatpickr()
            );
        },

        cambiarEstadoAcordeon() {
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                if (this.ordenesSeleccionadas.length == 0) {
                    this.ListarDetallesEnsamble();
                } else {
                    this.bandera = 1;
                    this.mostrarFormulario();
                }
                // ? Cambiar el estado del acordeon, para no permitir traer la información más de una vez
                this.informacionObtenida = true;
            }
        },

        formatDate(dateString) {
            const months = [
                "Ene",
                "Feb",
                "Mar",
                "Abr",
                "May",
                "Jun",
                "Jul",
                "Ago",
                "Sept",
                "Oct",
                "Nov",
                "Dic",
            ];
            const [year, month, day] = dateString.split("-");
            return `${day} ${months[parseInt(month, 10) - 1]} ${year}`;
        },

        ListarDetallesEnsamble() {
            const registro = {
                idOrdenProduccion: this.orden.id,
                ordenes: this.ordenesSeleccionadas,
            };
            vue_global.ajax_peticion("ListarDetallesEnsamble", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.listaRegistros || []; // Asegúrate de que es un array
                    this.usuarios = respuesta.users || [];
                    this.listasUsuarios = respuesta.ensambladores || [];
                    this.formularioCalidad = respuesta.formulario_calidad || "";

                    if (this.listaRegistros.length == 0) {
                        this.bandera = 1;
                        this.mostrarFormulario();
                    }
                },
            ]);
        },

        MostrarDetalleEnsamble(id, modo = "listar") {
            const registro = { id: id };
            this.registroActualizar = id;
            vue_global.ajax_peticion("MostrarDetalleEnsamble", registro, [
                (respuesta) => {
                    console.log(respuesta);
                    this.registro.fechaInicio =
                        respuesta.registroCorte.fecha_inicio;
                    this.registro.fechaFin = respuesta.registroCorte.fecha_fin;
                    this.registro.cantidadDias =
                        respuesta.registroCorte.total_dias;
                    this.registro.observaciones =
                        respuesta.registroCorte.observaciones;
                    this.registro.idsEnsambladores =
                        respuesta.registroCorte.ids_ensambladores.split(",");

                    if (modo === "listar") {
                        this.inputDisabled = true;
                        this.botonMostrar = 1;
                    } else if (modo === "actualizar") {
                        console.log("actualizar");
                        this.inputDisabled = false;
                        this.botonMostrar = 2;
                    }

                    this.mostrarFormulario();

                    // Usar Vue.nextTick para asegurarse de que el DOM se actualice antes de manipularlo
                    this.$nextTick(() => {
                        $("#sel_ensamblador" + this.orden.id)
                            .val(this.registro.idsEnsambladores)
                            .trigger("change");

                        // Verificar si los elementos existen antes de aplicar flatpickr
                        let fechaInicioElem = document.querySelector(
                            "#sel_fecha_inicio_ensamble" + this.orden.id
                        );
                        let fechaFinElem = document.querySelector(
                            "#sel_fecha_fin_ensamble" + this.orden.id
                        );

                        if (
                            fechaInicioElem &&
                            this.registro.fechaInicio != "0000-00-00"
                        ) {
                            let fechaInicioPicker = flatpickr(
                                fechaInicioElem,
                                vue_global.configurarFlatpickr()
                            );
                            fechaInicioPicker.setDate(
                                this.registro.fechaInicio,
                                true,
                                "Y-m-d"
                            );
                        }

                        if (
                            fechaFinElem &&
                            this.registro.fechaFin != "0000-00-00"
                        ) {
                            let fechaFinPicker = flatpickr(
                                fechaFinElem,
                                vue_global.configurarFlatpickr()
                            );
                            fechaFinPicker.setDate(
                                this.registro.fechaFin,
                                true,
                                "Y-m-d"
                            );
                        }
                    });
                },
            ]);
        },

        AnularDetalleEnsamble(id) {
            let registroExistente = this.listaRegistros.find(
                (registro) => registro.id == id
            );
            let registrosActualizar = [];
            if (registroExistente) {
                let identificadorLista = registroExistente.identificadorLista;
                registrosActualizar =
                    this.todosListaRegistrosMultiplesOrdenes.filter(
                        (registro) =>
                            registro.identificadorLista == identificadorLista
                    );
            }

            const registro = {
                id: id,
                ordenes: registrosActualizar,
            };
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que deseas eliminar este registro?",
                    text: "El sistema tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "AnularDetalleEnsamble",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        Swal.fire({
                                            icon: "success",
                                            title: "Éxito",
                                            text: "Se ha eliminado el registro",
                                            timer: 1500,
                                        });

                                        if (
                                            this.ordenesSeleccionadas.length > 0
                                        ) {
                                            // registrosActualizar sacarlos de todosListaRegistrosMultiplesOrdenes y el registro con id = id sacarlo de listaRegistros
                                            const registroIndex =
                                                this.listaRegistros.findIndex(
                                                    (registro) =>
                                                        registro.id == id
                                                );
                                            if (registroIndex !== -1) {
                                                this.listaRegistros.splice(
                                                    registroIndex,
                                                    1
                                                );
                                            }
                                            registrosActualizar.forEach(
                                                (registro) => {
                                                    const index =
                                                        this.todosListaRegistrosMultiplesOrdenes.findIndex(
                                                            (item) =>
                                                                item.id ==
                                                                registro.id
                                                        );
                                                    if (index !== -1) {
                                                        this.todosListaRegistrosMultiplesOrdenes.splice(
                                                            index,
                                                            1
                                                        );
                                                    }
                                                }
                                            );
                                        } else {
                                            this.ListarDetallesEnsamble();
                                            this.orden.estado_ensamble =
                                                respuesta.ordenProduccion.estado_ensamble;
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        calcularCantidadDias() {
            setTimeout(() => {
                let fechaInicio = new Date(this.registro.fechaInicio);
                let fechaFin = new Date(this.registro.fechaFin);

                // Validar que ambas fechas sean válidas
                if (isNaN(fechaInicio) || isNaN(fechaFin)) {
                    this.registro.cantidadDias = 0;
                    return;
                }

                let diferencia = fechaFin.getTime() - fechaInicio.getTime();
                let dias = Math.ceil(diferencia / (1000 * 3600 * 24));

                this.registro.cantidadDias = dias < 0 ? 0 : dias;
            }, 500);
        },

        Vaciar() {
            this.inputDisabled = false; // Activa el campo
            this.registro.cantidadDias = "";
            this.registro.fechaInicio = "";
            this.registro.fechaFin = "";
            this.registro.idsEnsambladores = [];
            this.registro.observaciones = "";
            this.botonMostrar = 0;
            // Limpiar el campo del select
            this.$nextTick(() => {
                // Limpiar los selectores flatpickr si es necesario
                if (this.registro.fechaInicio) {
                    let fechaInicioPicker = flatpickr(
                        "#sel_fecha_inicio_ensamble" + this.orden.id,
                        vue_global.configurarFlatpickr()
                    );
                    fechaInicioPicker.setDate(null); // Limpiar la fecha
                }
                if (this.registro.fechaFin) {
                    let fechaFinPicker = flatpickr(
                        "#sel_fecha_fin_ensamble" + this.orden.id,
                        vue_global.configurarFlatpickr()
                    );
                    fechaFinPicker.setDate(null); // Limpiar la fecha
                }
                // Limpiar el select
                let selectElement = this.$el.querySelector(
                    `#sel_ensamblador${this.orden.id}`
                );
                if (selectElement) {
                    selectElement.value = ""; // Limpia la selección
                    $(selectElement).trigger("change"); // Notifica a select2 que el valor ha cambiado
                }
            });
        },

        GuardarDetalleEnsamble() {
            this.botonMostrar = 1;
            let s = $("#sel_ensamblador" + this.orden.id).select2("val");
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let totalCortes = this.registro.totalCortes;
            let numeroPerfiles = this.registro.numeroPerfiles;
            let observaciones = this.registro.observaciones;
            let idOrdenProduccion = this.orden.id;

            let registro = {
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                cantidadDias: cantidadDias,
                totalCortes: totalCortes,
                numeroPerfiles: numeroPerfiles,
                idsCortadores: s,
                observaciones: observaciones,
                idOrdenProduccion: idOrdenProduccion,
                ordenes: this.ordenesSeleccionadas,
            };
            vue_global.ajax_peticion("GuardarDetalleEnsamble", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500,
                        });

                        if (this.ordenesSeleccionadas.length > 0) {
                            respuesta.todosDetalllesOrdenesGuardados.forEach(
                                (detalle) => {
                                    this.todosListaRegistrosMultiplesOrdenes.push(
                                        detalle
                                    );
                                }
                            );
                            this.listaRegistros.push(
                                respuesta.detallesOrdenesGuardados
                            );
                            this.ordenesSeleccionadas.forEach((orden) => {
                                this.cambiarEstadoOrden(
                                    "ensambleDetalle",
                                    1,
                                    orden.id,
                                    4
                                );
                            });
                        } else {
                            this.ListarDetallesEnsamble();
                            this.orden.estado_ensamble =
                                respuesta.ordenProduccion.estado_ensamble;
                            if (
                                this.orden.actividad == 3 ||
                                this.orden.actividad == 2 ||
                                this.orden.actividad == 1
                            ) {
                                this.orden.actividad = 4;
                            }
                        }
                        this.Vaciar();
                        this.mostrarTabla();
                        this.bandera = 0;
                        vue_base_ordenes_produccion.InicializarComponentes();
                    }
                },
            ]);
        },

        ActualizarDetalleEnsamble() {
            let id = this.registroActualizar;
            let s = $("#sel_ensamblador" + this.orden.id).select2("val");
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let observaciones = this.registro.observaciones;

            //buscar en la listaRegistros el registro con id = id
            let registroExistente = this.listaRegistros.find(
                (registro) => registro.id == id
            );
            let registrosActualizar = [];
            if (registroExistente) {
                let identificadorLista = registroExistente.identificadorLista;
                registrosActualizar =
                    this.todosListaRegistrosMultiplesOrdenes.filter(
                        (registro) =>
                            registro.identificadorLista == identificadorLista
                    );
            }

            let registro = {
                id: id,
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                cantidadDias: cantidadDias,
                idsEnsambladores: s,
                observaciones: observaciones,
                ordenes: registrosActualizar,
            };
            vue_global.ajax_peticion("ActualizarDetalleEnsamble", registro, [
                (respuesta) => {
                    this.botonMostrar = 1;
                    this.mostrarFormulario();

                    this.$nextTick(() => {
                        $("#sel_ensamblador" + this.orden.id)
                            .val(this.registro.idsEnsambladores)
                            .trigger("change");
                        if (this.registro.fechaInicio != "0000-00-00") {
                            let fechaInicioPicker = flatpickr(
                                "#sel_fecha_inicio_ensamble" + this.orden.id,
                                vue_global.configurarFlatpickr()
                            );
                            fechaInicioPicker.setDate(
                                this.registro.fechaInicio,
                                true,
                                "Y-m-d"
                            );
                        }
                        if (this.registro.fechaFin != "0000-00-00") {
                            let fechaFinPicker = flatpickr(
                                "#sel_fecha_fin_ensamble" + this.orden.id,
                                vue_global.configurarFlatpickr()
                            );
                            fechaFinPicker.setDate(
                                this.registro.fechaFin,
                                true,
                                "Y-m-d"
                            );
                        }
                    });
                    if (respuesta.Tipo == "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500,
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                        if (this.ordenesSeleccionadas.length == 0) {
                            this.ListarDetallesEnsamble();
                        } else {
                            const registroIndex = this.listaRegistros.findIndex(
                                (registro) => registro.id == id
                            );
                            if (registroIndex !== -1) {
                                this.listaRegistros[
                                    registroIndex
                                ].fecha_inicio = fechaInicio;
                                this.listaRegistros[registroIndex].fecha_fin =
                                    fechaFin;
                                this.listaRegistros[registroIndex].total_dias =
                                    cantidadDias;
                                this.listaRegistros[
                                    registroIndex
                                ].observaciones = observaciones;
                                this.listaRegistros[
                                    registroIndex
                                ].ensambladores = respuesta.ensambladores;
                            }
                        }
                    }
                },
            ]);
        },

        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(
                palabra,
                cantidadLetras
            );
        },
        GestionarDevolucion() {
            // Mostrar el detalle de la devolución (motivos de calidad)
            this.mostrarContenedor = "devolucion";
            this.mostrarContenedores = 1;
        },
        ReenviarDevolucionesEnsamble() {
            // Mismo comportamiento que el "Reenviar Devolución" de control_ensamble
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro de gestionar la devolución de esta orden?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, gestionar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = { id_orden: this.orden.id };
                        vue_global.ajax_peticion(
                            "ReenviarDevoluviones",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.orden.estado_ensamble = 2;
                                        this.mostrarContenedor = "tabla";
                                        this.mostrarContenedores = 0;
                                        this.ListarDetallesEnsamble();
                                        vue_base_ordenes_produccion.InicializarComponentes();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    computed: {
        estadoEnsambleComp() {
            return this.estadosActividadClass[
                !this.orden.estado_ensamble
                    ? "pendiente"
                    : this.orden.estado_ensamble == 1
                    ? "en_proceso"
                    : this.orden.estado_ensamble == 3
                    ? "devolucion"
                    : "finalizado"
            ];
        },
    },
    props: ["orden", "operarios", "ordenesSeleccionadas"],
    watch: {
        getOrdenesProduccion: {
            handler() {
                this.ordenesProduccion = this.getOrdenesProduccion(); // Actualiza el array cuando cambien las órdenes
            },
            deep: true,
        },
    },
    mounted() {
        this.$nextTick(() => {
            this.configurarFlatpickr();
        });
        $("#sel_ensamblador" + this.orden.id).select2();
    },

    template: /* vue-html */ `
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_ensamble' + orden.id">
    <div class="accordion-item shadow" :class="estadoEnsambleComp"> 
        <h2 class="accordion-header" :id="'accordionwithicon_ensamble'+ orden.id">
            <button :id="'btn-corte' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_ensamble'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_ensamble'+ orden.id"  @click="cambiarEstadoAcordeon()">
                <i class=" ri-hammer-line"></i>&nbsp;Ensamble
            </button>
        </h2>
        <div :id="'accor_icon_ensamble'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_ensamble'+ orden.id" :data-bs-parent="'#accordionWithicon_ensamble'+ orden.id">
            <div class=" px-0 accordion-body">
                <div v-show="mostrarContenedor ==='tabla'">             
                    <div class=" card-body">
                        <div class="table-responsive ">
                            <table class="table table-centered align-middle table-nowrap">
                                <thead class="text-muted" style="background-color: white !important;">
                                    <tr class="border-bottom mx-3">
                                        <th scope="col">Fecha Inicio</th>
                                        <th scope="col">Ensamblador</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody> 
                                    <tr v-if="listaRegistros && listaRegistros.length" v-for="item in listaRegistros" :key="item.id">
                                        <td>
                                            <span>{{ formatDate(item.fecha_inicio) }}</span>
                                        </td>
                                        <td>
                                            <div class="avatar-group" v-if="item.ensambladores && item.ensambladores.length > 0">
                                                <div class="avatar-group-item shadow">
                                                    <a href="javascript: void(0);">
                                                        <div class="avatar-xs">
                                                            <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.ensambladores.length <= 1">
                                                                {{obtenerLetrasInicialesPalabras(item.ensambladores[0].name, 2)}}
                                                            </span>
                                                            <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.ensambladores.length > 1">
                                                                {{item.ensambladores.length}}
                                                            </span>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="">
                                            <span class="me-3 ">
                                                <i class="ri-eye-line text-success align-items-center" @click="MostrarDetalleEnsamble(item.id, 'listar')"></i>
                                            </span>
                                            <!-- v-if="(orden.estado_ensamble !=2 && finalizado == false) || ordenesSeleccionadas.length == 0" -->
                                            <span  class="me-3">
                                            <i class=" ri-edit-line f-3 text-info" @click="MostrarDetalleEnsamble(item.id,'actualizar')"></i>
                                            </span>
                                            <span v-if="(orden.estado_ensamble !=2 && finalizado == false) || ordenesSeleccionadas.length == 0" >
                                            <i class=" ri-delete-bin-line f-3 text-danger" @click="AnularDetalleEnsamble(item.id)"></i>
                                            </span> 
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div> <!-- end card-body -->
                <div class="m-2" v-show="mostrarContenedor === 'formulario'">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Fecha Inicio</label>
                            <div class="input-group">
                                <input type="text" :id="'sel_fecha_inicio_ensamble'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Inicio" required="" v-model="registro.fechaInicio" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                    <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Fecha Fin</label>
                            <div class="input-group">
                                <input type="text" :id="'sel_fecha_fin_ensamble'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Fin" required="" v-model="registro.fechaFin" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Días</label>
                            <input type="number" :id="'txt_dias_ensamble'+ orden.id" class="form-control" placeholder="Días" required="" disabled v-model="registro.cantidadDias" :disabled='true'>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Ensamblador/es</label>
                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                            <select :id="'sel_ensamblador' + orden.id" 
                                class="select2edit form-control custom-select" 
                                :class="'select2' + orden.id" 
                                name="states[]" 
                                multiple="multiple" 
                                :disabled="inputDisabled">
                                <option value="0">Seleccione...</option>
                                <option v-for="user in operarios" :value="user.id">
                                    {{ user.name }}
                                </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Observaciones</label>
                            <textarea class="form-control" :id="'txt_observaciones_ensamble'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="inputDisabled"></textarea>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div style="text-align: right;">
                            <button v-if="this.botonMostrar == 0 && this.bandera ==0" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cancelar</button>
                            <button v-if="this.botonMostrar == 1 || this.botonMostrar ==2" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cancelar</button>
                            <!--<button v-if="this.botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarDetalleEnsamble()">Actualizar</button>-->
                            <button v-if="this.botonMostrar == 0 && ordenesSeleccionadas.length > 0" class="btn btn-sm btn-success" @click="FinalizarEnsamble(orden.id)">Finalizar Ordenes</button>
                            <!--<button v-if="this.botonMostrar == 0" class="btn btn-sm btn-info" @click="GuardarDetalleEnsamble()">Guardar</button>-->
                        </div>
                    </div>
                </div>
                <div>
            </div>
            <div class="px-2" v-show="mostrarContenedor === 'devolucion'">
                <comp-motivos-devolucion :motivos="formularioCalidad"></comp-motivos-devolucion>
            </div>
            <div v-if="this.orden.estado_ensamble != 2 && this.orden.estado_ensamble != 3 && finalizado == false" style="text-align: right;" class="me-2">

                    <!--<button v-if="this.mostrarContenedores == 0" class="btn btn-sm btn-info" @click="FinalizarEnsamble(orden.id)">Finalizar</button>

                <button v-if="this.mostrarContenedores == 0" class="btn btn-sm btn-success" @click="mostrarFormulario('nuevo')">+ Nuevo</button>-->

            </div>
            <div v-show="orden.estado_ensamble == 3" style="text-align: right;" class="me-2">
                <button v-show="mostrarContenedor !== 'devolucion'" class="btn btn-sm btn-soft-danger" @click="GestionarDevolucion()">
                    <i class="ri-repeat-fill align-middle me-1"></i> Gestionar Devolución
                </button>
                <button v-show="mostrarContenedor === 'devolucion'" class="btn btn-sm btn-success mt-3" @click="ReenviarDevolucionesEnsamble()">Reenviar Devolución</button>
            </div>
        </div>
        </div>
    </div>
</div>
`,
});
