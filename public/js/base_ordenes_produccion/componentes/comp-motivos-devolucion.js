/**
 * Componente reutilizable para mostrar los motivos por los que una orden
 * fue devuelta desde control de calidad. Se maneja igual en todos los
 * módulos de producción (corte, troquelado, ensamble, silicona) para
 * mantener un diseño estándar.
 *
 * Uso:
 *   <comp-motivos-devolucion
 *       :motivos="registro.formulario_calidad"
 *       :piezas="registro.piezas_devolucion"
 *   ></comp-motivos-devolucion>
 *
 * La prop `motivos` debe ser un arreglo ya parseado/filtrado con los
 * objetos { descripcion, novedades }. Si se le pasa un string JSON, el
 * componente lo parsea y filtra (item.no == 1) por sí mismo.
 *
 * La prop `piezas` recibe los consecutivos de las piezas devueltas (arreglo
 * o string JSON) y se muestran de forma general para toda la devolución,
 * no por cada motivo.
 */
Vue.component("comp-motivos-devolucion", {
    props: {
        motivos: {
            type: [Array, String],
            default: () => [],
        },
        // Piezas (consecutivos) que se devolvieron desde calidad. Puede llegar
        // como arreglo [1,3,5] o como string JSON "[1,3,5]".
        piezas: {
            type: [Array, String],
            default: () => [],
        },
        titulo: {
            type: String,
            default: "Devolución",
        },
        subtitulo: {
            type: String,
            default: "Motivos por los que se devolvió la orden",
        },
    },
    computed: {
        /** Consecutivos de las piezas devueltas, normalizados y ordenados */
        piezasDevueltas() {
            let parsed = this.piezas;
            if (typeof parsed === "string") {
                try {
                    parsed = JSON.parse(parsed || "[]");
                } catch (error) {
                    parsed = [];
                }
            }
            if (!Array.isArray(parsed)) {
                return [];
            }
            return parsed
                .map((pieza) => {
                    if (pieza && typeof pieza === "object") {
                        return Number(pieza.consecutivo ?? pieza.id ?? pieza);
                    }
                    return Number(pieza);
                })
                .filter((pieza) => !Number.isNaN(pieza))
                .sort((a, b) => a - b);
        },
        motivosNormalizados() {
            let parsed = this.motivos;
            if (typeof parsed === "string") {
                try {
                    parsed = JSON.parse(parsed || "[]");
                } catch (error) {
                    parsed = [];
                }
            }
            if (!Array.isArray(parsed)) {
                return [];
            }
            // Si los objetos traen la marca "no", solo conservamos los marcados como "no" (no cumple)
            let conMarca = parsed.some(
                (item) => item && typeof item === "object" && "no" in item
            );
            return conMarca ? parsed.filter((item) => item.no == 1) : parsed;
        },
    },
    template: /* vue-html */ `
        <div class="mt-4">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="flex-grow-1">
                    <h6 class="text-uppercase fw-semibold mb-0 fs-13" v-text="titulo"></h6>
                    <small class="text-muted fs-11" v-text="subtitulo"></small>
                </div>
                <span class="badge bg-danger-subtle text-danger rounded-pill fs-10"
                    v-show="motivosNormalizados.length > 0"
                    v-text="motivosNormalizados.length + ' motivo(s)'"></span>
            </div>
            <!-- Piezas devueltas (general para toda la devolución, no por motivo) -->
            <div class="border rounded bg-light-subtle p-2 mb-2" v-if="piezasDevueltas.length > 0">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="ri-stack-line text-primary align-middle"></i>
                    <span class="fs-11 fw-semibold text-uppercase text-muted">Piezas devueltas</span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill fs-10 ms-auto"
                        v-text="piezasDevueltas.length"></span>
                </div>
                <div class="d-flex flex-wrap gap-1">
                    <span class="badge bg-primary-subtle text-primary fw-semibold"
                        v-for="consecutivo in piezasDevueltas" :key="'pieza-dev-' + consecutivo">
                        Pieza {{ consecutivo }}
                    </span>
                </div>
            </div>

            <div class="border rounded overflow-hidden">
                <div class="text-center py-4 text-muted" v-if="motivosNormalizados.length === 0">
                    <i class="ri-checkbox-circle-line fs-18 d-block mb-1 text-success"></i>
                    <span class="fs-12">Sin motivos registrados</span>
                </div>
                <div v-else>
                    <table class="table table-centered align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr>
                                <th scope="col" class="text-break">Motivo devolución</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in motivosNormalizados" :key="'motivo-' + index">
                                <td class="px-2 text-break" style="white-space: normal;">
                                    <p class="fs-12 fw-semibold text-uppercase mb-1 text-body lh-sm text-break" v-text="item.descripcion"></p>
                                    <p class="text-muted fs-11 mb-0 lh-sm text-break" v-if="item.novedades">
                                        <span class="text-break" v-text="item.novedades"></span>
                                    </p>
                                    <span class="text-muted fst-italic fs-11" v-else>Sin observaciones</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    `,
});
