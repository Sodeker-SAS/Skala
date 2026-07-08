Vue.component("comp-control-ensamble", {
    inject: [
        "cambiarEstadoOrden",
        "ListarBaseOrdenesProduccionDetallado",
        "getOrdenesProduccion",
    ],
    data: function () {
        return {
            mostrarContenedor: "tabla",
            ordenes_produccion_radicados_responsables: [],
            listaRegistros: [],
            usuarios: [],
            listasUsuarios: [],
            estadosActividadClass: {
                pendiente: "alert-light alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
                devolucion: "alert-danger alert-border-left",
            },
            tipo: "",
            habilitarInputLiquidaccion: false,
            formularioCalidad: "",
            registroOrden: {
                observaciones: "",
                valor_liquidacion_ensamble: 0,
            },
        };
    },
    methods: {
        ListarDetallesEnsamble() {
            const registro = {
                idOrdenProduccion: this.orden.id,
            };
            vue_global.ajax_peticion("ListarDetallesEnsamble", registro, [
                (respuesta) => {
                    this.listaRegistros = respuesta.listaRegistros || []; // Asegúrate de que es un array
                    this.formularioCalidad = respuesta.formulario_calidad || "";
                    if (
                        this.listaRegistros.length == 0 &&
                        this.tipoUser != "auditoriaProduccion" &&
                        this.tipoUser != "direccionCalidad" &&
                        this.tipoUser != "asistenteCalidad"
                    ) {
                        // this.bandera = 1;
                        this.MostrarFormulario("responsables");
                    }
                },
            ]);
        },
        MostrarFormulario(tipo) {
            this.mostrarContenedor = "formulario";
            this.tipo = tipo;
            this.AgregarResponsable();
            this.$nextTick(() => {
                $("#sel_responsable0").val(0).trigger("change");
            });
        },
        obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
            return vue_global.obtenerLetrasInicialesPalabras(
                palabra,
                cantidadLetras
            );
        },
        AgregarResponsable() {
            // 3) Agrego la nueva fila usando solo esos operariosDisponibles
            this.ordenes_produccion_radicados_responsables.push({
                id_responsable: "",
                valor_liquidacion: "",
            });
            if ($(".select2Ensamble").hasClass("select2-hidden-accessible")) {
                $(".select2Ensamble").select2("destroy");
            }
            this.$nextTick(() => {
                $(".select2Ensamble").select2({
                    dropdownParent: $(
                        "#accordionWithicon_ensamble" + this.orden.id
                    ),
                });
                vue_global.numeralFormatting(".liqui-responsable");
                this.CalcularLiquidacionPorResponsable();
                console.log(
                    this.ordenes_produccion_radicados_responsables.length - 1
                );
                $(
                    "#sel_responsable" +
                        this.ordenes_produccion_radicados_responsables.length -
                        1
                )
                    .val(0)
                    .trigger("change");
            });
        },
        CalcularLiquidacionPorResponsable() {
            let valor_liquidacion_ensamble = $(
                "#txt_liquidacion_ensamble"
            ).val();

            // Si está vacío, deshabilita los inputs y limpia
            if (
                !valor_liquidacion_ensamble ||
                valor_liquidacion_ensamble.trim() == ""
            ) {
                this.habilitarInputLiquidaccion = false;

                this.ordenes_produccion_radicados_responsables.forEach(
                    (responsable, index) => {
                        $("#txt_valor_liquidacion_responsable" + index).val("");
                    }
                );

                return;
            }

            // Normalizar formato
            valor_liquidacion_ensamble = String(valor_liquidacion_ensamble)
                .replace(/\./g, "")
                .replace(/,/g, ".");

            let numero_liquidacion = parseFloat(valor_liquidacion_ensamble);

            // Si no es un número válido
            if (isNaN(numero_liquidacion) || numero_liquidacion <= 0) {
                this.habilitarInputLiquidaccion = false;

                this.ordenes_produccion_radicados_responsables.forEach(
                    (responsable, index) => {
                        $("#txt_valor_liquidacion_responsable" + index).val("");
                    }
                );
                return;
            }

            // ✅ En este punto la liquidación es válida
            this.habilitarInputLiquidaccion = true;

            let cantidad_responsables =
                this.ordenes_produccion_radicados_responsables.length;
            if (cantidad_responsables == 0) return;

            let liquidacion_por_responsable = (
                numero_liquidacion / cantidad_responsables
            ).toFixed(2);

            this.ordenes_produccion_radicados_responsables.forEach(
                (responsable, index) => {
                    $("#txt_valor_liquidacion_responsable" + index).val(
                        this.FormatearNumeroMostrar(liquidacion_por_responsable)
                    );
                    responsable.valor_liquidacion = liquidacion_por_responsable;
                }
            );
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },
        EliminarResponsable(index) {
            //retorne una alerta solo hay un registro y lo quieren eliminar
            if (this.ordenes_produccion_radicados_responsables.length == 1) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No se puede eliminar el último responsable.",
                });
                return false;
            }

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
                    title: "¡Alerta!",
                    text: "¿Está seguro de eliminar este responsable?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, eliminar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        if (
                            this.ordenes_produccion_radicados_responsables
                                .length > 1
                        ) {
                            this.ordenes_produccion_radicados_responsables.splice(
                                index,
                                1
                            );
                        }
                        // 3) Reinicializo select2 y recálculo liquidación
                        $(".select2Ensamble").each(function () {
                            if ($(this).hasClass("select2-hidden-accessible")) {
                                $(this).select2("destroy");
                            }
                        });
                        this.$nextTick(() => {
                            this.CalcularLiquidacionPorResponsable();
                            $(".select2Ensamble").select2({
                                dropdownParent: $(
                                    "#accordionWithicon_ensamble" +
                                        this.orden.id
                                ),
                            });
                        });
                    }
                });
        },
        convertirFechaMostrar(fecha) {
            return vue_global.convertirFechaMostrar(fecha);
        },
        MostrarDetalleEnsamble(tipo) {
            let registro = {
                id_orden: this.orden.id,
            };
            this.tipo = tipo;
            vue_global.ajax_peticion("MostarResponsablesEnsamble", registro, [
                (respuesta) => {
                    this.mostrarContenedor = "formulario";
                    this.ordenes_produccion_radicados_responsables =
                        respuesta.ordenes_produccion_radicados_responsables ||
                        [];
                    if (tipo == "responsables") {
                        this.$nextTick(() => {
                            if (
                                this.orden.estado_ensamble != 2 &&
                                this.orden.estado_ensamble != 3
                            ) {
                                $(".select2Ensamble").each(function () {
                                    if (
                                        $(this).hasClass(
                                            "select2-hidden-accessible"
                                        )
                                    ) {
                                        $(this).select2("destroy");
                                    }
                                });
                                this.$nextTick(() => {
                                    $(".select2Ensamble").select2({
                                        dropdownParent: $(
                                            "#accordionWithicon_ensamble" +
                                                this.orden.id
                                        ),
                                    });
                                    vue_global.numeralFormatting(
                                        ".liqui-responsable"
                                    );

                                    // asignar el valo de liquidacion
                                    $("#txt_liquidacion_ensamble").val(
                                        this.FormatearNumeroMostrar(
                                            this.orden
                                                .valor_liquidacion_ensamble
                                        )
                                    );
                                    //recorrer el array de ordenes_produccion_radicados_responsables y con jquery asinar
                                    this.ordenes_produccion_radicados_responsables.forEach(
                                        (responsable, index) => {
                                            $("#sel_responsable" + index)
                                                .val(responsable.id_responsable)
                                                .trigger("change");
                                            $(
                                                "#txt_valor_liquidacion_responsable" +
                                                    index
                                            ).val(
                                                this.FormatearNumeroMostrar(
                                                    responsable.valor_liquidacion
                                                )
                                            );
                                            $(
                                                "#txt_cantidad_unidades" + index
                                            ).val("");
                                        }
                                    );
                                    this.habilitarInputLiquidaccion = true;
                                    // this.CalcularLiquidacionPorResponsable();
                                });
                            }
                        });
                    }
                    if (tipo == "finalizar") {
                        // asignar las cantidades de unidades a los responsables
                        this.$nextTick(() => {
                            console.log(this.ordenes_produccion_radicados_responsables);
                            
                        this.ordenes_produccion_radicados_responsables.forEach(
                            (responsable, index) => {
                                    $("#txt_cantidad_unidades" + index).val(this.FormatearNumeroMostrar(responsable.cantidad_unidades));
                                }
                            );
                        });

                        this.registroOrden.observaciones = this.ordenes_produccion_radicados_responsables.length > 0 ? this.ordenes_produccion_radicados_responsables[0].observaciones : "";
                    }
                },
            ]);
        },
        AsignarResponsableEnsamble() {
            // 1. Validar y convertir el valor total de liquidación
            let valor_liquidacion_ensamble = $(
                "#txt_liquidacion_ensamble"
            ).val();
            if (valor_liquidacion_ensamble == "") {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe ingresar el valor de liquidación",
                });
                return false;
            }
            valor_liquidacion_ensamble = String(valor_liquidacion_ensamble)
                .replace(/\./g, "")
                .replace(/,/g, ".");
            let numero_liquidacion = parseFloat(valor_liquidacion_ensamble);

            // 2. Construir el array de responsables
            const responsables = [];

            for (
                let index = 0;
                index < this.ordenes_produccion_radicados_responsables.length;
                index++
            ) {
                let item =
                    this.ordenes_produccion_radicados_responsables[index];

                let id_responsable = $("#sel_responsable" + index).val();
                if (id_responsable == "" || id_responsable == 0) {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Debe seleccionar un responsable",
                    });
                    return false;
                }

                let valor_liquidacion = $(
                    "#txt_valor_liquidacion_responsable" + index
                ).val();
                if (valor_liquidacion == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Debe ingresar el valor de liquidación del responsable",
                    });
                    return false;
                }
                valor_liquidacion = String(valor_liquidacion)
                    .replace(/\./g, "")
                    .replace(/,/g, ".");

                // Guardar los datos en el objeto del array
                responsables.push({
                    id_responsable: parseInt(id_responsable),
                    valor_liquidacion: parseFloat(valor_liquidacion),
                });

                // También puedes guardar estos valores en `item` si quieres que quede en el array original
                item.id_responsable = id_responsable;
                item.valor_liquidacion = valor_liquidacion;
            }

            // 3. Confirmación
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
                    text: "¿Está seguro de asignar responsable/s?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, asignar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            responsables: responsables,
                            id_orden: this.orden.id,
                            valor_liquidacion_ensamble: numero_liquidacion,
                            observaciones: this.registroOrden.observaciones,
                        };
                        vue_global.ajax_peticion(
                            "AsignarResponsableEnsamble",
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
                                        this.ListarDetallesEnsamble();
                                        this.mostrarContenedor = "tabla";
                                        this.orden.estado_ensamble = 1; // En proceso
                                        this.orden.observaciones =
                                            this.registroOrden.observaciones;
                                        this.orden.valor_liquidacion_ensamble =
                                            numero_liquidacion;
                                        this.registroOrden.valor_liquidacion_ensamble =
                                            numero_liquidacion;
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        FinalizarEnsamble() {
            const responsables = [];
            for (
                let index = 0;
                index < this.ordenes_produccion_radicados_responsables.length;
                index++
            ) {
                let item =
                    this.ordenes_produccion_radicados_responsables[index];
                let cantidad = $("#txt_cantidad_unidades" + index).val();

                if (cantidad == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "¡Alerta!",
                        text: "Debe ingresar la cantidad de unidades",
                    });
                    return false;
                }

                cantidad = String(cantidad)
                    .replace(/\./g, "")
                    .replace(/,/g, ".");

                item.cantidad_unidades = parseFloat(cantidad);

                responsables.push({
                    id: item.id,
                    cantidad_unidades: parseFloat(cantidad),
                });
            }

            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success", // Verde - Calidad
                    denyButton: "btn btn-info", // Azul - Silicona
                    cancelButton: "btn btn-danger me-2", // Rojo - Cancelar
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro de finalizar y enviar la orden?",
                    icon: "warning",
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: "Sí, Enviar a Calidad",
                    denyButtonText: "Sí, Enviar a Silicona",
                    cancelButtonText: "Cancelar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed || result.isDenied) {
                        let registro = {
                            id_orden: this.orden.id,
                            responsables: responsables,
                            actividad: result.isConfirmed ? 9 : 7,
                            origen: result.isConfirmed ? 1 : 2, // 1: Calidad, 2: Silicona
                            observaciones: this.registroOrden.observaciones,
                        };
                        vue_global.ajax_peticion(
                            "FinalizarEnsamble",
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
                                        this.ListarDetallesEnsamble();
                                        this.mostrarContenedor = "tabla";
                                        this.orden.estado_ensamble = 2; // Finalizado
                                        this.orden.observaciones =
                                            this.registroOrden.observaciones;
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        HabilitarSolicitudMaterial() {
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
                    text: "¿Está seguro de habilitar esta orden de producción para la solicitud de material?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, habilitar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const registro = {
                            id_orden: this.orden.id,
                        };

                        vue_global.ajax_peticion(
                            "HabilitarSolicitudMaterialEnsamble",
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
                                        this.orden.estado_ensamble = 1;
                                        this.orden.solicitud_material = 1;
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        FinalizarSolicitudMaterial() {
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
                    text: "¿Está seguro de finalizar esta orden en ensamble?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, finalizar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        const registro = {
                            id_orden: this.orden.id,
                        };

                        vue_global.ajax_peticion(
                            "FinalizarSolicitudMaterialEnsamble",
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
                                        this.orden.estado_ensamble = 2;
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        GestionarDevolucion() {
            // Mostrar el detalle de la devolución (motivos de calidad)
            this.mostrarContenedor = "devolucion";
        },
        ReenviarDevolucionesEnsamble() {
            // Mismo comportamiento que el "Reenviar Devolución" de control_ensamble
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
                    text: "¿Está seguro de gestionar la devolución de esta orden?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, gestionar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = { id_orden: this.orden.id };
                        vue_global.ajax_peticion(
                            "ReenviarDevoluviones",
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
                                        this.orden.estado_ensamble = 2;
                                        this.mostrarContenedor = "tabla";
                                        this.ListarDetallesEnsamble();
                                        vue_base_ordenes_produccion.InicializarComponentes();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    computed: {
        estadoEnsambleComp() {
            return this.estadosActividadClass[
                !this.orden.estado_ensamble
                    ? "pendiente"
                    : this.orden.estado_ensamble == 1
                    ? "en_proceso"
                    : this.orden.estado_ensamble == 3
                    ? "devolucion"
                    : "finalizado"
            ];
        },
    },
    props: ["orden", "operarios", "tipoUser"],
    watch: {
        // getOrdenesProduccion: {
        //     handler() {
        //         this.ordenesProduccion = this.getOrdenesProduccion(); // Actualiza el array cuando cambien las órdenes
        //     },
        //     deep: true,
        // },
    },
    mounted() {
        //     this.$nextTick(() => {
        //         this.configurarFlatpickr();
        //     });
        //     $("#sel_ensamblador" + this.orden.id).select2();
        this.registroOrden.observaciones = this.orden.observaciones || "";
        this.registroOrden.valor_liquidacion_ensamble =
            this.orden.valor_liquidacion_ensamble || 0;
        vue_global.numeralFormatting("#txt_liquidacion_ensamble");
    },

    template: /* vue-html */ `
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_ensamble' + orden.id">
        <div class="accordion-item shadow" :class="estadoEnsambleComp">
            <h2 class="accordion-header" :id="'accordionwithicon_ensamble'+ orden.id">
                <button :id="'btn-corte' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_ensamble'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_ensamble'+ orden.id" @click="ListarDetallesEnsamble()">
                    <i class=" ri-hammer-line"></i>&nbsp;Ensamble
                </button>
            </h2>
            <div :id="'accor_icon_ensamble'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_ensamble'+ orden.id" :data-bs-parent="'#accordionWithicon_ensamble'+ orden.id">
                <div class=" px-0 accordion-body">
                    <div v-show="mostrarContenedor =='tabla'">
                        <div class=" card-body">
                            <div class="table-responsive ">
                                <table class="table table-centered align-middle table-nowrap">
                                    <thead class="text-muted" style="background-color: white !important;">
                                        <tr class="border-bottom mx-3">
                                            <th scope="col">Fecha Inicio</th>
                                            <th scope="col">Ensamblador</th>
                                            <th scope="col">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="listaRegistros.length == 0">
                                            <td colspan="3" class="text-center">
                                                No hay información
                                            </td>
                                        </tr>
                                        <tr v-if="listaRegistros && listaRegistros.length" v-for="item in listaRegistros" :key="item.id">
                                            <td>
                                                <span>{{ convertirFechaMostrar(item.fecha_inicio) }}</span>
                                            </td>
                                            <td>
                                                <div class="avatar-group" v-if="item.ensambladores && item.ensambladores.length > 0">
                                                    <div class="avatar-group-item shadow">
                                                        <a href="javascript: void(0);">
                                                            <div class="avatar-xs">
                                                                <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.ensambladores.length <= 1">
                                                                    {{obtenerLetrasInicialesPalabras(item.ensambladores[0].name, 2)}}
                                                                </span>
                                                                <span class="avatar-title rounded-circle text-primary bg-soft-primary" v-show="item.ensambladores.length > 1">
                                                                    {{item.ensambladores.length}}
                                                                </span>
                                                            </div>
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="">
                                                <span class="me-3 ">
                                                    <i class="ri-eye-line text-success align-items-center" @click="MostrarDetalleEnsamble('ver')"></i>
                                                </span>
                                                <!-- v-if="(orden.estado_ensamble !=2 && finalizado == false) || ordenesSeleccionadas.length == 0" -->
                                                <span  class="me-3" v-show="orden.estado_ensamble != 2 && orden.estado_ensamble != 3 && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')">
                                                    <i class=" ri-edit-line f-3 text-info" @click="MostrarDetalleEnsamble('responsables')"></i>
                                                </span>
                                                <!--<span v-if="(orden.estado_ensamble !=2 && finalizado == false)" >
                                                <i class=" ri-delete-bin-line f-3 text-danger" @click="AnularDetalleEnsamble(item.id)"></i>
                                                </span>-->
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="px-2 mx-1 mb-3" v-show="mostrarContenedor == 'formulario'">
                        <div class="row">
                            <div class="col-12 mb-3 px-2">
                                <h6 class="text-muted fs-14">Liquidación</h6>
                                <input class="form-control " id="txt_liquidacion_ensamble" type="text" placeholder="$" @input="CalcularLiquidacionPorResponsable()" v-show="tipo == 'responsables'">
                                <p class="text-muted text-truncate fs-14 mb-0 text-uppercase px-0" v-text="'$'+FormatearNumeroMostrar(registroOrden.valor_liquidacion_ensamble)" v-show="tipo != 'responsables'"></p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 px-2">
                                <button class="btn btn-sm btn-soft-info d-flex align-items-center ms-auto mb-3" @click="AgregarResponsable()" v-if="tipo == 'responsables'"><i class="ri-add-line me-1"></i>Agregar</button>
                                <table class="table align-middle  table-centered  mb-0" v-show="tipo == 'responsables'">
                                    <thead class="text-muted table-light">
                                        <tr>
                                            <th scope="col">Responsable</th>
                                            <th scope="col">Liquidación</th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in ordenes_produccion_radicados_responsables">
                                            <td class="px-1" style="max-width: 191px !important; min-width: 190px !important;">
                                                <select class="form-control select2Ensamble" :id="'sel_responsable'+ index">
                                                    <option value="0" disabled selected>Seleccione...</option>
                                                    <option :value="operario.id" v-for="operario in operarios" v-text="operario.name"></option>
                                                </select>
                                            </td>
                                            <td class="px-1">
                                                <input class="form-control liqui-responsable" :id="'txt_valor_liquidacion_responsable'+index" type="text" placeholder="Liquidación" :disabled="!habilitarInputLiquidaccion">
                                            </td>
                                            <td class="px-1 text-center">
                                                <button class="btn btn-soft-danger btn-sm" @click="EliminarResponsable(index)" >
                                                    <i class="ri-delete-bin-5-line fs-16"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table align-middle  table-centered  mb-0" v-show="tipo == 'finalizar' || tipo == 'ver' || tipo == 'devolucion'">
                                    <thead class="text-muted table-light">
                                        <tr>
                                            <th scope="col" style="width: 48%;">Responsable</th>
                                            <th scope="col" style="width: 25%;" >Fechas</th>
                                            <th scope="col">Unidades</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(item, index) in ordenes_produccion_radicados_responsables">
                                            <td class="px-1">
                                                <div>
                                                    <h5 class="fs-13 my-1"><a class="text-reset" v-text="item.nombre_responsable"></a></h5>
                                                    <span class="text-muted fs-13" v-text="'$'+FormatearNumeroMostrar(item.valor_liquidacion)"></span>
                                                </div>
                                            </td>
                                            <td class="px-1">
                                                <div>
                                                    <p class="text-muted fs-12 mb-1" v-text="convertirFechaMostrar(item.fecha_inicio)"></p>
                                                    <p class="text-muted fs-12 mb-1" v-text="convertirFechaMostrar(item.fecha_fin)"></p>
                                                </div>
                                            </td>
                                            <td class="px-1">
                                                <input class="form-control liqui-responsable" :id="'txt_cantidad_unidades'+index" type="text" placeholder="Unidades" v-show="orden.estado_ensamble != 2 && orden.estado_ensamble != 3 && tipo != 'ver'">
                                                <p class="text-muted text-center text-truncate fs-14 mb-0 text-uppercase px-0" v-text="item.cantidad_unidades" v-show="orden.estado_ensamble == 2 || orden.estado_ensamble == 3 || tipo == 'ver'"></p>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <div class="row">
                                    <div class="col-12 mt-3">
                                        <label class="form-label">Observaciones</label>
                                        <textarea class="form-control" id="txt_observaciones" rows="3" placeholder="Observaciones" v-model="registroOrden.observaciones" v-show="tipo != 'ver' "></textarea>
                                        <p class="text-muted text-truncate fs-12 mb-0  px-0" v-text="registroOrden.observaciones" v-show="tipo == 'ver'"></p>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div style="text-align: right;">
                                        <button  class="btn btn-sm btn-soft-danger me-1" @click="mostrarContenedor = 'tabla'">Cancelar</button>
                                        <!--<button v-if="this.botonMostrar == 2" class="btn btn-sm btn-success" @click="ActualizarDetalleEnsamble()">Actualizar</button>-->
                                        <button class="btn btn-success btn-sm " @click="AsignarResponsableEnsamble()" v-show="tipo == 'responsables'">Asignar Responsable/s</button>
					                    <button class="btn btn-success btn-sm " @click="FinalizarEnsamble()" v-show="tipo == 'finalizar' && orden.estado_ensamble != 2">Finalizar</button>
                                        <!--<button v-if="this.botonMostrar == 0" class="btn btn-sm btn-info" @click="GuardarDetalleEnsamble()">Guardar</button>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-2" v-show="mostrarContenedor == 'devolucion'">
                        <comp-motivos-devolucion :motivos="formularioCalidad"></comp-motivos-devolucion>
                    </div>
                    <div v-show="orden.estado_ensamble == 3 && mostrarContenedor != 'formulario'" style="text-align: right;" class="me-2">
                        <button v-show="mostrarContenedor != 'devolucion'" class="btn btn-sm btn-soft-danger" @click="GestionarDevolucion()">
                            <i class="ri-repeat-fill align-middle me-1"></i> Gestionar Devolución
                        </button>
                        <button v-show="mostrarContenedor == 'devolucion'" class="btn btn-sm btn-success mt-3" @click="ReenviarDevolucionesEnsamble()">Reenviar Devolución</button>
                    </div>
                    <div v-if="orden.solicitud_material != 1 && orden.estado_ensamble == 1 && mostrarContenedor == 'tabla' && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')" style="text-align: right;" class="me-2">

                        <button  class="btn btn-sm btn-info" @click="MostrarDetalleEnsamble('finalizar')">Finalizar</button>

                    </div>
                    <div v-if="(orden.estado_ensamble == 2 || orden.solicitud_material == 1) && mostrarContenedor == 'tabla' && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')" style="text-align: right;" class="me-2">
                        <button  class="btn btn-sm btn-success" v-if="orden.estado_ensamble == 2" @click="HabilitarSolicitudMaterial()">Habilitar Solicitud Material</button>
                        <button  class="btn btn-sm btn-info" v-if="orden.solicitud_material == 1 && orden.estado_ensamble == 1" @click="FinalizarSolicitudMaterial()">Finalizar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
`,
});
