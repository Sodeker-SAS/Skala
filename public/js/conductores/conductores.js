var vue_conductores = new Vue({
    el: "#app",
    data: {
        conductores : [],
        conductoresold :[],
        registro: {
            id: "",
            identificacion: "",
            nombre: "",
            apellido: "",
        },
        botonMostrar: "",
        tipoUser: "",
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.identificacion = "";
            this.registro.nombre = "";
            this.registro.apellido = "";
            $(".accion").prop("disabled", false);
        },

        Listar() {
            $("#table_conductores").css("visibility", "hidden");
            this.conductores = [];
            //Buscar si la libreria datatable se encuentra activa, de ser asi, destruirla
            if ($.fn.dataTable.isDataTable("#table_conductores")) {
            var table = $("#table_conductores").DataTable();
            table.destroy();
            }
            //Este es el metodo para llamar las rutas.
            vue_global.ajax_peticion("ListarConductores", null, [
            (respuesta) => {
                this.conductores = respuesta.conductores;
                this.conductoresold = respuesta.conductores;
                this.tipoUser = respuesta.tipoUser;
                $("#table_conductores").css("visibility", "visible"); 
                this.$nextTick(() => {
                    $("#table_conductores").DataTable({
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
                    setTimeout(() => {
                        $("#layout-wrapper").css("display", "");
                        $("#cargando-skala").css("display", "none");
                    }, 1000);
                });
                },
            ]);
        },

        filtrarArray(dato) {
            var arrayItems = this.conductoresold;
            if (dato == "start") {
                this.conductores = this.conductoresold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.conductores = result;
            }
            this.iniciarTabla("table_conductores");
        },

        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.conductores = this.conductoresold;
                this.iniciarTabla("table_conductores");
                return false;
            }
            if (this.conductoresold.length == 0) {
                this.conductoresold = this.conductores;
            }
            var personas = this.conductoresold;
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
            this.conductores = personasFiltradas;
            this.iniciarTabla("table_conductores");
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

        Nuevo() {
                this.vaciarCampos();
                $("#exampleModal").modal("show");
                $("#btn_crear").css("display", "block");
                this.botonMostrar = "Nuevo";
        },
        
        Crear() {
            vue_global.ajax_peticion("GuardarConductor", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                        $("#exampleModal").modal("hide");
                        this.Listar();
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
                    vue_global.ajax_peticion("EliminarConductor", this.registro, [
                    (respuesta) => {
                        Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                        this.Listar();
                        }
                    },
                    ]);
                }
                });
        },
        Mostrar(id, accion) {
            $("#btn_crear").css("display", "none");
            var self = this;
            this.botonMostrar = accion;
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarConductor", this.registro, [
                (respuesta) => {
                $("#exampleModal").modal("show");
                this.registro.id = respuesta.conductores.id;
                this.registro.identificacion = respuesta.conductores.identificacion;
                this.registro.nombre = respuesta.conductores.nombre;
                this.registro.apellido = respuesta.conductores.apellido;
                switch (accion) {
                    case "editar":
                    $(".accion").prop("disabled", false);
                    $("#btn_actualizar").show();
                    break;
                    case "ver":
                    $(".accion").prop("disabled", true);
                    $("#btn_actualizar").hide();
                    break;
                }
                },
            ]);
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
                vue_global.ajax_peticion("ActualizarConductor", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                    $("#exampleModal").modal("hide");
                    this.Listar();
                    }
                },
                ]);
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
});
