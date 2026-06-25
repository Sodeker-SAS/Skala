var vm = new Vue({
    el: "#app",
    data: {
        response_general_remision: [],
        response_detalle_articulos_remision: [],
        remisionId: 85,
        itemContratoId: 2765,
        response_remisiones_por_item_contrato: [],
    },
    methods: {
        listarRemisionesPorItemContrato(idContrato) {

            let registro = {
                itemContratoId: idContrato,
            };

            vue_global.ajax_peticion("listarRemisionesPorItemContrato", registro, [
                (respuesta) => {
                    this.response_remisiones_por_item_contrato = respuesta;
                },
            ]);
        },

        ListarInformacionGeneralRemision(idRemision) {

            let registro = {
                remisionId: idRemision,
            };

            vue_global.ajax_peticion("ObtenerInformacionGeneralRemision", registro, [
                (respuesta) => {
                    this.response_general_remision = respuesta;
                },
            ]);
        },

        listarDetalleArticulosRemision(idRemision) {

            let registro = {
                remisionId: idRemision,
            };

            vue_global.ajax_peticion("listarDetalleArticulosRemision", registro, [
                (respuesta) => {
                    this.response_detalle_articulos_remision = respuesta;
                },
            ]);
        }
    },
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
         $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.ListarInformacionGeneralRemision(85);
        this.listarDetalleArticulosRemision(85);
        this.listarRemisionesPorItemContrato(63857);
    },
});
