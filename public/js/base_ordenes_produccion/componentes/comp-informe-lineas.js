Vue.component("comp-informe-lineas", {
    data: function () {
        return {
            lineasProduccion: [],
            paginaActualLineas: 0,
            totalPaginasLineas: 0,
            cantidadLineas: 0,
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
        };
    },
    methods: {
        ObtenerInformacionPorLineaProduccion() {
            vue_global.ajax_peticion(
                "ObtenerInformacionPorLineaProduccion",
                this.registro,
                [
                    (respuesta) => {
                        let lineasProcesadas = this.lineas
                            .map((lineaReferencia) => {
                                // Buscar si la línea existe en la respuesta
                                let lineaEncontrada =
                                    respuesta.totalPorLineasProduccion.find(
                                        (linea) =>
                                            linea.linea ==
                                            lineaReferencia.codigo
                                    );
                                return {
                                    id_linea: lineaEncontrada
                                        ? lineaEncontrada.id_linea
                                        : null,
                                    linea: lineaReferencia.nombre, // Siempre asignamos el nombre según this.lineas
                                    total_area: lineaEncontrada
                                        ? lineaEncontrada.total_area
                                        : 0,
                                    total_cant: lineaEncontrada
                                        ? lineaEncontrada.total_cant
                                        : 0,
                                };
                            })
                            // Filtrar solo las líneas con total_area o total_cant mayores a 0
                            .filter(
                                (linea) =>
                                    linea.total_area > 0 || linea.total_cant > 0
                            );

                        // Aplicar chunk después de procesar los datos
                        this.lineasProduccion = this.chunkArray(
                            lineasProcesadas,
                            10
                        );
                    },
                ]
            );
        },
        chunkArray(array, size) {
            const chunkedArr = [];
            for (let i = 0; i < array.length; i += size) {
                chunkedArr.push(array.slice(i, i + size));
            }
            return chunkedArr;
        },
        cambiarPagina(tipoCambio) {
            switch (tipoCambio) {
                case "primera":
                    this.paginaActualLineas = 0;
                    break;
                case "anterior":
                    if (this.paginaActualLineas > 0) {
                        this.paginaActualLineas--;
                    }
                    break;
                case "siguiente":
                    if (
                        this.paginaActualLineas <
                        this.totalPaginasSistemasLineasProducion - 1
                    ) {
                        this.paginaActualLineas++;
                    }
                    break;
                case "ultima":
                    this.paginaActualLineas =
                        this.totalPaginasSistemasLineasProducion - 1;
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
        calcularTotalM2() {
            const lineas = this.lineasProduccion[this.paginaActualLineas] || [];
            return lineas.reduce(
                (acumulador, linea) => acumulador + (linea.total_area || 0),
                0
            );
        },

        calcularTotalCant() {
            const lineas = this.lineasProduccion[this.paginaActualLineas] || [];
            return lineas.reduce(
                (acumulador, linea) => acumulador + (linea.total_cant || 0),
                0
            );
        },

        ExportarExcel() {
            console.log("Exportando a Excel...");
            const fileName = `lineas_produccion.xlsx`;
            const data = this.lineasProduccion
                ? this.lineasProduccion.flat()
                : [];

            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Líneas Producción");

            // Definir encabezados
            const encabezado = [
                { header: "Línea", key: "linea", width: 20 },
                { header: "Total M2", key: "total_m2", width: 15 },
                { header: "Total CANT", key: "total_cant", width: 15 },
            ];

            worksheet.columns = encabezado;

            // Estilos para el encabezado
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

            let totalM2 = 0;
            let totalCant = 0;

            // Agregar datos
            data.forEach((orden) => {
                const totalM2Orden = orden.total_area || 0;
                const totalCantOrden = orden.total_cant || 0;

                worksheet.addRow({
                    linea: orden.linea || "",
                    total_m2: totalM2Orden,
                    total_cant: totalCantOrden,
                });

                totalM2 += totalM2Orden;
                totalCant += totalCantOrden;
            });

            // Agregar fila de totales
            const totalRow = worksheet.addRow({
                linea: "TOTAL",
                total_m2: totalM2,
                total_cant: totalCant,
            });

            // Estilos para la fila de totales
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

            workbook.xlsx
                .writeBuffer()
                .then((buffer) => {
                    const blob = new Blob([buffer], {
                        type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                    });
                    const url = URL.createObjectURL(blob);
                    const a = document.createElement("a");
                    a.href = url;
                    a.download = fileName;
                    a.click();
                    URL.revokeObjectURL(url);
                })
                .catch((error) => {
                    console.error("Error al generar el archivo Excel:", error);
                });
        },
    },
    computed: {},
    props: ["registro"],
    mounted() {
        // $(".select2Filtro").select2({
        //     dropdownParent: $("#navegacion-filtros-reportes-ordenes-pc"),
        // });
        this.ObtenerInformacionPorLineaProduccion();
    },
    template: /* vue-html */ `
	<div>
		<div id="card-ordenes-produccion-pc" class="card" style="padding: 0px;">
			<div class="table-responsive" style="overflow-x: auto; overflow-y: auto;">
				<div id="tabla-ordenes-produccion" class="row mb-3 mt-0" >
					<div class="row border-bottom mx-3 px-0" style="position: sticky; top: 0; background: white; z-index: 1; border-bottom: 2px solid #dee2e6;">
						<div class="col-4 mt-0 pt-2 d-flex align-items-center border-end" style="left: 0;">
							<h6 class="text-center">Linea</h6>
						</div>
						<div class="col-4 mt-0 pb-0 pt-2 align-items-center border-end">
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


					<div v-for="orden in lineasProduccion[paginaActualLineas]" :key="orden.id_linea" class="row border-bottom card-radicado mx-3 px-0">
						<div class="col-4 py-2 px-2 border-end d-flex align-items-center" style="left: 0;">
							<h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado text-uppercase" v-text="orden.linea"></h5>
						</div>
						<div class="col-4 align-items-center  px-1 border-end">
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

					<div class="row border-bottom card-radicado mx-3 px-0 bg-light">
						<div class="col-4 border-end pt-3" style="left: 0;">
							<h5 class="fs-13 text-truncate mb-0 text-center">Totales</h5>
						</div>
						<div class="col-4 align-items-center  px-1 border-end bg-light">
							<div class="row">
								<div class="col-6 border-end py-2">
									<p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="formatear_numeros(calcularTotalM2())" >4,25</p>
								</div>
								<div class="col-6 py-2">
									<p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0 text-center" v-text="FormatearNumeroMostrar(calcularTotalCant())" >125</p>
								</div>
							</div>
						</div>
					</div>
					

				</div>
			</div>
			<div class="card-footer">
				<div class="align-items-center justify-content-between row text-center text-sm-start">
					<div class="col-sm d-flex">
						<div class="text-muted"> Mostrando <span class="fw-semibold">10</span> de <span class="fw-semibold" v-text="cantidadLineas">25</span> Resultados </div>
					</div>
					<div class="col-sm-auto  mt-3 mt-sm-0">
						<ul class="pagination pagination-separated pagination-sm mb-0 justify-content-center mx-4">
						<li class="page-item" v-show="paginaActualLineas != 0">
							<a href="#!" class="page-link" @click="cambiarPagina('primera')">
							<i class="bx bxs-chevrons-left"></i>
							</a>
						</li>
						<li class="page-item" v-show="paginaActualLineas != 0">
							<a href="#!" class="page-link" @click="cambiarPagina('anterior')">
							<i class="bx bxs-chevron-left"></i>
							</a>
						</li>
						<li class="page-item active">
							<a href="#!" class="page-link" v-text="paginaActualLineas + 1"></a>
						</li>
						<li class="page-item" v-show="paginaActualLineas < totalPaginasLineas - 1">
							<a href="#!" class="page-link" @click="cambiarPagina('siguiente')">
							<i class=" bx bxs-chevron-right"></i>
							</a>
						</li>
						<li class="page-item" v-show="paginaActualLineas < totalPaginasLineas - 1">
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
