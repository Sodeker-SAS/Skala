Vue.component("comp-entrega-perfiles", {
    data: function () {
        return {
            cantidadRecibida: 0,
            mostrarFormulario: false,
            fecha: new Date().toLocaleDateString(),
            controlesPinturasLinesFirmas: [],
            estadosActividadClass: {
                creado: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },
            estado: null,
            registroControl: {
                cantidad_recibida: "",
                observacion: "",
            },
            iconAcordion: "bx bxs-color-fill",
        };
    },
    methods: {
        Listar() {
            let registro = {
                id_control_pintura_line: this.detalle.id,
                id_proceso: this.idProceso,
            };
            vue_global.ajax_peticion(
                "ListarControlesPinturasLinesFirmas",
                registro,
                [
                    (respuesta) => {
                        this.controlesPinturasLinesFirmas =
                            respuesta.controles_pinturas_lines_firmas;
                        if (this.controlesPinturasLinesFirmas.length == 0) {
                            this.mostrarFormulario = true;
                        } else {
                            this.mostrarFormulario = false;
                        }
                    },
                ]
            );
        },

        GuardarEntregaPerfil() {
            let cantidad_recibida = this.registroControl.cantidad_recibida;
            let cantidad_pendiente = this.CalcularCantidadFaltante();
            let observacion = this.registroControl.observacion;
            if (cantidad_recibida == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, Ingrese Cantidad Recibir",
                });
                return false;
            }
            if (cantidad_recibida > cantidad_pendiente) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "La cantidad a recibir no puede ser mayor a la cantidad pendiente",
                });
                return false;
            }
            if (cantidad_recibida < cantidad_pendiente) {
                if (observacion == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Por favor, Ingrese Observación",
                    });
                    return false;
                }
            }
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
                    text: "¿Está seguro que desea guardar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_control_pintura_line: this.detalle.id,
                            cantidad_recibida: cantidad_recibida,
                            observacion: observacion,
                            id_proceso: this.idProceso,
                        };
                        vue_global.ajax_peticion(
                            "GuardarEntregaPerfil",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
                                        vue_control_pintura.ListarControlPinturaAgrupado();
                                        // El estado lo define el servidor a partir de las firmas.
                                        vue_control_pintura.ActualizarDatosDetalle(
                                            respuesta.estados
                                        );
                                        this.SincronizarEstado();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        convertirFecha(fechaISO) {
            if (!fechaISO) {
                return "";
            }
            // Definir los nombres abreviados de los meses en español
            const meses = [
                "ENE",
                "FEB",
                "MAR",
                "ABR",
                "MAY",
                "JUN",
                "JUL",
                "AGO",
                "SEP",
                "OCT",
                "NOV",
                "DIC",
            ];

            // Dividir la fecha en partes (año, mes, día)
            const [anio, mes, dia] = fechaISO.split("-");

            // Convertir el mes al formato deseado
            const mesAbreviado = meses[parseInt(mes, 10) - 1];

            // Retornar la fecha en el formato "DD MMM YYYY"
            return `${parseInt(dia, 10)} ${mesAbreviado} ${anio}`;
        },
        Nuevo() {
            this.mostrarFormulario = true;
            this.registroControl.cantidad_recibida = "";
            this.registroControl.observacion = "";
        },
        CalcularPerfilesRecibidos() {
            let totalRecibidas = 0;
            this.controlesPinturasLinesFirmas.forEach((element) => {
                totalRecibidas += parseFloat(element.cantidad_recibida) || 0;
            });
            return totalRecibidas;
        },
        CalcularCantidadBase() {
            // Cascada del flujo: cada proceso solo puede recibir lo que le entrego el anterior.
            let base = 0;
            if (this.idProceso == 1) {
                base = this.detalle.cantidad_alistada;
            } else if (this.idProceso == 2) {
                base = this.detalle.total_recibe_pintura;
            } else {
                base = this.detalle.total_entregado_pintura;
            }
            return parseFloat(base) || 0;
        },
        CalcularCantidadFaltante() {
            return (
                this.CalcularCantidadBase() - this.CalcularPerfilesRecibidos()
            );
        },
        SincronizarEstado() {
            if (this.idProceso == 1) {
                this.estado = this.detalle.estado_recibe_pintura;
            } else if (this.idProceso == 2) {
                this.estado = this.detalle.estado_pintura;
            } else {
                this.estado = this.detalle.estado_almacen;
            }
        },
        Cancelar() {
            this.mostrarFormulario = false;
            this.registroControl.cantidad_recibida = "";
            this.registroControl.observacion = "";
        },
    },
    computed: {
        estadoComp() {
            return this.estadosActividadClass[
                !this.estado
                    ? "creado"
                    : this.estado == 1
                    ? "en_proceso"
                    : "finalizado"
            ];
        },
    },
    props: ["nombreAcordion", "idProceso", "detalle"], //Todo lo que se envia desde el index
    mounted() {
        this.Listar();
        this.SincronizarEstado();
        this.iconAcordion =
            this.idProceso == 3 ? "bx bx-package" : "bx bxs-color-fill";
    },
    template: /* vue-html */ `
    <!---->
    <div class="accordion custom-accordionwithicon mb-3" :id="'accordionWithicon_entrega' + this.idProceso">
        <div class="accordion-item shadow" :class="estadoComp">
            <h2 class="accordion-header" :id="'accordionWithicon_entrega'+ this.idProceso">
                <button :id="'btn-entrega' + this.idProceso" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_entrega'+ this.idProceso" aria-expanded="true" :aria-controls="'accor_icon_entrega'+ this.idProceso">
                    <i :class="iconAcordion"></i>&nbsp; {{this.nombreAcordion}}
                </button>
            </h2>
            <div :id="'accor_icon_entrega'+ this.idProceso" class="accordion-collapse collapse show" :aria-labelledby="'accordionWithicon_entrega'+ this.idProceso" :data-bs-parent="'#accordionWithicon_entrega'+ this.idProceso">
                <div class=" px-0 pt-0 accordion-body">
                    <div v-show="mostrarFormulario == false">
                        <div class="card-body px-0">
                            <div class="row g-0 text-center bg-light">
                                <div class="col-4">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value" v-text="this.idProceso == 1 ? detalle.cantidad_alistada : this.idProceso == 2 ? detalle.total_recibe_pintura : detalle.total_entregado_pintura"></span></h6>
                                        <p class="text-muted mb-0">Enviadas</p>
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-4">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value" v-text="CalcularPerfilesRecibidos()"></span></h6>
                                        <p class="text-muted mb-0">Recibidas</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value" v-text="CalcularCantidadFaltante()"></span></h6>
                                        <p class="text-muted mb-0">Pendiente</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Tabla -->
                            <div class="table-responsive">
                                <table class="table table-centered align-middle table-nowrap">
                                    <thead class="text-muted" style="background-color: white !important;">
                                        <tr class="border-bottom mx-3">
                                            <th scope="col">Fecha</th>
                                            <th scope="col" class="text-center">Cantidad</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="item in controlesPinturasLinesFirmas">
                                            <td>
                                                <span v-text="convertirFecha(item.fecha)"></span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0"></div>
                                                    <div class="flex-grow-1 text-center">
                                                        <span v-text="item.cantidad_recibida"></span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div v-show="mostrarFormulario == true" class="m-2">
                        <div class="row g-0 text-center bg-light">
                            <div class="col-4">
                                <div class="p-2 border border-dashed border-start-0">
                                    <h6 class="mb-1"><span class="counter-value" v-text="this.idProceso == 1 ? detalle.cantidad_alistada : this.idProceso == 2 ? detalle.total_recibe_pintura : detalle.total_entregado_pintura"></span></h6>
                                    <p class="text-muted mb-0">Enviadas</p>
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-4">
                                <div class="p-2 border border-dashed border-start-0">
                                    <h6 class="mb-1"><span class="counter-value" v-text="CalcularPerfilesRecibidos()"></span></h6>
                                    <p class="text-muted mb-0">Recibidas</p>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 border border-dashed border-start-0">
                                    <h6 class="mb-1"><span class="counter-value" v-text="CalcularCantidadFaltante()"></span></h6>
                                    <p class="text-muted mb-0">Pendiente</p>
                                </div>
                            </div>
                        </div>
                        <div class="m-2">
                            <div class="row">
                                <div class="col-12 mb-3 mt-2">
                                    <label class="form-label fw-bold">Cantidad Recibir</label>
                                    <input type="text" v-model="registroControl.cantidad_recibida" placeholder="Cantidad Recibir" class="form-control">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Observación</label>
                                    <textarea v-model="registroControl.observacion" rows="3" placeholder="Ingrese Observación" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div style="text-align: right;">
                                    <button class="btn btn-sm btn-danger" @click="Cancelar()">Cancelar</button>
                                    <button class="btn btn-sm btn-info" @click="GuardarEntregaPerfil()">Guardar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div style="text-align: right;" class="me-2" v-if="mostrarFormulario == false && CalcularCantidadFaltante() > 0">
                        <button class="btn btn-sm btn-success" v-if="this.idProceso == 1 ? detalle.estado_recibe_pintura != 2 : this.idProceso == 2 ? detalle.estado_pintura != 2 :  detalle.estado_almacen != 2" @click="Nuevo()">+ Nuevo</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    `,
});
