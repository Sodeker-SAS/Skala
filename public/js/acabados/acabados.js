var vue_sistemas = new Vue({
    el: "#app",
    data: {
        acabados: [],
        acabadosold: [],
        registro: {
            id: "",
            codigo: "",
            descripcion: "",
            tratamiento_fppro: "",
            tipo: "",
            proveedor: "",
            codigo_proveedor: "",
            precio: "",
            observaciones: "",
            estado: true,
        },
        btnMostrar: "",
    },
    methods: {
        vaciarCampos() {
            this.registro.codigo = "";
            this.registro.descripcion = "";
            this.registro.tratamiento_fppro = "";
            this.registro.tipo = "";
            this.registro.proveedor = "";
            this.registro.codigo_proveedor = "";
            this.registro.precio = "";
            this.registro.observaciones = "";
            this.registro.estado = 0;
        },

        Nuevo() {
            this.btnMostrar = "nuevo";
            this.vaciarCampos();
            $("#modal_acabado").modal("show");
        },

        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },

        Listar() {
            if ($.fn.dataTable.isDataTable("#tabla_acabados")) {
                let table = $("#tabla_acabados").DataTable();
                table.destroy();
            }
            this.acabados = [];
            vue_global.ajax_peticion("ListarAcabados", null, [
                (respuesta) => {
                    this.acabados = respuesta.acabados;
                    this.acabadosold = respuesta.acabados;
                    this.IniciarTabla("tabla_acabados");
                },
            ]);
        },

        Guardar() {
            this.registro.estado = this.registro.estado ? 1 : 0;
            vue_global.ajax_peticion("GuardarAcabado", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                        $("#modal_acabado").modal("hide");
                        this.Listar();
                    }
                },
            ]);
        },

        Mostrar(id, accion) {
            const registro = {
                id: id,
            };

            vue_global.ajax_peticion("MostrarAcabado", registro, [
                (respuesta) => {
                    this.registro.id = respuesta.acabado.id;
                    this.registro.codigo = respuesta.acabado.codigo;
                    this.registro.descripcion = respuesta.acabado.descripcion;
                    this.registro.tratamiento_fppro = respuesta.acabado.tratamiento_fppro;
                    this.registro.tipo = respuesta.acabado.tipo;
                    this.registro.proveedor = respuesta.acabado.proveedor;
                    this.registro.codigo_proveedor = respuesta.acabado.codigo_proveedor;
                    this.registro.precio = respuesta.acabado.precio;
                    this.registro.observaciones = respuesta.acabado.observaciones;
                    this.registro.estado = respuesta.acabado.estado == 1 ? true : false;
                    this.registro.precio = respuesta.acabado.precio_cotizador;
                    
                    this.btnMostrar = accion;
                    $("#modal_acabado").modal("show");
                },
            ]);
        },

        Actualizar() {
            this.registro.estado = this.registro.estado ? 1 : 0;
            vue_global.ajax_peticion("ActualizarAcabado", this.registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                        $("#modal_acabado").modal("hide");
                        this.Listar();
                    }
                },
            ]);
        },

        Eliminar(id) {
            const registro = {
                id: id,
            };
            vue_global.ajax_peticion("EliminarAcabado", registro, [
                (respuesta) => {
                    Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1000,
                    });
                    if (respuesta.Tipo == "success") {
                        this.Listar();
                    }
                },
            ]);
        },

        Filtrar(dato) {
            this.acabados = this.acabadosold.filter(item => item.codigo.toLowerCase().includes(dato.toLowerCase()) || item.descripcion.toLowerCase().includes(dato.toLowerCase()) || item.tratamiento_fppro.toLowerCase().includes(dato.toLowerCase()));
            this.IniciarTabla("tabla_acabados");
        },

        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.Listar();
    },
});
