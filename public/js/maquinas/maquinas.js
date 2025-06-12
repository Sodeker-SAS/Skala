var vm = new Vue({
    el: "#app",
    data: {
        maquinas: [],
        maquinasOld: [],
        registro: {
            id: "",
            nombre: "",
            id_zona: "",
        },
        botonMostrar: "",
    },

    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.nombre = "";
            this.registro.id_zona = "";
        },

        Nuevo() {
            this.botonMostrar = "Nuevo";
            $(".accion").prop("disabled", false);
            this.vaciarCampos();
            $("#exampleModal").modal("show");
        },

        Crear() {
            this.registro.id_zona = $("#sel_zonas").val();
            if (this.registro.nombre == "" || this.registro.nombre == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de nombre es obligatorio.",
                    timer: 1500,
                });
                return false;
            }

            if (this.registro.id_zona == "" || this.registro.id_zona == null || this.registro.id_zona == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de zona es obligatorio.",
                    timer: 1500,
                });
                return false;
            }

            vue_global.ajax_peticion("CrearMaquina", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer:1500,
                    });
                    if (respuesta.Tipo == "success") {
                        if ($.fn.dataTable.isDataTable("#table_maquinas")) {
                            var table = $("#table_maquinas").DataTable();
                            table.destroy();
                        }
                        $("#exampleModal").modal("hide");
                        this.Listar();
                    }
                },
            ]);
        },

        Listar() {
            this.maquinas = [];
            if ($.fn.dataTable.isDataTable("#table_maquinas")) {
                var table = $("#table_maquinas").DataTable();
                table.destroy();
            }

            vue_global.ajax_peticion("ListarMaquinas", null, [
                (respuesta) => {
                    console.log(respuesta);
                    this.zonas = respuesta.zonas;
                    this.maquinas = respuesta.maquinas;
                    this.$nextTick(() => {
                        $("#table_maquinas").dataTable({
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
            vue_global.ajax_peticion("MostrarMaquina", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.maquina.id;
                    this.registro.nombre = respuesta.maquina.nombre;
                    this.registro.id_zona = respuesta.maquina.id_zona;
                    $("#sel_zonas").val(this.registro.id_zona).trigger("change");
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
                        vue_global.ajax_peticion("EliminarMaquina", this.registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer:1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    if ($.fn.dataTable.isDataTable("#table_maquinas")) {
                                        var table = $("#table_maquinas").DataTable();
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
            this.registro.id_zona = $("#sel_zonas").val();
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
                        if (this.registro.id_zona == "" || this.registro.id_zona == null || this.registro.id_zona == 0) {
                            Swal.fire({
                                icon: "warning",
                                title: "Atención",
                                text: "El campo de zona es obligatorio.",
                                timer: 1500,
                            });
                            return false;
                        }
                        vue_global.ajax_peticion("ActualizarMaquina", this.registro, [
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
            var arrayItems = this.maquinasOld;
            if (dato == "start") {
                this.maquinas = this.maquinasOld;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.maquinas = result;
            }
            this.iniciarTabla("table_maquinas");
        },

        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.maquinas = this.maquinasOld;
                this.iniciarTabla("table_maquinas");
                return false;
            }
            if (this.maquinasOld.length == 0) {
                this.maquinasOld = this.maquinas;
            }
            var personas = this.maquinasOld;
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
            this.maquinas = personasFiltradas;
            this.iniciarTabla("table_maquinas");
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
        // this.Listar();
        vue_global.ajax_peticion("ListarMaquinas", null, [
            (respuesta) => {
                this.zonas = respuesta.zonas;
                this.maquinas = respuesta.maquinas;
                $("#table_maquinas").css("visibility", "visible");
                this.$nextTick(() => {
                    $("#table_maquinas").dataTable({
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
        $(".select2").select2({
            dropdownParent: $("#exampleModal"),
        });
    },
});
