/**
 * Componente Kanban para el módulo de Solicitudes de Cotizaciones.
 *
 * Columnas (macro-estado del flujo):
 *   Sin Asignar -> sin presupuestador asignado
 *   Asignado    -> tiene presupuestador (estado_presupuesto 0 o 1) y sin cotización asociada
 *   En proceso  -> tiene cotización asociada, o estado_presupuesto 2, 3 o 4
 *   Finalizado  -> estado_presupuesto 5
 *
 * El estado interno de cada solicitud (En Presupuesto, Esperando Precio Proveedor,
 * etc.) se muestra como badge dentro de cada tarjeta.
 *
 * Recibe la lista de solicitudes por prop y emite el evento "ver" con el id de la
 * solicitud cuando se hace click en una tarjeta, para que el padre abra el modal.
 */
Vue.component("comp-kanban-solicitudes", {
    props: {
        solicitudes: {
            type: Array,
            default: () => [],
        },
    },
    data() {
        return {
            columnas: [
                { key: "sin_asignar", titulo: "Sin Asignar", color: "danger", icono: "ri-user-unfollow-line" },
                { key: "asignado", titulo: "Asignado", color: "info", icono: "ri-user-follow-line" },
                { key: "en_proceso", titulo: "En proceso", color: "warning", icono: "ri-loader-2-line" },
                { key: "finalizado", titulo: "Finalizado", color: "success", icono: "ri-checkbox-circle-line" },
            ],
            // Estado interno de cada solicitud (estado_presupuesto)
            estadosPresupuesto: {
                0: { texto: "Sin actividad", color: "secondary" },
                1: { texto: "En Presupuesto", color: "warning" },
                2: { texto: "Esperando Precio Proveedor", color: "info" },
                3: { texto: "Esperando Valoración Ingeniería", color: "secondary" },
                4: { texto: "Esperando Respuesta Asesor", color: "dark" },
                5: { texto: "Finalizado", color: "success" },
            },
        };
    },
    computed: {
        columnasConSolicitudes() {
            return this.columnas.map((col) => {
                const items = this.solicitudes.filter(
                    (s) => this.columnaDe(s) === col.key
                );
                return Object.assign({}, col, { items: items });
            });
        },
    },
    methods: {
        // Determina a qué columna pertenece una solicitud
        columnaDe(s) {
            const ep = Number(s.estado_presupuesto || 0);
            if (ep === 5) return "finalizado";
            if (!s.id_presupuestador || s.id_presupuestador == 0) return "sin_asignar";
            if (s.tiene_cotizacion) return "en_proceso"; // ya se inició una cotización asociada
            if (ep >= 2 && ep <= 4) return "en_proceso";
            return "asignado"; // tiene presupuestador y estado_presupuesto 0 o 1
        },
        estadoSolicitud(s) {
            const ep = Number(s.estado_presupuesto || 0);
            return this.estadosPresupuesto[ep] || this.estadosPresupuesto[0];
        },
        verSolicitud(id) {
            this.$emit("ver", id);
        },
        formatoFecha(fecha) {
            if (window.vue_global && typeof vue_global.formatoFechaTimestamp === "function") {
                return vue_global.formatoFechaTimestamp(fecha);
            }
            return fecha;
        },
    },
    template: `
        <div class="kanban-board d-flex gap-3 pb-2">
            <div class="kanban-col" v-for="col in columnasConSolicitudes" :key="col.key">
                <div class="card mb-0 h-100">
                    <div class="card-header d-flex align-items-center py-2" :class="'border-top border-3 border-' + col.color">
                        <i :class="col.icono + ' me-2 fs-16 text-' + col.color"></i>
                        <h6 class="card-title mb-0 flex-grow-1 text-uppercase fs-12" v-text="col.titulo"></h6>
                        <span class="badge rounded-pill" :class="'badge-soft-' + col.color" v-text="col.items.length"></span>
                    </div>
                    <div class="card-body p-2 kanban-col-body">
                        <p v-if="col.items.length === 0" class="text-muted text-center small my-3 mb-0">Sin solicitudes</p>
                        <div class="card kanban-card mb-2 shadow-sm border" v-for="item in col.items" :key="item.id" @click="verSolicitud(item.id)">
                            <div class="card-body p-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge badge-soft-info" v-text="'#' + item.codigo"></span>
                                    <small class="text-muted" v-text="formatoFecha(item.created_at)"></small>
                                </div>
                                <h6 class="fs-13 mb-1 text-truncate text-uppercase" :title="item.obra" v-text="item.obra || 'Sin negocio'"></h6>
                                <p class="text-muted mb-1 fs-12 text-truncate" :title="item.tercero">
                                    <i class="ri-user-3-line me-1"></i><span v-text="item.tercero || 'Sin cliente'"></span>
                                </p>
                                <p class="mb-1 fs-12 text-truncate" :class="item.presupuestador ? 'text-muted' : 'text-danger'" :title="item.presupuestador">
                                    <i class="ri-briefcase-4-line me-1"></i><span v-text="item.presupuestador || 'Sin presupuestador'"></span>
                                </p>
                                <span class="badge" :class="'badge-soft-' + estadoSolicitud(item).color" v-text="estadoSolicitud(item).texto"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `,
});
