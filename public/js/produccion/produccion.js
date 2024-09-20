Vue.component("card-radicado", {
    data: function () {
        return {
            estadoFecha1: 0, estadoFecha2: 0, estadoFecha3: 0, estadoFecha4: 0, estadoFecha5: 0, estadoFecha6: 0, estadoFecha7: 0,
            estadosBtn1: [
                { contenido: '+', class: 'color-btn-normal text-info', valor: "0" }, 
                { contenido: 'C', class: 'btn-success tetx-light', valor: "1"},
                { contenido: 'T', class: 'btn-info text-light', valor: "2" }, 
                { contenido: 'S', class: 'btn-warning text-light', valor: "3"},
                { contenido: 'E', class: 'btn-primary text-light', valor: "4" }, 
                { contenido: 'P', class: 'btn-danger text-light', valor: "5"},
                { contenido: 'D', class: 'btn-dark text-light', valor: "6" },
            ],
            estadosBtn2: [
                { contenido: '+', class: 'color-btn-normal text-info', valor: "0" }, 
                { contenido: 'C', class: 'btn-success tetx-light', valor: "1"},
                { contenido: 'T', class: 'btn-info text-light', valor: "2" }, 
                { contenido: 'S', class: 'btn-warning text-light', valor: "3"},
                { contenido: 'E', class: 'btn-primary text-light', valor: "4" }, 
                { contenido: 'P', class: 'btn-danger text-light', valor: "5"},
                { contenido: 'D', class: 'btn-dark text-light', valor: "6" },
            ],
            estadosBtn3: [
                { contenido: '+', class: 'color-btn-normal text-info', valor: "0" }, 
                { contenido: 'C', class: 'btn-success tetx-light', valor: "1"},
                { contenido: 'T', class: 'btn-info text-light', valor: "2" }, 
                { contenido: 'S', class: 'btn-warning text-light', valor: "3"},
                { contenido: 'E', class: 'btn-primary text-light', valor: "4" }, 
                { contenido: 'P', class: 'btn-danger text-light', valor: "5"},
                { contenido: 'D', class: 'btn-dark text-light', valor: "6" },
            ],
            estadosBtn4: [
                { contenido: '+', class: 'color-btn-normal text-info', valor: "0" }, 
                { contenido: 'C', class: 'btn-success tetx-light', valor: "1"},
                { contenido: 'T', class: 'btn-info text-light', valor: "2" }, 
                { contenido: 'S', class: 'btn-warning text-light', valor: "3"},
                { contenido: 'E', class: 'btn-primary text-light', valor: "4" }, 
                { contenido: 'P', class: 'btn-danger text-light', valor: "5"},
                { contenido: 'D', class: 'btn-dark text-light', valor: "6" },
            ],
            estadosBtn5: [
                { contenido: '+', class: 'color-btn-normal text-info', valor: "0" }, 
                { contenido: 'C', class: 'btn-success tetx-light', valor: "1"},
                { contenido: 'T', class: 'btn-info text-light', valor: "2" }, 
                { contenido: 'S', class: 'btn-warning text-light', valor: "3"},
                { contenido: 'E', class: 'btn-primary text-light', valor: "4" }, 
                { contenido: 'P', class: 'btn-danger text-light', valor: "5"},
                { contenido: 'D', class: 'btn-dark text-light', valor: "6" },
            ],
            estadosBtn6: [
                { contenido: '+', class: 'color-btn-normal text-info', valor: "0" }, 
                { contenido: 'C', class: 'btn-success tetx-light', valor: "1"},
                { contenido: 'T', class: 'btn-info text-light', valor: "2" }, 
                { contenido: 'S', class: 'btn-warning text-light', valor: "3"},
                { contenido: 'E', class: 'btn-primary text-light', valor: "4" }, 
                { contenido: 'P', class: 'btn-danger text-light', valor: "5"},
                { contenido: 'D', class: 'btn-dark text-light', valor: "6" },
            ],
            estadosBtn7: [
                { contenido: '+', class: 'color-btn-normal text-info', valor: "0" }, 
                { contenido: 'C', class: 'btn-success tetx-light', valor: "1"},
                { contenido: 'T', class: 'btn-info text-light', valor: "2" }, 
                { contenido: 'S', class: 'btn-warning text-light', valor: "3"},
                { contenido: 'E', class: 'btn-primary text-light', valor: "4" }, 
                { contenido: 'P', class: 'btn-danger text-light', valor: "5"},
                { contenido: 'D', class: 'btn-dark text-light', valor: "6" },
            ],

            diasSemana: [],
            programaciones: [],

        };
    }, 

    methods: {

        generarProgramacion(registro) {
            vue_global.ajax_peticion("GuardarProgramacionProduccion", registro, [
                (respuesta) => {

                }
            ])
        },

        verProgramaciones() {
            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoUser: null,
            }
            vue_global.ajax_peticion("VerProgramaciones", registro, [
                (respuesta) => {
                    this.programaciones = respuesta.programaciones;
                    let indiceCoincidencia = -1;

                    for (let i = 0; i < this.programaciones.length; i++) {
                        for (let j = 0; j < vue_produccion.diasSemana.length; j++) {
                            if (this.programaciones[i].fecha === vue_produccion.diasSemana[j].fechaCompleta) {

                                indiceCoincidencia = j;

                                switch (indiceCoincidencia) {
                                    case 0:
                                        this.estadoFecha1 = this.programaciones[i].tipoProgramacion;
                                        break;
                                    case 1:
                                        this.estadoFecha2 = this.programaciones[i].tipoProgramacion;
                                        break;
                                    case 2:
                                        this.estadoFecha3 = this.programaciones[i].tipoProgramacion;
                                        break;
                                    case 3:
                                        this.estadoFecha4 = this.programaciones[i].tipoProgramacion;
                                        break;
                                    case 4:
                                        this.estadoFecha5 = this.programaciones[i].tipoProgramacion;
                                        break;
                                    case 5:
                                        this.estadoFecha6 = this.programaciones[i].tipoProgramacion;
                                        break;
                                    case 6:
                                        this.estadoFecha7 = this.programaciones[i].tipoProgramacion;
                                        break;
                                }
                            }
                        }
                    }
                }
            ])
        },

        MostrarDetallesRadicado(){
            vue_produccion.MostrarRadicado(this.idRadicadoUi);
        },



        cambiarEstado1() {
            // Cambiar el estado del botón al siguiente estado circularmente
            this.estadoFecha1 = (this.estadoFecha1 + 1) % this.estadosBtn1.length;

            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoProgramacion: this.estadosBtn1[this.estadoFecha1].valor,
                fecha: this.fechas[0].fechaCompleta
            };

            this.generarProgramacion(registro);

        },

        cambiarEstado2() {
            // Cambiar el estado del botón al siguiente estado circularmente
            this.estadoFecha2 = (this.estadoFecha2 + 1) % this.estadosBtn2.length;

            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoProgramacion: this.estadosBtn1[this.estadoFecha2].valor,
                fecha: this.fechas[1].fechaCompleta
            };

            this.generarProgramacion(registro);
        },

        cambiarEstado3() {
            // Cambiar el estado del botón al siguiente estado circularmente
            this.estadoFecha3 = (this.estadoFecha3 + 1) % this.estadosBtn3.length;

            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoProgramacion: this.estadosBtn1[this.estadoFecha3].valor,
                fecha: this.fechas[2].fechaCompleta
            };

            this.generarProgramacion(registro);
        },

        cambiarEstado4() {
            // Cambiar el estado del botón al siguiente estado circularmente
            this.estadoFecha4 = (this.estadoFecha4 + 1) % this.estadosBtn4.length;

            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoProgramacion: this.estadosBtn1[this.estadoFecha4].valor,
                fecha: this.fechas[3].fechaCompleta
            };

            this.generarProgramacion(registro);
        },

        cambiarEstado5() {
            // Cambiar el estado del botón al siguiente estado circularmente
            this.estadoFecha5 = (this.estadoFecha5 + 1) % this.estadosBtn5.length;

            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoProgramacion: this.estadosBtn1[this.estadoFecha5].valor,
                fecha: this.fechas[4].fechaCompleta
            };

            this.generarProgramacion(registro);
        },

        cambiarEstado6() {
            // Cambiar el estado del botón al siguiente estado circularmente
            this.estadoFecha6 = (this.estadoFecha6 + 1) % this.estadosBtn6.length;

            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoProgramacion: this.estadosBtn1[this.estadoFecha6].valor,
                fecha: this.fechas[5].fechaCompleta
            };

            this.generarProgramacion(registro);
        },

        cambiarEstado7() {
            // Cambiar el estado del botón al siguiente estado circularmente
            this.estadoFecha7 = (this.estadoFecha7 + 1) % this.estadosBtn7.length;

            var registro = {
                idRadicado: this.idRadicadoUi,
                tipoProgramacion: this.estadosBtn1[this.estadoFecha7].valor,
                fecha: this.fechas[6].fechaCompleta
            };

            this.generarProgramacion(registro);
        },

    }, 

    computed: {

        idRadicadoUi() {
            return this.idui;
        },

        currentContent1() {
            return this.estadosBtn1[this.estadoFecha1].contenido;
        },

        currentClass1() {
            return this.estadosBtn1[this.estadoFecha1].class;
        },

        currentContent2() {
            return this.estadosBtn2[this.estadoFecha2].contenido;
        },

        currentClass2() {
            return this.estadosBtn2[this.estadoFecha2].class;
        },
        currentContent3() {
            return this.estadosBtn3[this.estadoFecha3].contenido;
        },

        currentClass3() {
            return this.estadosBtn3[this.estadoFecha3].class;
        },
        currentContent4() {
            return this.estadosBtn4[this.estadoFecha4].contenido;
        },

        currentClass4() {
            return this.estadosBtn4[this.estadoFecha4].class;
        },
        currentContent5() {
            return this.estadosBtn5[this.estadoFecha5].contenido;
        },

        currentClass5() {
            return this.estadosBtn5[this.estadoFecha5].class;
        },
        currentContent6() {
            return this.estadosBtn6[this.estadoFecha6].contenido;
        },

        currentClass6() {
            return this.estadosBtn6[this.estadoFecha6].class;
        },
        currentContent7() {
            return this.estadosBtn7[this.estadoFecha7].contenido;
        },

        currentClass7() {
            return this.estadosBtn7[this.estadoFecha7].class;
        },

        fechas() {
            return vue_produccion.diasSemana;
        },

    },


    props: [
        "idui",
        "item",
    ],



    mounted() {
        this.verProgramaciones();
    },



    template: `
    
    <div class="">
        <div class="row border-bottom pb-2 pt-2 card--">
            <div class="col-2">
                <div class="flex-grow-1 overflow-hidden">
                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" @click="MostrarDetallesRadicado()" v-text="item.consecutivo"> ------- CODIGO --------- </h5>
                    <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra">    -------- OBRA ---------    </p>
                </div>
            </div> 
                
            <div class="col-1 align-items-center">
                <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase" v-text="item.fechaCrea"> --------- FECHA RADICACION ------- </p>
            </div>
            
            <div class="col-1 align-items-center">
                <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase" v-text="item.fecha_ok_tecnico"> --------- FECHA INGENIERIA ---------- </p>
            </div>
                
            <div class="col-1 align-items-center">
                <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase" v-text="item.fecha_ok_ingenieria"> --------- FECHA PLANTA --------------- </p>
            </div>

            <div class="col-1" style="padding: 0px">
                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase" v-text=" '$ ' + item.valorRadicado"> ---------- VALOR RADICADO ----------- </p>
            </div>

            <div class="col-1 align-items-center" style="padding: 0px">
                <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase" v-text="item.linea"> ----------- LINEA ------------- </p>
            </div>

            <div class="col-5">
                <div class="d-flex justify-content-between">
                    <a ><i class=" ri-arrow-left-s-line fs-16 me-1 align-top" style="color: transparent"></i></a>
                    <button :id="this.idRadicadoUi + '/' + this.fechas[0].fechaCompleta" type="button" class="btn btn-icon" :class="currentClass1" @click="cambiarEstado1" style="margin-left: 10px">{{currentContent1}}</button>

                    <button :id="this.idRadicadoUi + '/' + this.fechas[1].fechaCompleta" type="button" class="btn btn-icon" :class="currentClass2" @click="cambiarEstado2" style="margin-">{{currentContent2}}</button>

                    <button :id="this.idRadicadoUi + '/' + this.fechas[2].fechaCompleta" type="button" class="btn btn-icon" :class="currentClass3" @click="cambiarEstado3" style="margin-">{{currentContent3}}</button>

                    <button :id="this.idRadicadoUi + '/' + this.fechas[3].fechaCompleta" type="button" class="btn btn-icon" :class="currentClass4" @click="cambiarEstado4" style="margin-">{{currentContent4}}</button>

                    <button :id="this.idRadicadoUi + '/' + this.fechas[4].fechaCompleta" type="button" class="btn btn-icon" :class="currentClass5" @click="cambiarEstado5" style="margin-">{{currentContent5}}</button>

                    <button :id="this.idRadicadoUi + '/' + this.fechas[5].fechaCompleta" type="button" class="btn btn-icon" :class="currentClass6" @click="cambiarEstado6" style="margin-">{{currentContent6}}</button>

                    <button :id="this.idRadicadoUi + '/' + this.fechas[6].fechaCompleta" type="button" class="btn btn-icon" :class="currentClass7" @click="cambiarEstado7" style="margin-right: 10px">{{currentContent7}}</button>
                    <a class="d-flex" style="margin-right: 5px"><i class="mdi mdi-lock-outline fs-13 me-1" style="align-self: center;color: #8a817c"></i></a>
                </div>
            </div>

        </div>



    </div>

    
`,
});

