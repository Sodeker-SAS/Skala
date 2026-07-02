/**
 * Componente GENÉRICO de NOVEDADES para órdenes de producción.
 *
 * Es transversal a todos los procesos de producción (Corte, Troquelado,
 * Ensamble, Silicona, Calidad y Remisiones). El proceso y la orden llegan por
 * props desde el módulo que lo consume, por lo que el componente no tiene
 * lógica acoplada a un área específica.
 *
 * Funcionalidad:
 *   - Lista las novedades de la orden/proceso (cargadas desde el backend).
 *   - Permite crear novedades (estado inicial "Pendiente").
 *   - Permite finalizar novedades pendientes agregando una observación de cierre.
 *
 * Cada novedad muestra: quién la creó, la fecha/hora, la descripción y su
 * estado. Si está finalizada, debajo se muestra la respuesta de cierre (quién
 * la finalizó, cuándo y la observación).
 *
 * Uso:
 *   <comp-novedades-ordenes
 *       :id-orden-produccion="orden.id"
 *       :proceso="'1'"
 *       @actualizar-pendientes="..."
 *   ></comp-novedades-ordenes>
 */
Vue.component("comp-novedades-ordenes", {
    props: {
        // Id de la orden de producción a la que pertenecen las novedades
        idOrdenProduccion: {
            type: [Number, String],
            required: true,
        },
        // Proceso: '1' Corte, '2' Troquelado, '3' Ensamble, '4' Silicona,
        // '5' Calidad, '6' Remisiones
        proceso: {
            type: [Number, String],
            required: true,
        },
        // Rol del usuario (opcional; si no llega, se consulta al montar)
        tipoUser: {
            type: String,
            default: "",
        },
        // Id del usuario autenticado (opcional)
        idUsuario: {
            type: [Number, String],
            default: null,
        },
    },
    data() {
        return {
            tipoUserLocal: "",
            idUsuarioLocal: null,
            rolesPuedenFinalizar: [
                "asistenteproduccion",
                "liderproduccion",
                "admin",
            ],
            // Indica si ya se consultó el rol/id del usuario autenticado
            datosUsuarioCargados: false,
            procesosConRestriccionFinalizar: ["1", "2", "3", "4", "5", "6"],
            // Novedades cargadas desde el backend
            novedades: [],
            // Indicador de carga inicial del listado
            cargando: false,
            // Texto del textarea para crear una nueva novedad
            nuevaNovedad: "",
            // Indica si se está enviando una creación (evita doble envío)
            guardando: false,
            // Id de la novedad que se está finalizando (form en línea)
            finalizandoId: null,
            // Observación opcional al finalizar
            observacionFinalizar: "",
            // Estado expandido/colapsado del acordeón por id de novedad
            expandido: {},
            // Mapa de procesos para textos dinámicos (sin acople a un área)
            procesos: {
                1: "Corte",
                2: "Troquelado",
                3: "Ensamble",
                4: "Silicona",
                5: "Calidad",
                6: "Remisiones",
            },
        };
    },
    computed: {
        /** Nombre legible del proceso actual */
        nombreProceso() {
            return this.procesos[this.proceso] || "Producción";
        },
        /** Cantidad de novedades pendientes del proceso actual (estado == 1) */
        cantidadPendientes() {
            const procesoActual = String(this.proceso);
            return this.novedades.filter(
                (n) => n.estado == 1 && String(n.proceso) === procesoActual
            ).length;
        },
    },
    created() {
        this.tipoUserLocal = this.tipoUser || "";
        if (this.idUsuario != null && this.idUsuario !== "") {
            this.idUsuarioLocal = this.idUsuario;
        }
        if (this.tipoUserLocal && this.idUsuarioLocal != null) {
            this.datosUsuarioCargados = true;
        } else {
            this.ObtenerDatosUsuario();
        }
        this.ListarNovedades();
    },
    mounted() {
        // El componente se monta cuando su offcanvas se está mostrando. Para
        // evitar el doble scroll (el del offcanvas y el de la página completa)
        // se bloquea el scroll del body mientras el offcanvas esté abierto.
        this.offcanvasEl = this.$el.closest(".offcanvas");
        if (this.offcanvasEl) {
            this.offcanvasEl.addEventListener(
                "shown.bs.offcanvas",
                this.BloquearScrollPagina
            );
            this.offcanvasEl.addEventListener(
                "hidden.bs.offcanvas",
                this.RestaurarScrollPagina
            );
        }
        this.BloquearScrollPagina();
    },
    beforeDestroy() {
        if (this.offcanvasEl) {
            this.offcanvasEl.removeEventListener(
                "shown.bs.offcanvas",
                this.BloquearScrollPagina
            );
            this.offcanvasEl.removeEventListener(
                "hidden.bs.offcanvas",
                this.RestaurarScrollPagina
            );
        }
        this.RestaurarScrollPagina();
    },
    methods: {
        /** Restringe finalizar en corte, troquelado, ensamble y silicona */
        AplicaRestriccionFinalizar(novedad) {
            return this.procesosConRestriccionFinalizar.includes(
                String(novedad.proceso)
            );
        },
        /** Indica si el usuario actual puede finalizar la novedad */
        PuedeFinalizarNovedad(novedad) {
            if (!this.AplicaRestriccionFinalizar(novedad)) {
                return true;
            }
            if (!this.datosUsuarioCargados || this.idUsuarioLocal == null) {
                return false;
            }
            const esCreador =
                String(novedad.id_usuario_crea) ===
                String(this.idUsuarioLocal);
            const rolAutorizado = this.rolesPuedenFinalizar.includes(
                this.tipoUserLocal
            );
            return esCreador || rolAutorizado;
        },
        ObtenerDatosUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    if (respuesta.Tipo === "success") {
                        this.tipoUserLocal = respuesta.tipoUser || "";
                        this.idUsuarioLocal = respuesta.idUsuario;
                    }
                    this.datosUsuarioCargados = true;
                },
            ]);
        },
        /** Bloquea el scroll de la página completa mientras el offcanvas está abierto */
        BloquearScrollPagina() {
            document.body.style.overflow = "hidden";
        },
        /** Restaura el scroll de la página al cerrar el offcanvas */
        RestaurarScrollPagina() {
            document.body.style.overflow = "";
        },
        /** Lista las novedades de la orden/proceso desde el backend */
        ListarNovedades() {
            this.cargando = true;
            const registro = {
                idOrdenProduccion: this.idOrdenProduccion,
                proceso: String(this.proceso),
            };
            vue_global.ajax_peticion("ListarNovedadesOrden", registro, [
                (respuesta) => {
                    this.cargando = false;
                    if (respuesta.Tipo == "success") {
                        this.AplicarNovedades(respuesta.novedades || []);
                    }
                },
            ]);
        },
        /**
         * Asigna el listado y normaliza el estado expandido/colapsado.
         * Pendientes: expandidas por defecto. Finalizadas: colapsadas, salvo la
         * recién finalizada en esta sesión (idRecienFinalizada).
         */
        AplicarNovedades(novedades, opciones = {}) {
            const idRecienFinalizada = opciones.idRecienFinalizada || null;
            this.novedades = novedades;
            this.novedades.forEach((n) => {
                if (idRecienFinalizada && n.id === idRecienFinalizada) {
                    this.$set(this.expandido, n.id, true);
                } else if (this.expandido[n.id] === undefined) {
                    this.$set(this.expandido, n.id, n.estado != 2);
                }
            });
            this.$emit("actualizar-pendientes", this.cantidadPendientes);
        },
        /** Crea una nueva novedad en estado Pendiente */
        CrearNovedad() {
            const descripcion = (this.nuevaNovedad || "").trim();
            if (descripcion === "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese la descripción de la novedad",
                    timer: 1500,
                });
                return false;
            }
            if (this.guardando) return false;
            this.guardando = true;

            const registro = {
                idOrdenProduccion: this.idOrdenProduccion,
                proceso: String(this.proceso),
                descripcion: descripcion,
            };
            vue_global.ajax_peticion("CrearNovedadOrden", registro, [
                (respuesta) => {
                    this.guardando = false;
                    if (respuesta.Tipo == "success") {
                        this.AplicarNovedades(respuesta.novedades || []);
                        this.nuevaNovedad = "";
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                    } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                    }
                },
            ]);
        },
        /** Abre el formulario en línea para finalizar una novedad */
        AbrirFinalizar(novedad) {
            if (!this.PuedeFinalizarNovedad(novedad)) {
                return;
            }
            this.finalizandoId = novedad.id;
            this.observacionFinalizar = "";
        },
        /** Cancela el formulario de finalización */
        CancelarFinalizar() {
            this.finalizandoId = null;
            this.observacionFinalizar = "";
        },
        /** Finaliza la novedad enviando la observación de cierre al backend */
        ConfirmarFinalizar(novedad) {
            if (!this.PuedeFinalizarNovedad(novedad)) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "No tiene permiso para finalizar esta novedad.",
                    timer: 2500,
                });
                this.CancelarFinalizar();
                return;
            }
            const registro = {
                id: novedad.id,
                observacionCierre: (this.observacionFinalizar || "").trim(),
                // Proceso desde el que se finaliza la novedad
                procesoCierre: String(this.proceso),
            };
            vue_global.ajax_peticion("FinalizarNovedadOrden", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.AplicarNovedades(respuesta.novedades || [], {
                            idRecienFinalizada: novedad.id,
                        });
                        this.CancelarFinalizar();
                        Swal.fire({
                            icon: "success",
                            title: "Éxito",
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                    } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                    }
                },
            ]);
        },
        /** Nombre legible de un proceso a partir de su código ('1'..'6') */
        nombreDeProceso(proceso) {
            return this.procesos[proceso] || "";
        },
        /** Expande/colapsa el acordeón de una novedad (oculta la respuesta) */
        toggleNovedad(id) {
            this.$set(this.expandido, id, !this.expandido[id]);
        },
        formatoFechaTimestamp(timestamp, incluirHora = false) {
            return vue_global.formatoFechaTimestamp(timestamp, incluirHora);
        },
        /** Iniciales para el avatar a partir del nombre */
        iniciales(nombre) {
            if (!nombre) return "?";
            return nombre
                .split(" ")
                .filter(Boolean)
                .slice(0, 2)
                .map((p) => p.charAt(0).toUpperCase())
                .join("");
        },
    },
    template: /* vue-html */ `
        <div class="d-flex flex-column flex-grow-1" style="min-height: 0;">
            <div class="offcanvas-body pt-3 px-2">
                <!-- Estado de carga -->
                <div class="text-center py-5 text-muted" v-if="cargando">
                    <div class="spinner-border text-primary mb-2" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <span class="fs-12 d-block">Cargando novedades...</span>
                </div>

                <!-- Estado vacío -->
                <div class="text-center py-5 text-muted" v-else-if="novedades.length === 0">
                    <i class="ri-chat-off-line fs-22 d-block mb-2"></i>
                    <span class="fs-12">No hay novedades registradas</span>
                </div>

                <!-- Timeline con línea punteada (mismo patrón que seguimientos) -->
                <div class="profile-timeline" v-else>
                    <div class="accordion accordion-flush" id="accordionNovedades">
                        <div class="accordion-item border-0 pb-4"
                            v-for="novedad in novedades" :key="novedad.id">
                            <div :id="'heading_novedad_' + novedad.id" class="accordion-header">
                                <a class="accordion-button p-2 shadow-none d-flex align-items-start w-100"
                                    :class="{ collapsed: !expandido[novedad.id] }"
                                    href="javascript: void(0);"
                                    @click.prevent="toggleNovedad(novedad.id)">
                                    <div class="d-flex flex-grow-1 min-w-0 align-items-start w-100">
                                        <div class="flex-shrink-0 avatar-xs">
                                            <div class="avatar-title bg-soft-primary text-primary rounded-circle shadow fs-12"
                                                v-text="iniciales(novedad.nombre_crea)"></div>
                                        </div>
                                        <div class="flex-grow-1 ms-3 min-w-0 w-100">
                                            <div class="d-flex align-items-start justify-content-between gap-2 w-100">
                                                <h6 class="fs-14 text-break flex-grow-1 min-w-0 mb-0">{{ novedad.nombre_crea }}</h6>
                                                <div class="d-flex flex-shrink-0 align-items-center gap-1">
                                                    <span class="badge bg-soft-warning text-warning" v-show="novedad.estado == 1">Pendiente</span>
                                                    <span class="badge bg-soft-success text-success" v-show="novedad.estado == 2">Finalizada</span>
                                                    <span class="text-muted lh-1">
                                                        <i style="font-size: 10px;" :class="expandido[novedad.id] ? 'las la-angle-up' : 'las la-angle-down'"></i>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="mt-1 mb-0 text-break w-100">
                                                <span class="fw-semibold text-body" v-if="nombreDeProceso(novedad.proceso)">{{ nombreDeProceso(novedad.proceso) }} - </span><small class="text-muted text-uppercase">{{ formatoFechaTimestamp(novedad.fecha, true) }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div :id="'novedad-' + novedad.id"
                                :aria-labelledby="'heading_novedad_' + novedad.id"
                                class="accordion-collapse collapse"
                                :class="{ show: expandido[novedad.id] }">
                                <div class="accordion-body ms-2 ps-5 py-1 pe-1">
                                    <p class="text-muted mb-0" v-text="novedad.descripcion"></p>

                                    <!-- Acción finalizar (solo si tiene permiso) -->
                                    <div class="my-3" v-if="novedad.estado == 1 && finalizandoId != novedad.id && PuedeFinalizarNovedad(novedad)">
                                        <button type="button" class="btn btn-sm btn-success shadow-sm"
                                            @click="AbrirFinalizar(novedad)">
                                            <i class="mdi mdi-check-all align-middle me-1"></i>Finalizar novedad
                                        </button>
                                    </div>

                                    <!-- Formulario en línea para finalizar -->
                                    <div class="border border-dashed rounded-3 p-3 mt-3 bg-white shadow-sm"
                                        v-if="novedad.estado == 1 && finalizandoId == novedad.id && PuedeFinalizarNovedad(novedad)">
                                        <div class="d-flex align-items-start mb-3 pb-2 border-bottom border-light">
                                            <div class="flex-shrink-0 avatar-xs me-2">
                                                <span class="avatar-title bg-soft-success text-success rounded-circle fs-12">
                                                    <i class="mdi mdi-check-all"></i>
                                                </span>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="fs-13 mb-0 text-success">Finalizar novedad</h6>
                                                <small class="text-muted">Puede agregar una observación antes de confirmar</small>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-ghost-secondary btn-icon rounded-circle"
                                                @click="CancelarFinalizar()" title="Cancelar">
                                                <i class="ri-close-line fs-16"></i>
                                            </button>
                                        </div>
                                        <textarea v-model="observacionFinalizar" rows="3"
                                            class="form-control border-light bg-light fs-12"
                                            placeholder="Escriba una observación (opcional)..."></textarea>
                                        <div class="d-flex justify-content-end gap-2 mt-3">
                                            <button type="button" class="btn btn-sm btn-light" @click="CancelarFinalizar()">
                                                Cancelar
                                            </button>
                                            <button type="button" class="btn btn-sm btn-success" @click="ConfirmarFinalizar(novedad)">
                                                <i class="mdi mdi-check-all align-middle me-1"></i>Confirmar
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Respuesta de cierre (solo cuando está finalizada) -->
                                <div class="profile-timeline" v-if="novedad.estado == 2">
                                    <div class="accordion accordion-flush px-5 pe-2">
                                        <div class="accordion-item border-0 col-12">
                                            <div class="accordion-header">
                                                <a class="accordion-button p-2 shadow-none d-flex align-items-start w-100" href="javascript: void(0);">
                                                    <div class="d-flex flex-grow-1 min-w-0 align-items-start w-100">
                                                        <div class="flex-shrink-0 avatar-xs">
                                                            <div class="avatar-title bg-soft-success text-success rounded-circle shadow fs-12"
                                                                v-text="iniciales(novedad.nombre_modifica)"></div>
                                                        </div>
                                                        <div class="flex-grow-1 ms-3 min-w-0 w-100">
                                                            <div class="d-flex align-items-start justify-content-between gap-2 w-100">
                                                                <h6 class="fs-14 text-break flex-grow-1 min-w-0 mb-0">{{ novedad.nombre_modifica }}</h6>
                                                                <div class="d-flex flex-shrink-0 align-items-center gap-1">
                                                                    <span class="badge bg-soft-success text-success">Finalizó</span>
                                                                </div>
                                                            </div>
                                                            <div class="mt-1 mb-0 text-break w-100">
                                                                <span class="fw-semibold text-body" v-if="nombreDeProceso(novedad.proceso_cierre)">{{ nombreDeProceso(novedad.proceso_cierre) }} - </span><small class="text-muted text-uppercase">{{ formatoFechaTimestamp(novedad.fecha_cierre, true) }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            <div class="accordion-collapse collapse show">
                                                <div class="accordion-body ms-2 ps-5 py-1">
                                                    <span class="text-muted" v-if="novedad.observacion_cierre" v-text="novedad.observacion_cierre"></span>
                                                    <span class="text-muted fst-italic" v-else>Sin observación</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer fijo: crear nueva novedad -->
            <div class="offcanvas-footer border-top p-0 bg-light">
                <form @submit.prevent="CrearNovedad()">
                    <div class="rounded-3 p-3 bg-white shadow-sm">
                        <div class="d-flex align-items-start mb-2 pb-2">
                            <div class="flex-shrink-0 avatar-xs me-2">
                                <span class="avatar-title bg-soft-primary text-primary rounded-circle fs-12">
                                    <i class="ri-chat-new-line"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fs-13 mb-0 text-primary">Registrar novedad</h6>
                                <small class="text-muted">Describa el inconveniente detectado en {{ nombreProceso }}</small>
                            </div>
                        </div>
                        <textarea v-model="nuevaNovedad" rows="3"
                            class="form-control border-light bg-light fs-12"
                            placeholder="Escriba la descripción de la novedad..."></textarea>
                        <div class="d-flex justify-content-end align-items-center gap-2 mt-3">
                            <button type="button" class="btn btn-sm btn-light"
                                v-show="nuevaNovedad.trim()"
                                @click="nuevaNovedad = ''">
                                Limpiar
                            </button>
                            <button type="submit" class="btn btn-sm btn-success"
                                :disabled="!nuevaNovedad.trim() || guardando">
                                <i class="ri-add-line align-middle me-1"></i>Crear Novedad
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    `,
});
