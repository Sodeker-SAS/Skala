Vue.component("comp-cotizacion", {
  name: "comp-cotizacion",

  provide() {
    return {
      CalcularTotalesCotizacion: this.CalcularTotalesCotizacion,
    };
  },

  data: function () {
    return {
      id: this.idCotizacion, // ID de la cotización actual
    };
  },

  methods: {
    InitCotizacion() {

      const vista = this.tipoVista;

      if (vista == 'crear') {
        this.CrearCotizacion();

      }
    },

    CrearCotizacion() {
      vue_global.ajax_peticion("CrearCotizacion", null, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.id = respuesta.id_cotizacion;
          }
        }
      ])
    },

    CalcularTotalesCotizacion() {
      this.$refs.cotizacionTotales.Calcular();
    },

    FinalizarCotizacion() {
      let finalizar = true;

      this.$refs.cotizacionItems.$refs.cotizacionItem.forEach(comp => {
        if (comp.alerta.estado == true) {
          finalizar = false;
        }
      });

      if (!finalizar) {
        Swal.fire({
          icon: 'warning',
          title: 'Alerta',
          text: 'Hay artículos con alertas. Por favor, corrígelos antes de finalizar la cotización.',
          confirmButtonText: 'Aceptar',
        });

        return false;
      }

      vue_cotizaciones.tipoVista = 'lista';
    },

    PausarCotizacion() {
      
    },

    CalcularItems() {
      this.$refs.cotizacionItems.CalcularTotalesItems();
    },

    
  },
  computed: {},
  props: [
    "tipoVista",
    "idCotizacion"
  ],
  mounted() {
    // Se ejecuta cuando se monta el componente
    this.InitCotizacion();
  },
  template: /* vue-html */ `
    <div class="container-fluid px-0">
    
      <div class="row">
        <div class="col-12">
          <div class="page-title-box d-sm-flex align-items-center justify-content-between" id="encabezado-cot">
            <h4 class="mb-sm-0">Cotización - 012435 V.01</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">
                  <a href="javascript: void(0);">Projects</a>
                </li>
                <li class="breadcrumb-item active">Create Project</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-9">

          <comp-cotizacion-form-info-general :id-cotizacion="id" :tipo-vista="tipoVista" @calcular-items="CalcularItems" />
          <comp-cotizacion-items :id-cotizacion="id" :tipo-vista="tipoVista" ref="cotizacionItems"/>
          
          <div class="card" id="card-botones" >
            <div class="card-body">
              <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-primary btn-label waves-effect right waves-light mx-2" @click="PausarCotizacion()">
                  <i class=" ri-pause-line label-icon align-middle fs-16 ms-2"></i> Pausar
                </button>
                <button type="button" class="btn btn-success btn-label waves-effect right waves-light" @click="FinalizarCotizacion()">
                  <i class="ri-arrow-right-line label-icon align-middle fs-16 ms-2"></i> Finalizar
                </button>
              </div>
            </div>
          </div>
          
        </div>


        <div class="col-3">
          <comp-cotizacion-totales :id-cotizacion="id" :tipo-vista="tipoVista" ref="cotizacionTotales" @calcular-items="CalcularItems" />
        </div>



      </div>


    </div>
  `,
});
