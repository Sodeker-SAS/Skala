var vm = new Vue({
    el: "#app",
    data: {
        zonas: [],
        zonasOld: [],
        registro: {
            id: "",
            nombre: "",
        },
        botonMostrar: "",
    },

    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.nombre = "";
        },

        Nuevo() {
            this.botonMostrar = "Nuevo";
            $(".accion").prop("disabled", false);
            this.vaciarCampos();
            $("#exampleModal").modal("show");
        },

        Crear() {
            if (this.registro.nombre == "" || this.registro.nombre == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de nombre es obligatorio.",
                    timer: 1500,
                });
                return false;
            }

            vue_global.ajax_peticion("CrearZona", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer:1500,
                    });
                    if (respuesta.Tipo == "success") {
                        if ($.fn.dataTable.isDataTable("#table_zonas")) {
                            var table = $("#table_zonas").DataTable();
                            table.destroy();
                        }
                        $("#exampleModal").modal("hide");
                        this.Listar();
                    }
                },
            ]);
        },

        Listar() {
            this.zonas = [];
            if ($.fn.dataTable.isDataTable("#table_zonas")) {
                var table = $("#table_zonas").DataTable();
                table.destroy();
            }

            vue_global.ajax_peticion("ListarZonas", null, [
                (respuesta) => {
                    console.log(respuesta);
                    this.zonas = respuesta.zonas;
                    this.$nextTick(() => {
                        $("#table_zonas").dataTable({
                            searching: false,
                            destroy: true,
                            // bPaginate: false,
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
                    setTimeout(() => {
                        $("#layout-wrapper").css("display", "");
                        $("#cargando-skala").css("display", "none");
                    }, 1000);
                },
            ]);
        },

        Mostrar(id, accion) {
            this.botonMostrar = accion;
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarZona", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.zona.id;
                    this.registro.nombre = respuesta.zona.nombre;
                    switch (accion) {
                        case "editar":
                            $(".accion").prop("disabled", false);
                            break;
                        case "ver":
                            $(".accion").prop("disabled", true);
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
                        console.log(this.registro);
                        vue_global.ajax_peticion("EliminarZona", this.registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer:1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    if ($.fn.dataTable.isDataTable("#table_zonas")) {
                                        var table = $("#table_zonas").DataTable();
                                        table.destroy();
                                    }
                                    this.Listar();
                                }
                            },
                        ]);
                    }
                });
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

                        if (this.registro.nombre == "" || this.registro.nombre == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Atención",
                                text: "El campo de nombre es obligatorio.",
                                timer: 1500,
                            });
                            return false;
                        }
                        vue_global.ajax_peticion("ActualizarZona", this.registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer:1500, 
                                });
                                if (respuesta.Tipo == "success") {
                                    this.Listar();                
                                    $("#exampleModal").modal("hide");                
                                }
                            },
                        ]);
                    }
                });
        },

        filtrarArray(dato) {
            var arrayItems = this.zonasOld;
            if (dato == "start") {
                this.zonas = this.zonasOld;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.zonas = result;
            }
            this.iniciarTabla("table_zonas");
        },

        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.zonas = this.zonasOld;
                this.iniciarTabla("table_zonas");
                return false;
            }
            if (this.zonasOld.length == 0) {
                this.zonasOld = this.zonas;
            }
            var personas = this.zonasOld;
            console.log(personas);
            var personasFiltradas = $.grep(personas, function (persona) {
                for (var propiedad in persona) {
                    if (persona[propiedad] != null) {
                        console.log(persona[propiedad]);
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
            this.zonas = personasFiltradas;
            this.iniciarTabla("table_zonas");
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

    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        this.Listar();
        vue_global.ajax_peticion("ListarZonas", null, [
            (respuesta) => {
                this.zonas = respuesta.zonas;
                $("#table_zonas").css("visibility", "visible");
                this.$nextTick(() => {
                    $("#table_zonas").dataTable({
                        searching: false,
                            destroy: true,
                            // bPaginate: false,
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
});