Vue.component("card-items-radicados", {
    data: function () {
        return {
            accionMarcar: "",
            registro: {
                id: "",
                cantidad: "",
                largo: "",
                alto: "",
                ancho: "",
                area: "",
            },
            botonMostrar: "",
            vidriosVista: "",
        };
    },
    methods: {

        milesNumerosConDecimales(numero) {
            if (numero == "" || numero == null || numero == undefined) {
                return numero;
            }
            array = numero.split(".");
            var parte1 = array[0];
            var parte2 = array[1];
            if (parte1 != 0 && parte1 != null) {
                parte1 = parte1
                    .toString()
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
            } else if (numero == 0) {
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
                // return parte1+','+parte2;
            } else {
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
            }
        },

        ListarVidriosItem() {
            var id_item = this.idSeguimientoUI;

            var registro = {
                idRadicado: vue_produccion.registroRadicadoData.idRadicado,
                idItem: id_item,
            };

            vue_global.ajax_peticion("ListarVidriosItems", registro, [
                (respuesta) => {
                    console.log(respuesta.VidriosSeleccionados);
                    this.vidriosVista = respuesta.VidriosSeleccionados;
                },
            ]);
        },
    },
    computed: {
        idSeguimientoUI() {
            return this.idui;
        },
    },
    props: [
        "item", //id
        "idui",
    ],
    mounted() {
        this.ListarVidriosItem();
    },
    template: `
    <div class="" >
        <div class="card team-box" style="background-color: #fcfcfc;" :id="'tarjeta_radicado_'+idSeguimientoUI">
            <div class="card-body px-4">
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
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong v-text="item.campo5">Tipo</strong>
                            <span v-text="item.campo6">FF-1:FF-2</span>
                        </div>
                        <div class="col-xs-6 col-sm-6 col-md-6 col-lg-6">
                            <strong v-text="item.campo7">Ubicación</strong>
                            <span v-text="item.campo8">Piso 3 a piso 3 parcial</span>
                        </div>
                    </div>
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo9">Largo</strong>
                            <span v-text="item.campo10">4.320 X</span>
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo11">Alto</strong>
                            <span v-text="item.campo12">23.310</span>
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
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-3">
                            <strong >Precio Unitario</strong>
                        </div>
                        <div class="col-9">
                        $ <span v-text=" milesNumerosConDecimales(item.campo18)"></span>
                        </div>
                        <div class="col-3">
                            <strong>Precio total</strong>
                        </div>
                        <div class="col-3">
                            $ <span v-text=" milesNumerosConDecimales(item.campo20)"> </span>
                        </div>
                        <div class="col-3">
                            <strong  v-text="item.campo21">Precio $/metros</strong>
                        </div>
                        <div class="col-3">
                        $ <span v-text="milesNumerosConDecimales(item.campo22)"></span>
                        </div>
                    </div>
                    <div class="row border-bottom-dashed border-bottom pb-2 mb-3">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong v-text="item.campo23">Vidrio</strong>
                        </div>
                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                            <span  v-text="vidriosVista">LAMINADO CRUDO 4MM INC + PVB 0.38 INC + 4MM INC, LAMINADO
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
                            <strong  v-text="item.campo27">Descripción</strong>
                        </div>
                        <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                            <span v-text="item.campo28">[4270X52112] FACHADA FLOTADA SERIE CW50 CON (176) FIJOS Y (36)
                                CORREDERAS TOSCANA
                                DISEÑO
                                (XO) CON ENGANCHE SENCILLO CINTA X UNA CARA Y ASEO</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong>Cantidad</strong>
                            <span v-text="item.cantidad" style="margin-left: 10px">4.320 X</span>
                        </div>
                        <div class="col-xs-3 col-sm-3 col-md-3 col-lg-3">
                            <strong>Largo</strong>
                            <span v-text="item.largo" style="margin-left: 10px">23.310</span>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                            <strong>Alto</strong>
                            <span v-text="item.alto" style="margin-left: 10px">1</span>
                        </div>
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                            <strong>Ancho</strong>
                            <span v-text="item.ancho" style="margin-left: 10px">100,70</span>
                        </div>
                        
                        <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
                            <strong>Area</strong>
                            <span v-text="item.area" style="margin-left: 10px">100,70</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
`,
});


