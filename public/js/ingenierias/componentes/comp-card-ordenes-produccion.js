Vue.component("comp-card-ordenes-produccion", {
    data: function() {
        return {
            ordenes_produccion: []
        };
    },
    methods: {
        ListarOrdenesProduccion() {

            let registro = {
                idItemRadicado: this.item.id
            };

            vue_global.ajax_peticion("ListarOrdenesProduccion", registro, [
                (respuesta) => {
                    if (respuesta.ordenes_produccion.length > 0) {
                        respuesta.ordenes_produccion.forEach((orden, index) => {
                            setTimeout(() => {
                                this.ordenes_produccion.push(orden);
                            }, (index + 1) * 100);
                        });
                    }else {
                        this.AgregarOrdenProduccionInicial();
                    }
                }
            ])
        },

        AgregarOrdenProduccion() {
            let registro = {
                idItemRadicado: this.item.id,
                idContrato: this.item.idContrato,
                idRadicado: this.item.idRadicacion
            };

            vue_global.ajax_peticion("AgregarOrdenProduccion", registro, [
                (respuesta) => {
                    this.ordenes_produccion.push(respuesta.orden_produccion);
                }
            ]);
        },

        AgregarOrdenProduccionInicial(){
            let registro = {
                idItemRadicado: this.item.id,
                idContrato: this.item.idContrato,
                idRadicado: this.item.idRadicacion
            };

            vue_global.ajax_peticion("AgregarOrdenProduccionInicial", registro, [
                (respuesta) => {
                    respuesta.ordenes_produccion.forEach((orden, index) => {
                        setTimeout(() => {
                            this.ordenes_produccion.push(orden);
                        }, (index + 1) * 100);
                    });
                }
            ] );
        },

        EliminarOrdenProduccion(idOrdenProduccion) {
            let registro = {
                idOrdenProduccion: idOrdenProduccion
            };

            vue_global.ajax_peticion("EliminarOrdenProduccion", registro, [
                (respuesta) => {
                    let index = this.ordenes_produccion.findIndex(orden => orden.id === idOrdenProduccion);
                    this.ordenes_produccion.splice(index, 1);
                }
            ]);
        },

        FinalizarOrdenesProduccion() {
            let hayError = false;
        
            this.ordenes_produccion.forEach((orden) => {
                if (!orden.orden_produccion || !orden.largo || !orden.alto || !orden.cantidad_estructuras || !orden.cantidad_perfiles || !orden.id_sistema_produccion || !orden.ubicacion || !orden.descripcion) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Advertencia',
                        text: 'Debe diligenciar todos los campos de las ordenes de producción',
                        timer: 1500,
                    });
        
                    hayError = true;
                }
            });
        
            if (hayError) {
                return;
            }
        
            let registro = {
                ordenes_produccion: this.ordenes_produccion
            };
        
            vue_global.ajax_peticion("FinalizarOrdenesProduccion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        $(".accion" + this.item.id).prop("disabled", true);
                        $("#button-collapse" + this.item.id).click();
                    }
                }
            ]);
        }
        

    },
    mounted() {
        this.ListarOrdenesProduccion();
    },
    created() {
    },

    beforeCreate() {
        // console.log("No se ha ejecutado nada todavía");
    },

    computed: {
        todosLosElementosLlenos() {
            return this.ordenes_produccion.every(orden => {
                return Object.values(orden).every(valor => valor !== null && valor !== undefined && valor !== '');
            });
        }
    },

    props: ["tipoUser", "item", "sistemasProduccion"],

    template: /* vue-html */ `
    <div>
        <div class="team-list list-view-filter ops_radicado">
            <div class="accordion custom-accordionwithicon" :id="'accordionBordered'+item.id">
                <div class="accordion-item mt-2">
                    <h2 class="accordion-header" :id="'accordionborderedExample2'+item.id">
                        <button :id="'button-collapse' + item.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_borderedExamplecollapse2'+item.id" aria-expanded="false" :aria-controls="'accor_borderedExamplecollapse2'+item.id">
                            <span v-show="item.campo2 || item.campo6">
                                Item: <span v-show="item.campo2">{{ item.campo2 }}</span> 
                                <span v-show="item.campo2 && item.campo6"> / </span>
                                Referencia: <span v-show="item.campo6">{{ item.campo6 }}</span>
                            </span>

                            <span class="badge border border-info text-info" style="margin-left: 15px" v-show="todosLosElementosLlenos">Terminado</span>
                            <span class="badge border border-warning text-warning" style="margin-left: 15px" v-show="!todosLosElementosLlenos">Pendiente</span>
                        </button>
                    </h2>
                    <div :id="'accor_borderedExamplecollapse2'+item.id" class="accordion-collapse collapse show" :aria-labelledby="'accordionborderedExample2' + item.id" :data-bs-parent="'#accordionBordered' + item.id">
                        <div class="accordion-body" style="padding: 0px;">
                            <!-- Aplicamos scroll horizontal -->
                            <div class="card m-0">
                                <div class="card-body py-0">
                                    <!-- Contenedor con scroll horizontal -->
                                    <div class="table-responsive" style="overflow-x: auto;">
                                        <div class="row mb-3 mt-3" style="min-width: 1500px; white-space: nowrap;">
                                            <div class="col-2" style="padding-right: 15px; padding-left: 20px">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <label>N° Est.</label>
                                                    </div>
                                                    <div class="col-8">
                                                        <label>N° OP</label>
                                                    </div> 
                                                </div>
                                            </div>
                                            <div class="col-1" style="padding-right: 15px">
                                                <label>Largo</label>
                                            </div>
                                            <div class="col-1" style="padding-right: 15px">
                                                <label>Alto</label>
                                            </div>
                                            <div class="col-1" style="padding-right: 15px; padding-left: 5px">
                                                <label>Cantidad</label>
                                            </div>
                                            <div class="col-1" style="padding-right: 0px; padding-left: 10px">
                                                <label>Perfiles</label>
                                            </div>
                                            <div class="col-2 d-flex justify-content-between align-items-center mb-2" style="padding-right: 10px; padding-left: 5px">
                                                <label>Descripción</label>
                                            </div>
                                            <div class="col-3 mb-2" style="padding-right: 10px; padding-left: 5px">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <label>Sistema</label>
                                                    </div>

                                                    <div class="col-8">
                                                        <label>Ubicación</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-1" style="padding: 0px">
                                                <button class="btn btn-sm btn-soft-info" :class="'accion' + item.id" style="margin-right: 5px; width: 77.74px" @click="AgregarOrdenProduccion()" :disabled="tipoUser !== 'admin' && tipoUser !== 'auxiliaringenieria'">
                                                    <i class="bx bx-plus"></i>&nbsp;Nuevo
                                                </button>
                                            </div>

                                            <comp-form-ordenes-produccion 
                                                v-if="ordenes_produccion.length > 0"
                                                v-for="(item, index) in ordenes_produccion" 
                                                :key="item.id" 
                                                :registro-orden-produccion="item"
                                                :iterador="item.id"
                                                :index="index"
                                                :sistemas-produccion="sistemasProduccion"
                                                :item="item"
                                                :tipo-user="tipoUser"
                                                @EliminarRegistroOrdenProduccion = "EliminarOrdenProduccion"
                                            >
                                            </comp-form-ordenes-produccion>
                                        </div>
                                    </div>
                                </div>

                                <!--<div class="card-footer d-flex justify-content-end py-2">
                                    <button class="btn btn-soft-success btn-sm" style="margin-left: 10px" @click="FinalizarOrdenesProduccion()" :disabled="tipoUser !== 'admin' && tipoUser !== 'auxiliaringenieria'"><i class=" ri-check-line"></i>&nbsp;Terminar</button>
                                </div> -->
                                
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </div>
    </div>
    `
});
