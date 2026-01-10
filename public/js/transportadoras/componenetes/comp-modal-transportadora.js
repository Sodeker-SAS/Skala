Vue.component("comp-modal-transportadora", {
    data: function () {
        return {
            registro: {
                descripcion: "",
            },
        };
    },
    methods: {
        NuevaTransportadora() {
            this.registro.descripcion = "";
            $("#Modal-Transportadora").modal("show");
        },
        GuardarTransportadora() {
            if (this.registro.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese una descripción",
                });
            }
            vue_global.ajax_peticion("GuardarTransportadora", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                        let transportadora = respuesta.transportadora;
                        $("#Modal-Transportadora").modal("hide");
                        // this.ListarTransportadoras();
                        this.$emit("actualizar-transportadoras", transportadora);
                    }
                }
            ]);
        },
    },
    mounted() {
    },
    template: /* vue-html */ `
        <div class="modal fade" id="Modal-Transportadora" tabindex="-1" aria-labelledby="Modal-TransportadoraLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="Modal-TransportadoraLabel">Transportadora</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="">Descripción</label>
                                <input type="text" v-model="registro.descripcion" class="form-control" placeholder = "Ingrese descripción">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" >Cerrar</button>
                        <button id="btn_crear" type="button" class="btn btn-success btn-sm" @click="GuardarTransportadora()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    `,
});