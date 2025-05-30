Vue.component("comp-cotizacion-form-info-general", {
  name: "comp-form-info-general",
  data: function () {
    return {
      terceros: [],
      obras: [],
      autoCompleteTercero: null,
      autoCompleteObra: null,
      seleccionado: null,

      registro: {
        idTercero: '',
        idObra: '',
        clasificacionCot: '',
        clasificacionObra: '',
        fechaContratacion: '',
        fechaInstalacion: '',
        observaciones: '',
      }
    };
  },
  methods: {
    InitFormulario() {
      this.ObtenerDatosInicialesCotizacion();
    },
    
    ObtenerDatosInicialesCotizacion() {
      vue_global.ajax_peticion("ObtenerDatosInicialesCotizacion", null, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.terceros = respuesta.terceros;
            this.initAutocompleteTerceros();
          }
        }
      ])
    },

    ListarObrasTercero(idTercero) {
      this.obras = [];
      
      var registro = {
        idTercero: idTercero,
      };

      vue_global.ajax_peticion("obtenerObrasTerceroContratos", registro, [
        (respuesta) => {
          this.obras = respuesta.obras;
          this.initAutocompleteObra();
        }
      ])
    },


    // *** Funciones autocomplete Terceros/clientes
    initAutocompleteTerceros() {
      // Destruir instancia previa si existe
      if (this.autoCompleteTercero) {
        this.autoCompleteTercero.destroy();
      }

      this.autoCompleteTercero = new autoComplete({
        selector: "#autoCompleteTercero",
        data: {
          src: () => Promise.resolve(this.terceros),
          keys: ["nombreCompletoBusqueda"],
          cache: true
        },
        placeHolder: "Buscar cliente",
        resultsList: {
          maxResults: 10,
          noResults: true,
          tabSelect: true
        },
        resultItem: {
          highlight: true,
          element: (item, data) => {
            item.style.display = "flex";
            item.style.justifyContent = "space-between";
            item.innerHTML = `
              <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                ${data.match}
              </span>
              <small style="color:rgba(0,0,0,0.4);">
                ${data.value.identificacion}
              </small>
            `;
          }
        },
        events: {
          input: {
            focus: () => {
              if (this.autoCompleteTercero.input.value.length)
                this.autoCompleteTercero.start();
            }
          }
        }
      });

      // Llama al evento de selección
      this.autoCompleteTercero.input.addEventListener(
        "selection",
        this.handleAutoCompleteSelectionTerceros
      );
    },
    handleAutoCompleteSelectionTerceros(event) {
      const feedback = event.detail;
      const record   = feedback.selection.value;
      this.autoCompleteTercero.input.value = record.nombreCompletoBusqueda;
      this.registro.idTercero = record.id;
      // Aquí disparas tu lógica tras seleccionar el cliente:
      // ej: this.obtenerObrasTerceroContratos(record.id)
      //     this.ListarAdjuntosTerceros(record.id)
      this.ListarObrasTercero(record.id);
    },
    // Llama a este método si cargas/actualizas `terceros` dinámicamente
    async updateAutocompleteSourceTerceros() {
      // ejemplo: this.terceros = await fetch(...).then(r=>r.json());
      this.initAutocomplete();
    },
    // *** Fin funciones autocomplete Terceros/clientes


    // ====================


    /// *** Funciones autocomplete obra
    initAutocompleteObra() {
      // Destruir instancia previa si existe
      if (this.autoCompleteObra) {
        this.autoCompleteObra.destroy();
      }

      this.autoCompleteObra = new autoComplete({
        selector: "#autoCompleteObra",
        data: {
          src: () => Promise.resolve(this.obras),
          keys: ["nombre"],
          cache: true
        },
        placeHolder: "Buscar obra",
        resultsList: {
          maxResults: 10,
          noResults: true,
          tabSelect: true
        },
        resultItem: {
          highlight: true,
          element: (item, data) => {
            item.style.display = "flex";
            item.style.justifyContent = "space-between";
            item.innerHTML = `
              <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                ${data.match}
              </span>
              <small style="color:rgba(0,0,0,0.4);">
                ${data.value.identificacion}
              </small>
            `;
          }
        },
        events: {
          input: {
            focus: () => {
              if (this.autoCompleteObra.input.value.length)
                this.autoCompleteObra.start();
            }
          }
        }
      });

      // Llama al evento de selección
      this.autoCompleteObra.input.addEventListener(
        "selection",
        this.handleAutoCompleteSelectionObra
      );
    },
    handleAutoCompleteSelectionObra(event) {
      const feedback = event.detail;
      const record   = feedback.selection.value;
      this.autoCompleteObra.input.value = record.nombre;
      this.registro.idObra = record.id;
      // Aquí disparas tu lógica tras seleccionar el cliente:
      // ej: this.obtenerObrasTerceroContratos(record.id)
      //     this.ListarAdjuntosTerceros(record.id)
    },
    // Llama a este método si cargas/actualizas `terceros` dinámicamente
    async updateAutocompleteSourceObra() {
      // ejemplo: this.terceros = await fetch(...).then(r=>r.json());
      this.initAutocomplete();
    },
    // *** Fin Funciones autocomplete obra

  },
  computed: {},
  props: [],
  mounted() {
    this.InitFormulario();
  },
  template: /* vue-html */ `
    <div>


      <div class="card mt-2 mb-3">
        <div class="card-body p-0" style="margin-inline: 0px !important;">
          <div class="accordion-item border-0">
            <h2 class="accordion-header border-bottom" id="headingOne">
              <div class="d-flex align-items-center p-2 shadow-none p-3" 
              role="button" 
              data-bs-toggle="collapse" 
              data-bs-target="#collapseOne" 
              aria-expanded="true" 

              aria-controls="collapseOne">
                <i class="ri ri-file-list-2-line fs-16 text-primary me-2"></i>
                <h5 class="card-title mb-0 flex-fill">Información general</h5>

                <i class="ri ri-arrow-down-s-line fs-18 ms-auto"></i>
              </div>

            </h2>
      
            <div
              id="collapseOne"
              class="accordion-collapse"
              aria-labelledby="headingOne"
              data-bs-parent="#accordionExample"
            >
              <div class="accordion-body p-3">
                <div>
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Cliente</label>
                        <!-- <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title"> -->
                        <div class="autoComplete_wrapper" style="width: 100% !important;">
                          <input
                            id="autoCompleteTercero"
                            type="text"
                            tabindex="1"
                            style="width: 100% !important;"
                            autocomplete="off"
                            class="text-uppercase"
                          />
                        </div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Obra</label>
                        <!-- <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title"> -->
                        <div class="autoComplete_wrapper" style="width: 100% !important;">
                          <input
                            id="autoCompleteObra"
                            type="text"
                            tabindex="1"
                            style="width: 100% !important;"
                            autocomplete="off"
                            class="text-uppercase"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Clasificación cotización</label>
                        <select class="form-select" id="project-title-input">
                          <option selected>Seleccione...</option>
                          <option value="1">Proyecto Nuevo</option>
                          <option value="2">Exportación</option>
                          <option value="3">Recotización</option>
                          <option value="4">Adicional</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Clasificación obra</label>
                        <select class="form-select" id="project-title-input">
                          <option selected>Seleccione...</option>
                          <option value="1">Institucional</option>
                          <option value="2">Vivienda</option>
                        </select>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Fecha estimada contratación</label>
                        <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Fecha estimada instalación</label>
                        <input type="date" class="form-control" id="project-title-input" placeholder="Enter project title">
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-12">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Observaciones</label>
                        <textarea class="form-control" id="project-title-input" rows="3" placeholder="Enter project title"></textarea>
                      </div>
                    </div>
                  </div>
                  
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>


    </div>
  `,
});