var vue_produccion = new Vue({
    el: "#app",
    data: {

        radicados: [],
        diasSemana: [],
        itemsContratosRadicados: [],
        adjuntosRadicado: [],
        adjuntosContrato: [],

        formatoMesData: this.mesActual,

        registroRadicadoData: {
            cliente: "",
            obra: "",
            asesor: "",
            medidoPor: "",
            valor: "",
            municipio: "",
            linea: "",
            codigoRadicado: "",
            descripcion: "",
            fechaRadicacion: "0000-00-00",
            idRadicado: "",
        },

    },

    computed: {

    },

    methods: {



        volverMain(){
            $("#div_lista_radicados").css("display", "");
            $("#div_detalles_vista").css("display", "none");
        },

        formatoMes(fecha) {
            const meses = [
                "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
                "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
            ];

            const partesFecha = fecha.split("-"); // Dividir la fecha en partes

            const mesNumero = parseInt(partesFecha[1]) - 1; // Restar 1 porque los meses en JavaScript comienzan en 0
            const anio = partesFecha[0];


            // Construir el texto de la fecha en el formato "Junio 2023"
            const fechaTexto = `${meses[mesNumero]} ${anio}`;

            this.formatoMesData = fechaTexto;
        },





        obtenerMesMayorRepetido(fechas) {
            const meses = {}; // Objeto para contar las fechas por mes

            // Recorrer el array de fechas
            for (let fecha of fechas) {
                const mes = fecha.slice(5, 7); // Extraer el mes de la fecha

                if (meses[mes]) {
                    meses[mes]++; // Incrementar el contador si el mes ya existe en el objeto
                } else {
                    meses[mes] = 1; // Inicializar el contador si es la primera vez que se encuentra el mes
                }
            }

            let mesMayorRepetido = "";
            let cantidadMayorRepetido = 0;

            // Encontrar el mes con la mayor cantidad de fechas repetidas
            for (let mes in meses) {
                if (meses[mes] > cantidadMayorRepetido) {

                    cantidadMayorRepetido = meses[mes];
                    mesMayorRepetido = mes;
                }

            }
            console.log(mesMayorRepetido);
            return mesMayorRepetido;
        }, 





        ListarRadicadosPendientes() {
            vue_global.ajax_peticion("ListarRadicadosPendientesProgramacion", null, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {

                        this.radicados = respuesta.radicadosPendientes;

                        if (this.radicados.length > 0 || this.radicados.length == 0 ) {
                            setTimeout(() => {
                                $("#layout-wrapper").css("display", "");
                                $("#cargando-skala").css("display", "none");
                            }, 1000);
                        }
                    }
                }
            ])
        },





        obtenerDiasSemana() {
            const hoy = new Date();
            const diaSemanaActual = hoy.getDay(); // 0: Domingo, 1: Lunes, ..., 6: Sábado

            for (let i = 0; i < 7; i++) {
                const dia = new Date(hoy);
                const diasDesdeHoy = i - diaSemanaActual;
                dia.setDate(hoy.getDate() + diasDesdeHoy);

                // Obtener el número del día con "0" a la izquierda si es de 1 dígito
                const numeroDia = dia.getDate().toString().padStart(2, '0');

                // Obtener la fecha completa en formato "0000-00-00"
                const fechaCompleta = `${dia.getFullYear()}-${(dia.getMonth() + 1).toString().padStart(2, '0')}-${numeroDia}`;

                // Agregar el objeto al array
                this.diasSemana.push({ numeroDia, fechaCompleta });
            }

            var mesData = this.obtenerMesMayorRepetido(this.diasSemana.map((item) => item.fechaCompleta));

            const reemplazarMes = (fecha, nuevoMes) => fecha.replace(/-\d{2}-/, `-${nuevoMes}-`);
            var nuevaFecha = reemplazarMes(this.diasSemana[0].fechaCompleta, mesData)
            console.log("nueva fecha -> " + nuevaFecha);
            this.formatoMes(nuevaFecha);
        },






        obtenerDiasSemanaAnteriorDespues(tipo) {
            this.radicados = []
            const diaReferencia = new Date(this.diasSemana[0].fechaCompleta)

            if (tipo == "anterior") {
                diaReferencia.setDate(diaReferencia.getDate() - 4)
            } else if (tipo == "siguiente") {
                diaReferencia.setDate(diaReferencia.getDate() + 8)
            }

            this.diasSemana = [];

            const diaSemanaActual = diaReferencia.getDay(); // 0: Domingo, 1: Lunes, ..., 6: Sábado

            for (let i = 0; i < 7; i++) {
                const dia = new Date(diaReferencia);
                const diasDesdeHoy = i - diaSemanaActual;
                dia.setDate(diaReferencia.getDate() + diasDesdeHoy);

                // Obtener el número del día con "0" a la izquierda si es de 1 dígito
                const numeroDia = dia.getDate().toString().padStart(2, '0');

                // Obtener la fecha completa en formato "0000-00-00"
                const fechaCompleta = `${dia.getFullYear()}-${(dia.getMonth() + 1).toString().padStart(2, '0')}-${numeroDia}`;

                // Agregar el objeto al array
                this.diasSemana.push({ numeroDia, fechaCompleta });
            }
            this.ListarRadicadosPendientes();

            var mesData = this.obtenerMesMayorRepetido(this.diasSemana.map((item) => item.fechaCompleta));

            const reemplazarMes = (fecha, nuevoMes) => fecha.replace(/-\d{2}-/, `-${nuevoMes}-`);
            var nuevaFecha = reemplazarMes(this.diasSemana[0].fechaCompleta, mesData)
            console.log("nueva fecha -> " + nuevaFecha);
            this.formatoMes(nuevaFecha);
        },





        formatearFechas(fecha) {
            var date = new Date(fecha);

            var options = { day: "2-digit", month: "short", year: "numeric" };
            var formatoFecha = new Intl.DateTimeFormat("en-US", options).format(
                date
            );

            return formatoFecha;
        },







        MostrarRadicado(id) {

            $("#div_detalles_vista").css("visibility", "visible");
            $("#div_lista_radicados").css("display", "none");
            $("#div_detalles_vista").css("display", "");
            
            var registro = {
                id: id
            };

            vue_global.ajax_peticion("MostrarRadicado", registro, [
                (respuesta) => {

                    for (var key in respuesta.radicadoData) {
                        if (this.registroRadicadoData.hasOwnProperty(key)) {
                            if (key === "fechaRadicacion") {
                                var fechaFormateada = this.formatearFechas(
                                    respuesta.radicadoData[key]
                                );
                                this.registroRadicadoData[key] =
                                    fechaFormateada;
                            } else {
                                this.registroRadicadoData[key] =
                                    respuesta.radicadoData[key];
                            }
                        }
                    }
                },
            ]);
            setTimeout(() => {
                this.ListarItemsRadicado();
            }, 1500);
        },






        ListarItemsRadicado() {
            
            this.itemsContratosRadicados = [];

            var registro = {
                idRadicado: this.registroRadicadoData.idRadicado,
            };
            vue_global.ajax_peticion("ListarItemsRadicado", registro, [
                (respuesta) => {
                    this.itemsContratosRadicados = respuesta.itemsRadicado;
                },
            ]);
        },




        ListarArchivosRadicacionXTipoDocumento(tipo) {
            var idRadicado = this.registroRadicadoData.idRadicado;
            var registro = {
                idRadicado: idRadicado,
                tipo: tipo,
            };

            vue_global.ajax_peticion(
                "ListarArchivosRadicacionXTipoDocumento",
                registro,
                [
                    (respuesta) => {

                        $("#folderlist-data").css("display", "none");
                        $("#div_archivos_datos").css("display", "");

                        this.adjuntosContrato = respuesta.listarAdjuntosContrato;
                        this.adjuntosRadicado = [];
                    },
                ]
            );
        },

        volverCarpetasArchivos() {
            $("#div_archivos_datos").css("display", "none");
            $("#folderlist-data").css("display", "");
        },






        ListarArchivosRadicacionesXtipodocumento(tipo) {
            var idRadicado = this.registroRadicadoData.idRadicado;
            var registro = {
                idRadicado: idRadicado,
                tipo: tipo,
            };

            vue_global.ajax_peticion(
                "ListarArchivosRadicacionesXtipodocumento",
                registro,
                [
                    (respuesta) => {
                        $("#folderlist-data").css("display", "none");
                        $("#div_archivos_datos").css("display", "");
                        this.adjuntosContrato = [];
                        this.adjuntosRadicado =
                            respuesta.listarAdjuntosRadicado;
                    },
                ]
            );
        },






        
    },


    mounted() {
        this.ListarRadicadosPendientes();
        this.obtenerDiasSemana()
    }


});











