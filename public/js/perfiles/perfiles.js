var vm = new Vue({
  el: '#app',
  data: {
    perfiles: []
  },
  methods: {
    Listar() {
      if ($.fn.dataTable.isDataTable("#table_perfiles")) {
          var table = $("#table_perfiles").DataTable();
          table.destroy();
      }
      vue_global.ajax_peticion("ListarPerfiles", null, [
          (respuesta) => {
              this.perfiles = respuesta.perfiles;
              console.log('perfiles', this.perfiles);

              $("#table_perfiles").css("visibility", "visible");
              this.$nextTick(() => {
                  vue_global.ajax_datatable_peticion("table_perfiles",25);
              });

              if (this.perfiles.length > 0 || this.perfiles.length == 0) {
                  setTimeout(() => {
                      $("#layout-wrapper").css("display", "");
                      $("#cargando-skala").css("display", "none");
                  }, 1000);
              }
              // location.reload()
          },
      ]);
    },
    formatear_numeros(numero) {
        return vue_global.formatear_numeros(numero);
    },
  },
  mounted() {
    this.Listar();
  }
});