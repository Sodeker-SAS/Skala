Vue.component("comp-registro-liquidacion-ensamble", {
    inject: [
        "cambiarEstadoOrden", 
        "ListarBaseOrdenesProduccionDetallado"
    ],
    data: function () {
        return {
            inputDisabled: false,
            registro: {
                fecha: "",
                valor: "",
                observaciones: "" 
            }, 
            informacionObtenida: false,
            actualizar: 0,
        };
    },
    methods: {
        configurarFlatpickr(){
            $('.flatpickr' + this.orden.id).flatpickr(vue_global.configurarFlatpickr());
        },

        cambiarEstadoAcordeon(){
            // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
            // ? para mostrarla en el formulario, Solo permite traer la información una vez
            if (!this.informacionObtenida) {
                this.MostrarLiquidacionEnsamble();
                // ? Cambiar el estado del acordeon, para no permitir traer la información más de una vez
                this.informacionObtenida = true;
            }
        },

        MostrarLiquidacionEnsamble(){
            const registro = {
                idOrdenProduccion: this.orden.id
            };
            vue_global.ajax_peticion("MostrarLiquidacionEnsamble", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        this.registro.fecha = respuesta.registroLiquidacion.fecha_liquidacion_ensamble;
                        this.registro.valor = respuesta.registroLiquidacion.valor_liquidacion_ensamble;
                        this.registro.observaciones = respuesta.registroLiquidacion.observaciones_liquidacion_ensamble;
                        this.orden.estado_liquidacion_ensamble = respuesta.registroLiquidacion.estado_liquidacion_ensamble;

                        this.$nextTick(() => {
                            if (this.registro.fecha != '0000-00-00') {
                                const fecha = flatpickr("#sel_fecha_liquidacion_ensamble" + this.orden.id, vue_global.configurarFlatpickr());
                                fecha.setDate(this.registro.fecha, true, "Y-m-d");
                            }
                        });
                    }
                }
            ]);
        },

        GuardarLiquidacionEnsamble(){
            let fecha = this.registro.fecha;
            let valor = this.registro.valor;
            let observaciones = this.registro.observaciones;
            let idOrdenProduccion = this.orden.id;
            if (fecha == "" || fecha == undefined ||
                valor == "" || valor == undefined ||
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
                valor: valor,
                observaciones: observaciones,
                idOrdenProduccion: idOrdenProduccion
            };
            vue_global.ajax_peticion("GuardarLiquidacionEnsamble", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: "Se han guardado los cambios",
                            timer: 1500
                        });
                        this.orden.estado_liquidacion_ensamble = respuesta.estado_liquidacion_ensamble;

                        if (this.orden.estado_liquidacion_ensamble == 2) {
                            this.inputDisabled = true;
                        }else {
                            this.inputDisabled = false;
                        }
                        this.actualizar = 0;
                    }else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.titulo,
                            text: respuesta.Respuesta,
                            timer: 1500
                        });

                        return false;
                    }
                }
            ]);
        },

        EditarLiquidacionEnsamble(){
            this.actualizar = 1;
            this.inputDisabled = false;
        },

        CancelarActualizacion(){
            this.actualizar = 0;
            this.MostrarLiquidacionEnsamble();
        },

        formatear_numeros(numero){
            return vue_global.formatear_numeros(numero);
        },

        formatearNumero(keyPath) {
            vue_global.formatearNumeroGlobal(this, keyPath);
        }
        
    },
    computed: {
        deshabilitarInputs(){
            return this.orden.estado_liquidacion_ensamble == 2 && this.actualizar == 0 ? true : false;
        },
        obtenerEstado(){
            return this.orden.estado_liquidacion_ensamble == 2 ? 'alert-success alert-border-left' : 'alert-light alert-border-left';
        },
    },
    props: [
        "orden"
    ],
    mounted() {
        this.$nextTick(() => {
            this.configurarFlatpickr();
        });
    },
    template: /* vue-html */`
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_liquidacion_ensamble' + orden.id">
        <div class="accordion-item shadow" :class="obtenerEstado"> 
            <h2 class="accordion-header" :id="'accordionwithicon_liquidacion_ensamble'+ orden.id">
                <button :id="'btn_liquidacion_ensamble' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_liquidacion_ensamble'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_liquidacion_ensamble'+ orden.id"  @click="cambiarEstadoAcordeon()">
                    <i class="ri-money-dollar-circle-line fs-16"></i>&nbsp;Liquidación ensamble 
                </button> 
                
            </h2>
            <div :id="'accor_icon_liquidacion_ensamble'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_liquidacion_ensamble'+ orden.id" :data-bs-parent="'#accordionWithicon_liquidacion_ensamble'+ orden.id">
                <div class=" px-0 pt-0 accordion-body">
                    <div class="m-2">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Fecha</label>
                                <div class="input-group">
                                    <input type="text" :id="'sel_fecha_liquidacion_ensamble'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha" required="" v-model="registro.fecha">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Valor</label>
                                <input type="text" :id="'txt_valor_liquidacion_ensamble'+ orden.id" class="form-control" placeholder="$" required="" v-model="registro.valor" @input="formatearNumero('registro.valor')" :disabled="deshabilitarInputs">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Observaciones</label>
                                <textarea class="form-control" :id="'txt_observaciones_liquidacion_ensamble'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="deshabilitarInputs"></textarea>
                            </div>
                        </div>
                    </div>
                    <div>
                </div>
                <div style="text-align: right;" class="me-2">
                <button class="btn btn-sm btn-soft-danger" v-show="orden.estado_liquidacion_ensamble == 2 && actualizar == 1" @click="CancelarActualizacion()">Cancelar</button>
                <button class="btn btn-sm btn-success" v-show="orden.estado_liquidacion_ensamble == 2 && actualizar == 1" @click="GuardarLiquidacionEnsamble()">Actualizar</button>
                <button class="btn btn-sm btn-soft-primary" v-show="orden.estado_liquidacion_ensamble == 2 && actualizar != 1" @click="EditarLiquidacionEnsamble()">Editar</button>
                <button class="btn btn-sm btn-success" @click="GuardarLiquidacionEnsamble()" v-show="orden.estado_liquidacion_ensamble != 2">Guardar</button>
                </div>
            </div>
        </div>
        </div>
    </div>

    
`,
}

);