// // alert("entro")
// const daysContainer = document.querySelector(".days");
// const nextBtn = document.querySelector(".next-btn");
// const prevBtn = document.querySelector(".prev-btn");
// const month = document.querySelector(".month");
// const todayBtn = document.querySelector(".today-btn");
// let selectedDays = [];

// const months = [
//     "Enero",
//     "Febrero",
//     "Marzo",
//     "Abril",
//     "Mayo",
//     "Junio",
//     "Julio",
//     "Agosto",
//     "Septiembre",
//     "Octubre",
//     "Noviembre",
//     "Diciembre",
// ];

// const days = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];

// const date = new Date();
// let currentMonth = date.getMonth();
// let currentYear = date.getFullYear();

// function renderCalendar() {
//     date.setDate(1);
//     const firstDay = new Date(currentYear, currentMonth, 1);
//     const lastDay = new Date(currentYear, currentMonth + 1, 0);
//     const lastDayIndex = lastDay.getDay();
//     const lastDayDate = lastDay.getDate();
//     const prevLastDay = new Date(currentYear, currentMonth, 0);
//     const prevLastDayDate = prevLastDay.getDate();
//     const nextDays = 7 - lastDayIndex - 1;

//     month.innerHTML = `${months[currentMonth]} ${currentYear}`;

