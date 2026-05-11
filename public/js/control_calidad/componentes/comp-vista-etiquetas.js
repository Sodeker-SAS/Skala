Vue.component("comp-vista-etiquetas", {
    name: "comp-vista-etiquetas",
    data: function () {
        return {
            etiquetas_generadas: [],
            etiquetas_generadas_base: [],
            estado_filtro_activo: "1",
            cargando_etiquetas: false
        };
    },

    methods: {
        formatearFecha(fecha) {
            if (!fecha) return "-";

            const [parteFecha, parteHora] = String(fecha).split(" ");
            if (!parteFecha || !parteHora) return fecha;

            const [anio, mes, dia] = parteFecha.split("-").map(Number);
            const [horaRaw, minuto] = parteHora.split(":").map(Number);

            if (!anio || !mes || !dia || Number.isNaN(horaRaw) || Number.isNaN(minuto)) {
                return fecha;
            }

            const meses = ["Ene", "Feb", "Mar", "Abr", "May", "Jun", "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"];
            const mesTexto = meses[mes - 1] || "";

            const periodo = horaRaw >= 12 ? "PM" : "AM";
            const hora12 = (horaRaw % 12) || 12;
            const minutoTexto = String(minuto).padStart(2, "0");

            return `${dia} ${mesTexto}, ${anio} ${hora12}:${minutoTexto} ${periodo}`;
        },
        estadoTexto(estado) {
            const estadoNormalizado = String(estado);
            if (estadoNormalizado === "0") return "Anulado";
            if (estadoNormalizado === "1") return "En Planta";
            if (estadoNormalizado === "2") return "En Despacho";
            if (estadoNormalizado === "3") return "Despachado";
            return "Sin estado";
        },
        estadoClase(estado) {
            const estadoNormalizado = String(estado);
            if (estadoNormalizado === "0") return "badge bg-soft-danger my-2 text-danger";
            if (estadoNormalizado === "1") return "badge bg-soft-info my-2 text-info";
            if (estadoNormalizado === "2") return "badge bg-soft-warning my-2 text-warning";
            if (estadoNormalizado === "3") return "badge bg-soft-success my-2 text-success";
            return "badge bg-soft-secondary my-2 text-secondary";
        },
        registrarImpresionEtiqueta(idEtiqueta) {
            const id = idEtiqueta != null ? Number(idEtiqueta) : 0;
            if (!id || Number.isNaN(id) || id <= 0) {
                return;
            }
            try {
                vue_global.ajax_peticion(
                    "IncrementarCantidadImpresionesEtiqueta",
                    { id_etiqueta: id },
                    [
                        (resp) => {
                            if (!resp || resp.Tipo !== "success") {
                                console.warn("No se pudo registrar la impresión de la etiqueta:", resp);
                            }
                        },
                    ]
                );
            } catch (error) {
                console.error("Error al registrar impresión de etiqueta:", error);
            }
        },
        async imprimirEtiqueta(etiqueta, orden, radicado) {
            const jsPDFCtor = (window.jspdf && window.jspdf.jsPDF) || window.jsPDF;
            if (!jsPDFCtor) {
                Swal.fire("Alerta", "No se encontró la librería jsPDF.", "warning");
                return;
            }

            async function getQrDataUrl(text, opts = {}) {
                const safeText = text != null ? String(text) : "";
                const size = opts.width || 256;
                const ecLevel = opts.errorCorrectionLevel || "M";

                if (window.QRCode && typeof window.QRCode.toDataURL === "function") {
                    return await window.QRCode.toDataURL(safeText, {
                        width: size,
                        margin: 1,
                        errorCorrectionLevel: ecLevel,
                    });
                }

                if (window.QRCode && typeof window.QRCode.toCanvas === "function") {
                    const canvas = document.createElement("canvas");
                    await window.QRCode.toCanvas(canvas, safeText, {
                        width: size,
                        margin: 1,
                        errorCorrectionLevel: ecLevel,
                    });
                    return canvas.toDataURL("image/png");
                }

                if (typeof window.qrcode === "function") {
                    const qr = window.qrcode(0, ecLevel);
                    qr.addData(safeText);
                    qr.make();
                    return qr.createDataURL(4, 2);
                }

                throw new Error("No se encontró ninguna librería QR compatible");
            }

            const obtenerFechaCreacionEtiqueta = (idEtiqueta) =>
                new Promise((resolve) => {
                    const id = idEtiqueta != null ? Number(idEtiqueta) : 0;
                    if (!id || Number.isNaN(id) || id <= 0) {
                        resolve(null);
                        return;
                    }
                    try {
                        vue_global.ajax_peticion("ObtenerFechaCreacionEtiqueta", { id_etiqueta: id }, [
                            (resp) => {
                                if (resp && resp.Tipo === "success" && resp.fecha) {
                                    resolve(String(resp.fecha).split(" ")[0].split("T")[0]);
                                    return;
                                }
                                resolve(null);
                            },
                        ]);
                    } catch (error) {
                        console.error("No fue posible obtener la fecha de creación de la etiqueta:", error);
                        resolve(null);
                    }
                });

            const fechaActual = (await obtenerFechaCreacionEtiqueta(etiqueta?.id)) || new Date().toISOString().split("T")[0];

            const etq = {
                consecutivo_radicado: radicado?.consecutivo_radicado || "",
                nombre_obra: radicado?.nombre_obra || "",
                numero_estructura: etiqueta?.pieza || "",
                orden_produccion: orden?.orden_produccion || "",
                tipo_estructura_nombre: etiqueta?.tipo_etiqueta || "",
                indice: etiqueta?.consecutivo_etiqueta || 1,
                cantidad_etiquetas: etiqueta?.consecutivo_etiqueta_total || 1,
                cantidad: etiqueta?.cantidad || 1,
                cantidad_estructuras: orden?.cantidad_estructuras || 1,
                ubicacion: etiqueta?.ubicacion || orden?.ubicacion || "SIN DEFINIR",
                codigo_producto: etiqueta?.codigo_producto || null,
            };

            const PT_MM = 2.83465;
            const PAGE_W = 90 * PT_MM;
            const PAGE_H = 40 * PT_MM;

            const doc = new jsPDFCtor({
                unit: "pt",
                format: [PAGE_W, PAGE_H],
                orientation: "landscape",
                compress: true,
            });

            doc.setFont("Helvetica");

            try {
                const qrKey =
                    etq.codigo_producto ||
                    `${etq.orden_produccion || ""}-${etq.numero_estructura || ""}-${etq.indice || 1}-${etq.cantidad_etiquetas || 1}`;
                const qrImg = await getQrDataUrl(qrKey);

                const M_LEFT = 12 * PT_MM;
                const M_TOP = 4 * PT_MM;
                const COL_LEFT_W = 50 * PT_MM;

                const QR_X = PAGE_W - (28 * PT_MM);
                const QR_Y = M_TOP + 6;
                const QR_S = 16.5 * PT_MM;

                doc.setFont("Helvetica", "bold");

                doc.setFontSize(10.5);
                doc.text(String(etq.consecutivo_radicado), M_LEFT + 1.5, M_TOP + 5);

                doc.setFontSize(9.5);
                const obraLines = doc.splitTextToSize(String(etq.nombre_obra || ""), COL_LEFT_W);
                doc.text(obraLines, M_LEFT + 1.5, M_TOP + 17.5);

                doc.setFontSize(8.5);
                doc.text(`Cant: ${etq.cantidad}`, M_LEFT + 1.5, M_TOP + 57.3);
                doc.text(`Pza: ${etq.numero_estructura}/${etq.cantidad_estructuras}`, M_LEFT + 1.5, M_TOP + 67.3);
                doc.text(
                    `Tipo: ${etq.tipo_estructura_nombre} - ${etq.indice}/${etq.cantidad_etiquetas}`,
                    M_LEFT + 1.5,
                    M_TOP + 77.3
                );

                const ubicacionTexto = `${etq.ubicacion || "SIN DEFINIR"}`;
                const MARCA_CENTER_X = QR_X + 32;
                const MARCA_TEXT_WIDTH = 50;
                const MARCA_START_X = MARCA_CENTER_X - (MARCA_TEXT_WIDTH / 2);
                const MAX_WIDTH_UBICACION = MARCA_START_X - M_LEFT - (8 * PT_MM);
                const ubicacionLines = doc.splitTextToSize(ubicacionTexto, MAX_WIDTH_UBICACION);

                const LINE_HEIGHT = 10;
                ubicacionLines.forEach((line, index) => {
                    doc.text(index === 0 ? `Ubic: ${line}` : line, M_LEFT + 1.5, M_TOP + 87.3 + (index * LINE_HEIGHT));
                });

                const COL_DER_CENTER_X = PAGE_W - (15 * PT_MM);
                const SHIFT_UP = 3 * PT_MM;
                const QR_X_FINAL = COL_DER_CENTER_X - (QR_S / 2);

                doc.addImage(qrImg, "PNG", QR_X_FINAL, QR_Y - SHIFT_UP, QR_S, QR_S);

                doc.setFontSize(10);
                doc.setFont(undefined, "bold");
                doc.text(
                    String(etq.orden_produccion),
                    COL_DER_CENTER_X,
                    (QR_Y - SHIFT_UP) + QR_S + (4 * PT_MM),
                    { align: "center" }
                );

                doc.setFontSize(7.5);
                doc.text(
                    fechaActual,
                    COL_DER_CENTER_X,
                    (QR_Y - SHIFT_UP) + QR_S + (7.5 * PT_MM),
                    { align: "center" }
                );

                doc.setFontSize(8.5);
                doc.text("Sodeker SAS", QR_X + 32, PAGE_H - 11, { align: "center" });

                doc.save(`Etiqueta_${etq.orden_produccion || "OP"}_${fechaActual}.pdf`);
                this.registrarImpresionEtiqueta(etiqueta && etiqueta.id);
            } catch (error) {
                console.error("Error al imprimir etiqueta:", error);
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "No fue posible generar el PDF de la etiqueta.",
                });
            }
        },
        SeleccionarFiltroEstado(estado) {
            this.estado_filtro_activo = estado;
            this.ListarEtiquetasGeneradas(estado);
        },
        ListarEtiquetasGeneradas(estado = this.estado_filtro_activo) {
            this.estado_filtro_activo = estado;
            this.cargando_etiquetas = true;
            this.etiquetas_generadas = [];
            this.etiquetas_generadas_base = [];
            vue_global.ajax_peticion("ListarEtiquetasGeneradas", { estado: estado }, [
                (respuesta) => {
                    this.etiquetas_generadas = respuesta.etiquetas_generadas || [];
                    this.etiquetas_generadas_base = JSON.parse(JSON.stringify(this.etiquetas_generadas));
                    this.$nextTick(() => {
                        //si el campo de busqueda esta lleno se ejecuta la funcion buscarEtiquetas
                        let busqueda = $("#input-busqueda-etiquetas").val();
                        if (busqueda) {
                            this.buscarEtiquetas();
                        }
                        this.cargando_etiquetas = false;
                    });
                }
            ]);
        },
        buscarEtiquetas() {
            const termino = $("#input-busqueda-etiquetas").val().toLowerCase().trim();

            if (!termino) {
                this.etiquetas_generadas = JSON.parse(JSON.stringify(this.etiquetas_generadas_base));
                return;
            }

            this.etiquetas_generadas = this.etiquetas_generadas_base
                .map((radicado) => {
                    const consecutivo = String(radicado.consecutivo_radicado || "").toLowerCase();
                    const nombreObra = String(radicado.nombre_obra || "").toLowerCase();
                    const coincideRadicado = consecutivo.includes(termino) || nombreObra.includes(termino);

                    if (coincideRadicado) {
                        return {
                            ...radicado,
                            ordenes_produccion: [...(radicado.ordenes_produccion || [])]
                        };
                    }

                    const ordenesFiltradas = (radicado.ordenes_produccion || []).filter((orden) =>
                        String(orden.orden_produccion || "").toLowerCase().includes(termino)
                    );

                    if (!ordenesFiltradas.length) return null;

                    return {
                        ...radicado,
                        ordenes_produccion: ordenesFiltradas
                    };
                })
                .filter(Boolean);
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        }
    },
    mounted() {
    },

    template: /* vue-html */ `
    <div class="vista-etiquetas">
        <div class="mb-2">
            <ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0">
                <li class="nav-item" role="presentation">
                    <a role="tab" class="nav-link py-3" style="cursor:pointer;" :class="{ 'active': estado_filtro_activo === 'todos' }" @click="SeleccionarFiltroEstado('todos')">
                        <i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a role="tab" class="nav-link py-3" style="cursor:pointer;" :class="{ 'active': estado_filtro_activo === '1' }" @click="SeleccionarFiltroEstado('1')">
                        <i class="ri-building-line me-1 align-bottom"></i>&nbsp;En Planta
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a role="tab" class="nav-link py-3" style="cursor:pointer;" :class="{ 'active': estado_filtro_activo === '2' }" @click="SeleccionarFiltroEstado('2')">
                        <i class="ri-archive-line me-1 align-bottom"></i>&nbsp;En Despacho
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a role="tab" class="nav-link py-3" style="cursor:pointer;" :class="{ 'active': estado_filtro_activo === '3' }" @click="SeleccionarFiltroEstado('3')">
                        <i class="ri-truck-line me-1 align-bottom"></i>&nbsp;Despachado
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a role="tab" class="nav-link py-3" style="cursor:pointer;" :class="{ 'active': estado_filtro_activo === '0' }" @click="SeleccionarFiltroEstado('0')">
                        <i class="ri-close-circle-line me-1 align-bottom"></i>&nbsp;Anulado
                    </a>
                </li>
            </ul>
        </div>
        <div class="mb-2 p-2 bg-light rounded border">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0">
                    <i class="ri-search-line text-primary"></i>
                </span>
                <input 
                    id="input-busqueda-etiquetas"
                    type="text" 
                    class="form-control border-start-0" 
                    placeholder="Buscar por radicado, nombre de obra u orden..."
                    @keyup="buscarEtiquetas"
                >
            </div>
        </div>



   
        <div
            v-if="cargando_etiquetas"
            class="text-center  py-5 px-3 mb-2"
        >
            <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <h6 class="mb-1 text-dark">Cargando información</h6>
            <p class="text-muted mb-0 fs-13">
                Estamos consultando los registros, por favor espera un momento.
            </p>
        </div>

        <div
            v-else-if="!etiquetas_generadas || !etiquetas_generadas.length"
            class="text-center  py-5 px-3 mb-2"
        >
            <i class="ri-search-line text-muted" style="font-size: 2.25rem;"></i>
            <h6 class="mt-3 mb-1 text-dark">No hay registros para mostrar</h6>
            <p class="text-muted mb-0 fs-13">
                No encontramos etiquetas con los filtros seleccionados.
            </p>
        </div>

        <div v-else class="accordion custom-accordionwithicon" id="accordion-radicados-vista">
            <div class="accordion-item material-shadow" v-for="radicado in etiquetas_generadas">
                <h2 class="accordion-header" :id="'heading-radicado-' + radicado.id_radicado">
                    <button class="accordion-button collapsed py-2 px-3 button-radicado" type="button" data-bs-toggle="collapse"
                        :data-bs-target="'#collapse-radicado-' + radicado.id_radicado"
                        aria-expanded="false"
                        :aria-controls="'collapse-radicado-' + radicado.id_radicado">
                        <div class="row align-items-center g-2 w-100">
                            <div class="col-lg-6 col-md-7 col-12">
                                <small class="text-muted d-block">Radicado</small>
                                <h6 class="mb-0 text-info">
                                    {{ radicado.consecutivo_radicado }}
                                    <span class="text-muted fw-normal">- {{ radicado.nombre_obra }}</span>
                                </h6>
                            </div>
                            <div class="col-lg-6 col-md-5 col-12">
                               
                            </div>
                        </div>
                    </button>
                </h2>
                <div :id="'collapse-radicado-' + radicado.id_radicado" class="accordion-collapse collapse"
                    :aria-labelledby="'heading-radicado-' + radicado.id_radicado">
                    <div class="accordion-body p-2">
                        <div class="accordion custom-accordionwithicon"
                            :id="'accordion-ordenes-' + radicado.id_radicado">
                            <div class="accordion-item" v-for="orden in radicado.ordenes_produccion" >
                                <h2 class="accordion-header" :id="'heading-orden-' + radicado.id_radicado + '-' + orden.id">
                                    <button class="accordion-button btn-op-acordeon collapsed py-2" type="button" data-bs-toggle="collapse"
                                        :data-bs-target="'#collapse-orden-' + radicado.id_radicado + '-' + orden.id"
                                        aria-expanded="false"
                                        :aria-controls="'collapse-orden-' + radicado.id_radicado + '-' + orden.id">
                                        <div class="d-flex w-100 align-items-center justify-content-between gap-2 pe-2">
                                            <div class="text-start">
                                                <small class="text-muted d-block">Orden Produccion</small>
                                                <span class="fw-semibold text-muted fs-13">{{ orden.orden_produccion }}</span>
                                            </div>
                                            <div class="text-center me-3">
                                                <small class="text-muted d-block">Cant. Piezas</small>
                                                <span class="fw-semibold text-muted fs-13">{{ orden.cantidad_estructuras }}</span>
                                            </div>
                                        </div>
                                    </button>
                                </h2>
                                <div :id="'collapse-orden-' + radicado.id_radicado + '-' + orden.id" class="accordion-collapse collapse"
                                    :aria-labelledby="'heading-orden-' + radicado.id_radicado + '-' + orden.id">
                                    <div class="accordion-body p-2">
                                        <div class="table-responsive" v-if="orden.etiquetas && orden.etiquetas.length">
                                            <table class="table table-sm align-middle mb-0" style="table-layout: fixed; width: 100%;">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th class="text-nowrap" style="width: 6%">Pieza</th>
                                                        <th style="width: 19%">Tipo</th>
                                                        <th class="text-nowrap" style="width: 10%">Cant.</th>
                                                        <th style="width: 25%">Creación</th>
                                                        <th style="width: 9%">Estado</th>
                                                        <th style="width: 25%">{{estado_filtro_activo == 'todos' ? 'Anulación / Remisión' : estado_filtro_activo == '0' ? 'Anulación' : 'Remisión'}}</th>
                                                        <th class="text-center text-nowrap" style="width: 6%">Acción</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr v-for="etiqueta in orden.etiquetas" >
                                                        <td class="fs-12 fw-medium" style="width: 6%">{{ etiqueta.pieza }}</td>
                                                        <td class="fs-12 text-break" style="width: 19%">
                                                            {{ etiqueta.tipo_etiqueta }} {{ etiqueta.consecutivo_etiqueta }}/{{ etiqueta.consecutivo_etiqueta_total }}
                                                        </td>
                                                        <td class="fs-12" style="width: 10%">{{ FormatearNumeroMostrar(etiqueta.cantidad) || 1 }}</td>
                                                        <td class="fs-12 text-break" style="width: 25%">
                                                            <div class="text-break text-uppercase">{{ etiqueta.nombre_usuario_crea || "" }}</div>
                                                            <small class="text-muted d-block fs-11 text-break text-uppercase" :title="etiqueta.nombre_usuario_crea || ''">
                                                                {{ formatearFecha(etiqueta.created_at) }}
                                                            </small>
                                                        </td>
                                                        <td class="text-nowrap" style="width: 9%">
                                                            <span :class="estadoClase(etiqueta.estado)">{{ estadoTexto(etiqueta.estado) }}</span>
                                                        </td>
                                                        <td class="fs-12 text-break" style="width: 25%">
                                                            <template v-if="String(etiqueta.estado) == '0' && (estado_filtro_activo == '0' || estado_filtro_activo == 'todos')">
                                                                <div class="text-break text-uppercase">{{ etiqueta.nombre_usuario_modifica || "" }}</div>
                                                                <small class="text-muted d-block fs-11 text-break text-uppercase" :title="(etiqueta.nombre_usuario_modifica || '') + ' - ' + (etiqueta.novedades || '')">
                                                                    {{ formatearFecha(etiqueta.updated_at) }} - {{ etiqueta.novedades || "" }}
                                                                </small>
                                                            </template>
                                                            <template v-else-if="String(etiqueta.estado) != '0' && (estado_filtro_activo != '0' || estado_filtro_activo == 'todos')">
                                                                <div class="text-break text-uppercase">{{ etiqueta.usuario_crea_remision || "" }}</div>
                                                                <small class="text-muted d-block fs-11 text-break text-uppercase" :title="(etiqueta.usuario_crea_remision || '') + ' - ' + (etiqueta.fecha_crea_remision || '')">
                                                                    <span class="text-info fw-semibold">{{ etiqueta.codigo_remision || "" }}</span> - {{ formatearFecha(etiqueta.fecha_crea_remision) }}
                                                                </small>
                                                            </template>
                                                            <span v-else class="text-muted">-</span>
                                                        </td>
                                                        <td class="text-center" style="width: 6%">
                                                            <button
                                                                v-if="String(etiqueta.estado) != '0'"
                                                                type="button"
                                                                class="btn btn-soft-primary btn-sm"
                                                                @click="imprimirEtiqueta(etiqueta, orden, radicado)">
                                                                <i class="ri-printer-line"></i>
                                                            </button>
                                                            <span v-else class="text-muted fs-11">-</span>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div v-else class="alert alert-light border mb-0 py-2 fs-12 text-muted">
                                            No hay etiquetas registradas para esta orden de produccion.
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

    `,
});