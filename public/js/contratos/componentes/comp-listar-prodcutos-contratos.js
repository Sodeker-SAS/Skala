Vue.component("card-listar-productos", {
    data: function () {
        return {
            // respuestasAdjuntos: [],
            registro: {},
            Tipouser: "",
        };
    },
    methods: {
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        EliminarProductoContrato(id) {
            // this.registro.id = id;
            var registro = {
                id: id,
            };
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar este registro?",
                    text: "El registro se eliminara permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "EliminarProductoContrato",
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
                                        vue_contratos.ListarProductosContratos();
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        generarBadges(cadena) {
            if (cadena == null) {
                return cadena;
            }
            var elementos = cadena.trim().split(/[;:]/);
            let resultado = "";
            elementos.forEach((elemento) => {
                resultado += `<span class="badge text-info" style="background-color: #e8f0f7"> ${elemento.trim()}</span>&nbsp;`;
            });
            return resultado;
        },
    },
    computed: {
        idSeguimientoUISeguimiento() {
            return this.idui;
        },
    },
    created() {
        this.registro = vue_contratos.registro;

        this.Tipouser = vue_contratos.Tipouser;
    },
    props: [
        "idui", //id
        "item",
    ],
    mounted() {
        // this.Listar();
    },
    template: /*vue-html*/ `
    <div class="card team-box" >
                        
            <div class="card-body px-4" v-if="registro.postVenta == 1 && item.campo2 == null">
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
                    <div  class="row" style="margin: 0px; padding: 0px;">
                    </div>
                </div>
            </div>
        
            <div class="card-body px-4" v-if="(registro.idLinea != 2 && registro.idLinea != 6 && item.campo2 != null)">
                <div class="row align-items-center team-row">
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong v-text="item.campo1">Item</strong>
                            <span v-text="item.campo2">1</span>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong v-text="item.campo3">Serie</strong>
                            <span v-text="item.campo4">FACHADA FLOTADA SISTEMA CW50</span>
                        </div>
                    </div>
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong v-text="item.campo5">Tipo</strong>
                            <span v-html="generarBadges(item.campo6)">FF-1:FF-2</span>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong  v-if="item.campo7=='Ubicacion'">Ubicación</strong>
                            <strong   v-else v-text="item.campo7">Ubicación</strong>
                            <span v-text="item.campo8">Piso 3 a piso 3 parcial</span>
                        </div>
                    </div>
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo9">Largo</strong>
                            <span v-text="formatear_numeros(item.campo10)">4.320 </span>&nbsp;<span></span>
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo11">Alto</strong>
                            <span v-text="formatear_numeros(item.campo12)">23.310</span>
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo13">Cantidad</strong>
                            <span v-text="item.campo14">1</span> 
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo15">Area</strong>
                            <span v-text="item.campo16">100,70</span>
                        </div>
                    </div>
                
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                        <div class="col-3">
                            <strong v-text="item.campo17">Precio Unitario</strong>
                        </div>
                        <div class="col-9">
                            <span >$ <span v-text="formatear_numeros(item.campo18)"> 99.745.478</span> </span>
                        </div>
                        <div class="col-3">
                            <strong v-text="item.campo19">Precio total</strong>
                        </div>
                        <div class="col-3">
                            <span>$ <span v-text="formatear_numeros(item.campo20)"> 99.745.478</span></span>
                        </div>
                        <div class="col-3">
                            <strong v-text="item.campo21">Precio $/m2</strong>
                        </div>
                        <div class="col-3">
                            <span>$ <span v-text="formatear_numeros(item.campo22)">990.529</span> </span>
                        </div>
                    </div>
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo23">Vidrio</strong>
                        </div>
                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                            <span v-text="item.campo24">LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC,
                                LAMINADO CRUDO INCOLORO 4MM + PVB TRASLUCENT WHITE
                                0.38 + INCOLORO 4MM BPM</span>
                            </div>
                    </div>
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-2">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-if="item.campo25=='Descripcion'"  >Descripción</strong>
                            <strong v-else v-text="item.campo25">Descripción</strong>
                        </div>
                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                            <span v-text="item.campo26">[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176)
                                FIJOS Y (36) CORREDERAS TOSCANA DISEÑO (XO) CON
                                ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                            </div>
                        </div>
                        <div class="row pb-2 mb-2"> 
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong  v-text="item.campo27"></strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.campo28"></span>
                            </div>
                        </div>
                        <div class="row pb-2 mb-2" v-show="item.linea_7 != null">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong ></strong>
                            </div>
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.linea_7"></span>
                            </div>
                        </div>
                        <div class="row pb-2 mb-2" v-if="item.linea_8">
                            <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                                <strong >Color</strong>
                            </div> 
                            <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                                <span v-text="item.linea_8"></span>
                            </div>
                        </div>
                    <div  class="row" style="margin: 0px; padding: 0px;">
                        <a class="link-danger" @click="EliminarProductoContrato(item.id)" href="#!"
                        style="margin-inline: 5px" v-if="Tipouser=='admin' || Tipouser == 'asesor' || Tipouser == 'contratacion'"><i
                            class="ri-delete-bin-6-line align-middle "></i>&nbsp;<span>Eliminar</span></a>
                    </div>
                </div>
            </div>
        
            <div class="card-body px-4" v-if="(registro.idLinea == 2 && item.campo2 != null) || (registro.idLinea == 6)">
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
                            <span v-text="formatear_numeros(item.campo14)">CANTIDAD</span>
                        </div>
                        <div class="col-3">
                            <strong>Precio Unit.</strong>
                            <span v-text="formatear_numeros(item.campo18)">PRECIO UNITARIO</span>
                        </div>
                        <div class="col-3">
                            <strong>Precio Total.</strong>
                            <span v-text="formatear_numeros(item.campo20)"></span>
                        </div>
                        <div class="col-1">
                            <a class="link-danger" @click="EliminarProductoContrato(item.id)" href="#!"
                            style="margin-inline: 5px" v-if="Tipouser=='admin' || Tipouser == 'asesor'">
                                <i class="ri-delete-bin-6-line align-middle"></i>&nbsp;<span></span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
    </div>
`,
});
