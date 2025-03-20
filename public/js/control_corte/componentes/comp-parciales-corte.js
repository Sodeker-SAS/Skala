Vue.component("comp-parciales-corte", {
    data: function () {
        return {
            mostrarFormulario: false,
            control_corte_lines_oks: [],
            registroControl: {
                cantidad: "",
                observaciones: "",
            },
            estadosActividadClass: {
                creado: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },
            estado: null,
        };
    },
    methods: {
        Listar() {
            let registro = {
                id_control_control_line: this.item.id,
                proceso: this.proceso,
            };
            vue_global.ajax_peticion("ListarControlCorteLinesOks", registro, [
                (respuesta) => {
                    this.control_corte_lines_oks =
                        respuesta.control_corte_lines_oks;
                    if (this.control_corte_lines_oks.length == 0) {
                        this.mostrarFormulario = true;
                    } else {
                        this.mostrarFormulario = false;
                    }
                },
            ]);
        },
        Nuevo() {
            this.mostrarFormulario = true;
        },
        Cancelar() {
            this.mostrarFormulario = false;
        },
        GuardarEntregaPerfilCorte() {
            let cantidad_recibida = Number(this.registroControl.cantidad);
            let cantidad_faltante = 0;
            if (this.proceso == 1) {
                cantidad_faltante =
                    Number(this.item.cantidad) -
                    Number(this.item.total_recibe_corte);
            } else {
                cantidad_faltante =
                    Number(this.item.total_recibe_corte) -
                    Number(this.item.total_cortado);
            }
            let observaciones = this.registroControl.observaciones;
            if (cantidad_recibida == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, Ingrese Cantidad",
                });
                return false;
            }
            if (cantidad_recibida > cantidad_faltante) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "La cantidad no puede ser mayor a la cantidad faltante",
                });
                return false;
            }
            if (cantidad_recibida < cantidad_faltante) {
                if (observaciones == "" || observaciones == null) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Por favor, Ingrese Observaciones",
                    });
                    return false;
                }
            }
            let estado = null;
            if (this.proceso == 1) {
                if (cantidad_recibida == cantidad_faltante) {
                    estado = 2;
                } else {
                    estado = 1;
                }
            } else {
                let cantidad = this.item.total_recibe_corte;
                let total_recibida =
                    parseInt(cantidad_recibida) + parseInt(cantidad);
                if (this.item.cantidad == total_recibida) {
                    estado = 2;
                } else {
                    estado = 1;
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
                    title: "!Alerta!",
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
                        this.estado = estado;
                        let registro = {
                            id_control_corte_line: this.item.id,
                            cantidad: cantidad_recibida,
                            observaciones: observaciones,
                            estado: estado,
                            proceso: this.proceso,
                        };
                        vue_global.ajax_peticion(
                            "GuardarEntregaPerfilCorte",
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
                                        vue_control_corte.ListarControlCorte();
                                        vue_control_corte.ActualizarDatosDetalleLine(
                                            this.item.id,
                                            cantidad_recibida,
                                            this.proceso,
                                            this.estado
                                        );
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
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
    props: ["proceso", "item"], //Todo lo que se envia desde el index
    mounted() {
        this.Listar();
        if (this.proceso == 1) {
            this.estado = this.item.estado_recibe_corte;
        } else {
            this.estado = this.item.estado_cortado;
        }
    },
    template: /* vue-html */ `
	<div class="accordion custom-accordionwithicon mb-3" :id="'accordionWithicon_parciales' + this.proceso">
		<div class="accordion-item shadow" :class="estadoComp">
			<h2 class="accordion-header" :id="'accordionWithicon_parciales'+ this.proceso">
				<button :id="'btn-entrega' + this.proceso" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_parciales'+ this.proceso" aria-expanded="true" :aria-controls="'accor_icon_parciales'+ this.proceso">
					<i class="ri-scissors-cut-fill"></i>&nbsp; Control Corte
				</button>
			</h2>
			<div :id="'accor_icon_parciales'+ this.proceso" class="accordion-collapse collapse show" :aria-labelledby="'accordionWithicon_parciales'+ this.proceso" :data-bs-parent="'#accordionWithicon_parciales'+ this.proceso">
				<div class=" px-0 pt-0 accordion-body">
					<div v-show="mostrarFormulario == false">
						<div class="card-body px-0">
							<div class="row g-0 text-center bg-light">
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="this.proceso == 1 ? item.cantidad : item.total_recibe_corte"></span></h6>
										<p class="text-muted mb-0">Enviadas</p>
									</div>
								</div>
								<!--end col-->
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="this.proceso == 1 ? item.total_recibe_corte : item.total_cortado"></span></h6>
										<p class="text-muted mb-0">Recibidas</p>
									</div>
								</div>
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="this.proceso == 1 ? item.cantidad - item.total_recibe_corte : item.total_recibe_corte - item.total_cortado "></span></h6>
										<p class="text-muted mb-0">Faltantes</p>
									</div>
								</div>
							</div>
							<div class="table-responsive">
								<table class="table table-centered align-middle table-nowrap">
									<thead class="text-muted" style="background-color: white !important;">
										<tr class="border-bottom mx-3">
											<th scope="col">Fecha</th>
											<th scope="col" class="text-center">Cantidad</th>
										</tr>
									</thead>
									<tbody>
										<tr v-for="item in control_corte_lines_oks">
											<td>
												<span v-text="convertirFechaMostrar(item.fecha)"></span>
											</td>
											<td>
												<div class="d-flex align-items-center">
													<div class="flex-shrink-0"></div>
													<div class="flex-grow-1 text-center">
														<span v-text="item.cantidad"></span>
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
									<h6 class="mb-1"><span class="counter-value" v-text="this.proceso == 1 ? item.cantidad : item.total_recibe_corte"></span></h6>
									<p class="text-muted mb-0">Enviadas</p>
								</div>
							</div>
							<div class="col-4">
								<div class="p-2 border border-dashed border-start-0">
									<h6 class="mb-1"><span class="counter-value" v-text="this.proceso == 1 ? item.total_recibe_corte : item.total_cortado"></span></h6>
									<p class="text-muted mb-0">Recibidas</p>
								</div>
							</div>
							<div class="col-4">
								<div class="p-2 border border-dashed border-start-0">
									<h6 class="mb-1"><span class="counter-value" v-text="this.proceso == 1 ? item.cantidad - item.total_recibe_corte : item.total_recibe_corte - item.total_cortado "></span></h6>
									<p class="text-muted mb-0">Faltantes</p>
								</div>
							</div>
						</div>
						<div class="m-2">
							<div class="row">
								<div class="col-12 mb-3 mt-2">
									<label class="form-label fw-bold">Cantidad</label>
									<input type="text" v-model="registroControl.cantidad" placeholder="Ingrese Cantidad" class="form-control">
								</div>
							</div>
							<div class="row">
								<div class="col-12 mb-3">
									<label class="form-label fw-bold">Observaciones</label>
									<textarea v-model="registroControl.observaciones" rows="3" placeholder="Ingrese Observaciones" class="form-control"></textarea>
								</div>
							</div>
							<div class="row mt-2">
								<div style="text-align: right;">
									<button class="btn btn-sm btn-danger" @click="Cancelar()">Cancelar</button>
									<button class="btn btn-sm btn-info" @click="GuardarEntregaPerfilCorte()">Guardar</button>
								</div>
							</div>
						</div>
					</div>
					<div style="text-align: right;" class="me-2" v-if="mostrarFormulario == false && item.cantidad - item.total_recibe_corte > 0">
						<button class="btn btn-sm btn-success" v-if="this.proceso == 1 ? item.estado_recibe_corte != 2 :  item.estado_cortado != 2" @click="Nuevo()">+ Nuevo</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	`,
});
