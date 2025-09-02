Vue.component("comp-control-vidrio", {
    data: function () {
        return {
            mostrarFormulario: false,
            ordenes_produccion_vidrio: [],
            registroControl: {
                id: "",
                cantidad: "",
                observaciones: "",
            },
            estadosActividadClass: {
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
                anulado: "alert-danger alert-border-left",
            },
            estado: null,
            tipo: "nuevo",
        };
    },
    methods: {
        LimpiarCampos() {
            this.registroControl = {
                id: "",
                cantidad: "",
                observaciones: "",
            };
        },
        Cancelar() {
            this.mostrarFormulario = false;
        },
        Nuevo() {
            this.mostrarFormulario = true;
            this.tipo = "nuevo";
            this.LimpiarCampos();
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        GuardarDetalleControlVidrio() {
            if (
                this.registroControl.cantidad == "" ||
                this.registroControl.cantidad == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Ingrese Cantidad",
                });
                return false;
            }
            if (
                this.registroControl.observaciones == "" ||
                this.registroControl.observaciones == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Ingrese Observaciones",
                });
                return false;
            }
            let pendiente =
                parseInt(this.referencia.cantidad) -
                parseInt(this.referencia.total_vidrio);
            if (parseInt(this.registroControl.cantidad) > pendiente) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "La cantidad ingresada no puede ser mayor a la cantidad pendiente",
                });
                return false;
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
                    text: "¿Está seguro de guardar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let total_vidrio =
                            parseInt(this.referencia.total_vidrio) +
                            parseInt(this.registroControl.cantidad);
                        if (
                            total_vidrio == parseInt(this.referencia.cantidad)
                        ) {
                            this.estado = 2;
                            this.referencia.estado = 2;
                        } else {
                            this.estado = 1;
                            this.referencia.estado = 1;
                        }
                        let registro = {
                            id_consolidado_vidrio: this.referencia.id,
                            cantidad: parseInt(this.registroControl.cantidad),
                            estado: this.estado,
                            fecha_inicio: this.fecha,
                            observaciones: this.registroControl.observaciones,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetalleControlVidrio",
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
                                        this.referencia.total_vidrio +=
                                            parseInt(
                                                this.registroControl.cantidad
                                            );

                                        vue_control_vidrio.ActualizarEstadoOrden(
                                            this.referencia.id_orden_produccion,
                                            respuesta.nuevoEstado
                                        );

                                        vue_control_vidrio.ActualizarDatosOrdenOld(
                                            this.referencia.id_orden_produccion,
                                            this.referencia.id,
                                            this.referencia.total_vidrio
                                        );
                                        vue_control_vidrio.ListarControlVidrio();
                                        this.mostrarFormulario = false;
                                        this.ListarDetallesVidrio();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarDetalleVidrio(id, tipo) {
            this.LimpiarCampos();
            this.tipo = tipo;
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarDetalleVidrio", registro, [
                (respuesta) => {
                    this.registroControl = respuesta.registroControl;
                    this.mostrarFormulario = true;
                },
            ]);
        },
        ListarDetallesVidrio() {
            let registro = {
                id_consolidado_vidrio: this.referencia.id,
            };
            this.ordenes_produccion_vidrio = [];

            vue_global.ajax_peticion("ListarDetallesVidrio", registro, [
                (respuesta) => {
                    this.ordenes_produccion_vidrio =
                        respuesta.ordenes_produccion_vidrio;
                    if (
                        (!Array.isArray(respuesta.ordenes_produccion_vidrio) &&
                            this.referencia.actividad != 0) ||
                        (respuesta.ordenes_produccion_vidrio.length == 0 &&
                            this.referencia.actividad != 0)
                    ) {
                        this.mostrarFormulario = true;
                    }
                },
            ]);
        },
    },
    props: ["referencia", "fecha"], //Todo lo que se envia desde el index
    computed: {
        estadoComp() {
            if (this.referencia.actividad == 0) {
                return this.estadosActividadClass["anulado"];
            }
            return this.estadosActividadClass[
                !this.estado || this.estado == 1 ? "en_proceso" : "finalizado"
            ];
        },
        mostrarCancelar() {
            return (
                Array.isArray(this.ordenes_produccion_vidrio) &&
                this.ordenes_produccion_vidrio.length > 0
            );
        },
    },
    mounted() {
        this.ListarDetallesVidrio();
        this.estado = this.referencia.estado;
    },
    template: /* vue-html */ `
		<div class="accordion custom-accordionwithicon mb-3" :id="'accordionWithicon_parciales' + referencia.id">
			<div class="accordion-referencia shadow" :class="estadoComp">
				<h2 class="accordion-header" :id="'accordionWithicon_parciales'+ referencia.id">
					<button :id="'btn-entrega' + referencia.id" class="accordion-button" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_parciales'+ referencia.id" aria-expanded="true" :aria-controls="'accor_icon_parciales'+ referencia.id">
						<i class="ri-tools-fill"></i>&nbsp; Control Vidrio
					</button>
				</h2>
				<div :id="'accor_icon_parciales'+ referencia.id" class="accordion-collapse collapse show" :aria-labelledby="'accordionWithicon_parciales'+ referencia.id" :data-bs-parent="'#accordionWithicon_parciales'+ referencia.id">
					<div class=" px-0 pt-0 accordion-body">
						<div v-show="mostrarFormulario == false">
							<div class="card-body px-0">
								<div class="row g-0 text-center bg-light">
									<div class="col-4">
										<div class="p-2 border border-dashed border-start-0">
											<h6 class="mb-1"><span class="counter-value" v-text="referencia.cantidad"></span></h6>
											<p class="text-muted mb-0">Cantidad</p>
										</div>
									</div>
									<!--end col-->
									<div class="col-4">
										<div class="p-2 border border-dashed border-start-0">
											<h6 class="mb-1"><span class="counter-value" v-text="referencia.total_vidrio"></span></h6>
											<p class="text-muted mb-0">Gestionado</p>
										</div>
									</div>
									<div class="col-4">
										<div class="p-2 border border-dashed border-start-0">
											<h6 class="mb-1"><span class="counter-value" v-text="referencia.cantidad - referencia.total_vidrio"></span></h6>
											<p class="text-muted mb-0">Pendiente</p>
										</div>
									</div>
								</div>
								<div class="table-responsive">
									<table class="table table-centered align-middle table-nowrap">
										<thead class="text-muted" style="background-color: white !important;">
											<tr class="border-bottom mx-3">
												<th scope="col">Fecha</th>
												<th scope="col" class="text-center">Cantidad</th>
												<th scope="col" class="text-center">Acciones</th>
											</tr>
										</thead>
										<tbody>
											<tr v-for="item in ordenes_produccion_vidrio">
												<td>
													<span v-text="convertirFechaMostrar(item.fecha_inicio)"></span>
												</td>
												<td>
													<div class="d-flex align-items-center">
														<div class="flex-grow-1 text-center">
															<span v-text="item.cantidad"></span>
														</div>
													</div>
												</td>
												<td class="text-center">
													<button class="btn btn-soft-dark btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" title="Ver" @click="MostrarDetalleVidrio(item.id,'ver')"><i class="ri-eye-line fs-13"></i></button>
													<!--<button class="btn btn-warning btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" title="Editar" @click="MostrarDetalleCorte(item.id,'editar')"><i class="ri-pencil-line fs-13"></i></button>-->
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
										<h6 class="mb-1"><span class="counter-value" v-text="referencia.cantidad"></span></h6>
										<p class="text-muted mb-0">Cantidad</p>
									</div>
								</div>
								<!--end col-->
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="referencia.total_vidrio"></span></h6>
										<p class="text-muted mb-0">Gestionado</p>
									</div>
								</div>
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="referencia.cantidad - referencia.total_vidrio"></span></h6>
										<p class="text-muted mb-0">Pendiente</p>
									</div>
								</div>
							</div>
							<div class="m-2">
								<div class="row">
									<div class="col-12 mb-3 mt-2">
										<label class="form-label fw-bold">Cantidad</label>
										<input type="text" v-model="registroControl.cantidad" placeholder="Ingrese Cantidad" class="form-control" :disabled="tipo == 'ver'">
									</div>
								</div>
								<div class="row">
									<div class="col-12 mb-3">
										<label class="form-label fw-bold">Observaciones</label>
										<textarea v-model="registroControl.observaciones" rows="3" placeholder="Ingrese Observaciones" class="form-control" :disabled="tipo == 'ver'"></textarea>
									</div>
								</div>
								<div class="row mt-2">
									<div style="text-align: right;">
										<button class="btn btn-sm btn-danger" @click="Cancelar()" v-if="mostrarCancelar">Cancelar</button>
										<button class="btn btn-sm btn-info" @click="GuardarDetalleControlVidrio()" v-if="tipo == 'nuevo'">Guardar</button>
										<!--<button class="btn btn-sm btn-success" @click="ActualizarDetalleControlCorte()" v-if="tipo == 'editar'">Actualizar</button>-->
									</div>
								</div>
							</div>
						</div>
						<div style="text-align: right;" class="me-2" v-if="mostrarFormulario == false && this.estado != 2 && this.tipoAccion != 'ver' && this.referencia.actividad != 0">
							<button class="btn btn-sm btn-success"  @click="Nuevo()" >+ Nuevo</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	`,
});
