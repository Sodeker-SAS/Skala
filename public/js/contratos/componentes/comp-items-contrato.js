Vue.component("comp-items-contrato", {
    data: function () {
        return {
            idItem: "",
            idRelacion: 0,
            accionMarcar: false,
            estadoFlecha: false,

            checkParcial: false,
            checkTotal: false,

            checkAdicional: true,
            checkCambio: false,

            cantidadDescontratar: "",
            idLinea: "",
            marcar: false,
            tipoItem: "",

            estado: true,
        };
    },
    methods: {

        MovimientoItem(tipo) {
            let item = this.item;
            item.descontratacionTotal = this.checkTotal;
            item.descontratacionParcial = this.checkParcial;
            item.cantidadDescontratar = this.cantidadDescontratar;
            
            if (tipo == 'seleccionar') {
                vue_contratos.productosAjusteSeleccionados.push(item);
            } else {
                let indiceAEliminar = vue_contratos.productosAjusteSeleccionados.indexOf(item);
                if (indiceAEliminar !== -1) {
                    vue_contratos.productosAjusteSeleccionados.splice(indiceAEliminar, 1);
                }
            }
        },

        CambiarTipo(){
            if (this.checkParcial) {
                $('#inputCantidad_' + this.idItemUI).css("display", "");
            } else {
                $('#inputCantidad_' + this.idItemUI).css("display", "none");
                this.cantidadDescontratar = 0;
            }

            this.item.descontratacionParcial = this.checkParcial;
            this.item.descontratacionTotal = this.checkTotal;

            if (this.checkParcial) {
                this.item.cantidadDescontratar = this.cantidadDescontratar;
            }else {
                this.item.cantidadDescontratar = 0;
            }
        },

        cambiarIconoFlecha() {
            this.estadoFlecha = !this.estadoFlecha;
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        CancelarAjuste(){
            let item = this.item;

            let indiceAEliminar = vue_contratos.productosAjustes.indexOf(item);
    
            if (indiceAEliminar !== -1) {
                vue_contratos.productosAjustes.splice(indiceAEliminar, 1);
            }
            
            if (vue_contratos.productosAjustes.length == 0) {
                vue_contratos.cerrarModalAjustes();
            }
            
        },

        // marcarItem(){
        //     if (this.marcar) {
        //         this.marcar = false;
        //     }else{
        //         vue_contratos.CambiarSeleccion(this.tipoItem);
        //         this.marcar = !this.marcar;
        //     }
        // }

        // marcarItem(){
        //     vue_contratos.itemSel = this.idItemUI;
        // },

        // seleccionarAdicional(){
        //     this.checkAdicional = true;
        //     this.checkCambio = false;
        // },
        
        // seleccionarCambio(){
        //     let btnvalor = $("#success-outlined").val();
        //     alert(btnvalor);
        //     $("#success-outlined").val("off");
        //     // if (this.checkCambio) {
                
        //     // }
        //     // this.checkCambio = true;
        //     // this.checkAdicional = false;

        //     // vue_contratos.itemSel = this.idItemUI;
        //     // vue_contratos.BuscarItemsRelacionados();
        // },

        SeleccionarTipo(tipo){
            if (tipo == 'adicional') {
                this.checkAdicional = true;
                this.checkCambio = false;

                vue_contratos.itemSel = this.idItemUI;
                vue_contratos.DesactivarRelacion();

            } else {
                vue_contratos.CambiarSeleccion(this.tipoItem);
                this.checkCambio = true;
                this.checkAdicional = false;

                if (this.tipoItem == 'nuevo') {
                    vue_contratos.itemSel = this.idItemUI;
                    // vue_contratos.BuscarItemsRelacionados();
                } else if (this.tipoItem == 'antiguo') {
                    vue_contratos.CambiarRelacion()
                    this.idRelacion = vue_contratos.itemSel;
                }
            }
        },

        EditarCambio(){
            this.estado = true;
            vue_contratos.itemSel = this.idItemUI;
            vue_contratos.BuscarItemEditarRelacion();
            this.checkCambio = true;
        }

    },
    computed: {
        idItemUI() {
            return this.idui;
        },
        tipoItemData(){
            return this.tipo_i
        },
        mostrarBtnCambio(){
            let validacion = vue_contratos.itemSel != "" || this.tipoItem == 'nuevo' ? true : false
            return validacion;
        }
    },
    props: [
        "item",
        "idui",
        "tipo_lista",
        "tipo_i",
    ],
    mounted() {
        this.idLinea = vue_contratos.registro.idLinea;
        this.tipoItem = this.tipoItemData
        this.idItem = this.idItemUI
    },
    template: /* vue-html */`
    <div class="" >
        <div class="card team-box" style="background-color: #ffff;" :class="{'alert-info alert-border-left': checkCambio}" :style=" !estado ? { 'background-color': '#f7f7f7' } : {}" :id="'tarjeta_radicado_'+idItemUI">
            <div class="accordion-item border-0">
                <div class="accordion-header" id="headingFour">
                    <a class="accordion-button p-2 shadow-none card-item" data-bs-toggle="collapse" :href="'#collapseFour'+idItemUI" aria-expanded="true" @click="cambiarIconoFlecha()">
                        <div class="row align-items-center team-row pt-2" style="width: 100%; margin: 0px 3% 0px">
                            <div class="row">
                                
                                <div class="col-11">
                                    <div class="row">
                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                            <strong>Item</strong>
                                            <span v-text="item.campo2">1</span>
                                        </div>
                                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9 d-flex">
                                            <strong style="margin-left: 25px">Serie</strong>
                                            <p v-text="item.campo4" class="text-truncate" style="max-width: 400px; margin-bottom: 0px">FACHADA FLOTADA SISTEMA CW50</p>
                                        </div>
                                    </div>
                                    <div class="row border-bottom-dashed border-bottom pb-2">
                                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                            <strong>Tipo</strong>
                                            <span v-text="item.campo6">FF-1:FF-2</span>
                                        </div>
                                        <div class="col-9 d-flex">
                                            <strong style="margin-left: 25px">Ubicación</strong>
                                            <p v-text="item.campo8" class="text-truncate" style="max-width: 400px; margin-bottom: 0px">Piso 3 a piso 3 parcial</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 d-flex">
                                    <a style="margin-left: 60px; margin-top: 0px; height: 25px; align-self: center">
                                        <i :id="'iconoFlecha'+idItemUI" v-bind:class="this.estadoFlecha ? 'las la-angle-up':'las la-angle-down'"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div :id="'collapseFour'+idItemUI" style="padding: 0px 5% 0px;" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                    <div class="accordion-body">
                        <div class="row" v-if="idLinea != 2">
                            <div class="col-11">
                                <div class="row">
                                    <div class="col-3">
                                        <strong>L: </strong>
                                        <span v-text="formatear_numeros(item.campo10)">4.320 X</span>
                                    </div>
                                    <div class="col-5">
                                        <strong style="margin-left:20px">Cantidad: </strong>
                                        <span v-text="formatear_numeros(item.campo14)">1</span>
                                    </div>
                                    <div class="col-4">
                                        <strong>Precio $/m2: </strong>
                                        $ <span v-text="formatear_numeros(item.campo22)"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <strong>H: </strong>
                                        <span v-text="formatear_numeros(item.campo12)">23.310</span>
                                    </div>
                                    <div class="col-5">
                                        <strong style="margin-left:20px">Saldo Cant: </strong>
                                        <span v-text="item.saldoCantidad"></span>
                                    </div>
                                    <div class="col-4">
                                        <strong>Precio Unitario: </strong>
                                        $ <span v-text=" formatear_numeros(item.campo18)"></span>
                                    </div>
                                </div>
                                <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                                    <div class="col-3">
                                        <strong>Área: </strong>
                                        <span v-text="formatear_numeros(item.campo16)">100,70</span>
                                    </div>
                                    <div class="col-5">
                                        <strong style="margin-left:20px">Saldo m2: </strong>
                                        <span v-text="item.saldoM2"></span>
                                    </div>
                                    <div class="col-4">
                                        <strong>Precio Total:</strong>
                                        $ <span v-text="formatear_numeros(item.campo20)"> </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3" v-if="idLinea != 2">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong>Descripción</strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.campo26">[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176) FIJOS Y (36)
                                    CORREDERAS TOSCANA
                                    DISEÑO
                                    (XO) CON ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                            </div>
                        </div>

                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3" v-if="idLinea == 2">
                            <div class="col-11">
                                <div class="row">
                                    <div class="col-3">
                                        <strong>Cantidad: </strong>
                                        <span v-text="formatear_numeros(item.campo14)">4.320 X</span>
                                    </div>
                                    <div class="col-3">
                                        <strong style="margin-left:20px">Saldo Cantidad: </strong>
                                        <span v-text="formatear_numeros(item.saldoCantidad)">4.320 X</span>
                                    </div>
                                    <div class="col-3">
                                        <strong>Precio Unit:  </strong>
                                        <span v-text="'$ ' + formatear_numeros(item.campo18)">1</span>
                                    </div>
                                    <div class="col-3">
                                        <strong>Precio Total: </strong>
                                        <span v-text="'$ ' + formatear_numeros(item.campo20)"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3" v-if="item.campo24">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong>Vidrio</strong>
                            </div>
                            
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.campo24">LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC, LAMINADO CRUDO INCOLORO 4MM + PVB TRASLUCENT WHITE 0.38 + INCOLORO 4MM BPM</span>
                            </div>
                        </div>
                        <div class="row border-bottom-dashed border-bottom pb-2 mb-3" v-if="item.campo28">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong>Descripción</strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.campo28">[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176) FIJOS Y (36)
                                    CORREDERAS TOSCANA
                                    DISEÑO
                                    (XO) CON ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                            </div>
                        </div>
                        <div class="row pb-2 mb-3 d-flex" v-if = "tipoItem == 'descontratacion'">

                            <div class="col-3 d-flex">
                                <div class="form-check form-switch" dir="ltr" style="padding-top 4px">
                                    <label class="form-check-label" :for="'customSwitchsizesm2' + idItemUI">Parcial</label>
                                    <input type="checkbox" class="form-check-input" :id="'customSwitchsizesm2' + idItemUI" checked="" v-model="checkParcial" @change="CambiarTipo" :disabled = "checkTotal">
                                </div>

                                <div class="form-check form-switch" dir="ltr" style="margin-left: 20px; padding-top 4px">
                                    <label class="form-check-label" :for="'customSwitchsizesm1' + idItemUI">Total</label>
                                    <input type="checkbox" class="form-check-input" :id="'customSwitchsizesm1' + idItemUI" checked="" v-model="checkTotal" @change="CambiarTipo" :disabled = "checkParcial">
                                </div>

                            </div>
                            <div class="col-9 p-0" :id="'inputCantidad_'+idItemUI" style="display: none">
                                <div class="d-flex">
                                    <strong class="mx-2" style="margin-top: 4px">Cantidad</strong>
                                    <div>
                                        <input class="form-control form-control-sm" type="number" v-model="cantidadDescontratar" @input="CambiarTipo">
                                        <small class="text-muted d-block mt-1">Cantidad a descontratar</small>
                                    </div>
                                    <div v-if="cantidadDescontratar > item.saldoCantidad">
                                        <i class="ri ri-error-warning-line align-middle fs-16 text-danger mx-3"></i>
                                        <small class="text-danger mt-1">La cantidad ingresada es superior a la disponible</small>
                                    </div>
                                    <div v-if="cantidadDescontratar < 0">
                                        <i class="ri ri-error-warning-line align-middle fs-16 text-danger mx-3"></i>
                                        <small class="text-danger mt-1">La cantidad ingresada no es válida</small>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row pb-2 mb-3 d-flex">
                            <!-- <div class="col-4">
                                <button type="button" class="btn btn-outline-success btn-sm" :class="{'active' : checkAdicional}" :id="'btn_adicional_' + idItemUI" @click="SeleccionarTipo('adicional')" v-if="tipoItem == 'nuevo' && estado == true">
                                    Adicional
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" :class="{'active' : checkCambio}" :id="'btn_cambio_' + idItemUI" @click="SeleccionarTipo('cambio')" v-if="estado == true && mostrarBtnCambio">
                                    Cambio
                                </button>
                                <button type="button" class="btn btn-outline-info btn-sm" :id="'btn_editar_' + idItemUI" @click="EditarCambio()" v-if="estado == false && tipoItem == 'nuevo'">
                                    Editar
                                </button>
                            </div> -->

                            <div class="col-6" v-if="tipoItem == 'nuevo' && estado == true">
                                <div class="card border" :class="{'border-primary': checkAdicional, 'text-muted': !checkAdicional}" style="cursor: pointer;" @click="SeleccionarTipo('adicional')">
                                    <div class="card-body" style="padding: 5px;">
                                        <div class="d-flex align-items-center">
                                            <i class="ri-add-fill align-middle fs-20" style="padding: 5px; padding-left: 20px;"></i>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12  mb-1">Adicional</p><p class="fs-12  mb-1">Click para agregar como adicional</p>
                                            </div>
                                            <div class="flex-shrink-0 align-self-start p-0" v-if="checkAdicional">
                                                <i class="text-primary ri-checkbox-circle-fill align-middle me-1 fs-14"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6" v-if="estado == true && mostrarBtnCambio">
                                <div class="card border" :class="{'border-primary': checkCambio, 'text-muted': !checkCambio}" style="cursor: pointer;" @click="SeleccionarTipo('cambio')">
                                    <div class="card-body" style="padding: 5px;">
                                        <div class="d-flex align-items-center">
                                            <i class=" ri-arrow-left-right-fill align-middle fs-20" style="padding: 5px; padding-left: 20px;"></i>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12  mb-1">Cambiar</p><p class="fs-12  mb-1">Click para cambiar el item</p>
                                            </div>
                                            <div class="flex-shrink-0 align-self-start p-0" v-if="checkCambio">
                                                <i class="text-primary ri-checkbox-circle-fill align-middle me-1 fs-14"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-6" v-if="estado == false && tipoItem == 'nuevo'">
                                <div class="card border border-primary" style="cursor: pointer; background-color: transparent" @click="EditarCambio()">
                                    <div class="card-body" style="padding: 5px;">
                                        <div class="d-flex align-items-center">
                                            <i class="ri-pencil-line align-middle fs-20" style="padding: 5px; padding-left: 20px;"></i>
                                            <div class="flex-grow-1 ms-3">
                                                <p class="text-uppercase fw-semibold fs-12  mb-1">Editar</p>
                                                <p class="fs-12  mb-1">Click para modificar el cambio</p>
                                            </div>
                                            <div class="flex-shrink-0 align-self-start p-0" v-if="checkCambio">
                                                <i class="text-primary ri-checkbox-circle-fill align-middle me-1 fs-14"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                        <div class="row pb-2 mb-3 d-flex">
                            <div class="col-3">
                                <a class="link-danger btnCancelar" href="#!" style="display: none" @click="CancelarAjuste()">
                                    <i class="fas fa-ban align-middle "></i>&nbsp;<span>Cancelar</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

`,
});