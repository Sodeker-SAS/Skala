Vue.component("comp-registro-despacho", {
    inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
    data: function () {
        return {
            botonMostrar: 0,
            botonActualizar: 0,
            mostrarContenedores: 0,
            inputDisabled: false,
            registroActualizar: "",
            finalizar: "",
            mostrarContenedor: 'tabla',
            bandera: 0,
            registro: {
                fecha: "",
                numeroRemision: "",
                observaciones: "",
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
        FinalizarDespacho(id) {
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
                        vue_global.ajax_peticion("FinalizarDespacho", registro, [
                            (respuesta) => {
                                if (respuesta.Tipo == 'success') {
                                    this.ListarDetallesDespacho();
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500
                                    })
                                    // this.ListarBaseOrdenesProduccionDetallado();
                                    this.orden.estado_despacho = respuesta.ordenProduccion.estado_despacho;
                                    this.orden.actividad = 13;
                                    vue_base_ordenes_produccion.InicializarComponentes();
                                }
                            },
                        ]

                        );

                    }
                });
        },

        mostrarTabla() {
            this.mostrarContenedor = 'tabla';
            this.mostrarContenedores = 0
            this.$nextTick(() => {
                this.Vaciar();
            });
        },

        mostrarFormulario(tipo = 'mostrar') {

            const fechaInicioPicker = flatpickr("#sel_fecha_despacho" + this.orden.id, vue_global.configurarFlatpickr());
            fechaInicioPicker.setDate(null); // Limpiar la fecha

            this.mostrarContenedor = 'formulario';
            this.mostrarContenedores = 1;

            if (tipo === 'nuevo') {
                this.$nextTick(() => {
                    this.Vaciar();
                });
            }
        },

        configurarFlatpickr() {
            $('.flatpickr' + this.orden.id).flatpickr(vue_global.configurarFlatpickr());
        },

        cambiarEstadoAcordeon() {
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                this.ListarDetallesDespacho();
                // ? Cambiar el estado del acordeon, para no permitir traer la información más de una vez
                this.informacionObtenida = true;
            }
        },

        formatDate(dateString) {
            const months = [
                'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sept', 'Oct', 'Nov', 'Dic'
            ];
            const [year, month, day] = dateString.split('-');
            return `${day} ${months[parseInt(month, 10) - 1]} ${year}`;
        },

        ListarDetallesDespacho() {
            const registro = {
                idOrdenProduccion: this.orden.id
            };
            vue_global.ajax_peticion("ListarDetallesDespacho", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.listaRegistros;

                    if (this.listaRegistros.length == 0 && this.tipoUser != 'auditoriaProduccion') {
                        this.bandera = 1
                        this.mostrarFormulario();
                    }
                }
            ]);
        },

        MostrarDetalleDespacho(id, modo = 'listar') {
            const registro = { id: id };
            this.registroActualizar = id;
            vue_global.ajax_peticion("MostrarDetalleDespacho", registro, [
                (respuesta) => {
                    this.registro.fecha = respuesta.registroDespacho.fecha;
                    this.registro.numeroRemision = respuesta.registroDespacho.numero_remision;
                    this.registro.observaciones = respuesta.registroDespacho.observaciones;

                    if (modo === 'listar') {
                        this.inputDisabled = true;
                        this.botonMostrar = 1;
                    } else if (modo === 'actualizar') {
                        console.log("actualizar");
                        this.inputDisabled = false;
                        this.botonMostrar = 2;
                    }

                    this.mostrarFormulario();

                    // Usar Vue.nextTick para asegurarse de que el DOM se actualice antes de manipularlo
                    this.$nextTick(() => {

                        // Verificar si los elementos existen antes de aplicar flatpickr
                        let fecha = document.querySelector("#sel_fecha_despacho" + this.orden.id);

                        if (fecha) {
                            let fechaPickr = flatpickr(fecha, vue_global.configurarFlatpickr());
                            fechaPickr.setDate(this.registro.fecha, true, "Y-m-d");
                        }
                    });
                }
            ]);
        },


        AnularDetalleDespacho(id) {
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
                        vue_global.ajax_peticion("AnularDetalleDespacho", registro, [
                            (respuesta) => {
                                if (respuesta.Tipo == 'success') {
                                    this.orden.estado_despacho = respuesta.ordenProduccion.estado_despacho;
                                    this.ListarDetallesDespacho();
                                    Swal.fire({
                                        icon: "success",
                                        title: "Éxito",
                                        text: "Se ha eliminado el registro",
                                        timer: 1500
                                    });

                                }
                            },
                        ]

                        );

                    }
                });
        },

        Vaciar() {
            this.inputDisabled = false; // Activa el campo
            this.registro.fecha = "";
            this.registro.numeroRemision = "";
            this.registro.observaciones = "";
            this.botonMostrar = 0;
            // Limpiar el campo del select
            this.$nextTick(() => {
                // Limpiar los selectores flatpickr si es necesario
                if (this.registro.fecha) {
                    let fechaPickr = flatpickr("#sel_fecha_despacho" + this.orden.id, vue_global.configurarFlatpickr());
                    fechaPickr.setDate(null); // Limpiar la fecha
                }
            });
        },

        GuardarDetalleDespacho() {
            this.botonMostrar = 1;
            let fecha = this.registro.fecha;
            let numeroRemision = this.registro.numeroRemision;
            let observaciones = this.registro.observaciones
            let idOrdenProduccion = this.orden.id
            if (fecha == "" || fecha == undefined ||
                numeroRemision == "" || numeroRemision == undefined ||
                idOrdenProduccion == "" || idOrdenProduccion == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, ingrese todos los campos",
                });
                return false;
            }
            let registro = {
                fecha: fecha,
                numeroRemision: numeroRemision,
                observaciones: observaciones,
                idOrdenProduccion: idOrdenProduccion
            };
            vue_global.ajax_peticion("GuardarDetalleDespacho", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        this.ListarDetallesDespacho();
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                        this.bandera = 0
                        // this.ListarBaseOrdenesProduccionDetallado();
                        this.orden.actividad = 6;
                        this.orden.estado_despacho = respuesta.ordenProduccion.estado_despacho;
                        vue_base_ordenes_produccion.InicializarComponentes();
                    }
                }
            ]);
        },

        ActualizarDetalleDespacho() {
            let id = this.registroActualizar;
            let fecha = this.registro.fecha;
            let numeroRemision = this.registro.numeroRemision;
            let observaciones = this.registro.observaciones
            let registro = {
                id: id,
                fecha: fecha,
                numeroRemision: numeroRemision,
                observaciones: observaciones,
            };
            vue_global.ajax_peticion("ActualizarDetalleDespacho", registro, [
                (respuesta) => {
                    this.botonMostrar = 1;
                    this.mostrarFormulario();
                    this.ListarDetallesDespacho();
                    this.$nextTick(() => {
                        if (this.registro.fecha != '0000-00-00') {
                            let fechaPickr = flatpickr("#sel_fecha_despacho" + this.orden.id, vue_global.configurarFlatpickr());
                            fechaPickr.setDate(this.registro.fecha, true, "Y-m-d");
                        }
                    });
                    if (respuesta.Tipo == 'success') {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500
                        });
                        this.Vaciar();
                        this.mostrarTabla();
                    }
                }
            ]);
        },

        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(palabra, cantidadLetras);
        }

    },
    computed: {
        estadoDespachoComp() {
            return this.estadosActividadClass[!this.orden.estado_despacho ? 'pendiente' : this.orden.estado_despacho == 1 ? 'en_proceso' : 'finalizado']
        }
    },
    props: [
        "orden",
        "tipoUser"
    ],
    mounted() {
        this.$nextTick(() => {
            this.configurarFlatpickr();
        });
    },

    template: /* vue-html */`
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_despacho' + orden.id">
    <div class="accordion-item shadow" :class="estadoDespachoComp">
        <h2 class="accordion-header" :id="'accordionwithicon_despacho'+ orden.id">
            <button :id="'btn-corte' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_despacho'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_despacho'+ orden.id"  @click="cambiarEstadoAcordeon()">
                <i class="ri-truck-line"></i>&nbsp;Despacho
            </button>
        </h2>
        <div :id="'accor_icon_despacho'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_despacho'+ orden.id" :data-bs-parent="'#accordionWithicon_despacho'+ orden.id">
            <div class=" px-0 accordion-body">
                <div v-show="mostrarContenedor =='tabla'">
                    <div class=" card-body">
                        <div class="table-responsive ">
                            <table class="table table-centered align-middle table-nowrap">
                                <thead class="text-muted" style="background-color: white !important;">
                                    <tr class="border-bottom mx-3">
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Remision</th>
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
                                            <span>{{ formatDate(item.fecha) }}</span>
                                        </td>
                                        <td>
                                            <span>{{item.numero_remision}}</span>
                                        </td>

                                        <td class="">
                                            <span class="me-3 ">
                                                <i class="ri-eye-line text-success align-items-center" @click="MostrarDetalleDespacho(item.id, 'listar')"></i>
                                            </span>
                                            <!-- v-if="orden.estado_despacho !=2" -->
                                            <span class="me-3" v-show="tipoUser != 'auditoriaProduccion'">
                                            <i class=" ri-edit-line f-3 text-info" @click="MostrarDetalleDespacho(item.id,'actualizar')"></i>
                                            </span>
                                            <span v-if="orden.estado_despacho != 2 && tipoUser != 'auditoriaProduccion' " >
                                            <i class=" ri-delete-bin-line f-3 text-danger" @click="AnularDetalleDespacho(item.id)"></i>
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
                            <label for="" class="form-label">Fecha</label>
                            <div class="input-group">
                                <input type="text" :id="'sel_fecha_despacho'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha" required="" v-model="registro.fecha">
                                    <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Número remisión</label>
                            <input type="text" :id="'txt_numero_remision_despacho'+ orden.id" class="form-control" placeholder="Nro remisión" required="" v-model="registro.numeroRemision" :disabled="inputDisabled">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="" class="form-label">Observaciones</label>
                            <textarea class="form-control" :id="'txt_observaciones_despacho'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="inputDisabled"></textarea>
                        </div>
                    </div>

                    <div class="row mt-2">
                        <div style="text-align: right;">
                            <button v-if="this.botonMostrar == 0 && this.bandera ==0" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cancelar</button>
                            <button v-if="this.botonMostrar == 1 || this.botonMostrar ==2" class="btn btn-sm btn-soft-danger" @click="mostrarTabla">Cancelar</button>
                            <button v-if="this.botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarDetalleDespacho()">Actualizar</button>
                            <button v-if="this.botonMostrar == 0" class="btn btn-sm btn-info" @click="GuardarDetalleDespacho()">Guardar</button>
                        </div>
                    </div>
                </div>
                <div>
            </div>
            <div v-if="this.orden.estado_despacho != 2 && tipoUser != 'auditoriaProduccion'" style="text-align: right;" class="me-2">

                    <button v-if="this.mostrarContenedores == 0" class="btn btn-sm btn-info" @click="FinalizarDespacho(orden.id)">Finalizar</button>

                <button v-if="this.mostrarContenedores == 0" class="btn btn-sm btn-success" @click="mostrarFormulario('nuevo')">+ Nuevo</button>

            </div>
        </div>
        </div>
    </div>
</div>
`,
});