Vue.component("comp-control-silicona", {
    data: function () {
        return {
            mostrarFormulario: false,
            ordenes_produccion_silicona: [],
            registroControl: {
                cantidad: "",
                observaciones: "",
                tipo: "",
                fecha_vencimiento: "",
                lote: "",
            },
            estadosActividadClass: {
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
                devolucion: "alert-danger alert-border-left",
            },
            estado: null,
            accion: "nuevo",
        };
    },
    methods: {
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        Listar() {
            let registro = {
                idOrdenProduccion: this.orden.id,
            };
            vue_global.ajax_peticion("ListarDetallesSilicona", registro, [
                (respuesta) => {
                    this.ordenes_produccion_silicona = respuesta.listaRegistros;
                    // No se permite crear un nuevo registro cuando la orden ya está
                    // finalizada (estado_silicona == 2) ni en devolución (== 3): solo se
                    // visualiza (y en devolución se gestiona/reenvía).
                    if (
                        Number(this.orden.estado_silicona) === 2 ||
                        Number(this.orden.estado_silicona) === 3
                    ) {
                        this.mostrarFormulario = false;
                        return;
                    }
                    // Condición inicial
                    if (respuesta.listaRegistros.length == 0) {
                        this.mostrarFormulario = true;
                    } else {
                        // Verificar si hay algún registro que tenga fecha_inicio diferente de null y fecha_fin igual a null
                        const registroIncompleto =
                            this.ordenes_produccion_silicona.some(
                                (registro) => {
                                    return (
                                        registro.fecha_inicio != null &&
                                        registro.fecha_fin == null
                                    );
                                }
                            );

                        if (registroIncompleto) {
                            this.mostrarFormulario = true;
                        } else {
                            this.mostrarFormulario = false;
                        }
                    }
                },
            ]);
        },
        MostrarDetalleSilicona(id, accion) {
            this.LimpiarCampos();
            this.accion = accion;
            const registro = { id: id };
            vue_global.ajax_peticion("MostrarDetalleSilicona", registro, [
                (respuesta) => {
                    this.registroControl.cantidad =
                        respuesta.registroSilicona.cantidad;
                    this.registroControl.observaciones =
                        respuesta.registroSilicona.observaciones;
                    this.registroControl.fecha_vencimiento =
                        respuesta.registroSilicona.fecha_vencimiento;
                    this.registroControl.lote = respuesta.registroSilicona.lote;
                    this.registroControl.tipo = respuesta.registroSilicona.tipo;
                    this.registroControl.id = respuesta.registroSilicona.id;
                    this.mostrarFormulario = true;
                    $("#sel_fecha_vencimiento").val(
                        vue_global.convertirFechaMostrar(
                            this.registroControl.fecha_vencimiento
                        )
                    );
                },
            ]);
        },
        GuardarDetalleControlSilicona() {
            if (this.registroControl.cantidad == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, ingrese la cantidad.",
                });
                return false;
            }
            let fecha_vencimiento = $("#sel_fecha_vencimiento").val();
            if (fecha_vencimiento == "" || fecha_vencimiento == null) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, seleccione fecha vencimiento.",
                });
                return false;
            }
            if (
                this.registroControl.tipo == "" ||
                this.registroControl.tipo == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, ingrese tipo silicona.",
                });
                return false;
            }
            if (
                this.registroControl.lote == "" ||
                this.registroControl.lote == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, ingrese lote silicona.",
                });
                return false;
            }

            let mensaje = "¿Está seguro de guardar este registro?";
            let textoBoton = "Sí, Guardar";

            if (this.tipo == "finalizar") {
                mensaje = "¿Está seguro de guardar y finalizar este registro?";
                textoBoton = "Sí, Guardar y Finalizar";
            }

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    cancelButton: "btn btn-danger",
                    confirmButton: "btn btn-success",
                },
                buttonsStyling: false,
            });

            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: mensaje,
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: textoBoton,
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.registroControl.fecha_vencimiento =
                            vue_global.ConvertirFecha(fecha_vencimiento);
                        const registro = {
                            cantidad: this.registroControl.cantidad,
                            observaciones: this.registroControl.observaciones,
                            id_orden: this.orden.id,
                            estado_silicona: this.tipo == "parcial" ? 1 : 2,
                            ids_responsables: this.orden.responsables,
                            tipo: this.registroControl.tipo,
                            fecha_vencimiento:
                                this.registroControl.fecha_vencimiento,
                            lote: this.registroControl.lote,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetalleControlSilicona",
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
                                        this.estado =
                                            this.tipo == "parcial" ? 1 : 2;
                                        this.Listar();
                                        this.Cancelar();
                                        this.orden.estado_silicona =
                                            this.estado;
                                        vue_control_silicona.ActualiarOrdenProduccion(
                                            this.orden.id,
                                            this.orden.estado_silicona
                                        );
                                        vue_control_silicona.ListarControlSilicona();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        LimpiarCampos() {
            this.registroControl = {
                cantidad: "",
                observaciones: "",
                tipo: "",
                fecha_vencimiento: "",
                lote: "",
            };
        },
        Cancelar() {
            this.mostrarFormulario = false;
        },
        Nuevo() {
            this.mostrarFormulario = true;
            this.accion = "nuevo";
            this.LimpiarCampos();
        },
        FinalizarOrdenSilicona() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    cancelButton: "btn btn-danger",
                    confirmButton: "btn btn-success",
                },
                buttonsStyling: false,
            });

            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro de finalizar la orden de producción?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, Finalizar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const registro = {
                            id_orden: this.orden.id,
                            estado_silicona: 2,
                        };
                        vue_global.ajax_peticion(
                            "FinalizarOrdenSilicona",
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
                                        this.estado = 2;
                                        this.Listar();
                                        this.Cancelar();
                                        this.orden.estado_silicona = 2;
                                        vue_control_silicona.ActualiarOrdenProduccion(
                                            this.orden.id,
                                            this.orden.estado_silicona
                                        );
                                        vue_control_silicona.ListarControlSilicona();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    computed: {
        estadoComp() {
            // estado_silicona == 3 significa que la orden está en devolución.
            if (Number(this.estado) === 3) {
                return this.estadosActividadClass["devolucion"];
            }
            return this.estadosActividadClass[
                !this.estado || this.estado == 1 ? "en_proceso" : "finalizado"
            ];
        },
        mostrarCancelar() {
            return (
                this.ordenes_produccion_silicona.length > 0 &&
                this.ordenes_produccion_silicona.some(
                    (registro) =>
                        registro.fecha_inicio != null &&
                        registro.fecha_fin != null
                )
            );
        },
    },
    props: ["orden", "tipo"], //Todo lo que se envia desde el index
    mounted() {
        this.Listar();
        this.estado = this.orden.estado_silicona;
        this.$nextTick(() => {
            flatpickr(".flatpickrSilicona", {
                dateFormat: "d M Y",
                locale: {
                    months: {
                        shorthand: [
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
                        ],
                        longhand: [
                            "Enero",
                            "Febrero",
                            "Marzo",
                            "Abril",
                            "Mayo",
                            "Junio",
                            "Julio",
                            "Agosto",
                            "Septiembre",
                            "Octubre",
                            "Noviembre",
                            "Diciembre",
                        ],
                    },
                    weekdays: {
                        shorthand: [
                            "Dom",
                            "Lun",
                            "Mar",
                            "Mié",
                            "Jue",
                            "Vie",
                            "Sáb",
                        ],
                        longhand: [
                            "Domingo",
                            "Lunes",
                            "Martes",
                            "Miércoles",
                            "Jueves",
                            "Viernes",
                            "Sábado",
                        ],
                    },
                },
            });
        });
    },
    template: /* vue-html */ `
	<div class="accordion custom-accordionwithicon mb-3" :id="'accordionWithicon_parciales' + orden.id">
		<div class="accordion-orden shadow" :class="estadoComp">
			<h2 class="accordion-header" :id="'accordionWithicon_parciales'+ orden.id">
				<button :id="'btn-entrega' + orden.id" class="accordion-button" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_parciales'+ orden.id" aria-expanded="true" :aria-controls="'accor_icon_parciales'+ orden.id">
					<i class="ri-drop-line"></i>&nbsp; Control Silicona
				</button>
			</h2>
			<div :id="'accor_icon_parciales'+ orden.id" class="accordion-collapse collapse show" :aria-labelledby="'accordionWithicon_parciales'+ orden.id" :data-bs-parent="'#accordionWithicon_parciales'+ orden.id">
				<div class=" px-0 pt-0 accordion-body">
					<div v-show="mostrarFormulario == false">
						<div class="card-body px-0">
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
										<tr v-for="item in ordenes_produccion_silicona">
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
                                                <button class="btn btn-soft-dark btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" title="Ver" @click="MostrarDetalleSilicona(item.id,'ver')" ><i class="ri-eye-line fs-13"></i></button>
                                            </td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div v-show="mostrarFormulario == true" class="m-2">
						<div class="m-2">
							<div class="row">
								<div class="col-6 mb-3 mt-2">
									<label class="form-label fw-bold">Cantidad</label>
									<input type="text" v-model="registroControl.cantidad" placeholder="Ingrese Cantidad" class="form-control" :disabled="accion == 'ver'">
								</div>
                                <div class="col-6 mb-3 mt-2">
                                    <label class="form-label fw-bold">Fecha Vencimiento</label>
                                    <div class="input-group">
                                        <input type="text" id="sel_fecha_vencimiento" class="form-control flatpickr flatpickr-input flatpickrSilicona active" placeholder="Seleccione Fecha" required="" readonly="readonly" :disabled="accion == 'ver'">
                                    </div>
                                </div>
								<div class="col-6 mb-3 mt-2">
									<label class="form-label fw-bold">Tipo Silicona</label>
									<input type="text" v-model="registroControl.tipo" placeholder="Ingrese Tipo" class="form-control" :disabled="accion == 'ver'">
								</div>
								<div class="col-6 mb-3 mt-2">
									<label class="form-label fw-bold">Lote Silicona</label>
									<input type="text" v-model="registroControl.lote" placeholder="Ingrese Tipo" class="form-control" :disabled="accion == 'ver'">
								</div>
							</div>
							<div class="row">
								<div class="col-12 mb-3">
									<label class="form-label fw-bold">Observaciones</label>
									<textarea v-model="registroControl.observaciones" rows="3" placeholder="Ingrese Observaciones" class="form-control" :disabled="accion == 'ver'"></textarea>
								</div>
							</div>
							<div class="row mt-2">
								<div style="text-align: right;">
									<button class="btn btn-sm btn-danger" @click="Cancelar()" v-if="mostrarCancelar">Cancelar</button>
									<button class="btn btn-sm " :class="tipo == 'finalizar' ? 'btn-success':'btn-info'" v-if="accion == 'nuevo'" @click="GuardarDetalleControlSilicona()">Guardar</button>
									<!--<button class="btn btn-sm btn-success" @click="ActualizarDetalleControlCorte()" v-if="tipo == 'editar'">Actualizar</button>-->
								</div>
							</div>
						</div>
					</div>
					<div style="text-align: right;" class="me-2" v-if="mostrarFormulario == false && this.estado != 2 && this.estado != 3">
                        <button class="btn btn-sm btn-info" v-show="tipo == 'finalizar'" @click="FinalizarOrdenSilicona()">Finalizar</button>
						<button class="btn btn-sm btn-success"  @click="Nuevo()" >+ Nuevo</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	`,
});
