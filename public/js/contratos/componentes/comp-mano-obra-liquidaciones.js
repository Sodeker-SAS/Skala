Vue.component("comp-mano-obra-liquidaciones", {
    data: function () {
        return {
            manoObraLiquidaciones: [],
            listaPrecios: [],
            registroManoObraLiquidacion: {
                valor: "",
            },
            bandera: true,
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
                        this.listaPrecios = respuesta.listaPrecios;
                        this.manoObraLiquidaciones = respuesta.manoObraLiquidaciones;
                        this.$nextTick(() => {
                            this.manoObraLiquidaciones.forEach(item => {
                                $('#sel_lista_precio_'+item.id).val(item.id_lista_precio).trigger('change');
                                $('#valor_'+item.id).val(this.FormatearNumeroMostrar(item.valor)).trigger('change');
                            });
                            $(".select2ManoObra").select2({
                                dropdownParent: $(
                                    "#table_preliquidacion"
                                ),
                            });
                            // this.$nextTick(()=>{
                                this.bandera = false;
                            // });
                        });
                    },
                ]
            );
        },
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
        CalcularValor(id_lista_precio, id_mano_obra) {
            console.log('Calcular Valor: ', id_lista_precio, id_mano_obra);
            
            let listaPrecio = this.listaPrecios.find(item => item.id == id_lista_precio);
            let manoObra = this.manoObraLiquidaciones.find(item => item.id == id_mano_obra);

            console.log(this.manoObraLiquidaciones, manoObra);
            
            if (!manoObra) {
                console.warn(`No se encontró manoObra con id ${id_mano_obra}`);
                return;
            }
        
            let m2_total = listaPrecio && !isNaN(parseFloat(listaPrecio.valor)) ? parseFloat(listaPrecio.valor) : 0;
            let precio = manoObra && !isNaN(parseFloat(manoObra.m2_total)) ? parseFloat(manoObra.m2_total) : 0;

            manoObra.valor = m2_total * precio;
            $('#valor_'+manoObra.id).val(this.FormatearNumeroMostrar(manoObra.valor)).trigger('change');
            // this.manoObraLiquidaciones.forEach(item => {
            //     $('#valor_'+item.id).val(item.valor).trigger('change');
            // });
        },
        ActualizarManoObraLiquidacion(){
            for (const item of this.manoObraLiquidaciones) {
                let id_lista_precio = $('#sel_lista_precio_'+item.id).val();
                let valor = $('#valor_'+item.id).val();
                console.log('ID', id_lista_precio, valor);
                if (id_lista_precio == 0) {
                    Swal.fire({
                        title: '¡Alerta!',
                        icon: 'warning',
                        text: "Debes seleccionar una lista de precio para todos los registros"
                    });
                    return false;
                }
                if (valor == 0 || valor == "") {
                    Swal.fire({
                        title: '¡Alerta!',
                        icon: 'warning',
                        text: "Debes digitar un valor para todos los registros"
                    });
                    return false;
                }
                item.id_lista_precio = id_lista_precio;
                item.valor = this.FormatoNumeroDB(valor);
                item.valor = parseFloat(item.valor);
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
                                timer: 1000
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

            // worksheetManoObraLiquidacion.addRow([]);: 
            const encabezadoManoObraLiquidacion = ["PROYECTO", "COD OBRA", " ", "NOMBRE", "COD SAP", "REF.", "ALTO", "ANCHO", "M2", "CANTIDAD", "M2 TOTAL", "LISTA SAP", "LISTA PRECIO", "TOTAL"];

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
                let fillColor = "FFFFFF"; // BLANCO por defecto

                if (titulo === "REF.") {
                    fillColor = "548dd4"; // azul
                } else if (titulo === "COD OBRA" || titulo === "COD SAP") {
                    fillColor = "caf664"; // verde (puedes cambiar a otro verde si deseas)
                }

                cell.fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: { argb: fillColor }
                };
            });
    
            let manoObraLiquidacionesOrdenados = [...this.manoObraLiquidaciones].sort((a, b) => new Date(a.created_at) - new Date(b.created_at));
            let total = 0;

            manoObraLiquidacionesOrdenados.forEach(item => {
                // const ingreso = (item.tipo_movimiento == 1) ? Number(item.valor_pago) : 0;
                // const salida = (item.tipo_movimiento == 2 || item.tipo_movimiento == 3 || Number(item.id_proceso) === 1 || Number(item.id_proceso) === 2)
                //     ? Number(item.valor_pago) : 0;

                // let movimientoTotal = 0;
                // if (Number(item.id_proceso) === 1 && Number(this.idMonedaNegociacionTercero) === 1) {
                //     movimientoTotal = ingreso + salida;
                // } else {
                //     movimientoTotal = ingreso - salida;
                // }
            
                // total += movimientoTotal;
                let id_lista = $('#sel_lista_precio_' + item.id).val();
                let lista_precio = this.listaPrecios.find(lista => lista.id == id_lista);
                // let lista_precio = this.listaPrecios.filter(lista => lista.id == id_lista);
                console.log('Excel', id_lista, lista_precio, this.listaPrecios);
                
                // return false;
                const row = worksheetManoObraLiquidacion.addRow([
                    vue_contratos.contratoInformacion.nombreObra,
                    vue_contratos.contratoInformacion.radicado,
                    // item.item_sap, //Debemos tomarlo de lo seleccionado
                    lista_precio.codigo,
                    item.descripcion || " - ",
                    item.codigo_sap || " - ",
                    item.referencia || " - ",
                    this.FormatearNumeroMostrar(item.ancho / 1000) || " - ",
                    this.FormatearNumeroMostrar(item.largo / 1000) || " - ",
                    this.FormatearNumeroMostrar((item.largo * item.ancho)/1000000) || " - ",
                    item.cantidad || " - ",
                    this.FormatearNumeroMostrar(item.m2_total) || " - ",
                    lista_precio.id_lista_precio_ciudad || " - ",
                    // this.FormatearNumeroMostrar(item.lista_precio) || " - ", //Valor de lista de precio
                    this.FormatearNumeroMostrar(lista_precio.valor),
                    this.FormatearNumeroMostrar(lista_precio.valor * item.m2_total) || " - ", //
                    // ingreso ? this.FormatoNumeroConMilesDecimales(ingreso) : " - ",
                    // salida ? this.FormatoNumeroConMilesDecimales(salida) : " - ",
                    // this.FormatoNumeroConMilesDecimales(total)
                ]);
            
                row.eachCell((cell, colNumber) => {
                    cell.alignment = { horizontal: 'center', vertical: 'middle' };
                    if (colNumber === 2 || colNumber === 5) {
                        cell.fill = {
                            type: 'pattern',
                            pattern: 'solid',
                            fgColor: { argb: "a9d08e" } // Verde pastel
                        };
                        cell.font = { bold: true };
                    }
                    else if(colNumber == 6){
                        cell.fill = {
                            type: 'pattern',
                            pattern: 'solid',
                            fgColor: { argb: "548dd4" } // Verde pastel
                        };
                        cell.font = { bold: true };
                    }
                });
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
    },
    props: [
        "idContrato", //id
    ],
    mounted() {
        console.log('idContrato: ', this.idContrato);
        console.log('mounted',this.bandera);
        
        this.Listar();
        // this.$nextTick(() => {
            
        // });
        // let self = this;
        // $(document).on("change", '[id^="sel_lista_precio_"]', function () {
        //     let selectId = this.id;
        //     let id_lista_precio = $(this).val();
        //     let id_mano_obra = selectId.replace("sel_lista_precio_", "");
        //     console.log(id_lista_precio,id_mano_obra);
        //     console.log(self.bandera);
        //     if (!self.bandera) {
                
        //         self.CalcularValor(id_lista_precio, id_mano_obra);
        //     }
        //     // vue_control_troquelado.ObtenerDatosXTroquelador(id_orden, ids_troquelador);
        // });
        $(document).on("change", '[id^="sel_lista_precio_"]', (e) => {
            const selectId = e.target.id;
            const id_lista_precio = $(e.target).val();
            const id_mano_obra = selectId.replace("sel_lista_precio_", "");
    
            console.log('id_mano_obra: ', id_lista_precio, id_mano_obra);
            console.log(this.bandera);
    
            if (!this.bandera) {
                this.CalcularValor(id_lista_precio, id_mano_obra);
            }
        });
        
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
                    <th>Lista precio</th>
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
                        <!--  <p v-text="item.id_lista_precio"></p> -->
                        <select class="form-control select2ManoObra" style="width: 100%;" :id="'sel_lista_precio_'+item.id">
                            <!-- <option value=""></option> -->
                            <option v-for="listaPrecio in listaPrecios" :value="listaPrecio.id" v-text="listaPrecio.codigo"></option>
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