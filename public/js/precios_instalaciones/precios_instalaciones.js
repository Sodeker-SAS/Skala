var vue_precios_instalaciones = new Vue({
    el: "#app",
    data: {
        listasPrecios: [],
        listasPreciosold: [],
        registro: {
            id: "",
            ids_municipios: [],
            fecha_inicio: "",
            fecha_fin: "",
            estado: true,
        },
        registroRecargos: {
            id: "",
            id_precios_instalaciones: "",
            descripcion: "",
            porcentaje: "",
            estado: 1,
            item: "",
            codigo_sap: "",
        },
        btnMostrar: "",
        btnMostrarRecargo: "",
        mostrarRecargo: false,
        recargos: [],
        municipios: [],
        items_sap: [],
        items_sapold: [],
        items_sap_seleccionados: [],
        precios_instalaciones_lines: [],
        ajuste_porcentual: '',
    },
    methods: {
        ListarDatosIniciales() {
            if ($.fn.dataTable.isDataTable("#tabla_precios_instalaciones_lines")) {
                let table = $("#tabla_precios_instalaciones_lines").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarDatosIniciales", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.municipios = respuesta.municipios;
                        this.items_sap = respuesta.items_sap;
                        this.items_sapold = respuesta.items_sap;
                        vue_global.ajax_datatable_peticion("tabla_precios_instalaciones_lines");
                    }
                },
            ]);
        },
        async Nuevo() {
            if ($.fn.dataTable.isDataTable("#tabla_precios_instalaciones_lines")) {
                let table = $("#tabla_precios_instalaciones_lines").DataTable();
                table.destroy();
            }
            if ($.fn.dataTable.isDataTable("#tabla_recargos")) {
                let table = $("#tabla_recargos").DataTable();
                table.destroy();
            }
            this.VaciarCampos();
            this.btnMostrar = "Nuevo";
            this.NavPrecios();
            await this.CrearIdListadoPrecios(); // Esperar a que se genere el ID
            // setTimeout(() => {
                // let tbody = document.querySelector("#tabla_recargos tbody");
                // tbody.innerHTML = "";
            // }, 500);
            $("#div_detalle").css("display", "");
            $("#barraSuperior").css("display", "");
            $("#div_main").css("display", "none");
            $(".accion").prop("disabled", false);
            vue_global.ajax_datatable_peticion("tabla_precios_instalaciones_lines");
        },
        VaciarCampos() {
            this.registro.id = "";
            this.registro.nombre = "";
            this.registro.descripcion = "";
            this.registro.ids_municipios = "";
            this.registro.fecha_inicio = "";
            this.registro.fecha_fin = "";
            this.ajuste_porcentual= '';
            this.registro.estado = true;
            $("#sel_municipios").val(0).trigger('change');
            $("#sel_fecha_inicio").val("").trigger('change');
            $("#sel_fecha_fin").val("").trigger('change');
            $("#sel_tipo").val(0).trigger('change');
            this.recargos = [];
            this.precios_instalaciones_lines = [];
        },
        // CrearIdListadoPrecios(){
        //     vue_global.ajax_peticion("CrearIdListadoPrecios", null, [
        //         (respuesta) => {
        //             if (respuesta.Tipo == "success") {
        //                 this.registro.id = respuesta.idCreacion;
        //                 console.log('id', this.registro.id, respuesta.idCreacion);
        //             }
        //         },
        //     ]);
        // },
        async CrearIdListadoPrecios() {
            return new Promise((resolve) => {
                vue_global.ajax_peticion("CrearIdListadoPrecios", null, [
                    async (respuesta) => {
                        if (respuesta.Tipo === "success") {
                            this.registro.id = respuesta.idCreacion;
                            // console.log('ID generado:', this.registro.id, respuesta.idCreacion);
                        }
                        resolve(); // Indicar que ya terminó
                    }
                ]);
            });
        },
        Cancelar(){
            if(this.btnMostrar == "Nuevo"){
                this.EliminarListaPrecios(this.registro.id);
            }else{
                $("#div_detalle").css("display", "none");
                $("#barraSuperior").css("display", "none");
                $("#div_main").css("display", "");
            }
        },
        GuardarListaPrecios() {
            let estado = this.registro.estado == true ? 1 : 0;
            let fecha_inicio = $("#sel_fecha_inicio").val();
            let fecha_fin = $("#sel_fecha_fin").val();
            let ids_municipios = $("#sel_municipios").val();
            let tipo = $('#sel_tipo').val();
            this.registro.ids_municipios = ids_municipios;

            this.registro.fecha_inicio = this.ConvertirFecha(fecha_inicio);
            this.registro.fecha_fin = this.ConvertirFecha(fecha_fin);
            if(this.registro.nombre == "" || this.registro.nombre == null || this.registro.nombre == undefined){
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Nombre",
                });
                return false;
            }
            if (this.registro.ids_municipios == "" || this.registro.ids_municipios == null || this.registro.ids_municipios == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Municipio",
                });
                return false;
            }
            if (tipo == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Tipo",
                });
                return false;
            }
            if (this.registro.fecha_inicio == "" || this.registro.fecha_inicio == null || this.registro.fecha_inicio == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Fecha de Inicio",
                });
                return false;
            }
            if (this.registro.fecha_fin == "" || this.registro.fecha_fin == null || this.registro.fecha_fin == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Fecha de Fin",
                });
                return false;
            }
            if (this.precios_instalaciones_lines.length == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Items Sap",
                });
                return false;
            }
            for (const lista of this.precios_instalaciones_lines) {
                if (lista.valor == '' || lista.valor == null) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: `Por favor, Ingrese valor al item: ${lista.codigo_sap}`,
                    });
                    return false;
                }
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
                    title: "¿Está seguro que desea guardar esta Lista de Precios?",
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: this.registro.id,
                            tipo: tipo,
                            ids_municipios: this.registro.ids_municipios,
                            descripcion: this.registro.descripcion,
                            nombre: this.registro.nombre,
                            fecha_inicio: this.registro.fecha_inicio,
                            fecha_fin: this.registro.fecha_fin,
                            estado: estado,
                            precios_instalaciones_lines: this.precios_instalaciones_lines,
                        };
                        vue_global.ajax_peticion("GuardarListaPrecios", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    this.ListarListasPrecios();
                                    // this.VaciarCampos();
                                    $("#div_detalle").css("display", "none");
                                    $("#barraSuperior").css("display", "none");
                                    $("#div_main").css("display", "");
                                }
                            },
                        ]);
                    }
                });
        },
        DuplicarListaPrecios(id){
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
                });
                swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea duplicar esta Lista de Precios?",
                    text: "Se creará otra Lista de Precios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, duplicar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion("DuplicarListaPrecios", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 2000
                                })
                                if (respuesta.Tipo == "success") {
                                    this.ListarListasPrecios();
                                }
                            },
                        ]);
                    }
                });
        },
        ConvertirFecha(fechaOriginal) {
            if (!fechaOriginal) {
                return ""; // Si la fecha es nula o vacía, devolver cadena vacía
            }

            // Comprobar si el formato es YYYY-MM-DD
            if (/^\d{4}-\d{2}-\d{2}$/.test(fechaOriginal)) {
                return fechaOriginal; // Ya está en el formato correcto
            }

            // Comprobar si el formato es DD MMM, YYYY
            var partesFecha = fechaOriginal.split(" ");
            if (partesFecha.length !== 3) {
                return ""; // Formato incorrecto
            }

            var dia = partesFecha[0].padStart(2, "0");
            var mes = partesFecha[1].substring(0, 3).toLowerCase(); // Convertir a minúsculas y tomar los primeros 3 caracteres
            var año = partesFecha[2].replace(',', '');

            var meses = {
                "ene": "01",
                "feb": "02",
                "mar": "03",
                "abr": "04",
                "may": "05",
                "jun": "06",
                "jul": "07",
                "ago": "08",
                "sep": "09",
                "oct": "10",
                "nov": "11",
                "dic": "12"
            };

            // Asegurarse de que el mes abreviado es válido
            if (!meses[mes.substring(0, 3)]) {
                return ""; // Formato incorrecto
            }

            mes = meses[mes.substring(0, 3)];
            var fechaFormateada = `${año}-${mes}-${dia}`;
            return fechaFormateada;
        },
        ListarListasPrecios() {
            this.listasPrecios = [];
            if ($.fn.dataTable.isDataTable("#tabla_listas_precios")) {
                let table = $("#tabla_listas_precios").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarListasPrecios", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.listasPrecios = respuesta.precios_instalaciones;
                        this.listasPreciosold = respuesta.precios_instalaciones;
                        $("#tabla_listas_precios").css("visibility", "visible");
                        this.$nextTick(() => {
                            $("#tabla_listas_precios").DataTable({
                                searching: false,
                                destroy: true,

                                bLengthChange: false,
                                bInfo: false,
                                bFilter: true,
                                order: [],

                                language: {
                                    decimal: "",
                                    emptyTable: "No hay información",
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                                    infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
                                    infoFiltered:
                                        "(Filtrado de _MAX_ total entradas)",
                                    infoPostFix: "",
                                    thousands: ",",
                                    lengthMenu: "Mostrar _MENU_ Entradas",
                                    loadingRecords: "Cargando...",
                                    processing: "Procesando...",
                                    search: "Buscar:",
                                    zeroRecords: "Sin resultados encontrados",
                                    paginate: {
                                        first: "Primero",
                                        last: "Ultimo",
                                        next: "Siguiente",
                                        previous: "Anterior",
                                    },
                            },
                            });
                        });
                    }
                },
            ]);
        },
        MostrarListaPrecios(id,accion) {
            if ($.fn.dataTable.isDataTable("#tabla_precios_instalaciones_lines")) {
                let table = $("#tabla_precios_instalaciones_lines").DataTable();
                table.destroy();
            }
            let registro = {
                id: id,
            };
            this.btnMostrar = accion;
            this.NavPrecios();
            this.VaciarCampos();
            // this.precios_instalacion_lines = [];
            vue_global.ajax_peticion("MostrarListaPrecios", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.precios_instalaciones_lines = respuesta.precios_instalacion_lines;
                        for (let key in respuesta.precios_instalaciones) {
                            if (respuesta.precios_instalaciones.hasOwnProperty(key)) {
                                this.registro[key] = respuesta.precios_instalaciones[key];
                            }
                        }
                        this.registro.estado = respuesta.precios_instalaciones.estado == 1 ? true : false;
                        $("#sel_municipios").val(respuesta.precios_instalaciones.ids_municipios).trigger('change');
                        $("#sel_tipo").val(respuesta.precios_instalaciones.tipo).trigger('change');
                        $("#sel_fecha_inicio").val(this.FormatearFecha(respuesta.precios_instalaciones.fecha_inicio)).trigger('change');
                        $("#sel_fecha_fin").val(this.FormatearFecha(respuesta.precios_instalaciones.fecha_fin)).trigger('change');
                        this.$nextTick(() => {
                            this.ListarRecargos();
                            $("#div_detalle").css("display", "");
                            $("#div_main").css("display", "none");
                            switch (accion) {
                                case "Editar":
                                    $("#barraSuperior").css("display", "");
                                    $(".accion").prop("disabled", false);
                                break;
                                case "Ver":
                                    $("#barraSuperior").css("display", "none");
                                    $(".accion").prop("disabled", true);
                                break;
                            };
                            this.precios_instalaciones_lines.forEach(item => {
                                $("#txt_valor" + item.id).val(this.FormatoMilesDecimales(item.valor));
                                // $("#txt_valor" + item.id).val(item.valor);
                            });
                            vue_global.numeralFormatting('.formato-miles');
                            vue_global.ajax_datatable_peticion("tabla_precios_instalaciones_lines");
                        });
                    }
                },
            ]);
        },
        FormatearFecha(fecha) {
            if (!fecha) {
                return '';
            }
            let meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
            let partesFecha = fecha.split('-'); // Dividir la fecha en partes [año, mes, día]
            let dia = partesFecha[2]; // Obtener el día
            let mes = meses[parseInt(partesFecha[1]) - 1]; // Obtener el mes (restar 1 porque los meses van de 0 a 11)
            let año = partesFecha[0]; // Obtener el año
            return dia + ' ' + mes + ' ' + año;
        },
        EliminarListaPrecios(id){
            let registro = {
                id: id,
            };
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
                });
                swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar este registro?",
                    text: "El registro se eliminara permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("EliminarListaPrecios", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    this.ListarListasPrecios();
                                    $("#div_detalle").css("display", "none");
                                    $("#barraSuperior").css("display", "none");
                                    $("#div_main").css("display", "");
                                }
                            },
                        ]);
                    }
                }
            );
        },
        InactivarListaPrecios(id){
            let registro = {
                id: id,
            };
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
                });
                swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea inactivar esta Lista de Precios?",
                    text: "El registro se inactivará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, inactivar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("InactivarListaPrecios", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    this.ListarListasPrecios();
                                    $("#div_detalle").css("display", "none");
                                    $("#barraSuperior").css("display", "none");
                                    $("#div_main").css("display", "");
                                }
                            },
                        ]);
                    }
                }
            );
        },
        FormatoNumeros(numero){
            return vue_global.formatear_numeros(numero);
        },
        BusquedaTable() {
            let dato = $("#txt_busqueda").val().toLowerCase();
            if (dato == "") {
                this.listasPrecios = this.listasPreciosold;
                this.IniciarTabla("tabla_listas_precios");
                return false;
            }
            if (this.listasPreciosold.length == 0) {
                this.listasPreciosold = this.listasPrecios;
            }
            let personas = this.listasPreciosold;
            let personasFiltradas = $.grep(personas, function (persona) {
                for (let propiedad in persona) {
                    if (persona[propiedad] != null) {
                        if (
                            persona[propiedad].toString().toLowerCase().indexOf(dato) !== -1
                            ) {
                    return true;
                }
            }
                }
                return false;
            });
            this.listasPrecios = personasFiltradas;
            this.IniciarTabla("tabla_listas_precios");
        },
        IniciarTabla(idtabla) {
            if ($.fn.dataTable.isDataTable("#" + idtabla)) {
                let table = $("#" + idtabla).DataTable();
                table.destroy();
            }
            this.$nextTick(() => {
                $("#" + idtabla).dataTable({
                    searching: false,
                destroy: true,
                bLengthChange: false,
                bInfo: false,
                bFilter: true,
                order: [],
                language: {
                    decimal: "",
                    emptyTable: "No hay información",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                    infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
                    infoFiltered: "(Filtrado de _MAX_ total entradas)",
                    infoPostFix: "",
                    thousands: ",",
                    lengthMenu: "Mostrar _MENU_ Entradas",
                    loadingRecords: "Cargando...",
                    processing: "Procesando...",
                    search: "Buscar:",
                    zeroRecords: "Sin resultados encontrados",
                    paginate: {
                        first: "Primero",
                        last: "Ultimo",
                        next: "Siguiente",
                        previous: "Anterior",
                    },
                },
                });
            });
        },
        FiltrarTablaPorEstado() {
            let estado = $("#sel_search_estado_table").val();
            if (estado == "") {
                this.listasPrecios = this.listasPreciosold;
                this.IniciarTabla("tabla_listas_precios");
                return false;
            }
            let personas = this.listasPreciosold;
            let personasFiltradas = $.grep(personas, function (persona) {
                if (persona.estado == estado) {
                    return true;
                }
                return false;
            });
            this.listasPrecios = personasFiltradas;
            this.IniciarTabla("tabla_listas_precios");
        },
        NavPrecios() {
            this.mostrarRecargo = false;
            $("#table_precios").css("display", "");
            $("#table_recargos").css("display", "none");
        },
        NavRecargos() {
            this.mostrarRecargo = true;
            $("#table_precios").css("display", "none");
            $("#table_recargos").css("display", "");
        },
        NuevoRecargo(){
            $("#modal_recargos").modal("show");
            $(".accionRecargo").prop("disabled", false);
            this.btnMostrarRecargo = "Nuevo";
            this.VaciarCamposRecargos();
        },
        VaciarCamposRecargos(){
            this.registroRecargos.id = '';
            this.registroRecargos.item = '';
            this.registroRecargos.codigo_sap = '';
            this.registroRecargos.descripcion = '';
            this.registroRecargos.porcentaje = '';
            this.registroRecargos.estado = 1;
            $("#sel_estado_recargos").val(1).trigger('change');
        },
        GuardarRecargo(){
            let estado = $("#sel_estado_recargos").val();
            if(this.registroRecargos.item == "" || this.registroRecargos.item == null || this.registroRecargos.item == undefined){
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Item",
                });
                return false;
            }
            if(this.registroRecargos.codigo_sap == "" || this.registroRecargos.codigo_sap == null || this.registroRecargos.codigo_sap == undefined){
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Código SAP",
                });
                return false;
            }
            if (this.registroRecargos.descripcion == "" || this.registroRecargos.descripcion == null || this.registroRecargos.descripcion == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Descripción",
                });
                return false;
            }
            if (this.registroRecargos.porcentaje == "" || this.registroRecargos.porcentaje == null || this.registroRecargos.porcentaje == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Porcentaje",
                });
                return false;
            }
            let registro = {
                id_precios_instalaciones: this.registro.id,
                descripcion: this.registroRecargos.descripcion,
                porcentaje: this.registroRecargos.porcentaje,
                estado: estado,
                item: this.registroRecargos.item,
                codigo_sap: this.registroRecargos.codigo_sap,
            };
            vue_global.ajax_peticion("GuardarRecargo", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500
                    })
                    if (respuesta.Tipo == "success") {
                        $("#modal_recargos").modal("hide");
                        this.ListarRecargos();
                    }
                },
            ]);
        },
        ListarRecargos(){
            let registro = {
                id_precios_instalaciones: this.registro.id,
            };
            if ($.fn.dataTable.isDataTable("#tabla_recargos")) {
                let table = $("#tabla_recargos").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarRecargos", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.recargos = respuesta.precios_instalaciones_recargos;
                            this.$nextTick(() => {
                                $("#tabla_recargos").DataTable({
                                searching: false,
                                destroy: true,
                                // bPaginate: false,
                                bLengthChange: false,
                                bInfo: false,
                                bFilter: true,
                                order: [],
                                language: {
                                    decimal: "",
                                    emptyTable: "No hay información",
                                    info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                                    infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
                                    infoFiltered: "(Filtrado de _MAX_ total entradas)",
                                    infoPostFix: "",
                                    thousands: ",",
                                    lengthMenu: "Mostrar _MENU_ Entradas",
                                    loadingRecords: "Cargando...",
                                    processing: "Procesando...",
                                    search: "Buscar:",
                                    zeroRecords: "Sin resultados encontrados",
                                    paginate: {
                                        first: "Primero",
                                        last: "Ultimo",
                                        next: "Siguiente",
                                        previous: "Anterior",
                                    },
                                },
                            });
                        });
                    }
                }
            ]);
        },
        MostrarRecargo(id, accion){
            let registro = {
                id: id,
            };
            this.btnMostrarRecargo = accion;
            vue_global.ajax_peticion("MostrarRecargo", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        for (let key in respuesta.precios_instalaciones_recargos) {
                            if (respuesta.precios_instalaciones_recargos.hasOwnProperty(key)) {
                                this.registroRecargos[key] = respuesta.precios_instalaciones_recargos[key];
                            }
                        }
                        $("#sel_estado_recargos").val(respuesta.precios_instalaciones_recargos.estado).trigger('change');
                        this.$nextTick(() => {
                            $("#modal_recargos").modal("show");
                            switch (accion) {
                                case "Editar":
                                    $(".accionRecargo").prop("disabled", false);
                                break;
                                case "Ver":
                                    $(".accionRecargo").prop("disabled", true);
                                break;
                            }
                        });
                    }
                },
            ]);
        },
        ActualizarRecargo(){
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
                });
                swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea actualizar este registro?",
                    text: "El registro tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let estado = $("#sel_estado_recargos").val();
                        this.registroRecargos.estado = estado;
                        if(this.registroRecargos.item == "" || this.registroRecargos.item == null || this.registroRecargos.item == undefined){
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Item",
                            });
                            return false;
                        }
                        if(this.registroRecargos.codigo_sap == "" || this.registroRecargos.codigo_sap == null || this.registroRecargos.codigo_sap == undefined){
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Código SAP",
                            });
                            return false;
                        }
                        if (this.registroRecargos.descripcion == "" || this.registroRecargos.descripcion == null || this.registroRecargos.descripcion == undefined) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Descripción",
                            });
                            return false;
                        }
                        if (this.registroRecargos.porcentaje == "" || this.registroRecargos.porcentaje == null || this.registroRecargos.porcentaje == undefined) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor, Ingrese Porcentaje",
                            });
                            return false;
                        }
                        let registro = {
                            id: this.registroRecargos.id,
                            id_precios_instalaciones: this.registro.id,
                            descripcion: this.registroRecargos.descripcion,
                            porcentaje: this.registroRecargos.porcentaje,
                            estado: estado,
                            item: this.registroRecargos.item,
                            codigo_sap: this.registroRecargos.codigo_sap,
                        };
                        vue_global.ajax_peticion("ActualizarRecargo", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    this.ListarRecargos();
                                    $("#modal_recargos").modal("hide");
                                }
                            },
                        ]);
                    }
                });
        },
        EliminarRecargo(id){
            let registro = {
                id: id,
            };
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
                });
                swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea eliminar este registro?",
                    text: "El registro se eliminara permanentemente",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, eliminar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion("EliminarRecargo", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    this.ListarRecargos();
                                }
                            },
                        ]);
                    }
                }
            );
        },
        NuevoPrecios(){
            this.items_sap_seleccionados = [...this.precios_instalaciones_lines];
            $('#txt_busqueda_items_sap').val("");
            this.BuscarItemsSap();
            $("#modal_precios").modal("show");
            vue_global.ajax_datatable_peticion("tabla_items_sap");
        },
        SeleccionarItemSap(id) {
            if (id === "todos") {
                // Verificar si todos los elementos visibles están seleccionados
                const allVisibleSelected = this.items_sap.every(item =>
                    this.items_sap_seleccionados.some(selectedItem => selectedItem.id === item.id)
                );

                if (allVisibleSelected) {
                    // Si todos los elementos visibles están seleccionados, deseleccionarlos
                    this.items_sap_seleccionados = this.items_sap_seleccionados.filter(selectedItem =>
                        !this.items_sap.some(item => item.id === selectedItem.id)
                    );
                } else {
                    // Si no todos los elementos visibles están seleccionados, seleccionarlos
                    const newSelections = this.items_sap.filter(item =>
                        !this.items_sap_seleccionados.some(selectedItem => selectedItem.id === item.id)
                    );
                    this.items_sap_seleccionados.push(...newSelections);
                }

                // Crear una nueva referencia al array para forzar la reactividad
                this.items_sap_seleccionados = [...this.items_sap_seleccionados];
            } else {
                // Buscar en items_sap y obtener el item seleccionado
                let item = this.items_sap.find(item => item.id == id);
                if (item) {
                    // Verificar si el item ya está en items_sap_seleccionados
                    let index = this.items_sap_seleccionados.findIndex(selectedItem => selectedItem.id == id);
                    if (index === -1) {
                        // Si el item no está en items_sap_seleccionados, lo agrega
                        this.items_sap_seleccionados.push(item);
                    } else {
                        // Si el item ya está en items_sap_seleccionados, lo elimina
                        this.items_sap_seleccionados.splice(index, 1);
                    }
                    // Crear una nueva referencia al array para forzar la reactividad
                    this.items_sap_seleccionados = [...this.items_sap_seleccionados];
                }
            }
        },
        BuscarItemsSap() {
            let dato = $("#txt_busqueda_items_sap").val().toLowerCase();
            if (dato === "") {
                // Restaurar la lista completa
                this.items_sap = this.items_sapold;
            } else {
                if (this.items_sapold.length === 0) {
                    this.items_sapold = [...this.items_sap]; // Guardar la lista original
                }

                let items = this.items_sapold;
                let itemsFiltrados = $.grep(items, function(item) {
                    for (let propiedad in item) {
                        if (item[propiedad] != null) {
                            if (item[propiedad].toString().toLowerCase().indexOf(dato) !== -1) {
                                return true;
                            }
                        }
                    }
                    return false;
                });

                this.items_sap = itemsFiltrados;
            }

            // Llamar a ajax para actualizar la tabla si es necesario
            vue_global.ajax_datatable_peticion("tabla_items_sap");

            // Crear una nueva referencia al array para forzar la reactividad
            this.items_sap = [...this.items_sap];

            // Verificar si todos los elementos filtrados están seleccionados y actualizar el estado del checkbox "todos"
            const allVisibleSelected = this.items_sap.every(item =>
                this.items_sap_seleccionados.some(selectedItem => selectedItem.id === item.id)
            );
            document.getElementById("check").checked = allVisibleSelected; // Actualizar manualmente el checkbox "todos"
        },
        CargarItemsSap() {
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
                });
                swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea guardar este registro?",
                    text: "El registro tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        if ($.fn.dataTable.isDataTable("#tabla_precios_instalaciones_lines")) {
                            let table = $("#tabla_precios_instalaciones_lines").DataTable();
                            table.destroy();
                        }
                        // let itemsSinValor = this.items_sap_seleccionados.filter(item => !item.valor || item.valor.trim() === "");
                        // if (itemsSinValor.length > 0) {
                        //     Swal.fire({
                        //         icon: "warning",
                        //         title: "Alerta",
                        //         text: "Por favor, asegúrese de que todos los items tengan un valor asignado.",
                        //         timer: 3000,
                        //     });
                        //     return false;
                        // }
                        this.precios_instalaciones_lines = this.items_sap_seleccionados;
                        this.$nextTick(()=>{
                            $("#modal_precios").modal("hide");
                            vue_global.numeralFormatting('.formato-miles');
                            vue_global.ajax_datatable_peticion("tabla_precios_instalaciones_lines");
                        });
                    }
                });
        },
        GuardarValorItemsSap(id) {
            // Obtener el valor del campo de entrada
            let valor = $("#txt_valor" + id).val();
            // Eliminar puntos de miles y reemplazar la coma por un punto
            valor = valor.replace(/\./g, '').replace(',', '.');
            // Formatear el valor usando la función global
            let valorFormateado = valor;
            // Buscar y actualizar en items_sap_seleccionados
            let precios_instalaciones_lines = this.precios_instalaciones_lines.find(item => item.id == id);
            if (precios_instalaciones_lines) {
                precios_instalaciones_lines.valor = valorFormateado;
            }

            let itemSeleccionado = this.items_sap_seleccionados.find(item => item.id == id);
            if (itemSeleccionado) {
                itemSeleccionado.valor = valorFormateado;
            }
            // Buscar y actualizar en items_sap
            let itemSap = this.items_sap.find(item => item.id == id);
            if (itemSap) {
                itemSap.valor = valorFormateado;
            }

            // Buscar y actualizar en items_sapold
            let itemSapOld = this.items_sapold.find(item => item.id == id);
            if (itemSapOld) {
                itemSapOld.valor = valorFormateado;
            }
            // Forzar actualización en items_sap_seleccionados
            this.items_sap_seleccionados = [...this.items_sap_seleccionados];
        },
        FormatearValor(valor) {
             // Asegurarse de que valor sea una cadena y eliminar caracteres no numéricos excepto comas
            let numero = valor.toString().replace(/[^\d,]/g, '');

            // Separar la parte entera de la parte decimal
            let partes = numero.split(',');
            let parteEntera = partes[0];
            let parteDecimal = partes.length > 1 ? ',' + partes[1].slice(0, 2) : '';

            // Aplicar formato de separadores de miles (miles de 3 dígitos de derecha a izquierda)
            parteEntera = parteEntera.replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            // Combinar la parte entera y la parte decimal
            return parteEntera + parteDecimal;
        },
        FormatoMilesDecimales(valor) {
            // if (typeof valor !== "number" && typeof valor !== "string") {
            // return ""; // Validar que el valor sea un número o una cadena
            // }

            // let numero = parseFloat(valor); // Convertir el valor a número
            // if (isNaN(numero)) {
            // return ""; // Si no es un número válido, devolver cadena vacía
            // }

            // // Verificar si el número tiene decimales
            // if (numero % 1 === 0) {
            // // Si no tiene decimales, devolver solo la parte entera con formato
            // return numero.toLocaleString("es-ES");
            // }

            // // Si tiene decimales, formatear con separadores de miles y decimales
            // return numero.toLocaleString("es-ES", {
            // minimumFractionDigits: 2,
            // maximumFractionDigits: 2,
            // });
            return vue_global.FormatearNumeroMostrar(valor);
        },
        AbrirModalAjusteValor(){
            this.ajuste_porcentual = '';
            $('#sel_ajuste_masivo').val(0).trigger('change');
            $('#modal_ajuste_valor').modal('show');
        },
        AjusteMasivo() {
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
                    title: `¿Está seguro que desea ${accionAjuste} ${this.ajuste_porcentual}% a cada item?`,
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, guardar!",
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

                    // 3. Aplicar a cada línea
                    for (const line of this.precios_instalaciones_lines) {
                    // Asegurar que valor es numérico
                    const valor = parseFloat(line.valor) || 0;
                    line.valor = (valor * factor).toFixed(2); // redondeo a 2 decimales
                    $('#txt_valor' + line.id).val(this.FormatoMilesDecimales(line.valor));
                    }
                    $('#modal_ajuste_valor').modal('hide');
                    }
                });
        },
    },
    created() {
        // vue_global.numeralFormatting('.formato-miles');
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarDatosIniciales();
        this.ListarListasPrecios();
        $("#sel_estado_recargos").select2({
            dropdownParent: $("#modal_recargos"),
        });
        $(".select2").select2({
            dropdownParent: $("#div_detalle"),
        });
        $("#sel_ajuste_masivo").select2({
            dropdownParent: $("#modal_ajuste_valor"),
        });
        $("#sel_search_estado_table").select2({
            dropdownParent: $("#div_main"),
        });
    },
});
