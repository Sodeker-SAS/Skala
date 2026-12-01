Vue.component("comp-preliquidacion", {
    data: function () {
        return {
            codigoObra: "",
            preliquidacion: [],
            radicados: [],
            ordenColumna: "",
            ordenDireccion: "", // "asc" | "desc" | ""
            filtros: {
                referencia: "",
                item: "",
                tipoLiquidacion: "",
                tipoRadicado: "",
                estado: "",
            },
            estadosRadicacion: [
                { clave: "total", texto: "Radicado total", clase: "estado-total", icono: "ri-checkbox-circle-line" },
                { clave: "desfasado", texto: "Desfasado", clase: "estado-desfasado", icono: "ri-error-warning-line" },
                { clave: "parcial", texto: "Radicado parcial", clase: "estado-parcial", icono: "ri-time-line" },
                { clave: "sin", texto: "Sin radicar", clase: "estado-sin", icono: "ri-indeterminate-circle-line" },
            ],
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
                        this.preliquidacion = respuesta.preliquidacion || [];
                    }
                },
            ]);
        },

        // Convierte a numero; NaN, null, undefined o Infinity -> 0
        Num(valor) {
            const n = parseFloat(valor);
            return Number.isFinite(n) ? n : 0;
        },

        FormatoNumero(numero) {
            const n = this.Num(numero);
            const texto = vue_global.FormatearNumeroMostrar(Math.abs(n)) || "0";
            return n < 0 ? "-" + texto : texto;
        },

        FormatoMoneda(numero) {
            const n = this.Num(numero);
            return (n < 0 ? "-$" : "$") + this.FormatoNumero(Math.abs(n));
        },

        FormatoDecimal(numero) {
            return this.FormatoNumero(this.redondearADosDecimales(numero));
        },

        ClaseSaldo(valor) {
            const n = this.Num(valor);
            if (n < 0) return "saldo-negativo";
            if (n === 0) return "saldo-cero";
            return "saldo-positivo";
        },

        // Ciclo por clic: ascendente -> descendente -> sin orden
        OrdenarPor(columna) {
            if (this.ordenColumna !== columna) {
                this.ordenColumna = columna;
                this.ordenDireccion = "asc";
            } else if (this.ordenDireccion === "asc") {
                this.ordenDireccion = "desc";
            } else {
                this.ordenColumna = "";
                this.ordenDireccion = "";
            }
        },

        IconoOrden(columna) {
            if (this.ordenColumna !== columna) return "ri-arrow-up-down-line text-muted opacity-50";
            return this.ordenDireccion === "asc" ? "ri-arrow-up-line text-primary" : "ri-arrow-down-line text-primary";
        },

        // Estado de radicacion del item segun lo radicado y sus saldos
        ClaveEstado(item) {
            const tolerancia = 0.005;
            const sinRadicar =
                Math.abs(this.Num(item.totalCantidadRadicada)) < tolerancia &&
                Math.abs(this.Num(item.totalAreaRadicada)) < tolerancia;
            if (sinRadicar) return "sin";
            if (this.TieneSaldoNegativo(item)) return "desfasado";
            const saldo = item.radicacion_metro_cuadrado == 1
                ? this.redondearADosDecimales(item.saldoM2)
                : this.Num(item.saldoCantidad);
            if (Math.abs(saldo) < tolerancia) return "total";
            return "parcial";
        },

        EstadoItem(item) {
            const clave = this.ClaveEstado(item);
            return this.estadosRadicacion.find((e) => e.clave === clave);
        },

        TextoTipoLiquidacion(item) {
            if (item.tipoLiquidacion == 1) return "$/m2";
            if (item.tipoLiquidacion == 2) return "$/Unit";
            return "N/A";
        },

        LimpiarFiltros() {
            this.filtros = { referencia: "", item: "", tipoLiquidacion: "", tipoRadicado: "", estado: "" };
        },

        // Indica si el saldo cuenta para marcar el item como desfasado:
        // - Tipo M2: solo cuenta el saldo M2.
        // - Tipo Cant.: cuentan ambos (saldo M2 y saldo cantidad).
        SaldoAplica(item, campo) {
            if (item.radicacion_metro_cuadrado == 1) return campo === "saldoM2";
            return campo === "saldoM2" || campo === "saldoCantidad";
        },

        EsSaldoNegativo(item, campo) {
            return this.SaldoAplica(item, campo) && this.Num(item[campo]) < 0;
        },

        // Clase de la celda de saldo; un negativo que no aplica no se marca en rojo
        ClaseSaldoItem(item, campo) {
            if (this.Num(item[campo]) < 0 && !this.SaldoAplica(item, campo)) return "saldo-no-aplica";
            return this.ClaseSaldo(item[campo]);
        },

        TieneSaldoNegativo(item) {
            return this.EsSaldoNegativo(item, "saldoM2") || this.EsSaldoNegativo(item, "saldoCantidad");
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
            return Math.round(this.Num(numero) * 100) / 100;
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
                { header: "Estado", key: "estado", width: 18 },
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
                    !["item", "ref", "tipo_liq", "tipo_rad", "estado"].includes(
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
                            !["item", "ref", "tipo_liq", "tipo_rad", "estado"].includes(
                                key
                            )
                    )
                    .map((key) => [key, 0])
            );

            this.preliquidacionOrdenada.forEach((item) => {
                const fila = {
                    item: item.item,
                    ref: item.referenciaItem,
                    cant_contratada: this.Num(item.cantidadContratada),
                    area_contratada: this.redondearADosDecimales(
                        item.areaContratada
                    ),
                    cant_radicada: this.Num(item.totalCantidadRadicada),
                    area_radicada: this.redondearADosDecimales(
                        item.totalAreaRadicada
                    ),
                    valor_radicado: this.Num(item.valorTotal),
                    valor_descuento: this.Num(item.valorDescuento),
                    valor_aiu: this.Num(item.valorAIU),
                    valor_total: this.Num(item.valorFinal),
                    valor_contratado: this.Num(item.valorContratado),
                    tipo_liq:
                        item.tipoLiquidacion === 1
                            ? "$/m2"
                            : item.tipoLiquidacion === 2
                            ? "$/Unit"
                            : "",
                    tipo_rad:
                        item.radicacion_metro_cuadrado === 1 ? "M2" : "Cant.",
                    saldo_m2: this.redondearADosDecimales(item.saldoM2),
                    saldo_cant: this.Num(item.saldoCantidad),
                    estado: this.EstadoItem(item).texto,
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
                estado: "",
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
    computed: {
        mostrarAreaReal() {
            return this.tipoUser == "admin" || this.tipoUser == "asistentecomercial";
        },
        totalesResumen() {
            const campos = [
                "cantidadContratada", "areaContratada", "totalCantidadRadicada",
                "totalAreaRadicada", "areaRealRadicada", "valorTotal",
                "valorDescuento", "valorAIU", "valorFinal", "valorContratado",
                "saldoM2", "saldoCantidad",
            ];
            const totales = Object.fromEntries(campos.map((c) => [c, 0]));
            this.preliquidacionFiltrada.forEach((item) => {
                campos.forEach((c) => (totales[c] += this.Num(item[c])));
            });
            return totales;
        },
        hayFiltros() {
            return Object.values(this.filtros).some((v) => String(v).trim() !== "");
        },
        preliquidacionFiltrada() {
            const normalizar = (v) =>
                String(v ?? "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim();
            const f = this.filtros;
            const referencia = normalizar(f.referencia);
            const item = normalizar(f.item);
            return this.preliquidacion.filter((row) => {
                if (referencia && !normalizar(row.referenciaItem).includes(referencia)) return false;
                if (item && !normalizar(row.item).includes(item)) return false;
                if (f.tipoLiquidacion !== "" && this.TextoTipoLiquidacion(row) !== f.tipoLiquidacion) return false;
                if (f.tipoRadicado !== "" && String(row.radicacion_metro_cuadrado == 1 ? 1 : 0) !== f.tipoRadicado) return false;
                if (f.estado !== "" && this.ClaveEstado(row) !== f.estado) return false;
                return true;
            });
        },
        conteoEstados() {
            const conteo = Object.fromEntries(this.estadosRadicacion.map((e) => [e.clave, 0]));
            this.preliquidacion.forEach((row) => conteo[this.ClaveEstado(row)]++);
            return conteo;
        },
        preliquidacionOrdenada() {
            const columna = this.ordenColumna;
            if (!columna) return this.preliquidacionFiltrada;
            const factor = this.ordenDireccion === "desc" ? -1 : 1;
            const columnasTexto = ["item", "referenciaItem"];
            const ordenEstado = this.estadosRadicacion.map((e) => e.clave);
            return [...this.preliquidacionFiltrada].sort((a, b) => {
                let resultado;
                if (columna === "estado") {
                    resultado = ordenEstado.indexOf(this.ClaveEstado(a)) - ordenEstado.indexOf(this.ClaveEstado(b));
                } else if (columnasTexto.includes(columna)) {
                    resultado = String(a[columna] ?? "").localeCompare(String(b[columna] ?? ""), "es", {
                        numeric: true,
                        sensitivity: "base",
                    });
                } else {
                    resultado = this.Num(a[columna]) - this.Num(b[columna]);
                }
                return resultado * factor;
            });
        },
        itemsSaldoNegativo() {
            return this.preliquidacionFiltrada.filter((item) => this.TieneSaldoNegativo(item)).length;
        },
    },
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
                <div class="card-body p-0">
                    <div class="resumen-obra-filtros px-3 py-3 border-bottom border-bottom-dashed">
                        <div class="row g-2 align-items-end">
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <label class="form-label fs-12 text-muted mb-1">Referencia</label>
                                <div class="position-relative">
                                    <input type="text" class="form-control form-control-sm ps-4" placeholder="Buscar referencia..." v-model="filtros.referencia">
                                    <i class="ri-search-line position-absolute top-50 translate-middle-y text-muted" style="left: 8px;"></i>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <label class="form-label fs-12 text-muted mb-1">Item</label>
                                <div class="position-relative">
                                    <input type="text" class="form-control form-control-sm ps-4" placeholder="Buscar item..." v-model="filtros.item">
                                    <i class="ri-search-line position-absolute top-50 translate-middle-y text-muted" style="left: 8px;"></i>
                                </div>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <label class="form-label fs-12 text-muted mb-1">Tipo liquidación</label>
                                <select class="form-select form-select-sm" v-model="filtros.tipoLiquidacion">
                                    <option value="">Todos</option>
                                    <option value="$/m2">$/m2</option>
                                    <option value="$/Unit">$/Unit</option>
                                    <option value="N/A">N/A</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <label class="form-label fs-12 text-muted mb-1">Tipo radicado</label>
                                <select class="form-select form-select-sm" v-model="filtros.tipoRadicado">
                                    <option value="">Todos</option>
                                    <option value="1">M2</option>
                                    <option value="0">Cant.</option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <label class="form-label fs-12 text-muted mb-1">Estado</label>
                                <select class="form-select form-select-sm" v-model="filtros.estado">
                                    <option value="">Todos</option>
                                    <option v-for="e in estadosRadicacion" :key="e.clave" :value="e.clave" v-text="e.texto + ' (' + conteoEstados[e.clave] + ')'"></option>
                                </select>
                            </div>
                            <div class="col-xl-2 col-md-4 col-sm-6">
                                <button class="btn btn-sm btn-soft-secondary w-100" @click="LimpiarFiltros()" :disabled="!hayFiltros">
                                    <i class="ri-filter-off-line align-middle"></i>&nbsp;Limpiar filtros
                                </button>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap align-items-center gap-3 mt-3 fs-12">
                            <span class="text-muted">
                                <strong class="text-body" v-text="preliquidacionFiltrada.length"></strong>
                                <span v-if="hayFiltros" v-text="' de ' + preliquidacion.length"></span> ítems
                            </span>
                            <span class="saldo-leyenda saldo-negativo"><i class="ri-arrow-down-line"></i> Saldo negativo (excedido)</span>
                            <span class="saldo-leyenda saldo-cero">Saldo en 0</span>
                            <span class="saldo-leyenda saldo-positivo">Saldo pendiente</span>
                            <span class="ms-auto badge bg-danger-subtle text-danger bg-soft-danger" v-if="itemsSaldoNegativo > 0">
                                <i class="ri-error-warning-line align-middle"></i>
                                <span v-text="itemsSaldoNegativo + (itemsSaldoNegativo == 1 ? ' ítem' : ' ítems') + ' con saldo negativo'"></span>
                            </span>
                        </div>
                    </div>
                    <div class="resumen-obra-scroll">
                        <table id="table_resumen_obra" class="table table-nowrap table-sm table-hover align-middle mb-0 resumen-obra-tabla">
                            <thead>
                                <tr>
                                    <th scope="col" class="th-ordenable" @click="OrdenarPor('item')" :aria-sort="ordenColumna == 'item' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Item <i :class="IconoOrden('item')"></i></th>
                                    <th scope="col" class="th-ordenable" @click="OrdenarPor('referenciaItem')" :aria-sort="ordenColumna == 'referenciaItem' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Ref <i :class="IconoOrden('referenciaItem')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('cantidadContratada')" :aria-sort="ordenColumna == 'cantidadContratada' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Cant. Contratada <i :class="IconoOrden('cantidadContratada')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('areaContratada')" :aria-sort="ordenColumna == 'areaContratada' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Área Contratada <i :class="IconoOrden('areaContratada')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('totalCantidadRadicada')" :aria-sort="ordenColumna == 'totalCantidadRadicada' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Cant. Radicada <i :class="IconoOrden('totalCantidadRadicada')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('totalAreaRadicada')" :aria-sort="ordenColumna == 'totalAreaRadicada' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Área Radicada <i :class="IconoOrden('totalAreaRadicada')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" v-if="mostrarAreaReal" @click="OrdenarPor('areaRealRadicada')" :aria-sort="ordenColumna == 'areaRealRadicada' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Área Real Radicada <i :class="IconoOrden('areaRealRadicada')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('valorTotal')" :aria-sort="ordenColumna == 'valorTotal' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Valor Radicado <i :class="IconoOrden('valorTotal')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('valorDescuento')" :aria-sort="ordenColumna == 'valorDescuento' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Descuento <i :class="IconoOrden('valorDescuento')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('valorAIU')" :aria-sort="ordenColumna == 'valorAIU' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">AIU <i :class="IconoOrden('valorAIU')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('valorFinal')" :aria-sort="ordenColumna == 'valorFinal' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Valor Total <i :class="IconoOrden('valorFinal')"></i></th>
                                    <th scope="col" class="text-end th-ordenable" @click="OrdenarPor('valorContratado')" :aria-sort="ordenColumna == 'valorContratado' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Valor Contratado <i :class="IconoOrden('valorContratado')"></i></th>
                                    <th scope="col" class="text-center th-ordenable" @click="OrdenarPor('tipoLiquidacion')" :aria-sort="ordenColumna == 'tipoLiquidacion' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Tipo Liq. <i :class="IconoOrden('tipoLiquidacion')"></i></th>
                                    <th scope="col" class="text-center th-ordenable" @click="OrdenarPor('radicacion_metro_cuadrado')" :aria-sort="ordenColumna == 'radicacion_metro_cuadrado' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Tipo rad. <i :class="IconoOrden('radicacion_metro_cuadrado')"></i></th>
                                    <th scope="col" class="text-end col-saldo th-ordenable" @click="OrdenarPor('saldoM2')" :aria-sort="ordenColumna == 'saldoM2' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Saldo M2 <i :class="IconoOrden('saldoM2')"></i></th>
                                    <th scope="col" class="text-end col-saldo th-ordenable" @click="OrdenarPor('saldoCantidad')" :aria-sort="ordenColumna == 'saldoCantidad' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Saldo Cant. <i :class="IconoOrden('saldoCantidad')"></i></th>
                                    <th scope="col" class="text-center th-ordenable" @click="OrdenarPor('estado')" :aria-sort="ordenColumna == 'estado' ? (ordenDireccion == 'asc' ? 'ascending' : 'descending') : 'none'" title="Ordenar">Estado <i :class="IconoOrden('estado')"></i></th>
                                    <th scope="col" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-if="preliquidacionOrdenada.length == 0">
                                    <td :colspan="mostrarAreaReal ? 18 : 17" class="text-center text-muted py-4"
                                        v-text="hayFiltros ? 'Ningún ítem coincide con los filtros' : 'Sin registros'"></td>
                                </tr>
                                <tr v-for="item in preliquidacionOrdenada" :key="item.idContratoLine"
                                    :class="{ 'fila-saldo-negativo': TieneSaldoNegativo(item) }">
                                    <td class="px-2">
                                        <strong :class="{
                                            'text-info': item.estado == 1,
                                            'text-danger': item.estado == 0
                                            }" v-text="item.item"></strong>
                                    </td>
                                    <td v-text="item.referenciaItem"></td>
                                    <td class="text-end" v-text="FormatoNumero(item.cantidadContratada)"></td>
                                    <td class="text-end" v-text="FormatoDecimal(item.areaContratada)"></td>
                                    <td class="text-end" v-text="FormatoNumero(item.totalCantidadRadicada)"></td>
                                    <td class="text-end" v-text="FormatoDecimal(item.totalAreaRadicada)"></td>
                                    <td class="text-end" v-text="FormatoDecimal(item.areaRealRadicada)" v-if="mostrarAreaReal"></td>
                                    <td class="text-end" v-text="FormatoMoneda(item.valorTotal)"></td>
                                    <td class="text-end" v-text="FormatoMoneda(item.valorDescuento)"></td>
                                    <td class="text-end" v-text="FormatoMoneda(item.valorAIU)"></td>
                                    <td class="text-end fw-semibold" v-text="FormatoMoneda(item.valorFinal)"></td>
                                    <td class="text-end" v-text="FormatoMoneda(item.valorContratado)"></td>
                                    <td class="text-center" v-if="item.tipoLiquidacion==1">$/m2</td>
                                    <td class="text-center" v-else-if="item.tipoLiquidacion==2">$/Unit</td>
                                    <td class="text-center" v-else>N/A</td>
                                    <td class="text-center" v-if="item.radicacion_metro_cuadrado==1">M2</td>
                                    <td class="text-center" v-else>Cant.</td>
                                    <td class="text-end col-saldo">
                                        <span class="saldo-valor" :class="ClaseSaldoItem(item, 'saldoM2')">
                                            <i class="ri-arrow-down-line" v-if="EsSaldoNegativo(item, 'saldoM2')"></i>
                                            <span v-text="FormatoDecimal(item.saldoM2)"></span>
                                        </span>
                                    </td>
                                    <td class="text-end col-saldo">
                                        <span class="saldo-valor" :class="ClaseSaldoItem(item, 'saldoCantidad')">
                                            <i class="ri-arrow-down-line" v-if="EsSaldoNegativo(item, 'saldoCantidad')"></i>
                                            <span v-text="FormatoNumero(item.saldoCantidad)"></span>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="estado-radicacion" :class="EstadoItem(item).clase">
                                            <i :class="EstadoItem(item).icono"></i>
                                            <span v-text="EstadoItem(item).texto"></span>
                                        </span>
                                    </td>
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
                            <tfoot v-if="preliquidacionOrdenada.length > 0">
                                <tr>
                                    <th colspan="2">TOTAL</th>
                                    <th class="text-end" v-text="FormatoNumero(totalesResumen.cantidadContratada)"></th>
                                    <th class="text-end" v-text="FormatoDecimal(totalesResumen.areaContratada)"></th>
                                    <th class="text-end" v-text="FormatoNumero(totalesResumen.totalCantidadRadicada)"></th>
                                    <th class="text-end" v-text="FormatoDecimal(totalesResumen.totalAreaRadicada)"></th>
                                    <th class="text-end" v-text="FormatoDecimal(totalesResumen.areaRealRadicada)" v-if="mostrarAreaReal"></th>
                                    <th class="text-end" v-text="FormatoMoneda(totalesResumen.valorTotal)"></th>
                                    <th class="text-end" v-text="FormatoMoneda(totalesResumen.valorDescuento)"></th>
                                    <th class="text-end" v-text="FormatoMoneda(totalesResumen.valorAIU)"></th>
                                    <th class="text-end" v-text="FormatoMoneda(totalesResumen.valorFinal)"></th>
                                    <th class="text-end" v-text="FormatoMoneda(totalesResumen.valorContratado)"></th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-end col-saldo">
                                        <span class="saldo-valor" :class="ClaseSaldo(totalesResumen.saldoM2)" v-text="FormatoDecimal(totalesResumen.saldoM2)"></span>
                                    </th>
                                    <th class="text-end col-saldo">
                                        <span class="saldo-valor" :class="ClaseSaldo(totalesResumen.saldoCantidad)" v-text="FormatoNumero(totalesResumen.saldoCantidad)"></span>
                                    </th>
                                    <th></th>
                                    <th></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <component is="style">
                .resumen-obra-scroll {
                    overflow: auto;
                    max-height: calc(100vh - 230px);
                    scrollbar-width: thin;
                    scrollbar-color: #c4c8d0 transparent;
                }
                /* Barra de scroll clasica (no superpuesta) en Chrome/Edge/Safari */
                .resumen-obra-scroll::-webkit-scrollbar { width: 10px; height: 10px; }
                .resumen-obra-scroll::-webkit-scrollbar-track { background: var(--vz-light, #f3f6f9); }
                .resumen-obra-scroll::-webkit-scrollbar-thumb { background: #c4c8d0; border-radius: 6px; border: 2px solid var(--vz-light, #f3f6f9); }
                .resumen-obra-scroll::-webkit-scrollbar-thumb:hover { background: #a6abb6; }
                .resumen-obra-scroll::-webkit-scrollbar-corner { background: var(--vz-light, #f3f6f9); }
                .resumen-obra-tabla { font-size: 12.5px; }
                .resumen-obra-tabla thead th {
                    position: sticky;
                    top: 0;
                    z-index: 3;
                    background-color: var(--vz-light, #f3f6f9);
                    color: var(--vz-body-color, #495057);
                    font-weight: 600;
                    box-shadow: inset -1px 0 0 var(--resumen-linea), inset 0 -2px 0 var(--vz-border-color, #e9ebec);
                    vertical-align: middle;
                }
                .resumen-obra-tabla thead th.th-ordenable { cursor: pointer; user-select: none; }
                .resumen-obra-tabla thead th.th-ordenable:hover { color: var(--vz-primary, #405189); }
                .resumen-obra-tabla thead th.th-ordenable i { font-size: 13px; vertical-align: middle; }
                .resumen-obra-tabla tfoot th {
                    position: sticky;
                    bottom: 0;
                    z-index: 2;
                    background-color: var(--vz-light, #f3f6f9);
                    box-shadow: inset -1px 0 0 var(--resumen-linea), inset 0 2px 0 var(--vz-border-color, #e9ebec);
                    /* espacio inferior para que una barra de scroll superpuesta no tape los totales */
                    padding-top: 8px;
                    padding-bottom: 18px;
                    vertical-align: top;
                }
                .resumen-obra-tabla { --resumen-linea: #e9ebec; }
                .resumen-obra-tabla tbody td { border-right: 1px solid var(--resumen-linea); }
                .resumen-obra-tabla tbody td:last-child { border-right: 0; }
                .resumen-obra-tabla thead th:last-child,
                .resumen-obra-tabla tfoot th:last-child { box-shadow: inset 0 -2px 0 var(--vz-border-color, #e9ebec); }
                .resumen-obra-tabla tfoot th:last-child { box-shadow: inset 0 2px 0 var(--vz-border-color, #e9ebec); }
                .estado-radicacion {
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                    padding: 2px 8px;
                    border-radius: 20px;
                    font-size: 11px;
                    font-weight: 600;
                    white-space: nowrap;
                }
                .estado-total { background-color: rgba(10, 179, 156, .15); color: #0a8f7d; }
                .estado-desfasado { background-color: rgba(240, 101, 72, .18); color: #d6432a; }
                .estado-parcial { background-color: rgba(247, 184, 75, .2); color: #b7791f; }
                .estado-sin { background-color: rgba(135, 138, 153, .15); color: #6c757d; }
                .resumen-obra-tabla tbody tr:nth-child(even) > td { background-color: rgba(var(--vz-light-rgb, 243, 246, 249), .45); }
                .resumen-obra-tabla th.col-saldo { background-color: var(--vz-primary-bg-subtle, #e2e5ed); }
                .resumen-obra-tabla tbody tr.fila-saldo-negativo > td { background-color: rgba(240, 101, 72, .07); }
                .resumen-obra-tabla tbody tr.fila-saldo-negativo > td:first-child { box-shadow: inset 4px 0 0 #f06548; }
                .saldo-valor {
                    display: inline-flex;
                    align-items: center;
                    justify-content: flex-end;
                    gap: 2px;
                    min-width: 64px;
                    padding: 2px 8px;
                    border-radius: 4px;
                    font-weight: 600;
                }
                .saldo-negativo { background-color: rgba(240, 101, 72, .18); color: #d6432a; }
                .saldo-cero { background-color: rgba(10, 179, 156, .12); color: #0a8f7d; }
                .saldo-positivo { color: var(--vz-body-color, #495057); }
                .saldo-no-aplica { color: var(--vz-secondary-color, #878a99); font-weight: 400; }
                .saldo-leyenda { display: inline-flex; align-items: center; gap: 2px; padding: 1px 8px; border-radius: 4px; font-weight: 600; }
                .saldo-leyenda.saldo-positivo { border: 1px solid var(--vz-border-color, #e9ebec); }
                @media print {
                    .resumen-obra-scroll { max-height: none; overflow: visible; }
                }
            </component>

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
