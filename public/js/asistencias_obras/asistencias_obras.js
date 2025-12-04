var vue_asistencia_obras = new Vue({
    el: "#app",
    data: {
        asistencia_obras: [],
        asistencia_obrasold: [],
        personal: [],
        obras: [],
        mostrarFiltro: false,
        registroFiltro: {
            fechas: "",
            fechaInicio: "",
            fechaFin: "",
            horaIngreso: "",
            horaSalida: "",
        },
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
                    this.asistencia_obras = respuesta.asistencia_obras;
                    this.asistencia_obrasold = respuesta.asistencia_obras;
                    this.IniciarTabla("tabla_asistencia_obras");
                },
            ]);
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
        ListarPersonal() {
            vue_global.ajax_peticion("ListarPersonal", null, [
                (respuesta) => {
                    this.personal = respuesta.personal;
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
                        : "Empleado Temporal").toUpperCase(),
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
