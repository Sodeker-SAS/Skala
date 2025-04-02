Vue.component("comp-informe-obras-lineas", {
    data: function () {
        return {
            radicadosLineasProducion: [],
            radicadosLineasProducionold: [],
            paginaActualRadicadosLineasProducion: 0,
            totalPaginasRadicadosLineasProducion: 0,
            cantidadRadicadosLineasProducion: 0,
            mostrarFiltro: false,
            lineas: [
                { nombre: "Linea 0", codigo: "L0" },
                { nombre: "Linea 1", codigo: "L1" },
                { nombre: "Linea 2", codigo: "L2" },
                { nombre: "Linea 3", codigo: "L3" },
                { nombre: "Linea 4", codigo: "L4" },
                { nombre: "Linea 5", codigo: "L5" },
                { nombre: "Linea 6", codigo: "L6" },
                { nombre: "Contrato", codigo: "Contrato" },
            ],
            lineasold: [
                { nombre: "Linea 0", codigo: "L0" },
                { nombre: "Linea 1", codigo: "L1" },
                { nombre: "Linea 2", codigo: "L2" },
                { nombre: "Linea 3", codigo: "L3" },
                { nombre: "Linea 4", codigo: "L4" },
                { nombre: "Linea 5", codigo: "L5" },
                { nombre: "Linea 6", codigo: "L6" },
                { nombre: "Contrato", codigo: "Contrato" },
            ],
            obras: [],
            autoCompleteJSObrasInstance: null,
        };
    },
    methods: {
        chunkArray(array, size) {
            const chunkedArr = [];
            for (let i = 0; i < array.length; i += size) {
                chunkedArr.push(array.slice(i, i + size));
            }
            return chunkedArr;
        },
        ObtenerInformacionContratosPorLineaProduccion() {
            this.radicadosLineasProducionold = [];
            this.obras = [];
            vue_global.ajax_peticion(
                "ObtenerInformacionContratosPorLineaProduccion",
                this.registro,
                [
                    (respuesta) => {
                        this.radicadosLineasProducion =
                            respuesta.radicadosLineasProducion;
                        this.radicadosLineasProducion = this.chunkArray(
                            respuesta.radicadosLineasProducion,
                            10
                        );
                        this.cantidadRadicadosLineasProducion =
                            respuesta.radicadosLineasProducion.length;
                        this.totalPaginasRadicadosLineasProducion =
                            this.radicadosLineasProducion.length;
                        this.radicadosLineasProducionold =
                            respuesta.radicadosLineasProducion;
                        this.obras = respuesta.radicadosLineasProducion.map(
                            (item) => ({
                                codigo_obra: item.codigo_obra,
                                obra: item.obra,
                                id_contrato: item.id_contrato,
                            })
                        );
                    },
                ]
            );
        },

        // funcion para cambiar de pagina
        cambiarPagina(tipoCambio) {
            switch (tipoCambio) {
                case "primera":
                    this.paginaActualRadicadosLineasProducion = 0;
                    break;
                case "anterior":
                    if (this.paginaActualRadicadosLineasProducion > 0) {
                        this.paginaActualRadicadosLineasProducion--;
                    }
                    break;
                case "siguiente":
                    if (
                        this.paginaActualRadicadosLineasProducion <
                        this.totalPaginasRadicadosLineasProducion - 1
                    ) {
                        this.paginaActualRadicadosLineasProducion++;
                    }
                    break;
                case "ultima":
                    this.paginaActualRadicadosLineasProducion =
                        this.totalPaginasRadicadosLineasProducion - 1;
                    break;
                default:
                    break;
            }
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        FormatearNumeroMostrar(numero) {
            return vue_global.FormatearNumeroMostrar(numero);
        },

        obtenerM2(detalles, linea) {
            const detalle = detalles.find((d) => d.linea === linea);
            return detalle ? detalle.m2 : "0.00";
        },
        obtenerCantidad(detalles, linea) {
            const detalle = detalles.find((d) => d.linea === linea);
            return detalle ? detalle.cantidad : "0";
        },

        calcularTotalM2Linea(linea) {
            let total = 0;
            this.radicadosLineasProducion.forEach((orden) => {
                orden.forEach((orden) => {
                    const detalle = orden.detalles.find(
                        (d) => d.linea === linea
                    );
                    if (detalle) {
                        total += parseFloat(detalle.m2);
                    }
                });
            });
            return total.toFixed(2);
        },

        calcularTotalCantLinea(linea) {
            let total = 0;
            this.radicadosLineasProducion.forEach((orden) => {
                orden.forEach((orden) => {
                    const detalle = orden.detalles.find(
                        (d) => d.linea === linea
                    );
                    if (detalle) {
                        total += parseInt(detalle.cantidad);
                    }
                });
            });
            return total;
        },

        calcularTotalM2() {
            let total = 0;
            this.radicadosLineasProducion.forEach((orden) => {
                orden.forEach((orden) => {
                    total += orden.total_area;
                });
            });
            return total.toFixed(2);
        },

        calcularTotalCant() {
            let total = 0;
            this.radicadosLineasProducion.forEach((orden) => {
                orden.forEach((orden) => {
                    total += orden.total_cant;
                });
            });
            return total;
        },

        ExportarExcel() {
            console.log("Exportando a Excel...");
            const fileName = `Obras_lineas_produccion.xlsx`;
            const data = this.radicadosLineasProducion;
            const todasLasOrdenes = data.flat();
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Obras Lineas Producción");

            const encabezado = [
                { header: "CÓDIGO OBRA", key: "codigo_obra", width: 20 },
                { header: "OBRA", key: "obra", width: 20 },
            ];

            this.lineas.forEach((linea) => {
                encabezado.push(
                    {
                        header: `${linea.codigo} M2`,
                        key: `${linea.codigo}_m2`,
                        width: 15,
                    },
                    {
                        header: `${linea.codigo} CANT`,
                        key: `${linea.codigo}_cant`,
                        width: 15,
                    }
                );
            });

            encabezado.push(
                { header: "TOTAL M2", key: "total_m2", width: 15 },
                { header: "TOTAL CANT", key: "total_cant", width: 15 }
            );

            worksheet.columns = encabezado;

            // === Estilo del encabezado ===
            const headerRow = worksheet.getRow(1);
            headerRow.eachCell((cell) => {
                cell.font = { bold: true, size: 12 };
                cell.alignment = { horizontal: "center", vertical: "middle" };
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                };
                cell.border = {
                    top: { style: "thin" },
                    left: { style: "thin" },
                    bottom: { style: "thin" },
                    right: { style: "thin" },
                };
            });

            let totalM2Global = 0;
            let totalCantGlobal = 0;
            const totalesPorLinea = this.lineas.reduce((acc, linea) => {
                acc[`${linea.codigo}_m2`] = 0;
                acc[`${linea.codigo}_cant`] = 0;
                return acc;
            }, {});

            const datosFiltrados = todasLasOrdenes.map((item) => {
                const fila = {
                    codigo_obra: item.codigo_obra,
                    obra: item.obra,
                    ...this.lineas.reduce((acc, linea) => {
                        const m2 = this.obtenerM2(item.detalles, linea.codigo);
                        const cant = this.obtenerCantidad(
                            item.detalles,
                            linea.codigo
                        );
                        const m2Valor = Number(m2) || 0;
                        const cantValor = Number(cant) || 0;

                        acc[`${linea.codigo}_m2`] = m2Valor; // Mantener como número
                        acc[`${linea.codigo}_cant`] = cantValor;

                        totalesPorLinea[`${linea.codigo}_m2`] += m2Valor;
                        totalesPorLinea[`${linea.codigo}_cant`] += cantValor;

                        return acc;
                    }, {}),
                };

                fila.total_m2 = item.total_area || 0;
                fila.total_cant = item.total_cant || 0;
                totalM2Global += fila.total_m2;
                totalCantGlobal += fila.total_cant;

                return fila;
            });

            // Agregar datos a la hoja
            datosFiltrados.forEach((fila) => worksheet.addRow(fila));

            // Fila de totales
            const totalRowData = {
                codigo_obra: "TOTAL",
                obra: "",
                ...totalesPorLinea,
                total_m2: totalM2Global,
                total_cant: totalCantGlobal,
            };

            const totalRow = worksheet.addRow(totalRowData);
            totalRow.eachCell((cell) => {
                cell.font = { bold: true };
                cell.alignment = { horizontal: "center", vertical: "middle" };
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: "FFDDDDDD" },
                };
                cell.border = {
                    top: { style: "thin" },
                    left: { style: "thin" },
                    bottom: { style: "thin" },
                    right: { style: "thin" },
                };
            });

            // Formato numérico para columnas de M2 y CANTIDAD
            worksheet.columns.forEach((column) => {
                if (
                    column.key &&
                    (column.key.endsWith("_m2") ||
                        column.key.endsWith("_cant") ||
                        column.key === "total_m2" ||
                        column.key === "total_cant")
                ) {
                    column.numFmt = "#,##0.00"; // Formato de número con dos decimales
                    column.alignment = {
                        horizontal: "right",
                        vertical: "middle",
                    };
                }
            });

            // Ajustar tamaño de columnas dinámicamente
            worksheet.columns.forEach((column) => {
                let maxLength = 0;
                column.eachCell({ includeEmpty: true }, (cell) => {
                    const cellValue = cell.value
                        ? cell.value.toString().length
                        : 10;
                    maxLength = Math.max(maxLength, cellValue);
                });
                column.width = maxLength + 2; // Se agrega un poco de espacio extra
            });

            // Exportar archivo
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const url = URL.createObjectURL(blob);
                const a = document.createElement("a");
                a.href = url;
                a.download = fileName;
                a.click();
                URL.revokeObjectURL(url);
            });
        },

        // ExportarExcel() {
        //     console.log("Exportando a Excel...");
        //     const fileName = `Obras_lineas_produccion.xlsx`;
        //     const data = this.radicadosLineasProducion;

        //     // Aplanar los subarreglos de `ordenesProduccion` en un único arreglo
        //     const todasLasOrdenes = data.flat();

        //     // Crear un libro de trabajo y una hoja de cálculo
        //     const workbook = new ExcelJS.Workbook();
        //     const worksheet = workbook.addWorksheet("Obras Lineas Producción");

        //     // Generar encabezado dinámico basado en las líneas seleccionadas
        //     const encabezado = [
        //         { header: "CÓDIGO OBRA", key: "codigo_obra", width: 20 },
        //         { header: "OBRA", key: "obra", width: 20 },
        //     ];

        //     // Agregar columnas dinámicas para cada línea
        //     this.lineas.forEach((linea) => {
        //         encabezado.push(
        //             {
        //                 header: `${linea.codigo} M2`,
        //                 key: `${linea.codigo}_m2`,
        //                 width: 15,
        //             },
        //             {
        //                 header: `${linea.codigo} CANT`,
        //                 key: `${linea.codigo}_cant`,
        //                 width: 15,
        //             }
        //         );
        //     });

        //     // Agregar los totales
        //     encabezado.push(
        //         { header: "TOTAL M2", key: "total_m2", width: 15 },
        //         { header: "TOTAL CANT", key: "total_cant", width: 15 }
        //     );

        //     // Agregar encabezados a la hoja de cálculo
        //     worksheet.columns = encabezado;

        //     // Estilo del encabezado (color de fondo y centrado)
        //     worksheet.getRow(1).eachCell((cell) => {
        //         cell.font = { bold: true, color: { argb: "FFFFFF" } }; // Texto en negrita y blanco
        //         cell.fill = {
        //             type: "pattern",
        //             pattern: "solid",
        //             fgColor: { argb: "4F81BD" },
        //         }; // Color de fondo azul
        //         cell.alignment = { horizontal: "center", vertical: "middle" }; // Centrado
        //     });
        //     // Filtrar los datos para incluir solo las columnas necesarias
        //     const datosFiltrados = todasLasOrdenes.map((item) => {
        //         // Crear una fila con los valores de M2 y Cantidad de cada línea usando las funciones
        //         const fila = {
        //             codigo_obra: item.codigo_obra,
        //             obra: item.obra,
        //             ...this.lineas.reduce((acc, linea) => {
        //                 const m2 = this.obtenerM2(item.detalles, linea.codigo);
        //                 const cant = this.obtenerCantidad(
        //                     item.detalles,
        //                     linea.codigo
        //                 );
        //                 acc[`${linea.codigo}_m2`] = m2 || 0;
        //                 acc[`${linea.codigo}_cant`] = cant || 0;
        //                 return acc;
        //             }, {}),
        //         };

        //         // Agregar los totales de M2 y CANT
        //         fila.total_m2 = this.formatear_numeros(item.total_area) || 0;
        //         fila.total_cant = this.formatear_numeros(item.total_cant) || 0;

        //         return fila;
        //     });

        //     // Añadir las filas filtradas al worksheet
        //     datosFiltrados.forEach((fila) => {
        //         worksheet.addRow(fila);
        //     });

        //     // Ajustar el ancho de las columnas al contenido
        //     worksheet.columns.forEach((column) => {
        //         let maxWidth = 10; // Ancho mínimo
        //         column.eachCell({ includeEmpty: true }, (cell) => {
        //             const cellValue = cell.value ? cell.value.length : 0;
        //             if (cellValue > maxWidth) {
        //                 maxWidth = cellValue;
        //             }
        //         });
        //         column.width = maxWidth + 2; // Ajustar un poco más el ancho
        //     });

        //     // Centrar las columnas de M2 y CANT y alinear los totales a la derecha
        //     worksheet.columns.forEach((column) => {
        //         if (
        //             (column.key && column.key.endsWith("_m2")) ||
        //             column.key.endsWith("_cant")
        //         ) {
        //             // Centrar las columnas de M2 y CANT
        //             column.alignment = {
        //                 horizontal: "center",
        //                 vertical: "middle",
        //             };
        //         }
        //         if (column.key == "total_m2" || column.key == "total_cant") {
        //             // Alinear los totales a la derecha
        //             column.alignment = {
        //                 horizontal: "right",
        //                 vertical: "middle",
        //             };
        //         }
        //     });

        //     // Crear el archivo Excel
        //     workbook.xlsx.writeBuffer().then((buffer) => {
        //         const blob = new Blob([buffer], {
        //             type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        //         });
        //         const url = URL.createObjectURL(blob);
        //         const a = document.createElement("a");
        //         a.href = url;
        //         a.download = fileName;
        //         a.click();
        //         URL.revokeObjectURL(url);
        //     });
        // },

        AbrirFiltro() {
            console.log("Abrir filtro");
            this.mostrarFiltro = !this.mostrarFiltro;
        },
        Filtrar() {
            let sel_obra_filtro = $("#sel_obra_filtro").val(); // Obtener valores seleccionados
            let sel_linea_filtro = $("#sel_linea_filtro").val();

            // Filtrado adicional para líneas
            if (sel_linea_filtro.length > 0) {
                this.lineas = this.lineasold.filter((linea) =>
                    sel_linea_filtro.includes(linea.codigo)
                );
            } else {
                this.lineas = [...this.lineasold];
            }

            // Convertir los valores seleccionados de id_contrato a números
            sel_obra_filtro = sel_obra_filtro.map(Number);
            let radicadosLineasProducionold = JSON.parse(
                JSON.stringify(this.radicadosLineasProducionold)
            );
            // Filtrado por id_contrato
            if (sel_obra_filtro.length > 0) {
                this.radicadosLineasProducion =
                    radicadosLineasProducionold.filter(
                        (item) =>
                            sel_obra_filtro.includes(Number(item.id_contrato)) // Comparar como números
                    );
            } else {
                this.radicadosLineasProducion = radicadosLineasProducionold;
            }

            if (sel_linea_filtro.length > 0 || sel_obra_filtro.length > 0) {
                // Calcular el total_area y total_cant antes de la paginación
                this.radicadosLineasProducion.forEach((item) => {
                    let total_area = 0;
                    let total_cant = 0;

                    // Filtrar detalles por las líneas seleccionadas
                    let detallesFiltrados = item.detalles.filter(
                        (detalle) => sel_linea_filtro.includes(detalle.linea) // Validar si la línea está seleccionada
                    );

                    // Sumar las cantidades y áreas de los detalles filtrados
                    detallesFiltrados.forEach((detalle) => {
                        total_cant += Number(detalle.cantidad);
                        total_area += Number(detalle.m2);
                    });

                    // Asignar los valores calculados al objeto
                    item.total_area = total_area;
                    item.total_cant = total_cant;
                });
            }

            // Paginar resultados en chunks de 10
            this.radicadosLineasProducion = this.chunkArray(
                this.radicadosLineasProducion,
                10
            );
            this.cantidadRadicadosLineasProducion =
                this.radicadosLineasProducion.length;
            this.totalPaginasRadicadosLineasProducion =
                this.radicadosLineasProducion.length;
        },
        mostrarRadicados(orden) {
            orden.mostrar_radicados = !orden.mostrar_radicados;
        },
    },
    computed: {},
    props: ["registro"],
    mounted() {
        $(".select2Filtro").select2({
            dropdownParent: $("#navegacion-filtros-reportes-ordenes-pc"),
        });
        this.ObtenerInformacionContratosPorLineaProduccion();
    },
    template: /* vue-html */ `
  <div>
    <!--<div id="navegacion-reportes-ordenes-pc" class="card mb-1">
      <div class="row">
        <div class="col-7">
          <ul class="nav nav-tabs nav-tabs-custom nav-success" role="tablist">
            <li class="nav-item" role="presentation">
              <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                Obras
              </a>
            </li>
          </ul>
        </div>
        <div class="col-2 text-end pt-2">
          <div class="mx-1">
            <button type="button" class="btn btn-primary shadow-none" @click="AbrirFiltro()">
            <i class=" ri-filter-line me-1 align-bottom"></i>
            </button>
            <div class="btn-group mx-1">
              <button type="button" class="btn btn-soft-success" @click="exportar()">
                <i class="ri ri-file-excel-2-line"></i> &nbsp;  Exportar
              </button>
            </div>
          </div>
        </div>
        <div class="col-3 text-end pt-2 pe-4">
          <div class="input-group">
            <input type="text" id="text_rango_fechas" class="form-control border-0 dash-filter-picker shadow flatpickr-input activ text-uppercase" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="" readonly="readonly">
            <div class="input-group-text bg-primary border-primary text-white" style="cursor: pointer" @click="ObtenerInformacionContratosPorLineaProduccion()">
                <i class="mdi mdi-calendar-search"></i>
            </div>
          </div>
        </div>
      </div>
    </div>-->
    <div id="navegacion-filtros-reportes-ordenes-pc" class="card mb-1" v-show="mostrarFiltro">
      <div class="row p-3">
        <div class="col">
          <label class="label-control">Obra</label>
          <select id="sel_obra_filtro" class="form-control select2Filtro" multiple="multiple">
            <option v-for="item in obras" :value="item.id_contrato" v-text="item.codigo_obra+' - '+item.obra"></option>
          </select>
        </div>
        <div class="col">
          <label class="label-control">Línea</label>
          <div class="d-flex">
            <select class="form-control select2Filtro" id="sel_linea_filtro" multiple="multiple">
              <option v-for="linea in lineasold" :value="linea.codigo" v-text="linea.nombre"></option>
            </select>
            <button type="button" class="btn btn-primary btn-sm mx-3" @click="Filtrar()">
              <i class="ri-search-line mx-1 align-bottom fs-16"></i>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div id="card-ordenes-produccion-pc" class="card" style="padding: 0px;">
      <div class="table-responsive" style="overflow-x: auto; overflow-y: auto;">
        <div id="tabla-ordenes-produccion" class="row mb-3 mt-0" style="min-width: 2000px; white-space: nowrap;">
          <div class="row border-bottom mx-3 px-0" style="position: sticky; top: 0; background: white; z-index: 1; border-bottom: 2px solid #dee2e6;">
            <div class="col-2 mt-0 pt-2 d-flex align-items-center border-end" style="left: 0;">
              <h6 class="text-center">Obra</h6>
            </div>
            <div v-for="(linea, index) in lineas" :key="linea.nombre" class="col-1 mt-0 pb-0 pt-2 align-items-center border-end" :class="{ 'bg-light': index % 2 == 0 }" >
              <div class="row">
                <div class="col-12 align-items-center justify-content-center">
                  <h6 class="text-center" v-text="linea.nombre"></h6>
                </div>
              </div>
              <div class="row">
                <div class="col-6 px-1 border-end">
                  <h6 class="text-center">M2</h6>
                </div>
                <div class="col-6">
                  <h6 class="text-center">CANT</h6>
                </div>
              </div>
            </div>
            <div class="col-1 mt-0 pb-0 pt-2 align-items-center border-end">
              <div class="row">
                <div class="col-12 align-items-center justify-content-center">
                  <h6 class="text-center">Totales</h6>
                </div>
              </div>
              <div class="row">
                <div class="col-6 px-1 border-end">
                  <h6 class="text-center">M2</h6>
                </div>
                <div class="col-6">
                  <h6 class="text-center">CANT</h6>
                </div>
              </div>
            </div>
          </div>
          <div v-for="orden in radicadosLineasProducion[paginaActualRadicadosLineasProducion]" :key="orden.consecutivo_radicado" class="row border-bottom card-radicado mx-3 px-0">
            <div class="col-12">
              <div class="row " :class="orden.mostrar_radicados == true ? 'border-bottom' : ''">
                <div class="col-2 py-2 px-2 border-end" style="left: 0; cursor:pointer;" @click="mostrarRadicados(orden)">
                  <div>
                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" v-text="orden.codigo_obra"></h5>
                    <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="orden.obra"></p>
                  </div>
                </div>
                <div v-for="(linea, index) in lineas" :key="linea.codigo" class="col-1 align-items-center px-1 border-end" :class="{ 'bg-light': index % 2 == 0 }">
                  <div class="row">
                    <div class="col-6 py-2 border-end">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="formatear_numeros(obtenerM2(orden.detalles, linea.codigo))"></p>
                    </div>
                    <div class="col-6 py-2">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="FormatearNumeroMostrar(obtenerCantidad(orden.detalles, linea.codigo))"></p>
                    </div>
                  </div>
                </div>
                <div class="col-1 align-items-center px-1 border-end">
                  <div class="row">
                    <div class="col-6 border-end py-2">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="formatear_numeros(orden.total_area)"></p>
                    </div>
                    <div class="col-6 py-2">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="FormatearNumeroMostrar(orden.total_cant)"></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12" v-if="orden.mostrar_radicados">
              <div class="row border-bottom card-radicado" v-for="radicado in orden.radicados">
                <div class="col-2 py-2 px-2 border-end d-flex align-items-center justify-content-center" style="left: 0;">
                  <h5 class="fs-13 text-truncate mb-0 text-muted consecutivo-radicado" v-text="radicado.consecutivo_radicado"></h5>
                </div>
                <div v-for="(linea, index) in lineas" :key="linea.codigo" class="col-1 align-items-center px-1 border-end" :class="{ 'bg-light': index % 2 == 0 }">
                  <div class="row">
                    <div class="col-6 py-2 border-end">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="obtenerM2(radicado.lineas, linea.codigo)"></p>
                    </div>
                    <div class="col-6 py-2">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="obtenerCantidad(radicado.lineas, linea.codigo)"></p>
                    </div>
                  </div>
                </div>
                <div class="col-1 align-items-center  px-1 border-end">
                  <div class="row">
                    <div class="col-6 border-end py-2">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="formatear_numeros(radicado.total_area)"></p>
                    </div>
                    <div class="col-6 py-2">
                      <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="FormatearNumeroMostrar(radicado.total_cant)"></p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row border-bottom card-radicado mx-3 px-0 bg-light">
            <div class="col-2 border-end pt-3" style="left: 0;">
              <h5 class="fs-13 text-truncate mb-0 text-center">Totales</h5>
            </div>
            <div v-for="(linea, index) in lineas" class="col-1 align-items-center px-1 border-end">
              <div class="row">
                <div class="col-6 border-end py-2 ">
                  <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="formatear_numeros(calcularTotalM2Linea(linea.codigo))"></p>
                </div>
                <div class="col-6 py-2">
                  <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="FormatearNumeroMostrar(calcularTotalCantLinea(linea.codigo))"></p>
                </div>
              </div>
            </div>
            <div class="col-1 align-items-center  px-1 border-end bg-light">
              <div class="row">
                <div class="col-6 border-end py-2">
                  <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="formatear_numeros(calcularTotalM2())"></p>
                </div>
                <div class="col-6 py-2">
                  <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="FormatearNumeroMostrar(calcularTotalCant())"></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <div class="align-items-center justify-content-between row text-center text-sm-start">
          <div class="col-sm d-flex">
            <div class="text-muted"> Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidadRadicadosLineasProducion">25</span> Resultados </div>
          </div>
          <div class="col-sm-auto  mt-3 mt-sm-0">
            <ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion != 0">
                <a href="#!" class="page-link" @click="cambiarPagina('primera')">
                  <i class="bx bxs-chevrons-left"></i>
                </a>
              </li>
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion != 0">
                <a href="#!" class="page-link" @click="cambiarPagina('anterior')">
                  <i class="bx bxs-chevron-left"></i>
                </a>
              </li>
              <li class="page-item active">
                <a href="#!" class="page-link" v-text="paginaActualRadicadosLineasProducion + 1"></a>
              </li>
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion < totalPaginasRadicadosLineasProducion - 1">
                <a href="#!" class="page-link" @click="cambiarPagina('siguiente')">
                  <i class=" bx bxs-chevron-right"></i>
                </a>
              </li>
              <li class="page-item" v-show="paginaActualRadicadosLineasProducion < totalPaginasRadicadosLineasProducion - 1">
                <a href="#!" class="page-link" @click="cambiarPagina('ultima')">
                  <i class=" bx bxs-chevrons-right"></i>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
`,
});
