var vm = new Vue({
    el: "#app",
    data: {
        operarios: [],
        operariosOld: [],
        roles: [],
        maquinas: [],
        necesitaCredenciales: false,
        registro: {
            id: "",
            identificacion: "",
            nombre: "",
            rol:"",
            estado: "",
            correo:"",
            maquina:"",
        },
        botonMostrar: "",
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.identificacion = "";
            this.registro.nombre = "";
            this.registro.rol = "";
            this.registro.correo = "";
            $("#sel_rol").val("").trigger("change");
            $("#sel_estado").val("").trigger("change");
            $('#sel_maquina').val("").trigger('change');
        },

        Nuevo() {
            this.necesitaCredenciales = false;
            this.botonMostrar = "Nuevo";
            $(".accion").prop("disabled", false);
            this.vaciarCampos();
            $("#exampleModal").modal("show");
            $('#sel_estado').val('0').trigger('change');
            $('#sel_rol').val('0').trigger('change');
            $('#sel_maquina').val('0').trigger('change');
        },

        Crear() {
            this.registro.rol = $("#sel_rol").val();
            this.registro.estado = $("#sel_estado").val();
            this.registro.maquina = $("#sel_maquina").val();
            if (this.registro.nombre == "" || this.registro.nombre == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de nombre es obligatorio.",
                    timer: 1500,
                });
                return false;
            }
            if (this.registro.identificacion == "" || this.registro.identificacion == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de identificación es obligatorio.",
                    timer: 1500,
                });
                return false;
            }
            if (this.registro.estado == "" || this.registro.estado == null || this.registro.estado == "0") {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de estado es obligatorio.",
                    timer: 1500,
                });
                return false;
            }
            if (this.registro.rol == "" || this.registro.rol == null || this.registro.rol == "0") {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de rol es obligatorio.",
                    timer: 1500,
                });
                return false;
            }
            if (this.registro.maquina == "" || this.registro.maquina == null || this.registro.maquina == "0") {
                Swal.fire({
                    icon: "warning",
                    title: "Atención",
                    text: "El campo de maquina es obligatorio.",
                    timer: 1500,
                });
                return false;
            }
            vue_global.ajax_peticion("CrearOperario", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer:1500,
                    });
                    if (respuesta.Tipo == "success") {
                        let user = respuesta.user;
                        let pass = respuesta.password;
                        let email = respuesta.correo;
                        if ($.fn.dataTable.isDataTable("#table_operarios")) {
                            var table = $("#table_operarios").DataTable();
                            table.destroy();
                        }
                        $("#exampleModal").modal("hide");
                        this.enviarMailCreacionUsuario(email, user, pass);
                        this.Listar();
                    }
                },
            ]);
            
        },

        Listar() {
            this.operarios = [];
            this.roles = [];
            this.maquinas = [];
            if ($.fn.dataTable.isDataTable("#table_operarios")) {
                var table = $("#table_operarios").DataTable();
                table.destroy();
            }

            vue_global.ajax_peticion("ListarOperarios", null, [
                (respuesta) => {
                    console.log(respuesta);
                    this.operarios = respuesta.operarios;
                    this.roles = respuesta.roles;
                    this.maquinas = respuesta.maquinas;
                    this.$nextTick(() => {
                        $("#table_operarios").dataTable({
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
                    // if (this.operarios.length > 0 || this.operarios.length == 0 ) {
                    // }
                },
            ]);
        },

        Mostrar(id, accion) {
            this.necesitaCredenciales = false;
            this.botonMostrar = accion;
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarOperario", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.operario.id;
                    this.registro.nombre = respuesta.operario.nombre;
                    this.registro.identificacion = respuesta.operario.identificacion;
                    this.registro.rol = respuesta.operario.rol;
                    this.registro.estado = respuesta.operario.estado;
                    this.registro.correo = respuesta.operario.correo;
                    $("#sel_rol").val(respuesta.operario.rol).trigger("change");
                    $("#sel_estado").val(respuesta.operario.estado).trigger("change");
                    $("#sel_maquina").val(respuesta.operario.maquina).trigger("change");
                        console.log(this.registro.correo);
                    if (!this.registro.correo == null || !this.registro.correo == "") {
                        console.log(this.registro.correo);
                        
                        this.necesitaCredenciales = true;
                    }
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
                        vue_global.ajax_peticion("EliminarOperario", this.registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer:1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    if ($.fn.dataTable.isDataTable("#table_operarios")) {
                                        var table = $("#table_operarios").DataTable();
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
            var estado = $("#sel_estado").select2("val");
            var rol = $("#sel_rol").val();
            var maquina = $("#sel_maquina").val();

            this.registro.estado = estado;
            this.registro.rol = rol;
            this.registro.maquina = maquina;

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
                        if (this.registro.identificacion == "" || this.registro.identificacion == null) {
                            Swal.fire({
                                icon: "warning",
                                title: "Atención",
                                text: "El campo de identificación es obligatorio.",
                                timer: 1500,
                            });
                        return false;
                        }
                        if (this.registro.estado == "" || this.registro.estado == null || this.registro.estado == "0") {
                            Swal.fire({
                                icon: "warning",
                                title: "Atención",
                                text: "El campo de estado es obligatorio.",
                                timer: 1500,
                            });
                            return false;
                        }
                        if (this.registro.rol == "" || this.registro.rol == null || this.registro.rol == "0") {
                            Swal.fire({
                                icon: "warning",
                                title: "Atención",
                                text: "El campo de rol es obligatorio.",
                                timer: 1500,
                            });
                            return false;
                        }
                        vue_global.ajax_peticion("ActualizarOperario", this.registro, [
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
            var arrayItems = this.operariosOld;
            if (dato == "start") {
                this.operarios = this.operariosOld;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.operarios = result;
            }
            this.iniciarTabla("table_operarios");
        },

        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.operarios = this.operariosOld;
                this.iniciarTabla("table_operarios");
                return false;
            }
            if (this.operariosOld.length == 0) {
                this.operariosOld = this.operarios;
            }
            var personas = this.operariosOld;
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
            this.operarios = personasFiltradas;
            this.iniciarTabla("table_operarios");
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
      
        enviarMailCreacionUsuario(email, user, pass) {
            var esmail = this.ValidateEmail(email);
            if (esmail === false) {
                return false;
            }
            var registro = {
                email: email,
                user: user,
                pass: pass,
            };
            console.log(registro);
            vue_global.ajax_peticion("enviarMailCreacionUsuario", registro, [
                (respuesta) => { },
            ]);
        },

        ValidateEmail(input) {
            var validRegex =
                /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
            if (input.match(validRegex)) {
                return true;
            } else {
                return false;
            }
        },

    },
    watch: {
        necesitaCredenciales() {
            this.$nextTick(() => {
                $('#sel_maquina').select2({
                    dropdownParent: $("#exampleModal"),
                });
                $('#sel_estado').select2({
                    dropdownParent: $("#exampleModal"),
                });
                $('#sel_rol').select2({
                    dropdownParent: $("#exampleModal"),
                });
            });
        }
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        this.Listar();

        vue_global.ajax_peticion("ListarOperarios", null, [
            (respuesta) => {
                this.operarios = respuesta.operarios;
                $("#table_operarios").css("visibility", "visible");
                this.$nextTick(() => {
                    $("#table_operarios").dataTable({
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
