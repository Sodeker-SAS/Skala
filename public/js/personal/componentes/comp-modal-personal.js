Vue.component("comp-modal-personal", {
    data: function () {
        return {
            registroPersonal: {
                id: "",
                identificacion: "",
                nombre: "",
            },
            btnMostrar: "",
            tiposPersona: [],
        };
    },
    methods: {
        Nuevo() {
            $("#modal_personal").modal("show");
            this.VaciarCampos();
            this.btnMostrar = "nuevo";
        },

        VaciarCampos() {
            this.registroPersonal.identificacion = "";
            this.registroPersonal.nombre = "";
            this.registroPersonal.id = "";
            $("#sel_tipo").val("0").trigger("change");
        },

        GuardarPersonal() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea guardar este registro?",
                    text: "El registro se guardará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let tipo = $("#sel_tipo").val();
                        if (this.registroPersonal.nombre == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Ingrese Nombre",
                            });
                            return false;
                        }
                        if (this.registroPersonal.identificacion == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Ingrese Identificación",
                            });
                            return false;
                        }
                        let registro = {
                            nombre: this.registroPersonal.nombre,
                            identificacion:
                                this.registroPersonal.identificacion,
                            tipo: tipo,
                        };
                        vue_global.ajax_peticion("GuardarPersonal", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.tipo,
                                    title: respuesta.titulo,
                                    text: respuesta.mensaje,
                                    timer: 1000,
                                });
                                if (respuesta.tipo == "success") {
                                    $("#modal_personal").modal("hide"); //Cerrar modal
                                    this.VaciarCampos();
                                    switch (this.modulo) {
                                        case "Personal":
                                            vue_personal.ListarPersonal();
                                            break;
                                        case "menuIngresoPersonal":
                                            vue_menu_ingreso_personal.ListarPersonal(
                                                respuesta.id_personal
                                            );
                                            break;
                                        default:
                                            break;
                                    }
                                }
                            },
                        ]);
                    }
                });
        },

        MostrarPersonal(id, tipo) {
            this.registroPersonal.id = id;
            let registro = {
                id: id,
            };
            this.btnMostrar = tipo;
            vue_global.ajax_peticion("MostrarPersonal", registro, [
                (respuesta) => {
                    this.registroPersonal.nombre = respuesta.personal.nombre;
                    this.registroPersonal.identificacion =
                        respuesta.personal.identificacion;
                    $("#sel_tipo")
                        .val(respuesta.personal.tipo)
                        .trigger("change");
                    $("#modal_personal").modal("show"); //Abre modal
                },
            ]);
        },

        ActualizarPersonal() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro se actualizará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let tipo = $("#sel_tipo").val();
                        if (this.registroPersonal.nombre == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Nombre",
                            });
                            return false;
                        }
                        if (this.registroPersonal.identificacion == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Identificación",
                            });
                            return false;
                        }
                        let registro = {
                            id: this.registroPersonal.id,
                            nombre: this.registroPersonal.nombre,
                            identificacion:
                                this.registroPersonal.identificacion,
                            tipo: tipo,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarPersonal",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.tipo,
                                        title: respuesta.titulo,
                                        text: respuesta.mensaje,
                                        timer: 1000,
                                    });
                                    if (respuesta.tipo == "success") {
                                        $("#modal_personal").modal("hide"); //Cerrar modal
                                        this.VaciarCampos();
                                        switch (this.modulo) {
                                            case "Personal":
                                                vue_personal.ListarPersonal();
                                                break;
                                            default:
                                                break;
                                        }
                                    }
                                },
                            ]
                        );
                    }
                });
        },

        EliminarPersonal(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea guardar este registro?",
                    text: "El registro se eliminará permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion("EliminarPersonal", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.tipo,
                                    title: respuesta.titulo,
                                    text: respuesta.mensaje,
                                });
                                if (respuesta.tipo == "success") {
                                    switch (this.modulo) {
                                        case "Personal":
                                            vue_personal.ListarPersonal();
                                            break;
                                        default:
                                            break;
                                    }
                                }
                            },
                        ]);
                    }
                });
        },
        initSelect2() {
            $(".select2").select2({
                dropdownParent: $("#modal_personal"),
            });
        },
    },
    props: ["modulo"], //Todo lo que se envia desde el index
    mounted() {
        this.initSelect2();
    },
    template: /* vue-html */ `
    <!---->
        <div class="modal fade" id="modal_personal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div :class="['modal-dialog', this.modulo == 'menuIngresoPersonal' ? 'modal-fullscreen' : 'modal-md']">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 id="exampleModalLabel" class="modal-title">Personal</h5>
                        <button type="button"  class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="label-control">Identificación</label>
                                <input class="form-control" type="number" placeholder="Ingrese Identificación" v-model="registroPersonal.identificacion" :disabled="btnMostrar == 'ver'">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-12 mb-3">
                                <label class="label-control">Nombre</label>
                                <input class="form-control " placeholder="Ingrese Nombre" v-model="registroPersonal.nombre" :disabled="btnMostrar == 'ver'">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-12 mb-3">
                                <label class="label-control">Tipo</label>
                                <select class="form-select select2" id="sel_tipo" :disabled="btnMostrar == 'ver'">
                                    <option value="0">Empleado</option>
                                    <option value="1">Contratista</option>
                                    <option value="2">Empleado Temporal</option>
                                </select>
                            </div>
                        </div>
                        <!--<div class="row">
                            <div class="col-12 mb-4">
                                <div class="status-toggle modal-status d-flex justify-content-between align-items-center">
                                    <label for="customCheckbox" class="label-control">Contratista</label>
                                    <div>
                                        <input id="chk_tipo" type="checkbox" checked="checked" class="form-check-input checkbox-custom accionPersonal fs-18" v-model="registroPersonal.tipo">
                                    </div>
                                </div>
                            </div>
                        </div>-->
                    </div>
                    <div class="modal-footer">
                    <button type="button" v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" :class="['btn btn-success', this.modulo == 'menuIngresoPersonal' ? '' : 'btn-sm']" @click="GuardarPersonal()">Guardar</button>
                    <button type="button" v-if="btnMostrar == 'editar'" :class="['btn btn-success', this.modulo == 'menuIngresoPersonal' ? '' : 'btn-sm']" @click="ActualizarPersonal()">Actualizar</button>
                    <button type="button" :class="['btn btn-secondary', this.modulo == 'menuIngresoPersonal' ? '' : 'btn-sm']"  data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    `,
});
