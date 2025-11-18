Vue.component("comp-mano-obra-liquidaciones", {
    data: function () {
        return {
            manoObraLiquidaciones: [],
            manoObraLiquidacionesOld: [],
            listaPrecios: [],
            listas_precios: [],
            registroManoObraLiquidacion: {
                valor: "",
            },
            bandera: true,
            listaSeleccionada: false,
            municipio: '',
            codigo_obra: '',
            nombre_obra: '',
            ajuste_porcentual: '',
            mostrar_filtro: false,
        };
    },
    methods: {
        Listar() {
            this.respuestasAdjuntos = [];
            var registro = {
                idContrato: this.idContrato,
            };
            this.bandera = true;
            this.manoObraLiquidaciones = [];
            vue_global.ajax_peticion("ListarManoObraLiquidaciones", registro, [
                (respuesta) => {
                        // this.listaPrecios = respuesta.listaPrecios;
                        // this.manoObraLiquidaciones = respuesta.manoObraLiquidaciones;
                        console.log('Mano Obra Listar', respuesta.manoObraLiquidaciones);
                        this.municipio = respuesta.contrato.nombre_municipio || 'Contrato sin ciudad asignada';
                        this.codigo_obra = respuesta.contrato.consecutivo || 'Sin Definir';
                        this.nombre_obra = respuesta.contrato.nombre_obra || 'Sin Definir';
                        this.manoObraLiquidaciones = respuesta.manoObraLiquidaciones.map(item => ({
                            ...item,
                            sap: item.sap || [],
                            id_lista_precio: item.id_lista_precio || 0,
                            id_item_sap: item.id_item_sap || 0,
                            visible: true,
                        }));
                        this.manoObraLiquidacionesOld = [...this.manoObraLiquidaciones];
                        this.$nextTick(() => {
                            this.manoObraLiquidaciones.forEach(item => {
                                $('#sel_lista_precio'+item.id).val(item.id_precios_instalaciones || 0).trigger('change.select2');
                                // $('#sel_item_sap'+item.id).val(item.id_precio_sap).trigger('change.select2');
                                $('#valor_'+item.id).val(this.FormatearNumeroMostrar(item.valor)).trigger('change');
                                if (item.id_precios_instalaciones) {
                                    let registro = { id_lista_precio: item.id_precios_instalaciones, id_mano_obra: item.id };
                                    this.CargarItemsSapPorLista(item, registro, true);
                                }
                                setTimeout(() => {
                                    $('#sel_item_sap' + item.id).prop('disabled', false);
                                }, 1000);
                            });
                            this.$nextTick(() => {
                                $('#modal_pre_liquidacion_mano_obra').modal('show');
                                $('#modal_incremento_masivo').modal('hide');
                                $(".select2ListaPrecio").select2({
                                    dropdownParent: $("#modal_pre_liquidacion_mano_obra"),
                                    width: "100%"
                                });
                                $(".select2ItemSap").select2({
                                    dropdownParent: $("#modal_pre_liquidacion_mano_obra"),
                                    width: "100%"
                                    }).prop('disabled', true); // deshabilitados inicialmente
                            });
                        });
                    },
                ]
            );
        },
        ListarPreciosInstalacionesLiquidacion() {
            this.listas_precios = [];
            vue_global.ajax_peticion("ListarPreciosInstalacionesLiquidacion", null, [
                (respuesta) => {
                    this.listas_precios = respuesta.precios_instalaciones;
                    if (respuesta.Tipo == 'success') {
                        this.Listar();
                    }
                },
            ]);
        },
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        CalcularValor(id_lista_precio, id_mano_obra, id_item_sap) {
            console.log('CalcularValor', id_lista_precio, id_mano_obra, id_item_sap);
            let listaPrecio = this.listas_precios.find(item => item.id == id_lista_precio);
            let manoObra = this.manoObraLiquidaciones.find(item => item.id == id_mano_obra);
            let itemSap = manoObra.sap.find(item => item.id_precios_instalaciones_lines == id_item_sap);
            if (!manoObra) {
                console.warn(`No se encontró manoObra con id ${id_mano_obra}`);
                return;
            }
            // let precio = listaPrecio && !isNaN(parseFloat(listaPrecio.sap.valor)) ? parseFloat(listaPrecio.valor) : 0;
            let precio = itemSap && !isNaN(parseFloat(itemSap.valor_item)) ? parseFloat(itemSap.valor_item) : 0;
            let m2_total = manoObra && !isNaN(parseFloat(manoObra.m2_total)) ? parseFloat(manoObra.m2_total) : 0;

            manoObra.valor = m2_total * precio;
            $('#valor_'+manoObra.id).val(this.FormatearNumeroMostrar(manoObra.valor)).trigger('change');
            // this.manoObraLiquidaciones.forEach(item => {
            //     $('#valor_'+item.id).val(item.valor).trigger('change');
            // });
        },
        ActualizarManoObraLiquidacion(){
            for (const item of this.manoObraLiquidaciones) {
                if (item.estado_pago == 0) {
                    let id_lista_precio = $('#sel_lista_precio'+item.id).val();
                    let id_precios_instalaciones_lines = $('#sel_item_sap'+item.id).val();
                    let valor = $('#valor_'+item.id).val();
                    item.id_lista_precio = id_lista_precio;
                    item.id_item_sap = id_precios_instalaciones_lines;
                    item.valor = this.FormatoNumeroDB(valor);
                    item.valor = parseFloat(item.valor);
                }
                if(item.estado_pago == 1){
                    item.id_lista_precio = item.id_precios_instalaciones;
                    item.id_item_sap = item.id_precio_sap;
                    item.valor = item.valor;
                }
            }
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                if (result.isConfirmed) {
                    let registro= {
                        "idContrato": this.idContrato,
                        "manoObraLiquidacion": this.manoObraLiquidaciones,
                    };
                    vue_global.ajax_peticion('ActualizarManoObraLiquidacion', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 2500
                            });
                            if (respuesta.tipo == "success") {
                                this.Listar();
                                this.CerrarModalPreLiquidacionManoObra();
                                // switch (this.modulo) {
                                //     case 'Lugares':
                                //         vue_lugares.ListarLugares();
                                //         break;
                                //     default:
                                //         break;
                                // }
                            }
                        }
                    ]);
                }
            });
        },
        formatInputMiles(event, object, field, decimal) {
            vue_global.formatInputMiles(event, object, field, decimal);
        },
        FormatearNumeroMostrar(numero){
            return vue_global.FormatearNumeroMostrar(numero);
        },
        FormatoNumeroDB(numeroFormateado) {
            if (!numeroFormateado) return "0";
            let limpio = numeroFormateado.toString().replace(/\./g, '').replace(',', '.');
            return limpio;
        },
        async ExportarTablaCotizacion() {
            if (!this.manoObraLiquidaciones || this.manoObraLiquidaciones.length === 0) {
                Swal.fire({
                    icon: "warning",
                    title: "¡Alerta!",
                    text: "No hay datos disponibles para exportar.",
                    timer: 1500,
                });
                return;
            }
            const wb = new ExcelJS.Workbook();
            wb.creator = "Skala - Sodeker SAS";
            wb.created = new Date();
            const ws = wb.addWorksheet("Mano Obra Instalación", {
                pageSetup: {
                    paperSize: 9,
                    orientation: "landscape",
                    fitToPage: true,
                    fitToWidth: 1,
                    fitToHeight: 0,
                    margins: { left: 0.3, right: 0.3, top: 0.5, bottom: 0.5 },
                },
                properties: { defaultRowHeight: 20 },
            });
        
            const logoUrl = "/build/images/ventanar_logo_2.png";
            const fechaGeneracion = new Date().toLocaleDateString("es-CO");
        
            // ---------- CABECERA ----------
            ws.mergeCells("A2:B4");
            try {
                const base64 = await fetchAsBase64(logoUrl);
                const imgId = wb.addImage({ base64, extension: "png" });
                ws.addImage(imgId, "A2:B4");
            } catch (_) {}
            box(ws, "A2:B4", "FFFFFFFF");
        
            ws.mergeCells("C2:J4");
            ws.getCell("C2").value = "LIQUIDACIÓN MANO DE OBRA INSTALACIÓN";
            ws.getCell("C2").alignment = { vertical: "middle", horizontal: "center", wrapText: true };
            ws.getCell("C2").font = { bold: true, size: 14 };
            ws.getCell("C2").fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFFFFFFF" },
            };
            box(ws, "C2:J4", "FFFFFFFF");
        
            // ---------- FILA DE INFORMACIÓN DE OBRA ----------
            ws.mergeCells("A5:B5");
            setRich(ws.getCell("A5"), "CÓDIGO DE OBRA:", this.codigo_obra ?? "Sin Definir");
            ws.mergeCells("C5:D5");
            setRich(ws.getCell("C5"), "PROYECTO:", this.nombre_obra ?? "Sin Definir");
            ws.mergeCells("E5:F5");
            setRich(ws.getCell("E5"), "COTIZACIÓN:", "");
            ws.mergeCells("H5:I5");
            setRich(ws.getCell("H5"), "FECHA:", fechaGeneracion);
            box(ws, "A5:I5", "FFFFFFFF");

            ws.mergeCells("T7:Y7");
            const cell = ws.getCell("T7");
            setRich(cell, "CORTE (2025)", "");
            cell.alignment = { vertical: "middle", horizontal: "center", wrapText: true };
            cell.border = {
                top: { style: "medium", color: { argb: "FF000000" } },
                bottom: { style: "medium", color: { argb: "FF000000" } },
                left: { style: "medium", color: { argb: "FF000000" } },
                right: { style: "medium", color: { argb: "FF000000" } },
            };
            ws.mergeCells("Z7:AE7");
            const cell2 = ws.getCell("Z7");
            setRich(cell2, "CORTE 2 (2025)", "");
            cell2.alignment = { vertical: "middle", horizontal: "center", wrapText: true };
            cell2.border = {
                top: { style: "medium", color: { argb: "FF000000" } },
                bottom: { style: "medium", color: { argb: "FF000000" } },
                left: { style: "medium", color: { argb: "FF000000" } },
                right: { style: "medium", color: { argb: "FF000000" } },
            };

            // ---------- ENCABEZADO DE TABLA ----------
            const headerRowIndex = 8;
            const headers = [
                "PROYECTO", "ITEM", "NOMBRE", "COD SAP", "NORMA DE REPARTO", "PROYECTO",
                "REF.", "ALTO", "ANCHO", "M2", "CANTIDAD",
                "M2 TOTAL", "CANT. RADICADA", "ESTADO RADICADO", "LISTA PRECIO", "ITEM SAP", "VALOR TOTAL",
                "80%", "20%", "CANT FALTANTE", "CANT INST ACUM",
                "M2", "CANT INST", "TOTAL M2", "RADICADO", "VALOR", "OBSERVACIÓN",
                "M2", "CANT INST", "TOTAL M2", "RADICADO", "VALOR", "OBSERVACIÓN"
            ];
            ws.spliceRows(headerRowIndex, 0, headers);
            const headerRow = ws.getRow(headerRowIndex);
            headerRow.height = 22;

            // Guardamos colores originales de las columnas principales
            const headerColors = [];

            headerRow.eachCell((cell, colNumber) => {
                const title = headers[colNumber - 1];
                let fillColor = "FFFFFFFF";

                // Colores personalizados originales
                if (["COD SAP", "NORMA DE REPARTO", "PROYECTO"].includes(title)) {
                    fillColor = "FFCAF664"; // verde
                } else if (title === "REF.") {
                    fillColor = "FF548DD4"; // azul
                } else if (["M2 TOTAL", "LISTA PRECIO"].includes(title)) {
                    fillColor = "FFBFBFBF"; // gris
                }

                headerColors[colNumber - 1] = fillColor;

                cell.font = { bold: true, color: { argb: "000000" } };
                cell.alignment = { vertical: "middle", horizontal: "center", wrapText: true };
                cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: fillColor } };

                // Bordes gruesos
                cell.border = {
                    top: { style: "medium", color: { argb: "FF000000" } },
                    left: { style: "medium", color: { argb: "FF000000" } },
                    bottom: { style: "medium", color: { argb: "FF000000" } },
                    right: { style: "medium", color: { argb: "FF000000" } },
                };
            });

            // ---------- DATOS ----------
            let rowIndex = headerRowIndex + 1;
            for (const item of this.manoObraLiquidaciones) {
                const id_lista = $('#sel_lista_precio' + item.id).val();
                const id_item_sap = $('#sel_item_sap' + item.id).val();
                let nombre_lista = " - ";
                let itemSapObj = null;
                if (id_item_sap != 0 && item.estado_pago != 1) {
                    itemSapObj = item.sap.find(sap => sap.id_precios_instalaciones_lines == id_item_sap);
                    nombre_lista = id_lista == 0 ? " - " : this.listas_precios.find(lista => lista.id == id_lista)?.nombre ?? " - ";
                }
                if (item.estado_pago == 1) {
                    itemSapObj = item.sap.find(sap => sap.item == item.item_sap);
                    nombre_lista = item.nombre_lista_precio ?? " - ";
                }
                const item_sap = itemSapObj?.item ?? " - ";
                let descripcion_item_sap = itemSapObj?.descripcion ?? " - ";

                let valor = parseFloat(this.FormatoNumeroDB($('#valor_' + item.id).val() || 0));
                let valor_80 = parseFloat(valor * 0.8);
                let valor_20 = parseFloat(valor * 0.2);

                const rowValues = [
                    item.nombre_obra ?? " - ",
                    item.item ?? " - ",
                    descripcion_item_sap ?? "",
                    item.codigo_sap ?? " - ",
                    item.codigo_obra ?? " Sin Definir ",
                    item.codigo_obra ?? " Sin Definir ",
                    item.referencia ?? " - ",
                    this.FormatearNumeroMostrar(item.largo / 1000) ?? " - ",
                    this.FormatearNumeroMostrar(item.ancho / 1000) ?? " - ",
                    this.FormatearNumeroMostrar((item.largo * item.ancho) / 1000000) ?? " - ",
                    item.cantidad ?? " - ",
                    this.FormatearNumeroMostrar(item.m2_total) ?? " - ",
                    item.cantidad_radicada ?? " - ",
                    item.estado_radicado == 1 ? "Radicado" : "No Radicado",
                    nombre_lista ?? " - ",
                    item_sap ?? " - ",
                    this.FormatearNumeroMostrar(valor) ?? " - ",
                    this.FormatearNumeroMostrar(valor_80), // 80%
                    this.FormatearNumeroMostrar(valor_20), // 20%
                    "", "", "", "", "", "", "", "", "", // resto vacío
                    "", "", "", "", "", // resto vacío
                ];

                ws.addRow(rowValues);
                const row = ws.getRow(rowIndex);

                row.eachCell((cell, col) => {
                    cell.border = {
                        top: { style: "thin", color: { argb: "FF000000" } },
                        bottom: { style: "thin", color: { argb: "FF000000" } },
                        left: { style: "thin", color: { argb: "FF000000" } },
                        right: { style: "thin", color: { argb: "FF000000" } },
                    };
                    cell.alignment = { vertical: "middle", horizontal: "center", wrapText: true };

                    const baseColor = headerColors[col - 1];
                    if (baseColor && baseColor !== "FFFFFFFF") {
                        const lighterColor = aclararColor(baseColor, 0.3);
                        cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: lighterColor } };
                    } else if (rowIndex % 2 === 0) {
                        cell.fill = {
                            type: "pattern",
                            pattern: "solid",
                            fgColor: { argb: "FFF8F8F8" },
                        };
                    }
                });

                rowIndex++;
            }
            // ---------- AJUSTE DE COLUMNAS ----------
            ws.columns.forEach((col) => {
                let max = 0;
                col.eachCell({ includeEmpty: true }, (cell) => {
                    const val = cell.value ? cell.value.toString().length : 10;
                    if (val > max) max = val;
                });
                col.width = max + 5;
            });
        
            // ---------- DESCARGA ----------
            const buffer = await wb.xlsx.writeBuffer();
            const blob = new Blob([buffer], { type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            a.download = `Liquidacion_Mano_Obra_${fechaGeneracion}.xlsx`;
            a.click();
            URL.revokeObjectURL(url);
        
            // ---------- HELPERS ----------
            async function fetchAsBase64(url) {
                const res = await fetch(url, { mode: "cors" });
                const blob = await res.blob();
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onloadend = () => resolve(reader.result.split(",")[1]);
                    reader.onerror = reject;
                    reader.readAsDataURL(blob);
                });
            }
        
            function box(sheet, range, borderColor = "FF000000") {
                const [s, e] = range.split(":");
                const start = sheet.getCell(s);
                const end = sheet.getCell(e || s);
                for (let r = start.row; r <= end.row; r++) {
                    for (let c = start.col; c <= end.col; c++) {
                        const cell = sheet.getCell(r, c);
                        const isTop = r === start.row;
                        const isBottom = r === end.row;
                        const isLeft = c === start.col;
                        const isRight = c === end.col;
                        cell.border = {
                            top: isTop ? { style: "thin", color: { argb: borderColor } } : cell.border?.top,
                            bottom: isBottom ? { style: "thin", color: { argb: borderColor } } : cell.border?.bottom,
                            left: isLeft ? { style: "thin", color: { argb: borderColor } } : cell.border?.left,
                            right: isRight ? { style: "thin", color: { argb: borderColor } } : cell.border?.right,
                        };
                    }
                }
            }
        
            function setRich(cell, label, value) {
                cell.value = {
                    richText: [
                        { text: `${label}\n`, font: { bold: true } },
                        { text: `${value ?? ""}` },
                    ],
                };
                cell.alignment = { vertical: "middle", horizontal: "left", wrapText: true };
            }
        
            function aclararColor(hexColor, factor = 0.3) {
                const a = hexColor.substring(0, 2);
                const r = parseInt(hexColor.substring(2, 4), 16);
                const g = parseInt(hexColor.substring(4, 6), 16);
                const b = parseInt(hexColor.substring(6, 8), 16);
        
                const newR = Math.min(255, Math.round(r + (255 - r) * factor));
                const newG = Math.min(255, Math.round(g + (255 - g) * factor));
                const newB = Math.min(255, Math.round(b + (255 - b) * factor));
        
                return (
                    a +
                    newR.toString(16).padStart(2, "0") +
                    newG.toString(16).padStart(2, "0") +
                    newB.toString(16).padStart(2, "0")
                ).toUpperCase();
            }
        },
        CargarItemsSapPorLista(item, registro, tipo) {
            vue_global.ajax_peticion("ListarItemsSapLiquidacion", registro, [
                (respuesta) => {
                this.$set(item, 'sap', respuesta.itemsSap || []);
                this.$nextTick(() => {
                    const $select = $('#sel_item_sap' + item.id);
                    if ($select.data('select2')) $select.select2('destroy');
                    $select.html('').append(new Option('Seleccione...', 0));
                    item.sap.forEach(opt => {
                    $select.append(new Option(opt.item, opt.id_precios_instalaciones_lines));
                    });
                    $select.select2({
                    dropdownParent: $("#modal_pre_liquidacion_mano_obra"),
                    width: "100%"
                    });
                    // }).prop('disabled', false);
                    if (tipo == true && item.id_precio_sap) {
                        $select.val(item.id_precio_sap).trigger('change.select2');
                    }
                    else if(!tipo){
                        $select.val(0).trigger('change.select2');
                        $('#valor_'+item.id).val(0).trigger('change');
                    }
                });
                }
            ]);
        },
        BuscarPreliquidacion() {
            const dato = $("#txt_busqueda_preliquidacion").val().toLowerCase();
            this.manoObraLiquidaciones.forEach(item => {
                let coincide = false;
                for (let propiedad in item) {
                    if (item[propiedad] != null && typeof item[propiedad] !== 'object') {
                        if (item[propiedad].toString().toLowerCase().includes(dato)) {
                            coincide = true;
                            break;
                        }
                    }
                }
                item.visible = coincide || dato === "";
            });
        },
        toggleSeleccionTodos(event) {
            const checked = event.target.checked;
            this.manoObraLiquidaciones.forEach(item => {
                item.seleccionado = checked;
            });
        },
        CerrarModalPreLiquidacionManoObra(){
            $("#modal_pre_liquidacion_mano_obra").modal("hide");
            vue_contratos.CerrarModalPreLiquidacionManoObra();
        },
        AbrirModalAjusteValor() {
            if (this.manoObraLiquidaciones.filter(item => item.seleccionado).length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, seleccione item para ajustar valor."
                });
                return;
            }
            this.ajuste_porcentual = '';
            $('#sel_ajuste_masivo').val(0).trigger('change');
            $('#modal_pre_liquidacion_mano_obra').modal('hide');
            $('#modal_incremento_masivo').modal('show');
        },
        CerrarModalAjusteValor() {
            $('#modal_incremento_masivo').modal('hide');
            $('#modal_pre_liquidacion_mano_obra').modal('show');
        },
        AjusteMasivo() {
            if (this.manoObraLiquidaciones.filter(item => item.seleccionado).length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, seleccione item para ajustar valor."
                });
                return;
            }
            const accion = $('#sel_ajuste_masivo').val();
            let accionAjuste = accion == 1 ? 'Disminuir' : 'Incrementar';
            if (accion == '' || accion == null || accion == undefined || accion == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione una acción",
                });
                return false;
            }
            if (this.ajuste_porcentual == '' || this.ajuste_porcentual == null || this.ajuste_porcentual == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Porcentaje de ajuste",
                });
                return false;
            }
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: `¿Está seguro que desea ${accionAjuste} ${this.ajuste_porcentual}% a cada item seleccionado?`,
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, ajustar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        // 1. Normalizar el porcentaje
                        let ajuste = this.ajuste_porcentual
                        .toString()
                        .replace(/\./g, '')   // quita puntos
                        .replace(',', '.');   // cambia coma por punto
                        ajuste = parseFloat(ajuste) / 100;

                        // 2. Determinar el factor de ajuste según la acción
                        let factor = accion == 2 ? 1 + ajuste : 1 - ajuste;

                        let seleccionados = this.manoObraLiquidaciones.filter(item => item.seleccionado && item.estado_pago != 1);
                        // 3. Aplicar a cada línea
                        for (const line of seleccionados) {
                            // Asegurar que valor es numérico
                            const valor = parseFloat(line.valor) || 0;
                            line.valor = (valor * factor).toFixed(2); // redondeo a 2 decimales
                            $('#valor_' + line.id).val(this.FormatearNumeroMostrar(line.valor));
                        }
                        this.CerrarAjusteContainer();
                    }
                });
        },
        AbrirAjuste(event) {
            const filtroContainer = document.getElementById("ajuste-container");
            const boton = event.currentTarget.getBoundingClientRect();

            if (filtroContainer.style.display === "block") {
                filtroContainer.style.display = "none";
            } else {
                filtroContainer.style.display = "block";
                filtroContainer.style.position = "absolute";
                filtroContainer.style.top = (window.scrollY + boton.bottom) + "px";
            }
        },
        CerrarAjusteContainer() {
            const filtroContainer = document.getElementById("ajuste-container");
            if (filtroContainer) {
                filtroContainer.style.display = "none";
                this.ajuste_porcentual = '';
                $('#sel_ajuste_masivo').val(0).trigger('change');
            }
        },
        ActualizarEstadoPago(id) {
            let id_lista_precio = $('#sel_lista_precio'+id).val();
            let id_item_sap = $('#sel_item_sap'+id).val();
            let valor = $('#valor_'+id).val();
            if (id_lista_precio == 0) {
                Swal.fire({
                    title: '¡Alerta!',
                    icon: 'warning',
                    text: "Por favor, seleccione una lista de precio"
                });
                return false;
            }
            if(id_item_sap == 0){
                Swal.fire({
                    title: '¡Alerta!',
                    icon: 'warning',
                    text: "Por favor, seleccione un item SAP de la lista de precios"
                });
                return false;
            }
            if (valor == 0 || valor == "") {
                Swal.fire({
                    title: '¡Alerta!',
                    icon: 'warning',
                    text: "Digite el valor del item"
                });
                return false;
            }
            const item = this.manoObraLiquidaciones.find(x => x.id == id);
            item.id_lista_precio = id_lista_precio;
            valor = this.FormatoNumeroDB(valor);
            item.valor = parseFloat(valor);
            item.id_item_sap = id_item_sap;
            const registro = {
                id_mano_obra: id,
                id_precios_instalaciones: item.id_lista_precio,
                id_item_sap: id_item_sap,
                valor: valor,
            }
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea pagar este item?",
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, pagar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                if (result.isConfirmed) {
                    vue_global.ajax_peticion("ActualizarEstadoPago", registro, [
                        (respuesta) => {
                            if (respuesta.Tipo == "success") {
                                this.Listar();
                            }
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 2500
                            });
                        }
                    ]);
                }
            });
        },
        ActualizarMasivoEstadoPago() {
            const seleccionados = this.manoObraLiquidaciones.filter(item => item.seleccionado);
            for (const item of seleccionados) {
                let id_lista_precio = $('#sel_lista_precio'+item.id).val();
                let id_precios_instalaciones_lines = $('#sel_item_sap'+item.id).val();
                let valor = $('#valor_'+item.id).val();
                item.id_lista_precio = id_lista_precio;
                item.valor = this.FormatoNumeroDB(valor);
                item.valor = parseFloat(item.valor);
                item.id_item_sap = id_precios_instalaciones_lines;
                if (id_lista_precio == 0) {
                    Swal.fire({
                        title: '¡Alerta!',
                        icon: 'warning',
                        text: "Por favor, seleccione una lista de precio para todos los registros seleccionados"
                    });
                    return false;
                }
                if(id_precios_instalaciones_lines == 0){
                    Swal.fire({
                        title: '¡Alerta!',
                        icon: 'warning',
                        text: "Por favor, seleccione un item SAP de la lista de precios para todos los registros seleccionados"
                    });
                    return false;
                }
            }
            if (seleccionados.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, seleccione item para actualizar estado de pago."
                });
                return;
            }
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea pagar?",
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, pagar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                if (result.isConfirmed) {
                    const registro = {
                        manoObraLiquidaciones: seleccionados,
                    }
                    vue_global.ajax_peticion("ActualizarMasivoEstadoPago", registro, [
                        (respuesta) => {
                            if (respuesta.Tipo == "success") {
                                this.Listar();
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 2500
                                });
                            }
                        }
                    ]);
                }
            });
        },
    },
    computed: {
        // ✅ Computado para saber si todos los ítems están seleccionados
        todosSeleccionados() {
            if (this.manoObraLiquidaciones.length === 0) return false;
            return this.manoObraLiquidaciones.every(item => item.seleccionado);
        },
    },
    props: [
        "idContrato", //id
    ],
    mounted() {
        vue_global.numeralFormatting('.formato-miles');
        this.ListarPreciosInstalacionesLiquidacion();
        $(".select2Ajuste").select2({
            dropdownParent: $("#ajuste-container"),
            width: "100%"
        });

        $(document).on("change", ".select2ListaPrecio", (e) => {
            const id_mano_obra = $(e.target).data("id");
            const id_lista_precio = $(e.target).val();
            const item = this.manoObraLiquidaciones.find(x => x.id == id_mano_obra);
            if (!item) return;
            item.id_lista_precio = id_lista_precio;
            const $selectSap = $('#sel_item_sap' + id_mano_obra);
            if (id_lista_precio != 0) {
            let registro = {
                id_lista_precio,
                id_mano_obra,
            };
            $selectSap.prop('disabled', false); // habilitar
            this.CargarItemsSapPorLista(item, registro, false);
            } else {
            // Reset y deshabilitar
            item.sap = [];
                this.$nextTick(() => {
                    if ($selectSap.data('select2')) {
                        $selectSap.select2('destroy');
                    }
                    $selectSap.html('');
                    $selectSap.append(new Option('Seleccione...', 0));
                    $selectSap.prop('disabled', true);
                    $selectSap.select2({
                    dropdownParent: $("#modal_pre_liquidacion_mano_obra"),
                    width: "100%"
                    });
                });
            }
        });
        // Escuchar cambios en item SAP
        $(document).on("change", ".select2ItemSap", (e) => {
            const id_mano_obra = $(e.target).data("id");
            const id_item_sap = $(e.target).val();
            const item = this.manoObraLiquidaciones.find(x => x.id == id_mano_obra);
            if (!item) return;
            item.id_item_sap = id_item_sap;
            if (item.id_lista_precio != 0 && id_item_sap != 0) {
                this.CalcularValor(item.id_lista_precio, id_mano_obra, id_item_sap);
            }
        });
    },
    template: /* vue-html */`
        <div>
            <!--<div id="modal_incremento_masivo" class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" data-bs-backdrop="static" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-soft-success">
                            <div class="col-6">
                                <h5 class="modal-title" id="exampleModalgridLabel">Ajuste Valor</h5>
                            </div>
                        </div>
                        <div class="modal-body pt-0">
                            <div class="row mt-3">
                                <div class="col-6">
                                    <label class="form-label">Acción</label>
                                    <select id="sel_ajuste_masivo" class="form-select select2Ajuste">
                                        <option value="0">Seleccione...</option>
                                        <option value="1">Disminuir</option>
                                        <option value="2">Incrementar</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label">Ajuste</label>
                                    <div class="input-group">
                                        <input type="text" id="txt_aumento_porcentual" v-model="ajuste_porcentual" class="form-control formato-miles" placeholder="Ingrese valor">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-light" @click="CerrarModalAjusteValor()">Cancelar</button>
                            <button type="button" class="btn btn-sm btn-success" @click="AjusteMasivo()" v-text="'Ajuste'"></button>
                        </div>
                    </div>
                </div>
            </div> -->

            <div class="modal fade" id="modal_pre_liquidacion_mano_obra" data-bs-backdrop="static"
                data-bs-keyboard="false" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-scrollable modal-fullscreen">
                    <div class="modal-content">
                        <div class="modal-header bg-light p-3">
                            <div class="col-6">
                                <h5 class="modal-title" id="exampleModalgridLabel">Preliquidación mano de obra</h5>
                            </div>
                            <div class="col-6 text-end">
                                <a class="btn btn-sm btn-info mb-0" @click="AbrirAjuste($event)">
                                    <i class="">%</i>&nbsp;Ajuste
                                </a>
                                <a class="btn btn-sm btn-success mb-0"
                                    @click="ActualizarMasivoEstadoPago()">
                                    <i class="ri-money-dollar-circle-line"></i>&nbsp;Pagar
                                </a>
                                <a class="btn btn-sm btn-soft-success mb-0"
                                    @click="ExportarTablaCotizacion()">
                                    <i class="ri ri-file-excel-2-line"></i>&nbsp;Exportar
                                </a>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close" @click="CerrarModalPreLiquidacionManoObra()"></button>
                            </div>
                        </div>

                        <div class="modal-body pt-3">
                            <!--<div class="row collapse mt-0" id="card_incremento_masivo">
                                <div class="col-8"></div>
                                <div class="col-4">
                                    <div class="card border bg-light px-0 mb-0">
                                        <div class="card-body mx-0 p-0">
                                            <div class="tab-content text-muted">
                                                <div class="tab-pane active" role="tabpanel">
                                                    <div class="p-3 bg-soft-info">
                                                        <h6 class="mb-0 fw-bold">Ajuste Masivo</h6>
                                                    </div>
                                                    <div class="p-3">
                                                        <div class="row mt-0">
                                                            <div class="col-6">
                                                                <label class="form-label">Acción</label>
                                                                <select id="sel_ajuste_masivo" class="form-select select2Ajuste">
                                                                    <option value="0">Seleccione...</option>
                                                                    <option value="1">Disminuir</option>
                                                                    <option value="2">Incrementar</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-6">
                                                                <label class="form-label">Ajuste</label>
                                                                <div class="input-group">
                                                                    <input type="text" id="txt_aumento_porcentual" v-model="ajuste_porcentual" class="form-control formato-miles" placeholder="Ingrese valor">
                                                                    <span class="input-group-text">%</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="mt-1 pt-2 text-end">
                                                            <button type="button" class="btn btn-sm btn-success" @click="AjusteMasivo()" v-text="'Ajustar'"></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                            <div class="card">
                                <div class="card-header bg-light">
                                    <div class="row">
                                        <div class="col-8 align-middle">
                                            <div class="d-flex align-items-center mt-1">
                                                <i class="ri-building-line align-bottom me-1"></i>
                                                <h5 class="card-title mb-0 text-uppercase" v-text="nombre_obra + ' | ' + municipio"></h5>
                                                <!-- <label class="form-label text-uppercase fw-bold me-2 mb-0 mt-2"
                                                    v-text="'Ciudad:'"></label>
                                                <p class="text-muted text-uppercase mb-0 mt-2"
                                                    v-text="municipio"></p> -->
                                            </div>
                                        </div>
                                        <div class="col-4 text-end">
                                            <a class="btn btn-sm btn-info mb-0"
                                                @click="mostrar_filtro = !mostrar_filtro">
                                                <i class="ri-filter-2-line"></i>&nbsp;Filtro
                                            </a>
                                        </div>
                                    </div>
                                    <div v-show="mostrar_filtro" class="row py-2">
                                        <div class="col-12">
                                            <div class="search-box">
                                                <input
                                                    type="text"
                                                    class="form-control search"
                                                    id="txt_busqueda_preliquidacion"
                                                    placeholder="Buscar"
                                                    @keyup="BuscarPreliquidacion()"
                                                >
                                                <i class="ri-search-line search-icon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body mx-0">
                                    <div class="table-responsive">
                                        <table id="table_preliquidacion"
                                            class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
                                            <thead class="text-muted table-lightel table-hover">
                                                <tr>
                                                    <th>
                                                        <input
                                                            type="checkbox"
                                                            class="input-mano-obra"
                                                            :checked="todosSeleccionados"
                                                            @change="toggleSeleccionTodos"
                                                        >
                                                    </th>
                                                    <th>Referencia</th>
                                                    <th>Item</th>
                                                    <th>Código</th>
                                                    <th>Medidas</th>
                                                    <th>M2</th>
                                                    <th>Cant</th>
                                                    <th>M2 total</th>
                                                    <th>Cant. Radicada</th>
                                                    <th>Estado Radicado</th>
                                                    <th class="col-2">Descripción</th>
                                                    <th class="col-2">Composición Cristal</th>
                                                    <th>Listas Precios</th>
                                                    <th>Items Sap</th>
                                                    <th class="col-2 text-end mx-4">Valor</th>
                                                    <th class="text-center">Acción</th>
                                                </tr>
                                            </thead>
                                            <tbody class="list form-check-all">
                                                <!-- <tr v-for="item in manoObraLiquidaciones" class="align-middle"> -->
                                                <tr v-for="item in manoObraLiquidaciones" v-show="item.visible" class="align-middle" :style="item.estado_pago == 1 ? 'background-color: #E6F2ED;' : ''">
                                                    <td :class="item.estado_pago == '1' ? 'alert-border-left alert-success' : ''">
                                                        <input type="checkbox" v-show="item.estado_pago == 0" v-model="item.seleccionado" class="input-mano-obra">
                                                    </td>
                                                    <td v-text="item.referencia || 'Sin Definir'"></td>
                                                    <td v-text="item.item || 'Sin Definir'"></td>
                                                    <td v-text="item.codigo_sap || 'Sin Definir'"></td>
                                                    <td>
                                                        <span v-text="FormatearNumeroMostrar(item.largo / 1000)"></span>
                                                        X
                                                        <span v-text="FormatearNumeroMostrar(item.ancho / 1000)"></span>
                                                    </td>
                                                    <td v-text="FormatearNumeroMostrar((item.largo * item.ancho)/1000000)"></td>
                                                    <td v-text="FormatearNumeroMostrar(item.cantidad) || 'Sin Definir'"></td>
                                                    <td v-text="FormatearNumeroMostrar(item.m2_total) || 'Sin Definir'"></td>
                                                    <td v-text="FormatearNumeroMostrar(item.cantidad_radicada) || 'Sin Definir'"></td>
                                                    <td>
                                                        <span  v-if="item.estado_radicado_item == 1" class="badge bg-soft-success text-success">Radicado</span>
                                                        <span  v-if="item.estado_radicado_item == 0" class="badge bg-soft-info text-info">No Radicado</span>
                                                    </td>
                                                    <td>
                                                        <div class="text-truncate" style="max-width: 150px;"
                                                            v-text="item.descripcion || 'Sin Descripción'">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="text-truncate" style="max-width: 150px;"
                                                            v-text="item.composicion_cristal || 'Sin Definir'">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div v-show="item.estado_pago == 1" class="text-truncate text-uppercase"
                                                            v-text="item.nombre_lista_precio || 'Sin Definir'">
                                                        </div>
                                                        <select v-if="item.estado_pago == 0" class="form-control select2ListaPrecio" style="width: 100%;" :disabled="item.estado_pago == 1"
                                                            :id="'sel_lista_precio' + item.id" :data-id="item.id">
                                                            <option value="0">Seleccione...</option>
                                                            <option v-for="lista in listas_precios" :value="lista.id">
                                                                {{ lista.nombre }}
                                                            </option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <div v-show="item.estado_pago == 1" class="text-truncate text-uppercase py-2"
                                                            v-text="item.item_sap || 'Sin Definir'">
                                                        </div>
                                                        <select v-if="item.estado_pago == 0" class="form-control select2ItemSap" style="width: 100%;"
                                                            :id="'sel_item_sap' + item.id" :data-id="item.id" :disabled="item.estado_pago == 1">
                                                            <option value="0">Seleccione...</option>
                                                            <option v-for="sap in item.sap"
                                                                :key="sap.id_precios_instalaciones_lines"
                                                                :value="sap.id_precios_instalaciones_lines">
                                                                {{ sap.item }}
                                                            </option>
                                                        </select>
                                                    </td>
                                                    <td class="text-end mx-4">
                                                        <input
                                                            v-show="item.estado_pago == 0"
                                                            type="text"
                                                            :id="'valor_' + item.id"
                                                            class="form-control text-end"
                                                            @input="formatInputMiles($event, registroManoObraLiquidacion, 'valor', true)"
                                                            style="min-width: 150px;"
                                                            :disabled="item.estado_pago == 1"
                                                        >
                                                        <div v-show="item.estado_pago == 1"
                                                            v-text="FormatearNumeroMostrar(item.valor)">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="text-center">
                                                            <button v-show="item.estado_pago == 0" class="btn btn-sm btn-soft-success"
                                                                @click="ActualizarEstadoPago(item.id)">
                                                                <i class="ri-money-dollar-circle-line fs-14"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal"
                                @click="CerrarModalPreLiquidacionManoObra()">Cerrar</button>
                            <button class="btn btn-sm btn-success" @click="ActualizarManoObraLiquidacion()">Actualizar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="filter-container" id="ajuste-container" style="display: none;
                position: absolute;
                top: 305px;
                right: 12px;
                width: 800px;
                background: white;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                padding: 16px;
                z-index: 1000;
                text-align: left;
                z-index: 2000 !important;">
                <h6 class="fs-14">Ajuste Masivo</h6>

                <hr>

                <div class="mb-3">
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Acción</label>
                            <select id="sel_ajuste_masivo" class="form-select select2Ajuste">
                                <option value="0">Seleccione...</option>
                                <option value="1">Disminuir</option>
                                <option value="2">Incrementar</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Ajuste</label>
                            <div class="input-group">
                                <input type="text" id="txt_aumento_porcentual" v-model="ajuste_porcentual" class="form-control formato-miles" placeholder="Ingrese valor">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>

                <!-- Botones -->
                <div class="mt-1 pt-2 text-end">
                    <button type="button" class="btn btn-sm btn-success" @click="AjusteMasivo()" v-text="'Ajustar'"></button>
                </div>
            </div>
        </div>
    `,
});