Vue.component("comp-registro-pintura", {
    data: function () {
        return {
            mostrarContenedor: "tabla",
            botonMostrar: 0,
            mostrarContenedores: 0,
            bandera: 0,
            inputDisabled: false,
            registroActualizar: "",
            finalizar: "",
            registro: {
                id: "",
                fechaInicio: "",
                fechaFin: "",
                cantidadDias: "",
                cantidad: "",
                observaciones: "",
            },

            registroSaldoBarras: {
                cantidad: "",
            },

            listaRegistros: [],

            estadosActividadClass: {
                pendiente: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },

            informacionObtenida: false,
            estado: 0,
        };
    },
    methods: {
        configurarFlatpickr() {
            // ? Funcion para configurar el componente de fechas con la libreria flatpickr.js
            $(".flatpickr" + this.orden.id).flatpickr(
                vue_global.configurarFlatpickr()
            );
        },

        cambiarEstadoAcordeon() {
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                this.ListarDetallesPintura();
                // ? Cambiar el estado del acordeon, para no permitir traer la información más de una vez
                this.informacionObtenida = true;
            }
        },

        mostrarTabla() {
            // ? Funcion para mostrar la tabla de registros de pintura (detalles)
            this.mostrarContenedor = "tabla";
            this.mostrarContenedores = 0;
            this.$nextTick(() => {
                this.Vaciar();
            });
        },

        mostrarFormulario() {
            // ? Funcion para mostrar el formulario de registro de pintura
            this.mostrarContenedor = "formulario";
            this.mostrarContenedores = 1;
            this.Vaciar();
        },

        calcularCantidadDias() {
            // ? Funcion para calcular la cantidad de días entre la fecha de inicio y la fecha de fin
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

            return this.registro.cantidadDias;
        },

        formatDate(dateString) {
            // ? Funcion para formatear la fecha en formato dd-mm-yyyy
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

        Vaciar() {
            // ? Funcion para limpiar los campos del formulario
            this.registro.fechaInicio = "";
            this.registro.fechaFin = "";
            this.registro.cantidadDias = "";
            this.registro.cantidad = "";
            this.registro.observaciones = "";
            this.botonMostrar = 0;
            this.inputDisabled = false;
            // Limpiar el campo del select
            const fechaInicioPicker = flatpickr(
                "#sel_fecha_inicio_pintura",
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha en la libreria flatpickr
            const fechaFinPicker = flatpickr(
                "#sel_fecha_fin_pintura",
                vue_global.configurarFlatpickr()
            );
            fechaFinPicker.setDate(null); // Limpiar la fecha en la libreria flatpickr
        },

        ListarDetallesPintura() {
            // ? Funcion para listar los detalles de pintura de una orden (radicado)
            const registro = {
                idRadicadoPintura: this.orden.id,
            };

            vue_global.ajax_peticion("ListarDetallesPintura", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.detallesPintura;

                    if (
                        this.listaRegistros.length == 0 &&
                        this.tipoUser != "auditoriaProduccion" &&
                        this.tipoUser != "direccionCalidad" &&
                        this.tipoUser != "asistenteCalidad"
                    ) {
                        this.bandera = 1;
                        this.mostrarFormulario();
                    }
                },
            ]);
        },

        GuardarDetallePintura() {
            // ? Funcion para guardar un registro de pintura
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let cantidad = this.registro.cantidad;
            let observaciones = this.registro.observaciones;

            if (
                fechaInicio == "" ||
                fechaInicio == undefined ||
                fechaFin == "" ||
                fechaFin == undefined ||
                cantidad == "" ||
                cantidad == undefined ||
                cantidad == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, digite todos los campos",
                });
                return false;
            }
            let registro = {
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                cantidadDias: cantidadDias,
                cantidad: cantidad,
                observaciones: observaciones,
                idOrden: this.orden.id,
            };
            vue_global.ajax_peticion("GuardarDetallePintura", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500,
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                        this.ListarDetallesPintura();
                        this.bandera = 0;
                        // Actualizar la cantidad terminada y el saldo de la orden en el listado principal
                        this.orden.cantidad_terminada =
                            respuesta.cantidad_terminada;
                        this.orden.saldo = respuesta.saldo;
                    } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });

                        return false;
                    }
                },
            ]);
        },

        MostrarDetallePintura(id, accion) {
            // ? Funcion para mostrar un registro de pintura en el formulario
            const registro = {
                id: id,
            };

            vue_global.ajax_peticion("MostrarDetallePintura", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.mostrarFormulario();

                        // ? Cambiar el estado del formulario para mostrar los campos en modo de lectura o edición
                        if (accion == "ver") {
                            this.inputDisabled = true;
                            this.botonMostrar = 1;
                        } else if (accion == "editar") {
                            this.inputDisabled = false;
                            this.botonMostrar = 2;
                        }

                        this.registro.id = respuesta.detallePintura.id;
                        this.registro.fechaInicio =
                            respuesta.detallePintura.fecha_inicio;
                        this.registro.fechaFin =
                            respuesta.detallePintura.fecha_fin;
                        this.registro.cantidad =
                            respuesta.detallePintura.cantidad;
                        this.registro.observaciones =
                            respuesta.detallePintura.observaciones;
                        this.registro.cantidadDias =
                            this.calcularCantidadDias();

                        this.$nextTick(() => {
                            if (this.registro.fechaInicio != "0000-00-00") {
                                const fechaInicioPicker = flatpickr(
                                    "#sel_fecha_inicio_pintura",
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
                                    "#sel_fecha_fin_pintura",
                                    vue_global.configurarFlatpickr()
                                );
                                fechaFinPicker.setDate(
                                    this.registro.fechaFin,
                                    true,
                                    "Y-m-d"
                                );
                            }
                        });
                    }
                },
            ]);
        },

        ActualizarDetallePintura() {
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let cantidad = this.registro.cantidad;

            if (
                fechaInicio == "" ||
                fechaInicio == undefined ||
                fechaFin == "" ||
                fechaFin == undefined ||
                cantidad == "" ||
                cantidad == undefined ||
                cantidad == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, digite todos los campos",
                });
                return false;
            }

            let registro = {
                id: this.registro.id,
                fechaInicio: this.registro.fechaInicio,
                fechaFin: this.registro.fechaFin,
                cantidad: this.registro.cantidad,
                observaciones: this.registro.observaciones,
            };

            vue_global.ajax_peticion("ActualizarDetallePintura", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se ha actualizado el registro",
                            timer: 1500,
                        });
                        this.botonMostrar = 1;
                        this.mostrarTabla();
                        this.ListarDetallesPintura();
                        this.Vaciar();
                        // Actualizar la cantidad terminada y el saldo de la orden en el listado principal
                        this.orden.cantidad_terminada =
                            respuesta.cantidad_terminada;
                        this.orden.saldo = respuesta.saldo;
                    } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });

                        return false;
                    }
                },
            ]);
        },

        AnularDetallePintura(id) {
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
                        const registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "AnularDetallePintura",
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
                                        this.ListarDetallesPintura();
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        FinalizarPintura(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que deseas cambiar de actividad?",
                    text: "El sistema tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, cambiar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion("FinalizarPintura", registro, [
                            (respuesta) => {
                                if (respuesta.Tipo == "success") {
                                    Swal.fire({
                                        icon: "success",
                                        title: "Éxito",
                                        text: "Se cambiaron de actividad de manera correcta",
                                        timer: 1500,
                                    });

                                    // this.orden.estado = 2;
                                }
                            },
                        ]);
                    }
                });
        },

        GuardarSaldoInicialBarras() {
            if (
                this.registroSaldoBarras.cantidad == "" ||
                this.registroSaldoBarras.cantidad == undefined ||
                this.registroSaldoBarras.cantidad == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, digite la cantidad de barras",
                });
                return false;
            }

            // alerta preguntando si esta seguro
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea guardar el saldo inicial de barras?",
                    text: "El sistema tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const registro = {
                            idRadicadoPintura: this.orden.id,
                            cantidad: this.registroSaldoBarras.cantidad,
                        };
                        vue_global.ajax_peticion(
                            "GuardarSaldoInicialBarras",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        Swal.fire({
                                            icon: "success",
                                            title: "Éxito",
                                            text: "Se ha guardado el saldo inicial de barras",
                                            timer: 1500,
                                        });
                                        this.orden.cantidad_barras =
                                            respuesta.radicadoPintura.cantidad_barras;
                                        this.orden.saldo =
                                            respuesta.radicadoPintura.saldo;
                                    } else {
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });

                                        return false;
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        CalcularCantidadTerminadas() {
            let suma = 0;
            this.listaRegistros.forEach((item) => {
                suma += parseInt(item.cantidad);
            });

            return suma;
        },
    },
    computed: {},
    props: [
        "orden", //En este caso la orden corresponde al registro de la tabla radicaciones_pintura
        "tipoUser",
    ],
    mounted() {
        this.configurarFlatpickr();
    },
    template: /* vue-html */ `
        <div>
            <div class="mb-3" v-show="!orden.cantidad_barras && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'">
                <label for="basiInput" class="form-label">Saldo inicial barras</label>
                <div class="input-group">
                    <input type="number" class="form-control" v-model="registroSaldoBarras.cantidad">
                    <button class="btn btn-soft-success" type="button" @click="GuardarSaldoInicialBarras()"><i class="ri  ri-check-line"></i></button>
                </div>
            </div>
            <div class="accordion custom-accordionwithicon" id="accordionWithicon_pintura" v-show="orden.cantidad_barras">
                <div class="accordion-item shadow">
                    <h2 class="accordion-header" id="accordionwithicon_pintura">
                        <button id="btn-pintura" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#accor_icon_pintura" aria-expanded="false" aria-controls="accor_icon_pintura" @click="cambiarEstadoAcordeon()">
                            <i class="bx bxs-color-fill"></i>&nbsp;Pintura
                        </button>
                    </h2>
                    <div id="accor_icon_pintura" class="accordion-collapse collapse" aria-labelledby="accordionwithicon_pintura" data-bs-parent="#accordionWithicon_pintura">
                        <div class="accordion-body py-0 px-0">
                            <div v-show="mostrarContenedor =='tabla'">
                                <div class=" card-body">
                                    <div class="row g-0 text-center bg-light">
                                        <div class="col-6">
                                            <div class="p-2 border border-dashed border-start-0">
                                                <h6 class="mb-1"><span class="counter-value" v-text="orden.cantidad_barras"></span></h6>
                                                <p class="text-muted mb-0">Cant. Barras</p>
                                            </div>
                                        </div>
                                        <!--end col-->
                                        <div class="col-6">
                                            <div class="p-2 border border-dashed border-start-0">
                                                <h6 class="mb-1"><span class="counter-value" v-text="CalcularCantidadTerminadas()"></span></h6>
                                                <p class="text-muted mb-0">Terminados</p>
                                            </div>
                                        </div>
                                    </div>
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
                                                <tr v-if="listaRegistros.length === 0">
                                                    <td colspan="3" class="text-center">
                                                        No hay información
                                                    </td>
                                                </tr>
                                                <tr v-for="item in listaRegistros" :key="item.id">
                                                    <td>
                                                        <span>{{ formatDate(item.fecha_fin) }}</span>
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
                                                    <td class="d-flex align-items-center">
                                                        <span class="me-3 ">
                                                            <i class="ri-eye-line text-success align-items-center" @click="MostrarDetallePintura(item.id, 'ver')"></i>
                                                        </span>
                                                        <span v-if="orden.estado == 1 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'" class="me-3">
                                                            <i class=" ri-edit-line f-3 text-info" @click="MostrarDetallePintura(item.id,'editar')"></i>
                                                        </span>
                                                        <span v-if="orden.estado == 1 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'">
                                                            <i class=" ri-delete-bin-line f-3 text-danger" @click="AnularDetallePintura(item.id)"></i>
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
                                            <input type="text" id="sel_fecha_inicio_pintura" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Inicio" required="" readonly="readonly" v-model="registro.fechaInicio" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                            <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="" class="form-label">Fecha Fin</label>
                                        <div class="input-group">
                                            <input type="text" id="sel_fecha_fin_pintura" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Fin" required="" readonly="readonly" v-model="registro.fechaFin" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                            <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label for="" class="form-label">Días</label>
                                        <input type="number" :id="'txt_dias_pintura'+ orden.id" class="form-control" placeholder="Días" required="" disabled v-model="registro.cantidadDias" :disabled='true'>
                                    </div>
                                    <div class="col-12 col-lg-6 mb-3">
                                        <label for="" class="form-label">Cantidad</label>
                                        <input type="number" id="txt_cantidad_pintura" class="form-control" placeholder="Ingrese Cantidad" required="" v-model="registro.cantidad" :disabled="inputDisabled">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="" class="form-label">Observaciones</label>
                                        <textarea class="form-control" id="txt_observaciones_pintura" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="inputDisabled"></textarea>
                                    </div>
                                </div>

                                <div class="row mt-2">
                                    <div style="text-align: right;">
                                        <button v-show="botonMostrar == 0 && bandera ==0" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cancelar</button>
                                        <button v-show="botonMostrar == 1 || botonMostrar ==2" class="btn btn-sm btn-soft-dark" @click="mostrarTabla">Cerrar</button>
                                        <button v-show="botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarDetallePintura()">Actualizar</button>
                                        <button v-show="botonMostrar == 0" class="btn btn-sm btn-info" @click="GuardarDetallePintura()">Guardar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-show="finalizar != 2 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'" style="text-align: right;" class="me-2 p-3">
                            <button v-show="orden.estado == 1 && mostrarContenedor=='tabla'" class="btn btn-sm btn-info" @click="FinalizarPintura(orden.id)">Cambiar Actividad</button>
                            <button v-show="orden.estado == 1 && mostrarContenedor=='tabla'" class="btn btn-sm btn-success" @click="mostrarFormulario">+ Nuevo</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
`,
});
