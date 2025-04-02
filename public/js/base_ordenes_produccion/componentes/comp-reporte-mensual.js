Vue.component("comp-reporte-mensual", {
    data: function () {
        return {
            registro: {
                fechaInicio: "",
                fechaFin: "",
            },
            reporteActivo: "",
            mostrarComponente: false,
        };
    },
    methods: {
        ObtenerFechaMounted() {
            let now = new Date();
            // Obtener el primer y último día del mes actual
            let firstDayOfMonth = new Date(
                now.getFullYear(),
                now.getMonth(),
                1
            );
            let lastDayOfMonth = new Date(
                now.getFullYear(),
                now.getMonth() + 1,
                0
            );
            // Función personalizada para formatear la fecha
            function formatDate(date) {
                const day = date.getDate().toString().padStart(2, "0"); // Asegura que el día siempre sea de 2 dígitos
                const monthNames = [
                    "Ene",
                    "Feb",
                    "Mar",
                    "Abr",
                    "May",
                    "Jun",
                    "Jul",
                    "Ago",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dic",
                ];
                const month = monthNames[date.getMonth()]; // Obtiene el nombre del mes abreviado
                const year = date.getFullYear();
                return `${day} ${month} ${year}`;
            }
            // Formatear el primer y último día del mes usando la función personalizada
            let formattedFirstDay = formatDate(firstDayOfMonth);
            let formattedLastDay = formatDate(lastDayOfMonth);
            // Devolver el rango de fechas
            // return `${formattedFirstDay} to ${formattedLastDay}`;
            $("#text_rango_fechas").val(
                `${formattedFirstDay} to ${formattedLastDay}`
            );
        },
        ConvertirFecha(fechaRango) {
            if (fechaRango == "" || fechaRango == null) {
                return {
                    fechaInicio: "",
                    fechaFin: "",
                };
            }
            let fechas = fechaRango.split(" to ");

            let rangoFechas = {
                fechaInicio: "",
                fechaFin: "",
            };

            fechas.forEach((fecha, index) => {
                let meses = {
                    Ene: "01",
                    Feb: "02",
                    Mar: "03",
                    Abr: "04",
                    May: "05",
                    Jun: "06",
                    Jul: "07",
                    Ago: "08",
                    Sep: "09",
                    Oct: "10",
                    Nov: "11",
                    Dic: "12",
                };

                let partes = fecha.split(" ");
                let dia = partes[0].padStart(2, "0");
                let mes = meses[partes[1].replace(",", "")];
                let año = partes[2];

                if (index == 0) {
                    rangoFechas.fechaInicio = `${año}-${mes}-${dia}`;
                } else {
                    rangoFechas.fechaFin = `${año}-${mes}-${dia}`;
                }
            });

            return rangoFechas;
        },
        FiltrarPorFecha() {
            this.mostrarComponente = false;
            let fechas = $("#text_rango_fechas").val();
            let rangoFechas = this.ConvertirFecha(fechas);
            if (rangoFechas.fechaFin == "" || rangoFechas.fechaFin == null) {
                rangoFechas.fechaFin = rangoFechas.fechaInicio;
            }
            if (
                rangoFechas.fechaInicio == "" ||
                rangoFechas.fechaInicio == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "Debe seleccionar un rango de fechas",
                });
                return;
            }
            this.registro = {
                fechaInicio: rangoFechas.fechaInicio,
                fechaFin: rangoFechas.fechaFin,
            };
            this.$nextTick(() => {
                this.mostrarComponente = true;
            });
        },
        CambiarReporte(reporte) {
            this.reporteActivo = reporte;
        },
        MostrarFiltro() {
            switch (this.reporteActivo) {
                case "obras":
                    this.$refs.compInformeObrasLineas.AbrirFiltro();
                    break;
                case "sistemas":
                    this.$refs.compInformeSistemas.AbrirFiltro();
                    break;
            }
        },
        ExportarExcel() {
            switch (this.reporteActivo) {
                case "obras":
                    this.$refs.compInformeObrasLineas.ExportarExcel();
                    break;
                case "sistemas":
                    this.$refs.compInformeSistemas.ExportarExcel();
                    break;
                case "lineas":
                    this.$refs.compInformeLineas.ExportarExcel();
                    break;
            }
        },
    },
    mounted() {
        this.ObtenerFechaMounted();
        // Inicializar Flatpickr directamente
        const today = new Date().toISOString().split("T")[0];
        flatpickr("#text_rango_fechas", {
            mode: "range",
            dateFormat: "d M Y",
            altFormat: "F j Y",
            locale: {
                months: {
                    shorthand: [
                        "Ene",
                        "Feb",
                        "Mar",
                        "Abr",
                        "May",
                        "Jun",
                        "Jul",
                        "Ago",
                        "Sep",
                        "Oct",
                        "Nov",
                        "Dic",
                    ],
                    longhand: [
                        "Enero",
                        "Febrero",
                        "Marzo",
                        "Abril",
                        "Mayo",
                        "Junio",
                        "Julio",
                        "Agosto",
                        "Septiembre",
                        "Octubre",
                        "Noviembre",
                        "Diciembre",
                    ],
                },
                weekdays: {
                    shorthand: [
                        "Dom",
                        "Lun",
                        "Mar",
                        "Mié",
                        "Jue",
                        "Vie",
                        "Sáb",
                    ],
                    longhand: [
                        "Domingo",
                        "Lunes",
                        "Martes",
                        "Miércoles",
                        "Jueves",
                        "Viernes",
                        "Sábado",
                    ],
                },
            },
        });
        this.FiltrarPorFecha();
        this.reporteActivo = "obras";
    },
    template: /* vue-html */ `
	<div>
		<div class="card mb-1">
			<div class="row">
				<div class="col-7">
					<ul class="nav nav-tabs nav-tabs-custom nav-success" role="tablist">
						<li class="nav-item" role="presentation">
							<a class="nav-link  py-3 " :class="reporteActivo == 'obras' ? 'active show': ''" @click="CambiarReporte('obras')" data-bs-toggle="tab" id="obras" href="#obras" role="tab" aria-selected="false" tabindex="-1" >
								Obras
							</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link  py-3" :class="reporteActivo == 'sistemas' ? 'active show': ''" @click="CambiarReporte('sistemas')" data-bs-toggle="tab" id="sitemas" href="#sistemas" role="tab" aria-selected="false" tabindex="-1">
								Sistemas
							</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link  py-3" :class="reporteActivo == 'lineas' ? 'active show': ''" @click="CambiarReporte('lineas')" data-bs-toggle="tab" id="lineas" href="#lineas" role="tab" aria-selected="false" tabindex="-1">
								Lineas
							</a>
						</li>
					</ul>
				</div>
				<div class="col-2 text-end pt-2">
					<div class="mx-1">
						<button type="button" class="btn btn-primary shadow-none" @click="MostrarFiltro()" v-if="reporteActivo != 'lineas'">
							<i class=" ri-filter-line me-1 align-bottom"></i>
						</button>
						<div class="btn-group mx-1">
							<button type="button" class="btn btn-soft-success" @click="ExportarExcel()">
								<i class="ri ri-file-excel-2-line"></i> &nbsp; Exportar
							</button>
						</div>
					</div>
				</div>
				<div class="col-3 text-end pt-2 pe-4">
					<div class="input-group">
						<input type="text" id="text_rango_fechas" class="form-control border-0 dash-filter-picker shadow flatpickr-input activ text-uppercase" data-provider="flatpickr" data-range-date="true" data-date-format="d M, Y" data-deafult-date="" readonly="readonly">
						<div class="input-group-text bg-primary border-primary text-white" style="cursor: pointer" @click="FiltrarPorFecha()">
							<i class="mdi mdi-calendar-search"></i>
						</div>
					</div>
				</div>
			</div>
		</div>
		<comp-informe-obras-lineas
			v-if="reporteActivo == 'obras' && mostrarComponente"
			:registro="registro"
			ref="compInformeObrasLineas"
		></comp-informe-obras-lineas>
        <comp-informe-sistemas
			v-if="reporteActivo == 'sistemas' && mostrarComponente"
			:registro="registro"
			ref="compInformeSistemas"
		></comp-informe-sistemas>
        <comp-informe-lineas
            v-if="reporteActivo == 'lineas' && mostrarComponente"
            :registro="registro"
            ref="compInformeLineas"
        >
        </comp-informe-lineas>
    </div>
	`,
});
