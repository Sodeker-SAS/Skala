var vue_precios_instalaciones_sap_items= new Vue({
    el: "#app",
    data: {
        registro:{
            item:'',
            codigo_sap:'',
            descripcion:'',
            titulo:'',
            id_categoria:'',
            id_unidad_medida:'',
            estado:'',
        },
        items_sap : [],
        items_sap_old : [],
        categorias : [],
        unidades_medidas : [],
        btnMostrar: '',

    },
    methods: {
        Nuevo() {
            $("#modal_nuevo_items_sap").modal("show");
            $(".accion").prop("disabled", false);
            this.btnMostrar = "Nuevo";
            this.VaciarCampos();
        },
        VaciarCampos() {
            this.registro.item = "";
            this.registro.codigo_sap = "";
            this.registro.descripcion = "";
            this.registro.titulo = "";
            $("#sel_categoria").val(0).trigger("change");
            $("#sel_unidad_medida").val(0).trigger("change");
        },
        ListarDatosInicialesItemsSap() {
            vue_global.ajax_peticion("ListarDatosInicialesItemsSap", null, [
                (respuesta) => {
                    this.categorias = respuesta.categorias;
                    this.unidades_medidas = respuesta.unidades_medidas;
                },
            ]);
        },
        GuardarItemsSap() {
            let id_categoria = $("#sel_categoria").val();
            let id_unidad_medida = $("#sel_unidad_medida").val();
            if (this.registro.item == "" || this.registro.item == null || this.registro.item == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Item",
                });
                return false;
            }
            if (this.registro.codigo_sap == "" || this.registro.codigo_sap == null || this.registro.codigo_sap == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Codigo SAP",
                });
                return false;
            }
            if (id_categoria == 0 || id_categoria == null || id_categoria == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Categoría",
                });
                return false;
            }
            if (id_unidad_medida == 0 || id_unidad_medida == null || id_unidad_medida == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Unidad de Medida",
                });
                return false;
            }
            if (this.registro.titulo == "" || this.registro.titulo == null || this.registro.titulo == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Titulo",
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
                        let registro = {
                            item: this.registro.item,
                            codigo_sap: this.registro.codigo_sap,
                            descripcion: this.registro.descripcion,
                            titulo: this.registro.titulo,
                            id_categoria: id_categoria,
                            id_unidad_medida: id_unidad_medida,
                        };
                        vue_global.ajax_peticion("GuardarItemsSap", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    $("#modal_nuevo_items_sap").modal("hide");
                                    this.ListarItemsSap();
                                }
                            },
                        ]);
                    }
                });
        },
        ListarItemsSap() {
            if ($.fn.dataTable.isDataTable("#tabla_items_sap")) {
                var table = $("#tabla_items_sap").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarItemsSap", null, [
                (respuesta) => {
                    this.items_sap = respuesta.items_sap;
                    this.items_sap_old = respuesta.items_sap;
                    vue_global.ajax_datatable_peticion("tabla_items_sap");
                },
            ]);
        },
        MostrarItemSap(id, accion) {
            this.btnMostrar = accion;
            let item = this.items_sap_old.find((item) => item.id == id);
            this.registro.id = item.id;
            this.registro.item = item.item;
            this.registro.codigo_sap = item.codigo_sap;
            this.registro.descripcion = item.descripcion;
            this.registro.titulo = item.titulo;
            this.registro.id_categoria = item.id_categoria;
            this.registro.id_unidad_medida = item.id_unidad_medida;
            this.registro.categoria = item.categoria;
            this.registro.unidad_medida = item.unidad_medida;
            this.registro.estado = item.estado;
            $("#sel_categoria").val(item.id_categoria).trigger("change");
            $("#sel_unidad_medida").val(item.id_unidad_medida).trigger("change");
            $("#modal_nuevo_items_sap").modal("show");
            switch (accion) {
                case "Editar":
                    $(".accion").prop("disabled", false);
                break;
                case "Ver":
                    $(".accion").prop("disabled", true);
                break;
            }
        },
        ActualizarItemSap() {
            let id_categoria = $("#sel_categoria").val();
            let id_unidad_medida = $("#sel_unidad_medida").val();
            if (this.registro.item == "" || this.registro.item == null || this.registro.item == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Item",
                });
                return false;
            }
            if (this.registro.codigo_sap == "" || this.registro.codigo_sap == null || this.registro.codigo_sap == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Codigo SAP",
                });
                return false;
            }
            if (id_categoria == 0 || id_categoria == null || id_categoria == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Categoría",
                });
                return false;
            }
            if (id_unidad_medida == 0 || id_unidad_medida == null || id_unidad_medida == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione Unidad de Medida",
                });
                return false;
            }
            if (this.registro.titulo == "" || this.registro.titulo == null || this.registro.titulo == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Titulo",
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
                        let registro = {
                            id: this.registro.id,
                            item: this.registro.item,
                            codigo_sap: this.registro.codigo_sap,
                            descripcion: this.registro.descripcion,
                            titulo: this.registro.titulo,
                            id_categoria: id_categoria,
                            id_unidad_medida: id_unidad_medida,
                        };
                        vue_global.ajax_peticion("ActualizarItemSap", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    $("#modal_nuevo_items_sap").modal("hide");
                                    this.ListarItemsSap();
                                }
                            },
                        ]);
                    }
                });
        },
        BusquedaTabla(){
            let dato = $("#txt_busqueda").val();
            if (dato == "") {
                this.items_sap = this.items_sap_old;
                vue_global.ajax_datatable_peticion("tabla_items_sap");
                return false;
            }
            if (this.items_sap_old.length == 0) {
                this.items_sap_old = this.items_sap;
            }
            let personas = this.items_sap_old;
            let personasFiltradas = $.grep(personas, function (persona) {
                for (let propiedad in persona) {
                    if (persona[propiedad] != null) {
                        if (persona[propiedad].toString().toLowerCase().indexOf(dato) != -1) {
                            return true;
                        }
                    }
                }
                return false;
            });
            this.items_sap = personasFiltradas;
            vue_global.ajax_datatable_peticion("tabla_items_sap");
        },
        AnularItemSap(id) {
            let swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
                });
                swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea anular este registro?",
                    text: "El registro tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Si, anular!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id: id,
                        };
                        vue_global.ajax_peticion("AnularItemSap", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500
                                })
                                if (respuesta.Tipo == "success") {
                                    this.ListarItemsSap();
                                }
                            },
                        ]);
                    }
                });
        },
        FiltrarXEstado(estado) {
            if (estado == "") {
                this.items_sap = this.items_sap_old;
                vue_global.ajax_datatable_peticion("tabla_items_sap");
                return false;
            }
            if (this.items_sap_old.length == 0) {
                this.items_sap_old = this.items_sap;
            }
            let items_sap = this.items_sap_old;
            let items_sapFiltrados = $.grep(items_sap, function (item) {
                if (item.estado == estado) {
                    return true;
                }
                return false;
            });
            this.items_sap = items_sapFiltrados;
            vue_global.ajax_datatable_peticion("tabla_items_sap");
        }
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        this.ListarItemsSap();
        this.ListarDatosInicialesItemsSap();
        $(".select2").select2({
            dropdownParent: $("#modal_nuevo_items_sap"),
        });
        $("#sel_search_estado_table").select2({
            dropdownParent: $("#div_main"),
        });
    },
});