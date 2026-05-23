Vue.component("comp-cotizacion-form-info-general", {
  name: "comp-cotizacion-form-info-general",
  data: function () {
    return {
      codigoCotizacion: '',
      terceros: [],
      obras: [],
      tiposIva: [], // Lista de tipos de IVA
      rangosValoresEstimados: [], // Lista de rangos de valores estimados
      acabadosAluminio: [], // Lista de acabados aluminio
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
        idTipoIva: '',
        idRangoValorEstimado: '',
        idAcabadoAluminio: '',
        isBeneficioTributario: '0',
        notas: '',
        tieneSolicitudAsociada: false,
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
      ciudades: [],

      habilitarGuardadoAutomatico: false, // Controla si se guarda automáticamente al cambiar campos
      solicitudesCotizacionAsociadas: [],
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

      $("#sel-iva").change(function () {
        var dato = $("#sel-iva").val();
        self.registro.idTipoIva = dato;
        if (self.habilitarGuardadoAutomatico) {
          self.$emit('recalcular-items');
        }
      });

      $("#sel-valor-estimado").change(function () {
        var dato = $("#sel-valor-estimado").val();
        self.registro.idRangoValorEstimado = dato;
        if (self.habilitarGuardadoAutomatico) {
          self.$emit('recalcular-items');
        }
      });

      $("#sel-color-aluminio").change(function () {
        var dato = $("#sel-color-aluminio").val();
        self.registro.idAcabadoAluminio = dato;
        if (self.habilitarGuardadoAutomatico) {
          self.$emit('recalcular-items');
        }
      });

      $("#sel-beneficio-tributario").change(function () {
        var dato = $("#sel-beneficio-tributario").val();
        self.registro.isBeneficioTributario = dato;
      });

      $("#sel-solicitud-asociada").on('change', function () {
        const val = $(this).val();
        if (val == 1) {
          self.registro.tieneSolicitudAsociada = true;
        } else {
          self.registro.tieneSolicitudAsociada = false;
          self.ActualizarCodigoSolicitudCotizacion(0); //Se envía 0 para que actualice a null el id_solicitud_cotizacion en BD
        }
      });

      $("#sel-solicitud-cotizacion").on('change', function () {
        const val = $(this).val();
        if (val != 0) {
          self.ActualizarCodigoSolicitudCotizacion(val);
        } else {
          self.ActualizarCodigoSolicitudCotizacion(0); //Se envía 0 para que actualice a null el id_solicitud_cotizacion en BD
        }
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
              this.terceros = respuesta.terceros || [];
              this.ciudades = respuesta.municipios || [];
              this.tiposIva = respuesta.tipos_iva || [];
              this.rangosValoresEstimados = respuesta.rangos || [];
              this.acabadosAluminio = respuesta.acabados || [];
              this.initAutocompleteTerceros();
            }

            resolve();
          }
        ])
      });
    },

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

      if (!this.habilitarGuardadoAutomatico) return; // Evita guardar si no está habilitado

      const registro = {
        idCotizacion: this.idCotizacion,
        idTercero: this.registro.idTercero,
        idObra: this.registro.idObra,
        idSolicitudCotizacion: this.registro.idSolicitudCotizacion || null,
        clasificacionCot: this.registro.clasificacionCot,
        clasificacionObra: this.registro.clasificacionObra,
        fechaContratacion: this.registro.fechaContratacion,
        fechaInstalacion: this.registro.fechaInstalacion,
        idTipoIva: this.registro.idTipoIva,
        idRangoValorEstimado: this.registro.idRangoValorEstimado,
        idAcabadoAluminio: this.registro.idAcabadoAluminio,
        isBeneficioTributario: this.registro.isBeneficioTributario,
        notas: this.registro.notas,
      }

      vue_global.ajax_peticion("GuardarInformacionGeneralCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.codigoCotizacion = respuesta.codigo;
          }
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
    },

    async ObtenerInformacionGeneralCotizacion() {

      this.habilitarGuardadoAutomatico = false; // Deshabilita guardado automático mientras se carga la información

      const registro = { idCotizacion: this.idCotizacion };
    
      await new Promise(resolve => {
        vue_global.ajax_peticion("ObtenerInformacionGeneralCotizacion", registro, [
          (respuesta) => {
            if (respuesta.status === 'success') {
              const cot = respuesta.cotizacion;
              const parametros = respuesta.parametros_cotizacion;

              this.codigoCotizacion = cot.codigo;
              this.registro.idTercero = cot.id_tercero;
              this.registro.idObra    = cot.id_obra;
              this.registro.clasificacionCot = cot.id_clasificacion_cot;
              this.registro.clasificacionObra = cot.id_clasificacion_obra;
              this.registro.fechaContratacion = cot.fecha_estimada_contratacion;
              this.registro.fechaInstalacion  = cot.fecha_estimada_instalacion;
              this.registro.idSolicitudCotizacion = cot.id_solicitud_cotizacion;
              this.registro.idTipoIva = parametros.id_tipo_iva;
              this.registro.idRangoValorEstimado = parametros.id_configuracion_rango;
              this.registro.idAcabadoAluminio = parametros.id_acabado_aluminio;
              this.registro.isBeneficioTributario = cot.is_beneficio_tributario;
              this.registro.notas             = cot.notas || '';

              $("#sel-clasificacion-cotizacion").val(this.registro.clasificacionCot).trigger('change');
              $("#sel-clasificacion-obra").val(this.registro.clasificacionObra).trigger('change');
              $("#sel-iva").val(this.registro.idTipoIva).trigger('change');
              $("#sel-valor-estimado").val(this.registro.idRangoValorEstimado).trigger('change');
              $("#sel-color-aluminio").val(this.registro.idAcabadoAluminio).trigger('change');
              $("#sel-beneficio-tributario").val(this.registro.isBeneficioTributario).trigger('change');

              if (this.registro.idSolicitudCotizacion != null) {
                $("#sel-solicitud-asociada").val(1).trigger('change');
                $("#sel-solicitud-cotizacion").val(this.registro.idSolicitudCotizacion).trigger('change');
              }
            }
            resolve();
          }
        ]);
      });
    
      await this.initAutocompleteTerceros(this.registro.idTercero);
      await this.ListarObrasTercero(this.registro.idTercero);
      await this.initAutocompleteObra(this.registro.idObra);

      this.habilitarGuardadoAutomatico = true; // Habilita guardado automático después de cargar la información
    },

    ListarSolicitudesCotizacion() {
      return new Promise(resolve => {
        vue_global.ajax_peticion("ListarSolicitudesAsociadas", null, [
            (respuesta) => {
                if (respuesta.Tipo == "success") {
                    this.solicitudesCotizacionAsociadas = respuesta.solicitudes || [];
                }
                resolve();
            },
        ]);
      });
    },

    ActualizarCodigoSolicitudCotizacion(idSolicitud) {
      if ((idSolicitud == 0 || idSolicitud == null) && (this.registro.idSolicitudCotizacion == 0 || this.registro.idSolicitudCotizacion == null)) {
        return false;
      }
      let codigoCotizacion = null;
      if (idSolicitud != 0) {
        codigoCotizacion = this.codigoCotizacion;
      } else {
        codigoCotizacion = null;
        idSolicitud = null;
      }
      const registro = {
        idCotizacion: this.idCotizacion,
        idSolicitud: idSolicitud,
        idSolicitudAnterior: this.registro.idSolicitudCotizacion,
        codigoCotizacion: codigoCotizacion,
      };
      vue_global.ajax_peticion("ActualizarCodigoSolicitudCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.registro.idSolicitudCotizacion = idSolicitud;
            Swal.fire({
              icon: 'success',
              title: 'Éxito',
              text: 'Código de solicitud guardado correctamente.',
              timer: 1500,
            });
          }
        }
      ]);
    },
  },

  computed: {},

  props: [
    "tipoVista",
    "idCotizacion"
  ],

  async mounted() {
    this.InitFormulario();

    if (['editar', 'mostrar'].includes(this.tipoVista)) {
      await this.ObtenerDatosInicialesCotizacion();
      await this.ObtenerInformacionGeneralCotizacion();
      this.ListarSolicitudesCotizacion();
    } else {
      const precargados = vue_cotizaciones.datosPrecargados;
      const tienePrecargados = precargados && (precargados.idTercero || precargados.idSolicitud);

      if (tienePrecargados) {
        await this.ObtenerDatosInicialesCotizacion();
        await this.ListarSolicitudesCotizacion();

        if (precargados.idTercero) {
          await this.initAutocompleteTerceros(precargados.idTercero);
          await this.ListarObrasTercero(precargados.idTercero);
          await this.initAutocompleteObra(precargados.idObra || null);
        }

        if (precargados.idSolicitud) {
          this.registro.idSolicitudCotizacion = precargados.idSolicitud;
          this.registro.tieneSolicitudAsociada = true;
          await this.$nextTick();
          $("#sel-solicitud-asociada").val(1).trigger('change');
          await this.$nextTick();
          $("#sel-solicitud-cotizacion").val(precargados.idSolicitud);
        }

        vue_cotizaciones.datosPrecargados = { idTercero: null, idSolicitud: null };
      } else {
        this.ListarSolicitudesCotizacion();
      }

      this.habilitarGuardadoAutomatico = true;
    }
  },

  watch: {
    idCotizacion(newId) {
      if (!newId) return;
      // Cuando el ID de la cotización recién creada llega, guardar datos precargados
      if (this.registro.idTercero) {
        this.GuardarInformacionGeneralCotizacion();
      }
    },

    registro: {
      handler(newValue, oldValue) {
        this.GuardarInformacionGeneralCotizacion();
      },
      deep: true // Importante para observar cambios en objetos anidados
    },

    'registro.idTipoIva': {
      handler(newValue, oldValue) {
        if (this.habilitarGuardadoAutomatico) {
          setTimeout(() => {
            this.$emit('calcular-items');
          }, 1000);
        }
      }
    },

    'registro.idRangoValorEstimado': {
      handler(newValue, oldValue) {
        if (this.habilitarGuardadoAutomatico) {
          setTimeout(() => {
            this.$emit('calcular-items');
          }, 1000);
        }
      }
    },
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
  


      <div class="card mt-0 mb-3">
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
                <h5 class="card-title mb-0 flex-fill">Información general - COT {{ codigoCotizacion }}</h5>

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
                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Clasificación cotización</label>
                        <select class="form-select select2-form-cotizacion" id="sel-clasificacion-cotizacion">
                          <option selected>SELECCIONE...</option>
                          <option value="1">PROYECTO NUEVO</option>
                          <option value="2">RECOTIZACIÓN</option>
                          <option value="3">ACTUALIZACIÓN</option>
                          <option value="4">ADICIONAL</option>
                          <option value="5">LICITACIÓN</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="project-title-input">Clasificación obra</label>
                        <select class="form-select select2-form-cotizacion" id="sel-clasificacion-obra">
                          <option selected>SELECCIONE...</option>
                          <option value="1">VIVIENDA</option>
                          <option value="2">INSTITUCIONAL</option>
                        </select>
                      </div>
                    </div>

                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-contratacion">Fecha estimada contratación</label>
                        <input type="text" class="form-control flatpickr-form-cotizacion" id="form-date-contratacion"  placeholder="Seleccione fecha" v-model="registro.fechaContratacion">
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-instalacion">Fecha estimada instalación</label>
                        <input type="text" class="form-control flatpickr-form-cotizacion" id="form-date-instalacion"  placeholder="Seleccione fecha" v-model="registro.fechaInstalacion">
                      </div>
                    </div>

                  </div>

                  <div class="row">
                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-contratacion">Iva aplicado</label>
                        <select class="form-select select2-form-cotizacion" id="sel-iva">
                          <option selected value="0">SELECCIONE...</option>
                          <option v-for="item in tiposIva" :value="item.id">
                            {{ item.descripcion }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-instalacion">Valor estimado</label>
                        <select class="form-select select2-form-cotizacion" id="sel-valor-estimado">
                          <option selected value="0">SELECCIONE...</option>
                          <option v-for="item in rangosValoresEstimados" :value="item.id">
                            {{ item.descripcion }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-instalacion">Color aluminio</label>
                        <select class="form-select select2-form-cotizacion" id="sel-color-aluminio">
                          <option selected value="0">SELECCIONE...</option>
                          <option v-for="item in acabadosAluminio" :value="item.id">
                            {{ item.nombre_acabado }}
                          </option>
                        </select>
                      </div>
                    </div>

                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-instalacion">¿Aplica beneficio tributario?</label>
                        <select class="form-select select2-form-cotizacion" id="sel-beneficio-tributario">
                          <option value="0" selected>NO</option>
                          <option value="1">SI</option>
                        </select>
                      </div>
                    </div>
                  </div>
      
                  <div class="row">
                    <div class="col-3">
                      <div class="mb-3">
                        <label class="form-label" for="form-date-instalacion">¿Tiene solicitud asociada?</label>
                        <select class="form-select select2-form-cotizacion" id="sel-solicitud-asociada">
                          <option value="0" selected>NO</option>
                          <option value="1">SI</option>
                        </select>
                      </div>
                    </div>
                    <div v-show="registro.tieneSolicitudAsociada" class="col-3">
                      <label class="form-label">Solicitudes Cotización</label>
                      <select class="form-select select2-form-cotizacion" id="sel-solicitud-cotizacion">
                        <option value="0">SELECCIONE...</option>
                        <option v-for="solicitud in solicitudesCotizacionAsociadas" :value="solicitud.id">
                            {{ solicitud.codigo }} - {{ solicitud.nombre_obra }}
                          </option>
                      </select>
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
