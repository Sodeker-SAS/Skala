let vue_configuraciones_cotizaciones = new Vue({
    el: "#app",
    data: {
        registro: {
            codigo: "",
            descripcion: "",
        },
        configuraciones_cotizaciones: [],
        configuraciones_cotizaciones_lines: [],
        btnMostrar: "",
    },
    methods: {
        Nuevo() {
            this.LimpiarCampos();
            $("#modal_configuracion").modal("show");
            this.btnMostrar = "nuevo";
            this.AgregarDetalle();
        },
        LimpiarCampos() {
            this.registro = {
                codigo: "",
                descripcion: "",
            };
            this.configuraciones_cotizaciones_lines = [];
            $("#sel_zona").val(0).trigger("change");
            $("#sel_tipo_iva").val(0).trigger("change");
            $("#sel_rango").val(0).trigger("change");
        },
        AgregarDetalle() {
            this.configuraciones_cotizaciones_lines.push({
                codigo: "",
                descripcion: "",
            });
            this.$nextTick(() => {
                // Destruir solo si ya ha sido inicializado
                $(".select2").each(function () {
                    const $this = $(this);
                    if ($this.hasClass("select2-hidden-accessible")) {
                        $this.select2("destroy");
                    }
                });

                // Inicializar nuevamente
                $(".select2").select2({
                    dropdownParent: $("#modal_configuracion"),
                });
            });
        },
        EliminarDetalle(index) {
            //mostrar una lerta de cofirmacion
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro de eliminar este detalle?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    cancelButtonText: "No, cancelar",
                    confirmButtonText: "Sí, eliminar",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        this.configuraciones_cotizaciones_lines.splice(
                            index,
                            1
                        );
                    }
                });
        },
        InicializarTabla(id) {
            vue_global.ajax_datatable_peticion(id);
        },
        Listar() {
            if ($.fn.dataTable.isDataTable("#tabla_configuraciones")) {
                let table = $("#tabla_configuraciones").DataTable();
                table.destroy();
            }
            this.sistemas = [];
            vue_global.ajax_peticion(
                "ListarConfirguracionesCotizaciones",
                null,
                [
                    (respuesta) => {
                        this.sistemas = respuesta.sistemas;
                        this.sistemasold = respuesta.sistemas;
                        this.IniciarTabla("tabla_configuraciones");
                    },
                ]
            );
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {
        $(".select2").select2({
            dropdownParent: $("#modal_configuracion"),
        });
    },
});
