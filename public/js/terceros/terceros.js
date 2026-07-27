// const { nextTick } = require("vue/types/umd");

var vue_terceros = new Vue({
    el: "#app",
    data: {
        terceros: [],
        tercerosold: [],
        municipios: [],
        tiposIdentificacion: [],
        obras: [],
        adjuntosTerceros: [],
        registro: {
            id: "",
            estado: true,
            check_sagrilaft: false,
            nombres: "",
            apellidos: "",
            tipoIdentificacion: "",
            identificacion: "",
            telefono: "",
            email: "",
            municipio: "",
            direccion: "",
            idUsuarioCrea: "",
            fechaCrea: "",
            razonSocial: "",
            nombreContacto: "",
            idTercero: "",
            temporal: "1",
            dv: "",
        },
        registroObra: {
            id: "",
            nombre: "",
            direccion: "",
            idMunicipio: "",
            idUsuarioCrea: "",
            fechaCrea: "",
            idTercero: "",
            nombreContacto: "",
            correoContacto: "",
            telefonoContacto: "",
            nombre_lugar_exterior: "",
        },
        registroAdjunto: {
            confecha: true,
            id: "",
        },
        botonMostrar: "",
        botonMostrarObra: "",
        botonMostrarAdjunto: "",
        Tipouser: "",
        idActual: "",
        mostrarLugarExterior: false,
    },
    methods: {
        listarIdentificaciones(dato, dv) {
            let numero = "Cliente";
            let numeroCadena = "";

            if (dato != null && dato != "" && dato != undefined) {
                numero = dato.toString().replace(/[^\d]/g, "");
                numeroCadena = numero.toString();
            }

            // Dividir la cadena en grupos de 3 dígitos desde el final
            let grupos = [];
            while (numeroCadena.length > 0) {
                grupos.unshift(numeroCadena.slice(-3));
                numeroCadena = numeroCadena.slice(0, -3);
            }

            let numeroFormateado = grupos.join(".");

            if (dv != null && dv != "" && dv != undefined) {
                numeroFormateado = `${numeroFormateado}-${dv}`;
            }

            if (numero.length === 0) {
                return "";
            } else {
                return numeroFormateado;
            }
        },

        validarInput() {
            if (
                this.registro.tipoIdentificacion == 0 ||
                this.registro.tipoIdentificacion == 1 ||
                this.registro.tipoIdentificacion == 2 ||
                this.registro.tipoIdentificacion == 3 ||
                this.registro.tipoIdentificacion == 4 ||
                this.registro.tipoIdentificacion == 6
            ) {
                var dato = $("#txt_identificacion").val();
                let numero = dato.toString().replace(/[^\d]/g, "");
                let numeroCadena = numero.toString();
                // Dividir la cadena en grupos de 3 dígitos desde el final
                let grupos = [];
                while (numeroCadena.length > 0) {
                    grupos.unshift(numeroCadena.slice(-3));
                    numeroCadena = numeroCadena.slice(0, -3);
                }
                var numeroFormateado = grupos.join(".").replace(/\s/g, "");
                if (numero.length === 0) {
                    vue_terceros.registro.identificacion = "";
                } else {
                    vue_terceros.registro.identificacion = numeroFormateado;
                }
            } else {
            }
        },
        validarInputDv() {
            var dato = this.registro.dv;
            let numero = dato.toString().replace(/[^\d]/g, "");
            let numeroCadena = numero.toString();
            setTimeout(() => {
                this.registro.dv = numeroCadena;
            }, 100);
        },

        // validarInput() {
        //     const tipoIdentificacionValidos = [0, 1, 2, 3, 4, 6];

        //     if (
        //         tipoIdentificacionValidos.includes(
        //             this.registro.tipoIdentificacion
        //         )
        //     ) {
        //         const dato = $("#txt_identificacion").val();
        //         const numero = dato.replace(/[^\d]/g, ""); // Eliminar caracteres no numéricos, incluyendo "-"
        //         const grupos = [];

        //         // Dividir la cadena en grupos de 3 dígitos desde el final
        //         while (numero.length > 0) {
        //             grupos.unshift(numero.slice(-3));
        //             numero = numero.slice(0, -3);
        //         }

        //         const numeroFormateado = grupos.join(".");

        //         // Asignar el valor formateado al modelo
        //         vue_terceros.registro.identificacion = numeroFormateado || "";
        //     } else {
        //         // Manejar caso en el que tipoIdentificacion no es válido
        //         // Puedes agregar lógica adicional aquí si es necesario
        //     }
        // },
        vaciarCampos() {
            this.registro.id = "";
            this.registro.nombres = "";
            this.registro.apellidos = "";
            this.registro.tipoIdentificacion = "";
            this.registro.identificacion = "";
            this.registro.telefono = "";
            this.registro.email = "";
            this.registro.municipio = "";
            this.registro.direccion = "";
            this.registro.idUsuarioCrea = "";
            this.registro.fechaCrea = "";
            this.registro.razonSocial = "";
            this.registro.nombreContacto = "";
            this.registro.estado = true;
            $(".accion").prop("disabled", false);
            $("#sel_tipo_identificacion").val(0).trigger("change");
            $("#sel_municipio").val(0).trigger("change");
            // $("#sel_estado").val(0).trigger("change");
            if ($.fn.dataTable.isDataTable("#table_obras")) {
                var table = $("#table_obras").DataTable();
                table.destroy();
            }
            this.obras = [];
            this.adjuntosTerceros = [];
        },
        Nuevo() {
            this.botonMostrar = "Nuevo";
            this.vaciarCampos();
            this.obtenerIdCreacionTercero();
            $(".accion").prop("disabled", false);
            $("#div_main").css("display", "none");
            $("#div_detalle").css("visibility", "visible");
            $("#div_detalle").css("display", "");
            this.obras.length = 0;
            this.adjuntosTerceros.length = 0;
        },
        // Lee el tercero del enlace directo (/terceros?cliente=123). Se mantiene el
        // parámetro viejo por los correos que ya se enviaron con ?idTercero=123.
        obtenerTerceroDeLaUrl() {
            var parametros = new URLSearchParams(window.location.search);
            return (
                parametros.get("cliente") || parametros.get("idTercero") || null
            );
        },
        volverMain() {
            // Se limpia la url para que al refrescar no vuelva a abrir el tercero.
            if (window.history && this.obtenerTerceroDeLaUrl() != null) {
                window.history.replaceState({}, "", "/terceros");
            }
            $("#div_main").css("display", "block");
            $("#div_detalle").css("visibility", "hidden");
            $("#div_detalle").css("display", "none");
            this.registro.id = "";
            var table = $("#table_obras").DataTable();
            table.destroy();
            // if ($.fn.dataTable.isDataTable("#table_obras")) {
            // }
        },
        Crear() {
            var tiposIdentificacion = document.getElementById(
                "sel_tipo_identificacion"
            ).value;
            // var idEstado = document.getElementById("sel_estado").value;
            var idMunicipio = document.getElementById("sel_municipio").value;
            if (
                tiposIdentificacion == 0 ||
                tiposIdentificacion == null ||
                tiposIdentificacion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione tipo de identificacion",
                });
                return false;
            }
            if (
                idMunicipio == 0 ||
                idMunicipio == null ||
                idMunicipio == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione municipio",
                });
                return false;
            }
            if (this.registro.identificacion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese identificación",
                });
                return false;
            }
            var identificacion = this.registro.identificacion
                .split(" ")
                .join("")
                .split(".")
                .join("");

            if (this.registro.telefono == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese teléfono",
                });
                return false;
            }
            if (this.registro.email == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese email",
                });
                return false;
            }
            if (
                this.registro.nombres == "" &&
                this.registro.tipoIdentificacion != 6
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombres",
                });
                return false;
            }
            if (
                this.registro.apellidos == "" &&
                this.registro.tipoIdentificacion != 6
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese apellidos",
                });
                return false;
            }
            if (
                this.registro.tipoIdentificacion == 6 &&
                this.registro.razonSocial == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese Razón social",
                });
                return false;
            }
            if (
                this.registro.tipoIdentificacion == 6 &&
                this.registro.nombreContacto == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombre de Contacto",
                });
                return false;
            }
            if (this.registro.direccion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese direccion",
                });
                return false;
            }
            if (
                this.registro.tipoIdentificacion == 6 &&
                this.registro.razonSocial == "" &&
                this.registro.nombreContacto == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese los datos de la empresa",
                });
                return false;
            }
            var isValidEmail = vue_global.ajax_validarCorreoElectronico(
                this.registro.email
            );
            if (isValidEmail == false) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese un correo valido",
                });
                return false;
            }
            this.registro.tipoIdentificacion = tiposIdentificacion;
            this.registro.municipio = idMunicipio;

            identificacion = identificacion.toString().replace(/[^\d]/g, "");

            this.registro.identificacion = identificacion;

            vue_global.ajax_peticion("CrearTercero", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        let nombreCliente = this.registro.tipoIdentificacion == 6 ? this.registro.razonSocial : this.registro.nombres+' '+this.registro.apellidos;
                        let identificacion = this.registro.identificacion;

                        let destinatariosArray = respuesta.destinatariosArray;
                        let asunto = "Nuevo Cliente";

                        var CuerpoMensaje = `<p>Te informamos la creación de un nuevo cliente</p>
                                    <p> Identificación: ${identificacion}</p>
                                    <p> Nombre:  ${nombreCliente}  </p>`;
                        vue_global.enviar_correo_estandar(destinatariosArray, asunto, CuerpoMensaje);

                        this.volverMain();
                        this.vaciarCampos();
                        this.Listar();
                        location.reload();
                    }
                },
            ]);
        },

       
        Listar() {
            if ($.fn.dataTable.isDataTable("#table_terceros")) {
                var table = $("#table_terceros").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarTerceros", null, [
                (respuesta) => {
                    this.terceros = respuesta.terceros;
                    this.tercerosold = respuesta.terceros;
                    this.municipios = respuesta.municipios;
                    this.tiposIdentificacion = respuesta.tiposIdentificacion;
                    this.Tipouser = respuesta.Tipouser;
                    this.idActual = respuesta.idActual;

                    $("#table_terceros").css("visibility", "visible");
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion(
                            "table_terceros",
                            25
                        );
                        // setTimeout(() => {
                        // $("#table_terceros").DataTable({
                        //     order: [[0, "desc"]],
                        //     searching: false,
                        //     destroy: true,
                        //     // bPaginate: false,
                        //     bLengthChange: false,
                        //     bInfo: false,
                        //     bFilter: true,
                        //     language: {
                        //         decimal: "",
                        //         emptyTable: "No hay información",
                        //         info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                        //         infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
                        //         infoFiltered:
                        //             "(Filtrado de _MAX_ total entradas)",
                        //         infoPostFix: "",
                        //         thousands: ",",
                        //         lengthMenu: "Mostrar _MENU_ Entradas",
                        //         loadingRecords: "Cargando...",
                        //         processing: "Procesando...",
                        //         search: "Buscar:",
                        //         zeroRecords: "Sin resultados encontrados",
                        //         paginate: {
                        //             first: "Primero",
                        //             last: "Ultimo",
                        //             next: "Siguiente",
                        //             previous: "Anterior",
                        //         },
                        //     },
                        // });
                        // }, 500);
                    });
                    if (this.terceros.length > 0 || this.terceros.length == 0) {
                        setTimeout(() => {
                            $("#layout-wrapper").css("display", "");
                            $("#cargando-skala").css("display", "none");
                        }, 1000);
                    }
                    this.obras = [];
                    // location.reload()
                },
            ]);
        },
        filtrarArray(dato) {
            var arrayItems = this.tercerosold;
            if (dato == "start") {
                this.terceros = this.tercerosold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.terceros = result;
            }
            this.iniciarTabla("table_terceros");
        },
        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.terceros = this.tercerosold;
                this.iniciarTabla("table_terceros");
                return false;
            }
            if (this.tercerosold.length == 0) {
                this.tercerosold = this.terceros;
            }
            var personas = this.tercerosold;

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
            this.terceros = personasFiltradas;
            this.iniciarTabla("table_terceros");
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
        obtenerIdCreacionTercero() {
            vue_global.ajax_peticion("obtenerIdCreacionTercero", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.registro.id = respuesta.idCreacion;
                        this.registro.idTercero = respuesta.idCreacion;
                    }
                },
            ]);
        },
        Mostrar(id, accion) {
            this.obras = [];
            if ($.fn.dataTable.isDataTable("#table_obras")) {
                var table = $("#table_obras").DataTable();
                table.destroy();
            }
            this.botonMostrar = "Mostrar";
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarTercero", this.registro, [
                (respuesta) => {
                    $("#div_main").css("display", "none");
                    $("#div_detalle").css("visibility", "visible");
                    $("#div_detalle").css("display", "");

                    this.registro.id = respuesta.tercero.id;
                    this.registro.idTercero = respuesta.tercero.id;
                    this.registroObra.idTercero = respuesta.tercero.id;
                    this.registro.nombres = respuesta.tercero.nombres;
                    this.registro.apellidos = respuesta.tercero.apellidos;
                    this.registro.tipoIdentificacion =
                        respuesta.tercero.tipoIdentificacion;
                    this.registro.telefono = respuesta.tercero.telefono;
                    this.registro.email = respuesta.tercero.email;
                    this.registro.municipio = respuesta.tercero.municipio;
                    this.registro.direccion = respuesta.tercero.direccion;
                    this.registro.idUsuarioCrea =
                        respuesta.tercero.idUsuarioCrea;
                    this.registro.fechaCrea = respuesta.tercero.fechaCrea;
                    this.registro.razonSocial = respuesta.tercero.razon_social;
                    this.registro.nombreContacto =
                        respuesta.tercero.nombre_contacto;
                    this.registro.dv = respuesta.tercero.dv;

                    // // this.registro.identificacion = this.listarIdentificaciones(
                    //     respuesta.tercero.identificacion,
                    //     respuesta.tercero.tipoIdentificacion
                    // );
                    this.registro.identificacion = this.milesNumeros(
                        respuesta.tercero.identificacion
                    );

                    // this.registro.identificacion =
                    //     respuesta.tercero.identificacion;
                    // this.registro.estado = respuesta.tercero.estado;
                    if (respuesta.tercero.estado == 0) {
                        this.registro.estado = false;
                    } else {
                        this.registro.estado = true;
                    }
                    if (respuesta.tercero.check_sagrilaft == 0) {
                        this.registro.check_sagrilaft = false;
                    } else {
                        this.registro.check_sagrilaft = true;
                    }
                    //iniciar los selects
                    $("#sel_tipo_identificacion")
                        .val(respuesta.tercero.tipoIdentificacion)
                        .trigger("change");
                    // $("#sel_estado")
                    //     .val(respuesta.tercero.estado)
                    //     .trigger("change");
                    $("#sel_municipio")
                        .val(respuesta.tercero.municipio)
                        .trigger("change");

                    this.$nextTick(() => {
                        this.ListarObra();
                        this.ListarArchivosTerceros();
                    });
                    switch (accion) {
                        case "editar":
                            this.botonMostrar = "Mostrar";
                            $(".accion").prop("disabled", false);
                            $("#btn_actualizar").show();
                            break;
                        case "ver":
                            this.botonMostrar = "Ver";
                            $(".accion").prop("disabled", true);
                            $("#btn_actualizar").hide();
                            break;
                    }
                },
            ]);
        },
        milesNumeros(numero) {
            if (numero != 0 && numero != null) {
                return numero
                    .toString()
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
            } else if (numero == 0) {
                return numero;
            } else {
                return numero;
            }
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
                            "EliminarTercero",
                            this.registro,
                            [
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
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var isValidEmail =
                            vue_global.ajax_validarCorreoElectronico(
                                this.registro.email
                            );
                        if (isValidEmail == false) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese un correo valido",
                            });
                            return false;
                        }
                        var tiposIdentificacion = document.getElementById(
                            "sel_tipo_identificacion"
                        ).value;
                        // var idEstado = document.getElementById("sel_estado").value;
                        var idMunicipio =
                            document.getElementById("sel_municipio").value;
                        if (
                            tiposIdentificacion == 0 ||
                            tiposIdentificacion == null ||
                            tiposIdentificacion == undefined
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione tipo de identificacion",
                            });
                            return false;
                        }

                        if (
                            idMunicipio == 0 ||
                            idMunicipio == null ||
                            idMunicipio == undefined
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione municipio",
                            });
                            return false;
                        }
                        if (this.registro.identificacion == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese identificación",
                            });
                            return false;
                        }

                        var identificacion = this.registro.identificacion
                            .split(" ")
                            .join("")
                            .split(".")
                            .join("");

                        if (this.registro.telefono == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese teléfono",
                            });
                            return false;
                        }
                        if (this.registro.email == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese email",
                            });
                            return false;
                        }
                        if (
                            this.registro.nombres == "" &&
                            this.registro.tipoIdentificacion != 6
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese nombres",
                            });
                            return false;
                        }
                        if (
                            this.registro.apellidos == "" &&
                            this.registro.tipoIdentificacion != 6
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese apellidos",
                            });
                            return false;
                        }
                        if (
                            this.registro.tipoIdentificacion == 6 &&
                            this.registro.razonSocial == ""
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese Razón social",
                            });
                            return false;
                        }
                        if (
                            this.registro.tipoIdentificacion == 6 &&
                            this.registro.nombreContacto == ""
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese nombre de Contacto",
                            });
                            return false;
                        }
                        if (this.registro.direccion == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese direccion",
                            });
                            return false;
                        }

                        this.registro.identificacion = identificacion;
                        this.registro.tipoIdentificacion = tiposIdentificacion;
                        // this.registro.estado = idEstado;
                        this.registro.municipio = idMunicipio;
                        vue_global.ajax_peticion(
                            "ActualizarTercero",
                            this.registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.Listar();
                                        this.obras = [];
                                        this.volverMain();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        VaciarCamposObras() {
            this.registroObra.id = "";
            this.registroObra.nombre = "";
            this.registroObra.direccion = "";
            this.registroObra.idMunicipio = "";
            this.registroObra.idUsuarioCrea = "";
            this.registroObra.fechaCrea = "";
            this.registroObra.nombreContacto = "";
            this.registroObra.correoContacto = "";
            this.registroObra.telefonoContacto = "";
            this.registroObra.nombre_lugar_exterior = "";
            $("#sel_municipio_obra").val(0).trigger("change");
        },
        NuevoObra() {
            // this.registroObra.idTercero = this.registro.id;
            this.VaciarCamposObras();
            this.botonMostrarObra = "Nuevo";
        },
        CrearObra() {
            var idMunicipio = $("#sel_municipio_obra").val();
            if (
                idMunicipio == "" ||
                idMunicipio == 0 ||
                idMunicipio == null ||
                idMunicipio == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione municipio",
                });
                return false;
            }
            if (this.registroObra.nombre == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombre",
                });
                return false;
            }
            if (this.registroObra.direccion == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese direccion",
                });
                return false;
            }
            this.registroObra.idMunicipio = idMunicipio;

            this.registroObra.idTercero = this.registro.id;
            vue_global.ajax_peticion("CrearObra", this.registroObra, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                    });
                    if (respuesta.Tipo == "success") {
                        $("#exampleModalgrid").modal("hide");
                        this.VaciarCamposObras();
                        this.ListarObra();
                    }
                },
            ]);
        },
        ListarObra() {
            this.obras = [];
            var idTercero = this.registro.id;
            var registro = {
                idTercero: idTercero,
            };
            if ($.fn.dataTable.isDataTable("#table_obras")) {
                var table = $("#table_obras").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarObras", registro, [
                (respuesta) => {
                    this.obras = respuesta.obras;
                    $("#table_obras").css("visibility", "visible");
                    this.$nextTick(() => {
                        // setTimeout(() => {
                        $("#table_obras").DataTable({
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
                },
            ]);
        },
        MostrarObra(id, accion) {
            this.botonMostrarObra = "Mostrar";
            this.registroObra.id = id;
            vue_global.ajax_peticion("MostrarObra", this.registroObra, [
                (respuesta) => {
                    this.registroObra.id = respuesta.obra.id;
                    this.registroObra.nombre = respuesta.obra.nombre;
                    this.registroObra.direccion = respuesta.obra.direccion;
                    this.registroObra.idMunicipio = respuesta.obra.idMunicipio;

                    $("#sel_municipio_obra")
                        .val(respuesta.obra.idMunicipio)
                        .trigger("change");

                    this.$nextTick(() => {
                        this.registroObra.nombre_lugar_exterior =
                            respuesta.obra.nombre_lugar_exterior;
                        this.registroObra.nombreContacto =
                            respuesta.obra.nombreContacto;
                        this.registroObra.correoContacto =
                            respuesta.obra.correoContacto;
                        this.registroObra.telefonoContacto =
                            respuesta.obra.telefonoContacto;
                    });
                    $("#exampleModalgrid").modal("show");
                    // this.ListarObra();
                    // switch (accion) {
                    //     case "editar":
                    //         this.botonMostrar = "Mostrar";
                    //         $(".accion").prop("disabled", false);
                    //         $("#btn_actualizar").show();
                    //         break;
                    //     case "ver":
                    //         this.botonMostrar = "Ver";
                    //         $(".accion").prop("disabled", true);
                    //         $("#btn_actualizar").hide();
                    //         break;
                    // }
                },
            ]);
        },
        EliminarObra(id) {
            this.registroObra.id = id;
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
                            "EliminarObra",
                            this.registroObra,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarObra();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        ActualizarObra() {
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
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, actualizar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        var idMunicipio = $("#sel_municipio_obra").val();
                        if (
                            idMunicipio == "" ||
                            idMunicipio == 0 ||
                            idMunicipio == null ||
                            idMunicipio == undefined
                        ) {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor seleccione municipio",
                            });
                            return false;
                        }
                        if (this.registroObra.nombre == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese nombre",
                            });
                            return false;
                        }
                        if (this.registroObra.direccion == "") {
                            Swal.fire({
                                icon: "warning",
                                title: "Alerta",
                                text: "Por favor ingrese direccion",
                            });
                            return false;
                        }
                        this.registroObra.idMunicipio = idMunicipio;
                        vue_global.ajax_peticion(
                            "ActualizarObra",
                            this.registroObra,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1500,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        $("#exampleModalgrid").modal("hide");
                                        this.ListarObra();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        vaciarCamposAdjunto() {
            $(".dropify-clear").click();
            $("#txt_nombre_documento").val("");
            this.registroAdjunto.confecha = true;
            $("#txt_fecha_documento").val("");
        },
        NuevoAdjunto() {
            this.botonMostrarAdjunto = "Nuevo";
            this.vaciarCamposAdjunto();
        },
        GuardarArchivoTercero() {
            $("#btn_guardar_adjunto").prop("disabled", true);
            var nombre = $("#txt_nombre_documento").val();
            var fecha = $("#txt_fecha_documento").val();
            var confecha = this.registroAdjunto.confecha;
            var idTercero = this.registro.id;
            if (nombre == "" || nombre == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombre archivo",
                });
                $("#btn_guardar_adjunto").prop("disabled", false);
                return false;
            }
            if (fecha == "" || fecha == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese fecha vigencia",
                });
                $("#btn_guardar_adjunto").prop("disabled", false);
                return false;
            }
            var archivo = $("#file_imagen").val();
            if (archivo.length > 0) {
                // Aquí puedes realizar las acciones adicionales que desees cuando el campo no esté vacío
            } else {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese un archivo",
                });
                $("#btn_guardar_adjunto").prop("disabled", false);
                return false;
                // Aquí puedes realizar las acciones adicionales que desees cuando el campo esté vacío
            }
            var registro = {
                nombre: nombre,
                idTercero: idTercero,
                fecha: fecha,
                confecha: confecha,
            };
            vue_global.ajax_archivo_peticion(
                "guardarArchivoTercero",
                "file_imagen",
                registro,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            $("#ModalArchivo").modal("hide");
                            this.ListarArchivosTerceros();
                        }
                    },
                ]
            );
            setTimeout(() => {
                $("#btn_guardar_adjunto").prop("disabled", false);
            }, 2000);
        },
        ListarArchivosTerceros() {
            var idTercero = this.registro.id;
            var registro = {
                idTercero: idTercero,
            };
            // if ($.fn.dataTable.isDataTable("#table_obras")) {
            //     var table = $("#table_obras").DataTable();
            //     table.destroy();
            // }
            vue_global.ajax_peticion("ListarArchivosTerceros", registro, [
                (respuesta) => {
                    this.adjuntosTerceros = respuesta.listarAdjuntos;
                },
            ]);
        },
        // MostrarArchivo(rutaUrl, extension) {

        //     $("#frame_vale").attr("src", "");
        //     var extensionesImagen = [
        //         "png",
        //         "jpg",
        //         "jpeg",
        //         "gif",
        //         "bmp",
        //         "ico",
        //         "svg",
        //         "webp",
        //     ];
        //     var esImagen = extensionesImagen.includes(extension);
        //     var $viewer = esImagen
        //         ? ""
        //         : "https://view.officeapps.live.com/op/view.aspx?src=";
        //     $("#frame_vale").attr("src", $viewer + rutaUrl);
        //     $("#iframeModal").modal("show");
        // },
        MostrarArchivo(rutaUrl, extension) {
            // Verificar si es un archivo de imagen
            var esImagen = /\.(png|jpg|jpeg|gif|bmp|ico|svg|webp)$/i.test(
                rutaUrl
            );

            var esOffice = /\.(doc|docx|xls|xlsx|ppt|pptx)$/i.test(extension);
            // URL del visor de PDF de Google Docs
            var visorPdf = "https://docs.google.com/viewer?url=";
            // Si es una imagen o un archivo PDF, mostrarlo en el modal
            if (esImagen) {
                // Construir la URL completa
                var urlCompleta = rutaUrl;
                // var urlCompleta = "https://gofile.me/7iqzo/U7XXYeryJ";
                // var urlCompleta = "190.0.27.6/Skala/29-1024x896-1506774890_1700587614.jpg";
                // Establecer la URL en el iframe
                $("#frame_vale").attr("src", urlCompleta);
                $("#iframeModal").modal("show");
            } else if (esOffice) {
                // Construir la URL completa
                // var urlCompleta = visorPdf + rutaUrl;
                var urlCompleta =
                    visorPdf + "https://gofile.me/7iqzo/9jxdGtty4";
                // Establecer la URL en el iframe
                $("#frame_vale").attr("src", urlCompleta);
                $("#iframeModal").modal("show");
            } else if (extension.toLowerCase() === "pdf") {
                $("#frame_vale").attr("src", rutaUrl);
                $("#iframeModal").modal("show");
            } else {
                // Archivo no compatible, mostrar un mensaje de error
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "El tipo de archivo no es compatible.",
                });
            }
        },

        ShowLoding() {
            Swal.fire({
                title: 'Cargando...',
                text: 'Por favor, espera un momento.',
                allowOutsideClick: true, // Evitar que se cierre la alerta al hacer clic fuera de ella
                didOpen: () => {
                    Swal.showLoading(); // Mostrar el ícono de carga
                }
            });
        
        },
        CloseLoading() {
            Swal.close(); // Cerrar la alerta
        },
       
        MostrarArchivoNas(id, extension) {
            // Preparar los datos que se enviarán en la petición
            const registro = { id: id };
        
            // Obtener el protocolo y dominio actual
            const baseUrl = `${window.location.protocol}//${window.location.host}`;
        
            // Realizar la petición AJAX
            this.ShowLoding();
            vue_global.ajax_peticion("mostrarDocumentoTercerosNas", registro, [
                (respuesta) => {

                    console.log(respuesta);

                    
                    
                    if (!respuesta.url) {
                        Swal.fire({
                            icon: "info",
                            title: "alerta",
                            text:respuesta.error,
                        });
                        return false;
                    }
                    // Asumiendo que 'respuesta' es un objeto que contiene 'url' como parte del JSON retornado por el servidor
                    var rutaUrl = respuesta.url;
        
                    // Verificar si es un archivo de imagen
                    var esImagen = /\.(png|jpg|jpeg|gif|bmp|ico|svg|webp)$/i.test(rutaUrl);
        
                    // Verificar si es un archivo de Office (Word, Excel, PowerPoint)
                    var esOffice = /\.(doc|docx|xls|xlsx|ppt|pptx)$/i.test(extension);
        
                    // URL del visor de PDF de Google Docs
                    var visorPdf = "https://docs.google.com/viewer?url=";
        
                    // Verificar si la URL de la respuesta es válida
                    if (rutaUrl) {
                        // Completar la URL si es relativa
                        if (!rutaUrl.startsWith('http')) {
                            rutaUrl =  rutaUrl;
                        }
        
                        // Si es una imagen o un archivo PDF, mostrarlo en el modal
                        if (esImagen) {
                            // Establecer la URL en el iframe
                            $("#frame_vale").attr("src", rutaUrl);
                            $("#iframeModal").modal("show");
                        } else if (esOffice) {
                            // Usar el visor de Google Docs para archivos de Office
                            var urlCompleta = visorPdf + encodeURIComponent(rutaUrl);
                            $("#frame_vale").attr("src", urlCompleta);
                            $("#iframeModal").modal("show");
                        } else if (extension.toLowerCase() === "pdf") {
                            $("#frame_vale").attr("src", rutaUrl);
                            $("#iframeModal").modal("show");
                        } else {
                            // Archivo no compatible, mostrar un mensaje de error
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: "El tipo de archivo no es compatible.",
                            });
                        }
                        this.CloseLoading();
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "No se pudo obtener la URL del archivo.",
                        });
                    }
                }
            ]);
        },
        descargarDocumentoNas(id) {
            var self=this;
            self.ShowLoding();
            $.ajax({
                url: '/descargarDocumentoNas/' + id, // La URL de tu endpoint en Laravel
                method: 'GET',
                success: function(response) {
                    if (response.url) {
                        // Abrir el archivo en una nueva pestaña
                        window.open(response.url, '_blank');
                        self.CloseLoading();
                    } else {
                        // Manejar el caso en que no se devuelve una URL
                        Swal.fire({
                            title: 'Error',
                            text: 'No se pudo obtener el documento. Inténtelo de nuevo más tarde.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Manejar errores de la solicitud
                    console.error('Error al descargar el documento:', error);
                    Swal.fire({
                        title: 'Error',
                        text: 'No se pudo obtener el documento. Inténtelo de nuevo más tarde.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            });
        },   
        
        


        // descargarDocumentoNas2(id) {
        //     let url='/descargarDocumentoNas/' + id;
        //     window.open(url, '_blank');
        // },
        // descargarDocumentoNas(id) {
        //     $.ajax({
        //         url: '/descargarDocumentoNas/' + id, // La URL de tu endpoint en Laravel
        //         method: 'GET',
        //         xhrFields: {
        //             responseType: 'blob' // Asegura que el contenido se maneje como un Blob
        //         },
        //         success: function(response, status, xhr) {
        //             // Obtener el nombre del archivo desde el encabezado Content-Disposition
        //             const disposition = xhr.getResponseHeader('Content-Disposition');
        //             let fileName = 'archivo'; // Nombre por defecto
        
        //             if (disposition && disposition.indexOf('filename=') !== -1) {
        //                 const regex = /filename="(.+)"/;
        //                 const matches = regex.exec(disposition);
        //                 if (matches != null && matches[1]) {
        //                     fileName = matches[1];
        //                 }
        //             }
        
        //             // Crear un enlace temporal para descargar el archivo
        //             const url = window.URL.createObjectURL(new Blob([response]));
        //             const a = document.createElement('a');
        //             a.href = url;
        //             a.download = fileName; // Usa el nombre del archivo extraído del encabezado
        //             document.body.appendChild(a);
        //             a.click();
        //             window.URL.revokeObjectURL(url);
        //         },
        //         error: function(xhr, status, error) {
        //             // Manejar errores de la solicitud
        //             console.error('Error al descargar el documento:', error);
        //             alert('No se pudo obtener el documento. Inténtelo de nuevo más tarde.');
        //         }
        //     });
        // },

        // mostrarDocumentoNas(id) {
        //     $.ajax({
        //         url: '/descargarDocumentoNas/' + id, // La URL de tu endpoint en Laravel
        //         method: 'GET',
        //         xhrFields: {
        //             responseType: 'blob' // Asegura que el contenido se maneje como un Blob
        //         },
        //         success: function(response, status, xhr) {
        //             // // Obtener el nombre del archivo desde el encabezado Content-Disposition
        //             // const disposition = xhr.getResponseHeader('Content-Disposition');
        //             // let fileName = 'archivo'; // Nombre por defecto
        
        //             // if (disposition && disposition.indexOf('filename=') !== -1) {
        //             //     const regex = /filename="(.+)"/;
        //             //     const matches = regex.exec(disposition);
        //             //     if (matches != null && matches[1]) {
        //             //         fileName = matches[1];
        //             //     }
        //             // }
        
        //             // // Crear un Blob URL y abrirlo en una nueva pestaña
        //             // const url = window.URL.createObjectURL(new Blob([response]));
                    
        //             // // Intentar abrir el archivo en una nueva pestaña
        //             // const newTab = window.open(url, '_blank');
                    
        //             // // Verificar si la pestaña se abrió correctamente
        //             // if (!newTab) {
        //             //     // Si la pestaña no se abre, mostrar una opción de descarga
        //             //     const a = document.createElement('a');
        //             //     a.href = url;
        //             //     a.download = fileName; // Usa el nombre del archivo extraído del encabezado
        //             //     document.body.appendChild(a);
        //             //     a.click();
        //             //     window.URL.revokeObjectURL(url);
        //             // } else {
        //             //     // Si la pestaña se abrió, revocar el URL después de un tiempo
        //             //     setTimeout(() => {
        //             //         window.URL.revokeObjectURL(url);
        //             //     }, 1000);
        //             // }

        //              // Obtener el nombre del archivo desde el encabezado Content-Disposition
        //             const disposition = xhr.getResponseHeader('Content-Disposition');
        //             let fileName = 'archivo'; // Nombre por defecto

        //             if (disposition && disposition.indexOf('filename=') !== -1) {
        //                 const regex = /filename="(.+)"/;
        //                 const matches = regex.exec(disposition);
        //                 if (matches != null && matches[1]) {
        //                     fileName = matches[1];
        //                 }
        //             }

        //             // Obtener el tipo MIME desde el encabezado Content-Type
        //             const mimeType = xhr.getResponseHeader('Content-Type');
                    
        //             // Crear un Blob URL con el tipo MIME
        //             const blob = new Blob([response], { type: mimeType });
        //             const url = window.URL.createObjectURL(blob);
                    
        //             // Intentar abrir el archivo en una nueva pestaña
        //             const newTab = window.open(url, '_blank');
                    
        //             // Verificar si la pestaña se abrió correctamente
        //             if (!newTab) {
        //                 // Si la pestaña no se abre, mostrar una opción de descarga
        //                 const a = document.createElement('a');
        //                 a.href = url;
        //                 a.download = fileName; // Usa el nombre del archivo extraído del encabezado
        //                 document.body.appendChild(a);
        //                 a.click();
        //                 window.URL.revokeObjectURL(url);
        //             } else {
        //                 // Si la pestaña se abrió, revocar el URL después de un tiempo
        //                 setTimeout(() => {
        //                     window.URL.revokeObjectURL(url);
        //                 }, 1000);
        //             }
        //         },
        //         error: function(xhr, status, error) {
        //             // Manejar errores de la solicitud
        //             console.error('Error al abrir el documento:', error);
        //             alert('No se pudo obtener el documento. Inténtelo de nuevo más tarde.');
        //         }
        //     });
        // },
        

        ActualizarArchivoTercero() {
            $("#btn_actualizar_adjunto").prop("disabled", true);
            var id = this.registroAdjunto.id;
            var nombre = $("#txt_nombre_documento").val();
            var fecha = $("#txt_fecha_documento").val();
            var confecha = this.registroAdjunto.confecha;
            var idTercero = this.registro.id;
            if (nombre == "" || nombre == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese nombre archivo",
                });
                $("#btn_actualizar_adjunto").prop("disabled", false);
                return false;
            }
            if (fecha == "" || fecha == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese fecha vigencia",
                });
                $("#btn_actualizar_adjunto").prop("disabled", false);
                return false;
            }
            var archivo = $("#file_imagen").val();
            if (archivo.length > 0) {
                // Aquí puedes realizar las acciones adicionales que desees cuando el campo no esté vacío
            } else {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese un archivo",
                });
                $("#btn_actualizar_adjunto").prop("disabled", false);
                return false;
                // Aquí puedes realizar las acciones adicionales que desees cuando el campo esté vacío
            }
            var registro = {
                nombre: nombre,
                idTercero: idTercero,
                fecha: fecha,
                confecha: confecha,
                idAdjunto: id,
            };
            vue_global.ajax_archivo_peticion(
                "ActualizarArchivoTercero",
                "file_imagen",
                registro,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            $("#ModalArchivo").modal("hide");
                            this.ListarArchivosTerceros();
                        }
                    },
                ]
            );
            setTimeout(() => {
                $("#btn_actualizar_adjunto").prop("disabled", false);
            }, 2000);
        },
        EliminarAdjunto(id) {
            // this.registroObra.id = id;
            var registro = {
                id: id,
            };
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
                        vue_global.ajax_peticion("EliminarAdjunto", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1500,
                                });
                                if (respuesta.Tipo == "success") {
                                    this.ListarArchivosTerceros();
                                }
                            },
                        ]);
                    }
                });
        },
        MostrarInformacionArchivo(id) {
            var registro = {
                id: id,
            };
            vue_global.ajax_peticion("MostrarInformacionArchivo", registro, [
                (respuesta) => {
                    this.registroAdjunto.id = respuesta.adjunto.id;

                    $(".dropify-clear").click();
                    $("#txt_nombre_documento").val(respuesta.adjunto.nombre);
                    this.registroAdjunto.confecha = true;
                    $("#txt_fecha_documento").val(
                        respuesta.adjunto.fechaVigencia
                    );
                    this.botonMostrarAdjunto = "Mostrar";
                    $("#ModalArchivo").modal("show");
                    var dropifyElement = $("#file_imagen");
                    // Obtén el objeto Dropify asociado al elemento
                    var dropify = dropifyElement.data("dropify");
                    // Destruir la instancia de Dropify existente
                    if (dropify) {
                        dropify.destroy();
                    }
                    var defaultImageUrl = respuesta.adjunto.url;
                    var dropifyElement = document.getElementById("file_imagen");
                    // Inicializa Dropify con la imagen predeterminada
                    var dropify = new Dropify(dropifyElement, {
                        defaultFile: defaultImageUrl,
                    });
                    // // Actualiza la imagen predeterminada si es necesario
                    dropify.destroy();
                    dropify.settings.defaultFile = defaultImageUrl;
                    dropify.init();
                },
            ]);
        },
        CambiarCheckSagrilaft(){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea cambiar el estado del sagrilaft a este registro?",
                    text: "El registro tomará los cambios",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "SI, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            check_sagrilaft:this.registro.check_sagrilaft,
                            id: this.registro.id
                        };
                        vue_global.ajax_peticion("CambiarCheckSagrilaft", registro, [
                            (respuesta) => {
                                this.volverMain();
                                this.Listar();
                            }
                        ]);
                    }else{
                        this.registro.check_sagrilaft = !this.registro.check_sagrilaft;
                        // this.registro.check_sagrilaft = false;
                    }
                });

        },
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        /**
         * Cuando se carga la pagina necesito recibir
         */
        $(".select2").select2();
        $(".select2Obra").select2({
            dropdownParent: $("#exampleModalgrid"),
        });
        $(".dropify").dropify({
            messages: {
                default: "Arrastre y suelte un archivo aquí o haga clic",
                replace: "Arrastrar y soltar o hacer clic para reemplazar",
                remove: "Eliminar",
                error: "Ooops, sucedió algo malo.",
            },
        });
        this.Listar();

        this.$nextTick(() => {
            // Enlace directo al tercero, se usa en los correos de notificación:
            // /terceros/123 abre el detalle del cliente apenas carga.
            var idTerceroUrl = this.obtenerTerceroDeLaUrl();
            if (idTerceroUrl != null && idTerceroUrl != "") {
                this.Mostrar(idTerceroUrl, "ver");
                return;
            }
            if (
                window.localStorage.getItem("idClienteCompartido") !== null &&
                window.localStorage.getItem("idClienteCompartido") != ""
            ) {
                var id = window.localStorage.getItem("idClienteCompartido");
                var accion = "editar";
                console.log("soy este id" + id);

                this.Mostrar(id, accion);

                setTimeout(() => {
                    window.localStorage.removeItem("idClienteCompartido");
                }, 100);
            }
        });

        // vue_synilogy.getTokenSynology();
    },
});
$("#sel_tipo_identificacion").change(function () {
    var tipoId = $("#sel_tipo_identificacion").val();

    vue_terceros.registro.tipoIdentificacion = tipoId;
    if (vue_terceros.botonMostrar == "Ver") {
        var dato = $("#txt_identificacion").val();
        let numero = dato.toString().replace(/[^\d]/g, "");
        let numeroCadena = numero.toString();
        // Separar el último dígito
        if (vue_terceros.registro.tipoIdentificacion == 6) {
            var ultimoDigito = numeroCadena.slice(-1);
            // Eliminar el último dígito de la cadena
            numeroCadena = numeroCadena.slice(0, -1);
        }
        // Dividir la cadena en grupos de 3 dígitos desde el final
        let grupos = [];
        while (numeroCadena.length > 0) {
            grupos.unshift(numeroCadena.slice(-3));
            numeroCadena = numeroCadena.slice(0, -3);
        }
        // Unir los grupos con puntos y agregar el último dígito separado por "-"
        if (vue_terceros.registro.tipoIdentificacion == 6) {
            var numeroFormateado = grupos.join(".") + "-" + ultimoDigito;
        } else {
            var numeroFormateado = grupos.join(".");
        }
        if (numero.length === 0) {
            vue_terceros.registro.identificacion = "";
        } else {
            vue_terceros.registro.identificacion = numeroFormateado;
        }
    }
});
$("#txt_identificacion").on("change", function () {
    if (
        $("#sel_tipo_identificacion").val() != 7 &&
        vue_terceros.botonMostrar == "Ver"
    ) {
        var dato = $("#txt_identificacion").val();
        let numero = dato.toString().replace(/[^\d]/g, "");
        let numeroCadena = numero.toString();
        // Separar el último dígito
        if (vue_terceros.registro.tipoIdentificacion == 6) {
            var ultimoDigito = numeroCadena.slice(-1);
            // Eliminar el último dígito de la cadena
            numeroCadena = numeroCadena.slice(0, -1);
        }
        // Dividir la cadena en grupos de 3 dígitos desde el final
        let grupos = [];
        while (numeroCadena.length > 0) {
            grupos.unshift(numeroCadena.slice(-3));
            numeroCadena = numeroCadena.slice(0, -3);
        }
        // Unir los grupos con puntos y agregar el último dígito separado por "-"
        if (vue_terceros.registro.tipoIdentificacion == 6) {
            var numeroFormateado = grupos.join(".") + "-" + ultimoDigito;
        } else {
            var numeroFormateado = grupos.join(".");
        }
        if (numero.length === 0) {
            vue_terceros.registro.identificacion = "";
        } else {
            vue_terceros.registro.identificacion = numeroFormateado;
        }
    }
});
$("#sel_search_estado_table").change(function () {
    if (vue_terceros.tercerosold.length == 0) {
        vue_terceros.tercerosold = vue_terceros.terceros;
    }
    var dato = $("#sel_search_estado_table").val();
    vue_terceros.filtrarArray(dato);
});

$("#sel_municipio_obra").change(function () {
    var dato = $("#sel_municipio_obra").val();

    if (dato != 1101) {
        vue_terceros.mostrarLugarExterior = false;
        vue_terceros.registroObra.nombre_lugar_exterior = "";
    } else {
        vue_terceros.mostrarLugarExterior = true;
    }
});
