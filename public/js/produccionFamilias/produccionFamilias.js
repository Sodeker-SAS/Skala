var vue_produccion_familias = new Vue({
    el: "#app",
    data: {
        produccionFamilias: [],
        produccionFamiliasold: [],
        lineas:[],
        registro: {
            id: "",
            descripcion: "",
            id_produccion_linea:""
        },
        botonMostrar: "",
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.descripcion = "";
            $('#sel_id_linea').val(0).trigger('change');
            $(".accion").prop("disabled", false);
        },
        Nuevo() {
            this.botonMostrar = "Nuevo";
            this.vaciarCampos();
            $("#exampleModal").modal("show");
        },
        Crear() {
            var descripcion = this.registro.descripcion;
            let id_produccion_linea = $("#sel_id_linea").val();

            if (descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese descripción",
                });
                return false;
            }

            if (id_produccion_linea =="" || id_produccion_linea == null || id_produccion_linea==0 || id_produccion_linea== undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione linea",
                });
                return false;
            }
            this.registro.id_produccion_linea = id_produccion_linea;

            vue_global.ajax_peticion("CrearFamilia", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer:1500
                    });
                    if (respuesta.Tipo == "success") {
                        this.CerrarModal();
                        this.vaciarCampos();
                        this.Listar();
                    }
                },
            ]);
        },
        Listar() {
            if ($.fn.dataTable.isDataTable("#table_produccionFamilias")) {
                var table = $("#table_produccionFamilias").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarFamilias", null, [
                (respuesta) => {
                    this.lineas = respuesta.lineas;
                    this.produccionFamilias = respuesta.produccionFamilias;
                    this.produccionFamiliasold = respuesta.produccionFamilias;
                    console.log(this.lineas);

                    $("#table_produccionFamilias").css("visibility", "visible");
                    this.$nextTick(() => {

                        $("#table_produccionFamilias").DataTable({
                            searching: false,
                            destroy: true,

                            bLengthChange: false,
                            bInfo: false,
                            bFilter: true,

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

                },
            ]);
        },


        filtrarArray(dato) {
            var arrayItems = this.produccionFamiliasold;
            if (dato == "start") {
                this.produccionFamilias = this.produccionFamiliasold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);

                this.produccionFamilias= result;
            }
            this.iniciarTabla("table_produccionFamilias");
        },

        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();

            if (dato == "") {
                this.produccionFamilias = this.produccionFamiliasold;

                this.iniciarTabla("table_produccionFamilias");
                return false;
            }
            if (this.produccionFamiliasold.length == 0) {
                this.produccionFamiliasold = this.produccionFamilias;
            }
            var personas = this.produccionFamiliasold;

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
            this.produccionFamilias = personasFiltradas;

            this.iniciarTabla("table_produccionFamilias");
        },

        iniciarTabla(idtabla) {
            if ($.fn.dataTable.isDataTable("#" + idtabla)) {
                var table = $("#" + idtabla).DataTable();
                table.destroy();
            }

            this.$nextTick(() => {
                $("#" + idtabla).dataTable({
                    searching: false,
                    destroy: true,
                    // bPaginate: false,
                    bLengthChange: false,
                    bInfo: false,
                    bFilter: true,
                    // lengthChange: false,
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
        Mostrar(id, accion) {
            this.botonMostrar = "Mostrar";
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarFamilia", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.familia.id;
                    this.registro.descripcion = respuesta.familia.descripcion;
                    this.registro.id_produccion_linea = respuesta.familia.id_produccion_linea;
                    $('#sel_id_linea').val(this.registro.id_produccion_linea).trigger('change');

                    switch (accion) {
                        case "editar":
                            $(".accion").prop("disabled", false);
                            $("#btn_actualizar").show();
                            this.botonMostrar = "Editar";
                            break;
                        case "ver":
                            $(".accion").prop("disabled", true);
                            $("#btn_actualizar").hide();
                            break;
                    }
                },
            ]);
        },
        Eliminar(id) {
            this.registro.id = id;
            const swalWithBootstrapButtons = Swal.mixin({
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
                        vue_global.ajax_peticion(
                            "EliminarFamilia",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                    })
                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        CerrarModal() {
            $("#exampleModal").modal("hide");
        },
        Actualizar() {
            let id_produccion_linea = $("#sel_id_linea").val();

            if (this.registro.descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese descripción",
                });
                return false;
            }
            if (id_produccion_linea =="" || id_produccion_linea == null || id_produccion_linea==0 || id_produccion_linea== undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione linea",
                });
                return false;
            }

            this.registro.id_produccion_linea = id_produccion_linea;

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
                    text: "El registro se tomara los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "ActualizarFamilia",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500
                                    })

                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
                                        this.CerrarModal();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },

    mounted() {

        this.Listar();
        $(".select2").select2({
            dropdownParent: $("#exampleModal"),
        });
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },

});


// $("#sel_search_estado_table").change(function () {
//     if (vue_lineas.lineasold.length == 0) {
//         vue_lineas.lineasold = vue_lineas.lineas;
//     }

//     var dato = $("#sel_search_estado_table").val();

//     vue_lineas.filtrarArray(dato);
// });
