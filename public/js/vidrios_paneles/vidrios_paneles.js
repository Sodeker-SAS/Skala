var vm = new Vue({
  el: '#app',
  data: {
    vidrios_paneles: []
  },
  methods: {
    Listar() {
      if ($.fn.dataTable.isDataTable("#table_vidrios_paneles")) {
          var table = $("#table_vidrios_paneles").DataTable();
          table.destroy();
      }
      vue_global.ajax_peticion("ListarVidriosPaneles", null, [
          (respuesta) => {
              this.vidrios_paneles = respuesta.vidrios_paneles;
              console.log('table_vidrios_paneles', this.vidrios_paneles);

              $("#table_vidrios_paneles").css("visibility", "visible");
              this.$nextTick(() => {
                vue_global.ajax_datatable_peticion("table_vidrios_paneles",25);
              });

              if (this.vidrios_paneles.length > 0 || this.vidrios_paneles.length == 0) {
                  setTimeout(() => {
                      $("#layout-wrapper").css("display", "");
                      $("#cargando-skala").css("display", "none");
                  }, 1000);
              }
              // location.reload()
          },
      ]);
    },
  },
  mounted() {
    this.Listar();
  }
});