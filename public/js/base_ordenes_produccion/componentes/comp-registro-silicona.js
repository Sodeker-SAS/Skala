Vue.component("comp-registro-silicona", {
    inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
    data: function () {
        return {
            botonMostrar: 0,
            botonActualizar: 0,
            mostrarContenedores: 0,
            inputDisabled: false,
            registroActualizar: "",
            finalizar: "",
            badgets: 0,
            mostrarContenedor: "tabla",
            bandera: 0,
            registro: {
                fechaInicio: "",
                fechaFin: "",
                cantidadDias: 0,
                cantidad: 0,
                tipo: "",
                observaciones: "",
            },
            listaRegistros: [],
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
        FinalizarSilicona(id) {
            this.badgets = 1;
            const registro = { id: id };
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
                            "FinalizarSilicona",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        this.ListarDetallesSilicona();
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });
                                        // this.ListarBaseOrdenesProduccionDetallado();
                                        this.orden.estado_silicona =
                                            respuesta.ordenProduccion.estado_silicona;
                                        this.orden.actividad = 6;
                                        vue_base_ordenes_produccion.InicializarComponentes();
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        mostrarTabla() {
            const fechaInicioPicker = flatpickr(
                "#sel_fecha_inicio_silicona" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            const fechaFinPicker = flatpickr(
                "#sel_fecha_fin_silicona" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaFinPicker.setDate(null); // Limpiar la fecha
            this.mostrarContenedor = "tabla";
            this.mostrarContenedores = 0;
            this.$nextTick(() => {
                this.Vaciar();
            });
        },

        mostrarFormulario(tipo = "mostrar") {
            const fechaInicioPicker = flatpickr(
                "#sel_fecha_inicio_silicona" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            const fechaFinPicker = flatpickr(
                "#sel_fecha_fin_silicona" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaFinPicker.setDate(null); // Limpiar la fecha
            this.mostrarContenedor = "formulario";
            this.mostrarContenedores = 1;
            if (tipo == "nuevo") {
                this.$nextTick(() => {
                    this.Vaciar();
                });
                // this.inputDisabled = false;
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
                this.ListarDetallesSilicona();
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

        ListarDetallesSilicona() {
            const registro = {
                idOrdenProduccion: this.orden.id,
            };
            vue_global.ajax_peticion("ListarDetallesSilicona", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.listaRegistros;
                    this.formularioCalidad = respuesta.formulario_calidad || "";
                    if (
                        this.listaRegistros.length == 0 &&
                        this.orden.actividad == 7 &&
                        this.tipoUser != "auditoriaProduccion" &&
                        this.tipoUser != "direccionCalidad" &&
                        this.tipoUser != "asistenteCalidad"
                    ) {
                        this.bandera = 1;
                        this.mostrarFormulario();
                    }
                    // this.finalizar = respuesta.registroCorte[0].estado;
                    if (this.registro.fechaInicio != "0000-00-00") {
                        const fechaInicioPicker = flatpickr(
                            "#sel_fecha_inicio_silicona" + this.orden.id,
                            vue_global.configurarFlatpickr()
                        );
                        fechaInicioPicker.setDate(
                            this.registro.fechaInicio,
                            true,
                            "Y-m-d"
                        );
                    }
                    if (this.registro.fechaFin != "0000-00-00") {
                        const fechaFinPicker = flatpickr(
                            "#sel_fecha_fin_silicona" + this.orden.id,
                            vue_global.configurarFlatpickr()
                        );
                        fechaFinPicker.setDate(
                            this.registro.fechaFin,
                            true,
                            "Y-m-d"
                        );
                    }
                },
            ]);
        },

        MostrarDetalleSilicona(id, modo = "listar") {
            const registro = { id: id };
            this.registroActualizar = id;
            vue_global.ajax_peticion("MostrarDetalleSilicona", registro, [
                (respuesta) => {
                    this.registro.fechaInicio =
                        respuesta.registroSilicona.fecha_inicio;
                    this.registro.fechaFin =
                        respuesta.registroSilicona.fecha_fin;
                    this.registro.cantidadDias =
                        respuesta.registroSilicona.total_dias;
                    this.registro.cantidad =
                        respuesta.registroSilicona.cantidad;
                    this.registro.tipo = respuesta.registroSilicona.tipo;
                    this.registro.observaciones =
                        respuesta.registroSilicona.observaciones;
                    if (modo == "listar") {
                        this.inputDisabled = true;
                        this.botonMostrar = 1;
                    } else if (modo == "actualizar") {
                        this.inputDisabled = false;
                        this.botonMostrar = 2;
                    }

                    this.mostrarFormulario();
                    // Usar Vue.nextTick para asegurarse de que el DOM se actualice antes de manipularlo
                    this.$nextTick(() => {
                        if (this.registro.fechaInicio != "0000-00-00") {
                            const fechaInicioPicker = flatpickr(
                                "#sel_fecha_inicio_silicona" + this.orden.id,
                                vue_global.configurarFlatpickr()
                            );
                            fechaInicioPicker.setDate(
                                this.registro.fechaInicio,
                                true,
                                "Y-m-d"
                            );
                        }
                        if (this.registro.fechaFin != "0000-00-00") {
                            const fechaFinPicker = flatpickr(
                                "#sel_fecha_fin_silicona" + this.orden.id,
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

        AnularDetalleSilicona(id) {
            const registro = { id: id };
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
                            "AnularDetalleSilicona",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        this.orden.estado_silicona =
                                            respuesta.ordenProduccion.estado_silicona;
                                        this.ListarDetallesSilicona();
                                        Swal.fire({
                                            icon: "success",
                                            title: "Éxito",
                                            text: "Se ha eliminado el registro",
                                            timer: 1500,
                                        });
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
            this.registro.fechaInicio = "";
            this.registro.fechaFin = "";
            this.registro.cantidadDias = "";
            this.registro.cantidad = "";
            this.registro.tipo = "";
            this.registro.observaciones = "";
            this.botonMostrar = 0;

            // Limpiar el campo del select
            this.$nextTick(() => {
                // Limpiar los selectores flatpickr si es necesario
                if (this.registro.fechaInicio) {
                    const fechaInicioPicker = flatpickr(
                        "#sel_fecha_inicio_silicona" + this.orden.id,
                        vue_global.configurarFlatpickr()
                    );
                    fechaInicioPicker.setDate(null); // Limpiar la fecha
                }
                if (this.registro.fechaFin) {
                    const fechaFinPicker = flatpickr(
                        "#sel_fecha_fin_silicona" + this.orden.id,
                        vue_global.configurarFlatpickr()
                    );
                    fechaFinPicker.setDate(null); // Limpiar la fecha
                }
            });
        },

        GuardarDetalleSilicona() {
            this.botonMostrar = 1;
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let cantidad = this.registro.cantidad;
            let tipo = this.registro.tipo;
            let observaciones = this.registro.observaciones;
            let idOrdenProduccion = this.orden.id;

            if (fechaInicio == "" || fechaInicio == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, ingrese fecha inicio",
                });
                return false;
            }

            let registro = {
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                cantidadDias: cantidadDias,
                cantidad: cantidad,
                tipo: tipo,
                observaciones: observaciones,
                idOrdenProduccion: idOrdenProduccion,
            };

            vue_global.ajax_peticion("GuardarDetalleSilicona", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.ListarDetallesSilicona();
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500,
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                        this.bandera = 0;
                        // this.ListarBaseOrdenesProduccionDetallado();
                        this.orden.estado_silicona =
                            respuesta.ordenProduccion.estado_silicona;
                        vue_base_ordenes_produccion.InicializarComponentes();
                    } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });

                        return false;
                    }
                },
            ]);
        },

        ActualizarDetalleSilicona() {
            let id = this.registroActualizar;
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let cantidad = this.registro.cantidad;
            let tipo = this.registro.tipo;
            let observaciones = this.registro.observaciones;

            let registro = {
                id: id,
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                cantidadDias: cantidadDias,
                cantidad: cantidad,
                tipo: tipo,
                observaciones: observaciones,
            };
            vue_global.ajax_peticion("ActualizarDetalleSilicona", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.botonMostrar = 1;
                        this.mostrarFormulario();
                        this.ListarDetallesSilicona();
                        this.$nextTick(() => {
                            if (this.registro.fechaInicio != "0000-00-00") {
                                const fechaInicioPicker = flatpickr(
                                    "#sel_fecha_inicio_silicona" +
                                        this.orden.id,
                                    vue_global.configurarFlatpickr()
                                );
                                fechaInicioPicker.setDate(
                                    this.registro.fechaInicio,
                                    true,
                                    "Y-m-d"
                                );
                            }
                            if (this.registro.fechaFin != "0000-00-00") {
                                const fechaFinPicker = flatpickr(
                                    "#sel_fecha_fin_silicona" + this.orden.id,
                                    vue_global.configurarFlatpickr()
                                );
                                fechaFinPicker.setDate(
                                    this.registro.fechaFin,
                                    true,
                                    "Y-m-d"
                                );
                            }
                        });
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500,
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                    } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        return false;
                    }
                },
            ]);
        },

        CalcularCortesTerminados() {
            let totalCortes = 0;
            this.listaRegistros.forEach((element) => {
                totalCortes += parseInt(element.cantidad_perfiles);
            });
            return totalCortes;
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
        ReenviarDevolucionesSilicona() {
            // Mismo comportamiento que el "Reenviar Devolución" de control_silicona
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
                            "ReenviarDevoluvionesSilicona",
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
                                        this.orden.estado_silicona = 2;
                                        this.mostrarContenedor = "tabla";
                                        this.mostrarContenedores = 0;
                                        this.ListarDetallesSilicona();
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
        estadoSiliconaComp() {
            return this.estadosActividadClass[
                !this.orden.estado_silicona
                    ? "pendiente"
                    : this.orden.estado_silicona == 1
                    ? "en_proceso"
                    : this.orden.estado_silicona == 3
                    ? "devolucion"
                    : "finalizado"
            ];
        },
    },
    props: ["orden", "operarios", "tipoUser"],
    mounted() {
        this.configurarFlatpickr();
    },
    template: /* vue-html */ `
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_silicona' + orden.id">
        <div class="accordion-item shadow" :class="estadoSiliconaComp">
            <h2 class="accordion-header" :id="'accordionwithicon_silicona'+ orden.id">
                <button :id="'btn-silicona' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_silicona'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_silicona'+ orden.id"  @click="cambiarEstadoAcordeon()">
                    <i class=" ri-drop-line"></i>&nbsp;Silicona
                </button>
            </h2>
            <div :id="'accor_icon_silicona'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_silicona'+ orden.id" :data-bs-parent="'#accordionWithicon_silicona'+ orden.id">
                <div class=" px-0 pt-0 accordion-body">
                    <div v-show="mostrarContenedor =='tabla'">
                        <div class=" card-body">
                            <div class="table-responsive ">
                                <table class="table table-centered align-middle table-nowrap">
                                    <thead class="text-muted" style="background-color: white !important;">
                                        <tr class="border-bottom mx-3">
                                            <th scope="col">Fecha Inicio</th>
                                            <th scope="col">Cantidad</th>
                                            <th scope="col">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="listaRegistros.length == 0">
                                            <td colspan="3" class="text-center">
                                                No hay información
                                            </td>
                                        </tr>
                                        <tr v-for="item in listaRegistros" :key="item.id">
                                            <td>
                                                <span>{{ formatDate(item.fecha_inicio) }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 ">
                                                    </div>
                                                    <div class="flex-grow-1 text-center">
                                                        <span>{{ item.cantidad }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="">
                                                <span class="me-3 ">
                                                    <i class="ri-eye-line text-success align-items-center" @click="MostrarDetalleSilicona(item.id, 'listar')"></i>
                                                </span>
                                                <span v-if="orden.estado_silicona != 2 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'" class="me-3">
                                                    <i class=" ri-edit-line f-3 text-info" @click="MostrarDetalleSilicona(item.id,'actualizar')"></i>
                                                </span>
                                                <span v-if="orden.estado_silicona != 2 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'">
                                                    <i class=" ri-delete-bin-line f-3 text-danger" @click="AnularDetalleSilicona(item.id)"></i>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="m-2" v-show="mostrarContenedor == 'formulario'">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Fecha Inicio</label>
                                <div class="input-group">
                                    <input type="text" :id="'sel_fecha_inicio_silicona'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Inicio" required="" v-model="registro.fechaInicio" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Fecha Fin</label>
                                <div class="input-group">
                                    <input type="text" :id="'sel_fecha_fin_silicona'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Fin" required="" v-model="registro.fechaFin" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                    <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Días</label>
                                <input type="number" :id="'txt_dias_silicona'+ orden.id" class="form-control" placeholder="Días" required="" disabled v-model="registro.cantidadDias" :disabled='true'>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="" class="form-label">Cantidad</label>
                                <input type="number" :id="'txt_cantidad_silicona'+ orden.id" class="form-control" placeholder="Cantidad" required="" v-model="registro.cantidad" :disabled="inputDisabled">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="" class="form-label">Tipo</label>
                                <input type="text" :id="'txt_tipo_silicona'+ orden.id" class="form-control" placeholder="Tipo" required="" v-model="registro.tipo" :disabled="inputDisabled">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Observaciones</label>
                                <textarea class="form-control" :id="'txt_observaciones_silicona'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="inputDisabled"></textarea>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div style="text-align: right;">
                                <button v-show="(botonMostrar == 0 && bandera ==0) || (botonMostrar == 1 || botonMostrar ==2)" class="btn btn-sm btn-soft-danger" @click="mostrarTabla()">Cancelar</button>
                                <!-- <button v-show="botonMostrar == 1 || botonMostrar ==2" class="btn btn-sm btn-soft-dark" @click="mostrarTabla">Cerrar</button> -->
                                <button v-show="botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarDetalleSilicona()">Actualizar</button>
                                <button v-show="botonMostrar == 0" class="btn btn-sm btn-info" @click="GuardarDetalleSilicona()">Guardar</button>
                            </div>
                        </div>
                    </div>
                    <div>
                </div>
                <div class="px-2" v-show="mostrarContenedor == 'devolucion'">
                    <comp-motivos-devolucion :motivos="formularioCalidad"></comp-motivos-devolucion>
                </div>
                <div v-show="this.orden.estado_silicona != 2 && this.orden.estado_silicona != 3 && this.orden.actividad == 7 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'" style="text-align: right;" class="me-2">
                    <button v-show="mostrarContenedores == 0" class="btn btn-sm btn-info" @click="FinalizarSilicona(orden.id)">Finalizar</button>
                    <button v-show="mostrarContenedores == 0" class="btn btn-sm btn-success" @click="mostrarFormulario('nuevo')">+ Nuevo</button>
                </div>
                <div v-show="orden.estado_silicona == 3" style="text-align: right;" class="me-2">
                    <button v-show="mostrarContenedor != 'devolucion'" class="btn btn-sm btn-soft-danger" @click="GestionarDevolucion()">
                        <i class="ri-repeat-fill align-middle me-1"></i> Gestionar Devolución
                    </button>
                    <button v-show="mostrarContenedor == 'devolucion'" class="btn btn-sm btn-success mt-3" @click="ReenviarDevolucionesSilicona()">Reenviar Devolución</button>
                </div>
            </div>
        </div>
        </div>
    </div>
`,
});
