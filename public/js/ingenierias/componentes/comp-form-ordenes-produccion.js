Vue.component("comp-form-ordenes-produccion", {
    data: function() {
        return {
            selectsistema: 0
        };
    },
    methods: {
        EliminarRegistro() {
            this.$emit('EliminarRegistroOrdenProduccion', this.registroOrdenProduccion.id);
        },

        GuardarOrdenProduccion() {
            if (!this.registroOrdenProduccion.numero_estructura || 
                !this.registroOrdenProduccion.orden_produccion || 
                !this.registroOrdenProduccion.largo || 
                !this.registroOrdenProduccion.alto || 
                !this.registroOrdenProduccion.cantidad_estructuras || 
                !this.registroOrdenProduccion.cantidad_perfiles || 
                !this.registroOrdenProduccion.descripcion || 
                !this.registroOrdenProduccion.ubicacion ||
                (!this.registroOrdenProduccion.id_sistema_produccion && this.registroOrdenProduccion.id_sistema_produccion != 0)) {
                
                swal.fire({
                    title: 'Alerta',
                    text: 'Todos los campos son obligatorios',
                    icon: 'warning',
                    timer: 1500
                });
                return;
            }

            let registro = this.registroOrdenProduccion;

            vue_global.ajax_peticion('GuardarOrdenProduccion', registro, [
                (respuesta) =>{
                    if(respuesta.Tipo == 'success'){
                        this.registroOrdenProduccion.estado = 2;
                    }
                }
            ])
        },

        AsignarLineaProduccion(idSistema) {
            // Cuando selecciona un sistema de producción, se debe buscar el id de la línea de producción y asignarla por defecto
            let sistemaSeleccionado = this.sistemasProduccion.find(reg => reg.id == Number(idSistema));
            if (sistemaSeleccionado) {
                let idProduccionLinea = sistemaSeleccionado.id_produccion_linea;
                this.registroOrdenProduccion.id_produccion_linea = idProduccionLinea;
            }
        }
    },
    mounted() {
        let valorSistema = this.idValorSistema;
        $('#sel_sistema'+this.iterador).val(valorSistema).trigger('change');

        this.AsignarLineaProduccion(valorSistema);

        $('#sel_sistema'+this.iterador).on('change', (e) => {
            this.selectedValue = $(e.target).val();
            this.registroOrdenProduccion.id_sistema_produccion = Number(this.selectedValue);
            
            this.AsignarLineaProduccion(this.selectedValue);
        });

    },
        
    created() {
        this.$nextTick(() => {
            $('#sel_sistema'+this.iterador).select2();
        });
    },
    
    computed: {
        idValorSistema() {
            return this.registroOrdenProduccion.id_sistema_produccion;
        }
    },

    beforeCreate() {
    },

    props: {
        registroOrdenProduccion: {
            type: Object,
            required: true
        },
        iterador: {
            required: true
        },
        index: {
            type: Number,
            required: true
        },
        sistemasProduccion: {
            type: Array,
            required: true
        },
        item: {
            type: Object,
            required: true
        },
        tipoUser:{
            type: String,
            required: true
        }
    },

    template: /* vue-html */ `
    <div class="d-flex align-items-center mb-2">
        <div class="col-2" style="padding-right: 10px; margin-left: 5px">
            <div class="row">
                <div class="col-4" style="padding-right: 10px">
                    <input class="form-control px-2" :class="'accion' + item.id_item_radicado" placeholder="" type="number" v-model="registroOrdenProduccion.numero_estructura" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" style="font-size:12px">
                </div>
                <div class="col-8" style="padding-right: 10px">
                    <input class="form-control px-2" :class="'accion' + item.id_item_radicado" placeholder="" type="number" v-model="registroOrdenProduccion.orden_produccion" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" style="font-size:12px">
                </div>
            </div>
        </div>
        <div class="col-1" style="padding-right: 10px">
            <input class="form-control px-2" :class="'accion' + item.id_item_radicado" placeholder="" type="number" v-model="registroOrdenProduccion.largo" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" style="font-size:12px">
        </div>
        <div class="col-1" style="padding-right: 10px">
            <input class="form-control px-2" :class="'accion' + item.id_item_radicado" placeholder="" type="number" v-model="registroOrdenProduccion.alto" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" style="font-size:12px">
        </div>
        <div class="col-1" style="padding-right: 10px">
            <input class="form-control" :class="'accion' + item.id_item_radicado" placeholder="" type="number" v-model="registroOrdenProduccion.cantidad_estructuras" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" style="font-size:12px">
        </div>
        <div class="col-1" style="padding-right: 10px">
            <input class="form-control px-2" :class="'accion' + item.id_item_radicado" placeholder="" type="number" v-model="registroOrdenProduccion.cantidad_perfiles" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" style="font-size:12px">
        </div>
        <div class="col-2" style="padding-right: 10px">
            <input class="form-control px-2" :class="'accion' + item.id_item_radicado" placeholder="" type="text" v-model="registroOrdenProduccion.descripcion" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" :title="registroOrdenProduccion.descripcion" style="font-size:12px">
        </div>
        <div class="col-3" style="padding-right: 10px">
            <div class="row">
                <div class="col-4" style="padding-right: 0px">
                    <select :id="'sel_sistema'+iterador" class="form-control custom-select" :class="'accion' + item.id_item_radicado" style="width:100%; height:36px !important; font-size:12px" :disabled="registroOrdenProduccion.estado != 1" v-model="selectsistema">
                        <option v-for="reg in sistemasProduccion" :value="reg.id"> {{reg.descripcion}} </option>
                    </select>
                </div>

                <div class="col-8">
                    <input class="form-control px-2" :class="'accion' + item.id_item_radicado" placeholder="" type="text" v-model="registroOrdenProduccion.ubicacion" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')" style="font-size:12px">
                </div>
            </div>
        </div>
        <div class="col-1" style="padding-right: 5px">
            <div class="d-flex">
                <button class="btn btn-soft-success btn-sm" :class="'accion' + item.id_item_radicado" style="margin-left: 5px" @click="GuardarOrdenProduccion()" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')"><i class="ri-check-line"></i></button>
                <button class="btn btn-soft-danger btn-sm" :class="'accion' + item.id_item_radicado" style="margin-left: 5px" @click="EliminarRegistro()" :disabled="registroOrdenProduccion.estado != 1 || (tipoUser != 'admin' && tipoUser != 'auxiliaringenieria')"><i class="ri-delete-bin-6-line "></i></button>
            </div>
        </div>
    </div>
    `
});
