Vue.component("comp-lista-ordenes-produccion", {
    data: function () {
        return {
            estadosActividadClass: {
                pendiente: "bg-light text-body",
                en_proceso: "bg-warning text-light",
                finalizado: "bg-success text-light",
            },

            estadosGeneralClass: {
                pendiente: "alert-info alert-border-left",
                en_proceso: "alert-warning alert-border-left",
                finalizado: "alert-success alert-border-left",
            },
            infogeneral: {},
        };
    },
    methods: {
        formatearFecha(inputDate) {
            // Check if inputDate is defined and is a string
            if (typeof inputDate !== "string") {
                console.error("Invalid input date:", inputDate);
                return ""; // Return an empty string or a default value
            }

            const [year, month, day] = inputDate.split("-");
            const date = new Date(year, month - 1, day); // Los meses en JavaScript son indexados desde 0

            const options = { day: "2-digit", month: "short", year: "numeric" };
            const formattedDate = new Intl.DateTimeFormat(
                "es-ES",
                options
            ).format(date);

            return formattedDate.replace(/\./g, "");
        },

        formatearNumeros(numero) {
            return vue_global.formatear_numeros(numero);
        },

        listarAdjuntosIngenieria() {
            if (this.adjuntosIngenieria.length > 0) {
                return;
            }

            const registro = {
                idItemRadicado: this.orden.id_item_radicado,
            };

            vue_global.ajax_peticion(
                "ListarAdjuntosIngenieriaOrdenProduccion",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            if (respuesta.adjuntosIngenieria.length == 0) {
                                return;
                            }

                            this.adjuntosIngenieria =
                                respuesta.adjuntosIngenieria;
                            this.adjuntosIngenieria.forEach((adjunto) => {
                                switch (adjunto.tipo_documento) {
                                    case 2:
                                        this.adjuntosPlanosProduccion.push(
                                            adjunto
                                        );
                                        break;

                                    case 5:
                                        this.adjuntosConsolidadoAccesorios.push(
                                            adjunto
                                        );
                                        break;
                                    case 6:
                                        this.adjuntosConsolidadoAluminio.push(
                                            adjunto
                                        );
                                        break;
                                    case 7:
                                        this.adjuntosConsolidadoCristal.push(
                                            adjunto
                                        );
                                        break;
                                }
                            });
                        }
                    },
                ]
            );
        },

        traerInformacionOrdenProduccion() {
            this.listarAdjuntosIngenieria();
        },

        enviarOrdenProduccionDespacho() {
            const registro = {
                idOrdenProduccion: this.orden.id,
            };

            vue_global.ajax_peticion(
                "EnviarOrdenProduccionDespacho",
                registro,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            swal.fire({
                                title: "Orden de producción enviada a despacho",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            });

                            this.orden.estado = 3;
                        }
                    },
                ]
            );
        },

        MostrarRadicado(id, accion, estado) {
            // Llamar a tu función AJAX con el ID

            // this.$root.idCompartido = id;
            window.localStorage.setItem("idCompartido", id);
            // window.location.href = `/radicacion`;
            this.$nextTick(() => {
                console.log(estado.toString());
                window.open("/radicacion", "_blank");
            });
        },

        VerQrCode() {
            $("#modal_qr_code").modal("show");
        },
    },
    computed: {
        tieneEstadoEnsambleFinalizado() {
            return this.ordenesSeleccionadas.some(
                (orden) => orden.estado_ensamble == 2
            );
        },
        tieneEstadoCalidadFinalizado() {
            return this.ordenesSeleccionadas.some(
                (orden) => orden.estado_calidad == 2
            );
        },
    },
    props: [
        "orden", // solo una orden seleccionada {}
        "ordenesSeleccionadas", // mas de una orden seleccionada []
        "adjuntosPlanosProduccion",
        "adjuntosConsolidadoAccesorios",
        "adjuntosConsolidadoAluminio",
        "adjuntosConsolidadoCristal",
        "operariosCorte",
        "operariosTroquelado",
        "operariosEnsamble",
        "operariosSupervisores",
        "tipoUser",
        "idUsuario",
    ],
    mounted() {
        // this.traerInformacionOrdenProduccion();
    },
    template: /* vue-html */ `
    <div>
        <h6 class="text-muted mb-3 text-uppercase fw-semibold">Actividades</h6>
        <div class="row mb-3" v-if="ordenesSeleccionadas.length == 0 && (tipoUser == 'admin'  || tipoUser == 'supervisor_corte' || tipoUser == 'corte' || tipoUser == 'cortador' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'auditoriaProduccion' || tipoUser == 'direccionCalidad' || tipoUser == 'asistenteCalidad')">
            <comp-registro-corte 
                :orden="orden"
                :operarios="operariosCorte"
                :tipo-user="tipoUser"
            ></comp-registro-corte>
        </div> 

        <div class="row mb-3" v-if="ordenesSeleccionadas.length == 0 && (tipoUser == 'admin' || tipoUser == 'supervisor_troquelado' || tipoUser == 'troquelador' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'auditoriaProduccion' || tipoUser == 'direccionCalidad' || tipoUser == 'asistenteCalidad')">
            <comp-registro-troquelado 
                :orden="orden"
                :operarios="operariosTroquelado"
                :tipo-user="tipoUser"
            ></comp-registro-troquelado>
        </div>

        <!--<div class="row mb-3" v-if="(tipoUser == 'admin' || tipoUser == 'supervisor_ensamble' || tipoUser == 'ensamblador' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')">
            <comp-registro-ensamble v-if="!tieneEstadoEnsambleFinalizado"
                :orden="orden" 
                :ordenes-seleccionadas="ordenesSeleccionadas"
                :operarios="operariosEnsamble"
            ></comp-registro-ensamble>
            <div class="acitivity-item d-flex" v-else>
                <div class="flex-shrink-0">
                    <div class="avatar-xs acitivity-avatar rounded-circle shadow">
                        <div class="avatar-title rounded-circle bg-soft-danger text-danger">
                            <i class="ri-shopping-bag-line"></i>
                        </div>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1">Ensamble <span class="badge bg-danger-subtle text-danger align-middle ms-1">Bloqueado</span></h6>
                    <p class="text-muted mb-2">Algunas de las órdenes seleccionadas ya han sido finalizadas.</p>
                </div>
            </div>
        </div>-->
        <div class="row mb-3" v-if="(tipoUser == 'admin' || tipoUser == 'supervisor_ensamble' || tipoUser == 'ensamblador' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'auditoriaProduccion' || tipoUser == 'direccionCalidad' || tipoUser == 'asistenteCalidad')">
            <comp-control-ensamble v-if="!tieneEstadoEnsambleFinalizado"
                :orden="orden"
                :operarios="operariosEnsamble"
                :tipo-user="tipoUser"
            ></comp-control-ensamble>
            <div class="acitivity-item d-flex" v-else>
                <div class="flex-shrink-0">
                    <div class="avatar-xs acitivity-avatar rounded-circle shadow">
                        <div class="avatar-title rounded-circle bg-soft-danger text-danger">
                            <i class="ri-shopping-bag-line"></i>
                        </div>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1">Ensamble <span class="badge bg-danger-subtle text-danger align-middle ms-1">Bloqueado</span></h6>
                    <p class="text-muted mb-2">Algunas de las órdenes seleccionadas ya han sido finalizadas.</p>
                </div>
            </div>
        </div>

        <!--<div class="row mb-3" v-if="ordenesSeleccionadas.length == 0 && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion')">
            <comp-registro-liquidacion-ensamble
                :orden="orden"
                :id-usuario="idUsuario"
            ></comp-registro-liquidacion-ensamble>
        </div>-->

        <div class="row mb-3" v-if="(tipoUser == 'admin' || tipoUser == 'supervisor_calidad' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'auditoriaProduccion' || tipoUser == 'direccionCalidad' || tipoUser == 'asistenteCalidad')">
            <!---<comp-registro-calidad v-if="!tieneEstadoCalidadFinalizado"
                :orden="orden"
                :ordenes-seleccionadas="ordenesSeleccionadas"
                :operarios="operariosSupervisores"
                :tipo-user="tipoUser"
            ></comp-registro-calidad>
            <div class="acitivity-item py-3 d-flex" v-else>
                <div class="flex-shrink-0">
                    <div class="avatar-xs acitivity-avatar rounded-circle shadow">
                        <div class="avatar-title rounded-circle bg-soft-danger text-danger">
                            <i class="ri-shopping-bag-line"></i>
                        </div>
                    </div>
                </div>
                <div class="flex-grow-1 ms-3">
                    <h6 class="mb-1">Calidad <span class="badge bg-danger-subtle text-danger align-middle ms-1">Bloqueado</span></h6>
                    <p class="text-muted mb-2">De las ordenes seleccionadas ya hay finalizadas</p>
                    <small class="mb-0 text-muted">16 Nov</small>
                </div>
            </div>-->
            <!--<comp-registro-calidad-parciales
                :orden="orden"
                :operarios="operariosSupervisores"
                :tipo-user="tipoUser"
            ></comp-registro-calidad-parciales>-->
            <comp-registro-calidad
                :orden="orden"
                :operarios="operariosSupervisores"
                :tipo-user="tipoUser"
            ></comp-registro-calidad>
        </div>

        <div class="row mb-3" v-if="ordenesSeleccionadas.length == 0 && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'auditoriaProduccion' || tipoUser == 'direccionCalidad' || tipoUser == 'asistenteCalidad')">
            <comp-registro-silicona
                :orden="orden"
                :tipo-user="tipoUser"
            ></comp-registro-silicona>
        </div>


        <div class="row mb-3" v-if="ordenesSeleccionadas.length == 0 && (tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'liderproduccion' || tipoUser == 'auditoriaProduccion' || tipoUser == 'auxiliarlogistico' || tipoUser == 'direccionCalidad' || tipoUser == 'asistenteCalidad' )">
            <comp-registro-despacho
                :orden="orden"
                :tipo-user="tipoUser"
            ></comp-registro-despacho>
        </div>

        <h6 class="text-muted my-4 text-uppercase fw-semibold">Información Órden</h6>
        <div class="table-responsive">
            <table class="table mb-0">
                <tbody>
                    <tr>
                        <th>Código :</th>
                        <td class="text-end" v-text="orden.orden_produccion">99999999999</td>
                    </tr>
                    <tr>
                        <th>Fecha elaboración : </th>
                        <td class="text-end text-uppercase" v-text="formatearFecha(orden.fecha_ok_ingenieria)">Feb 20, 2024</td>
                    </tr>
                    <tr>
                        <th>Ciudad : </th>
                        <td class="text-end text-uppercase" v-text="orden.nombre_municipio">Bucaramanga</td>
                    </tr>
                    <tr>
                        <th>Sistema : </th>
                        <td class="text-end text-uppercase" v-text="orden.sistema_produccion">Nova Milano</td>
                    </tr>
                    <tr>
                        <th>Color : </th>
                        <td class="text-end text-uppercase" v-if="orden.color_aluminio" v-text="orden.color_aluminio">Negro liso mate</td>
                        <td class="text-end text-uppercase" v-else-if="orden.color_aluminio_import" v-text="orden.color_aluminio_import">Negro liso mate</td>
                        <td class="text-end text-uppercase" v-else>sin definir</td>
                    </tr>
                    <tr>
                        <th>Descripción : </th>
                        <td class="text-end text-uppercase" v-text="orden.descripcion">Ventana proyectante svelte 50 cw 30</td>
                    </tr>
                    <tr>
                        <th>Remisión : </th>
                        <td class="text-end text-uppercase" v-text="orden.all_remisiones">99999-99999</td>
                    </tr>
                    <tr>
                        <th>Cantidad : </th>
                        <td class="text-end text-uppercase" v-text="orden.cantidad_estructuras">999</td>
                    </tr>
                    <tr>
                        <th>Medidas : </th>
                        <td class="text-end text-uppercase"><span v-text="orden.largo + ' '"></span> X <span v-text="' ' + orden.alto"></span></td>
                    </tr>
                    <tr>
                        <th>Área : </th>
                        <td class="text-end text-uppercase" v-text="orden.area">9999</td>
                    </tr>
                    <tr>
                        <th>Línea : </th>
                        <td class="text-end text-uppercase" v-text="orden.linea_produccion">L6</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row text-center mt-3"  v-if="ordenesSeleccionadas.length == 0">
            <div class="d-grid gap-2" >
                <a href="javascript:void(0);" class="link-primary" @click="MostrarRadicado(orden.id_radicado,'ver',orden.estado)">Ver radicado<i class="ri-arrow-right-s-line align-middle ms-1"></i></a>
            </div>
        </div>

        <div class="row" v-if="ordenesSeleccionadas.length == 0">
            <comp-lista-adjuntos
                :nombre-carpeta="'Planos producción'"
                :adjuntos="adjuntosPlanosProduccion"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>

            <comp-lista-adjuntos
                :nombre-carpeta="'Consolidado accesorios'"
                :adjuntos="adjuntosConsolidadoAccesorios"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>
            <comp-lista-adjuntos
                :nombre-carpeta="'Consolidado aluminio'"
                :adjuntos="adjuntosConsolidadoAluminio"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>
            <comp-lista-adjuntos
                :nombre-carpeta="'Consolidado cristal'"
                :adjuntos="adjuntosConsolidadoCristal"
                :ref="'lista-adjuntos'"
            ></comp-lista-adjuntos>
        </div>
    </div>
`,
});
