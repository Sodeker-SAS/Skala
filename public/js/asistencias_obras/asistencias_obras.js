var vue_asistencia_obras = new Vue({
    el: "#app",
    data: {
        asistencia_obras: [],
        asistencia_obrasold: [],
        personal: [],
        novedadesPersonal: [],
        obras: [],
        mostrarFiltro: false,
        registroFiltro: {
            fechas: "",
            fechaInicio: "",
            fechaFin: "",
            horaIngreso: "",
            horaSalida: "",
        },
        fechaFiltroMostrada: "TODAS",
        /** Textos originales de encabezado detectados en el Excel (identificacion, nombre, fecha, entrada, salida) */
        encabezadosImportacionExcel: {},
        /** Filas leídas tras el encabezado */
        registrosImportacionExcel: [],
        filaEncabezadoImportacionExcel: null,
        personasNoImportadasAsistenciasObras: [],
    },
    methods: {
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        ListarAsistenciaObras() {
            if ($.fn.dataTable.isDataTable("#tabla_asistencia_obras")) {
                let table = $("#tabla_asistencia_obras").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarAsistenciaObras", null, [
                //url, parametros(id), respuesta
                (respuesta) => {
                    this.asistencia_obrasold = respuesta.asistencia_obras || [];
                    this.AplicarFiltroDiaActual();
                    this.IniciarTabla("tabla_asistencia_obras");
                },
            ]);
        },
        ObtenerFechaActualYMD() {
            const fechaActual = new Date();
            const anio = fechaActual.getFullYear();
            const mes = String(fechaActual.getMonth() + 1).padStart(2, "0");
            const dia = String(fechaActual.getDate()).padStart(2, "0");
            return `${anio}-${mes}-${dia}`;
        },
        ObtenerFechaActualParaFiltro() {
            const meses = [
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
            const fechaActual = new Date();
            const dia = String(fechaActual.getDate()).padStart(2, "0");
            const mes = meses[fechaActual.getMonth()];
            const anio = fechaActual.getFullYear();
            return `${dia} ${mes}, ${anio}`;
        },
        AplicarFiltroDiaActual() {
            const hoy = this.ObtenerFechaActualYMD();
            this.registroFiltro.fechas = this.ObtenerFechaActualParaFiltro();
            this.fechaFiltroMostrada = this.FormatearFechaFiltroMostrada(
                this.registroFiltro.fechas
            );
            this.registroFiltro.fechaInicio = hoy;
            this.registroFiltro.fechaFin = hoy;
            this.asistencia_obras = this.asistencia_obrasold.filter(
                (item) => item.fecha_ingreso === hoy
            );
        },
        FormatearFechaFiltroMostrada(textoFecha) {
            if (!textoFecha || !String(textoFecha).trim()) {
                return "TODAS";
            }
            return String(textoFecha).replace(/\s+to\s+/gi, " a ").trim();
        },
        FormatoFecha(fecha) {
            if (fecha == null || fecha == undefined || fecha == "") {
                return "";
            }
            // Verificar si la fecha contiene hora
            let tieneHora = fecha.includes(":");
            // Meses en formato abreviado
            let meses = [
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
            if (tieneHora) {
                // Si tiene hora, formatear como "26 Nov 2024 4:00 PM"
                let partesFechaHora = fecha.split(" "); // Dividir en [fecha, hora]
                let partesFecha = partesFechaHora[0].split("-"); // Dividir la fecha en partes [año, mes, día]
                let hora = partesFechaHora[1]; // Obtener la hora
                let dia = partesFecha[2]; // Día
                let mes = meses[parseInt(partesFecha[1]) - 1]; // Mes
                let año = partesFecha[0]; // Año
                // Convertir hora en formato de 12 horas (AM/PM)
                let horaParts = hora.split(":");
                let horaInt = parseInt(horaParts[0]);
                let minutos = horaParts[1];
                let segundos = horaParts[2]; // Obtener los segundos
                let suffix = "AM";
                if (horaInt >= 12) {
                    suffix = "PM";
                    if (horaInt > 12) {
                        horaInt -= 12;
                    }
                } else if (horaInt == 0) {
                    horaInt = 12; // Medianoche
                }
                let horaFormateada =
                    horaInt + ":" + minutos + ":" + segundos + " " + suffix;
                return dia + " " + mes + " " + año + " " + horaFormateada;
            } else {
                // Si no tiene hora, solo formatear como "26 Nov 2024"
                let partesFecha = fecha.split("-"); // Dividir la fecha en partes [año, mes, día]
                let dia = partesFecha[2]; // Día
                let mes = meses[parseInt(partesFecha[1]) - 1]; // Mes
                let año = partesFecha[0]; // Año
                return dia + " " + mes + " " + año;
            }
        },
        FormatearNumeroConDecimales(numero) {
            if (!numero) return "";
            // Convertimos el número a un string y verificamos si tiene decimales
            let partes = numero.toString().split(".");

            // Formateamos la parte entera con separadores de miles
            partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");

            // Si tiene decimales, los convertimos en coma
            if (partes[1]) {
                partes[1] = partes[1].substring(0, 2); // Limitar a dos decimales
                return partes.join(","); // Unir con coma como separador decimal
            }

            return partes[0]; // Si no tiene decimales, solo devolvemos la parte entera
        },
        MostrarFiltros() {
            this.mostrarFiltro = !this.mostrarFiltro;
        },
        AbrirModalImportarExcelAsistenciasObras() {
            const input = document.getElementById("file_asistencias_obras_excel");
            if (input) {
                input.value = "";
            }
            const el = document.getElementById("modal_importar_excel_asistencias_obras");
            if (typeof bootstrap !== "undefined" && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            } else if (window.jQuery && $(el).modal) {
                $(el).modal("show");
            }
        },
        cerrarModalImportarExcelAsistenciasObras() {
            const el = document.getElementById("modal_importar_excel_asistencias_obras");
            if (!el) {
                return;
            }
            if (typeof bootstrap !== "undefined" && bootstrap.Modal) {
                const inst = bootstrap.Modal.getInstance(el);
                if (inst) {
                    inst.hide();
                }
            } else if (window.jQuery && $(el).modal) {
                $(el).modal("hide");
            }
        },
        abrirModalPersonasNoEncontradasAsistenciasObras() {
            const el = document.getElementById(
                "modal_personas_no_encontradas_asistencias_obras"
            );
            if (!el) {
                return;
            }
            if (typeof bootstrap !== "undefined" && bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            } else if (window.jQuery && $(el).modal) {
                $(el).modal("show");
            }
        },
        showLoadingImportacion(title) {
            Swal.fire({
                title: title,
                text: "Por favor, espere...",
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });
        },
        hideLoadingImportacion() {
            Swal.close();
        },
        ImportarExcelAsistenciasObras() {
            const inputFile = document.getElementById("file_asistencias_obras_excel");
            if (!inputFile || !inputFile.files.length) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Debe seleccionar un archivo antes de subir.",
                });
                return;
            }
            this.encabezadosImportacionExcel = {};
            this.registrosImportacionExcel = [];
            this.filaEncabezadoImportacionExcel = null;
            this.personasNoImportadasAsistenciasObras = [];
            this.showLoadingImportacion("Importando");
            vue_global.ajax_archivo_peticion(
                "ImportarExcelAsistenciaObras",
                "file_asistencias_obras_excel",
                null,
                [
                    (respuesta) => {
                        this.hideLoadingImportacion();
                        const r =
                            typeof respuesta === "string"
                                ? JSON.parse(respuesta)
                                : respuesta;
                        const personasNoEncontradas = Array.isArray(r.personales)
                            ? r.personales
                            : [];
                        this.personasNoImportadasAsistenciasObras =
                            personasNoEncontradas;
                        Swal.fire({
                            icon: r.Tipo === "success" ? "success" : r.Tipo === "warning" ? "warning" : "error",
                            title: r.Titulo,
                            text:
                                r.Tipo === "success" && Array.isArray(r.registros)
                                    ? `${r.Respuesta} (${r.registros.length} registro(s)).`
                                    : r.Respuesta,
                            timer: r.Tipo === "success" ? 2000 : undefined,
                        });
                        if (r.Tipo === "success") {
                            this.encabezadosImportacionExcel = r.encabezados || {};
                            this.registrosImportacionExcel = r.registros || [];
                            this.filaEncabezadoImportacionExcel =
                                r.fila_encabezado != null ? r.fila_encabezado : null;
                            this.cerrarModalImportarExcelAsistenciasObras();
                            this.ListarAsistenciaObras();
                        }
                        if (personasNoEncontradas.length > 0) {
                            this.$nextTick(() => {
                                this.abrirModalPersonasNoEncontradasAsistenciasObras();
                            });
                        }
                    },
                ]
            );
        },
        ListarPersonal() {
            vue_global.ajax_peticion("ListarPersonal", null, [
                (respuesta) => {
                    this.personal = respuesta.personal;
                    this.novedadesPersonal = respuesta.novedades_personal || [];
                },
            ]);
        },
        ListarObras() {
            vue_global.ajax_peticion("ListarObrasEstadoRadicado", null, [
                (respuesta) => {
                    this.obras = respuesta.obras;
                },
            ]);
        },
        LimpiarFiltros() {
            this.registroFiltro = {
                fechas: "",
                fechaInicio: "",
                fechaFin: "",
            };
            this.asistencia_obras = this.asistencia_obrasold;
            this.mostrarFiltro = false;
            $("#sel_nombre").val(0).trigger("change");
            $("#sel_obras").val(0).trigger("change");
            $("#sel_tipo").val(2).trigger("change");
        },
        LimpiarRangoFechas() {
            this.registroFiltro = {
                fechas: "",
                fechaInicio: "",
                fechaFin: "",
            };
        },
        LimpiarHoraIngreso() {
            this.registroFiltro.horaIngreso = "";
        },
        LimpiarHoraSalida() {
            this.registroFiltro.horaSalida = "";
        },
        LimpiarHoras() {
            this.registroFiltro.horaIngreso = "";
            this.registroFiltro.horaSalida = "";
        },
        // BodegaSeleccionada(id_bodega) {
        //     // Obtener los lotes asociados a la bodega seleccionada
        //     // const lotesAsociados = this.ObtenerLotesPorBodega(id_bodega).map(lote => lote.id);
        //     this.lotes.filter(lote => ids_bodegas.includes(lote.id_bodega)).map(lote => lote.id);
        //     // Seleccionar automáticamente los lotes en el multiselect
        //     $("#sel_lote").val(lotesAsociados).trigger('change');
        // },
        // ObtenerLotesPorBodega(id_bodega) {
        //     return this.lotes.filter(lote => lote.id_bodega == id_bodega);
        // },
        // ObtenerBodegaPorLote(id_lote) {
        //     // Busca el lote con el id_lote proporcionado
        //     let lote = this.lotes.find(lote => lote.id == id_lote);
        //     // Si el lote existe, retorna el id_bodega asociado
        //     return lote ? lote.id_bodega : null;
        // },
        // ObtenerArticulosPorCategorias(ids_categorias) {
        //     if (!ids_categorias || ids_categorias.length === 0) {
        //         return this.articulos; // Si no hay categorías seleccionadas, devolver todos los artículos
        //     }
        //     return this.articulos.filter(articulo => ids_categorias.includes(articulo.id_categoria));
        // },
        // ObtenerCategoriaPorArticulo(id_articulo) {
        //     const articulo = this.articulos.find(articulo => articulo.id == id_articulo);
        //     return articulo ? articulo.id_categoria : null;
        // },
        ConvertirFechaFiltro(fechaRango) {
            if (!fechaRango || !String(fechaRango).trim()) {
                return { fechaInicio: "", fechaFin: "" };
            }
            const raw = String(fechaRango).trim();
            let fechas;
            if (raw.includes(" to ")) {
                fechas = raw.split(" to ").map((s) => s.trim());
            } else if (raw.includes(" a ")) {
                fechas = raw.split(" a ").map((s) => s.trim());
            } else {
                fechas = [raw];
            }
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
        Filtrar() {
            if (this.registroFiltro.fechas) {
                let rangoFechas = this.ConvertirFechaFiltro(
                    this.registroFiltro.fechas
                );
                this.registroFiltro.fechaInicio = rangoFechas.fechaInicio;
                this.registroFiltro.fechaFin =
                    rangoFechas.fechaFin || rangoFechas.fechaInicio;
            } else {
                this.registroFiltro.fechaInicio = "";
                this.registroFiltro.fechaFin = "";
            }
            this.fechaFiltroMostrada = this.FormatearFechaFiltroMostrada(
                this.registroFiltro.fechas
            );
            // Obtener valores seleccionados del filtro
            let idPersonas = $("#sel_nombre").val();
            let idObras = $("#sel_obras").val();
            let idTipo = $("#sel_tipo").val();
            // Inicializar array para almacenar las condiciones del filtro
            let condiciones = [];
            // Filtrar por rango en la fecha de fecha_ajuste_inventario
            if (this.registroFiltro.fechaInicio) {
                condiciones.push((item) => {
                    let fechaItem = item.fecha_ingreso; // Cambio a fecha_ajuste_inventario
                    let fechaInicio = this.registroFiltro.fechaInicio;
                    let fechaFin = this.registroFiltro.fechaFin;
                    return fechaItem >= fechaInicio && fechaItem <= fechaFin;
                });
            }
            //HORAS
            const obtenerHoraMinutos = (horaCompleta) => {
                if (!horaCompleta) return ""; // Si la hora es null o vacía, devolvemos una cadena vacía
                return horaCompleta.slice(0, 5); // Extrae solo "HH:mm"
            };
            // Caso 1: Filtrar por hora de ingreso si solo se tiene hora de ingreso
            if (
                this.registroFiltro.horaIngreso &&
                !this.registroFiltro.horaSalida
            ) {
                condiciones.push((item) => {
                    let horaItemIngreso = obtenerHoraMinutos(item.hora_ingreso); // "HH:mm"
                    let horaIngreso = obtenerHoraMinutos(
                        this.registroFiltro.horaIngreso
                    ); // "HH:mm"
                    return horaItemIngreso === horaIngreso; // Filtrar por la hora exacta de ingreso
                });
            }

            // Caso 2: Filtrar por hora de salida si solo se tiene hora de salida
            if (
                !this.registroFiltro.horaIngreso &&
                this.registroFiltro.horaSalida
            ) {
                condiciones.push((item) => {
                    let horaItemSalida = obtenerHoraMinutos(item.hora_salida); // "HH:mm"
                    let horaSalida = obtenerHoraMinutos(
                        this.registroFiltro.horaSalida
                    ); // "HH:mm"
                    return horaItemSalida === horaSalida; // Filtrar por la hora exacta de salida
                });
            }

            // Caso 3: Filtrar por rango de horas si ambos campos están llenos (hora de ingreso y salida)
            if (
                this.registroFiltro.horaIngreso &&
                this.registroFiltro.horaSalida
            ) {
                condiciones.push((item) => {
                    let horaIngresoItem = obtenerHoraMinutos(item.hora_ingreso); // "HH:mm"
                    let horaSalidaItem = obtenerHoraMinutos(item.hora_salida); // "HH:mm"
                    let horaInicio = obtenerHoraMinutos(
                        this.registroFiltro.horaIngreso
                    ); // "HH:mm"
                    let horaFin = obtenerHoraMinutos(
                        this.registroFiltro.horaSalida
                    ); // "HH:mm"

                    // Verificar si la hora de ingreso del registro está dentro del rango
                    let ingresoDentroRango =
                        horaIngresoItem >= horaInicio &&
                        horaIngresoItem <= horaFin;

                    // Verificar si la hora de salida del registro está dentro del rango
                    let salidaDentroRango =
                        horaSalidaItem >= horaInicio &&
                        horaSalidaItem <= horaFin;

                    // Si la hora de salida está vacía, solo verificamos la hora de ingreso
                    if (horaSalidaItem === "") {
                        return ingresoDentroRango;
                    }

                    // Si ambos campos (hora de ingreso y salida) están llenos, verificamos el rango
                    return ingresoDentroRango || salidaDentroRango;
                });
            }

            // Filtrar por idPersonas, idObras o idTipo, si están definidos
            if (
                (idPersonas && idPersonas.length > 0 && idPersonas[0] != 0) ||
                (idObras && idObras.length > 0 && idObras[0] != 0) ||
                (idTipo && idTipo != 2)
            ) {
                if (idPersonas && idPersonas.length > 0 && idPersonas[0] != 0) {
                    condiciones.push((item) =>
                        idPersonas.some(
                            (idPersona) =>
                                parseInt(idPersona) ==
                                parseInt(item.id_personal)
                        )
                    );
                }
                if (idObras && idObras.length > 0 && idObras[0] != 0) {
                    condiciones.push((item) =>
                        idObras.some(
                            (idObra) =>
                                parseInt(idObra) == parseInt(item.id_obra)
                        )
                    );
                }
                if (idTipo && idTipo != 2) {
                    condiciones.push(
                        (item) =>
                            parseInt(item.tipo_persona) == parseInt(idTipo)
                    );
                }
            }
            // Verificar si hay condiciones y aplicar filtro
            if (condiciones.length > 0) {
                this.asistencia_obras = this.asistencia_obrasold.filter(
                    (item) => condiciones.every((condicion) => condicion(item))
                );
            } else {
                // Si no hay condiciones, mostrar todos los datos
                this.asistencia_obras = [...this.asistencia_obrasold];
            }
            // Reiniciar la tabla si ya existe
            this.IniciarTabla("tabla_asistencia_obras");
        },
        ObtenerDatosAsistenciasObras() {
            if (!this.asistencia_obras || this.asistencia_obras.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No hay datos disponibles para exportar.",
                    timer: 1500,
                });
                return;
            }

            // 1️⃣ Definir el nuevo orden de encabezados
            const encabezados = [
                "Tipo Persona",
                "Identificación",
                "Nombre",
                "Obra",
                "Tipo",
                "Novedad Ausentismo",
                "Observaciones",
                "Municipio",
                "Fecha Ingreso",
                "Fecha Salida",
                "Hora Ingreso",
                "Hora Salida",
            ];

            // 2️⃣ Personalizar los datos según el nuevo orden y lógica
            const datosPersonalizados = this.asistencia_obras.map((item) => ({
                "Tipo Persona":
                    (item.tipo_persona == 0
                        ? "Empleado"
                        : item.tipo_persona == 1
                        ? "Contratista"
                        : "Temporal").toUpperCase(),
                // Convertir identificación a número si es posible, de lo contrario 0
                "Identificación": Number(item.identificacion) || 0,
                "Nombre": (item.nombre_personal || "").toUpperCase(),
                "Obra": (item.nombre_obra || "").toUpperCase(),
                "Tipo": (item.tipo == 2 ? "Ausentismo" : "Ingreso").toUpperCase(),
                "Novedad Ausentismo": (item.novedad || "").toUpperCase(),
                "Observaciones": (item.observaciones || "").toUpperCase(),
                "Municipio": ((item.municipio || "") + "-" + (item.departamento || "")).toUpperCase(),
                "Fecha Ingreso": item.fecha_ingreso,
                "Fecha Salida":
                    item.fecha_salida == "0000-00-00" ? "" : item.fecha_salida,
                "Hora Ingreso": item.hora_ingreso,
                "Hora Salida":
                    item.hora_salida == "00:00:00" ? "" : item.hora_salida,
            }));

            // 3️⃣ Crear y configurar el libro Excel
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet("Asistencia");

            // 4️⃣ Agregar encabezados
            worksheet.addRow(encabezados);

            // 5️⃣ Agregar los datos personalizados
            datosPersonalizados.forEach((item) => {
                worksheet.addRow([
                    item["Tipo Persona"],
                    item["Identificación"], // Esto será un número en Excel
                    item["Nombre"],
                    item["Obra"],
                    item["Tipo"],
                    item["Novedad Ausentismo"],
                    item["Observaciones"],
                    item["Municipio"],
                    item["Fecha Ingreso"],
                    item["Fecha Salida"],
                    item["Hora Ingreso"],
                    item["Hora Salida"],
                ]);
            });

            // 6️⃣ Aplicar estilos solo a las celdas del encabezado
            const colorFondoEncabezado = "405189";
            const encabezadoRow = worksheet.getRow(1);
            for (let i = 1; i <= encabezados.length; i++) {
                const cell = encabezadoRow.getCell(i);
                cell.font = { bold: true, color: { argb: "FFFFFF" } };
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb: colorFondoEncabezado },
                };
                cell.alignment = {
                    horizontal: "center",
                    vertical: "middle",
                };
            }

            // 7️⃣ Ajustar ancho de columnas automáticamente
            worksheet.columns.forEach((column) => {
                let maxLength = 0;
                column.eachCell({ includeEmpty: true }, (cell) => {
                    if (cell.value !== null && cell.value !== undefined) {
                        maxLength = Math.max(
                            maxLength,
                            cell.value.toString().length
                        );
                    }
                });
                column.width = maxLength + 1;
            });

            // 8️⃣ Centrar contenido de las filas de datos, excepto ciertas columnas
            // Columnas que NO se deben centrar: Obra (6), Municipio (7), Nombre (9), Tipo Persona (10), Novedad Ausentismo (11), Observaciones Ausentismo (12)
            // Además, alinear la columna Identificación (8) a la derecha
            const noCentrarCols = [1, 2, 3, 4, 5, 6, 7, 8];
            worksheet.eachRow({ includeEmpty: true }, (row, rowIndex) => {
                if (rowIndex > 1) {
                    row.eachCell((cell, colNumber) => {
                        if (colNumber == 2) {
                            // Identificación: alineación derecha
                            cell.alignment = {
                                horizontal: "right",
                                vertical: "middle",
                            };
                            // Asegurar formato numérico en Excel para identificación
                            cell.numFmt = '0';
                        } else if (!noCentrarCols.includes(colNumber)) {
                            // Centrados
                            cell.alignment = {
                                horizontal: "center",
                                vertical: "middle",
                            };
                        }
                        // Las columnas listadas en noCentrarCols (salvo 8) mantienen alineación por defecto
                    });
                }
            });

            // 9️⃣ Descargar archivo Excel
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = "Asistencia_Obras.xlsx";
                link.click();
            });
        },
        ObtenerDatosAsistenciasObrasAgrupadas() {
            const ID_MUNICIPIO_GIRON = 374;
            const ID_MUNICIPIO_BOGOTA = 107;
            const COLS_FIJAS = 7;
            const SUBS_POR_DIA = [
                "Fecha",
                "Obra",
                "Tipo",
                "Novedad Ausentismo",
                "Hora Ingreso",
            ];

            const encabezadosFijos = [
                "Nombre",
                "Identificación",
                "Cargo",
                "Fecha Ingreso",
                "Tipo Persona",
                "Empresa",
                "Ciudad",
            ];

            const convertirTipoPersona = (tipoPersona) => {
                if (Number(tipoPersona) === 0) return "EMPLEADO";
                if (Number(tipoPersona) === 1) return "CONTRATISTA";
                return "TEMPORAL";
            };

            const limpiarFecha = (fecha) => {
                if (!fecha || fecha === "0000-00-00") return "";
                const s = fecha.toString().split(" ")[0];
                return s;
            };

            const limpiarHora = (hora) => {
                if (!hora || hora === "00:00:00") return "";
                return hora;
            };

            const valorUpper = (valor) => (valor || "").toString().toUpperCase();
            const normalizarCedula = (valor) => {
                const soloDigitos = (valor || "").toString().replace(/\D/g, "");
                return soloDigitos ? Number(soloDigitos) : "";
            };

            const construirCiudadPersona = (ciudadDepartamento) => {
                const m = valorUpper(ciudadDepartamento).trim();
                return m || "";
            };

            const diasEntreYmd = (inicioYmd, finYmd) => {
                if (!inicioYmd) return [];
                const fin = finYmd || inicioYmd;
                const [ya, ma, da] = inicioYmd.split("-").map(Number);
                const [yb, mb, db] = fin.split("-").map(Number);
                if (
                    [ya, ma, da, yb, mb, db].some(
                        (n) => Number.isNaN(n) || n === undefined
                    )
                ) {
                    return [];
                }
                const out = [];
                const cur = new Date(ya, ma - 1, da);
                const end = new Date(yb, mb - 1, db);
                if (cur > end) return [];
                while (cur <= end) {
                    const y = cur.getFullYear();
                    const m = String(cur.getMonth() + 1).padStart(2, "0");
                    const d = String(cur.getDate()).padStart(2, "0");
                    out.push(`${y}-${m}-${d}`);
                    cur.setDate(cur.getDate() + 1);
                }
                return out;
            };

            const parseYmd = (fechaStr) => {
                if (!fechaStr) return null;
                const partes = fechaStr.split("-").map(Number);
                if (partes.length !== 3 || partes.some((n) => Number.isNaN(n)))
                    return null;
                return { y: partes[0], m: partes[1], d: partes[2] };
            };

            const fechaLocalAYmd = (d) => {
                const y = d.getFullYear();
                const m = String(d.getMonth() + 1).padStart(2, "0");
                const day = String(d.getDate()).padStart(2, "0");
                return `${y}-${m}-${day}`;
            };

            const compararYmd = (a, b) => {
                if (a.y !== b.y) return a.y - b.y;
                if (a.m !== b.m) return a.m - b.m;
                return a.d - b.d;
            };

            const esRetiradoEnMesMismaRegla = (fechaReporte, fechaRetiro) => {
                const D = parseYmd(fechaReporte);
                const R = parseYmd(limpiarFecha(fechaRetiro));
                if (!D || !R) return false;
                if (D.y !== R.y || D.m !== R.m) return false;
                return compararYmd(D, R) > 0;
            };

            const obtenerNombreHoja = (persona, tipoPersonaRespaldo) => {
                const tipo =
                    persona && persona.tipo !== undefined && persona.tipo !== null
                        ? Number(persona.tipo)
                        : Number(tipoPersonaRespaldo);
                if (tipo === 2) return "Temporales";
                if (tipo === 1) return "Contratistas";
                if (tipo === 0) {
                    const idM = Number(persona.id_municipio);
                    if (idM === ID_MUNICIPIO_GIRON) return "Girón";
                    if (idM === ID_MUNICIPIO_BOGOTA) return "Bogotá";
                }
                return "Otras ciudades";
            };

            const resolverTipoColumna = ({
                fechaReporte,
                esFilaSinReporte,
                tipoAsistencia,
                persona,
            }) => {
                const fechaRet = persona.fecha_retiro;
                if (
                    fechaReporte &&
                    esRetiradoEnMesMismaRegla(fechaReporte, fechaRet)
                ) {
                    return { texto: "RETIRADO", tipoCellStyle: "retirado" };
                }
                if (!esFilaSinReporte && Number(tipoAsistencia) === 2) {
                    return { texto: "AUSENTISMO", tipoCellStyle: "ausentismo" };
                }
                if (esFilaSinReporte) {
                    return {
                        texto: "SIN REPORTE",
                        tipoCellStyle: "sin_reporte",
                    };
                }
                return { texto: "INGRESO", tipoCellStyle: "normal" };
            };

            const personalPorId = {};
            (this.personal || []).forEach((persona) => {
                personalPorId[persona.id] = persona;
            });

            let fechasRango = [];
            const elRango = document.getElementById("rango_fechas");
            const fpRango = elRango && elRango._flatpickr;
            if (fpRango && fpRango.selectedDates && fpRango.selectedDates.length > 0) {
                const d0 = fpRango.selectedDates[0];
                const d1 =
                    fpRango.selectedDates[fpRango.selectedDates.length - 1];
                const iniF = fechaLocalAYmd(d0);
                const finF =
                    fpRango.selectedDates.length > 1 ? fechaLocalAYmd(d1) : iniF;
                fechasRango = diasEntreYmd(iniF, finF);
            }
            if (fechasRango.length === 0 && this.registroFiltro.fechas) {
                const rangoParse = this.ConvertirFechaFiltro(
                    this.registroFiltro.fechas
                );
                const iniF = rangoParse.fechaInicio;
                const finF = rangoParse.fechaFin || rangoParse.fechaInicio;
                if (iniF) {
                    fechasRango = diasEntreYmd(iniF, finF);
                }
            }
            if (fechasRango.length === 0) {
                const iniF = this.registroFiltro.fechaInicio;
                const finF =
                    this.registroFiltro.fechaFin ||
                    this.registroFiltro.fechaInicio;
                if (iniF) {
                    fechasRango = diasEntreYmd(iniF, finF);
                }
            }
            if (fechasRango.length === 0) {
                fechasRango = [
                    ...new Set(
                        (this.asistencia_obras || [])
                            .map((item) => limpiarFecha(item.fecha_ingreso))
                            .filter((fecha) => !!fecha)
                    ),
                ].sort();
            }

            if (fechasRango.length === 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No hay fechas para exportar. Defina un rango de fechas o datos de asistencia.",
                    timer: 2000,
                });
                return;
            }

            const fechasRangoSet = new Set(fechasRango);

            const convertirHoraASegundos = (hora) => {
                if (!hora || hora === "00:00:00") return -1;
                const partes = hora.split(":").map(Number);
                if (partes.length !== 3 || partes.some((n) => Number.isNaN(n)))
                    return -1;
                return partes[0] * 3600 + partes[1] * 60 + partes[2];
            };

            const mejorAsistenciaPorPersonaFecha = {};
            (this.asistencia_obras || []).forEach((item) => {
                const fechaDia = limpiarFecha(item.fecha_ingreso);
                if (!fechaDia || !fechasRangoSet.has(fechaDia)) return;
                const idP = item.id_personal;
                const llave = `${idP}__${fechaDia}`;
                const actual = mejorAsistenciaPorPersonaFecha[llave];
                if (!actual) {
                    mejorAsistenciaPorPersonaFecha[llave] = item;
                    return;
                }
                const hA = convertirHoraASegundos(actual.hora_ingreso);
                const hN = convertirHoraASegundos(item.hora_ingreso);
                if (hN > hA) {
                    mejorAsistenciaPorPersonaFecha[llave] = item;
                } else if (hN === hA) {
                    const idN = Number(item.id) || 0;
                    const idA = Number(actual.id) || 0;
                    if (idN > idA) {
                        mejorAsistenciaPorPersonaFecha[llave] = item;
                    }
                }
            });

            const hojas = {
                Girón: [],
                Bogotá: [],
                "Otras ciudades": [],
                Temporales: [],
                Contratistas: [],
            };

            const idsPorHoja = {
                Girón: new Set(),
                Bogotá: new Set(),
                "Otras ciudades": new Set(),
                Temporales: new Set(),
                Contratistas: new Set(),
            };

            (this.asistencia_obras || []).forEach((item) => {
                const persona = personalPorId[item.id_personal] || {};
                const hoja = obtenerNombreHoja(persona, item.tipo_persona);
                if (idsPorHoja[hoja]) idsPorHoja[hoja].add(item.id_personal);
            });

            (this.personal || [])
                .filter((p) => Number(p.estado) === 1)
                .forEach((p) => {
                    const hoja = obtenerNombreHoja(p, p.tipo);
                    if (idsPorHoja[hoja]) idsPorHoja[hoja].add(p.id);
                });

            const novedadesPorIdPersonal = {};
            (this.novedadesPersonal || []).forEach((nv) => {
                const pid = nv.id_personal;
                if (novedadesPorIdPersonal[pid] === undefined) {
                    novedadesPorIdPersonal[pid] = [];
                }
                novedadesPorIdPersonal[pid].push(nv);
            });

            const novedadActivaEnFecha = (idPersonal, fechaYmd) => {
                const list = novedadesPorIdPersonal[idPersonal];
                if (!list || !list.length) return null;
                const hits = list.filter((nv) => {
                    const ini = limpiarFecha(nv.fecha_inicio);
                    const fin = limpiarFecha(nv.fecha_fin);
                    return ini && fin && fechaYmd >= ini && fechaYmd <= fin;
                });
                if (!hits.length) return null;
                hits.sort((a, b) => {
                    const ai = limpiarFecha(a.fecha_inicio);
                    const bi = limpiarFecha(b.fecha_inicio);
                    const c = bi.localeCompare(ai);
                    if (c !== 0) return c;
                    return (Number(b.id) || 0) - (Number(a.id) || 0);
                });
                return hits[0];
            };

            const resolverEstiloNovedad = (tipoNovedad) => {
                const tipo = valorUpper(tipoNovedad || "");
                if (tipo.includes("RETIRADO")) return "retirado";
                if (tipo.includes("VACACION")) return "novedad";
                if (tipo.includes("INCAPACIDAD")) return "novedad";
                return "novedad";
            };

            const construirDiasParaPersona = (idPersonal, persona) => {
                return fechasRango.map((fecha) => {
                    if (
                        fecha &&
                        esRetiradoEnMesMismaRegla(fecha, persona.fecha_retiro)
                    ) {
                        return {
                            fecha,
                            tipo: "RETIRADO",
                            tipoCellStyle: "retirado",
                            novedad: "",
                            hora_ingreso: "",
                            obra: "",
                        };
                    }

                    const nv = novedadActivaEnFecha(idPersonal, fecha);
                    if (nv) {
                        return {
                            fecha,
                            tipo: valorUpper(nv.tipo || ""),
                            tipoCellStyle: resolverEstiloNovedad(nv.tipo),
                            novedad: valorUpper(nv.observaciones || ""),
                            hora_ingreso: "",
                            obra: "",
                        };
                    }

                    const llave = `${idPersonal}__${fecha}`;
                    const item = mejorAsistenciaPorPersonaFecha[llave];
                    if (!item) {
                        const r = resolverTipoColumna({
                            fechaReporte: fecha,
                            esFilaSinReporte: true,
                            tipoAsistencia: null,
                            persona,
                        });
                        return {
                            fecha,
                            tipo: r.texto,
                            tipoCellStyle: r.tipoCellStyle,
                            novedad: "",
                            hora_ingreso: "",
                            obra: "",
                        };
                    }
                    const r = resolverTipoColumna({
                        fechaReporte: fecha,
                        esFilaSinReporte: false,
                        tipoAsistencia: item.tipo,
                        persona,
                    });
                    return {
                        fecha,
                        tipo: r.texto,
                        tipoCellStyle: r.tipoCellStyle,
                        novedad: valorUpper(item.novedad),
                        hora_ingreso: limpiarHora(item.hora_ingreso),
                        obra: valorUpper(item.nombre_obra),
                    };
                });
            };

            const ordenHojas = [
                "Girón",
                "Bogotá",
                "Otras ciudades",
                "Temporales",
                "Contratistas",
            ];

            ordenHojas.forEach((nombreHoja) => {
                const ids = [...(idsPorHoja[nombreHoja] || [])];
                ids.sort((a, b) => {
                    const pa = personalPorId[a] || {};
                    const pb = personalPorId[b] || {};
                    const na = valorUpper(pa.nombre || "");
                    const nb = valorUpper(pb.nombre || "");
                    return na.localeCompare(nb);
                });
                ids.forEach((idPersonal) => {
                    const persona = personalPorId[idPersonal] || {};
                    const itemRef =
                        mejorAsistenciaPorPersonaFecha[
                            `${idPersonal}__${fechasRango[0]}`
                        ] ||
                        Object.values(mejorAsistenciaPorPersonaFecha).find(
                            (it) => it.id_personal == idPersonal
                        );
                    const nombre = valorUpper(
                        persona.nombre || (itemRef && itemRef.nombre_personal) || ""
                    );
                    hojas[nombreHoja].push({
                        nombre,
                        identificacion: normalizarCedula(
                            persona.identificacion ||
                                (itemRef && itemRef.identificacion)
                        ),
                        cargo: valorUpper(persona.nombre_cargo || ""),
                        fecha_ingreso_trabajo: limpiarFecha(persona.fecha_ingreso),
                        tipo_persona: convertirTipoPersona(
                            persona.tipo !== undefined && persona.tipo !== null
                                ? persona.tipo
                                : itemRef
                                ? itemRef.tipo_persona
                                : 0
                        ),
                        empresa: valorUpper(persona.nombre_empresa || ""),
                        ciudad: construirCiudadPersona(
                            persona.ciudad_departamento
                        ),
                        dias: construirDiasParaPersona(idPersonal, persona),
                    });
                });
            });

            const workbook = new ExcelJS.Workbook();
            const colorEncabezado = "405189";
            const colorRojoSuaveRetirado = "F55A3A";
            const colorNaranjaSuaveAusentismo = "FFD580";
            const colorVerdeNovedad = "4CAF50";
            const bordeCelda = {
                top: { style: "thin", color: { argb: "000000" } },
                left: { style: "thin", color: { argb: "000000" } },
                bottom: { style: "thin", color: { argb: "000000" } },
                right: { style: "thin", color: { argb: "000000" } },
            };

            const totalCols = COLS_FIJAS + fechasRango.length * SUBS_POR_DIA.length;

            const aplicarFormatoHoja = (worksheet) => {
                worksheet.columns = Array.from({ length: totalCols }, () => ({
                    width: 14,
                }));
                worksheet.getRow(1).height = 42;
                const rowHeader = worksheet.getRow(1);

                for (let c = 1; c <= COLS_FIJAS; c++) {
                    const cell = rowHeader.getCell(c);
                    cell.value = encabezadosFijos[c - 1];
                    cell.font = { bold: true, color: { argb: "FFFFFF" } };
                    cell.fill = {
                        type: "pattern",
                        pattern: "solid",
                        fgColor: { argb: colorEncabezado },
                    };
                    cell.alignment = { horizontal: "center", vertical: "middle" };
                    cell.border = bordeCelda;
                }

                fechasRango.forEach((_fechaDia, idxDia) => {
                    const startCol =
                        COLS_FIJAS + idxDia * SUBS_POR_DIA.length + 1;
                    for (let s = 0; s < SUBS_POR_DIA.length; s++) {
                        const col = startCol + s;
                        const cell = rowHeader.getCell(col);
                        cell.value = SUBS_POR_DIA[s];
                        cell.font = { bold: true, color: { argb: "FFFFFF" } };
                        cell.fill = {
                            type: "pattern",
                            pattern: "solid",
                            fgColor: { argb: colorEncabezado },
                        };
                        cell.alignment = {
                            horizontal: "center",
                            vertical: "middle",
                        };
                        cell.border = bordeCelda;
                    }
                });

                worksheet.views = [{ state: "frozen", ySplit: 1 }];
            };

            const aplicarRellenoCelda = (cell, argb) => {
                cell.fill = {
                    type: "pattern",
                    pattern: "solid",
                    fgColor: { argb },
                };
            };

            const colTipoParaDia = (indiceDia) =>
                COLS_FIJAS + indiceDia * SUBS_POR_DIA.length + 3;

            const alturaFilaDatos = 22;

            const cargarDatosHoja = (worksheet, registros) => {
                let filaActual = 2;
                registros
                    .sort((a, b) => a.nombre.localeCompare(b.nombre))
                    .forEach((r) => {
                        const flat = r.dias.flatMap((d) => [
                            d.fecha,
                            d.obra,
                            d.tipo,
                            d.novedad,
                            d.hora_ingreso,
                        ]);
                        const row = worksheet.getRow(filaActual);
                        row.height = alturaFilaDatos;
                        row.values = [
                            r.nombre,
                            r.identificacion,
                            r.cargo,
                            r.fecha_ingreso_trabajo,
                            r.tipo_persona,
                            r.empresa,
                            r.ciudad,
                            ...flat,
                        ];

                        r.dias.forEach((d, idx) => {
                            const colTipo = colTipoParaDia(idx);
                            if (d.tipoCellStyle === "retirado") {
                                aplicarRellenoCelda(
                                    row.getCell(colTipo),
                                    colorRojoSuaveRetirado
                                );
                            } else if (d.tipoCellStyle === "ausentismo") {
                                aplicarRellenoCelda(
                                    row.getCell(colTipo),
                                    colorNaranjaSuaveAusentismo
                                );
                            } else if (d.tipoCellStyle === "sin_reporte") {
                                aplicarRellenoCelda(
                                    row.getCell(colTipo),
                                    colorNaranjaSuaveAusentismo
                                );
                            } else if (d.tipoCellStyle === "novedad") {
                                aplicarRellenoCelda(
                                    row.getCell(colTipo),
                                    colorVerdeNovedad
                                );
                            }
                        });

                        row.eachCell((cell, col) => {
                            if (col === 1) {
                                cell.alignment = {
                                    horizontal: "left",
                                    vertical: "middle",
                                };
                            } else if (col === 2) {
                                cell.alignment = {
                                    horizontal: "right",
                                    vertical: "middle",
                                };
                                cell.numFmt = "0";
                            } else {
                                cell.alignment = {
                                    horizontal: "center",
                                    vertical: "middle",
                                };
                            }
                            cell.border = bordeCelda;
                        });
                        filaActual += 1;
                    });

                worksheet.columns.forEach((column) => {
                    let maxLength = 10;
                    column.eachCell({ includeEmpty: false }, (cell) => {
                        maxLength = Math.max(
                            maxLength,
                            (cell.value || "").toString().length + 2
                        );
                    });
                    column.width = Math.min(maxLength, 50);
                });
            };

            ordenHojas.forEach((nombreHoja) => {
                const registros = hojas[nombreHoja] || [];
                if (registros.length === 0) return;
                const worksheet = workbook.addWorksheet(nombreHoja);
                aplicarFormatoHoja(worksheet);
                cargarDatosHoja(worksheet, registros);
            });

            if (workbook.worksheets.length === 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No hay filas para exportar en el rango seleccionado.",
                    timer: 2000,
                });
                return;
            }

            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], {
                    type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
                });
                const link = document.createElement("a");
                link.href = URL.createObjectURL(blob);
                link.download = "Asistencia_Obras.xlsx";
                link.click();
            });
        },
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.LimpiarFiltros();
        this.ListarAsistenciaObras();
        this.ListarPersonal();
        this.ListarObras();
        $(".selectAsistenciasObras").select2({
            dropdownParent: $("#filtros"),
        });
    },
});
