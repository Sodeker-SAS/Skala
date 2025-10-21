Vue.component("comp-registro-calidad", {
    inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
    data: function () {
        return {
            estadosActividadClass: {
                pendiente: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
                devolucion: "alert-danger alert-border-left",
            },
            registro: {
                fechaRevision: "",
                codigo_supervisor: "",
                marca_bodega: false,
                ubicacion: "",
                observaciones: "",
                ids_revisadores: "",
            },
            formulario_calidad_orden: [],
            listaRegistrosCalidad: [],
            formulario_calidad: [],
            historial_formulario: [],
            mostrarContenedor: "tabla",
        };
    },
    methods: {
        ListarDetalles() {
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
        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(
                palabra,
                cantidadLetras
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
        MostrarRegistrosCalidad(id, tipo) {
            this.tipo = tipo;
            let registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarCalidad", registro, [
                (respuesta) => {
                    this.registro = respuesta.ordenCalidad;
                    let idsRevisadores = this.registro.ids_revisadores
                        .split(",")
                        .map(Number);
                    $("#sel_revisado_por_calidad" + this.orden.id)
                        .val(idsRevisadores)
                        .trigger("change");
                    let formulario_calidad = JSON.parse(
                        respuesta.formulario_calidad || "[]"
                    );

                    // Si formulario_calidad está vacío, usar this.formulario_calidad
                    if (formulario_calidad.length == 0) {
                        formulario_calidad = this.formulario_calidad;
                    }

                    // Si es un array de objetos, agrega historial a cada item y normaliza valores:
                    formulario_calidad = formulario_calidad.map((item) => ({
                        ...item,
                        si: Number(item.si || 0),
                        no: Number(item.no || 0),
                        no_aplica: Number(item.no_aplica || 0),
                        historial: false,
                    }));

                    this.formulario_calidad_orden = formulario_calidad;
                    this.historial_formulario = respuesta.historial_formulario;
                    this.mostrarContenedor = tipo;
                    this.$nextTick(() => {
                        $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                        $('[data-bs-toggle="tooltip"]').tooltip();
                    });
                },
            ]);
        },
        ListarFormularioCalidad() {
            this.formulario_calidad = [];
            vue_global.ajax_peticion(
                "ListarFormularioCalidad",
                { modulo: "control-calidad" },
                [
                    (respuesta) => {
                        this.formulario_calidad = respuesta.formulario_calidad;
                        this.ListarDetalles();
                    },
                ]
            );
        },
        Nuevo() {
            this.formulario_calidad_orden = this.formulario_calidad
                .filter((formulario) => formulario.estado == 1)
                .map((formulario) => ({
                    ...formulario,
                    si: 0,
                    no: 0,
                    no_aplica: 0,
                    novedades: "",
                }));
            this.mostrarContenedor = "crear";
            this.$nextTick(() => {
                $('[data-bs-toggle="tooltip"]').tooltip("dispose");
                $('[data-bs-toggle="tooltip"]').tooltip();
            });
        },
        getClass(item) {
            if (Number(item.si) == 1) return "form-check-success";
            if (Number(item.no) == 1) return "form-check-danger";
            if (Number(item.no_aplica) == 1) return "form-check-info";
            return "form-check-info";
        },
        seleccionarOpcion(item, opcion, event) {
            const isChecked = event.target.checked;

            // Resetear todos a 0 si se desmarca la única seleccionada
            if (!isChecked) {
                // Si la opción actual es la única activa
                const totalSeleccionados =
                    (item.si ? 1 : 0) +
                    (item.no ? 1 : 0) +
                    (item.no_aplica ? 1 : 0);
                if (totalSeleccionados == 1) {
                    item.si = 0;
                    item.no = 0;
                    item.no_aplica = 0;
                    item.novedades = ""; // Limpiar novedades si se desmarca la única opción
                    return;
                }
            }

            // Si se marca una opción, desmarcar las otras
            if (isChecked) {
                if (opcion == "si") {
                    item.si = 1;
                    item.no = 0;
                    item.no_aplica = 0;
                    item.novedades = ""; // Limpiar novedades si se marca "Sí"
                } else if (opcion == "no") {
                    item.si = 0;
                    item.no = 1;
                    item.no_aplica = 0;
                } else if (opcion == "no_aplica") {
                    item.si = 0;
                    item.no = 0;
                    item.no_aplica = 1;
                    item.novedades = ""; // Limpiar novedades si se marca "No aplica"
                }
            }
        },
        GuardarControlMaterial() {
            let tieneNo = false;
            for (let i = 0; i < this.formulario_calidad_orden.length; i++) {
                let formulario = this.formulario_calidad_orden[i];

                // Caso 1: No se ha seleccionado ninguna opción
                if (
                    formulario.si == 0 &&
                    formulario.no == 0 &&
                    formulario.no_aplica == 0
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Debe seleccionar una opción en: ${formulario.descripcion}.`,
                    });
                    return false;
                }

                // Caso 2: Se seleccionó "No" pero no hay observación
                if (
                    formulario.no == 1 &&
                    (!formulario.novedades || formulario.novedades.trim() == "")
                ) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: `Debe ingresar una observación en: ${formulario.descripcion}.`,
                    });
                    return false;
                }
                if (formulario.no == 1) {
                    tieneNo = true;
                }
            }
            if (
                this.registro.ubicacion == "" ||
                this.registro.ubicacion == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Por Favor, Ingrese Ubicación",
                });
                return false;
            }
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro de guardar este registro?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, guardar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_orden: this.orden.id,
                            formulario_calidad: this.formulario_calidad_orden,
                            ubicacion: this.registro.ubicacion,
                            marca_bodega:
                                this.registro.marca_bodega == true ? 1 : 0,
                            observaciones: this.registro.observaciones,
                            origen: this.orden.origen,
                            ids_revisadores: this.registro.ids_revisadores,
                            codigos_supervisores:
                                this.registro.codigo_supervisor,
                            modulo: "ordenes-produccion",
                        };
                        vue_global.ajax_peticion(
                            "GuardarControlMaterial",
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
                                        this.orden.estado_calidad =
                                            respuesta.estadoActual;
                                        // let orden =
                                        //     this.ordenes_produccion_radicados.find(
                                        //         (orden) =>
                                        //             orden.id ==
                                        //             this.registroOrden.id
                                        //     );

                                        // let ordenOld =
                                        //     this.ordenes_produccion_radicadosold.find(
                                        //         (orden) =>
                                        //             orden.id ==
                                        //             this.registroOrden.id
                                        //     );

                                        // if (orden) {
                                        //     orden.formulario_calidad =
                                        //         respuesta.descripcionJson;
                                        //     orden.ubicacion =
                                        //         this.registroOrden.ubicacion;
                                        //     orden.marca_bodega =
                                        //         this.registroOrden.marca_bodega;
                                        //     orden.observaciones =
                                        //         this.registroOrden.observaciones;
                                        if (tieneNo && this.orden.origen == 2) {
                                            this.orden.estado_silicona = 3;
                                        } else if (tieneNo) {
                                            this.orden.estado_ensamble = 3;
                                        }
                                        // }

                                        // if (ordenOld) {
                                        //     ordenOld.estado_calidad =
                                        //         respuesta.estadoActual;
                                        //     ordenOld.formulario_calidad =
                                        //         respuesta.descripcionJson;
                                        //     ordenOld.ubicacion =
                                        //         this.registroOrden.ubicacion;
                                        //     ordenOld.marca_bodega =
                                        //         this.registroOrden.marca_bodega;
                                        //     ordenOld.observaciones =
                                        //         this.registroOrden.observaciones;
                                        //     if (
                                        //         tieneNo &&
                                        //         ordenOld.origen == 2
                                        //     ) {
                                        //         ordenOld.estado_silicona = 3;
                                        //     } else if (tieneNo) {
                                        //         ordenOld.estado_ensamble = 3;
                                        //     }
                                        // }
                                        this.mostrarContenedor = "tabla";
                                        this.ListarDetalles();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ObtenerHistorial(materialBuscado) {
            return (
                this.historial_formulario
                    // 1. Filtra solo historiales que tengan ese material
                    .filter((historial) =>
                        historial.materiales.some(
                            (mat) => mat.descripcion == materialBuscado
                        )
                    )
                    // 2. Mapea cada historial al objeto con fecha + datos del material
                    .map((historial) => {
                        const mat = historial.materiales.find(
                            (m) => m.descripcion == materialBuscado
                        );
                        return {
                            fecha: historial.fecha,
                            descripcion: mat.descripcion,
                            si: mat.si,
                            no: mat.no,
                            no_aplica: mat.no_aplica,
                            novedades: mat.novedades,
                        };
                    })
            );
        },
    },
    computed: {
        // estadoCalidadComp() {
        //     return this.estadosActividadClass[
        //         !this.orden.estado_calidad
        //             ? "pendiente"
        //             : this.orden.estado_calidad == 1
        //             ? "en_proceso"
        //             : "finalizado"
        //     ];
        // },
        estadoCalidadComp() {
            const cls = this.estadosActividadClass;
            const o = this.orden || {};

            const estCalidad =
                o.estado_calidad == null ? null : Number(o.estado_calidad);

            // 2) Estado de calidad
            if (estCalidad == 1) return cls.en_proceso;
            if (estCalidad == 2) return cls.finalizado;

            // 3) Null/undefined/otros => pendiente
            return cls.pendiente;
        },
    },
    props: ["orden", "operarios", "tipoUser"],
    mounted() {
        this.ListarFormularioCalidad();
        $("#sel_revisado_por_calidad" + this.orden.id).select2();
        $("#sel_revisado_por_calidad" + this.orden.id).on("change", () => {
            // Extraer los nombres seleccionados
            let revisadoPor = $(
                "#sel_revisado_por_calidad" + this.orden.id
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
                <button :id="'btn_calidad' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_calidad'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_calidad'+ orden.id" >
                    <i class="ri-checkbox-circle-line fs-16"></i>&nbsp;Calidad
                </button>
            </h2>
            <div :id="'accor_icon_calidad'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_calidad'+ orden.id" :data-bs-parent="'#accordionWithicon_calidad'+ orden.id">
                <div class=" px-0 pt-0 accordion-body">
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
                                                <span class="me-3" @click="MostrarRegistrosCalidad(item.id,'ver')">
                                                    <i class="ri-eye-line text-success align-items-center"></i>
                                                </span>
                                                <span class="me-3" @click="MostrarRegistrosCalidad(item.id,'editar')" v-show="tipoUser != 'auditoriaProduccion' && tipoUser != 'direccionCalidad' && tipoUser != 'asistenteCalidad'">
                                                    <i class="ri-edit-line f-3 text-info"></i>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div v-show="mostrarContenedor == 'crear' || mostrarContenedor == 'editar'">
                        <div class="m-2">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Revisado por</label>
                                    <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                        <select :id="'sel_revisado_por_calidad' + orden.id" class="select2edit form-control custom-select" :class="'select2' + orden.id" name="states[]" multiple="multiple">
                                            <option v-for="user in operarios" :value="user.id">
                                                {{ user.name }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!--<div class="row">
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Fecha</label>
                                    <div class="input-group">
                                        <input type="text" :id="'sel_fecha_revision_calidad'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha" required="" v-model="registro.fechaRevision" >
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                    </div>
                                </div>
                            </div>-->
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label for="" class="form-label">Marca bodega</label>
                                    <div class="form-check form-switch form-switch-lg" dir="ltr">
                                        <input type="checkbox" class="form-check-input" id="customSwitchsizelg" v-model="registro.marca_bodega">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Ubicación</label>
                                    <input type="text" :id="'txt_ubicacion_calidad'+ orden.id" class="form-control" placeholder="Ubicación" required="" v-model="registro.ubicacion">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Observaciones</label>
                                    <textarea class="form-control" :id="'txt_observaciones_calidad'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones"></textarea>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                <h6 class="mb-0 text-uppercase fw-semibold">Materiales</h6>
                                <ul class="list-group list-group-flush border-dashed">
                                    <li class="list-group-item ps-0" v-for="(item, index) in formulario_calidad_orden">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                        <div class="flex-grow-1">
                                            <p class="mb-0 text-muted fs-14 text-truncate" style="max-width: 160px;" data-bs-toggle="tooltip" data-bs-placement="top" :title="item.descripcion">{{ item.descripcion }}:</p>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="form-check form-check-reverse d-flex align-items-center" :class="getClass(item)">
                                                <p class="mb-0 me-2 text-muted">SI</p>
                                                <input class="form-check-input check-tamano" type="checkbox" :checked="item.si" @change="seleccionarOpcion(item, 'si', $event)">
                                            </div>
                                            <div class="form-check form-check-reverse d-flex align-items-center" :class="getClass(item)">
                                                <p class="mb-0 me-2 text-muted">NO</p>
                                                <input class="form-check-input check-tamano" type="checkbox" :checked="item.no" @change="seleccionarOpcion(item, 'no', $event)" >
                                            </div>
                                            <div class="form-check form-check-reverse d-flex align-items-center" :class="getClass(item)">
                                                <p class="mb-0 me-2 text-muted">N/A</p>
                                                <input class="form-check-input check-tamano" type="checkbox" :checked="item.no_aplica" @change="seleccionarOpcion(item, 'no_aplica', $event)" >
                                            </div>
                                        </div>
                                        </div>
                                        <div v-if="item.no == 1" class="mt-2 ps-2">
                                            <label class="form-label">Novedades</label>
                                            <textarea class="form-control" v-model="item.novedades" placeholder="Ingrese Novedades" style="height: 38px;"></textarea>
                                        </div>
                                    </li>
                                </ul>
                                </div>
                            </div>
                            <div style="text-align: right;" class="me-2">
                                <button class="btn btn-sm btn-soft-danger" v-show="mostrarContenedor != 'crear'" @click="mostrarContenedor = 'tabla'">Cancelar</button>
                                <button class="btn btn-sm btn-success" v-show="mostrarContenedor != 'ver'" @click="GuardarControlMaterial()">Guardar</button>
                            </div>
                        </div>
                    </div>
                    <div v-show="mostrarContenedor == 'ver'">
                        <div class="m-2">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Revisado por</label>
                                    <p class="text-uppercase text-muted">{{registro.nombres_revisadores}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-5 mb-3">
                                    <label for="" class="form-label">Marca bodega</label>
                                    <p class="text-uppercase text-muted">{{registro.marca_bodega == 1 ? 'Si' : 'No'}}</p>
                                </div>
                                <div class="col-7 mb-3">
                                    <label for="" class="form-label">Ubicación</label>
                                    <p class="text-uppercase text-muted">{{registro.ubicacion}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="" class="form-label">Observaciones</label>
                                    <p class="text-uppercase text-muted">{{registro.observaciones}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <h6 class="mb-0 text-uppercase fw-semibold">Materiales</h6>
                                    <ul class="list-group list-group-flush border-dashed">
                                        <li class="list-group-item ps-0 py-2 pe-1" v-for="(item, index) in formulario_calidad_orden">
                                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                <div class="flex-grow-1">
                                                    <p class="mb-0 text-muted fs-14 text-truncate" style="max-width: 160px;" data-bs-toggle="tooltip" data-bs-placement="top" :title="item.descripcion">{{ item.descripcion }}:</p>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <span class="text-uppercase badge mb-0"
                                                            :class="{
                                                            'bg-success': item.si == 1,
                                                            'bg-danger': item.no == 1,
                                                            'bg-info': item.no_aplica == 1
                                                            }">
                                                        {{ item.si == 1 ? 'SI' : (item.no == 1 ? 'NO' : (item.no_aplica == 1 ? 'N/A' : '')) }}
                                                    </span>
                                                    <button class="btn btn-sm btn-soft-primary py-0 px-1 ms-2 d-flex align-items-center" @click="item.historial = !item.historial">
                                                        <i class="ri-arrow-up-s-line" v-show="item.historial"></i>
                                                        <i class="ri-arrow-down-s-line " v-show="!item.historial"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div v-if="item.no == 1" class="mt-2 ps-2">
                                                <label class="form-label">Novedades</label>
                                                <p class="text-uppercase text-muted">
                                                    {{ item.novedades }}
                                                </p>
                                            </div>
                                            <div v-if="item.historial" class="mt-1 pt-1 ps-2 pe-2 pb-2 bg-light">
                                                <label class="form-label">Historial {{item.descripcion}}</label>
                                                <ul class="list-group list-group-flush border-dashed">
                                                    <li class="list-group-item  py-2 bg-light" v-for="historial in ObtenerHistorial(item.descripcion)">
                                                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                                                            <div class="flex-grow-1">
                                                                <p class="mb-0 text-muted fs-14 text-truncate" style="max-width: 160px;" data-bs-toggle="tooltip" data-bs-placement="top" :title="formatDate(historial.fecha.split(' ')[0])">{{formatDate(historial.fecha.split(' ')[0])}}</p>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <span class="text-uppercase badge mb-0"
                                                                        :class="{
                                                                        'bg-success': historial.si == 1,
                                                                        'bg-danger': historial.no == 1,
                                                                        'bg-info': historial.no_aplica == 1
                                                                        }">
                                                                    {{ historial.si == 1 ? 'SI' : (historial.no == 1 ? 'NO' : (historial.no_aplica == 1 ? 'N/A' : '')) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div v-if="historial.no == 1" class="mt-2 ps-2">
                                                            <label class="form-label">Novedades</label>
                                                            <p class="text-uppercase text-muted">
                                                                {{ historial.novedades }}
                                                            </p>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div style="text-align: right;" class="me-2">
                            <button class="btn btn-sm btn-soft-danger" @click="mostrarContenedor = 'tabla'">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
`,
});