//     let daysHTML = "";

//     for (let x = firstDay.getDay(); x > 0; x--) {
//         daysHTML += `<div class="day prev">${prevLastDayDate - x + 1}</div>`;
//     }


//     for (let i = 1; i <= lastDayDate; i++) {
//         if (
//             i === new Date().getDate() &&
//             currentMonth === new Date().getMonth() &&
//             currentYear === new Date().getFullYear()
//         ) {
//             if (selectedDays.includes(i)) {
//                 daysHTML += `<div class="day today selected" id="${i + '-' + currentMonth + '-' + currentYear}">${i}</div>`;
//             } else {
//                 daysHTML += `<div class="day today" id="${i + '-' + currentMonth + '-' + currentYear}">${i}</div>`;
//             }
//         } else {
//             if (selectedDays.includes(i)) {
//                 daysHTML += `<div class="day selected" id="${i + '-' + currentMonth + '-' + currentYear}">${i}</div>`;
//             } else {
//                 daysHTML += `<div class="day" id="${i + '-' + currentMonth + '-' + currentYear}">${i}</div>`;
//             }
//         }
//     }

//     for (let j = 1; j <= nextDays; j++) {
//         daysHTML += `<div class="day next">${j}</div>`;
//     }

//     daysContainer.innerHTML = daysHTML;

