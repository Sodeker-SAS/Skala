var vue_cotizaciones = new Vue({
  el: "#app",
  name: "app",
  data: {
    tipoVista: "lista", // "lista", "crear", "mostrar", "editar"
    items: []
  },
  methods: {

  },
  created() {

  },
  /**
   * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
   */
  mounted() {
    $("#layout-wrapper").css("display", "");
    $("#cargando-skala").css("display", "none");
  },
});
