Vue.component("comp-registro-troquelado", {
    inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
    data: function () {
        return {
            botonMostrar: 0,
            botonActualizar: 0,
            mostrarContenedores: 0,
            inputDisabled: false,
            registroActualizar: "",
            finalizar: "",
            mostrarContenedor: "tabla",
            bandera: 0,
            registro: {
                fechaInicio: "",
                fechaFin: "",
                cantidadDias: 0,
                totalPiezas: "",
                idsTroqueladores: [],
                observaciones: "",
            },
            listaRegistros: [],
            // Ciclo productivo vigente de la orden. Si retrocedió a troquelado, los
            // registros de las vueltas anteriores quedan solo como consulta.
            cicloActual: 1,
            estadosActividadClass: {
                pendiente: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
                devolucion: "alert-danger alert-border-left",
            },

            informacionObtenida: false,
            formularioCalidad: "",
        };
    },
    methods: {
        FinalizarTroquelado(id) {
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
                    confirmButtonText: "Sí, finalizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "FinalizarTroquelado",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        this.ListarDetallesTroquelado();
                                        Swal.fire({
                                            icon: respuesta.Tipo,
                                            title: respuesta.Titulo,
                                            text: respuesta.Respuesta,
                                            timer: 1500,
                                        });
                                        // this.ListarBaseOrdenesProduccionDetallado();
                                        this.orden.estado_troquelado =
                                            respuesta.ordenProduccion.estado_troquelado;
                                        if (
                                            this.orden.actividad == 3 ||
                                            this.orden.actividad == 2 ||
                                            this.orden.actividad == 1
                                        ) {
                                            this.orden.actividad = 4;
                                        }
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
                "#sel_fecha_inicio_troquelado" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            const fechaFinPicker = flatpickr(
                "#sel_fecha_fin_troquelado" + this.orden.id,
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
                "#sel_fecha_inicio_troquelado" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            const fechaFinPicker = flatpickr(
                "#sel_fecha_fin_troquelado" + this.orden.id,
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
            $("#sel_troquelador" + this.orden.id).select2();
        },

        cambiarEstadoAcordeon() {
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                this.ListarDetallesTroquelado();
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

        ListarDetallesTroquelado() {
            const registro = {
                idOrdenProduccion: this.orden.id,
            };
            vue_global.ajax_peticion("ListarDetallesTroquelado", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.listaRegistros;
                    this.cicloActual = respuesta.cicloActual || 1;
                    this.formularioCalidad = respuesta.formulario_calidad || "";
                    console.log(this.registro);
                    if (
                        this.listaRegistros.length == 0 &&
                        this.tipoUser != "auditoriaProduccion" &&
                        this.tipoUser != "direccionCalidad" &&
                        this.tipoUser != "asistenteCalidad"
                    ) {
                        this.bandera = 1;
                        this.mostrarFormulario();
                    }
                    this.finalizar = respuesta.registroTroquelado[0].estado;
                    console.log(this.finalizar);
                    if (this.registro.fechaInicio != "0000-00-00") {
                        const fechaInicioPicker = flatpickr(
                            "#sel_fecha_inicio_troquelado" + this.orden.id,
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
                            "#sel_fecha_fin_troquelado" + this.orden.id,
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
        MostrarDetalleTroquelado(id, modo = "listar") {
            const registro = { id: id };
            this.registroActualizar = id;
            vue_global.ajax_peticion("MostrarDetalleTroquelado", registro, [
                (respuesta) => {
                    console.log(respuesta);
                    this.registro.fechaInicio =
                        respuesta.registroTroquelado.fecha_inicio;
                    this.registro.fechaFin =
                        respuesta.registroTroquelado.fecha_fin;
                    this.registro.cantidadDias =
                        respuesta.registroTroquelado.total_dias;
                    this.registro.totalPiezas =
                        respuesta.registroTroquelado.total_piezas;
                    // this.registro.idsTroqueladores =
                    //     respuesta.registroTroquelado.ids_troqueladores.split(
                    //         ","
                    //     );
                    this.registro.idsTroqueladores = respuesta
                        .registroTroquelado.ids_troqueladores
                        ? respuesta.registroTroquelado.ids_troqueladores.split(
                              ","
                          )
                        : [];

                    this.registro.observaciones =
                        respuesta.registroTroquelado.observaciones;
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
                        $("#sel_troquelador" + this.orden.id)
                            .val(this.registro.idsTroqueladores)
                            .trigger("change");
                        if (this.registro.fechaInicio != "0000-00-00") {
                            const fechaInicioPicker = flatpickr(
                                "#sel_fecha_inicio_troquelado" + this.orden.id,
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
                                "#sel_fecha_fin_troquelado" + this.orden.id,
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
        AnularDetalleTroquelado(id) {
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
                            "AnularDetalleTroquelado",
                            registro,
                            [
                                (respuesta) => {
                                    if (respuesta.Tipo == "success") {
                                        this.orden.estado_troquelado =
                                            respuesta.ordenProduccion.estado_troquelado;
                                        this.ListarDetallesTroquelado();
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
            this.registro.cantidadDias = "";
            this.registro.fechaInicio = "";
            this.registro.totalPiezas = "";
            this.registro.fechaFin = "";
            this.registro.observaciones = "";
            this.botonMostrar = 0;
            // Limpiar el campo del select
            this.$nextTick(() => {
                // Limpiar los selectores flatpickr si es necesario
                if (this.registro.fechaInicio) {
                    const fechaInicioPicker = flatpickr(
                        "#sel_fecha_inicio_troquelado" + this.orden.id,
                        vue_global.configurarFlatpickr()
                    );
                    fechaInicioPicker.setDate(null); // Limpiar la fecha
                }
                if (this.registro.fechaFin) {
                    const fechaFinPicker = flatpickr(
                        "#sel_fecha_fin_troquelado" + this.orden.id,
                        vue_global.configurarFlatpickr()
                    );
                    fechaFinPicker.setDate(null); // Limpiar la fecha
                }

                // Limpiar el select
                const selectElement = this.$el.querySelector(
                    `#sel_troquelador${this.orden.id}`
                );
                if (selectElement) {
                    selectElement.value = ""; // Limpia la selección
                    $(selectElement).trigger("change"); // Notifica a select2 que el valor ha cambiado
                }
            });
        },
        GuardarDetalleTroquelado() {
            this.botonMostrar = 1;
            let idsTroqueladores = $(
                "#sel_troquelador" + this.orden.id
            ).select2("val");
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let observaciones = this.registro.observaciones;
            let totalPiezas = this.registro.totalPiezas;
            let idOrdenProduccion = this.orden.id;
            let registro = {
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                cantidadDias: cantidadDias,
                observaciones: observaciones,
                totalPiezas: totalPiezas,
                idOrdenProduccion: idOrdenProduccion,
                idsTroqueladores: idsTroqueladores,
            };
            vue_global.ajax_peticion("GuardarDetalleTroquelado", registro, [
                (respuesta) => {
                    this.ListarDetallesTroquelado();
                    if (respuesta.Tipo == "success") {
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
                        this.orden.estado_troquelado =
                            respuesta.ordenProduccion.estado_troquelado;
                        if (
                            this.orden.actividad == 2 ||
                            this.orden.actividad == 1
                        ) {
                            this.orden.actividad = 3;
                        }
                        vue_base_ordenes_produccion.InicializarComponentes();
                    }
                },
            ]);
        },
        ActualizarDetalleTroquelado() {
            let idsTroqueladores = $(
                "#sel_troquelador" + this.orden.id
            ).select2("val");
            let id = this.registroActualizar;
            let fechaInicio = this.registro.fechaInicio;
            let fechaFin = this.registro.fechaFin;
            let cantidadDias = this.registro.cantidadDias;
            let totalPiezas = this.registro.totalPiezas;
            let observaciones = this.registro.observaciones;
            let registro = {
                id: id,
                fechaInicio: fechaInicio,
                fechaFin: fechaFin,
                cantidadDias: cantidadDias,
                totalPiezas: totalPiezas,
                observaciones: observaciones,
                idsTroqueladores: idsTroqueladores,
            };
            vue_global.ajax_peticion("ActualizarDetalleTroquelado", registro, [
                (respuesta) => {
                    this.botonMostrar = 1;
                    this.mostrarFormulario();
                    this.ListarDetallesTroquelado();
                    this.$nextTick(() => {
                        if (this.registro.fechaInicio != "0000-00-00") {
                            const fechaInicioPicker = flatpickr(
                                "#sel_fecha_inicio_troquelado" + this.orden.id,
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
                                "#sel_fecha_fin_troquelado" + this.orden.id,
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
                    }
                },
            ]);
            this.botonMostrar = 1;
            this.mostrarFormulario();
        },

        // Un registro de una vuelta anterior queda solo como consulta: la orden
        // retrocedió y lo de ese ciclo ya no corresponde al trabajo actual
        esRegistroDeCicloAnterior(item) {
            return Number(item.ciclo || 1) < Number(this.cicloActual || 1);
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
        ReenviarDevolucionesTroquelado() {
            // Mismo comportamiento que el "Reenviar Devolución" de control_troquelado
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
                            "ReenviarDevolucionesTroquelado",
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
                                        this.orden.estado_troquelado = 2;
                                        this.mostrarContenedor = "tabla";
                                        this.mostrarContenedores = 0;
                                        this.ListarDetallesTroquelado();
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
        estadoTroqueladoComp() {
            return this.estadosActividadClass[
                !this.orden.estado_troquelado
                    ? "pendiente"
                    : this.orden.estado_troquelado == 1
                    ? "en_proceso"
                    : this.orden.estado_troquelado == 3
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
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_troquelado' + orden.id">
    <div class="accordion-item shadow" :class="estadoTroqueladoComp">
        <h2 class="accordion-header" :id="'accordionwithicon_troquelado'+ orden.id">
            <button :id="'btn-troquelado' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_troquelado'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_troquelado'+ orden.id"  @click="cambiarEstadoAcordeon()">
                <i class="ri-tools-fill"></i>&nbsp;Troquelado
            </button>
        </h2>
        <div :id="'accor_icon_troquelado'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_troquelado'+ orden.id" :data-bs-parent="'#accordionWithicon_troquelado'+ orden.id">
            <div class=" px-0 accordion-body">
                <div v-show="mostrarContenedor =='tabla'">
                    <div class=" card-body">
                        <div class="table-responsive ">
                            <table class="table table-centered align-middle table-nowrap">
                                <thead class="text-muted" style="background-color: white !important;">
                                    <tr class="border-bottom mx-3">
                                        <th scope="col">Fecha Inicio</th>
                                        <th scope="col">Cantidad</th>
                                        <th scope="col"></th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-if="listaRegistros.length == 0">
                                        <td colspan="4" class="text-center">
                                            No hay información
                                        </td>
                                    </tr>
                                    <tr v-for="item in listaRegistros" :key="item.id"
                                        :class="{ 'text-muted bg-light': esRegistroDeCicloAnterior(item) }">
                                        <td>
                                            <span>{{ formatDate(item.fecha_inicio) }}</span>
                                            <span class="badge bg-soft-secondary text-muted ms-1"
                                                v-if="esRegistroDeCicloAnterior(item)"
                                                :title="'Registro del ciclo ' + item.ciclo + ', antes del retroceso'">Ciclo {{ item.ciclo }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0 ">
                                                </div>
                                                <div class="flex-grow-1 text-center">
                                                    <span>{{ item.total_piezas }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="avatar-group" v-if="item.troqueladores.length > 0">
                                                <div class="avatar-group-item shadow">
                                                    <a href="javascript: void(0);">
                                                        <div class="avatar-xs">
                                                            <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.troqueladores.length <= 1">
                                                                {{obtenerLetrasInicialesPalabras(item.troqueladores[0].name, 2)}}
                                                            </span>
                                                            <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.troqueladores.length > 1">
                                                                {{item.troqueladores.length}}
                                                            </span>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="">
                                            <span class="me-3 ">
                                                <i class="ri-eye-line text-success align-items-center" @click="MostrarDetalleTroquelado(item.id, 'listar')"></i>
                                            </span>
                                            <!-- Los registros de ciclos anteriores solo se consultan -->
                                            <span  class="me-3" v-show="!esRegistroDeCicloAnterior(item) && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')">
                                                <i class=" ri-edit-line f-3 text-info" @click="MostrarDetalleTroquelado(item.id,'actualizar')"></i>
                                            </span>
                                            <span v-if="!esRegistroDeCicloAnterior(item) && orden.estado_troquelado != 2 && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')" >
                                                <i class=" ri-delete-bin-line f-3 text-danger" @click="AnularDetalleTroquelado(item.id)"></i>
                                            </span>
                                        </td>
                                    </tr><!-- end tr -->
                                </tbody> <!-- end tbody -->
                            </table> <!-- end table -->
                        </div>
                    </div>
                </div> <!-- end card-body -->
                <div class="m-2" v-show="mostrarContenedor == 'formulario'">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Fecha Inicio</label>
                            <div class="input-group">
                                <input type="text" :id="'sel_fecha_inicio_troquelado'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Inicio" required="" v-model="registro.fechaInicio" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                    <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Fecha Fin</label>
                            <div class="input-group">
                                <input type="text" :id="'sel_fecha_fin_troquelado'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha Fin" required="" v-model="registro.fechaFin" @change="calcularCantidadDias()" :disabled="inputDisabled">
                                <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 col-lg-6 mb-3">
                            <label for="" class="form-label">Días</label>
                            <input type="number" :id="'txt_dias_troquelado'+ orden.id" class="form-control" placeholder="Días" required="" disabled v-model="registro.cantidadDias" :disabled='true'>
                        </div>
                        <div class="col-12 col-lg-6 mb-3">
                        <label for="" class="form-label">Total Piezas</label>
                        <input type="number" :id="'txt_total_piezas_troquelado'+ orden.id" class="form-control" placeholder="Total Piezas" required="" v-model="registro.totalPiezas" :disabled="inputDisabled">
                    </div>
                    </div>

                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Encargado/s</label>
                            <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                <select :id="'sel_troquelador' + orden.id" class="select2edit form-control custom-select  " :class="'select2' + orden.id"  name="states[]" multiple="multiple" :disabled="inputDisabled">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="user in operarios" :value="user.id">{{ user.name }}</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Observaciones</label>
                            <textarea class="form-control" :id="'txt_observaciones_troquelado'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="inputDisabled"></textarea>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div style="text-align: right;">
                            <button v-if="(this.botonMostrar == 0 && this.bandera ==0) || (this.botonMostrar == 1 || this.botonMostrar ==2)" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cancelar</button>
                            <!--<button v-if="this.botonMostrar == 1 || this.botonMostrar ==2" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cerrar</button>-->
                            <button v-if="this.botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarDetalleTroquelado()">Actualizar</button>
                            <button v-if="this.botonMostrar == 0" class="btn btn-sm btn-info" @click="GuardarDetalleTroquelado()">Guardar</button>
                        </div>
                    </div>
                </div>
                <div>
            </div>
            <div class="px-2" v-show="mostrarContenedor == 'devolucion'">
                <comp-motivos-devolucion :motivos="formularioCalidad"></comp-motivos-devolucion>
            </div>
            <div v-if="this.orden.estado_troquelado != 2 && this.orden.estado_troquelado != 3 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'" style="text-align: right;" class="me-2">

                <button v-if="this.mostrarContenedores == 0 && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')" class="btn btn-sm btn-info" @click="FinalizarTroquelado(orden.id)">Finalizar</button>
                <button v-if="this.mostrarContenedores == 0" class="btn btn-sm btn-success" @click="mostrarFormulario('nuevo')">+ Nuevo</button>

            </div>
            <div v-show="orden.estado_troquelado == 3" style="text-align: right;" class="me-2">
                <button v-show="mostrarContenedor != 'devolucion'" class="btn btn-sm btn-soft-danger" @click="GestionarDevolucion()">
                    <i class="ri-repeat-fill align-middle me-1"></i> Gestionar Devolución
                </button>
                <button v-show="mostrarContenedor == 'devolucion'" class="btn btn-sm btn-success mt-3" @click="ReenviarDevolucionesTroquelado()">Reenviar Devolución</button>
            </div>
        </div>
        </div>
    </div>
</div>
`,
});