//     hideTodayBtn();
// }

// renderCalendar();

// nextBtn.addEventListener("click", () => {
//     currentMonth++;
//     if (currentMonth > 11) {
//         currentMonth = 0;
//         currentYear++;
//     }
//     renderCalendar();
// });

// prevBtn.addEventListener("click", () => {
//     currentMonth--;
//     if (currentMonth < 0) {
//         currentMonth = 11;
//         currentYear--;
//     }
//     renderCalendar();
// });

// todayBtn.addEventListener("click", () => {
//     currentMonth = date.getMonth();
//     currentYear = date.getFullYear();
//     renderCalendar();
// });

// daysContainer.addEventListener("click", (event) => {
//     const selectedDay = event.target;
//     if (selectedDay.classList.contains("day")) {
//         const dayNumber = parseInt(selectedDay.textContent);
//         if (selectedDays.includes(dayNumber)) {
//             selectedDays = selectedDays.filter((day) => day !== dayNumber);
//             selectedDay.classList.remove("selected");
//         } else {
//             selectedDays.push(dayNumber);
//             selectedDay.classList.add("selected");
//         }
//     }
// });

// function hideTodayBtn() {
//     if (
//         currentMonth === new Date().getMonth() &&
//         currentYear === new Date().getFullYear() &&
//         selectedDays.length === 0
//     ) {
//         todayBtn.style.display = "none";
//     } else {
//         todayBtn.style.display = "flex";
//     }
// }

// document.addEventListener("DOMContentLoaded", () => {
//     const days = document.querySelectorAll(".day");
//     const year = 2023;
//     const month = 5; // Junio (los meses se indexan desde 0, por lo que 5 representa junio)

//     days.forEach((day) => {
//         const dayNumber = parseInt(day.textContent);
//         if (
//             dayNumber === 28 &&
//             currentMonth === month &&
//             currentYear === year
//         ) {
//             selectedDays.push(dayNumber);
//             day.classList.add("selected");
//         }
//         if (
//             dayNumber === 29 &&
//             currentMonth === month &&
//             currentYear === year
//         ) {
//             selectedDays.push(dayNumber);
//             day.classList.add("selected");
//         }
//         if (
//             dayNumber === 30 &&
//             currentMonth === month &&
//             currentYear === year
//         ) {
//             selectedDays.push(dayNumber);
//             day.classList.add("selected");
//         }
//     });
// });