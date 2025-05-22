var vue_cotizaciones = new Vue({
  el: "#app",
  name: "app",
  data: {
    items: [
      {
        item: '01',
        ref: 'PV29 - Piso 2',
        largo: '35.300',
        alto: '1.000',
        cantidad: '1',
        area: '35,3',
        valor_unit: '1,00',
        valor_total: '29.879.720,30',
        ubicacion: 'PV29 (PISO 2)',
        serie: 'TUBO+U,VITRINAS,VARIOS',
        tipo: 'info'
      },
      {
        item: '02',
        ref: 'PV29 - Piso 2',
        largo: '35.300',
        alto: '1.000',
        cantidad: '1',
        area: '35,3',
        valor_unit: '1,00',
        valor_total: '29.879.720,30',
        ubicacion: 'PV29 (PISO 2)',
        serie: 'TUBO+U,VITRINAS,VARIOS',
        tipo: 'warning'
      },
      {
        item: '03',
        ref: 'PV29 - Piso 2',
        largo: '35.300',
        alto: '1.000',
        cantidad: '1',
        area: '35,3',
        valor_unit: '1,00',
        valor_total: '29.879.720,30',
        ubicacion: 'PV29 (PISO 2)',
        serie: 'TUBO+U,VITRINAS,VARIOS',
        tipo: 'light'
      },
      {
        item: '04',
        ref: 'PV29 - Piso 2',
        largo: '35.300',
        alto: '1.000',
        cantidad: '1',
        area: '35,3',
        valor_unit: '1,00',
        valor_total: '29.879.720,30',
        ubicacion: 'PV29 (PISO 2)',
        serie: 'TUBO+U,VITRINAS,VARIOS',
        tipo: 'light'
      },
      {
        item: '01',
        ref: 'PV29 - Piso 2',
        largo: '35.300',
        alto: '1.000',
        cantidad: '1',
        area: '35,3',
        valor_unit: '1,00',
        valor_total: '29.879.720,30',
        ubicacion: 'PV29 (PISO 2)',
        serie: 'TUBO+U,VITRINAS,VARIOS',
        tipo: 'info'
      },

    ]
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
