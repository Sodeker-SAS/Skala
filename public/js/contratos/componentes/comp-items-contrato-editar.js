Vue.component("comp-items-contrato-editar", {
    data: function () {
        return {
            accionMarcar: false,
        };
    },
    methods: {
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

    },
    computed: {
        idItemUI() {
            return this.idui;
        },
    },
    props: [
        "item", 
        "idui", 
    ],
    mounted() {
        
    },
    template: /* vue-html */ `
    <div>
        <div class="card team-box" style="background-color: #fcfcfc; cursor:pointer;" :id="'tarjeta_'+idItemUI" @click="seleccionarItem()">

            <div class="card-body px-4">
                <div class="row align-items-center team-row">

                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong>Item</strong>
                            <span v-text="item.campo2">1</span>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong>Serie</strong>
                            <span v-text="item.campo4">FACHADA FLOTADA SISTEMA CW50</span>
                        </div>
                    </div>

                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong>Tipo</strong>
                            <span v-text="item.campo6">FF-1:FF-2</span>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong>Ubicación</strong>
                            <span v-text="item.campo8">Piso 3 a piso 3 parcial</span>
                        </div>
                    </div>

                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong>L</strong>
                            <span v-text="formatear_numeros(item.campo10)">4.320 X</span>
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong>H</strong>
                            <span v-text="formatear_numeros(item.campo12)">23.310</span>
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <div class="d-flex">
                                <strong class="mx-3">Cantidad</strong>
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control" id="txt_porcentaje_descuento">
                                </div>
                            </div>
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong>Área</strong>
                            <span v-text="formatear_numeros(item.campo16)">100,70</span>
                        </div>
                    </div>

                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-3">
                            <strong >Precio Unitario</strong>
                        </div>
                        <div class="col-9">
                            $ <span v-text="formatear_numeros(item.campo18)"></span>
                        </div>
                        <div class="col-3">
                            <strong>Precio total</strong>
                        </div>
                        <div class="col-3">
                            $ <span v-text="formatear_numeros(item.campo20)"> </span>
                        </div>
                        <div class="col-3">
                            <strong>Precio $/m2</strong>
                        </div>
                        <div class="col-3">
                            $ <span v-text="formatear_numeros(item.campo22)"></span>
                        </div>
                    </div>

                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong>Vidrio</strong>
                        </div>
                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                            <span v-text="item.campo24">LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC, LAMINADO
                                CRUDO INCOLORO 4MM + PVB
                                TRASLUCENT WHITE 0.38 + INCOLORO 4MM BPM</span>
                        </div>
                    </div>

                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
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

                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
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

                    <div  class="row mt-3 mb-3" style="margin: 0px; padding: 0px;">
                        <div class="col-2">
                            <a class="link-danger" href="#!" style="margin-inline: 5px; max-width: 100px"><i class="ri-delete-bin-6-line align-middle "></i>&nbsp;<span>Eliminar Item</span></a>
                        </div>
                        <div class="col-3">
                            <a class="link-info" href="#!" style="margin-inline: 5px; max-width: 100px"><i class="mdi mdi-cancel align-middle "></i>&nbsp;<span>Cancelar</span></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
`,
});