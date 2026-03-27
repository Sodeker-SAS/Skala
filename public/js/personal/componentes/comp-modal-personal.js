Vue.component("comp-modal-personal", {
    data: function () {
        return {
            registroPersonal: {
                id: "",
                identificacion: "",
                nombre: "",
                id_municipio: "",
                id_cargo: "",
                estado: "1",
            },
            btnMostrar: "",
            tiposPersona: [],
            municipios: [],
            cargos: [],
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
            this.registroPersonal.id_municipio = "";
            this.registroPersonal.id_cargo = "";
            this.registroPersonal.estado = "1";
            $("#sel_tipo").val("0").trigger("change");
            $("#sel_municipio").val(null).trigger("change");
            $("#sel_cargo").val(null).trigger("change");
            $("#sel_estado").val("1").trigger("change");
        },
        NuevoCargoPersonal() {
            if (this.btnMostrar === "ver") {
                return;
            }
            $("#modal_personal").one("hidden.bs.modal", () => {
                const ref = this.$root.$refs.compModalCargo;
                if (ref) {
                    ref.AbrirDesdePersonal();
                }
            });
            $("#modal_personal").modal("hide");
        },
        recargarCargosYSeleccionar(idCargo, callback) {
            vue_global.ajax_peticion("ObtenerDatosInicialesPersonal", null, [
                (respuesta) => {
                    this.municipios = respuesta.municipios || [];
                    this.cargos = respuesta.cargos || [];
                    const idStr =
                        idCargo != null && idCargo !== ""
                            ? String(idCargo)
                            : "";
                    this.registroPersonal.id_cargo = idStr;
                    this.$nextTick(() => {
                        $("#sel_cargo").val(idStr).trigger("change");
                        if (typeof callback === "function") {
                            callback();
                        }
                    });
                },
            ]);
        },
        InitFormulario() {
            let self = this;

            $("#sel_tipo").off("change");
            $("#sel_municipio").off("change");
            $("#sel_cargo").off("change");
            $("#sel_estado").off("change");

            $(".select2").select2({
                dropdownParent: $("#modal_personal"),
            });

            $("#sel_tipo").on("change", function () {
                self.registroPersonal.tipo = $(this).val();
            });

            $("#sel_municipio").on("change", function () {
                self.registroPersonal.id_municipio = $(this).val() || "";
            });

            $("#sel_cargo").on("change", function () {
                self.registroPersonal.id_cargo = $(this).val() || "";
            });

            $("#sel_estado").on("change", function () {
                self.registroPersonal.estado = $(this).val() || "1";
            });
        },
        ObtenerDatosInicialesPersonal() {
            vue_global.ajax_peticion("ObtenerDatosInicialesPersonal", null, [
                (respuesta) => {
                    this.municipios = respuesta.municipios || [];
                    this.cargos = respuesta.cargos || [];
                },
            ]);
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
                        if (this.registroPersonal.nombre == "" || this.registroPersonal.nombre == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Ingrese Nombre",
                            });
                            return false;
                        }
                        if (this.registroPersonal.identificacion == "" || this.registroPersonal.identificacion == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Ingrese Identificación",
                            });
                            return false;
                        }
                        if (this.registroPersonal.tipo == "" || this.registroPersonal.tipo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Seleccione un tipo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_cargo == "" || this.registroPersonal.id_cargo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Seleccione un cargo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_municipio == "" || this.registroPersonal.id_municipio == null || this.registroPersonal.id_municipio == 0) {
                            Swal.fire({
                                icon: "warning",
                                title: "¡Alerta!",
                                text: "Por favor, Seleccione una ciudad",
                            });
                            return false;
                        }

                        let registro = {
                            nombre: this.registroPersonal.nombre,
                            identificacion:
                                this.registroPersonal.identificacion,
                            tipo: tipo,
                            id_municipio:
                                this.registroPersonal.id_municipio || null,
                            id_cargo: this.registroPersonal.id_cargo || null,
                            estado: this.registroPersonal.estado,
                        };
                        vue_global.ajax_peticion("GuardarPersonal", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.tipo,
                                    title: respuesta.titulo,
                                    text: respuesta.mensaje,
                                    ...(respuesta.tipo != "warning"
                                        ? { timer: 1000 }
                                        : {}),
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
                    this.registroPersonal.id_municipio =
                        respuesta.personal.id_municipio || "";
                    this.registroPersonal.id_cargo =
                        respuesta.personal.id_cargo || "";
                    this.registroPersonal.estado =
                        respuesta.personal.estado == 0 ? "0" : "1";
                    $("#sel_tipo")
                        .val(respuesta.personal.tipo)
                        .trigger("change");
                    $("#sel_municipio")
                        .val(respuesta.personal.id_municipio)
                        .trigger("change");
                    $("#sel_cargo")
                        .val(respuesta.personal.id_cargo)
                        .trigger("change");
                    $("#sel_estado")
                        .val(this.registroPersonal.estado)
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
                        if (this.registroPersonal.nombre == "" || this.registroPersonal.nombre == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Nombre",
                            });
                            return false;
                        }
                        if (this.registroPersonal.identificacion == "" || this.registroPersonal.identificacion == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Identificación",
                            });
                            return false;
                        }
                        if (this.registroPersonal.tipo == "" || this.registroPersonal.tipo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Seleccione un tipo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_cargo == "" || this.registroPersonal.id_cargo == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Seleccione un cargo",
                            });
                            return false;
                        }
                        if (this.registroPersonal.id_municipio == "" || this.registroPersonal.id_municipio == null || this.registroPersonal.id_municipio == 0) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Seleccione una ciudad",
                            });
                            return false;
                        }
                        let registro = {
                            id: this.registroPersonal.id,
                            nombre: this.registroPersonal.nombre,
                            identificacion:
                                this.registroPersonal.identificacion,
                            tipo: tipo,
                            id_municipio:
                                this.registroPersonal.id_municipio || null,
                            id_cargo: this.registroPersonal.id_cargo || null,
                            estado: this.registroPersonal.estado || null,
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
                                        ...(respuesta.tipo != "warning"
                                            ? { timer: 1500 }
                                            : {}),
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
        this.ObtenerDatosInicialesPersonal();
        this.$nextTick(() => {
            this.InitFormulario();
        });
    },
    template: /* vue-html */ `
    <!---->
        <div class="modal fade" id="modal_personal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static">
            <div :class="['modal-dialog', this.modulo == 'menuIngresoPersonal' ? 'modal-fullscreen' : 'modal-lg']">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 id="exampleModalLabel" class="modal-title">Personal</h5>
                        <button type="button"  class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Identificación</label>
                                <input class="form-control" type="number" placeholder="Ingrese Identificación" v-model="registroPersonal.identificacion" :disabled="btnMostrar == 'ver'">
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Nombre</label>
                                <input class="form-control " placeholder="Ingrese Nombre" v-model="registroPersonal.nombre" :disabled="btnMostrar == 'ver'">
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Tipo</label>
                                <select class="form-select select2" id="sel_tipo" :disabled="btnMostrar == 'ver'">
                                    <option value="0">Empleado</option>
                                    <option value="1">Contratista</option>
                                    <option value="2">Empleado Temporal</option>
                                </select>
                            </div>
                             <div class="col-lg-6 col-12 mb-3">
                                <span v-if="btnMostrar != 'ver'" class="float-end text-decoration-underline">
                                    <button type="button" class="btn btn-sm btn-ghost-success waves-effect waves-light fs-13" @click="NuevoCargoPersonal()"><i class="fas fa-plus"></i> Nuevo</button>
                                </span>
                                <label class="label-control">Cargo</label>
                                <select class="form-select select2" id="sel_cargo" :disabled="btnMostrar == 'ver'">
                                    <option value="">Seleccione...</option>
                                    <option v-for="item in cargos" :key="'cargo_' + item.id" :value="item.id" v-text="item.descripcion"></option>
                                </select>
                            </div>
                        </div>
                        <div class="row ">
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Ciudad</label>
                                <select class="form-select select2" id="sel_municipio" :disabled="btnMostrar == 'ver'">
                                    <option value="">Seleccione...</option>
                                    <option v-for="item in municipios" :key="'municipio_' + item.id_municipio" :value="item.id_municipio" v-text="item.municipio + ' - ' + item.departamento"></option>
                                </select>
                            </div>
                            <div class="col-lg-6 col-12 mb-3">
                                <label class="label-control">Estado</label>
                                <select class="form-select select2" id="sel_estado" :disabled="btnMostrar == 'ver'">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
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
