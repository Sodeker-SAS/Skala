var vue_materiales = new Vue({
    el: "#app",
    data: {
        lista_acabados: [],
        lista_vidrios: [],
        lista_perfiles: [],
        lista_accesorios: [],
        archivoNombre: null,
        tablaSeleccionada:"1",
        perfiles: [],
        perfilesMain: [],
        perfilesOld: [],
        vidrios: [],
        vidriosMain: [],
        vidriosOld: [],
        accesorios:  [],
        accesoriosMain:  [],
        accesoriosOld:  [],
        acabados: [],
        acabadosMain: [],
        acabadosOld: [],
        adjuntos: [],
        registro:[],
        registroPerfil:{
            codigo:"",
            referencia:"",
            serie:"",
            descripcion:"",
            kg:"",
            perimetro:"",
            precio_crudo:"",
            precio_final:"",
            precio_pintura:"",
        },

        registroVidrio:{
            codigo:"",
            tratamiento:"",
            descripcion:"" ,
            color:"",
            tipo:"",
            valorM2:"",
            ruptura:"",
            variacion:"",
            total_m2:"",
        },

        registroAccesorio:{
            codigo:"",
            descripcion:"" ,
            referencia:"",
            serie:"",
            categoria:"",
            unidad:"",
            precio_und:"",
        },

        registroAcabado:{
            codigo:"",
            descripcion:"" ,
            tratamiento_fppro:"",
            observaciones:"",
            proveedor:"",
            codigo_proveedor:"",
            tipo:"",
        },

        isSelected: {
            perfiles: false,
            vidrios: false,
            accesorios: false,
            acabados: false,
        },
        isAllSelected: false,
        isAllDisabled: false,

        contadorPerfiles:0,
        contadorAccesorios:0,
        contadorVidrios:0,
        contadorAcabados:0,

    },
    methods: {

        toggleOption(option) {
            if (option === 'all') {
                this.isAllSelected = true;
                this.isSelected.perfiles = false;
                this.isSelected.vidrios = false;
                this.isSelected.accesorios = false;
                this.isSelected.acabados = false;
            } else {
                if (this.isAllSelected) {
                    this.isAllSelected = false;
                    this.isAllDisabled = false;
                }
                this.isSelected[option] = !this.isSelected[option];
            }
            const allSelectedCount = Object.values(this.isSelected).filter(v => v).length;
            if (allSelectedCount === 4) {
                this.isAllSelected = true;
                this.isSelected.perfiles = false;
                this.isSelected.vidrios = false;
                this.isSelected.accesorios = false;
                this.isSelected.acabados = false;
            }
        },

        descargarFormato() {
            const workbook = new ExcelJS.Workbook();

            // Si está seleccionada la opción "todos", agregar todas las hojas
            if (this.isAllSelected) {
                let worksheet = workbook.addWorksheet('PERFILES');
                this.agregarDatos(worksheet, 'perfiles');

                worksheet = workbook.addWorksheet('VIDRIOS');
                this.agregarDatos(worksheet, 'vidrios');

                worksheet = workbook.addWorksheet('ACCESORIOS');
                this.agregarDatos(worksheet, 'accesorios');

                worksheet = workbook.addWorksheet('ACABADOS');
                this.agregarDatos(worksheet, 'acabados');
            } else {
                if (this.isSelected.perfiles) {
                    const worksheet = workbook.addWorksheet('PERFILES');
                    this.agregarDatos(worksheet, 'perfiles');
                }
                if (this.isSelected.vidrios) {
                    const worksheet = workbook.addWorksheet('VIDRIOS');
                    this.agregarDatos(worksheet, 'vidrios');
                }
                if (this.isSelected.accesorios) {
                    const worksheet = workbook.addWorksheet('ACCESORIOS');
                    this.agregarDatos(worksheet, 'accesorios');
                }
                if (this.isSelected.acabados) {
                    const worksheet = workbook.addWorksheet('ACABADOS');
                    this.agregarDatos(worksheet, 'acabados');
                }
            }

            workbook.xlsx.writeBuffer().then((buffer) => {
                const blob = new Blob([buffer], { type: 'application/octet-stream' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'plantilla_documento.xlsx';
                link.click();
            });
        },

        agregarDatos(worksheet, tipo) {
            let header = [];
            let data = [];

            if (tipo === 'perfiles') {
                header = ['SERIE', 'REF MAXCUT', 'REF FP-PRO','DESCRIPCION','ALIAS SAP','REF FP-PRO2','SERIE3','KG/M','PERIMETRO (MM)','$/METRO CRUDO','$/METRO PINTURA','$/METRO ALUMN + PINT',' ULT COMPRA','UNIDAD DE MEDIDA'];
            } else if (tipo === 'vidrios') {
                header = ['CODIGO', 'COMPOSICION', 'COLOR', 'DESCRIPCION', 'VR_M2', 'RUPTURA', 'VARIACION LISTA'];
            } else if (tipo === 'accesorios') {
                header = ['SERIE', 'CATEGORIA', 'CODIGO', 'DESCRIPCION + COD SAP', 'UNIDAD MEDIDA', 'SAP', 'CODIGO GEST', '$/UND','PRECIO FINAL PARA PRESUPUESTOS','FECHA ULTIMA COMPRA'];
            } else if (tipo === 'acabados') {
                header = ['COLOR', 'TRATAMIENTO FP-PRO', 'CODIGO SAP','DESCRIPCION SAP','DESCRIPCION OPCIONAL','CODIGO PROVEEDOR','PROVEEDOR', 'TIPO','VALOR M2'];
            }

            worksheet.addRow(header).eachCell((cell, colNumber) => {
                cell.style = this.getHeaderStyle();
            });

            data.forEach(rowData => {
                worksheet.addRow(rowData).eachCell((cell, colNumber) => {
                    cell.style = this.getCellStyle();
                });
            });

            worksheet.columns = this.getColumnWidths(header.length);
        },

        getHeaderStyle() {
            return {
                font: { bold: true, size: 14, color: { argb: 'FFFFFF' } },
                fill: { type: 'pattern', pattern: 'solid', fgColor: { argb: '3577f1' } },
                alignment: { horizontal: 'center', vertical: 'middle' },
            };
        },

        getCellStyle() {
            return {
                border: {
                    top: { style: 'thin', color: { argb: '000000' } },
                    left: { style: 'thin', color: { argb: '000000' } },
                    bottom: { style: 'thin', color: { argb: '000000' } },
                    right: { style: 'thin', color: { argb: '000000' } },
                },
            };
        },

        getColumnWidths(numColumns) {
            const widths = [];
            for (let i = 1; i < numColumns + 1; i++) {
                widths.push({ width: 20 });
            }
            return widths;
        },
        
        formatearMoneda(valor) {
            if (valor == null || valor === '') return '';
            
            const numero = Number(valor);
            return numero.toLocaleString('en-US', {
                style: 'currency',
                currency: 'USD',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        },

        busquedaTable() {
            let tabla = this.tablaSeleccionada;
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            // console.log(dato, tabla);
            switch (tabla) {
                case "1":
                    if (dato == "") {
                        this.perfiles = this.perfilesOld;
                        vue_global.ajax_datatable_peticion("table_perfiles", 25);
                        return false;
                    }
                    if (this.perfilesOld.length == 0) {
                        this.perfilesOld = this.perfiles;
                    }
                    var personas = this.perfilesOld;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
                            if (persona[propiedad] != null) {
                                if (
                                    persona[propiedad]
                                        .toString()
                                        .toLowerCase()
                                        .indexOf(dato) !== -1
                                ) {
                                    return true;
                                }
                            }
                        }
                        return false;
                    });
                    this.perfiles = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_perfiles", 25);
                    break;
                case "2":
                    if (dato == "") {
                        this.vidrios = this.vidriosOld;
                        vue_global.ajax_datatable_peticion("table_vidrios", 25);
                        return false;
                    }
                    if (this.vidriosOld.length == 0) {
                        this.vidriosOld = this.vidrios;
                    }
                    var personas = this.vidriosOld;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
                            if (persona[propiedad] != null) {
                                if (
                                    persona[propiedad]
                                        .toString()
                                        .toLowerCase()
                                        .indexOf(dato) !== -1
                                ) {
                                    return true;
                                }
                            }
                        }
                        return false;
                    });
                    this.vidrios = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_vidrios", 25);
                    break;
                case "3":
                    if (dato == "") {
                        this.accesorios = this.accesoriosOld;
                        vue_global.ajax_datatable_peticion("table_accesorios", 25);
                        return false;
                    }
                    if (this.accesoriosOld.length == 0) {
                        this.accesoriosOld = this.accesorios;
                    }
                    var personas = this.accesoriosOld;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
                            if (persona[propiedad] != null) {
                                if (
                                    persona[propiedad]
                                        .toString()
                                        .toLowerCase()
                                        .indexOf(dato) !== -1
                                ) {
                                    return true;
                                }
                            }
                        }
                        return false;
                    });
                    this.accesorios = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_accesorios", 25);
                    break;
                case "4":
                    if (dato == "") {
                        this.acabados = this.acabadosOld;
                        vue_global.ajax_datatable_peticion("table_acabados", 25);
                        return false;
                    }
                    if (this.acabadosOld.length == 0) {
                        this.acabadosOld = this.acabados;
                    }
                    var personas = this.acabados;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
                            if (persona[propiedad] != null) {
                                if (
                                    persona[propiedad]
                                        .toString()
                                        .toLowerCase()
                                        .indexOf(dato) !== -1
                                ) {
                                    return true;
                                }
                            }
                        }
                        return false;
                    });
                    this.acabados = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_acabados", 25);
                    break;
                default:
                    break;
            }
        },

        ListarPerfiles(){
            this.perfiles = [];
            this.perfiles = this.perfilesMain;
            this.tablaSeleccionada = "1";
            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "block");
            $("#tab_vidrios").css("display", "none");
            $("#tab_accesorios").css("display", "none");
            $("#tab_acabados").css("display", "none");
            $("#table_perfiles").css("visibility", "visible");
        },

        ListarVidrios(){
            this.vidrios = [];
            this.vidrios = this.vidriosMain;
            this.tablaSeleccionada = "2";
            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "none");
            $("#tab_vidrios").css("display", "block");
            $("#tab_accesorios").css("display", "none");
            $("#tab_acabados").css("display", "none");
            $("#table_vidrios").css("visibility", "visible");
        },

        ListarAccesorios(){
            this.accesorios = [];
            this.accesorios = this.accesoriosMain;
            this.tablaSeleccionada = "3";
            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "none");
            $("#tab_vidrios").css("display", "none");
            $("#tab_accesorios").css("display", "block");
            $("#tab_acabados").css("display", "none");
            $("#table_accesorios").css("visibility", "visible");
        },

        ListarAcabados(){
            this.acabados = [];
            this.acabados = this.acabadosMain;
            this.tablaSeleccionada = "4";
            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "none");
            $("#tab_vidrios").css("display", "none");
            $("#tab_accesorios").css("display", "none");
            $("#tab_acabados").css("display", "block");
            $("#table_acabados").css("visibility", "visible");
        },

        Listar() {
            if ($.fn.dataTable.isDataTable("#table_accesorios")) {
                var table = $("#table_accesorios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#table_acabados")) {
                var table = $("#table_acabados").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#table_vidrios")) {
                var table = $("#table_vidrios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#table_perfiles")) {
                var table = $("#table_perfiles").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarMateriales", null, [
                (respuesta) => {
                    console.log(this.tablaSeleccionada);
                    
                    console.log(respuesta);
                    this.perfiles = respuesta.perfiles;
                    this.vidrios = respuesta.vidrios;
                    this.accesorios = respuesta.accesorios;
                    this.acabados = respuesta.acabados;

                    this.perfilesMain = respuesta.perfiles;
                    this.vidriosMain = respuesta.vidrios;
                    this.accesoriosMain = respuesta.accesorios;
                    this.acabadosMain = respuesta.acabados;
                    if (
                        this.perfiles.length > 0 ||
                        this.perfiles.length == 0 ||
                        this.vidrios.length > 0 ||
                        this.vidrios.length == 0 ||
                        this.accesorios.length > 0 ||
                        this.accesorios.length == 0 ||
                        this.acabados.length > 0 ||
                        this.acabados.length == 0
                    ) {
                        setTimeout(() => {
                            $("#layout-wrapper").css("display", "");
                            $("#cargando-skala").css("display", "none");
                        }, 1000);
                    }

                    if (this.tablaSeleccionada == "1") {
                        this.ListarPerfiles();
                    }
                    if (this.tablaSeleccionada == "2") {
                        this.ListarVidrios();   
                    }
                    if (this.tablaSeleccionada == "3") {
                        this.ListarAccesorios();
                    }
                    if (this.tablaSeleccionada == "4") {
                        this.ListarAcabados();
                    }
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion(
                            "table_accesorios",
                            25
                        );
                    });
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion(
                            "table_acabados",
                            25
                        );
                    });
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion(
                        "table_vidrios",
                        25
                        );
                    });
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion(
                        "table_perfiles",
                        25
                        );
                    });
                },
            ]);
        },

        AbrirModal(){
            $("#exampleModalImportar").modal("show");
            this.inicializarDropzone();
        },

        inicializarDropzone() {
            const dropzoneElement = document.querySelector(".dropzoneAdjunto");
        
            if (dropzoneElement.dropzone) {
              dropzoneElement.dropzone.destroy(); // evitar múltiples inicializaciones
            }
        
            const myDropzone = new Dropzone(dropzoneElement, {
                url: "/ruta/dummy", // No se usa si no estás subiendo aquí
                autoProcessQueue: false,
                addRemoveLinks: false,
                dictDefaultMessage: "Arrastra los archivos o haz clic aquí",
                previewsContainer: false,
                init: function () {
                    this.on("addedfile", (file) => {
                        this.vueInstance.registro = file; // guardamos el archivo
                        this.vueInstance.archivoNombre = file.name;
                        console.log("Archivo agregado:", file.name);
                    });
                }
            });

            // Guardar referencia al componente Vue
            myDropzone.vueInstance = this;
        },

        CerrarModal(){
            this.EliminarArchivo();
        },

        mostrarResultadosPerfiles(){
            $("#tabla_perfiles").css("display", "");
            $("#tabla_accesorios").css("display", "none");
            $("#tabla_vidrios").css("display", "none");
            $("#tabla_acabados").css("display", "none");

            if ($.fn.dataTable.isDataTable("#tabla_perfiles")) {
                var table = $("#tabla_perfiles").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_accesorios")) {
                var table = $("#tabla_accesorios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_vidrios")) {
                var table = $("#tabla_vidrios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_acabados")) {
                var table = $("#tabla_acabados").DataTable();
                table.destroy();
            }

            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "tabla_perfiles",
                    10
                );
            });
        },

        mostrarResultadosAccesorios(){
            $("#tabla_perfiles").css("display", "none");
            $("#tabla_accesorios").css("display", "");
            $("#tabla_vidrios").css("display", "none");
            $("#tabla_acabados").css("display", "none");

            if ($.fn.dataTable.isDataTable("#tabla_perfiles")) {
                var table = $("#tabla_perfiles").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_accesorios")) {
                var table = $("#tabla_accesorios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_vidrios")) {
                var table = $("#tabla_vidrios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_acabados")) {
                var table = $("#tabla_acabados").DataTable();
                table.destroy();
            }
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "tabla_accesorios",
                    10
                );
            });
        },

        mostrarResultadosVidrios(){
            $("#tabla_perfiles").css("display", "none");
            $("#tabla_accesorios").css("display", "none");
            $("#tabla_vidrios").css("display", "");
            $("#tabla_acabados").css("display", "none");

            if ($.fn.dataTable.isDataTable("#tabla_perfiles")) {
                var table = $("#tabla_perfiles").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_accesorios")) {
                var table = $("#tabla_accesorios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_vidrios")) {
                var table = $("#tabla_vidrios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_acabados")) {
                var table = $("#tabla_acabados").DataTable();
                table.destroy();
            }
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "tabla_vidrios",
                    10
                );
            });
        },

        mostrarResultadosAcabados(){
            $("#tabla_perfiles").css("display", "none");
            $("#tabla_accesorios").css("display", "none");
            $("#tabla_vidrios").css("display", "none");
            $("#tabla_acabados").css("display", "");

            if ($.fn.dataTable.isDataTable("#tabla_perfiles")) {
                var table = $("#tabla_perfiles").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_accesorios")) {
                var table = $("#tabla_accesorios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_vidrios")) {
                var table = $("#tabla_vidrios").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_acabados")) {
                var table = $("#tabla_acabados").DataTable();
                table.destroy();
            }
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "tabla_acabados",
                    10
                );
            });
        },

        determinarTablaInicial() {
             // Definir el orden de prioridad
            const tablas = [
                { contador: this.contadorPerfiles, funcion: this.mostrarResultadosPerfiles },
                { contador: this.contadorAccesorios, funcion: this.mostrarResultadosAccesorios },
                { contador: this.contadorVidrios, funcion: this.mostrarResultadosVidrios },
                { contador: this.contadorAcabados, funcion: this.mostrarResultadosAcabados }
            ];

            const primeraConDatos = tablas.find(t => t.contador > 0);

            if (primeraConDatos) {
                primeraConDatos.funcion();
            } else {
                $("#tabla_perfiles, #tabla_accesorios, #tabla_vidrios, #tabla_acabados").hide();
            }
        },

        formatoMoneda(valor) {
            if (valor == null || valor === '' || isNaN(valor)) return 'N/A';
            return new Intl.NumberFormat('es-CO', {
                style: 'currency',
                currency: 'COP',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(valor);
        },

        formatoDecimal(valor) {
            if (valor == null || valor === '' || isNaN(valor)) return 'N/A';
            return parseFloat(valor).toFixed(2);
        },

        ListarArchivosContrato() {
            const file = this.registro;
        
            if (!file) {
                console.warn("No hay archivo seleccionado");
                return;
            }

            const formData = new FormData();
            formData.append("archivo", file);

            formData.append("isAllSelected", this.isAllSelected ? "1" : "0");
            formData.append("perfiles", this.isSelected.perfiles ? "1" : "0");
            formData.append("vidrios", this.isSelected.vidrios ? "1" : "0");
            formData.append("accesorios", this.isSelected.accesorios ? "1" : "0");
            formData.append("acabados", this.isSelected.acabados ? "1" : "0");

            Swal.fire({
                title: 'Cargando...',
                text: 'Espere mientras se procesa el archivo',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            fetch("/ImportarMateriales", {
                method: "POST",
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            
            .then(data => {
                Swal.close();
                if (data.Tipo == "success") {
                    Swal.fire({
                        icon: 'success',
                        title: 'Exito',
                        text: 'Datos importados correctamente',
                        timer: 1500
                    });

                    const toArray = (v) => Array.isArray(v) ? v : [];

                    const perfilesNuevos = toArray(data.nuevos_perfiles);
                    const perfilesActualizados = toArray(data.actualizados_perfiles);

                    this.lista_perfiles = [
                        ...perfilesNuevos.map(a => ({ ...a, estado: 'nuevo' })),
                        ...perfilesActualizados.map(a => ({ ...a, estado: 'actualizado' }))
                    ];

                    this.contadorPerfiles = this.lista_perfiles.length;

                    const accesoriosNuevos = toArray(data.nuevos_accesorios);
                    const accesoriosActualizados = toArray(data.actualizados_accesorios);

                    this.lista_accesorios = [
                        ...accesoriosNuevos.map(a => ({ ...a, estado: 'nuevo' })),
                        ...accesoriosActualizados.map(a => ({ ...a, estado: 'actualizado' }))
                    ];

                    this.contadorAccesorios = this.lista_accesorios.length;

                    const vidriosNuevos = toArray(data.nuevos_vidrios);
                    const vidriosActualizados = toArray(data.actualizados_vidrios);

                    this.lista_vidrios = [
                        ...vidriosNuevos.map(a => ({ ...a, estado: 'nuevo' })),
                        ...vidriosActualizados.map(a => ({ ...a, estado: 'actualizado' }))
                    ];

                    this.contadorVidrios = this.lista_vidrios.length;

                    const acabadosNuevos = toArray(data.nuevos_acabados);
                    const acabadosActualizados = toArray(data.actualizados_acabados);

                    this.lista_acabados = [
                        ...acabadosNuevos.map(a => ({ ...a, estado: 'nuevo' })),
                        ...acabadosActualizados.map(a => ({ ...a, estado: 'actualizado' }))
                    ];

                    this.contadorAcabados = this.lista_acabados.length;

                    const totalRegistros = this.contadorPerfiles + this.contadorAccesorios + this.contadorVidrios + this.contadorAcabados;

                    if (totalRegistros === 0) {
                        const modalElement = document.getElementById('exampleModalImportar');
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) modal.hide();
                        Swal.fire({
                            icon: 'info',
                            title: 'Sin registros nuevos',
                            text: 'No hay registros nuevos que mostrar',
                            timer: 2500
                        });
                        this.Listar();
                    } else {
                        const modalElement = document.getElementById('exampleModalImportar');
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) modal.hide();
                        this.determinarTablaInicial();
                        const modalInfo = new bootstrap.Modal(document.getElementById('modalImportados'));
                        modalInfo.show();
                        this.Listar();
                    }
                }

                if (data.Tipo == "error") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.Respuesta,
                    timer: 1500
                    });
                }

                if (data.Tipo == "error_faltantes") {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        html: `
                            <p>${data.Respuesta}</p>
                                <ul style="text-align:left;">
                                    ${data.faltantes.map(f => `<li>${f}</li>`).join("")}
                                </ul>
                            `,
                        timer: 1500
                    });
                }
            })
            .catch(error => {
                console.log(error);
                
                Swal.close(); // Cerrar el spinner
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Ocurrió un error en la importación',
                timer: 1500
                });
            });
        },

        EliminarArchivo() {
            this.registro = null;
            this.archivoNombre = null;
            if (this.dropzone && this.dropzone.files.length) {
              this.dropzone.removeAllFiles(true); // Elimina todos los archivos internamente de Dropzone
            }
        },

        SeleccionarPerfil(id){
            this.registroPerfil.codigo = ""
            this.registroPerfil.referencia=""
            this.registroPerfil.serie= ""
            this.registroPerfil.descripcion="" 
            this.registroPerfil.kg=""
            this.registroPerfil.perimetro= ""
            this.registroPerfil.precio_crudo= ""
            this.registroPerfil.precio_final= ""
            this.registroPerfil.precio_pintura= ""
            console.log(id);
            
            $("#exampleModalPerfiles").modal("show");
            vue_global.ajax_peticion("MostrarPerfil", id, [
                (respuesta) => {
                    this.registroPerfil.codigo = respuesta.perfil.codigo;
                    this.registroPerfil.referencia= respuesta.perfil.referencia;
                    this.registroPerfil.serie= respuesta.perfil.serie;
                    this.registroPerfil.descripcion= respuesta.perfil.descripcion;
                    this.registroPerfil.kg= respuesta.perfil.kg;
                    this.registroPerfil.perimetro= respuesta.perfil.perimetro;
                    this.registroPerfil.precio_crudo= respuesta.perfil.precio_crudo;
                    this.registroPerfil.precio_final= respuesta.perfil.precio_final;
                    this.registroPerfil.precio_pintura= respuesta.perfil.precio_pintura;    
                },
            ]);

        },

        SeleccionarVidrio(id){
            this.registroVidrio.codigo = ""
            this.registroVidrio.tratamiento=""
            this.registroVidrio.descripcion="" 
            this.registroVidrio.color=""
            this.registroVidrio.tipo= ""
            this.registroVidrio.valorM2= ""
            this.registroVidrio.ruptura= ""
            this.registroVidrio.variacion= ""
            this.registroVidrio.total_m2= ""
            console.log(id);
            
            $("#exampleModalVidrios").modal("show");
            vue_global.ajax_peticion("MostrarVidrio", id, [
                (respuesta) => {
                    console.log(respuesta);
                    
                    this.registroVidrio.codigo = respuesta.vidrio.codigo;
                    this.registroVidrio.tratamiento= respuesta.vidrio.tratamiento;
                    // this.registroVidrio.serie= respuesta.vidrio.serie;
                    this.registroVidrio.descripcion= respuesta.vidrio.descripcion;
                    this.registroVidrio.color= respuesta.vidrio.color;
                    this.registroVidrio.tipo= respuesta.vidrio.tipo;
                    this.registroVidrio.valorM2= respuesta.vidrio.valorM2;
                    this.registroVidrio.ruptura= respuesta.vidrio.porcentaje_ruptura;
                    this.registroVidrio.variacion= respuesta.vidrio.porcentaje_variacion;    
                    this.registroVidrio.total_m2= respuesta.vidrio.total_m2;    
                },
            ]);
        },

        SeleccionarAccesorio(id){
            this.registroAccesorio.codigo = ""
            this.registroAccesorio.descripcion="" 
            this.registroAccesorio.referencia=""
            this.registroAccesorio.serie=""
            this.registroAccesorio.categoria= ""
            this.registroAccesorio.unidad= ""
            this.registroAccesorio.precio_und= ""
            console.log(id);
            
            $("#exampleModalAccesorios").modal("show");
            vue_global.ajax_peticion("MostrarAccesorio", id, [
                (respuesta) => {
                    console.log(respuesta);
                    this.registroAccesorio.codigo = respuesta.accesorio.codigo;
                    this.registroAccesorio.descripcion=respuesta.accesorio.descripcion;
                    this.registroAccesorio.referencia=respuesta.accesorio.referencia;
                    this.registroAccesorio.serie=respuesta.accesorio.serie;
                    this.registroAccesorio.categoria= respuesta.accesorio.categoria;
                    this.registroAccesorio.unidad= respuesta.accesorio.unidad;
                    this.registroAccesorio.precio_und=respuesta.accesorio.precio_und;
                },
            ]);
        },

        SeleccionarAcabado(id){
            this.registroAcabado.codigo = ""
            this.registroAcabado.descripcion="" 
            this.registroAcabado.tratamiento_fppro=""
            this.registroAcabado.observaciones=""
            this.registroAcabado.proveedor= ""
            this.registroAcabado.codigo_proveedor= ""
            this.registroAcabado.tipo= ""
            console.log(id);
            
            $("#exampleModalAcabados").modal("show");
            vue_global.ajax_peticion("MostrarAcabado", id, [
                (respuesta) => {
                    console.log(respuesta);
                    this.registroAcabado.codigo = respuesta.acabado.codigo;
                    this.registroAcabado.descripcion=respuesta.acabado.descripcion;
                    this.registroAcabado.tratamiento_fppro=respuesta.acabado.tratamiento_fppro;
                    this.registroAcabado.observaciones=respuesta.acabado.observaciones;
                    this.registroAcabado.proveedor=respuesta.acabado.proveedor;
                    this.registroAcabado.codigo_proveedor= respuesta.acabado.codigo_proveedor;
                    this.registroAcabado.tipo=respuesta.acabado.tipo;
                },
            ]);
        },

        async SynologyTest() {
            try {
                const myHeaders = new Headers();
                myHeaders.append("Accept", "application/json");
                myHeaders.append("Cookie", "did=Zobj7p_noToiKgJSTUXS9hNtmKMagsMW6Ng1rlvrDEvBSfJBt7z8YCCIz3Ur8_1_nRzBVb2vw4D4J77jQo1J_Q");

                const requestOptions = {
                    method: "GET",
                    headers: myHeaders,
                    redirect: "follow"
                };

                // const response = await fetch("https://rickandmortyapi.com/api/character/90", requestOptions);
                const response = await fetch("https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all", requestOptions);
                const result = await response.json();

                console.log(result);
                
                return result;

            } catch (error) {
                console.log("error", error);
            }
        }
    },
    mounted() {
        this.Listar();
    },
}); 