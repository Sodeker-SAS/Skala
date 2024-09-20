Vue.component("card-items-contratos", {
    data: function () {
        return {
            accionMarcar: "",
        };
    },
    methods: {
        ElegirItemContrato() {
            // Obtener el elemento
            var tarjeta = "tarjeta_" + this.idSeguimientoUI;
            var id = this.idSeguimientoUI;
            console.log(tarjeta);
            var elemento = document.getElementById(tarjeta);
            if (this.accionMarcar == "") {
                this.accionMarcar = "marcar";
            }
            var accion = this.accionMarcar;
            switch (accion) {
                case "marcar":
                    elemento.classList.add("border-left", "border-info");
                    elemento.style.cssText = "border-left: 4px solid #b9e2f1;";
                    this.accionMarcar = "desmarcar";
                    vue_radicacion.radicados_items_seleccionados.push(id);
                    break;
                case "desmarcar":
                    // Quitar una clase
                    elemento.classList.remove("border-left", "border-info");
                    elemento.style.removeProperty("border-left");
                    this.accionMarcar = "marcar";
                    // Verificar si el número 5 existe en el array
                    if (
                        $.inArray(
                            id,
                            vue_radicacion.radicados_items_seleccionados
                        ) !== -1
                    ) {
                        // Eliminar el número 5 del array utilizando $.grep()
                        numeros = $.grep(
                            vue_radicacion.radicados_items_seleccionados,
                            function (valor) {
                                return valor !== id;
                            }
                        );
                        vue_radicacion.radicados_items_seleccionados = numeros;
                    }
                    break;
            }
        },
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
    },
    computed: {
        idSeguimientoUI() {
            return this.idui;
        },
        randomColor() {
            var randomNumber = Math.floor(Math.random() * 2) + 1;
            if (randomNumber == 1) {
                var clase = "danger";
            } else {
                var clase = "warning";
            }
            return clase;
        },
        randomColor2() {
            var randomNumber = Math.floor(Math.random() * 10) + 1;
            if (randomNumber == 1) {
                var clase = "danger";
            } else if (randomNumber == 2) {
                var clase = "success";
            } else if (randomNumber == 3) {
                var clase = "dark";
            } else if (randomNumber == 4) {
                var clase = "primary";
            } else if (randomNumber == 5) {
                var clase = "info";
            } else if (randomNumber == 6) {
                var clase = "secondary";
            } else {
                var clase = "warning";
            }
            return clase;
        },
        idLinea() {
            return this.item.idLinea;
        },
    },
    props: [
        "item", //id
        "idui",
        // "fec", //fechaCrea
        // "creador", //creador
        // "descripcion", //descripcion
        // "ext",
        // "idcli", //idCliente
        // "idcon", //idContrato
        // "idres", //idResponsable
        // "idusercrea", //idUsuarioCrea
        // "nomcli", //nombreCliente
        // "parcli", //paraCliente
        // "respo", //responsable
        // "tiposeg", //tipoSeguimiento
    ],
    mounted() {
        // this.Listar();
        // console.log("responsable" + this.responsable);
        // console.log("TipoSeguimiento: " + this.tipoSeguimiento);
        // this.idUser = vue_contratos.idUsuario;
    },
    template: /* vue-html */ `
    <div class="" @click="ElegirItemContrato()">
        <div class="card team-box" style="background-color: #fcfcfc; cursor:pointer;" :id="'tarjeta_'+idSeguimientoUI" v-if="item.formato_cotizacion != 2">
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
                            <strong>Cantidad</strong>
                            <span v-text="formatear_numeros(item.campo14)">1</span>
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
                            <span  v-text="item.campo24">LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC, LAMINADO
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
                </div>
            </div>
        </div>

        <div class="card team-box" :id="'tarjeta_'+idSeguimientoUI" style="background-color: #fcfcfc; cursor:pointer;" v-if="item.formato_cotizacion == 2">
            <div class="card-body px-4">
                <div class="row align-items-center team-row">
                    <div class="row">
                        <div class="col-1">
                            <strong >Item</strong>
                            <span v-text="item.campo2">1</span>
                        </div>
                        <div class="col-2">
                            <strong >Código</strong>
                            <span v-text="item.campo6">CODIGO ARKETIPO</span>
                        </div>
                        <div class="col-2">
                            <strong>Cantidad</strong>
                            <span v-text="item.campo14">CANTIDAD</span>
                        </div>
                        <div class="col-3">
                            <strong>Precio Unit.</strong>
                            <span v-text="formatear_numeros(item.campo18)">PRECIO UNITARIO</span>
                        </div>
                        <div class="col-3">
                            <strong>Precio Total.</strong>
                            <span v-text="formatear_numeros(item.campo20)"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="card team-box" :id="'tarjeta_'+idSeguimientoUI" style="background-color: #fcfcfc; cursor:pointer;" v-if="idLinea == 6">

            <div class="card-body px-4">
                <div class="row align-items-center team-row">
                    <div class="row">
                        <div class="col-7">
                            <strong>Descripción</strong>
                            <span v-text="item.campo4">DESCRIPCIÓN POSTVENTA</span>
                        </div>
                        <div class="col-2">
                            <strong>Cantidad</strong>
                            <span v-text="item.campo14">CANTIDAD</span>
                        </div>
                        <div class="col-3">
                            <strong>Precio Total.</strong>
                            <span v-text="item.campo20"></span>
                        </div>
                    </div>
                </div>
            </div>
        
        </div>
    </div>
`,
});
