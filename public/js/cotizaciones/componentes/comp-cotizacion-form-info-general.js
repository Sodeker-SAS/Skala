Vue.component("comp-cotizacion-form-info-general", {
  name: "comp-cotizacion-form-info-general",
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
        notas: '',
      }
    };
  },
  methods: {
    InitFormulario() {
      $(".select2-form-cotizacion").select2();

      let self = this;
      $("#sel-clasificacion-cotizacion").change(function () {
        var dato = $("#sel-clasificacion-cotizacion").val();
        self.registro.clasificacionCot = dato;
      });

      $("#sel-clasificacion-obra").change(function () {
        var dato = $("#sel-clasificacion-obra").val();
        self.registro.clasificacionObra = dato;
      });

      $(".flatpickr-form-cotizacion").flatpickr({
        minDate: "today",
        locale: {
        firstDayOfWeek: 1,
        weekdays: {
          shorthand: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
          longhand: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
        },
        months: {
          shorthand: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
          longhand: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
        },
        }
      });
      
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
          // this.obras = respuesta.obras;
          this.updateObras(respuesta.obras);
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
              <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" class="text-uppercase">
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
    async initAutocompleteObra() {
      // 1) Si ya existe instancia, límpiala por completo:
      if (this.autoCompleteObra) {

        this.autoCompleteObra.input.value = "";
        this.registro.idObra = null; // Limpia el ID de obra seleccionado

        // a) borra el input y resultados
        if (typeof this.autoCompleteObra.clearCache === 'function') {
          this.autoCompleteObra.clearCache();     // borra la caché interna
        }
        // b) elimina cualquier <ul class="autoComplete_list"> que quede
        document.querySelectorAll('.autoComplete_list').forEach(el => el.remove());
        // c) y destruye la instancia
        if (typeof this.autoCompleteObra.destroy === 'function') {
          this.autoCompleteObra.destroy();
        }
      }
  
      // 2) Espera a que Vue actualice el DOM
      await this.$nextTick();
  
      // 3) Crea una nueva instancia SIN caching
      this.autoCompleteObra = new autoComplete({
        selector: "#autoCompleteObra",
        data: {
          src:   () => Promise.resolve(this.obras),
          keys:  ["nombre"],
          cache: false        // DESACTIVA cache para siempre leer `this.obras`
        },
        placeHolder: "Buscar obra",
        resultsList: {
          maxResults: 10,
          noResults:  true,
          tabSelect:  true
        },
        resultItem: {
          highlight: true,
          element:   (item, data) => {
            item.style.display = "flex";
            item.style.justifyContent = "space-between";
            item.innerHTML = `
              <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" class="text-uppercase">
                ${data.match}
              </span>
              <small style="color:rgba(0,0,0,0.4);">
                ${data.value.direccion || 'Sin dirección'}
              </small>`;
          }
        },
        events: {
          input: {
            focus: () => {
              if (this.autoCompleteObra.input.value.length) {
                this.autoCompleteObra.start();
              }
            }
          }
        }
      });
  
      // 4) Enlaza el evento de selección
      this.autoCompleteObra.input.addEventListener(
        "selection",
        this.handleAutoCompleteSelectionObra
      );
    },
    // Cuando cambie la lista de obras:
    async updateObras(nuevosObras) {
      this.obras = nuevosObras;
      await this.initAutocompleteObra();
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




    GuardarInformacionGeneralCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion,
        idTercero: this.registro.idTercero,
        idObra: this.registro.idObra,
        clasificacionCot: this.registro.clasificacionCot,
        clasificacionObra: this.registro.clasificacionObra,
        fechaContratacion: this.registro.fechaContratacion,
        fechaInstalacion: this.registro.fechaInstalacion,
        notas: this.registro.notas,
      }

      vue_global.ajax_peticion("GuardarInformacionGeneralCotizacion", registro, [
        (respuesta) => {
          
        }
      ])
    }

  },

  computed: {},

  props: [
    "idCotizacion"
  ],

  mounted() {
    this.InitFormulario();
  },

  watch: {
    registro: {
      handler(newValue, oldValue) {
        this.GuardarInformacionGeneralCotizacion();
      },
      deep: true // Importante para observar cambios en objetos anidados
    }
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
                        <select class="form-select select2-form-cotizacion" id="sel-clasificacion-cotizacion">
                          <option selected>SELECCIONE...</option>
                          <option value="1">PROYECTO NUEVO</option>
                          <option value="2">EXPORTACIÓN</option>
                          <option value="3">RECOTIZACIÓN</option>
                          <option value="4">ADICIONAL</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Clasificación obra</label>
                        <select class="form-select select2-form-cotizacion" id="sel-clasificacion-obra">
                          <option selected>SELECCIONE...</option>
                          <option value="1">INSTITUCIONAL</option>
                          <option value="2">VIVIENDA</option>
                        </select>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-contratacion">Fecha estimada contratación</label>
                        <input type="text" class="form-control flatpickr-form-cotizacion" id="form-date-contratacion"  placeholder="Seleccione fecha" v-model="registro.fechaContratacion">
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-instalacion">Fecha estimada instalación</label>
                        <input type="text" class="form-control flatpickr-form-cotizacion" id="form-date-instalacion"  placeholder="Seleccione fecha" v-model="registro.fechaInstalacion">
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-12">
                      <div class="mb-3">
                        <label class="form-label" for="txt-notas-cotizacion">Notas</label>
                        <textarea class="form-control" id="txt-notas-cotizacion" rows="3" placeholder="Ingrese observación" v-model="registro.notas"></textarea>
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
