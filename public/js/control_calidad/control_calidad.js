let vue_control_calidad = new Vue({
    el: "#app",
    data: {
        isMobile: false,
        mostrarFiltros: false,
        btnMostrar: "",
        estadoActivo: "creado",
        control_calidad: [],
        control_calidadold: [],
        obras: [],
    },
    methods: {},
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    mounted() {},
});
