Vue.component("comp-registro-calidad-parciales", {
    inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
    data: function () {
        return {
            registro: {
                id: "",
                ids_revisadores: [],
                fecha: "",
                observaciones: "",
                marca_bodega: false,
                codigo_supervisor: "",
                ubicacion: "",
            },
            informacionObtenida: false,
            mostrarContenedor: "tabla",
            finalizar: "",
            estadosActividadClass: {
                pendiente: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },
            listaRegistrosCalidad: [],
            btnMostrar: "",
        };
    },
    methods: {
        ListarDetallesPorOpesSeleccionadasCalidad() {
            let registro = {
                idsOrdenes: Array.isArray(this.orden.id)
                    ? this.orden.id
                    : [this.orden.id],
            };
            this.listaRegistrosCalidad = [];
            vue_global.ajax_peticion(
                "ListarDetallesPorOpesSeleccionadasCalidad",
                registro,
                [
                    (respuesta) => {
                        this.listaRegistrosCalidad =
                            respuesta.listaRegistrosCalidad || [];
                        if (
                            this.listaRegistrosCalidad.length == 0 &&
                            this.tipoUser != "auditoriaProduccion" &&
                            this.tipoUser != "direccionCalidad" &&
                            this.tipoUser != "asistenteCalidad"
                        ) {
                            this.Nuevo();
                        }
                    },
                ]
            );
        },
        formatDate(dateString) {
            const months = [
                "Ene",
                "Feb",
                "Mar",
                "Abr",
                "May",
                "Jun",
                "Jul",
                "Ago",
                "Sept",
                "Oct",
                "Nov",
                "Dic",
            ];
            const [year, month, day] = dateString.split("-");
            return `${day} ${months[parseInt(month, 10) - 1]} ${year}`;
        },
        configurarFlatpickr() {
            $(".flatpickr" + this.orden.id).flatpickr(
                vue_global.configurarFlatpickr()
            );
        },
        Nuevo() {
            this.mostrarContenedor = "formulario";
            this.VaciarCampos();
            this.btnMostrar = "nuevo";
        },
        VaciarCampos() {
            this.registro = {
                id: "",
                ids_revisadores: [],
                fecha: "",
                observaciones: "",
                marca_bodega: false,
                codigo_supervisor: "",
                ubicacion: "",
            };
            const fechaInicioPicker = flatpickr(
                "#sel_fecha_calidad" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(null); // Limpiar la fecha
            $("#sel_revisadores_calidad" + this.orden.id)
                .val("")
                .trigger("change");
        },
        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(
                palabra,
                cantidadLetras
            );
        },
        GuardarDetallesOpesSeleccionadasCalidad() {
            if (this.registro.fecha == "" || this.registro.fecha == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha.",
                });
                return false;
            }
            //mostrar alerta
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    denyButton: "btn btn-success ms-1", // Enviar Despacho
                    confirmButton: "btn btn-info", // Enviar Silicona
                    cancelButton: "btn btn-danger me-2", // Cancelar
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta¡",
                    text: "¿Está seguro de guardar y enviar este registro?",
                    icon: "warning",
                    showCancelButton: true, // Botón de Cancelar
                    showDenyButton: true, // Botón de Enviar Silicona
                    denyButtonText: "Enviar a Despacho",
                    confirmButtonText: "Enviar a Silicona",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed || result.isDenied) {
                        let idsOrdenes = Array.isArray(this.orden.id)
                            ? this.orden.id
                            : [this.orden.id];
                        let ids_revisadores = $(
                            "#sel_revisadores_calidad" + this.orden.id
                        ).val();
                        let registro = {
                            idsOrdenes: idsOrdenes,
                            fecha: this.registro.fecha,
                            observaciones: this.registro.observaciones,
                            ubicacion: this.registro.ubicacion,
                            ids_revisadores: ids_revisadores,
                            marca_bodega: this.registro.marca_bodega ? 1 : 0,
                            codigo_supervisor: this.registro.codigo_supervisor,
                            resultado: result.isConfirmed ? 1 : 2,
                        };
                        vue_global.ajax_peticion(
                            "GuardarDetallesOpesSeleccionadasCalidad",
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
                                        if (
                                            result.isConfirmed &&
                                            (this.orden.actividad == 1 ||
                                                this.orden.actividad == 2 ||
                                                this.orden.actividad == 3 ||
                                                this.orden.actividad == 4 ||
                                                this.orden.actividad == 9)
                                        ) {
                                            this.orden.actividad = 7;
                                        } else if (
                                            result.isDenied &&
                                            (this.orden.actividad == 1 ||
                                                this.orden.actividad == 2 ||
                                                this.orden.actividad == 3 ||
                                                this.orden.actividad == 4 ||
                                                this.orden.actividad == 9)
                                        ) {
                                            this.orden.actividad = 6;
                                        }
                                        this.orden.estado_calidad = 1;
                                        //actualizar la lista de detalles
                                        this.ListarDetallesPorOpesSeleccionadasCalidad();
                                        this.mostrarContenedor = "tabla";
                                        vue_base_ordenes_produccion.InicializarComponentes();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ActualizarDetallesOpesSeleccionadasCalidad() {
            if (this.registro.fecha == "" || this.registro.fecha == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por Favor, Seleccione Fecha.",
                });
                return false;
            }
            //mostrar alerta normal de actualizr
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta¡",
                    text: "¿Está seguro de que desea actualizar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let idsDetalles = Array.isArray(this.registro.id)
                            ? this.registro.id
                            : [this.registro.id];
                        let ids_revisadores = $(
                            "#sel_revisadores_calidad" + this.orden.id
                        ).val();
                        let registro = {
                            idsDetalles: idsDetalles,
                            fecha: this.registro.fecha,
                            observaciones: this.registro.observaciones,
                            ubicacion: this.registro.ubicacion,
                            ids_revisadores: ids_revisadores,
                            marca_bodega: this.registro.marca_bodega ? 1 : 0,
                            codigo_supervisor: this.registro.codigo_supervisor,
                        };
                        vue_global.ajax_peticion(
                            "ActualizarDetallesOpesSeleccionadasCalidad",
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
                                        this.ListarDetallesPorOpesSeleccionadasCalidad();
                                        this.mostrarContenedor = "tabla";
                                        // vue_base_ordenes_produccion.InicializarComponentes();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        FinalizarActividadCalidadOpesSeleccionadas() {
            //mostrar alerta
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "!Alerta¡",
                    text: "¿Está seguro que deseas finalizar estos registros?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, finalizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            idsOrdenes: Array.isArray(this.orden.id)
                                ? this.orden.id
                                : [this.orden.id],
                        };
                        vue_global.ajax_peticion(
                            "FinalizarActividadCalidadOpesSeleccionadas",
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
                                        this.ListarBaseOrdenesProduccionDetallado();
                                        this.orden.estado_calidad = 2;
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        MostrarRegistrosCalidad(item, accion) {
            this.mostrarContenedor = "formulario";
            this.registro = {
                id: item.id,
                ids_revisadores: item.revisadores.map(
                    (operario) => operario.id
                ),
                fecha: item.fecha,
                observaciones: item.observaciones,
                marca_bodega: item.marca_bodega == 1 ? true : false,
                codigo_supervisor: item.codigo_supervisor,
                ubicacion: item.ubicacion,
            };
            const fechaInicioPicker = flatpickr(
                "#sel_fecha_calidad" + this.orden.id,
                vue_global.configurarFlatpickr()
            );
            fechaInicioPicker.setDate(item.fecha); // Limpiar la fecha
            $("#sel_revisadores_calidad" + this.orden.id)
                .val(item.revisadores.map((operario) => operario.id))
                .trigger("change");
            this.btnMostrar = accion;
        },
        MostrarTabla() {
            this.mostrarContenedor = "tabla";
            this.VaciarCampos();
        },
        AnularRegistroCalidad(id) {
            //mostrar alerta
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que deseas eliminar este registro?",
                    text: "El sistema tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, Eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion(
                            "AnularRegistroCalidad",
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
                                        this.ListarDetallesPorOpesSeleccionadasCalidad();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    computed: {
        estadoCalidadComp() {
            return this.estadosActividadClass[
                !this.orden.estado_calidad
                    ? "pendiente"
                    : this.orden.estado_calidad == 1
                    ? "en_proceso"
                    : "finalizado"
            ];
        },
    },
    props: ["orden", "operarios", "tipoUser"],
    mounted() {
        this.ListarDetallesPorOpesSeleccionadasCalidad();
        this.$nextTick(() => {
            this.configurarFlatpickr();
        });
        $("#sel_revisadores_calidad" + this.orden.id).select2();
        $("#sel_revisadores_calidad" + this.orden.id).on("change", () => {
            // Extraer los nombres seleccionados
            let revisadoPor = $(
                "#sel_revisadores_calidad" + this.orden.id
            ).val();
            if (revisadoPor.length > 0) {
                let operariosSeleccionados = this.operarios.filter((operario) =>
                    revisadoPor.includes(operario.id.toString())
                );
                this.registro.ids_revisadores = operariosSeleccionados
                    .map((operario) => operario.id)
                    .join(",");
                this.registro.codigo_supervisor = operariosSeleccionados
                    .map((operario) =>
                        this.obtenerLetrasInicialesPalabras(operario.name, 2)
                    )
                    .join(",");
            } else {
                this.registro.ids_revisadores = "";
                this.registro.codigo_supervisor = "";
            }
        });
    },

    template: /* vue-html */ `
        <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_calidad' + orden.id">
            <div class="accordion-item shadow" :class="estadoCalidadComp">
                <h2 class="accordion-header" :id="'accordionwithicon_calidad'+ orden.id">
                    <button :id="'btn-corte' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_calidad'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_calidad'+ orden.id">
                        <i class="ri-checkbox-circle-line fs-16"></i>&nbsp;Calidad
                    </button>
                </h2>
                <div :id="'accor_icon_calidad'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_calidad'+ orden.id" :data-bs-parent="'#accordionWithicon_calidad'+ orden.id">
                    <div class="accordion-body px-0 pt-0">
                        <div v-show="mostrarContenedor =='tabla'">
                            <div class=" card-body">
                                <div class="table-responsive ">
                                    <table class="table table-centered align-middle table-nowrap">
                                        <thead class="text-muted" style="background-color: white !important;">
                                            <tr class="border-bottom mx-3">
                                                <th scope="col">Fecha</th>
                                                <th scope="col">Revisado Por</th>
                                                <th scope="col">Acciones</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-if="listaRegistrosCalidad.length == 0">
                                                <td colspan="3" class="text-center">
                                                    No hay información
                                                </td>
                                            </tr>
                                            <tr v-for="item in listaRegistrosCalidad" :key="item.id">
                                                <td>
                                                    <span>{{ formatDate(item.fecha) }}</span>
                                                </td>
                                                <td>
                                                    <div class="avatar-group" v-if="item.revisadores && item.revisadores.length > 0">
                                                        <div class="avatar-group-item shadow">
                                                            <a href="javascript: void(0);">
                                                                <div class="avatar-xs">
                                                                    <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.revisadores.length <= 1">
                                                                        {{obtenerLetrasInicialesPalabras(item.revisadores[0].name, 2)}}
                                                                    </span>
                                                                    <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.revisadores.length > 1">
                                                                        {{item.revisadores.length}}
                                                                    </span>
                                                                </div>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="me-3" @click="MostrarRegistrosCalidad(item,'ver')">
                                                        <i class="ri-eye-line text-success align-items-center"></i>
                                                    </span>
                                                    <span class="me-3" @click="MostrarRegistrosCalidad(item,'editar')" v-show="tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'">
                                                        <i class="ri-edit-line f-3 text-info"></i>
                                                    </span>
                                                    <span @click="AnularRegistroCalidad(item.id)" v-show="orden.estado_calidad != 2 && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'">
                                                        <i class="ri-delete-bin-line f-3 text-danger"></i>
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="m-2" v-show="mostrarContenedor == 'formulario'">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Revisado Por</label>
                                    <select class="form-select" :id="'sel_revisadores_calidad'+ orden.id" multiple="multiple" :disabled="btnMostrar == 'ver'">
                                        <option v-for="item in operarios" :value="item.id">{{ item.name }}</option>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Fecha</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control flatpickr" :id="'sel_fecha_calidad' + orden.id" v-model="registro.fecha" placeholder="Seleccione Fecha" :disabled="btnMostrar == 'ver'">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="" class="form-label">Codigo Supervisor</label>
                                    <input type="text" class="form-control" placeholder="Código Supervisor" v-model="registro.codigo_supervisor" disabled>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="" class="form-label">Marca Bodega</label>
                                    <div dir="ltr" class="form-check form-switch form-switch-lg">
                                        <input type="checkbox" id="customSwitchsizelg" class="form-check-input" v-model="registro.marca_bodega" :disabled="btnMostrar == 'ver'">
                                    </div>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Ubicación</label>
                                    <input type="text" class="form-control" placeholder="Ubicación" v-model="registro.ubicacion" :disabled="btnMostrar == 'ver'">
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Observaciones</label>
                                    <textarea class="form-control" placeholder="Ingrese Observaciones" v-model="registro.observaciones" rows="3" :disabled="btnMostrar == 'ver'"></textarea>
                                </div>
                                <div class="col-12 mb-3">
                                    <div class="text-end">
                                        <button class="btn btn-sm btn-soft-danger" @click="MostrarTabla()">Cancelar</button>
                                        <button class="btn btn-sm btn-success" @click="GuardarDetallesOpesSeleccionadasCalidad()" v-show="btnMostrar == 'nuevo'">Guardar y Enviar</button>
                                        <!--<button class="btn btn-sm btn-success" v-show="btnMostrar == 'nuevo'">Guardar</button>-->
                                        <button class="btn btn-sm btn-success" v-show="btnMostrar == 'editar'" @click="ActualizarDetallesOpesSeleccionadasCalidad()">Actualizar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-if="orden.estado_calidad !=2 && mostrarContenedor == 'tabla' && tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'" class="me-2 text-end">
                            <button class="btn btn-sm btn-info" @click="FinalizarActividadCalidadOpesSeleccionadas()">Finalizar</button>

                            <button class="btn btn-sm btn-success" @click="Nuevo()" ><i class="fas fa-plus"></i> Nuevo</button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    `,
});
