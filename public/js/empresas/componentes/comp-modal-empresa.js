Vue.component("comp-modal-empresa", {
    data: function () {
        return {
            registroEmpresa: {
                id: "",
                descripcion: "",
                estado: "1",
            },
            btnMostrar: "",
            OrigenDesdePersonal: false,
        };
    },
    props: ["modulo"],
    methods: {
        Nuevo() {
            this.OrigenDesdePersonal = false;
            this.VaciarCampos();
            this.btnMostrar = "nuevo";
            $("#modal_empresa").modal("show");
            this.syncSelectEstado();
        },
        AbrirDesdePersonal() {
            this.OrigenDesdePersonal = true;
            this.VaciarCampos();
            this.btnMostrar = "nuevo";
            $("#modal_empresa").modal("show");
            this.syncSelectEstado();
        },
        VaciarCampos() {
            this.registroEmpresa.id = "";
            this.registroEmpresa.descripcion = "";
            this.registroEmpresa.estado = "1";
        },
        syncSelectEstado() {
            this.$nextTick(() => {
                const v =
                    this.registroEmpresa.estado == 0 ||
                    this.registroEmpresa.estado === "0"
                        ? "0"
                        : "1";
                $("#sel_estado_empresa").val(v).trigger("change");
            });
        },
        CerrarModalEmpresa() {
            const volverAPersonal = this.OrigenDesdePersonal;
            this.OrigenDesdePersonal = false;
            $("#modal_empresa").one("hidden.bs.modal", () => {
                if (volverAPersonal) {
                    $("#modal_personal").modal("show");
                }
            });
            $("#modal_empresa").modal("hide");
        },
        MostrarEmpresa(id, tipo) {
            this.OrigenDesdePersonal = false;
            this.registroEmpresa.id = id;
            this.btnMostrar = tipo;
            vue_global.ajax_peticion("MostrarEmpresa", { id: id }, [
                (respuesta) => {
                    this.registroEmpresa.descripcion =
                        respuesta.empresa.descripcion || "";
                    const est = respuesta.empresa.estado;
                    this.registroEmpresa.estado =
                        est == 0 || est === "0" ? "0" : "1";
                    $("#modal_empresa").modal("show");
                    this.syncSelectEstado();
                },
            ]);
        },
        GuardarEmpresa() {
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
                    if (!result.isConfirmed) {
                        return;
                    }
                    const desc = (this.registroEmpresa.descripcion || "").trim();
                    if (!desc) {
                        Swal.fire({
                            icon: "warning",
                            title: "¡Alerta!",
                            text: "Por favor, ingrese la descripción de la empresa",
                        });
                        return;
                    }
                    vue_global.ajax_peticion(
                        "GuardarEmpresa",
                        {
                            descripcion: desc,
                            estado: this.registroEmpresa.estado,
                        },
                        [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.tipo,
                                    title: respuesta.titulo,
                                    text: respuesta.mensaje,
                                    ...(respuesta.tipo != "warning"
                                        ? { timer: 1000 }
                                        : {}),
                                });
                                if (respuesta.tipo !== "success") {
                                    return;
                                }
                                const desdePersonal = this.OrigenDesdePersonal;
                                const idNuevo = respuesta.id_empresa;
                                this.OrigenDesdePersonal = false;
                                $("#modal_empresa").one("hidden.bs.modal", () => {
                                    if (
                                        desdePersonal &&
                                        this.$root.$refs.compModalPersonal
                                    ) {
                                        this.$root.$refs.compModalPersonal.recargarEmpresasYSeleccionar(
                                            idNuevo,
                                            () => {
                                                $("#modal_personal").modal(
                                                    "show"
                                                );
                                            }
                                        );
                                    } else if (
                                        this.modulo === "Empresas" &&
                                        typeof vue_empresas !== "undefined"
                                    ) {
                                        vue_empresas.ListarEmpresas();
                                    }
                                    this.VaciarCampos();
                                });
                                $("#modal_empresa").modal("hide");
                            },
                        ]
                    );
                });
        },
        ActualizarEmpresa() {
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
                    if (!result.isConfirmed) {
                        return;
                    }
                    const desc = (this.registroEmpresa.descripcion || "").trim();
                    if (!desc) {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, ingrese la descripción de la empresa",
                        });
                        return;
                    }
                    vue_global.ajax_peticion(
                        "ActualizarEmpresa",
                        {
                            id: this.registroEmpresa.id,
                            descripcion: desc,
                            estado: this.registroEmpresa.estado,
                        },
                        [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.tipo,
                                    title: respuesta.titulo,
                                    text: respuesta.mensaje,
                                    ...(respuesta.tipo != "warning"
                                        ? { timer: 1000 }
                                        : {}),
                                });
                                if (respuesta.tipo === "success") {
                                    $("#modal_empresa").modal("hide");
                                    this.VaciarCampos();
                                    if (
                                        this.modulo === "Empresas" &&
                                        typeof vue_empresas !== "undefined"
                                    ) {
                                        vue_empresas.ListarEmpresas();
                                    }
                                }
                            },
                        ]
                    );
                });
        },
        EliminarEmpresa(id) {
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
                    text: "El registro se eliminará permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (!result.isConfirmed) {
                        return;
                    }
                    vue_global.ajax_peticion("EliminarEmpresa", { id: id }, [
                        (respuesta) => {
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                            });
                            if (
                                respuesta.tipo === "success" &&
                                typeof vue_empresas !== "undefined"
                            ) {
                                vue_empresas.ListarEmpresas();
                            }
                        },
                    ]);
                });
        },
    },
    mounted() {
        const self = this;
        this.$nextTick(() => {
            $("#sel_estado_empresa").select2({
                dropdownParent: $("#modal_empresa"),
            });
            $("#sel_estado_empresa").on("change", function () {
                self.registroEmpresa.estado = $(this).val() || "1";
            });
        });
    },
    template: /* vue-html */ `
        <div class="modal fade" id="modal_empresa" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title">Empresa</h5>
                        <button type="button" class="btn btn-close" @click="CerrarModalEmpresa" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="label-control">Descripción</label>
                                <input class="form-control text-uppercase" type="text" placeholder="Descripción de la empresa" v-model="registroEmpresa.descripcion" :disabled="btnMostrar == 'ver'">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-control">Estado</label>
                                <select class="form-select select2" id="sel_estado_empresa" :disabled="btnMostrar == 'ver'">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" class="btn btn-success btn-sm" @click="GuardarEmpresa()">Guardar</button>
                        <button type="button" v-if="btnMostrar == 'editar'" class="btn btn-success btn-sm" @click="ActualizarEmpresa()">Actualizar</button>
                        <button type="button" class="btn btn-secondary btn-sm" @click="CerrarModalEmpresa">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    `,
});
