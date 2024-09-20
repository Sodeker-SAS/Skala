var vue_roles = new Vue({
    el: "#app",
    data: {
        roles: [],
        rolesold: [],
        registro: {
            id: "",
            name: "",
            descripcion: "",
        },
        botonMostrar: "",
    },

    created() {
        setInterval(console.log("created"), 1000); // Cada 10 segundos
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.name = "";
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
            var name = this.registro.name;

            if (name == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombre",
                });
                return false;
            }
            if (descripcion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese descripción",
                });
                return false;
            }

            vue_global.ajax_peticion("CrearRole", this.registro, [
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
            if ($.fn.dataTable.isDataTable("#table_roles")) {
                var table = $("#table_roles").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarRoles", null, [
                (respuesta) => {
                    this.roles = respuesta.roles;
                    this.rolesold = respuesta.roles;
                    $("#table_roles").css("visibility", "visible");
                    this.$nextTick(() => {
                        // setTimeout(() => {
                        $("#table_roles").DataTable({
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
                        // }, 500);
                    });

                    if (this.roles.length > 0 || this.roles.length == 0) {
                        setTimeout(() => {
                            $("#layout-wrapper").css("display", "");
                            $("#cargando-skala").css("display", "none");
                        }, 1000);
                    }
                },
            ]);
        },
        filtrarArray(dato) {
            var arrayItems = this.rolesold;
            if (dato == "start") {
                this.roles = this.rolesold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);

                this.roles = result;
            }
            this.iniciarTabla("table_roles");
        },
        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();

            if (dato == "") {
                this.roles = this.rolesold;

                this.iniciarTabla("table_roles");
                return false;
            }
            if (this.rolesold.length == 0) {
                this.rolesold = this.roles;
            }
            var personas = this.rolesold;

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
            this.roles = personasFiltradas;

            this.iniciarTabla("table_roles");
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
            this.botonMostrar = accion;
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarRole", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.role.id;
                    this.registro.name = respuesta.role.name;
                    this.registro.descripcion = respuesta.role.description;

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
                        vue_global.ajax_peticion(
                            "EliminarRole",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    // .then((result) => {

                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
                                    }
                                    // });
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
                        vue_global.ajax_peticion(
                            "ActualizarRole",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                    }).then((result) => {
                                        this.Listar();
                                        this.CerrarModal();
                                    });
                                },
                            ]
                        );
                    }
                });
        },

        funcionPruebaConsole(){
            console.log("prueba");
        }
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        this.Listar();

        console.log(vue_top_bar.arrayPrueba);
    },
});

$("#sel_search_estado_table").change(function () {
    if (vue_roles.rolesold.length == 0) {
        vue_roles.rolesold = vue_roles.roles;
    }

    var dato = $("#sel_search_estado_table").val();

    vue_roles.filtrarArray(dato);
});