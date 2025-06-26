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
      },

      // Modal Terceros
      registroTercero: {
        nombre: '',
        telefono: '',
        correo: null,
      },

      // Modal obra
      registroObra: {
        nombre: '',
        direccion: '',
        idCiudad: '',
      },
      ciudades: []
    };
  },
  methods: {
    InitFormulario() {
      $(".select2-form-cotizacion").select2();

      $("#sel_ciudad_obra").select2({
        dropdownParent: $("#modal-obra"),
      })

      let self = this;
      
      $("#sel_ciudad_obra").change(function () {
        var dato = $("#sel_ciudad_obra").val();
        self.registroObra.idCiudad = dato;
      });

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
      return new Promise(resolve => {
        vue_global.ajax_peticion("ObtenerDatosInicialesCotizacion", null, [
          (respuesta) => {
            if (respuesta.status == 'success') {
              this.terceros = respuesta.terceros;
              this.ciudades = respuesta.municipios;
              this.initAutocompleteTerceros();
            }

            resolve();
          }
        ])
      });
    },

    // ListarObrasTercero(idTercero) {
    //   this.obras = [];
      
    //   var registro = {
    //     idTercero: idTercero,
    //   };

    //   return new Promise(resolve => {
    //     vue_global.ajax_peticion("obtenerObrasTerceroContratos", registro, [
    //       (respuesta) => {
    //         // this.obras = respuesta.obras;
    //         this.updateObras(respuesta.obras);
    //         resolve();
    //       }
    //     ])
    //   });
    // },

    ListarObrasTercero(idTercero) {
      return new Promise(resolve => {
        vue_global.ajax_peticion("obtenerObrasTerceroContratos", { idTercero }, [
          (respuesta) => {
            this.obras = respuesta.obras || [];
            resolve();
          }
        ]);
      });
    },



    // *** Funciones autocomplete Terceros/clientes
    // async initAutocompleteTerceros() {
    //   if (this.autoCompleteTercero) {
    //     // this.autoCompleteTercero = null;
    //     this.autoCompleteTercero.input.value = "";
    //     this.registro.idTercero = null; // Limpia el ID de obra seleccionado

    //     // a) borra el input y resultados
    //     if (typeof this.autoCompleteTercero.clearCache === 'function') {
    //       this.autoCompleteTercero.clearCache();     // borra la caché interna
    //     }
    //     // b) elimina cualquier <ul class="autoComplete_list"> que quede
    //     document.querySelectorAll('.autoComplete_list').forEach(el => el.remove());
    //     // c) y destruye la instancia
    //     if (typeof this.autoCompleteTercero.destroy === 'function') {
    //       this.autoCompleteTercero.destroy();
    //     }
    //   }
  
    //   // 2) Espera a que Vue actualice el DOM
    //   await this.$nextTick();

    //   this.autoCompleteTercero = new autoComplete({
    //     selector: "#autoCompleteTercero",
    //     data: {
    //       src: () => Promise.resolve(this.terceros),
    //       keys: ["nombreCompletoBusqueda"],
    //       cache: true
    //     },
    //     placeHolder: "Buscar cliente",
    //     resultsList: {
    //       maxResults: 10,
    //       noResults: true,
    //       tabSelect: true
    //     },
    //     resultItem: {
    //       highlight: true,
    //       element: (item, data) => {
    //         item.style.display = "flex";
    //         item.style.justifyContent = "space-between";
    //         item.innerHTML = `
    //           <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" class="text-uppercase">
    //             ${data.match}
    //           </span>
    //           <small style="color:rgba(0,0,0,0.4);">
    //             ${data.value.telefono ? data.value.telefono : 'Sin teléfono'}
    //           </small>
    //         `;
    //       }
    //     },
    //     events: {
    //       input: {
    //         focus: () => {
    //           if (this.autoCompleteTercero.input.value.length)
    //             this.autoCompleteTercero.start();
    //         }
    //       }
    //     }
    //   });

    //   // Llama al evento de selección
    //   this.autoCompleteTercero.input.addEventListener(
    //     "selection",
    //     this.handleAutoCompleteSelectionTerceros
    //   );
    // },

    async initAutocompleteTerceros(idTerceroSeleccionado = null) {
      // 1) Limpia instancia previa como antes…
      if (this.autoCompleteTercero) {
        this.autoCompleteTercero.clearCache?.();
        this.autoCompleteTercero.destroy?.();
        document.querySelectorAll('.autoComplete_list').forEach(el => el.remove());
        this.autoCompleteTercero = null;
        this.registro.idTercero = null;
      }
      await this.$nextTick();
    
      // 3) Monta la nueva instancia
      this.autoCompleteTercero = new autoComplete({
        selector: "#autoCompleteTercero",
        data: { src: () => Promise.resolve(this.terceros), keys: ["nombreCompletoBusqueda"], cache: true },
        placeHolder: "Buscar cliente",
        resultsList: { maxResults: 10, noResults: true, tabSelect: true },
        resultItem: {
          highlight: true,
          element: (item, data) => {
            item.style.display = "flex";
            item.style.justifyContent = "space-between";
            item.innerHTML = `
              <span class="text-uppercase">${data.match}</span>
              <small>${data.value.telefono||'Sin teléfono'}</small>`;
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
      this.autoCompleteTercero.input.addEventListener(
        "selection", this.handleAutoCompleteSelectionTerceros
      );
    
      // 4) Si viene un selectedId, lo precargamos:
      if (idTerceroSeleccionado != null) {
        const rec = this.terceros.find(c => c.id == idTerceroSeleccionado);
        if (rec) {
          this.autoCompleteTercero.input.value = rec.nombreCompletoBusqueda;
          this.registro.idTercero = rec.id;
        }
      }
    },

    async handleAutoCompleteSelectionTerceros(event) {
      const feedback = event.detail;
      const record   = feedback.selection.value;
      this.autoCompleteTercero.input.value = record.nombreCompletoBusqueda;
      this.registro.idTercero = record.id;
      // Aquí disparas tu lógica tras seleccionar el cliente:
      await this.ListarObrasTercero(record.id);
      await this.initAutocompleteObra();
    },

    // Llama a este método si cargas/actualizas `terceros` dinámicamente
    async updateAutocompleteSourceTerceros() {
      // ejemplo: this.terceros = await fetch(...).then(r=>r.json());
      this.initAutocompleteTerceros();
    },
    // *** Fin funciones autocomplete Terceros/clientes


    // ====================


    /// *** Funciones autocomplete obra
    // async initAutocompleteObra() {
    //   // 1) Si ya existe instancia, límpiala por completo:
    //   if (this.autoCompleteObra) {
    //     // this.autoCompleteObra = null;

    //     this.autoCompleteObra.input.value = "";
    //     this.registro.idObra = null; // Limpia el ID de obra seleccionado

    //     // a) borra el input y resultados
    //     if (typeof this.autoCompleteObra.clearCache === 'function') {
    //       this.autoCompleteObra.clearCache();     // borra la caché interna
    //     }
    //     // b) elimina cualquier <ul class="autoComplete_list"> que quede
    //     document.querySelectorAll('.autoComplete_list').forEach(el => el.remove());
    //     // c) y destruye la instancia
    //     if (typeof this.autoCompleteObra.destroy === 'function') {
    //       this.autoCompleteObra.destroy();
    //     }
    //   }
  
    //   // 2) Espera a que Vue actualice el DOM
    //   await this.$nextTick();
  

    //   this.autoCompleteObra = new autoComplete({
    //     selector: "#autoCompleteObra",
    //     data: {
    //       src:   () => Promise.resolve(this.obras),
    //       keys:  ["nombre"],
    //       cache: false
    //     },
    //     placeHolder: "Buscar obra",
    //     threshold:   0,
    //     resultsList: {
    //       maxResults: 100,
    //       noResults:  true,
    //       tabSelect:  true
    //     },
    //     resultItem: {
    //       highlight: true,
    //       element:   (item, data) => {
    //         item.style.display = "flex";
    //         item.style.justifyContent = "space-between";
    //         item.innerHTML = `
    //           <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;" class="text-uppercase">
    //             ${data.match}
    //           </span>`;
    //       }
    //     },
    //     events: {
    //       input: {
    //         focus: () => {
    //           // Arranca siempre, mostrando todas las obras
    //           this.autoCompleteObra.start();
    //         }
    //       }
    //     }
    //   });
    
    //   // Enlaza el evento de selección
    //   this.autoCompleteObra.input.addEventListener(
    //     "selection",
    //     this.handleAutoCompleteSelectionObra
    //   );
    // },

    // async initAutocompleteObra(selectedId = null) {
    //   if (this.autoCompleteObra) {
    //     this.autoCompleteObra.input.value = "";
    //     this.registro.idObra = null;
    //     if (typeof this.autoCompleteObra.clearCache === 'function')
    //       this.autoCompleteObra.clearCache();
    //     document.querySelectorAll('.autoComplete_list').forEach(el => el.remove());
    //     if (typeof this.autoCompleteObra.destroy === 'function')
    //       this.autoCompleteObra.destroy();
    //   }
    
    //   await this.$nextTick();
    
    //   this.autoCompleteObra = new autoComplete({
    //     selector: "#autoCompleteObra",
    //     data: { src: () => Promise.resolve(this.obras), keys: ["nombre"], cache: false },
    //     placeHolder: "Buscar obra",
    //     threshold:   0,
    //     resultsList: { maxResults:100, noResults:true, tabSelect:true },
    //     resultItem: {
    //       highlight: true,
    //       element: (item,data)=> {
    //         item.style.display = "flex";
    //         item.style.justifyContent = "space-between";
    //         item.innerHTML = `<span class="text-uppercase">${data.match}</span>`;
    //       }
    //     },
    //     events: {
    //       input: {
    //         focus: () => {
    //           this.autoCompleteObra.start();
    //         }
    //       }
    //     }
    //   });
    //   this.autoCompleteObra.input.addEventListener(
    //     "selection",
    //     this.handleAutoCompleteSelectionObra
    //   );
    
    //   if (selectedId != null) {
    //     const pre = this.obras.find(o => o.id === selectedId);
    //     if (pre) {
    //       this.autoCompleteObra.input.value = pre.nombre;
    //       this.registro.idObra = pre.id;
    //       // acción tras selección manual:
    //       // this.ListarAdjuntosTerceros(pre.id) u otra lógica que necesites
    //     }
    //   }
    // },

    async initAutocompleteObra(preselectId = null) {
      // destrucción / limpieza de instancia previa…
      if (this.autoCompleteObra) {
        this.autoCompleteObra.input.value = "";
        this.autoCompleteObra.destroy?.();
        document.querySelectorAll('.autoComplete_list').forEach(el => el.remove());
      }
      await this.$nextTick();
  
      // crea la nueva instancia
      this.autoCompleteObra = new autoComplete({
        selector: "#autoCompleteObra",
        data: {
          src: () => Promise.resolve(this.obras),
          keys: ["nombre"],
          cache: false
        },
        placeHolder: "Buscar obra",
        threshold: 0,
        resultsList: { maxResults: 100, noResults: true, tabSelect: true },
        resultItem: {
          highlight: true,
          element: (item, data) => {
            item.style.display = "flex";
            item.style.justifyContent = "space-between";
            item.innerHTML = `
              <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                ${data.match}
              </span>`;
          }
        },
        events: {
          input: {
            focus: () => {
              // siempre arranca mostrando TODO
              this.autoCompleteObra.start();
            }
          }
        }
      });
  
      this.autoCompleteObra.input.addEventListener(
        "selection",
        this.handleAutoCompleteSelectionObra
      );
  
      // **Aquí** haces el pre-seleccionado, justo después de que tanto
      // `this.obras` esté poblado como tu instancia de autocomplete creada:
      if (preselectId !== null) {
        const pre = this.obras.find(o => o.id == preselectId);
        if (pre) {
          this.autoCompleteObra.input.value = pre.nombre;
          this.registro.idObra = pre.id;
        }
      }
    },

    // Cuando cambie la lista de obras:
    updateObras(nuevosObras) {
      this.obras = nuevosObras;
      this.initAutocompleteObra();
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
      this.initAutocompleteObra();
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
    },

    AbrirModalTerceros() {

      this.LimpiarRegistroNuevoTercero();

      // Limpiar el select2
      $("#sel_tipo_identificacion").val(0).trigger('change');

      $("#modal-tercero").modal("show");
    },

    LimpiarRegistroNuevoTercero() {
      this.registroTercero = {
        nombre: '',
        telefono: '',
        correo: '',
      };
    },

    async GuardarProspecto() {
      const registro = {
        nombre: this.registroTercero.nombre,
        telefono: this.registroTercero.telefono,
        correo: this.registroTercero.correo,
      };

      if (!registro.nombre || registro.nombre.trim() === '') {
        await Swal.fire({
          icon: 'warning',
          title: 'Atención',
          text: 'Debe ingresar un nombre para el nuevo tercero.',
          confirmButtonText: 'Aceptar',
        });
        return;
        
      }
      
      vue_global.ajax_peticion("GuardarProspecto", registro, [
        async (respuesta) => {
          await Swal.fire({
            icon: respuesta.status,
            title: respuesta.titulo,
            text:  respuesta.mensaje,
            // confirmButtonText: "Aceptar",
            timer: 2000,
          });
  
          if (respuesta.status === 'success') {
            // 1) Cerrar modal
            $("#modal-tercero").modal("hide");
            
            // 2) Obtener el nuevo tercero (id y nombre completo)
            const nuevo = {
              id: respuesta.tercero.id,
              nombreCompletoBusqueda: respuesta.tercero.nombreCompletoBusqueda,
              telefono: respuesta.tercero.telefono || '',
            };
            
            // 3) Insertar al inicio de this.terceros
            this.terceros.unshift(nuevo);
  
            // 4) Re-inicializar el autocomplete para que use el array actualizado
            await this.initAutocompleteTerceros();
  
            // 5) Poner el input con el nombre del nuevo tercero
            this.autoCompleteTercero.input.value = nuevo.nombreCompletoBusqueda;
  
            // 6) Asignar el ID del nuevo tercero
            this.registro.idTercero = nuevo.id;
  
            // 7) Cargar las obras de ese tercero
            this.ListarObrasTercero(nuevo.id);

            this.LimpiarRegistroNuevoTercero();
          }
        }
      ])
    },

    AbrirModalObra() {

      this.LimpiarRegistroNuevaObra();

      // Limpiar el select2
      $("#sel_ciudad_obra").val(0).trigger('change');

      $("#modal-obra").modal("show");
    },

    LimpiarRegistroNuevaObra() {
      this.registroObra = {
        nombre: '',
        direccion: '',
        idCiudad: '',
      };
    },

    async GuardarObra() {
      const registro = {
        idTercero: this.registro.idTercero,
        nombre: this.registroObra.nombre,
        direccion: this.registroObra.direccion,
        idCiudad: this.registroObra.idCiudad,
      };

      vue_global.ajax_peticion("GuardarObraProspecto", registro, [
        async (respuesta) => {
          await Swal.fire({
            icon: respuesta.status,
            title: respuesta.titulo,
            text:  respuesta.mensaje,
            // confirmButtonText: "Aceptar",
            timer: 2000,
          });

          if (respuesta.status === 'success') {
            // Cerrar modal
            $("#modal-obra").modal("hide");

            // Agregar la nueva obra al array de obras
            this.obras.unshift({
              id: respuesta.obra.id,
              nombre: respuesta.obra.nombre,
              direccion: respuesta.obra.direccion,
              idCiudad: respuesta.obra.idMunicipio
            });

            // Re-inicializar el autocomplete para que use el array actualizado
            await this.initAutocompleteObra();

            // Poner el input con el nombre de la nueva obra
            this.autoCompleteObra.input.value = respuesta.obra.nombre;

            // Asignar el ID de la nueva obra
            this.registro.idObra = respuesta.obra.id;

            this.LimpiarRegistroNuevaObra();
          }
        }
      ])
    }

  },

  computed: {},

  props: [
    "tipoVista",
    "idCotizacion"
  ],

  async mounted() {
    this.InitFormulario();

    // if (this.tipoVista == 'editar' || this.tipoVista == 'mostrar' || this.tipoVista == 'crear') {
    //   console.log("Tipo de vista:", this.tipoVista);
      
    //   await this.initAutocompleteTerceros('241');
    //   await this.initAutocompleteObra('420');
    // }

    // if (['crear','editar','mostrar'].includes(this.tipoVista)) {
    //   // 🚀 1) Espera a que vengan los terceros
    //   await this.ObtenerDatosInicialesCotizacion();

    //   // 🚀 2) Ahora sí crea el autocomplete de terceros y preselecciona
    //   await this.initAutocompleteTerceros('241');

    //   // 🚀 3) Carga también las obras de ese tercero
    //   await this.ListarObrasTercero('241');

    //   // 🚀 4) Y por último inicializa el autocomplete de obras y preselecciona
    //   await this.initAutocompleteObra('420');
    // }

    if (['crear', 'editar','mostrar'].includes(this.tipoVista)) {
      // 1) Carga ter­ce­ros
      await this.ObtenerDatosInicialesCotizacion();
      // 2) Inicializa autocomplete de ter­cero (si necesitas pre-seleccionar uno)
      await this.initAutocompleteTerceros(241);
  
      // 3) Carga obras para ese ter­cero
      await this.ListarObrasTercero(241);
      // 4) Inicializa autocomplete de obra Y pre-selecciona
      await this.initAutocompleteObra(420);
    }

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

      <div class="modal fade" id="modal-tercero" tabindex="-1" aria-labelledby="modal-tercero-label">
        <div class="modal-dialog">
          <div class="modal-content">
      
            <div class="modal-header">
              <h5 class="modal-title fw-bold" id="modal-tercero-label">Nuevo tercero</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
      
            <div class="modal-body">
              <form action="javascript:void(0);">
                <div class="row g-3">
                  <div class="col-12">
                    <label for="txt_nombre_tercero" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="txt_nombre_tercero" placeholder="Ingrese nombre" v-model="registroTercero.nombre">
                  </div>
                  <div class="col-12">
                    <label for="txt_telefono_tercero" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="txt_telefono_tercero" placeholder="Ingrese teléfono" v-model="registroTercero.telefono">
                  </div>
                  <div class="col-12">
                    <label for="txt_correo_tercero" class="form-label">Correo</label><span class="ms-1 fs-10 text-muted">(Opcional)</span>
                    <input type="text" class="form-control" id="txt_correo_tercero" placeholder="Ingrese Nombres" v-model="registroTercero.correo">
                  </div>
                </div> <!-- ← aquí cerramos el row correctamente -->
      
              </form>
            </div>
      
            <div class="modal-footer">
              <button type="button" class="btn btn-sm btn-success" @click="GuardarProspecto()">
                <i class="fas fa-save"></i>&nbsp;Guardar
              </button>
              <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
            </div>
      
          </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->



      <div class="modal fade" id="modal-obra" tabindex="-1" aria-labelledby="modal-obra-label">
        <div class="modal-dialog">
          <div class="modal-content">
      
            <div class="modal-header">
              <h5 class="modal-title fw-bold" id="modal-obra-label">Nueva obra</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
      
            <div class="modal-body">
              <form action="javascript:void(0);">
                <div class="row g-3">
                  <div class="col-12">
                    <label for="txt_nombre_obra" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="txt_nombre_obra" placeholder="Ingrese nombre" v-model="registroObra.nombre">
                  </div>
                  <div class="col-12">
                    <label for="txt_direccion_obra" class="form-label">Dirección</label>
                    <input type="text" class="form-control" id="txt_direccion_obra" placeholder="Ingrese dirección" v-model="registroObra.direccion">
                  </div>
                  <div class="col-12">
                    <label for="sel_ciudad_obra" class="form-label">Ciudad</label>
                    <select class="form-select" id="sel_ciudad_obra">
                      <option value="0" selected>SELECCIONE...</option>
                      <option v-for="item in ciudades" :value="item.id">
                        {{ item.nombre }}
                      </option>
                    </select>
                  </div>
                </div> 
      
              </form>
            </div>
      
            <div class="modal-footer">
              <button type="button" class="btn btn-sm btn-success" @click="GuardarObra()">
                <i class="fas fa-save"></i>&nbsp;Guardar
              </button>
              <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
            </div>
      
          </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->
  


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
                      <!-- <div class="mb-3">
                        <label class="form-label" for="project-title-input">Cliente</label>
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
                      </div> -->
                      <div class="mb-3">
                        <label class="form-label" for="autoCompleteTercero">Cliente</label>
                        <div class="autoComplete_wrapper" style="position: relative; width: 100% !important;">
                          <input
                            id="autoCompleteTercero"
                            type="text"
                            tabindex="1"
                            autocomplete="off"
                            class="text-uppercase"
                            placeholder="Buscar o crear cliente…"
                            style="width: 100% !important; padding-right: 40px;"
                          />
                          <i
                            class="ri ri-user-add-line text-primary"
                            style="
                              position: absolute;
                              top: 45px;
                              right: 20px;
                              transform: translateY(-50%);
                              font-size: 1rem;
                              cursor: pointer;
                            "
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Nuevo Cliente"
                            @click="AbrirModalTerceros()"
                          ></i>
                        </div>
                      </div>

                    </div>
                    <div class="col-6">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Obra</label>
                        <!-- <input type="text" class="form-control" id="project-title-input" placeholder="Enter project title"> -->
                        <div class="autoComplete_wrapper" style="position: relative; width: 100% !important;">
                          <input
                            id="autoCompleteObra"
                            type="text"
                            tabindex="1"
                            style="width: 100% !important; padding-right: 40px;"
                            autocomplete="off"
                            class="text-uppercase"
                          />
                          <i
                            class="ri ri-map-pin-add-line text-primary"
                            style="
                              position: absolute;
                              top: 45px;
                              right: 20px;
                              transform: translateY(-50%);
                              font-size: 1rem;
                              cursor: pointer;
                            "
                            data-bs-toggle="tooltip" data-bs-placement="top" title="Nueva obra"
                            @click="AbrirModalObra()"
                          ></i>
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
