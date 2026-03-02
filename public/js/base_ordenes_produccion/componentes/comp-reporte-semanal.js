Vue.component("comp-reporte-semanal", {
    data: function () {
        return {
            reporteSemanalOpeObra: [],
            reporteSemanalOpeRadicado: [],
            activeAccordions: [],
            activeAccordionsObra: [],
            totalGeneral: 0,
            tabActive: "obra",
            ordenesProduccionRadicados: [],
        };
    },
    computed: {
        reporteActual() {
            return this.tabActive === "radicado" ? this.reporteSemanalOpeRadicado : this.reporteSemanalOpeObra;
        },
        nivelIntermedioKey() {
            return this.tabActive === "radicado" ? "radicados" : "obras";
        },
    },
    watch: {
        tabActive() {
            this.activeAccordions = [];
            this.activeAccordionsObra = [];
        },
    },
    methods: {
        isAccordionActive(index) {
            // Verifica si el acordeón con este índice está activo
            return this.activeAccordions.includes(index);
        },
        toggleAccordion(index) {
            const isActive = this.isAccordionActive(index);
            if (isActive) {
                // Si el acordeón ya está activo, lo cerramos
                this.activeAccordions = this.activeAccordions.filter(
                    (i) => i != index
                );
            } else {
                // Si no está activo, lo abrimos
                this.activeAccordions.push(index);
            }
        },
        formatearNumero(numero) {
            // Redondear el número primero
            numero = Math.round(numero); // Redondeamos el número al entero más cercano
            return vue_global.FormatearNumeroMostrar(numero);
        },
        isAccordionActiveObra(index) {
            // Verifica si el acordeón con este índice está activo
            return this.activeAccordionsObra.includes(index);
        },
        toggleAccordionObra(index) {
            const isActive = this.isAccordionActiveObra(index);
            if (isActive) {
                // Si el acordeón ya está activo, lo cerramos
                this.activeAccordionsObra = this.activeAccordionsObra.filter(
                    (i) => i != index
                );
            } else {
                // Si no está activo, lo abrimos
                this.activeAccordionsObra.push(index);
            }
        },
        FiltrarOrdenesXActividad(ids_ordenes, id_obra, id_sistema_produccion, id_radicado) {
            vue_base_ordenes_produccion.FiltrarOrdenesXActividad(
                ids_ordenes,
                id_obra,
                id_sistema_produccion,
                id_radicado
            );
        },
        GenerarReporteSemanalOpe() {
            this.reporteSemanalOpeRadicado = [];
            this.reporteSemanalOpeObra = [];
            this.mostrarComponenteSemanal = true;
            vue_global.ajax_peticion("GenerarReporteSemanalOpe", null, [
                (respuesta) => {
                    this.reporteSemanalOpeObra = respuesta.reporteSemanalOpe || respuesta.reporteSemanalOpeObra || [];
                    this.reporteSemanalOpeRadicado = respuesta.reporteSemanalOpePorRadicado || [];
                    this.totalGeneral = respuesta.totalGeneral;
                    this.ordenesProduccionRadicados = respuesta.ordenes_produccion_radicados || [];
                    if (this.modulo == "ordenes_produccion") {
                        vue_base_ordenes_produccion.totalGeneral =
                            respuesta.totalGeneral;
                    } else if (this.modulo == "compras") {
                        vue_radicacion.totalGeneral = respuesta.totalGeneral;
                    }
                    // Mostrar el offcanvas con jQuery

                    // Suponiendo que `this.reporteSemanalOpeObra` contiene los datos con las actividades y las obras
                    this.reporteSemanalOpeObra.forEach((actividad) => {
                        // Ordenamos el array de 'obras' por el campo 'nombre_obra'
                        actividad.obras.sort((a, b) => {
                            if (a.nombre_obra < b.nombre_obra) {
                                return -1; // 'a' debe ir antes que 'b'
                            }
                            if (a.nombre_obra > b.nombre_obra) {
                                return 1; // 'b' debe ir antes que 'a'
                            }
                            return 0; // Si son iguales, no cambian de posición
                        });
                    });
                    this.reporteSemanalOpeRadicado.forEach((actividad) => {
                        if (!actividad.radicados) return;
                        actividad.radicados.sort((a, b) => {
                            const cA = String(a.nombre_obra || '');
                            const cB = String(b.nombre_obra || '');
                            if (cA < cB) return -1;
                            if (cA > cB) return 1;
                            return 0;
                        });
                    });
                },
            ]);
        },
        // exportarReporteSemanalOpe() {
        //     const fecha = new Date();
        //     const fechaActual =
        //         fecha.getFullYear() +
        //         "-" +
        //         String(fecha.getMonth() + 1).padStart(2, "0") +
        //         "-" +
        //         String(fecha.getDate()).padStart(2, "0");

        //     // Usar datos según el tab activo (obra o radicado)
        //     const esPorRadicado = this.tabActive === "radicado";
        //     const data = esPorRadicado ? this.reporteSemanalOpeRadicado : this.reporteSemanalOpeObra;
        //     const nivelKey = esPorRadicado ? "radicados" : "obras";
        //     const sufijoArchivo = esPorRadicado ? "_Por_Radicado" : "_Por_Obra";
        //     const fileName = `Reporte_Semanal_${fechaActual}${sufijoArchivo}.xlsx`;

        //     const workbook = new ExcelJS.Workbook();
        //     const worksheet = workbook.addWorksheet(esPorRadicado ? "Reporte Semanal (Radicado)" : "Reporte Semanal (Obra)");

        //     // Encabezados desde columna A: A–N (14 campos), O–Q vacías, R y S para ACTIVIDAD y ÁREA X CANTIDAD
        //     const headersAtoN = [
        //         "RADICADO",
        //         "ESTRUCTURA",
        //         "ORDEN PRODUCCION",
        //         "NOMBRE OBRA",
        //         "CIUDAD",
        //         "ACTIVIDAD",
        //         "DESCRIPCION",
        //         "COLOR",
        //         "CANTIDAD",
        //         "SISTEMA",
        //         "ANCHO",
        //         "ALTO",
        //         "AREA",
        //         "AREA X CANTIDAD",
        //     ];
        //     // Columnas A–S: 14 headers + O,P,Q vacías + R,S (ACTIVIDAD, ÁREA X CANTIDAD)
        //     const headerValues = [...headersAtoN, "", "", "", "ACTIVIDAD", "ÁREA X CANTIDAD (M2)"];
        //     worksheet.getRow(1).values = headerValues;
        //     worksheet.getRow(1).font = { name: "Arial", size: 12, bold: true };
        //     worksheet.getRow(1).alignment = { vertical: "middle", horizontal: "center" };

        //     // Anchos para columnas A–S
        //     for (let c = 1; c <= 14; c++) worksheet.getColumn(c).width = 18;
        //     worksheet.getColumn(18).width = 40; // R (Actividad)
        //     worksheet.getColumn(19).width = 30; // S (Área x Cantidad)

        //     const fillGray = {
        //         type: "pattern",
        //         pattern: "solid",
        //         fgColor: { argb: "FFDDDDDD" },
        //     };
        //     for (let col = 1; col <= 19; col++) {
        //         if (col == 17) continue; // Columna Q sin color
        //         worksheet.getRow(1).getCell(col).fill = fillGray;
        //     }

        //     worksheet.addRow([]);

        //     const formatNumber = "#,##0.00";
        //     const colR = 18;
        //     const colS = 19;
        //     const emptyPrefix = Array(17).fill(""); // A–Q vacías para el body

        //     // Procesar datos jerárquicos (obras o radicados según tab activo)
        //     data.forEach((actividad) => {
        //         const itemsNivel = actividad[nivelKey] || [];

        //         const actividadRow = worksheet.addRow([
        //             ...emptyPrefix,
        //             actividad.nombre_actividad.toUpperCase(),
        //             actividad.total,
        //         ]);
        //         actividadRow.font = { name: "Arial", size: 12, bold: true };
        //         actividadRow.alignment = { vertical: "middle", horizontal: "left" };
        //         actividadRow.getCell(colS).alignment = { vertical: "middle", horizontal: "right" };
        //         actividadRow.getCell(colS).numFmt = formatNumber;
        //         actividadRow.getCell(colR).fill = fillGray;
        //         actividadRow.getCell(colS).fill = fillGray;

        //         itemsNivel.forEach((subitem) => {
        //             const etiqueta = esPorRadicado
        //                 ? `${subitem.consecutivo_radicado || ""} - ${subitem.nombre_obra || ""}`.trim()
        //                 : (subitem.nombre_obra || "").toUpperCase();

        //             const subitemRow = worksheet.addRow([...emptyPrefix, etiqueta, subitem.total]);
        //             subitemRow.font = { name: "Arial", size: 12, italic: false };
        //             subitemRow.alignment = { vertical: "middle", horizontal: "left" };
        //             subitemRow.getCell(colS).alignment = { vertical: "middle", horizontal: "right" };
        //             subitemRow.getCell(colS).numFmt = formatNumber;

        //             (subitem.sistemas || []).forEach((sistema) => {
        //                 const sistemaRow = worksheet.addRow([
        //                     ...emptyPrefix,
        //                     String(sistema.nombre_sistema || "").toUpperCase(),
        //                     sistema.total,
        //                 ]);
        //                 sistemaRow.font = {
        //                     name: "Arial",
        //                     size: 11,
        //                     italic: false,
        //                     color: { argb: "FF808080" },
        //                 };
        //                 sistemaRow.alignment = { vertical: "middle", horizontal: "left" };
        //                 sistemaRow.getCell(colS).alignment = { vertical: "middle", horizontal: "right" };
        //                 sistemaRow.getCell(colS).numFmt = formatNumber;
        //             });
        //         });

        //         worksheet.addRow([]);
        //     });
        //     this.ordenesProduccionRadicados.forEach((orden) => {
        //         let linea = worksheet.addRow([
        //             orden.consecutivo_radicado,   // A
        //             orden.numero_estructura,      // B
        //             orden.orden_produccion,       // C
        //             orden.nombre_obra,            // D
        //             orden.nombre_municipio,       // E
        //             orden.actividad_id,           // F
        //             orden.descripcion,            // G
        //             orden.color_aluminio,         // H
        //             orden.cantidad_estructuras,   // I
        //             orden.sistema_produccion,     // J
        //             orden.largo,                  // K
        //             orden.alto,                   // L
        //             orden.area,                   // M
        //             orden.total,                  // N
        //             "",                           // O
        //             "", "", ""                    // P–Q
        //         ]);
            
        //         linea.font = { name: "Arial", size: 12 };
        //         linea.alignment = { vertical: "middle", horizontal: "left" };
        //     });

        //     // Fila total: A–Q vacías, R = "TOTAL", S = totalGeneral
        //     const totalRow = worksheet.addRow([...emptyPrefix, "TOTAL", this.totalGeneral]);
        //     totalRow.font = { name: "Arial", size: 12, bold: true };
        //     totalRow.alignment = { vertical: "middle", horizontal: "left" };
        //     totalRow.getCell(colS).alignment = { vertical: "middle", horizontal: "right" };
        //     totalRow.getCell(colS).numFmt = formatNumber;
        //     totalRow.getCell(colR).fill = fillGray;
        //     totalRow.getCell(colS).fill = fillGray;

        //     // Descargar el archivo
        //     workbook.xlsx.writeBuffer().then((buffer) => {
        //         const blob = new Blob([buffer], {
        //             type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        //         });
        //         const link = document.createElement("a");
        //         link.href = URL.createObjectURL(blob);
        //         link.download = fileName;
        //         link.click();
        //     });
        // },
        exportarReporteSemanalOpe() {
            const fecha = new Date();
            const fechaActual =
                fecha.getFullYear() +
                "-" +
                String(fecha.getMonth() + 1).padStart(2, "0") +
                "-" +
                String(fecha.getDate()).padStart(2, "0");
        
            const esPorRadicado = this.tabActive === "radicado";
            const data = esPorRadicado ? this.reporteSemanalOpeRadicado : this.reporteSemanalOpeObra;
            const nivelKey = esPorRadicado ? "radicados" : "obras";
            const sufijoArchivo = esPorRadicado ? "_Por_Radicado" : "_Por_Obra";
            const fileName = `Reporte_Semanal_${fechaActual}${sufijoArchivo}.xlsx`;
        
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet(
                esPorRadicado ? "Reporte Semanal (Radicado)" : "Reporte Semanal (Obra)"
            );
        
            // =========================
            // HEADER A–S
            // =========================
            const headersAtoN = [
                "RADICADO",
                "EST.",
                "N. OP",
                "NOMBRE OBRA",
                "CIUDAD",
                "ACTIVIDAD",
                "DESCRIPCION",
                "COLOR",
                "CANT.",
                "SISTEMA",
                "ANCHO",
                "ALTO",
                "AREA",
                "AREA X CANTIDAD",
                "LINEA",
                "FECHA INICIO PLANTA",
            ];
        
            const headerValues = [...headersAtoN, "", "ACTIVIDAD", "ÁREA X CANTIDAD (M2)"];
            worksheet.getRow(1).values = headerValues;
            worksheet.getRow(1).font = { name: "Arial", size: 12, bold: true };
            worksheet.getRow(1).alignment = { vertical: "middle", horizontal: "center" };
        
            // Anchos por columna
            worksheet.getColumn(1).width = 16;   // RADICADO
            worksheet.getColumn(2).width = 12;   // ESTRUCTURA
            worksheet.getColumn(3).width = 18;   // ORDEN PRODUCCION
            worksheet.getColumn(4).width = 24;   // NOMBRE OBRA
            worksheet.getColumn(5).width = 18;   // CIUDAD
            worksheet.getColumn(6).width = 18;   // ACTIVIDAD
            worksheet.getColumn(7).width = 24;   // DESCRIPCION
            worksheet.getColumn(8).width = 22;   // COLOR
            worksheet.getColumn(9).width = 12;   // CANTIDAD
            worksheet.getColumn(10).width = 18;  // SISTEMA
            worksheet.getColumn(11).width = 18;  // ANCHO
            worksheet.getColumn(12).width = 18;  // ALTO
            worksheet.getColumn(13).width = 18;  // AREA
            worksheet.getColumn(14).width = 22;  // AREA X CANTIDAD
            worksheet.getColumn(15).width = 18;  // LINEA
            worksheet.getColumn(16).width = 24;  // FECHA INICIO PLANTA
            worksheet.getColumn(17).width = 18;  // Q
            worksheet.getColumn(18).width = 40;  // R ACTIVIDAD
            worksheet.getColumn(19).width = 30;  // S ÁREA X CANTIDAD (M2)
        
            const fillGray = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFDDDDDD" },
            };
        
            for (let col = 1; col <= 19; col++) {
                if (col === 17) continue;
                worksheet.getRow(1).getCell(col).fill = fillGray;
            }

            const formatNumber = "#,##0.00";
            const colR = 18;
            const colS = 19;

            // =========================
            // TABLA 1: Filas A–N (ordenesProduccionRadicados)
            // =========================
            const filasAtoN = (this.ordenesProduccionRadicados || []).map((orden) => [
                orden.consecutivo_radicado || "",
                orden.numero_estructura ? orden.numero_estructura : "",
                orden.orden_produccion ? orden.orden_produccion : "",
                orden.nombre_obra ? orden.nombre_obra.toUpperCase() : "",
                orden.nombre_municipio ? orden.nombre_municipio.toUpperCase() : "",
                orden.actividad_id ? orden.actividad_id == 1 ? "PINTURA" : orden.actividad_id == 2 ? "CORTE" : orden.actividad_id == 3 ? "TROQUELADO" : orden.actividad_id == 4 ? "ENSAMBLE" : orden.actividad_id == 9 ? "CALIDAD" : orden.actividad_id == 7 ? "SILICONA" : "Sin definir" : "",
                orden.descripcion ? orden.descripcion.toUpperCase() : "",
                orden.color_aluminio ? orden.color_aluminio.toUpperCase() : "",
                orden.cantidad_estructuras ? orden.cantidad_estructuras : "",
                orden.nombre_sistema ? orden.nombre_sistema.toUpperCase() : "",
                orden.largo ? Number(orden.largo) : "",
                orden.alto ? Number(orden.alto) : "",
                orden.area ? Number(orden.area) : "",
                orden.total ? Number(orden.total) : "",
                orden.nombre_linea ? orden.nombre_linea.toUpperCase() : "",
                orden.fecha_ok_ingenieria ? orden.fecha_ok_ingenieria : "",
            ]);

            // =========================
            // TABLA 2: Filas R–S (data jerárquico: actividad / obra-radicado / sistema + total)
            // =========================
            const filasRtoS = [];
            (data || []).forEach((actividad) => {
                filasRtoS.push({
                    label: String(actividad.nombre_actividad || "").toUpperCase(),
                    total: actividad.total,
                    bold: true,
                    fill: true,
                });
                const itemsNivel = actividad[nivelKey] || [];
                itemsNivel.forEach((subitem) => {
                    const etiqueta = esPorRadicado
                        ? `${subitem.consecutivo_radicado || ""} - ${subitem.nombre_obra || ""}`.trim()
                        : String(subitem.nombre_obra || "").toUpperCase();
                    filasRtoS.push({ label: etiqueta, total: subitem.total, bold: false, fill: false });
                    (subitem.sistemas || []).forEach((sistema) => {
                        filasRtoS.push({
                            label: String(sistema.nombre_sistema || "").toUpperCase(),
                            total: sistema.total,
                            bold: false,
                            fill: false,
                            gray: true,
                        });
                    });
                });
                filasRtoS.push({ label: null, total: null, blank: true }); // fila en blanco entre actividades
            });
            filasRtoS.push({
                label: "TOTAL",
                total: this.totalGeneral,
                bold: true,
                fill: true,
            });

            // =========================
            // Escribir ambas tablas: A–N desde fila 2, R–S (data) desde fila 3
            // =========================
            const numFilas = Math.max(filasAtoN.length, 1 + filasRtoS.length);
            const emptyAtoN = Array(14).fill("");
            for (let i = 0; i < numFilas; i++) {
                const parteAtoN = filasAtoN[i] || emptyAtoN;
                const parteRtoS = filasRtoS[i - 1]; // data (R–S) empieza en fila 3 (índice 1)
                const valorR = parteRtoS && !parteRtoS.blank ? parteRtoS.label : "";
                const valorS = parteRtoS && !parteRtoS.blank && parteRtoS.total != null ? parteRtoS.total : "";
                const row = worksheet.addRow([
                    ...parteAtoN,
                    "", // O, P, Q
                    valorR,
                    valorS,
                ]);
                // Alineación para toda la fila
                row.alignment = { vertical: "middle", horizontal: "left" };
                row.getCell(colS).alignment = { vertical: "middle", horizontal: "right" };
                row.getCell(colS).numFmt = formatNumber;
                // Solo columnas R y S: fuente, negrita y color (nunca A–N)
                if (parteRtoS) {
                    const fontRS = {
                        name: "Arial",
                        size: parteRtoS.gray ? 11 : 12,
                        bold: !!parteRtoS.bold,
                        color: parteRtoS.gray ? { argb: "FF808080" } : undefined,
                    };
                    row.getCell(colR).font = fontRS;
                    row.getCell(colS).font = fontRS;
                    if (parteRtoS.fill) {
                        row.getCell(colR).fill = fillGray;
                        row.getCell(colS).fill = fillGray;
                    }
                }
                // Formato numérico solo para columnas A–N (órdenes)
                if (filasAtoN[i]) {
                    row.getCell(9).numFmt = "#,##0";
                    row.getCell(11).numFmt = "#,##0.00";
                    row.getCell(12).numFmt = formatNumber;
                    row.getCell(13).numFmt = formatNumber;
                    row.getCell(14).numFmt = formatNumber;
                }
            }
        
            // =========================
            // DESCARGA
            // =========================
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
        
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = fileName;
                link.click();
            });
        }
    },
    mounted() {},
    props: ["modulo"],
    template: /* vue-html */ `
    <div>
        <p class="text-muted mb-2">Filtrar por:</p>
        <div class="row">
            <div class="col pe-1 mb-3">
                <button class="btn w-100" :class="tabActive == 'obra' ? 'btn-primary' : 'btn-soft-primary'" @click="tabActive = 'obra'">
                    <i class="ri-building-line me-1 align-bottom"></i>
                    Obra
                </button>
            </div>
            <div class="col ps-0 mb-3">
                <button class="btn  w-100" :class="tabActive == 'radicado' ? 'btn-primary' : 'btn-soft-primary'" @click="tabActive = 'radicado'">
                    <i class="ri-file-text-line me-1 align-bottom"></i>
                    Radicado
                </button>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <h6 class="text-muted  text-uppercase fw-semibold">Actividad ({{tabActive == 'radicado' ? 'Radicado' : 'Obra'}})</h6>
            </div>
            <div class="col-6 text-end">
                <h6 class="text-muted  text-uppercase fw-semibold">Área X Cantidad</h6>
            </div>
        </div>
        <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box mt-3" v-for="(item, index) in reporteActual" :key="tabActive + '-' + index">
            <div class="accordion-item shadow">
                <h2 class="accordion-header" :id="'accordionHeader' + index">
                    <button class="accordion-button accordion-icon text-uppercase  d-flex align-items-center justify-content-start"
                            type="button"
                            :class="{'collapsed': !isAccordionActive(index)}"
                            :aria-expanded="isAccordionActive(index)"
                            @click="toggleAccordion(index)">
                        {{ item.nombre_actividad }}
                        <span class="ms-auto pe-3" v-text="formatearNumero(item.total)"></span>
                        <span v-if="isAccordionActive(index) && modulo == 'ordenes_produccion'" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes, null, null)" class="btn btn-sm btn-soft-primary px-1 py-0 me-1">
                            <i class="ri-filter-line align-bottom fs-13"></i>
                        </span>
                    </button>
                </h2>
                <div :id="'accordionReporteSemanal' + index" class="accordion-collapse" :class="{'collapse': !isAccordionActive(index)}" :aria-labelledby="'accordionHeader' + index">
                    <div class="accordion-body px-2 pt-1">
                        <div class="accordion nesting2-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(subitem, subIndex) in item[nivelIntermedioKey]" :key="subIndex">
                            <div class="accordion-item shadow">
                                <h2 class="accordion-header" :id="'accordionHeaderSub' + index + '-' + subIndex">
                                    <button class="accordion-button accordion-icon text-uppercase text-muted pe-3"
                                        :aria-expanded="isAccordionActiveObra(subIndex)"
                                        :class="{'collapsed': !isAccordionActiveObra(subIndex)}"
                                        @click="toggleAccordionObra(subIndex)">
                                        <template v-if="tabActive === 'radicado'">{{ subitem.consecutivo_radicado }} - {{ subitem.nombre_obra }}</template>
                                        <template v-else>{{ subitem.nombre_obra }}</template>
                                        <span class="ms-auto pe-3" v-text="formatearNumero(subitem.total)"></span>
                                        <span class="btn btn-sm btn-soft-primary px-1 py-0" v-if="modulo == 'ordenes_produccion'" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes, tabActive === 'obra' ? subitem.id_obra : null, null, tabActive === 'radicado' ? subitem.id_radicado : null)"><i class="ri-filter-line   align-bottom fs-13"></i></span>
                                    </button>
                                </h2>
                                <div :id="'accordionReporteSemanal' + item.nombre_actividad + index + '-' + subIndex" :class="{'collapse': !isAccordionActiveObra(subIndex)}" class="accordion-collapse">
                                    <div class="accordion-body px-2 pt-1">
                                        <div class="accordion nesting4-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(sistema, sistemaIndex) in subitem.sistemas" :key="sistemaIndex">
                                            <div class="accordion-item shadow">
                                                <h2 class="accordion-header" :id="'accordionHeaderSistema' + sistemaIndex">
                                                    <button class="collapsed text-uppercase pe-2" type="button"
                                                        style="position: relative;display: flex;align-items: center;width: 100%;padding: var(--vz-accordion-btn-padding-y) var(--vz-accordion-btn-padding-x);font-size: .8125rem;color: var(--vz-accordion-btn-color);text-align: left;background-color: var(--vz-accordion-btn-bg);border: 0;border-radius: 0; overflow-anchor: none; transition: var(--vz-accordion-transition);">
                                                        {{ sistema.nombre_sistema }}
                                                        <span class="ms-auto pe-3" v-text="formatearNumero(sistema.total)"></span>
                                                        <span class="btn btn-sm btn-soft-primary px-1 py-0" v-if="modulo == 'ordenes_produccion'" @click="FiltrarOrdenesXActividad(item.ids_ordenes, tabActive === 'obra' ? subitem.id_obra : null, sistema.id_sistema, tabActive === 'radicado' ? subitem.id_radicado : null)"><i class="ri-filter-line  align-bottom fs-13"></i></span>
                                                    </button>
                                                </h2>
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
    </div>
    `,
});
