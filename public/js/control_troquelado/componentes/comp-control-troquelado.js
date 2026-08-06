Vue.component("comp-control-troquelado", {
    data: function () {
        return {
            mostrarFormulario: false,
            ordenes_produccion_troquelado: [],
            // Ciclo vigente de la orden: los registros de vueltas anteriores quedan
            // solo como consulta cuando la orden retrocedió a troquelado
            cicloActual: 1,
            registroControl: {
                cantidad: "",
                observaciones: "",
            },
            estadosActividadClass: {
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },
            estado: null,
            tipo: "nuevo",
        };
    },
    methods: {
        // Un registro de una vuelta anterior queda solo como consulta: la orden
        // retrocedió y lo de ese ciclo ya no corresponde al trabajo actual
        esRegistroDeCicloAnterior(item) {
            return Number(item.ciclo || 1) < Number(this.cicloActual || 1);
        },

        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        Listar() {
            let registro = {
                idOrdenProduccion: this.orden.id,
            };
            vue_global.ajax_peticion("ListarDetallesTroquelado", registro, [
                (respuesta) => {
                    this.ordenes_produccion_troquelado =
                        respuesta.listaRegistros;
                    this.cicloActual = respuesta.cicloActual || 1;
                    // Condición inicial
                    if (respuesta.listaRegistros.length == 0) {
                        this.mostrarFormulario = true;
                    } else {
                        // Verificar si hay algún registro que tenga fecha_inicio diferente de null y fecha_fin igual a null
                        const registroIncompleto =
                            this.ordenes_produccion_troquelado.some(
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
        MostrarDetalleTroquelado(id, tipo) {
            this.LimpiarCampos();
            this.tipo = tipo;
            const registro = { id: id };
            vue_global.ajax_peticion("MostrarDetalleTroquelado", registro, [
                (respuesta) => {
                    this.registroControl.cantidad =
                        respuesta.registroTroquelado.total_piezas;
                    this.registroControl.observaciones =
                        respuesta.registroTroquelado.observaciones;
                    this.registroControl.id = respuesta.registroTroquelado.id;
                    this.mostrarFormulario = true;
                    // this.registro.idsCortadores = respuesta.registroTroquelado.ids_cortadores.split(",");
                },
            ]);
        },
        GuardarDetalleControlTroquelado() {
            // if (this.registroControl.cantidad == "") {
            //     Swal.fire({
            //         icon: "warning",
            //         title: "¡Atención!",
            //         text: "Por favor, ingrese la cantidad.",
            //     });
            //     return false;
            // }

            let mensaje = "¿Está seguro de guardar este registro?";
            let textoBoton = "Sí, Guardar";

            if (this.accion == "finalizar") {
                mensaje = "¿Está seguro de guardar y finalizar este registro?";
                textoBoton = "Sí, Guardar y Finalizar";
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
                        const registro = {
                            cantidad: this.registroControl.cantidad ?? null,
                            observaciones: this.registroControl.observaciones,
                            id_orden: this.orden.id,
                            estado_troquelado: this.accion == "parcial" ? 1 : 2,
                            fecha_inicio: this.fecha,
                            ids_troquelador: this.orden.ids_troquelador,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetalleControlTroquelado",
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
                                            this.accion == "parcial" ? 1 : 2;
                                        this.Listar();
                                        this.Cancelar();
                                        this.orden.estado_troquelado =
                                            this.estado;
                                        vue_control_troquelado.ListarControlTroquelado();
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
        FinalizarOrdenTroquelado() {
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
                            estado_troquelado: 2,
                        };
                        vue_global.ajax_peticion(
                            "FinalizarOrdenTroquelado",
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
                                        this.orden.estado_troquelado =
                                            this.estado;
                                        vue_control_troquelado.ListarControlTroquelado();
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
            return this.estadosActividadClass[
                !this.estado || this.estado == 1 ? "en_proceso" : "finalizado"
            ];
        },
        mostrarCancelar() {
            return (
                this.ordenes_produccion_troquelado.length > 0 &&
                this.ordenes_produccion_troquelado.some(
                    (registro) =>
                        registro.fecha_inicio != null &&
                        registro.fecha_fin != null
                )
            );
        },
    },
    props: ["orden", "fecha", "accion", "tipoAccion"], //Todo lo que se envia desde el index
    mounted() {
        this.Listar();
        this.estado = this.orden.estado_troquelado;
    },
    template: /* vue-html */ `
	<div class="accordion custom-accordionwithicon mb-3" :id="'accordionWithicon_parciales' + orden.id">
		<div class="accordion-orden shadow" :class="estadoComp">
			<h2 class="accordion-header" :id="'accordionWithicon_parciales'+ orden.id">
				<button :id="'btn-entrega' + orden.id" class="accordion-button" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_parciales'+ orden.id" aria-expanded="true" :aria-controls="'accor_icon_parciales'+ orden.id">
					<i class="ri-tools-fill"></i>&nbsp; Control Troquelado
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
											<th scope="col" class="text-center">Acciones</th>
										</tr>
									</thead>
									<tbody>
										<tr v-for="item in ordenes_produccion_troquelado"
											:class="{ 'text-muted bg-light': esRegistroDeCicloAnterior(item) }">
											<td>
												<span v-text="convertirFechaMostrar(item.fecha_inicio)"></span>
												<small class="d-block text-muted fs-12"
													v-if="esRegistroDeCicloAnterior(item)"
													:title="'Registro del ciclo ' + item.ciclo + ', antes del retroceso'">Ciclo {{ item.ciclo }}</small>
											</td>
                                            <td class="text-center">
                                                <button class="btn btn-soft-dark btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" title="Ver" @click="MostrarDetalleTroquelado(item.id,'ver')"><i class="ri-eye-line fs-13"></i></button>
                                                <!--<button class="btn btn-warning btn-sm"  data-bs-toggle="tooltip" data-bs-placement="top" title="Editar" @click="MostrarDetalleCorte(item.id,'editar')"><i class="ri-pencil-line fs-13"></i></button>-->
                                            </td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div v-show="mostrarFormulario == true" class="m-2">
						<div class="m-2">
							<!--<div class="row">
								<div class="col-12 mb-3 mt-2">
									<label class="form-label fw-bold">Cantidad</label>
									<input type="text" v-model="registroControl.cantidad" placeholder="Ingrese Cantidad" class="form-control" :disabled="tipo == 'ver'">
								</div>
							</div>-->
							<div class="row">
								<div class="col-12 mb-3">
									<label class="form-label fw-bold">Observaciones</label>
									<textarea v-model="registroControl.observaciones" rows="3" placeholder="Ingrese Observaciones" class="form-control" :disabled="tipo == 'ver'"></textarea>
								</div>
							</div>
							<div class="row mt-2">
								<div style="text-align: right;">
									<button class="btn btn-sm btn-danger" @click="Cancelar()" v-if="mostrarCancelar">Cancelar</button>
									<button class="btn btn-sm " :class="accion == 'finalizar' ? 'btn-success':'btn-info'" @click="GuardarDetalleControlTroquelado()" v-if="tipo == 'nuevo'">Guardar</button>
									<!--<button class="btn btn-sm btn-success" @click="ActualizarDetalleControlCorte()" v-if="tipo == 'editar'">Actualizar</button>-->
								</div>
							</div>
						</div>
					</div>
					<div style="text-align: right;" class="me-2" v-if="mostrarFormulario == false && this.estado != 2  && this.estado != 3 && this.tipoAccion != 'ver'">
                        <button class="btn btn-sm btn-info" v-show="accion == 'finalizar'" @click="FinalizarOrdenTroquelado()">Finalizar</button>
						<button class="btn btn-sm btn-success"  @click="Nuevo()" >+ Nuevo</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	`,
});
