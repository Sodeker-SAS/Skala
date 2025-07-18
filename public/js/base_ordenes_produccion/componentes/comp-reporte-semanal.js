Vue.component("comp-reporte-semanal", {
    data: function () {
        return {
            reporteSemanalOpe: [],
            activeAccordions: [],
            activeAccordionsObra: [],
            totalGeneral: 0,
        };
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
        FiltrarOrdenesXActividad(ids_ordenes, id_obra, id_sistema_produccion) {
            vue_base_ordenes_produccion.FiltrarOrdenesXActividad(
                ids_ordenes,
                id_obra,
                id_sistema_produccion
            );
        },
        GenerarReporteSemanalOpe() {
            this.reporteSemanalOpe = [];
            this.mostrarComponenteSemanal = true;
            vue_global.ajax_peticion("GenerarReporteSemanalOpe", null, [
                (respuesta) => {
                    this.reporteSemanalOpe = respuesta.reporteSemanalOpe;
                    this.totalGeneral = respuesta.totalGeneral;
                    if (this.modulo == "ordenes_produccion") {
                        vue_base_ordenes_produccion.totalGeneral =
                            respuesta.totalGeneral;
                    } else if (this.modulo == "compras") {
                        vue_radicacion.totalGeneral = respuesta.totalGeneral;
                    }
                    // Mostrar el offcanvas con jQuery

                    // Suponiendo que `this.reporteSemanalOpe` contiene los datos con las actividades y las obras
                    this.reporteSemanalOpe.forEach((actividad) => {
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
            const fileName = `Reporte_Semanal_${fechaActual}.xlsx`;

            // Datos jerárquicos
            const data = this.reporteSemanalOpe;

            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Reporte Semanal");

            // Ajustar ancho de columnas y encabezados
            worksheet.getColumn(2).width = 40; // Columna B (Actividad)
            worksheet.getColumn(3).width = 30; // Columna C (Área x Cantidad)

            // Fila de encabezado en las columnas B y C
            worksheet.getRow(1).values = [
                "",
                "ACTIVIDAD",
                "ÁREA X CANTIDAD (M2)",
            ];
            worksheet.getRow(1).font = { name: "Arial", size: 12, bold: true }; // Fuente Arial 12 y en negrita
            worksheet.getRow(1).alignment = {
                vertical: "middle",
                horizontal: "center",
            };

            // Aplicar color azul solo a la columna "Actividad"
            worksheet.getCell("B1").fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFDDDDDD" }, // Color de fondo azul para la columna "Actividad"
            };

            // Aplicar color azul solo a la columna "Área x Cantidad (m2)"
            worksheet.getCell("C1").fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFDDDDDD" }, // Color de fondo azul para la columna "Área x Cantidad (m2)"
            };

            worksheet.addRow(["", "", ""]);

            // Formato de número para la columna C
            const formatNumber = "#,##0.00"; // Este formato incluye dos decimales

            // Procesar datos jerárquicos
            data.forEach((actividad) => {
                // Agregar actividad principal en negrita
                const actividadRow = worksheet.addRow([
                    "",
                    actividad.nombre_actividad.toUpperCase(),
                    actividad.total,
                ]);
                actividadRow.font = { name: "Arial", size: 12, bold: true }; // Fuente Arial 12 en negrita
                actividadRow.alignment = {
                    vertical: "middle",
                    horizontal: "left",
                };
                worksheet.getCell(`C${actividadRow.number}`).alignment = {
                    vertical: "middle",
                    horizontal: "right",
                };
                worksheet.getCell(`C${actividadRow.number}`).numFmt =
                    formatNumber; // Formato numérico

                // Aplicar color de fondo a la actividad
                worksheet.getCell(`B${actividadRow.number}`).fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" }, // Color de fondo azul para la actividad
                };
                worksheet.getCell(`C${actividadRow.number}`).fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" }, // Color de fondo azul para la actividad
                };

                // Agregar obras dentro de la actividad con estilo "text-muted"
                actividad.obras.forEach((obra) => {
                    const obraRow = worksheet.addRow([
                        "",
                        obra.nombre_obra.toUpperCase(),
                        obra.total,
                    ]);
                    obraRow.font = { name: "Arial", size: 12, italic: false }; // Estilo "text-muted"
                    obraRow.alignment = {
                        vertical: "middle",
                        horizontal: "left",
                    };
                    worksheet.getCell(`C${obraRow.number}`).alignment = {
                        vertical: "middle",
                        horizontal: "right",
                    };
                    worksheet.getCell(`C${obraRow.number}`).numFmt =
                        formatNumber; // Formato numérico

                    // Agregar sistemas dentro de la obra, sin estilo especial
                    obra.sistemas.forEach((sistema) => {
                        const sistemaRow = worksheet.addRow([
                            "",
                            String(sistema.nombre_sistema).toUpperCase(),
                            sistema.total,
                        ]);
                        sistemaRow.font = {
                            name: "Arial",
                            size: 11,
                            italic: false,
                            color: { argb: "FF808080" },
                        }; // Normal (sin negrita ni color)
                        sistemaRow.alignment = {
                            vertical: "middle",
                            horizontal: "left",
                        };
                        worksheet.getCell(`C${sistemaRow.number}`).alignment = {
                            vertical: "middle",
                            horizontal: "right",
                        };
                        worksheet.getCell(`C${sistemaRow.number}`).numFmt =
                            formatNumber; // Formato numérico
                    });
                });

                // Agregar una fila vacía entre actividades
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
        <div class="row">
            <div class="col-4 text-center">
                <h6 class="text-muted  text-uppercase fw-semibold">Actividad</h6>
            </div>
            <div class="col-8 text-end">
                <h6 class="text-muted  text-uppercase fw-semibold">Área X Cantidad</h6>
            </div>
        </div>
        <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box mt-3" v-for="(item, index) in reporteSemanalOpe" :key="index">
            <div class="accordion-item shadow">
                <h2 class="accordion-header" :id="'accordionHeader' + index">
                    <button class="accordion-button accordion-icon text-uppercase  d-flex align-items-center justify-content-start"
                            type="button"
                            :class="{'collapsed': !isAccordionActive(index)}"
                            :aria-expanded="isAccordionActive(index)"
                            @click="toggleAccordion(index)">  <!-- Evita que se cierre -->
                        {{ item.nombre_actividad }}
                        <span class="ms-auto pe-3" v-text="formatearNumero(item.total)"></span>
                        <span v-if="isAccordionActive(index) && modulo == 'ordenes_produccion'" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes, null, null)" class="btn btn-sm btn-soft-primary px-1 py-0 me-1">
                            <i class="ri-filter-line align-bottom fs-13"></i>
                        </span>
                    </button>
                </h2>
                <div :id="'accordionReporteSemanal' + index" class="accordion-collapse" :class="{'collapse': !isAccordionActive(index)}" :aria-labelledby="'accordionHeader' + index">
                    <div class="accordion-body px-2 pt-1">
                        <div class="accordion nesting2-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(obra, obraIndex) in item.obras" :key="obraIndex">
                            <div class="accordion-item shadow">
                                <h2 class="accordion-header" :id="'accordionHeader' + obraIndex">
                                    <button class="accordion-button accordion-icon text-uppercase text-muted pe-3"
                                        :aria-expanded="isAccordionActiveObra(obraIndex)"
                                        :class="{'collapsed': !isAccordionActiveObra(obraIndex)}"
                                        @click="toggleAccordionObra(obraIndex)"
                                        >
                                        {{ obra.nombre_obra }}
                                        <span class="ms-auto pe-3" v-text="formatearNumero(obra.total)"></span>
                                        <span class="btn btn-sm btn-soft-primary px-1 py-0" v-if="modulo == 'ordenes_produccion'" @click.stop="FiltrarOrdenesXActividad(item.ids_ordenes,obra.id_obra,null)"><i class="ri-filter-line   align-bottom fs-13"></i></span>
                                    </button>
                                </h2>
                                <div :id="'accordionReporteSemanal' + item.nombre_actividad + obraIndex" :class="{'collapse': !isAccordionActiveObra(obraIndex)}" class="accordion-collapse">
                                    <div class="accordion-body px-2 pt-1">
                                        <div class="accordion nesting4-accordion custom-icon custom-accordionwithicon accordion-border-box mt-2" v-for="(sistema, sistemaIndex) in obra.sistemas" :key="sistemaIndex">
                                            <div class="accordion-item shadow">
                                                <h2 class="accordion-header" :id="'accordionHeader' + sistemaIndex">
                                                    <button class="collapsed text-uppercase pe-2" type="button"
                                                        style="position: relative;display: flex;align-items: center;width: 100%;padding: var(--vz-accordion-btn-padding-y) var(--vz-accordion-btn-padding-x);font-size: .8125rem;color: var(--vz-accordion-btn-color);text-align: left;background-color: var(--vz-accordion-btn-bg);border: 0;border-radius: 0; overflow-anchor: none; transition: var(--vz-accordion-transition);">
                                                        {{ sistema.nombre_sistema }}
                                                        <span class="ms-auto pe-3" v-text="formatearNumero(sistema.total)"></span>
                                                        <span class="btn btn-sm btn-soft-primary px-1 py-0" v-if="modulo == 'ordenes_produccion'" @click="FiltrarOrdenesXActividad(item.ids_ordenes,obra.id_obra,sistema.id_sistema)"><i class="ri-filter-line  align-bottom fs-13"></i></span>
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
