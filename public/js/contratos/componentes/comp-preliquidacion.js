Vue.component("comp-preliquidacion", {
    data: function () {
        return {
            codigoObra: "",
            preliquidacion: [],
            radicados: [],
        };
    },
    methods: {
        ObtenerPreliquidacion() {
            var registro = {
                idContrato: vue_contratos.registro.id,
            };

            vue_global.ajax_peticion("ObtenerPreliquidacion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.preliquidacion = respuesta.preliquidacion;
                        vue_global.ajax_datatable_peticion(
                            "table_resumen_obra",
                            1000,
                            false
                        );
                    }
                },
            ]);
        },

        FormatoNumero(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },

        ImprimirPreliquidacion() {
            window.print();
        },

        VolverMain() {
            vue_contratos.mostrarPreliquidacion = false;
            $("#pagina_principal").css("display", "");
        },
        MostrarRadicadosXItems(idContratoLine) {
            console.log(idContratoLine);
            let registro = {
                idContratoLine: idContratoLine,
            };
            this.radicados = [];
            vue_global.ajax_peticion("MostrarRadicadosXItems", registro, [
                (respuesta) => {
                    this.radicados = respuesta.radicados;
                    $("#modal_ver_radicados").modal("show");
                },
            ]);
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

        redondearADosDecimales(numero) {
            return Math.round(numero * 100) / 100;
        },
        CambiarTipoRadicadoContrato(idContratoLine, tipo) {
            let registro = {
                idContratoLine: idContratoLine,
                tipo: tipo,
            };
            vue_global.ajax_peticion("CambiarTipoRadicadoContrato", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        //busque eb el array de preliquidacion el item y cambie el tipo de radicado
                        let item = this.preliquidacion.find(
                            (x) => x.idContratoLine == idContratoLine
                        );
                        item.radicacion_metro_cuadrado = tipo;
                    }
                },
            ]);
        },
        ExportarResumenObra() {
            const cdnUrl =
                "https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js";

            if (!window.ExcelJS) {
                const script = document.createElement("script");
                script.src = cdnUrl;
                script.onload = () => this.generarResumenObraExcel();
                document.head.appendChild(script);
            } else {
                this.generarResumenObraExcel();
            }
        },
        generarResumenObraExcel() {
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Resumen Obra");

            const mostrarAreaReal = ["admin", "asistentecomercial"].includes(
                this.tipoUser
            );

            const columnasBase = [
                { header: "Item", key: "item", width: 10 },
                { header: "Ref", key: "ref", width: 15 },
                {
                    header: "Cant. Contratada",
                    key: "cant_contratada",
                    width: 18,
                },
                {
                    header: "Área Contratada",
                    key: "area_contratada",
                    width: 18,
                },
                { header: "Cant. Radicada", key: "cant_radicada", width: 18 },
                { header: "Área Radicada", key: "area_radicada", width: 18 },
            ];

            const columnasExtra = [
                {
                    header: "Valor Radicado",
                    key: "valor_radicado",
                    width: 18,
                    style: { numFmt: "$#,##0.00" },
                },
                {
                    header: "Descuento",
                    key: "valor_descuento",
                    width: 18,
                    style: { numFmt: "$#,##0.00" },
                },
                {
                    header: "AIU",
                    key: "valor_aiu",
                    width: 18,
                    style: { numFmt: "$#,##0.00" },
                },
                {
                    header: "Valor Total",
                    key: "valor_total",
                    width: 18,
                    style: { numFmt: "$#,##0.00" },
                },
                {
                    header: "Valor Contratado",
                    key: "valor_contratado",
                    width: 18,
                    style: { numFmt: "$#,##0.00" },
                },
                { header: "Tipo Liq.", key: "tipo_liq", width: 12 },
                { header: "Tipo rad.", key: "tipo_rad", width: 12 },
                { header: "Saldo M2.", key: "saldo_m2", width: 12 },
                { header: "Saldo Cant.", key: "saldo_cant", width: 12 },
            ];

            const columnas = [
                ...columnasBase,
                ...(mostrarAreaReal
                    ? [
                          {
                              header: "Área Real Radicada",
                              key: "area_real_radicada",
                              width: 18,
                          },
                      ]
                    : []),
                ...columnasExtra,
            ];

            worksheet.columns = columnas;

            worksheet.columns.forEach((col) => {
                if (
                    !["item", "ref", "tipo_liq", "tipo_rad"].includes(
                        col.key
                    ) &&
                    col.style?.numFmt
                ) {
                    col.alignment = { horizontal: "right" };
                }
            });

            const estiloEncabezado = {
                font: { bold: true, size: 12 },
                alignment: { horizontal: "center", vertical: "middle" },
                fill: {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                },
                border: {
                    top: { style: "thin" },
                    left: { style: "thin" },
                    bottom: { style: "thin" },
                    right: { style: "thin" },
                },
            };

            worksheet
                .getRow(1)
                .eachCell((cell) => Object.assign(cell, estiloEncabezado));

            const totales = Object.fromEntries(
                columnas
                    .map((col) => col.key)
                    .filter(
                        (key) =>
                            !["item", "ref", "tipo_liq", "tipo_rad"].includes(
                                key
                            )
                    )
                    .map((key) => [key, 0])
            );

            this.preliquidacion.forEach((item) => {
                const fila = {
                    item: item.item,
                    ref: item.referenciaItem,
                    cant_contratada: Number(item.cantidadContratada),
                    area_contratada: this.redondearADosDecimales(
                        item.areaContratada
                    ),
                    cant_radicada: item.totalCantidadRadicada,
                    area_radicada: this.redondearADosDecimales(
                        item.totalAreaRadicada
                    ),
                    valor_radicado: parseFloat(item.valorTotal),
                    valor_descuento: parseFloat(item.valorDescuento),
                    valor_aiu: parseFloat(item.valorAIU),
                    valor_total: parseFloat(item.valorFinal),
                    valor_contratado: parseFloat(item.valorContratado),
                    tipo_liq:
                        item.tipoLiquidacion === 1
                            ? "$/m2"
                            : item.tipoLiquidacion === 2
                            ? "$/Unit"
                            : "",
                    tipo_rad:
                        item.radicacion_metro_cuadrado === 1 ? "M2" : "Cant.",
                    saldo_m2: this.redondearADosDecimales(item.saldoM2),
                    saldo_cant: item.saldoCantidad,
                };

                if (mostrarAreaReal) {
                    fila.area_real_radicada = this.redondearADosDecimales(
                        item.areaRealRadicada
                    );
                }

                worksheet.addRow(fila);

                for (const key in totales) {
                    if (
                        Object.hasOwn(fila, key) &&
                        typeof fila[key] === "number"
                    ) {
                        totales[key] += fila[key];
                    }
                }
            });

            const filaTotales = {
                item: "TOTAL",
                ref: "",
                ...totales,
                tipo_liq: "",
                tipo_rad: "",
            };
            const totalRowIndex = worksheet.lastRow.number + 1;
            worksheet.addRow(filaTotales);

            // worksheet.mergeCells(`A${totalRowIndex}:B${totalRowIndex}`);
            // const totalRow = worksheet.getRow(totalRowIndex);
            // totalRow.eachCell((cell) => Object.assign(cell, estiloEncabezado));
            // totalRow.eachCell((cell, colNumber) => {
            //     Object.assign(cell, estiloEncabezado);
            //     const key = worksheet.columns[colNumber - 1]?.key;
            //     if (key && typeof filaTotales[key] === "number") {
            //         cell.alignment = { horizontal: "right" };
            //     }
            // });
            // totalRow.getCell(1).value = "TOTAL";
            worksheet.mergeCells(`A${totalRowIndex}:B${totalRowIndex}`);
            const totalRow = worksheet.getRow(totalRowIndex);
            totalRow.eachCell((cell, colNumber) => {
                Object.assign(cell, estiloEncabezado);

                const key = worksheet.columns[colNumber - 1]?.key;
                if (key && typeof filaTotales[key] === "number") {
                    cell.alignment = { horizontal: "right" };
                }
            });
            totalRow.getCell(1).value = "TOTAL";

            const fechaColombia = new Date()
                .toLocaleDateString("es-CO", {
                    timeZone: "America/Bogota",
                    year: "numeric",
                    month: "2-digit",
                    day: "2-digit",
                })
                .replace(/\//g, "-");

            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/octet-stream",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = `resumen-obra-${fechaColombia}.xlsx`;
                link.click();
            });
        },
    },
    computed: {},
    props: ["tipoUser"],
    mounted() {
        this.ObtenerPreliquidacion();
        setTimeout(() => {
            this.codigoObra = vue_contratos.registro.radicado;
        }, 1000);
    },
    template: /*vue-html*/ `
        <div>

            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <div class="" style="float: left">
                            <button class="btn btn-sm mt-1" @click="VolverMain()">
                                <i class=" bx bx-chevron-left" style="font-size: 20px; padding: 0%;"></i>
                            </button>
                        </div>
                        <h3 class="card-title mb-0 flex-grow-1">Resumen obra  <span v-text="' ' + codigoObra"></span></h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-soft-success" @click="ExportarResumenObra()">
                                    <i class="ri-file-excel-2-line fs-14 align-middle"></i>&nbsp;Exportar
                                </button>
                                <button class="btn btn-sm btn-soft-success" @click="ImprimirPreliquidacion()">
                                    <i class="mdi mdi-printer fs-16"></i>&nbsp;
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <!-- Añadir un div con una altura fija para la tabla -->
                    <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                        <table id="table_resumen_obra" class="table table-striped table-nowrap table-sm table-hover datatable pt-3">
                            <thead style="position: sticky; top: 0; z-index: 1; background-color: white;">
                                <tr>
                                    <th scope="col">Item</th>
                                    <th scope="col">Ref</th>
                                    <th scope="col"class="text-end" >Cant. Contratada</th>
                                    <th scope="col"class="text-end" >Área Contratada</th>
                                    <th scope="col"class="text-end" >Cant. Radicada</th>
                                    <th scope="col"class="text-end" >Área Radicada</th>
                                    <th scope="col"class="text-end"  v-show="tipoUser=='admin' || tipoUser=='asistentecomercial'">Área Real Radicada</th>
                                    <th scope="col"class="text-end" >Valor Radicado</th>
                                    <th scope="col"class="text-end" >Descuento</th>
                                    <th scope="col"class="text-end" >AIU</th>
                                    <th scope="col"class="text-end" >Valor Total</th>
                                    <th scope="col"class="text-end" >Valor Contratado</th>
                                    <th scope="col">Tipo Liq.</th>
                                    <th scope="col">Tipo rad.</th>
                                    <th scope="col"class="text-end" >Saldo M2.</th>
                                    <th scope="col"class="text-end" >Saldo Cant.</th>
                                    <th scope="col">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="item in preliquidacion" :key="item.idContratoLine">
                                    <td class="px-2">
                                        <strong :class="{
                                            'text-info': item.estado == 1,
                                            'text-danger': item.estado == 0
                                            }" v-text="item.item"></strong>
                                    </td>
                                    <td v-text="item.referenciaItem"></td>
                                    <td class="text-end" v-text="(item.cantidadContratada)"></td>
                                    <td class="text-end" v-text="redondearADosDecimales(item.areaContratada)"></td>
                                    <td class="text-end" v-text="(item.totalCantidadRadicada)"></td>
                                    <td class="text-end" v-text="redondearADosDecimales(item.totalAreaRadicada)"></td>
                                    <td class="text-end" v-text="redondearADosDecimales(item.areaRealRadicada)" v-show="tipoUser=='admin' || tipoUser=='asistentecomercial'"></td>
                                    <td class="text-end" v-text="'$'+FormatoNumero(item.valorTotal)"></td>
                                    <td class="text-end" v-text="'$'+FormatoNumero(item.valorDescuento)"></td>
                                    <td class="text-end" v-text="'$'+FormatoNumero(item.valorAIU)"></td>
                                    <td class="text-end" v-text="'$'+FormatoNumero(item.valorFinal)"></td>
                                    <td class="text-end" v-text="'$'+FormatoNumero(item.valorContratado)"></td>
                                    <td v-if="item.tipoLiquidacion==1">$/m2</td>
                                    <td v-else-if="item.tipoLiquidacion==2">$/Unit</td>
                                    <td v-else>N/A</td>
                                    <td v-if="item.radicacion_metro_cuadrado==1">M2</td>
                                    <td v-else>Cant.</td>
                                    <td class="text-end" v-text="redondearADosDecimales(item.saldoM2)"></td>
                                    <td class="text-end" v-text="(item.saldoCantidad)"></td>
                                    <!--<td style="text-align:center;">
                                        <a title="Ver Radicados" class="link-primary" style="margin-inline: 5px; cursor: pointer;" @click="MostrarRadicadosXItems(item.idContratoLine)">
                                            <i class="ri-file-transfer-line align-middle fs-16"></i>
                                        </a>
                                    </td>-->
                                    <td style="text-align:center;">
                                        <div class="dropdown">
                                            <a href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="text-reset dropdown-btn">
                                                <span class="text-muted">
                                                    <i class="mdi mdi-dots-vertical align-middle fs-20"></i>
                                                </span>
                                            </a>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                <a href="#" class="dropdown-item" @click="MostrarRadicadosXItems(item.idContratoLine)"><i class="ri-file-transfer-line align-middle"></i>&nbsp;Ver Radicados</a>
                                                <a href="#" class="dropdown-item" v-if="item.radicacion_metro_cuadrado==1" @click="CambiarTipoRadicadoContrato(item.idContratoLine,0)"><i class="ri-pencil-line align-middle"></i>&nbsp;Cant.</a>
                                                <a href="#" class="dropdown-item" v-else @click="CambiarTipoRadicadoContrato(item.idContratoLine,1)"><i class="ri-pencil-line align-middle"></i>&nbsp;M2</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <!-- Fin del div con altura fija -->
                </div>



            </div>

            <div class="modal fade" id="modal_ver_radicados" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalgridLabel">Radicados</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-hover table-sm nowrap dataTable mb-0 table-striped" id="table_radicados">
                                <thead class="text-muted table-lightel table-hover">
                                    <tr>
                                        <th>Código</th>
                                        <th>Fecha</th>
                                        <th>Tipo</th>
                                        <th class="text-end mx-4">Valor</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    <tr v-for="item in radicados" @click="MostrarRadicado(item.id,'ver',item.estado)" style="cursor: pointer" v-if="item.consecutivo">
                                        <td>
                                            <strong class="text-info" v-text="item.consecutivo"></strong>
                                        </td>
                                        <td v-text="item.fecha"></td>

                                        <td class="text-uppercase text-success" v-if="item.idTipo == 1">Fabricación</td>
                                        <td class="text-uppercase text-warning" v-if="item.idTipo == 2">Requisición</td>
                                        <td class="text-uppercase text-danger" v-if="item.idTipo == 3">Reposición</td>
                                        <td class="text-uppercase text-info" v-if="item.idTipo == 4">Suministros</td>
                                        <td class="text-uppercase text-primary" v-if="item.idTipo == 5">Mantenimiento</td>

                                        <td style="max-width: 50px">
                                            <strong class="d-flex justify-content-end" v-text="FormatoNumero(item.valor_radicado_total)"></strong>
                                        </td>
                                        <td style="max-width: 50px">
                                            <span class="badge bg-soft-warning text-warning" v-if="item.estado == 0">PENDIENTE</span>
                                            <span class="badge bg-soft-success text-success" v-if="item.estado == 1">OK TÉCNICO</span>
                                            <span class="badge bg-soft-secondary text-secondary" v-if="item.estado == 4">OK INGENIERIA</span>
                                            <span class="badge bg-soft-info text-info" v-if="item.estado == 5">OK COMERCIAL</span>
                                            <span class="badge bg-soft-danger text-danger" v-if="item.estado == 6">ANULADO</span>
                                            <span class="badge bg-soft-info text-info" v-if="(item.estado == 2 || item.estado == 7 || item.estado == 8)">EN INGENIERÍA</span>
                                            <span class="badge bg-soft-primary text-primary" v-if="item.estado == 9">EN PLANTA</span>
                                            <span class="badge bg-soft-success text-success" v-if="item.estado == 11">DESPACHADO</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `,
});
