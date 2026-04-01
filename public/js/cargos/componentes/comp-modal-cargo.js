Vue.component("comp-modal-cargo", {
    data: function () {
        return {
            registroCargo: {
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
            $("#modal_cargo").modal("show");
            this.syncSelectEstado();
        },
        AbrirDesdePersonal() {
            this.OrigenDesdePersonal = true;
            this.VaciarCampos();
            this.btnMostrar = "nuevo";
            $("#modal_cargo").modal("show");
            this.syncSelectEstado();
        },
        VaciarCampos() {
            this.registroCargo.id = "";
            this.registroCargo.descripcion = "";
            this.registroCargo.estado = "1";
        },
        syncSelectEstado() {
            this.$nextTick(() => {
                const v =
                    this.registroCargo.estado == 0 ||
                    this.registroCargo.estado === "0"
                        ? "0"
                        : "1";
                $("#sel_estado_cargo").val(v).trigger("change");
            });
        },
        CerrarModalCargo() {
            const volverAPersonal = this.OrigenDesdePersonal;
            this.OrigenDesdePersonal = false;
            $("#modal_cargo").one("hidden.bs.modal", () => {
                if (volverAPersonal) {
                    $("#modal_personal").modal("show");
                }
            });
            $("#modal_cargo").modal("hide");
        },
        MostrarCargo(id, tipo) {
            this.OrigenDesdePersonal = false;
            this.registroCargo.id = id;
            this.btnMostrar = tipo;
            vue_global.ajax_peticion("MostrarCargo", { id: id }, [
                (respuesta) => {
                    this.registroCargo.descripcion =
                        respuesta.cargo.descripcion || "";
                    const est = respuesta.cargo.estado;
                    this.registroCargo.estado =
                        est == 0 || est === "0" ? "0" : "1";
                    $("#modal_cargo").modal("show");
                    this.syncSelectEstado();
                },
            ]);
        },
        GuardarCargo() {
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
                    const desc = (this.registroCargo.descripcion || "").trim();
                    if (!desc) {
                        Swal.fire({
                            icon: "warning",
                            title: "¡Alerta!",
                            text: "Por favor, ingrese la descripción del cargo",
                        });
                        return;
                    }
                    vue_global.ajax_peticion(
                        "GuardarCargo",
                        {
                            descripcion: desc,
                            estado: this.registroCargo.estado,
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
                                const idNuevo = respuesta.id_cargo;
                                this.OrigenDesdePersonal = false;
                                $("#modal_cargo").one("hidden.bs.modal", () => {
                                    if (
                                        desdePersonal &&
                                        this.$root.$refs.compModalPersonal
                                    ) {
                                        this.$root.$refs.compModalPersonal.recargarCargosYSeleccionar(
                                            idNuevo,
                                            () => {
                                                $("#modal_personal").modal(
                                                    "show"
                                                );
                                            }
                                        );
                                    } else if (
                                        this.modulo === "Cargos" &&
                                        typeof vue_cargos !== "undefined"
                                    ) {
                                        vue_cargos.ListarCargos();
                                    }
                                    this.VaciarCampos();
                                });
                                $("#modal_cargo").modal("hide");
                            },
                        ]
                    );
                });
        },
        ActualizarCargo() {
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
                    const desc = (this.registroCargo.descripcion || "").trim();
                    if (!desc) {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, ingrese la descripción del cargo",
                        });
                        return;
                    }
                    vue_global.ajax_peticion(
                        "ActualizarCargo",
                        {
                            id: this.registroCargo.id,
                            descripcion: desc,
                            estado: this.registroCargo.estado,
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
                                    $("#modal_cargo").modal("hide");
                                    this.VaciarCampos();
                                    if (
                                        this.modulo === "Cargos" &&
                                        typeof vue_cargos !== "undefined"
                                    ) {
                                        vue_cargos.ListarCargos();
                                    }
                                }
                            },
                        ]
                    );
                });
        },
        EliminarCargo(id) {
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
                    vue_global.ajax_peticion("EliminarCargo", { id: id }, [
                        (respuesta) => {
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                            });
                            if (
                                respuesta.tipo === "success" &&
                                typeof vue_cargos !== "undefined"
                            ) {
                                vue_cargos.ListarCargos();
                            }
                        },
                    ]);
                });
        },
    },
    mounted() {
        const self = this;
        this.$nextTick(() => {
            $("#sel_estado_cargo").select2({
                dropdownParent: $("#modal_cargo"),
            });
            $("#sel_estado_cargo").on("change", function () {
                self.registroCargo.estado = $(this).val() || "1";
            });
        });
    },
    template: /* vue-html */ `
        <div class="modal fade" id="modal_cargo" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title">Cargo</h5>
                        <button type="button" class="btn btn-close" @click="CerrarModalCargo" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label class="label-control">Descripción</label>
                                <input class="form-control text-uppercase" type="text" placeholder="Descripción del cargo" v-model="registroCargo.descripcion" :disabled="btnMostrar == 'ver'">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="label-control">Estado</label>
                                <select class="form-select select2" id="sel_estado_cargo" :disabled="btnMostrar == 'ver'">
                                    <option value="1">Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" v-if="btnMostrar != 'ver' && btnMostrar != 'editar'" class="btn btn-success btn-sm" @click="GuardarCargo()">Guardar</button>
                        <button type="button" v-if="btnMostrar == 'editar'" class="btn btn-success btn-sm" @click="ActualizarCargo()">Actualizar</button>
                        <button type="button" class="btn btn-secondary btn-sm" @click="CerrarModalCargo">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>
    `,
});
