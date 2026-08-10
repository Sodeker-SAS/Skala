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
                    // Tampoco cuando ya se trabajaron todas las piezas que ensamble
                    // entregó: no hay nada que registrar hasta que llegue la siguiente
                    // tanda, así que el formulario solo confundiría
                    if (this.avance.total > 0 && this.avance.pendientes <= 0) {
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
            const cantidad = parseInt(this.registroControl.cantidad);
            if (!cantidad || cantidad <= 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por favor, ingrese la cantidad de piezas trabajadas.",
                });
                return false;
            }
            // No se puede siliconar más de lo que ensamble entregó y silicona
            // todavía no ha trabajado
            if (this.avance.pendientes > 0 && cantidad > this.avance.pendientes) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: `Solo hay ${this.avance.pendientes} piezas pendientes de silicona.`,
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

            // El cierre lo decide el conteo, no el botón que se pulsó: si esta tanda
            // completa las piezas de la orden, silicona queda finalizada al guardar
            // aunque se haya entrado por "Parcial". Se avisa para que no sorprenda.
            const completaOrden =
                this.avance.total > 0 &&
                this.avance.procesadas + cantidad >= this.avance.total;

            let mensaje = "¿Está seguro de guardar este registro?";
            let textoBoton = "Sí, Guardar";

            if (completaOrden) {
                mensaje =
                    `Con estas ${cantidad} piezas se completan las ${this.avance.total} de la orden, ` +
                    "así que silicona quedará finalizada. ¿Desea continuar?";
                textoBoton = "Sí, Guardar y Finalizar";
            } else if (this.tipo == "finalizar") {
                mensaje =
                    `Se registrarán ${cantidad} piezas y la orden seguirá pendiente: ` +
                    `faltan ${this.avance.total - this.avance.procesadas - cantidad} ` +
                    "piezas de la orden. ¿Desea continuar?";
                textoBoton = "Sí, Guardar";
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
                            cantidad: cantidad,
                            observaciones: this.registroControl.observaciones,
                            id_orden: this.orden.id,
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
                                        // El estado lo decide el conteo en el
                                        // servidor: silicona solo queda finalizada
                                        // cuando se trabajaron todas las piezas
                                        this.estado = respuesta.estado_silicona;
                                        this.ActualizarAvance(respuesta.avance);
                                        this.Listar();
                                        this.Cancelar();
                                        this.orden.estado_silicona =
                                            this.estado;
                                        vue_control_silicona.ActualiarOrdenProduccion(
                                            this.orden.id,
                                            this.orden.estado_silicona,
                                            respuesta.avance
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
                // Por defecto se propone trabajar todo lo que llegó y está
                // pendiente, que es el caso normal
                cantidad: this.avance.pendientes > 0 ? this.avance.pendientes : "",
                observaciones: "",
                tipo: "",
                fecha_vencimiento: "",
                lote: "",
            };
        },
        /** Refleja el nuevo conteo del servidor sin recargar el detalle. */
        ActualizarAvance(avance) {
            if (!avance) {
                return;
            }
            this.$set(this.orden, "piezas_recibidas", avance.recibido);
            this.$set(this.orden, "piezas_procesadas", avance.procesado);
            this.$set(this.orden, "piezas_pendientes", avance.pendiente);
            this.$set(this.orden, "piezas_por_llegar", avance.por_llegar);
            this.$set(this.orden, "total_piezas_ensamble", avance.total);
            this.$set(this.orden, "total_ensamblado", avance.ensamblado);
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
        /**
         * Contador de piezas del proceso, tal como lo entrega el listado.
         *
         * "recibidas" es lo que ensamble ya entregó, "procesadas" lo que silicona
         * lleva trabajado y "porLlegar" lo que ensamble todavía no entrega. Con
         * esto una segunda tanda no se puede volver a trabajar ni sumar a la
         * primera.
         */
        avance() {
            const numero = (valor) => Number(valor) || 0;
            return {
                total: numero(this.orden.total_piezas_ensamble),
                recibidas: numero(this.orden.piezas_recibidas),
                procesadas: numero(this.orden.piezas_procesadas),
                pendientes: numero(this.orden.piezas_pendientes),
                porLlegar: numero(this.orden.piezas_por_llegar),
            };
        },
        /** Si hay piezas recibidas sin trabajar, es decir algo que registrar. */
        puedeRegistrar() {
            return this.avance.total === 0 || this.avance.pendientes > 0;
        },
        /**
         * Si ya se trabajaron todas las piezas de la orden, no solo las recibidas.
         * Es la condición para cerrar silicona: con piezas por llegar la orden
         * tiene que seguir pendiente.
         */
        procesoCompleto() {
            return (
                this.avance.total > 0 &&
                this.avance.procesadas >= this.avance.total
            );
        },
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
        this.LimpiarCampos();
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
							<!-- Contador de piezas: sin esto no se sabe si esta tanda cubre lo que
								 acabó de llegar de ensamble o piezas que ya se trabajaron -->

							<div class="row g-2 mb-2" v-show="accion != 'ver' && avance.total > 0">
								<div class="col-3">
									<div class="border rounded p-2 text-center">
										<small class="d-block text-muted fs-11">Cantidad</small>
										<span class="fw-bold" v-text="avance.total"></span>
									</div>
								</div>
								<div class="col-3">
									<div class="border rounded p-2 text-center">
										<small class="d-block text-muted fs-11">Recibidas</small>
										<span class="fw-bold text-info" v-text="avance.recibidas"></span>
									</div>
								</div>
								<div class="col-3">
									<div class="border rounded p-2 text-center">
										<small class="d-block text-muted fs-11">Finalizadas</small>
										<span class="fw-bold text-success" v-text="avance.procesadas"></span>
									</div>
								</div>
								<div class="col-3">
									<div class="border rounded p-2 text-center">
										<small class="d-block text-muted fs-11">Pendientes</small>
										<span class="fw-bold text-warning" v-text="avance.pendientes"></span>
									</div>
								</div>
							</div>
							<p class="text-muted fs-11 mb-2" v-show="accion != 'ver' && avance.porLlegar > 0">
								<i class="ri-information-line me-1 align-middle"></i>
								Ensamble todavía tiene {{ avance.porLlegar }} piezas por entregar de esta orden.
							</p>
							<div class="row">
								<div class="col-6 mb-3 mt-2">
									<label class="form-label fw-bold">Cantidad</label>
									<input type="number" min="1" :max="avance.pendientes || null" v-model="registroControl.cantidad" placeholder="Ingrese Cantidad" class="form-control" :disabled="accion == 'ver'">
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
					<div class="d-flex align-items-center justify-content-between me-2" v-if="mostrarFormulario == false && this.estado != 2 && this.estado != 3">
						<!-- Cuando no queda nada por trabajar se explica por qué: si no,
							 el botón desaparecido parece un error -->
						<p class="text-muted fs-11 mb-0" v-show="!puedeRegistrar && avance.porLlegar > 0">
							<i class="ri-information-line me-1 align-middle"></i>
							Ensamble tiene {{ avance.porLlegar }} piezas por entregar de esta orden.
						</p>
						<div class="ms-auto">
							<!-- Finalizar cierra la orden, así que solo se ofrece cuando ya
								 pasaron todas las piezas de la orden de producción -->
							<button class="btn btn-sm btn-info" v-show="tipo == 'finalizar' && procesoCompleto" @click="FinalizarOrdenSilicona()">Finalizar</button>
							<!-- Sin piezas recibidas sin trabajar no hay nada que registrar -->
							<button class="btn btn-sm btn-success" v-show="puedeRegistrar" @click="Nuevo()">+ Nuevo</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	`,
});
