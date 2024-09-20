var vue_preliquidacion = new Vue({
    el: "#app",
    data: {
        preliquidacion: [],
    },
    methods: {
        ObtenerPreliquidacion(){
            var registro = {
                idContrato: vue_contratos.registro.id
            }
            
            vue_global.ajax_peticion("ExportarPreliquidacion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.preliquidacion = respuesta.preliquidacion;
                    }
                },
            ]);
        }
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },

    watch: {

    },

    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
    },
});
