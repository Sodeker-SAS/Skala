// Componente para generar las lineas de campos para ingresar cantidad y medidas de un item.
Vue.component("formulario-radicacion", {
    data: function () {
        return {
            registro: {
                cantidad: "",
                largo: "",
                alto: "",
                area: "",
                notas: "",
            },
            banderaVista: "",
            // Bandera para determinar si el area ingresada es superior a la contratada por item (unidad)
            // areaSupera = true -> Marca de color rojo el registro.
            areaSupera: false,
            // Se guarda la cantidad de productos radicados x item
            cantidadProducto: "",

            // Bandera para habilitar y deshabilitar los campos.
            habilitarCampos: true,
        };
    },
    methods: {
        //Funcon para guardar en la base de datos los cambios que se van realizando en la cantidad y medidas del item
        // A traves de evenyo KeyUp
        GuardarInfoItemDetalle() {  
            this.habilitarCampos = !this.habilitarCampos;

            //Toda la informacion ya esta guardada en el objeto "registro", se calcular el area primero
            //Para acumular toda la informacion.
            this.obtenerArea();

            // Se calcula el area unitaria para compararla con el area cotizada en el item
            // En caso de que el area ingresada supere la contratada, se muestra alerta en el registro.
            let largo = Number(this.registro.largo);
            let alto = Number(this.registro.alto);
            // Area ingresada por usuario
            let area = (largo * alto) / 1000000;
            let largoBase = Number(this.informacionBaseItem.largo);
            let altoBase = Number(this.informacionBaseItem.alto);
            
            if ((this.item.idLinea == 1 || this.item.idLinea == 3)) {

                // Si el item no es fachada y se radica por cantidades
                if (this.item.radicacion_metro_cuadrado == 0) {
                    let diferenciaMedidas = Number((largo - largoBase) + (alto - altoBase))
    
                    // Si se pasa de 10cm en total de medidas, marca alerta 100mm = 10cm
                    if (diferenciaMedidas > 100) {
                        this.areaSupera = true;
                    }else {
                        this.areaSupera = false;
                    }
                }else{
                    let registroRadicado = {
                        idItemContrato: this.item.idItemContrato
                    };

                    vue_global.ajax_peticion("BuscarInformacionRadicada", registroRadicado, [
                        (respuesta) => {
                            let areaRadicada = respuesta.areaRadicada;
                            // Se saca el 2% del area del item
                            let porcentajeTolerancia = parseFloat((this.informacionBaseItem.area * 0.02).toFixed(2));
                            let areaPermitida = Number(this.informacionBaseItem.area) + porcentajeTolerancia

                            // Si la suma de todas las areas es superior al area permitida para pasar marca alerta
                            if (areaRadicada > areaPermitida) {
                                this.areaSupera = true;
                            }else{
                                this.areaSupera = false;
                            }
                        }
                    ])
                }
            }


            let medidasIngresadas = {
                largo: largo,
                alto: alto,
                largoBase: largoBase,
                altoBase: altoBase
            }; 

            let registro = {
                idItemRadicacion: this.idItemRadicacion,
                idItemDetalle: this.idItemDetalle,
                idItemContrato: this.item.idItemContrato,
                cantidad: this.registro.cantidad,
                largo: this.registro.largo, 
                alto: this.registro.alto,
                area: this.registro.area,
                notas: this.registro.notas,
                tipoRadicado: "ventaneria",
            };
            vue_global.ajax_peticion("GuardarInfoItemDetalle", registro, [
                (respuesta) => {
                    this.cantidadProducto = respuesta.cantidadProducto;

                    this.$emit("validarSaldoItem",respuesta.saldoCantidad,respuesta.saldoArea);
                    this.$emit("calcularTotalesItem",respuesta.areaProducto,respuesta.cantidadProducto);

                    vue_radicacion.ListarTotalItems();
                },
            ]);
        },
        //----
        EliminarInfoItemDetalle() {
            let registro = {
                idItemDetalle: this.idItemDetalle,
                idItemRadicacion: this.idItemRadicacion,
                idItemContrato: this.item.idItemContrato,
            };
            vue_global.ajax_peticion("EliminarInfoItemDetalle", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.$emit("validarSaldoItem",respuesta.saldoCantidad,respuesta.saldoArea);
                        this.$emit("listarDetallesItem");
                        this.$emit("calcularTotalesItem",respuesta.areaProducto,respuesta.cantidadProducto);
                        vue_radicacion.ListarTotalItems();
                    }
                },
            ]);
        },
        obtenerArea() {
            let cantidad = this.registro.cantidad;
            let largo = this.registro.largo;
            let alto = this.registro.alto;
            let area = (cantidad * (largo * alto)) / 1000000;
            area = Math.round(area * 100) / 100;
            this.registro.area = area;
        },
    },
    props: ["idui", "data", "bandera", "item", "TipoUser"],
    computed: {
        idItemDetalle() {
            return this.idui;
        },
        idItemRadicacion() {
            return this.data.idItemRadicacion;
        },
        informacionItem() {
            let registro = {
                cantidad: this.data.cantidad,
                largo: this.data.largo,
                alto: this.data.alto,
                area: this.data.area,
                notas: this.data.notas,
            };
            return registro;
        },
        informacionBaseItem() {
            let registro = {
                largo: this.item.campo10,
                alto: this.item.campo12,
                area: this.item.campo16,
                saldo: this.item.saldoM2,
                cantidad: this.item.campo14,
            };
            return registro;
        },
    },
    mounted() {
        // al objeto "registro" de la data se le asignan los valores de "informacionItem"
        // Se hace por medio de las Key, ya que son iguales en los 2 objetos, se recorre y se asigna
        for (var key in this.informacionItem) {
            if (this.registro.hasOwnProperty(key)) {
                this.registro[key] = this.informacionItem[key];
            }
        }
        // -------
        // alert(this.bandera);
        this.banderaVista = this.bandera;

        if (
            this.registro.cantidad > 0 &&
            this.registro.largo > 0 &&
            this.registro.alto > 0 &&
            this.registro.area > 0
        ) {
            console.warn("deshabilitar");
            setTimeout(() => {
                this.habilitarCampos = false;
            }, 2000);
        }
    },
    template: /* vue-html */ `
    <div>
        <div class="d-flex align-items-center mb-2" :class="{ 'alert-danger alert-border-left': areaSupera}" v-if="banderaVista != 'ver'">
            <div class="col-2" style="padding-right: 15px; margin-left: 5px">
                <!-- <label >Cantidad</label> -->
                <input class="form-control accion" placeholder="" type="number" v-model="registro.cantidad" :disabled = "!habilitarCampos">
            </div>
            <div class="col-2" style="padding-right: 15px"> 
                <!-- <label >Largo</label> -->
                <input class="form-control accion" placeholder="" type="number" v-model="registro.largo" :disabled = "!habilitarCampos">
            </div>
            <div class="col-2" style="padding-right: 15px">
                <!-- <label >Alto</label> -->
                <input class="form-control accion" placeholder="" type="number" v-model="registro.alto" :disabled = "!habilitarCampos">
            </div>
            <div class="col-2" style="padding-right: 15px">
                <input class="form-control mr-2" placeholder="" type="number" v-model="registro.area" disabled>
            </div>
            <div class="col-4" style="padding-right: 15px">
                <div class="d-flex align-items-center">
                <input class="form-control accion" placeholder="" type="text" v-model="registro.notas" :disabled = "!habilitarCampos">
                    <button class="btn btn-soft-success btn-sm" style="margin-left: 10px" @click="GuardarInfoItemDetalle()" v-if="habilitarCampos"><i class=" ri-check-line "></i></button>
                    <button class="btn btn-soft-success btn-sm" style="margin-left: 10px" @click="habilitarCampos = true" v-if="!habilitarCampos"><i class="ri-pencil-line "></i></button>
                    <button class="btn btn-soft-danger btn-sm" style="margin-left: 10px" @click="EliminarInfoItemDetalle()"><i class="ri-delete-bin-6-line "></i></button>
                </div>
            </div>
        </div>
    </div>`,
});
