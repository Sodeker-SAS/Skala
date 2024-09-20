var vm = new Vue({
  el: '#app',
  data: {
    ayuda: []
  },
  methods: {
    Iniciar() {
      this.Navegar('radicacion');
    },

    Navegar(modulo) {
      console.log('test', modulo);

      $(".a-menu").removeClass('active')
      $(".div-videos").css("display", "none");
      setTimeout(() => {
        $(`#a-${modulo}`).addClass("active");
        $(`#div-${modulo}`).css("display", "");
      }, 100);
    },
  },
  created() {
      $("#layout-wrapper").css("display", "");
      $("#cargando-skala").css("display", "none");
  },
  mounted() {
    this.Iniciar();
  }
});