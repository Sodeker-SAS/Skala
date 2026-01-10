Vue.component("comp-modal-conductor", {
    data: function () {
        return {
            registro: {
                id: "",
                identificacion: "",
                nombre: "",
                apellido: "",
            },
        };
    },
    methods: {
        NuevoConductor() {
            this.registro.id = "";
            this.registro.identificacion = "";
            this.registro.nombre = "";
            this.registro.apellido = "";
            $("#Modal-Conductor").modal("show");
        },
        GuardarConductor() {
            // validar que los campos identificacion, nombre y apellido no esten vacios uno por uno
            if (this.registro.identificacion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese identificación",
                });
                return;
            }
            if (this.registro.nombre == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombre",
                });
                return;
            }
            if (this.registro.apellido == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese apellido",
                });
                return;
            }

            vue_global.ajax_peticion("GuardarConductor", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                        let conductor = respuesta.conductor;
                        $("#Modal-Conductor").modal("hide");
                        this.$emit("actualizar-conductores", conductor);
                    }
                }
            ]);
        },
    },
    mounted() {
    },
    template: /* vue-html */ `
        <div class="modal fade" id="Modal-Conductor" tabindex="-1" aria-labelledby="Modal-ConductorLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="Modal-ConductorLabel">Conductor</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="">Identificación</label>
                                <input type="text" v-model="registro.identificacion" class="form-control" placeholder = "Ingrese identificación">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="">Nombre</label>
                                <input type="text" v-model="registro.nombre" class="form-control" placeholder = "Ingrese nombre">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="">Apellido</label>
                                <input type="text" v-model="registro.apellido" class="form-control" placeholder = "Ingrese apellido">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" >Cerrar</button>
                        <button id="btn_crear" type="button" class="btn btn-success btn-sm" @click="GuardarConductor()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    `,
});