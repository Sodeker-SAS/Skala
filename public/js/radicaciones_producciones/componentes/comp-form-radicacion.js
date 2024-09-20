// Componente para generar las lineas de campos para ingresar cantidad y medidas de un item.
Vue.component("formulario-radicacion", {
    data: function () {
        return {
            registro: {
                cantidad: "",
                largo: "",
                alto: "",
                area: "",
            },
            banderaVista: "",
            //Bandera para determinar si el area ingresada es superior a la contratada por item (unidad)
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
            let largo = this.registro.largo;
            let alto = this.registro.alto;
            // Area ingresada por usuario
            let area = (largo * alto) / 1000000;
            let largoBase = this.informacionBaseItem.largo;
            let altoBase = this.informacionBaseItem.alto;
            // Area contratada en el item
            let areaContratada = (largoBase * altoBase) / 1000000;
            if (area > areaContratada) {
                this.areaSupera = true;
            } else {
                this.areaSupera = false;
            }
            //---
            let registro = {
                idItemRadicacion: this.idItemRadicacion,
                idItemDetalle: this.idItemDetalle,
                idItemContrato: this.item.idItemContrato,
                cantidad: this.registro.cantidad,
                largo: this.registro.largo,
                alto: this.registro.alto,
                area: this.registro.area,
            };
            vue_global.ajax_peticion("GuardarInfoItemDetalle", registro, [
                (respuesta) => {
                    this.cantidadProducto = respuesta.cantidadProducto;

                    this.$emit(
                        "validarSaldoItem",
                        respuesta.saldoCantidad,
                        respuesta.saldoArea
                    );
                    this.$emit(
                        "calcularTotalesItem",
                        respuesta.areaProducto,
                        respuesta.cantidadProducto
                    );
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
                        this.$emit(
                            "validarSaldoItem",
                            respuesta.saldoCantidad,
                            respuesta.saldoArea
                        );
                        this.$emit("listarDetallesItem");
                        this.$emit(
                            "calcularTotalesItem",
                            respuesta.areaProducto,
                            respuesta.cantidadProducto
                        );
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
    props: ["idui", "data", "bandera", "item"],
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
    },
    template: /* vue-html */ `
    <div>
        <div class="d-flex align-items-center mb-2" :class="{ 'alert-danger alert-border-left': areaSupera}" v-if="banderaVista != 'ver'">
            <div class="col-3" style="padding-right: 15px; margin-left: 5px">
                <!-- <label >Cantidad</label> -->
                <input class="form-control accion" placeholder="" type="number" v-model="registro.cantidad" :disabled = "!habilitarCampos">
            </div>
            <div class="col-3" style="padding-right: 15px"> 
                <!-- <label >Largo</label> -->
                <input class="form-control accion" placeholder="" type="number" v-model="registro.largo" :disabled = "!habilitarCampos">
            </div>
            <div class="col-3" style="padding-right: 15px">
                <!-- <label >Alto</label> -->
                <input class="form-control accion" placeholder="" type="number" v-model="registro.alto" :disabled = "!habilitarCampos">
            </div>
            <div class="col-3" style="padding-right: 15px">
                <div class="d-flex align-items-center">
                    <input class="form-control mr-2" placeholder="" type="number" v-model="registro.area" disabled>
                    <button class="btn btn-soft-success btn-sm" style="margin-left: 10px" @click="GuardarInfoItemDetalle()" v-if="habilitarCampos"><i class=" ri-check-line "></i></button>
                    <button class="btn btn-soft-success btn-sm" style="margin-left: 10px" @click="habilitarCampos = true" v-if="!habilitarCampos"><i class="ri-pencil-line "></i></button>
                    <button class="btn btn-soft-danger btn-sm" style="margin-left: 10px" @click="EliminarInfoItemDetalle()"><i class="ri-delete-bin-6-line "></i></button>
                </div>
            </div>
        </div>
    </div>`,
});
