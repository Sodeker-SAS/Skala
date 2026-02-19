Vue.component("comp-reporte-semanal", {
    data: function () {
        return {
            reporteSemanalOpeObra: [],
            reporteSemanalOpeRadicado: [],
            activeAccordions: [],
            activeAccordionsObra: [],
            totalGeneral: 0,
            tabActive: "radicado",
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
        exportarReporteSemanalOpe() {
            const fecha = new Date();
            const fechaActual =
                fecha.getFullYear() +
                "-" +
                String(fecha.getMonth() + 1).padStart(2, "0") +
                "-" +
                String(fecha.getDate()).padStart(2, "0");

            // Usar datos según el tab activo (obra o radicado)
            const esPorRadicado = this.tabActive === "radicado";
            const data = esPorRadicado ? this.reporteSemanalOpeRadicado : this.reporteSemanalOpeObra;
            const nivelKey = esPorRadicado ? "radicados" : "obras";
            const sufijoArchivo = esPorRadicado ? "_Por_Radicado" : "_Por_Obra";
            const fileName = `Reporte_Semanal_${fechaActual}${sufijoArchivo}.xlsx`;

            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet(esPorRadicado ? "Reporte Semanal (Radicado)" : "Reporte Semanal (Obra)");

            // Ajustar ancho de columnas y encabezados
            worksheet.getColumn(2).width = 40; // Columna B (Actividad)
            worksheet.getColumn(3).width = 30; // Columna C (Área x Cantidad)

            // Fila de encabezado en las columnas B y C
            worksheet.getRow(1).values = [
                "",
                "ACTIVIDAD",
                "ÁREA X CANTIDAD (M2)",
            ];
            worksheet.getRow(1).font = { name: "Arial", size: 12, bold: true };
            worksheet.getRow(1).alignment = {
                vertical: "middle",
                horizontal: "center",
            };

            worksheet.getCell("B1").fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFDDDDDD" },
            };
            worksheet.getCell("C1").fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFDDDDDD" },
            };

            worksheet.addRow(["", "", ""]);

            const formatNumber = "#,##0.00";

            // Procesar datos jerárquicos (obras o radicados según tab activo)
            data.forEach((actividad) => {
                const itemsNivel = actividad[nivelKey] || [];

                const actividadRow = worksheet.addRow([
                    "",
                    actividad.nombre_actividad.toUpperCase(),
                    actividad.total,
                ]);
                actividadRow.font = { name: "Arial", size: 12, bold: true };
                actividadRow.alignment = { vertical: "middle", horizontal: "left" };
                worksheet.getCell(`C${actividadRow.number}`).alignment = {
                    vertical: "middle",
                    horizontal: "right",
                };
                worksheet.getCell(`C${actividadRow.number}`).numFmt = formatNumber;
                worksheet.getCell(`B${actividadRow.number}`).fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                };
                worksheet.getCell(`C${actividadRow.number}`).fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                };

                itemsNivel.forEach((subitem) => {
                    const etiqueta = esPorRadicado
                        ? `${subitem.consecutivo_radicado || ""} - ${subitem.nombre_obra || ""}`.trim()
                        : (subitem.nombre_obra || "").toUpperCase();

                    const subitemRow = worksheet.addRow(["", etiqueta, subitem.total]);
                    subitemRow.font = { name: "Arial", size: 12, italic: false };
                    subitemRow.alignment = { vertical: "middle", horizontal: "left" };
                    worksheet.getCell(`C${subitemRow.number}`).alignment = {
                        vertical: "middle",
                        horizontal: "right",
                    };
                    worksheet.getCell(`C${subitemRow.number}`).numFmt = formatNumber;

                    (subitem.sistemas || []).forEach((sistema) => {
                        const sistemaRow = worksheet.addRow([
                            "",
                            String(sistema.nombre_sistema || "").toUpperCase(),
                            sistema.total,
                        ]);
                        sistemaRow.font = {
                            name: "Arial",
                            size: 11,
                            italic: false,
                            color: { argb: "FF808080" },
                        };
                        sistemaRow.alignment = { vertical: "middle", horizontal: "left" };
                        worksheet.getCell(`C${sistemaRow.number}`).alignment = {
                            vertical: "middle",
                            horizontal: "right",
                        };
                        worksheet.getCell(`C${sistemaRow.number}`).numFmt = formatNumber;
                    });
                });

                worksheet.addRow(["", "", ""]);
            });

            // Agregar fila total usando this.totalGeneral en la columna C
            const totalRow = worksheet.addRow(["", "TOTAL", this.totalGeneral]);
            totalRow.font = { name: "Arial", size: 12, bold: true }; // Fuente Arial 12 en negrita
            totalRow.alignment = { vertical: "middle", horizontal: "left" }; // Centrar el total general
            worksheet.getCell(`C${totalRow.number}`).alignment = {
                vertical: "middle",
                horizontal: "right",
            };
            worksheet.getCell(`C${totalRow.number}`).numFmt = formatNumber; // Formato numérico

            // Aplicar color de fondo amarillo solo a las celdas de las columnas B y C en la fila total
            worksheet.getCell(`B${totalRow.number}`).fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFDDDDDD" }, // Color de fondo amarillo para la columna "Actividad"
            };

            worksheet.getCell(`C${totalRow.number}`).fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFDDDDDD" }, // Color de fondo amarillo para la columna "Área x Cantidad (m2)"
            };

            // Descargar el archivo
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = fileName;
                link.click();
            });
        },
    },
    mounted() {},
    props: ["modulo"],
    template: /* vue-html */ `
    <div>
        <p class="text-muted mb-2">Filtrar por:</p>
        <div class="row">
            <div class="col pe-1 mb-3">
                <button class="btn  w-100" :class="tabActive == 'radicado' ? 'btn-primary' : 'btn-soft-primary'" @click="tabActive = 'radicado'">
                    <i class="ri-file-text-line me-1 align-bottom"></i>
                    Radicado
                </button>
            </div>
            <div class="col ps-0 mb-3">
                <button class="btn w-100" :class="tabActive == 'obra' ? 'btn-primary' : 'btn-soft-primary'" @click="tabActive = 'obra'">
                    <i class="ri-building-line me-1 align-bottom"></i>
                    Obra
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
