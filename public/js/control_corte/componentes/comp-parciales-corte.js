Vue.component("comp-parciales-corte", {
    data: function () {
        return {
            mostrarFormulario: false,
            ordenes_produccion_corte: [],
            // Ciclo vigente de la orden: los parciales de vueltas anteriores quedan
            // solo como consulta cuando la orden retrocedió a corte
            cicloActual: 1,
            registroControl: {
                cantidad: "",
                observaciones: "",
                id: null,
            },
            estadosActividadClass: {
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
                devolucion: "alert-danger alert-border-left",
            },
            estado: null,
            tipo: "nuevo",
        };
    },
    methods: {
        // Un parcial de una vuelta anterior no cuenta para lo que falta cortar ahora
        esRegistroDeCicloAnterior(item) {
            return Number(item.ciclo || 1) < Number(this.cicloActual || 1);
        },

        Listar() {
            let registro = {
                idOrdenProduccion: this.orden.id,
            };
            vue_global.ajax_peticion("ListarDetallesCorte", registro, [
                (respuesta) => {
                    this.ordenes_produccion_corte = respuesta.listaRegistros;
                    this.cicloActual = respuesta.cicloActual || 1;
                    if (respuesta.listaRegistros.length == 0) {
                        this.mostrarFormulario = true;
                    } else {
                        this.mostrarFormulario = false;
                    }
                },
            ]);
        },
        Nuevo() {
            this.mostrarFormulario = true;
            this.tipo = "nuevo";
            this.LimpiarCampos();
        },
        LimpiarCampos() {
            this.registroControl = {
                cantidad: "",
                observaciones: "",
            };
        },
        Cancelar() {
            this.mostrarFormulario = false;
        },
        GuardarDetalleControlCorte() {
            let ordenes = this.orden;
            if (!Array.isArray(ordenes)) {
                ordenes = [ordenes];
            }

            console.log("Ordenes normalizadas como array de objetos:", ordenes);

            let cantidad_recibida = parseFloat(this.registroControl.cantidad);
            let observaciones = this.registroControl.observaciones;

            // Validación previa (antes de modificar los objetos reales)
            for (const item of ordenes) {
                let cantidad_total = parseFloat(
                    item.cantidad_perfiles_total || 0
                );
                let cantidad_cortada = parseFloat(item.total_cortado || 0);
                let cantidad_pendiente = cantidad_total - cantidad_cortada;

                if (cantidad_recibida > cantidad_pendiente) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "La cantidad recibida no puede ser mayor a la cantidad pendiente",
                        timer: 1000,
                    });
                    return false;
                }

                if (
                    cantidad_recibida < cantidad_pendiente &&
                    (observaciones == "" || observaciones == null)
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor ingrese las observaciones",
                        timer: 1000,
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
                    text: "¿Está seguro de confirmar que todas las órdenes se han cortado?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, confirmar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Solo en este punto se aplican los cambios
                        for (const item of ordenes) {
                            let cantidad_total = parseFloat(
                                item.cantidad_perfiles_total || 0
                            );
                            let cantidad_cortada = parseFloat(
                                item.total_cortado || 0
                            );
                            let nueva_total_cortado =
                                cantidad_cortada + cantidad_recibida;

                            // Actualizar propiedades
                            item.cantidad = cantidad_recibida;
                            item.total_cortado = nueva_total_cortado;
                            item.observaciones = observaciones;
                            item.estado_corte =
                                nueva_total_cortado === cantidad_total ? 2 : 1;
                        }

                        const registro = {
                            fecha: this.fecha,
                            ordenes: ordenes,
                        };

                        vue_global.ajax_peticion(
                            "GuardarDetalleControlCorte",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });

                                    if (respuesta.Tipo === "success") {
                                        vue_control_corte.ListarControlCorte();
                                        this.Listar();

                                        for (const orden of ordenes) {
                                            vue_control_corte.ActualizarOrdenesProduccion(
                                                orden
                                            );
                                            this.mostrarFormulario = false;
                                        }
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
        MostrarDetalleCorte(id, tipo) {
            this.LimpiarCampos();
            this.tipo = tipo;
            const registro = { id: id };
            vue_global.ajax_peticion("MostrarDetalleCorte", registro, [
                (respuesta) => {
                    this.registroControl.cantidad =
                        respuesta.registroCorte.cantidad_perfiles;
                    this.registroControl.observaciones =
                        respuesta.registroCorte.observaciones;
                    this.registroControl.id = respuesta.registroCorte.id;
                    this.mostrarFormulario = true;
                    // this.registro.idsCortadores = respuesta.registroCorte.ids_cortadores.split(",");
                },
            ]);
        },
        ActualizarDetalleControlCorte() {
            let ordenes = this.orden;
            if (!Array.isArray(ordenes)) {
                ordenes = [ordenes];
            }

            console.log("Ordenes normalizadas como array de objetos:", ordenes);

            let cantidad_recibida = parseFloat(this.registroControl.cantidad);
            let observaciones = this.registroControl.observaciones;

            // Validación previa (antes de modificar los objetos reales)
            for (const item of ordenes) {
                let cantidad_total = parseFloat(
                    item.cantidad_perfiles_total || 0
                );
                let cantidad = cantidad_recibida - item.total_cortado;
                console.log("Cantidad:", cantidad);

                let cantidad_cortada = parseFloat(item.total_cortado || 0);
                cantidad_cortada = cantidad_cortada + cantidad;
                console.log("Cantidad cortada:", cantidad_cortada);
                let cantidad_pendiente = cantidad_total - cantidad_cortada;

                if (cantidad_recibida > cantidad_pendiente) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "La cantidad recibida no puede ser mayor a la cantidad pendiente",
                        timer: 1000,
                    });
                    return false;
                }

                if (
                    cantidad_recibida < cantidad_pendiente &&
                    (observaciones == "" || observaciones == null)
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor ingrese las observaciones",
                        timer: 1000,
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
                    text: "¿Está seguro de actualizar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar",
                    cancelButtonText: "No, cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // Solo en este punto se aplican los cambios
                        for (const item of ordenes) {
                            let cantidad_total = parseFloat(
                                item.cantidad_perfiles_total || 0
                            );
                            let cantidad_cortada = parseFloat(
                                item.total_cortado || 0
                            );
                            let cantidad =
                                cantidad_recibida - item.total_cortado;
                            cantidad_cortada = cantidad_cortada + cantidad;
                            let nueva_total_cortado =
                                cantidad_cortada + cantidad_recibida;

                            // Actualizar propiedades
                            item.cantidad = cantidad_recibida;
                            item.total_cortado = nueva_total_cortado;
                            item.observaciones = observaciones;
                            item.estado_corte =
                                nueva_total_cortado == cantidad_total ? 2 : 1;
                        }
                        console.log(ordenes);

                        const registro = {
                            fecha: this.fecha,
                            ordenes: ordenes,
                        };
                    }
                });
        },
    },
    computed: {
        estadoComp() {
            // estado_corte == 3 significa que la orden está en devolución.
            if (Number(this.estado) === 3) {
                return this.estadosActividadClass["devolucion"];
            }
            return this.estadosActividadClass[
                this.estado != 2 ? "en_proceso" : "finalizado"
            ];
        },
        enDevolucion() {
            return Number(this.estado) === 3;
        },
    },
    props: ["orden", "fecha", "tipoAccion"], //Todo lo que se envia desde el index
    mounted() {
        this.Listar();

        this.estado = this.orden.estado_corte;
    },
    template: /* vue-html */ `
	<div class="accordion custom-accordionwithicon mb-3" :id="'accordionWithicon_parciales' + orden.id">
		<div class="accordion-orden shadow" :class="estadoComp">
			<h2 class="accordion-header" :id="'accordionWithicon_parciales'+ orden.id">
				<button :id="'btn-entrega' + orden.id" class="accordion-button" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_parciales'+ orden.id" aria-expanded="true" :aria-controls="'accor_icon_parciales'+ orden.id">
					<i class="ri-scissors-cut-fill"></i>&nbsp; Control Corte
				</button>
			</h2>
			<div :id="'accor_icon_parciales'+ orden.id" class="accordion-collapse collapse show" :aria-labelledby="'accordionWithicon_parciales'+ orden.id" :data-bs-parent="'#accordionWithicon_parciales'+ orden.id">
				<div class=" px-0 pt-0 accordion-body">
					<div v-show="mostrarFormulario == false">
						<div class="card-body px-0">
							<div class="row g-0 text-center bg-light">
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="orden.cantidad_perfiles_total"></span></h6>
										<p class="text-muted mb-0">Cantidad</p>
									</div>
								</div>
								<!--end col-->
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="orden.total_cortado"></span></h6>
										<p class="text-muted mb-0">Cortadas</p>
									</div>
								</div>
								<div class="col-4">
									<div class="p-2 border border-dashed border-start-0">
										<h6 class="mb-1"><span class="counter-value" v-text="orden.cantidad_perfiles_total - orden.total_cortado"></span></h6>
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
										<tr v-for="item in ordenes_produccion_corte"
											:class="{ 'text-muted bg-light': esRegistroDeCicloAnterior(item) }">
											<td>
												<span v-text="convertirFechaMostrar(item.fecha_inicio)"></span>
												<small class="d-block text-muted fs-12"
													v-if="esRegistroDeCicloAnterior(item)"
													:title="'Parcial del ciclo ' + item.ciclo + ', antes del retroceso'">Ciclo {{ item.ciclo }}</small>
											</td>
											<td>
												<div class="d-flex align-items-center">
													<div class="flex-grow-1 text-center">
														<span v-text="item.cantidad_perfiles"></span>
													</div>
												</div>
											</td>
                                            <td class="text-center">
                                                <button class="btn btn-soft-dark btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" title="Ver" @click="MostrarDetalleCorte(item.id,'ver')"><i class="ri-eye-line fs-13"></i></button>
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
									<h6 class="mb-1"><span class="counter-value" v-text="orden.cantidad_perfiles_total"></span></h6>
									<p class="text-muted mb-0">Cantidad</p>
								</div>
							</div>
							<div class="col-4">
								<div class="p-2 border border-dashed border-start-0">
									<h6 class="mb-1"><span class="counter-value" v-text="orden.total_cortado"></span></h6>
									<p class="text-muted mb-0">Cortadas</p>
								</div>
							</div>
							<div class="col-4">
								<div class="p-2 border border-dashed border-start-0">
									<h6 class="mb-1"><span class="counter-value" v-text="orden.cantidad_perfiles_total - orden.total_cortado" ></span></h6>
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
									<button class="btn btn-sm btn-danger" @click="Cancelar()" v-if="ordenes_produccion_corte.length > 0">Cancelar</button>
									<button class="btn btn-sm btn-info" @click="GuardarDetalleControlCorte()" v-if="tipo == 'nuevo'">Guardar</button>
									<!--<button class="btn btn-sm btn-success" @click="ActualizarDetalleControlCorte()" v-if="tipo == 'editar'">Actualizar</button>-->
								</div>
							</div>
						</div>
					</div>
					<div style="text-align: right;" class="me-2" v-if="mostrarFormulario == false && tipoAccion != 'ver' && !enDevolucion">
						<button class="btn btn-sm btn-success"  @click="Nuevo()">+ Nuevo</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	`,
});
