var vm = new Vue({
    el: "#app",
    data: {
        usuarios: [],
        usuariosold: [],
        roles: [],
        zonas: [],
        sucursales: [],
        departamentos: [],
        municipiosfiltrados: [],
        municipios: [],
        missucursales: [],
        registro: {
            id: "",
            name: "",
            email: "",
            role: "",
            identificacion: "",
            idZona: "", 
            idSucursal: "",
            estado: "",
            fechaVencimiento: "",
            telefono: "",
            idDepartamento: "",
            idMunicipio: "",
        },
        botonMostrar: "",
        tipoUser: null,
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.name = "";
            this.registro.email = "";
            this.registro.role = "";
            this.registro.identificacion = "";
            this.registro.idZona = "";
            this.registro.idSucursal = "";

            this.registro.id= "";
            this.registro.name= "";
            this.registro.email= "";
            this.registro.role= "";
            this.registro.identificacion= "";
            this.registro.idZona= "";
            this.registro.idSucursal= "";
            this.registro.estado= "";
            this.registro.fechaVencimiento= "";
            this.registro.telefono= "";
            this.registro.idDepartamento= "";
            this.registro.idMunicipio= "";
            $("#sel_registro_role").val(0).trigger("change");
            $("#sel_municipio_sel").val(0).trigger("change");
            $("#sel_departamento_det").val(0).trigger("change");
            $("#sel_registro_estado").val(1).trigger("change");
            $(".select2")
                .select2({ dropdownParent: $("#exampleModal") })
                .trigger("change");
        },
        Nuevo() {
            this.botonMostrar = "Nuevo";
            $(".accion").prop("disabled", false);
            this.vaciarCampos();
            $("#exampleModal").modal("show");
        },
        Crear() {
            var sel = $("#sel_registro_role").select2("val");
            var selMunicipio = $("#sel_municipio_sel").select2("val");

            this.registro.idMunicipio = selMunicipio;
            this.registro.role = sel;

            if (
                this.registro.identificacion == "" ||
                this.registro.identificacion == null ||
                this.registro.identificacion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Asegurese de llenar todos los campos",
                });
                return false;
            }

            if (
                this.registro.name == "" ||
                this.registro.name == null ||
                this.registro.name == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Asegurese de llenar todos los campos",
                });
                return false;
            }

            if (
                this.registro.email == "" ||
                this.registro.email == null ||
                this.registro.email == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Asegurese de llenar todos los campos",
                });
                return false;
            }

            if (
                this.registro.role == 0 ||
                this.registro.role == null ||
                this.registro.role == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Asegurese de llenar todos los campos",
                });
                return false;
            }

            if (
                this.registro.idDepartamento == 0 ||
                this.registro.idDepartamento == null ||
                this.registro.idDepartamento == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Asegurese de llenar todos los campos",
                });
                return false;
            }

            if (
                this.registro.idMunicipio == 0 ||
                this.registro.idMunicipio == null ||
                this.registro.idMunicipio == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Asegurese de llenar todos los campos",
                });
                return false;
            }
            vue_global.ajax_peticion("CrearUsuario", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 2000,
                    });

                    if (respuesta.Tipo == "success") {
                        var email = respuesta.email;
                        var user = respuesta.user;
                        var pass = respuesta.pass;
                        this.enviarMailCreacionUsuario(email, user, pass);
                        this.CerrarModal();
                        this.vaciarCampos();
                        this.Listar();
                    }
                },
            ]);
        },
        Listar() {
            this.usuarios = [];
            if ($.fn.dataTable.isDataTable("#table_usuarios")) {
                var table = $("#table_usuarios").DataTable();
                table.destroy();
            }

            vue_global.ajax_peticion("ListarUsuarios", null, [
                (respuesta) => {
                    console.log(respuesta);
                    this.usuarios = respuesta.usuarios;
                    this.missucursales = respuesta.missucursales;
                    
                    this.tipoUser = respuesta.tipoUser;

                    this.$nextTick(() => {
                        $("#table_usuarios").dataTable({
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
                    if (this.usuarios.length > 0 || this.usuarios.length == 0 ) {
                    }
                },
            ]);
        },
        Mostrar(id, accion) {
            this.botonMostrar = accion;
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarUsuario", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.usuario.id;
                    this.registro.name = respuesta.usuario.name;
                    this.registro.email = respuesta.usuario.email;
                    this.registro.identificacion = respuesta.usuario.identificacion;
                    this.registro.idZona = respuesta.usuario.id_zona;
                    this.registro.idSucursal = respuesta.usuario.id_sucursal;
                    this.registro.estado = respuesta.usuario.estado;
                    this.registro.telefono = respuesta.usuario.telefono;
                    this.registro.idDepartamento = respuesta.usuario.idDepartamento;
                    this.registro.idMunicipio = respuesta.usuario.idMunicipio;
                    this.registro.idSucursal = respuesta.usuario.idSucursal;
                    $idRole = respuesta.role[0].role_id;
                    $("#sel_registro_role").val($idRole).trigger("change");
                    $("#sel_missucursal")
                        .val(respuesta.usuario.idSucursal)
                        .trigger("change");

                    $("#sel_registro_zona").val(this.registro.idZona).trigger("change");
                    $("#sel_departamento_det")
                        .val(this.registro.idDepartamento)
                        .trigger("change");

                    switch (accion) {
                        case "editar":
                            $(".accion").prop("disabled", false);
                            break;
                        case "ver":
                            $(".accion").prop("disabled", true);
                            break;
                    }

                    setTimeout(() => {
                        $("#sel_registro_sucursal")
                            .val(this.registro.idSucursal)
                            .trigger("change");
                        $("#sel_municipio_sel")
                            .val(this.registro.idMunicipio)
                            .trigger("change");
                        // $("#sel_registro_sucursal").select2('val',this.registro.idSucursa).trigger('change');
                        $("#exampleModal").modal("show");
                    }, 500);
                    $("#sel_registro_estado").val(this.registro.estado).trigger("change");
                    // $(".select2").select2({dropdownParent: $('#exampleModal')}).trigger('change');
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
                        vue_global.ajax_peticion("EliminarUsuario", this.registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                });
                                if (respuesta.Tipo == "success") {
                                    if ($.fn.dataTable.isDataTable("#table_usuarios")) {
                                        var table = $("#table_usuarios").DataTable();
                                        table.destroy();
                                    }
                                    this.Listar();
                                }
                            },
                        ]);
                    }
                });
        },
        CerrarModal() {
            $("#exampleModal").modal("hide");
        },
        Actualizar() {
            var selMunicipio = $("#sel_municipio_sel").select2("val");
            var selSucursal = $("#sel_missucursal").val();

            this.registro.idMunicipio = selMunicipio;
            this.registro.idSucursal = selSucursal;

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
                        var sel = $("#sel_registro_role").select2("val");
                        var sucursalPdf;
                        this.registro.role = sel;

                        vue_global.ajax_peticion("ActualizarUsuario", this.registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta, 
                                });
                                if (respuesta.Tipo == "success") {
                                    this.Listar();
                                    this.CerrarModal();
                                    window.location.reload();

                                }
                            },
                        ]);
                    }
                });
        },
        filtrarArray(dato) {
            var arrayItems = this.usuariosold;
            if (dato == "start") {
                this.usuarios = this.usuariosold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.usuarios = result;
            }
            this.iniciarTabla("table_usuarios");
        },
        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.contratos = this.contratosold;
                this.iniciarTabla("table_usuarios");
                return false;
            }
            if (this.usuariosold.length == 0) {
                this.usuariosold = this.usuarios;
            }
            var personas = this.usuariosold;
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
            this.usuarios = personasFiltradas;
            this.iniciarTabla("table_usuarios");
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
        obtenerSucursales(id) {
            vue_global.ajax_peticion("obtenerSucursales", id, [
                (respuesta) => {
                    this.sucursales = respuesta.sucursales;

                    // Swal.fire({
                    //     icon: respuesta.Tipo,
                    //     title: respuesta.Titulo,
                    //     text: respuesta.Respuesta
                    // }).then((result) => {
                    //     this.Listar();
                    //     this.CerrarModal();
                    // });
                },
            ]);
        },
        ActualizarMembresia(id) {
            this.registro.id = id;
            console.log(this.registro.id);
            $("#modalFechaVencimiento").modal("show");
        },
        actualizarFechaVencimiento() {
            if (
                this.registro.fechaVencimiento == "" ||
                this.registro.fechaVencimiento == null ||
                this.registro.fechaVencimiento == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese una fecha de vencimiento de membresia",
                });

                return false;
            }
            vue_global.ajax_peticion("actualizarFechaVencimiento", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                    });
                },
            ]);
        },
        filtrarMunicipiosArray(id) {
            // this.municipiosfiltrados=[];
            // var array=this.municipios;
            $("#sel_municipio_sel").select2("destroy");
            const array = this.municipios;
            const filtered = array.filter(function (element) {
                return element.departamento_id == parseInt(id);
            });
            // var newarray= array.filter(function(elemento) {
            //     return elemento.departamento_id = id;
            // });
            this.municipiosfiltrados = filtered;

            $("#sel_municipio_sel").select2({
                dropdownParent: $("#exampleModal"),
            });
        },
        ReEnviarMailCreacion(id) {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Reenviar credenciales?",
                    text: "Se enviará un correo electrónico con las credenciales al usuario",
                    icon: "question",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, reenviar",
                    cancelButtonText: "Cancelar",
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        vue_global.ajax_peticion(
                            "ReEnviarMailCreacion",
                            { id: id },
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text:
                                            respuesta.Tipo === "success"
                                                ? "Las credenciales fueron enviadas correctamente al correo del usuario"
                                                : respuesta.Respuesta,
                                    });
                                },
                            ]
                        );
                    }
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
                // alert("Valid email address!");

                // document.form1.text1.focus();

                return true;
            } else {
                // alert("Invalid email address!");

                // document.form1.text1.focus();

                return false;
            }
        },

        GuardarFile(accion) {
            $("#btn_recortar").click();
            setTimeout(() => {
                var formData = new FormData();
                // if (accion == "nuevo") {
                var imagefileLogo = document.querySelector("#file_imagen");
                formData.append("filePerfil", imagefileLogo.files[0]);
                // } else {
                //   var imagefileLogo = document.querySelector("#txt_img_redondeda");
                // }

                var registro = {
                    id: this.registro.id,
                    info: $("#txt_img_redondeda").attr("src"),
                };

                // console.log(registro);
                // return false;
                var str_datos = JSON.stringify(registro);
                formData.append("data", str_datos);
                axios
                    .post("GuardarFileFirma", formData, {
                        headers: {
                            "Content-Type": "multipart/form-data",
                        },
                    })
                    .then(
                        function (response) {
                            Swal.fire({
                                icon: response.data.Tipo,
                                title: response.data.Titulo,
                                text: response.data.Respuesta,
                                showConfirmButton: false,
                                timer: 1000,
                            });
                            if (response.data.Tipo == "success") {
                                $(".dropify-clear").click();
                                this.imagenUser = "";
                                this.Listar();
                                $("#exampleModalFirma").modal("hide");
                                $("#result").html("");
                                // $("#exampleModalSmall").modal("hide");
                                // this.Listar();
                                // this.registroFacturar.numeroFactura = "";
                                // $("#fileFactura").val("");
                                // $(".nav-link").removeClass("active");
                                // $(".navfacturado").addClass("active");
                            }
                        }.bind(this)
                    );
            }, 200);
        },
        obtenerId(id) {
            this.registro.id = id;
        },
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        /**
         * Cuando se carga la pagina necesito recibir las habitaciones que voy a mostrar
         */

        vue_global.ajax_peticion("ListarUsuarios", null, [
            (respuesta) => {
                console.log(respuesta.usuarios);
                this.usuarios = respuesta.usuarios;
                this.tipoUser = respuesta.tipoUser;
                this.roles = respuesta.roles;
                this.zonas = respuesta.zonas;
                this.sucursales = respuesta.sucursales;
                this.municipios = respuesta.municipios;

                this.departamentos = respuesta.departamentos;
                this.missucursales = respuesta.missucursales;
                console.log(respuesta);

                $("#table_usuarios").css("visibility", "visible");
                this.$nextTick(() => {
                    $("#table_usuarios").dataTable({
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

                    //   $(".select2d").select2({
                    //     dropdownParent: $("#exampleModal"),
                    //   });
                });
            },
        ]);
        $(".select2").select2({
            dropdownParent: $("#exampleModal"),
        });
    },
});
$("#sel_search_estado_table").change(function () {
    if (vm.usuariosold.length == 0) {
        vm.usuariosold = vm.usuarios;
    }
    var dato = $("#sel_search_estado_table").val();
    vm.filtrarArray(dato);
});
$("#sel_registro_zona").on("change", function () {
    var idZona = $("#sel_registro_zona").val();
    vm.registro.idZona = idZona;
    vm.obtenerSucursales(idZona);
});
$("#sel_registro_sucursal").on("change", function () {
    var idSucursal = $("#sel_registro_sucursal").val();
    vm.registro.idSucursal = idSucursal;
});
$("#sel_registro_role").on("change", function () {
    var idRole = $("#sel_registro_role").val();
    vm.registro.role = idRole;
});
$("#sel_registro_estado").on("change", function () {
    var estado = $("#sel_registro_estado").val();
    vm.registro.estado = estado;
});
$("#sel_departamento_det").change(function () {
    var id = $("#sel_departamento_det").val();
    vm.registro.idDepartamento = id;
    vm.filtrarMunicipiosArray(id);
});
$(function () {
    //cuando la datatable se pone pequeña  no funciona de manera normal el vue
    //ya que la libreria  construye la tabla utilizando child
    $("tbody").on("click", "td", function (e) {
        if (screen.width <= 1920) {
            if ($(e.target).is("button")) {
                // if ($(e.target).is(":not(td)") && $(e.target).is(":not(i)")) {
                //ingresamos a la propiedad del objeto y capturamos la clase para identificar la accion
                var clase = $(e.target)[0].classList[3];
                var id = $(e.target)[0].id;
                if (clase != undefined) {
                    switch (clase) {
                        case "btnmostrarv":
                            vm.Mostrar(id);
                            break;
                        case "btneliminarv":
                            vm.Eliminar(id);
                            break;

                        case "btnmenbresiav":
                            vm.ActualizarMembresia(id);
                            break;
                    }
                }
                return;
            }
        }
    });
});

$("#sel_registro_role").change(function () {
    var id = $("#sel_registro_role").val();
    if (id != 3) {
        $("#div_sucursal").hide();
    } else {
        $("#div_sucursal").show();
    }
});
