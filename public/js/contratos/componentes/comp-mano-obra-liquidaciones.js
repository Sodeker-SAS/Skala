Vue.component("comp-mano-obra-liquidaciones", {
    data: function () {
        return {
            manoObraLiquidaciones: [],
            listaPrecios: [],
            listas_precios: [],
            registroManoObraLiquidacion: {
                valor: "",
            },
            bandera: true,
            listaSeleccionada: false,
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
                        this.manoObraLiquidaciones = respuesta.manoObraLiquidaciones.map(item => ({
                            ...item,
                            sap: item.sap || [],
                            id_lista_precio: item.id_lista_precio || 0,
                            id_item_sap: item.id_item_sap || 0,
                        }));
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
                let id_lista_precio = $('#sel_lista_precio'+item.id).val();
                let id_precios_instalaciones_lines = $('#sel_item_sap'+item.id).val();
                let valor = $('#valor_'+item.id).val();
                // if (id_lista_precio == 0) {
                //     Swal.fire({
                //         title: '¡Alerta!',
                //         icon: 'warning',
                //         text: "Debes seleccionar una lista de precio para todos los registros"
                //     });
                //     return false;
                // }
                // if (valor == 0 || valor == "") {
                //     Swal.fire({
                //         title: '¡Alerta!',
                //         icon: 'warning',
                //         text: "Debes digitar un valor para todos los registros"
                //     });
                //     return false;
                // }
                item.id_lista_precio = id_lista_precio;
                item.valor = this.FormatoNumeroDB(valor);
                item.valor = parseFloat(item.valor);
                item.id_item_sap = id_precios_instalaciones_lines;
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
                                vue_contratos.CerrarModalPreLiquidacionManoObra();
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
            if (!this.manoObraLiquidaciones || this.manoObraLiquidaciones.length == 0) {
                Swal.fire({
                    icon: 'warning',
                    title: '¡Alerta!',
                    text: 'No hay datos disponibles para exportar.',
                    timer: 1500,
                });
                return;
            }

            const workbook = new ExcelJS.Workbook();
            const worksheetManoObraLiquidacion = workbook.addWorksheet('Mano Obra Liquidación');

            // worksheetManoObraLiquidacion.addRow([]);
            // const encabezadoManoObraLiquidacion = ["PROYECTO", "COD OBRA", " ", "NOMBRE", "COD SAP", "REF.", "ALTO", "ANCHO", "M2", "CANTIDAD", "M2 TOTAL", "LISTA SAP", "LISTA PRECIO", "TOTAL"];
            const encabezadoManoObraLiquidacion = ["REFERENCIA", "ITEM", "CÓDIGO", "ALTO", "ANCHO", "M2", "CANTIDAD", "M2 TOTAL", "LISTA PRECIO", "ITEM SAP", "VALOR TOTAL"];

            const filaEncabezado = worksheetManoObraLiquidacion.addRow(encabezadoManoObraLiquidacion);

            filaEncabezado.eachCell((cell, colNumber) => {
                const titulo = encabezadoManoObraLiquidacion[colNumber - 1]; // colNumber comienza en 1
                cell.font = { bold: true, color: { argb: "000000" } };
                cell.alignment = { horizontal: 'center', vertical: 'middle' };
                cell.border = {
                    top: { style: 'thin', color: { argb: "000000" } },
                    left: { style: 'thin', color: { argb: "000000" } },
                    bottom: { style: 'thin', color: { argb: "000000" } },
                    right: { style: 'thin', color: { argb: "000000" } }
                };
                // Colores personalizados para ciertos títulos
                let fillColor = "548dd4"; // BLANCO por defecto

                // if (titulo === "REFERENCIA") {
                //     fillColor = "548dd4"; // azul
                // } else if (titulo === "COD OBRA" || titulo === "COD SAP") {
                //     fillColor = "caf664"; // verde (puedes cambiar a otro verde si deseas)
                // }

                cell.fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: { argb: fillColor }
                };
            });
            // let manoObraLiquidacionesOrdenados = [...this.manoObraLiquidaciones].sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
            let total = 0;

            this.manoObraLiquidaciones.forEach(item => {
                let id_lista = $('#sel_lista_precio' + item.id).val();
                let nombre_lista = id_lista == 0 ? " - " : this.listas_precios.find(lista => lista.id == id_lista).nombre;

                let id_item_sap = $('#sel_item_sap' + item.id).val();
                let item_sap = id_item_sap == 0 ? ' - ' : item.sap.find(sap => sap.id_precios_instalaciones_lines == id_item_sap).item;

                let valor = $('#valor_' + item.id).val();
                valor = parseFloat(this.FormatoNumeroDB(valor));
                // let lista_precio = this.listaPrecios.filter(lista => lista.id == id_lista);
                // return false;
                const row = worksheetManoObraLiquidacion.addRow([
                    // vue_contratos.contratoInformacion.nombreObra,
                    // vue_contratos.contratoInformacion.radicado,
                    // lista_precio.codigo,
                    item.referencia || " - ",
                    item.item || " - ",
                    item.codigo_sap || " - ",
                    this.FormatearNumeroMostrar(item.largo / 1000) || " - ",
                    this.FormatearNumeroMostrar(item.ancho / 1000) || " - ",
                    this.FormatearNumeroMostrar((item.largo * item.ancho)/1000000) || " - ",
                    item.cantidad || " - ",
                    this.FormatearNumeroMostrar(item.m2_total) || " - ",
                    nombre_lista || " - ",
                    item_sap || " - ",
                    this.FormatearNumeroMostrar(valor) || " - ", //
                ]);
                // row.eachCell((cell, colNumber) => {
                //     cell.alignment = { horizontal: 'center', vertical: 'middle' };
                //     if (colNumber === 2 || colNumber === 5) {
                //         cell.fill = {
                //             type: 'pattern',
                //             pattern: 'solid',
                //             fgColor: { argb: "a9d08e" }
                //         };
                //         cell.font = { bold: true };
                //     }
                //     else if(colNumber == 6){
                //         cell.fill = {
                //             type: 'pattern',
                //             pattern: 'solid',
                //             fgColor: { argb: "548dd4" }
                //         };
                //         cell.font = { bold: true };
                //     }
                // });
            });

            // Espacio entre resumen
            // worksheetResumen.addRow([]);

            // Ajustar tamaño de columnas automáticamente
            [worksheetManoObraLiquidacion].forEach(sheet => {
                sheet.columns = sheet.getRow(1).values.map(() => ({ width: 15 }));
                sheet.columns.forEach((column, index) => {
                    let maxLength = 0;
                    sheet.eachRow(row => {
                        const cellValue = row.getCell(index + 1).value;
                        const length = cellValue ? cellValue.toString().length : 10;
                        if (length > maxLength) {
                            maxLength = length;
                        }
                    });
                    column.width = maxLength + 5;
                });
            });
            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'Mano_Obra_liquidación.xlsx';
                link.click();
            });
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
                    }).prop('disabled', false);
                    if (tipo == true && item.id_precio_sap) {
                        console.log('Reasignando valor', item.id_precio_sap, 'a', '#sel_item_sap' + item.id);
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
    },
    props: [
        "idContrato", //id
    ],
    mounted() {
        this.ListarPreciosInstalacionesLiquidacion();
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

        // $(document).on("change", '[id^="sel_lista_precio"]', (e) => {
        //     const selectId = e.target.id;
        //     const id_lista_precio = $(e.target).val();
        //     const id_mano_obra = selectId.replace("sel_lista_precio", "");
        //     if (id_lista_precio != 0) {
        //         let registro = {
        //             id_lista_precio: id_lista_precio,
        //             id_mano_obra: id_mano_obra,
        //         };
        //         this.listaSeleccionada = true;
        //         // this.ListarItemsSapLiquidacion(registro);
        //     }
        //     if (!this.bandera) {
        //         if (id_lista_precio == 0) {
        //             this.listaSeleccionada = false;
        //             $('#sel_item_sap' + this.manoObraLiquidaciones[0].id).val(0).trigger('change');
        //         }
        //     }
        // });
        // $(document).on("change", '[id^="sel_item_sap"]', (e) => {
        //     const selectId = e.target.id;
        //     const id_item_sap = $(e.target).val();
        //     const id_mano_obra = selectId.replace("sel_item_sap", "");
        //     if (!this.bandera) {
        //         this.CalcularValor(id_item_sap, id_mano_obra);
        //     }
        // });
    },
    template: /* vue-html */`
        <table id="table_preliquidacion" class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
            <thead class="text-muted table-lightel table-hover">
                <tr>
                    <th>Referencia</th>
                    <th>Item</th>
                    <th>Código</th>
                    <th>Medidas</th>
                    <th>M2</th>
                    <th>Cant</th>
                    <th>M2 total</th>
                    <th>Listas Precios</th>
                    <th>Items Sap</th>
                    <th class="text-end mx-4">Valor</th>
                </tr>
            </thead>
            <tbody class="list form-check-all">
                <tr v-for="item in manoObraLiquidaciones" class="align-middle">
                    <td v-text="item.referencia"></td>
                    <td v-text="item.item"></td>
                    <td v-text="item.codigo_sap"></td>
                    <td>
                        <span v-text="FormatearNumeroMostrar(item.largo / 1000)"></span>
                        X
                        <span v-text="FormatearNumeroMostrar(item.ancho / 1000)"></span>
                    </td>
                    <td v-text="FormatearNumeroMostrar((item.largo * item.ancho)/1000000)"></td>
                    <td v-text="FormatearNumeroMostrar(item.cantidad)"></td>
                    <td v-text="FormatearNumeroMostrar(item.m2_total)"></td>
                    <td>
                        <select class="form-control select2ListaPrecio" style="width: 100%;" :id="'sel_lista_precio'+item.id" :data-id="item.id">
                            <option value="0">Seleccione...</option>
                            <option v-for="lista in listas_precios" :value="lista.id">{{lista.nombre}}</option>
                        </select>
                    </td>
                    <td>
                        <select class="form-control select2ItemSap" style="width: 100%;" :id="'sel_item_sap'+item.id" :data-id="item.id" disabled>
                            <option value="0">Seleccione...</option>
                            <option v-for="sap in item.sap" :key="sap.id_precios_instalaciones_lines" :value="sap.id_precios_instalaciones_lines">{{ sap.item }}</option>
                        </select>
                    </td>
                    <td class="text-end mx-4">
                        <!--  <p v-text="FormatearNumeroMostrar(item.valor)"></p> -->
                        <input type="text" :id="'valor_'+item.id" class="form-control text-end" @input="formatInputMiles($event, registroManoObraLiquidacion, 'valor', true)">
                    </td>
                </tr>
            </tbody>
        </table>
    `,
});