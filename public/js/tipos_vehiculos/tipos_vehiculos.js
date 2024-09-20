var vue_tipos_vehiculos = new Vue({
    el: "#app",
    data: {
        tipos_vehiculos: [],
        tipos_vehiculos_old:[],
        registro: {
            id: "",
            descripcion: "",
            estado: "",
        },
        botonMostrar: "",
        tipoUser: "",
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.descripcion = "";
            this.registro.estado = "";
            $("#sel_estado").val(1).trigger("change");
            $(".accion").prop("disabled", false);
        },
        Listar() {
            $("#table_tipos_vehiculos").css("visibility", "hidden");
            this.tipos_vehiculos = [];
            //Buscar si la libreria datatable se encuentra activa, de ser asi, destruirla
            if ($.fn.dataTable.isDataTable("#table_tipos_vehiculos")) {
            var table = $("#table_tipos_vehiculos").DataTable();
            table.destroy();
            }
            //Este es el metodo para llamar las rutas.
            vue_global.ajax_peticion("ListarTiposVehiculos", null, [
            (respuesta) => {
                this.tipos_vehiculos = respuesta.lista_tipos_vehiculos;
                this.tipos_vehiculos_old = respuesta.lista_tipos_vehiculos;
                this.tipoUser = respuesta.tipoUser;
                $("#table_tipos_vehiculos").css("visibility", "visible"); 
                this.$nextTick(() => {
                    $("#table_tipos_vehiculos").DataTable({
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
            var arrayItems = this.tipos_vehiculos_old;
            if (dato == "start") {
                this.tipos_vehiculos = this.tipos_vehiculos_old;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.tipos_vehiculos = result;
            }
            this.iniciarTabla("table_tipos_vehiculos");
        },
        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.tipos_vehiculos = this.tipos_vehiculos_old;
                this.iniciarTabla("table_tipos_vehiculos");
                return false;
            }
            if (this.tipos_vehiculos_old.length == 0) {
                this.tipos_vehiculos_old = this.tipos_vehiculos;
            }
            var personas = this.tipos_vehiculos_old;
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
            this.tipos_vehiculos = personasFiltradas;
            this.iniciarTabla("table_tipos_vehiculos");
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
            if (!/[a-zA-Z]/.test(this.registro.descripcion)) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese una descripción que contenga al menos una letra",
                    timer: 1500,
                });
                return false;
            }
            let estado = $("#sel_estado").val();
            this.registro.estado = estado;
            vue_global.ajax_peticion("GuardarTipoVehiculo", this.registro, [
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
                    vue_global.ajax_peticion("EliminarTipoVehiculo", this.registro, [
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
            vue_global.ajax_peticion("MostrarTipoVehiculo", this.registro, [
                (respuesta) => {
                $("#exampleModal").modal("show");
                this.registro.id = respuesta.tipos_vehiculos.id;
                this.registro.descripcion = respuesta.tipos_vehiculos.descripcion;
                $("#sel_estado").val(respuesta.tipos_vehiculos.estado).trigger("change");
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
                if (!/[a-zA-Z]/.test(this.registro.descripcion)) {
                    Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese descripción",
                    timer: 1500,
                    });
                    return false;
                }
                let estado = $("#sel_estado").val();
                this.registro.estado = estado;
                vue_global.ajax_peticion("ActualizarTipoVehiculo", this.registro, [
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
