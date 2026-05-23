var vue_cotizaciones = new Vue({
    el: "#app",
    name: "app",
    data: {
        tipoVista: "lista", // "lista", "crear", "ver", "editar"
        idCotizacion: null, // ID de la cotización a editar o mostrar
        items: [],
        tipoUser: "",
        datosPrecargados: { idTercero: null, idSolicitud: null },
    },
    methods: {
        ObtenerRolUsuario() {
            vue_global.ajax_peticion("ObtenerRolUsuario", null, [
                (respuesta) => {
                    this.tipoUser = respuesta.tipoUser;
                },
            ]);
        },
    },
    created() {},
    /**
     * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
     */
    mounted() {
        this.ObtenerRolUsuario();
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
});
