Vue.component("comp-cotizacion-exportar-excel", {
  name: "comp-cotizacion-exportar-excel",
  data: function () {
    return {
      cotizaciones: []
    };
  },
  methods: {
    ExportarExcelCotizacion() {
      console.log("importando");

      window.open("/GenerarExcelCotizacion", "_blank");

      // vue_global.ajax_peticion("GenerarExcelCotizacion", null, [
      //   (respuesta) => {
      //     console.log(respuesta);
      //   }
      // ]);
    },
  },
  template: /* vue-html */ `
  <div id="boton_exportar">
    <button class="btn btn-success" @click="ExportarExcelCotizacion">
      <i class="fa fa-file-excel"></i> Exportar
    </button>
  </div>
  `,
});
