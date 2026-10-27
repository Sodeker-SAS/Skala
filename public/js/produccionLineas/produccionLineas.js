var vue_produccion_lineas = new Vue({
    el: "#app",
    data: {
        produccionLineas: [],
        produccionLineasold: [],

        registro: {
            id: "",
            descripcion: "",
        },
        botonMostrar: "",
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.descripcion = "";
            $(".accion").prop("disabled", false);
        },
        Nuevo() {
            this.botonMostrar = "Nuevo";
            this.vaciarCampos();
            $("#exampleModal").modal("show");
        },
        Crear() {
            var descripcion = this.registro.descripcion;

            if (descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese descripción",
                });
                return false;
            }

            vue_global.ajax_peticion("CrearLinea", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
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
            if ($.fn.dataTable.isDataTable("#table_produccionLineas")) {
                var table = $("#table_produccionLineas").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarLineas", null, [
                (respuesta) => {
                    this.produccionLineas = respuesta.produccionLineas;
                    this.produccionLineasold = respuesta.produccionLineas;

                    $("#table_produccionLineas").css("visibility", "visible");
                    this.$nextTick(() => {
                        this.IniciarTooltips();

                        $("#table_produccionLineas").DataTable({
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
            var arrayItems = this.produccionLineasold;
            if (dato == "start") {
                this.produccionLineas = this.produccionLineasold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);

                this.produccionLineas= result;
            }
            this.iniciarTabla("table_produccionLineas");
        },

        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();

            if (dato == "") {
                this.produccionLineas = this.produccionLineasold;

                this.iniciarTabla("table_produccionLineas");
                return false;
            }
            if (this.produccionLineasold.length == 0) {
                this.produccionLineasold = this.produccionLineas;
            }
            var personas = this.produccionLineasold;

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
            this.produccionLineas = personasFiltradas;

            this.iniciarTabla("table_produccionLineas");
        },

        iniciarTabla(idtabla) {
            if ($.fn.dataTable.isDataTable("#" + idtabla)) {
                var table = $("#" + idtabla).DataTable();
                table.destroy();
            }

            this.$nextTick(() => {
                this.IniciarTooltips();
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
            vue_global.ajax_peticion("MostrarLinea", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.linea.id;
                    this.registro.descripcion = respuesta.linea.descripcion;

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
        IniciarTooltips() {
            $('[data-bs-toggle="tooltip"]').tooltip("dispose");
            $(".tooltip").remove();
            $('[data-bs-toggle="tooltip"]').tooltip();
        },
        CambiarEstado(item, estado) {
            var accion = estado == 1 ? "activar" : "inactivar";
            Swal.fire({
                title: "¿Desea " + accion + " la línea " + item.descripcion + "?",
                text: estado == 1 ? "Volverá a sumar a la capacidad de Ensamble." : "Dejará de sumar a la capacidad de Ensamble.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, " + accion,
                cancelButtonText: "Cancelar",
            }).then((resultado) => {
                if (!resultado.isConfirmed) {
                    return;
                }
                vue_global.ajax_peticion("CambiarEstadoProduccionLinea", { id: item.id, estado: estado }, [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                        });
                        if (respuesta.Tipo == "success") {
                            this.Listar();
                        }
                    },
                ]);
            });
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
                            "EliminarLinea",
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
                        if (this.registro.descripcion == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese descripción",
                            });
                            return false;
                        }
                        vue_global.ajax_peticion(
                            "ActualizarLinea",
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
