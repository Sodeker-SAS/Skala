var vue_sucursal = new Vue({
    el: "#app",
    data: {
        productos: [],
        productosold: [],
        registro: {
            id: "",
            descripcion: "",
            nombre: "",
            codigo: "",
            valor: "",
            decimales: "",
            categoria: "",
            largo: "",
            ancho: "",
            alto: "",
        },
        botonMostrar: "",
        countRecord: "",
        countActual: 100,
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.descripcion = "";
            this.registro.nombre = "";
            this.registro.codigo = "";
            this.registro.valor = "";
            this.registro.decimales = "";
            $("#txt_valor_producto").val("");
        },
        cargandoRecord() {
            let timerInterval;
            Swal.fire({
                title: "Cargando...",
                // html: "I will close in <b></b> milliseconds.",
                timer: 6000,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                    const b = Swal.getHtmlContainer().querySelector("b");
                    timerInterval = setInterval(() => {
                        b.textContent = Swal.getTimerLeft();
                    }, 100);
                },
                willClose: () => {
                    clearInterval(timerInterval);
                },
            }).then((result) => {
                /* Read more about handling dismissals below */
                if (result.dismiss === Swal.DismissReason.timer) {
                }
            });
        },

        opcionesListar(opcion) {
            var actual = this.countActual;
            switch (opcion) {
                case "menos":
                    actual = actual - 500;
                    if (actual < 100) {
                        actual = 100;
                        this.countActual = 100;
                    } else {
                        this.countActual = actual;
                    }
                    this.Listar(this.countActual);
                    break;
                case "todos":
                    this.Listar(this.countRecord);
                    break;
                case "inicio":
                    this.countActual = 100;
                    this.Listar(100);
                    break;
                case "mas":
                    actual = actual + 500;
                    if (actual > this.countRecord) {
                        this.countActual = this.countRecord;
                    } else {
                        this.countActual = actual;
                    }
                    this.Listar(this.countActual);
                    break;
            }
        },
        Listar(cantidad) {
            console.log(cantidad);

            if (cantidad == undefined) {
                cantidad = 0;
            }
            var registro = {
                contador: cantidad,
            };
            this.cargandoRecord();
            $("#table_productos").css("visibility", "hidden");
            this.productos = [];

            if ($.fn.dataTable.isDataTable("#table_productos")) {
                var table = $("#table_productos").DataTable();
                table.destroy();
            }
            //Este es el metodo para llamar las rutas.
            vue_global.ajax_peticion("ListarProductosM", registro, [
                (respuesta) => {
                    this.productos = respuesta.listaProductos;
                    this.productosold = respuesta.listaProductos;
                    this.countRecord = respuesta.countRecord;
                    $("#table_productos").css("visibility", "visible");
                    //funcion para que no haga el salto feo del datatable
                    this.$nextTick(() => {
                        // setTimeout(() => {

                        var table = $("#table_productos").DataTable({
                            searching: false,
                            destroy: true,
                            // bPaginate: false,
                            bLengthChange: false,
                            bInfo: false,
                            bFilter: true,
                            // destroy: true,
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

                        // $(".paginate_button.next:not(.disabled)").on("click", function () {
                        //   console.log("hola");
                        //   alert("next");
                        // });
                    });
                    // }, 500);
                    Swal.close();
                },
            ]);
        },

        Nuevo() {
            this.vaciarCampos();
            $("#exampleModal").modal("show");
            this.botonMostrar = "Nuevo";
            $(".accion").prop("disabled", false);
        },

        Crear() {
            var nombre = $("#txt_nombre_producto").val();
            var descripcion = $("#txt_descripcion_producto").val();
            var codigo = $("#txt_codigo_producto").val();
            var valor = $("#txt_valor_producto").val();

            var categoria = $("#sel_categoria").val();

            // this.milesNumerosValor(valor);
            var decimales = $("#txt_decimales_producto").val();

            if (
                nombre == "" ||
                nombre == undefined ||
                nombre == null ||
                valor == "" ||
                valor == undefined ||
                valor == null
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor asegurese de ingresar producto y valor",
                    timer: 1500,
                });

                return false;
            }

            var largo = this.registro.largo;
            var ancho = this.registro.ancho;
            var alto = this.registro.alto;

            if (largo == "" || largo == undefined || largo == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor asegurese de ingresar  largo del producto",
                    timer: 1500,
                });

                return false;
            }

            if (ancho == "" || ancho == undefined || ancho == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor asegurese de ingresar  ancho del producto",
                    timer: 1500,
                });

                return false;
            }

            if (alto == "" || alto == undefined || alto == null) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor asegurese de ingresar  alto del producto",
                    timer: 1500,
                });

                return false;
            }

            var dato = valor.split(".").join("");
            dato = dato.split(",").join(".");
            // this.registro.valor = this.registro.valor.split(".").join("");
            this.registro.valor = dato;
            this.registro.categoria = categoria;
            vue_global.ajax_peticion("GuardarProductoM", this.registro, [
                (respuesta) => {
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
                        vue_global.ajax_peticion(
                            "EliminarProductoM",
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

        Mostrar(id, accion) {
            var self = this;
            this.botonMostrar = "Mostrar";
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarProductoM", this.registro, [
                (respuesta) => {
                    $("#exampleModal").modal("show");
                    this.registro.id = respuesta.productos.id;
                    this.registro.nombre = respuesta.productos.nombre;
                    this.registro.descripcion = respuesta.productos.descripcion;
                    this.registro.codigo = respuesta.productos.codigo;
                    this.registro.categoria = respuesta.productos.categoria;

                    this.registro.largo = respuesta.productos.largo;
                    this.registro.ancho = respuesta.productos.ancho;
                    this.registro.alto = respuesta.productos.alto;

                    $("#sel_categoria")
                        .val(respuesta.productos.categoria)
                        .trigger("change");

                    $("#txt_valor_producto").val(
                        self.milesNumeros(respuesta.productos.valor)
                    );
                    // this.registro.valor = ;
                    this.registro.decimales = respuesta.productos.decimales;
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
                        var descripcion = this.registro.descripcion;
                        var nombre = this.registro.nombre;
                        var codigo = this.registro.codigo;
                        var valor = this.registro.valor;
                        var decimales = this.registro.decimales;
                        var categoria = $("#sel_categoria").val();
                        // this.registro.valor = valor.split(".").join("");
                        var valor = $("#txt_valor_producto").val();
                        var dato = valor.split(".").join("");
                        dato = dato.split(",").join(".");
                        // this.registro.valor = this.registro.valor.split(".").join("");
                        this.registro.valor = dato;
                        this.registro.categoria = categoria;
                        vue_global.ajax_peticion(
                            "ActualizarProductoM",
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
                                        $("#exampleModal").modal("hide");
                                        this.Listar();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        milesNumerosValor() {
            var numero = $("#txt_valor_producto").val();
            if (numero != 0 && numero != null) {
                this.registro.valor = numero
                    .toString()
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
                // .replace(/\B(?=(\d{2})+(?!\d)\.?)/g, ",");
            } else if (numero == 0) {
                this.registro.valor = numero;
            } else {
                this.registro.valor = numero;
            }
        },

        milesNumerosValor2() {
            var numero = $("#txt_valor_producto").val();
            var nStr = numero;
            nStr += "";
            x = nStr.split(".");
            x1 = x[0];
            x2 = x.length > 1 ? "." + x[1] : "";
            var rgx = /(\d+)(\d{3})/;
            while (rgx.test(x1)) {
                x1 = x1.replace(rgx, "$1" + "," + "$2");
            }
            var resultado = x1 + x2;
            this.registro.valor = resultado;
        },
        milesNumeros(numero) {
            if (numero == null) {
                numero = "0";
            }
            var array = numero.split(".");

            if (array.length > 1) {
                var numero = array[0];
                var decimal = array[1];
                if (numero != 0 && numero != null) {
                    numero = numero
                        .toString()
                        .replace(/\D/g, "")
                        .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
                    return numero + "," + decimal;
                } else if (numero == 0) {
                    return numero + "," + decimal;
                } else {
                    return numero + "," + decimal;
                }
            } else {
                var numero = array[0];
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
            }
            // dato = dato.split(",").join(".");
        },
        milesNumerosConDecimales(numero) {
            array = numero.split(".");
            var parte1 = array[0];
            var parte2 = array[1];
            if (parte1 != 0 && parte1 != null) {
                parte1 = parte1
                    .toString()
                    .replace(/\D/g, "")
                    .replace(/\B(?=(\d{3})+(?!\d)\.?)/g, ".");
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
            } else if (numero == 0) {
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
                // return parte1+','+parte2;
            } else {
                var resultado = "";
                if (parte2 != "" && parte2 != undefined) {
                    resultado = parte1 + "," + parte2;
                } else {
                    resultado = parte1;
                }
                return resultado;
                // return parte1+','+parte2;
            }
        },

        importarProducto() {
            var registro = {};
            vue_global.ajax_archivo_peticion(
                "importProductos",
                "file_archivo",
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
                            $("#exampleModalSmall").modal("hide");
                            this.Listar();
                        }
                    },
                ]
            );
        },
        LimpiarDrop() {
            $(".dropify-clear").click();
        },

        filtrarArray(dato) {
            var arrayItems = this.productosold;
            if (dato == "start") {
                this.productos = this.productosold;
            } else {
                const result = arrayItems.filter((word) => word.estado == dato);
                this.productos = result;
            }
            this.iniciarTabla("table_productos");
        },

        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.productos = this.productosold;
                this.iniciarTabla("table_productos");
                return false;
            }
            if (this.productosold.length == 0) {
                this.productosold = this.productos;
            }
            var personas = this.productosold;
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
            this.productos = personasFiltradas;
            this.iniciarTabla("table_productos");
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
    created() {
        this.Listar();
    },

    mounted() {
        // this.Listar();

        $("#sel_categoria").select2({
            dropdownParent: $("#exampleModal"),
        });
        $(".dropify").dropify();
    },
});

$("#sel_search_estado_table").change(function () {
    if (vue_sucursal.contratosold.length == 0) {
        vue_sucursal.contratosold = vue_sucursal.contratos;
    }
    var dato = $("#sel_search_estado_table").val();
    vue_sucursal.filtrarArray(dato);
});
