var vue_precios_tipologias = new Vue({
    el: "#app",
    data: {
        precios_tipologias: [],
        precios_tipologiasold: [],
    },
    methods: {
        AbrirModalImportar() {
            $("#modal-importar").modal("show");
        },
        ListarPreciosTipologias() {
            this.precios_tipologias = [];
            this.precios_tipologiasold = [];
            if ($.fn.dataTable.isDataTable("#tabla-precios-tipologias")) {
                var table = $("#tabla-precios-tipologias").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarPreciosTipologias", null, [
                (respuesta) => {
                    this.precios_tipologias = respuesta.precios_tipologias;
                    this.precios_tipologiasold = respuesta.precios_tipologias;
                    this.InicializarTabla("tabla-precios-tipologias");
                },
            ]);
        },
        InicializarTabla(id_tabla) {
            vue_global.ajax_datatable_peticion(id_tabla);
        },
        ImportarPreciosTipologias() {
            let adjunto = $("#file_archivo_precios_tipologias").val();
            if (adjunto == "" || adjunto == null || adjunto == undefined) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Seleccione un archivo para importar.",
                });
                return false;
            }
            vue_global.ajax_archivo_peticion(
                "ImportarPreciosTipologias",
                "file_archivo_precios_tipologias",
                null,
                [(respuesta) => {}]
            );
        },
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.ListarPreciosTipologias();
    },
});
