Vue.component("comp-cotizacion", {
  name: "comp-cotizacion",

  provide() {
    return {
      CalcularTotalesCotizacionPost: this.CalcularTotalesCotizacionPost,
    };
  },

  data: function () {
    return {
      id: this.idCotizacion, // ID de la cotización actual
      keyItems: 0, // Key para reinicializar el componente de items
      keyTotales: 0, // Key para reinicializar el componente de totales
    };
  },

  methods: {
    InitCotizacion() {

      const vista = this.tipoVista;

      if (vista == 'crear') {
        this.CrearCotizacion();

      } else if (vista == 'editar') {
        this.VerificarCotizacionEditable();
      }
    },

    // Solo se pueden editar cotizaciones en estado Borrador (0) o Creado (1).
    // Si no es editable, se redirige a la vista de solo lectura.
    VerificarCotizacionEditable() {
      vue_global.ajax_peticion("ObtenerInformacionGeneralCotizacion", { idCotizacion: this.id }, [
        (respuesta) => {
          if (respuesta.status != 'success' || !respuesta.cotizacion) return;

          const estado = respuesta.cotizacion.estado;
          if (estado != 0 && estado != 1) {
            Swal.fire({
              icon: 'warning',
              title: 'Cotización no editable',
              text: 'Solo se pueden editar cotizaciones en estado Borrador o Creado. Para trabajar sobre esta cotización utilice la opción Duplicar o Crear nueva versión.',
              confirmButtonText: 'Aceptar',
            });
            vue_cotizaciones.tipoVista = 'ver';
          }
        }
      ]);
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

    CalcularTotalesCotizacionPost() {
      // Coalesce: cuando esto se dispara una vez por ítem (bucle de N ítems en
      // CalcularTotalesItems), colapsa la ráfaga en un único recálculo de
      // totales al final. Antes generaba N recálculos completos de la cotización
      // (cada uno O(N)), lo que producía miles de consultas por carga.
      if (this._calcTotalesTimer) clearTimeout(this._calcTotalesTimer);
      this._calcTotalesTimer = setTimeout(() => {
        this._calcTotalesTimer = null;
        this.$refs.cotizacionTotales.Calcular();
        this.$refs.cotizacionTotales.CalcularAdicionalesCotizacion();
      }, 500);
    },

    FinalizarCotizacion() {

      vue_global.ajax_peticion("BuscarAlertasCotizacion", { idCotizacion: this.id }, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            if (respuesta.contiene_alertas == true) {
              Swal.fire({
                icon: 'warning',
                title: 'Alerta',
                text: 'Hay artículos con alertas. Por favor, corrígelos antes de finalizar la cotización. Referencias: ' + respuesta.referencias,
                confirmButtonText: 'Aceptar',
              });

              return false;
            }else{

              Swal.fire({
                icon: 'question',
                title: '¿Está seguro de Finalizar?',
                text: 'La cotización se marcará como finalizada y pasará a revisión.',
                showCancelButton: true,
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar',
              }).then((result) => {
                if (result.isConfirmed) {
        
                  const registro = {
                    idCotizacion: this.id,
                    estado: 1 // Estado 1 para "Creado"
                  };
            
                  vue_global.ajax_peticion("CambiarEstadoCotizacion", registro, [
                    (respuesta) => {
                      if (respuesta.status == 'success') {
                        Swal.fire({
                          icon: 'success',
                          title: 'Éxito',
                          text: 'La cotización ha sido creada.',
                          timer: 1500,
                        });
        
                        vue_cotizaciones.tipoVista = 'lista';
        
                        let asunto = `Nueva Cotización - ${respuesta.codigo_cotizacion}`;
                        const urlBase = window.location.origin;
                        const enlace = `${urlBase}/cotizaciones?id=${this.id}`;
                        let cuerpoBoton = `
                            <div style="text-align: center; margin: 20px 0;">
                                <a href="${enlace}"
                                style="background-color: #3577f1; color: white; padding: 12px 24px; text-decoration: none;
                                        border-radius: 6px; display: inline-block; font-weight: bold;">
                                    Ir a Skala
                                </a>
                            </div>
                        `;
                        let cuerpoMensaje = `
                          <p>Se ha creado una nueva cotización y ya se encuentra disponible para revisión. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>
                          <p><strong>Código: </strong> ${respuesta.codigo_cotizacion}</p>
                          <p><strong>Obra: </strong> ${respuesta.obra}</p>
                          ${cuerpoBoton}
                        `;
        
                        vue_global.enviar_correo_estandar(
                            respuesta.correos,
                            asunto,
                            cuerpoMensaje
                        );
        
                        // nueva notificacion
                        let tipoNotificacion = 'alerta';
                        let tituloNotificacion = 'Nueva Cotización';
                        let mensajeNotificacion = `Se ha creado una nueva cotización: ${respuesta.codigo_cotizacion} - ${respuesta.obra}`;
                        let modulo = 'cotizaciones';
                        let idRegistro = this.id;
        
                        vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, respuesta.correos, idRegistro);
        
                      } else {
                        Swal.fire({
                          icon: 'error',
                          title: 'Error',
                          text: respuesta.mensaje,
                          confirmButtonText: 'Aceptar',
                        });
                      }
                    }
                  ]);
                }
              });
              
            }
          }
        }
      ]);



    },
    
    PausarCotizacion() {
      vue_cotizaciones.tipoVista = 'lista';
    },

    CalcularItems() {
      this.$refs.cotizacionItems.CalcularTotalesItems();
    },

    async RecalcularItemsMasivo() {
      const items = this.$refs.cotizacionItems.items.map(
        item => {
          return {
            id_cotizacion: this.id, 
            id_item: item.id
          }
        }
      );

      // Mostrar alerta de carga
      Swal.fire({
        title: 'Recalculando items',
        html: 'Por favor, espere mientras se recalculan los items...',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });

      try {
        const respuesta = await vue_global.ajax_peticion_async("RecalcularItemsMasivo", { items: items });
        
        // Cerrar la alerta de carga
        Swal.close();
        
        if (respuesta.status == 'success') {
          // Reinicializar componentes destruyéndolos y creándolos de nuevo
          this.keyItems++;
          this.keyTotales++;
          this.$nextTick(() => {
            Swal.fire({
              title: respuesta.titulo || 'Éxito',
              text: respuesta.mensaje || 'Los items han sido recalculados exitosamente.',
              icon: 'success',
              timer: 2000,
            });
          });
        } else if (respuesta.status == 'warning') {
          // Reinicializar componentes destruyéndolos y creándolos de nuevo
          this.keyItems++;
          this.keyTotales++;
          this.$nextTick(() => {
            Swal.fire({
              title: respuesta.titulo || 'Advertencia',
              text: respuesta.mensaje || 'Los items se recalcularon con algunas advertencias.',
              icon: 'warning',
              confirmButtonText: 'Aceptar',
            });
          });
        } else {
          Swal.fire({
            title: respuesta.titulo || 'Error',
            text: respuesta.mensaje || 'Ocurrió un error al recalcular los items.',
            icon: 'error',
            confirmButtonText: 'Aceptar',
          });
        }
      } catch (error) {
        // Cerrar la alerta de carga en caso de error
        Swal.close();
        
        Swal.fire({
          title: 'Error',
          text: 'Ocurrió un error al recalcular los items. Por favor, intente nuevamente.',
          icon: 'error',
          confirmButtonText: 'Aceptar',
        });
        
        console.error('Error al recalcular items:', error);
      }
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
            <h4 class="mb-sm-0">Crear cotización</h4>
            <div class="page-title-right">
              <ol class="breadcrumb m-0">
                <li class="breadcrumb-item">
                  <a href="javascript: void(0);">Cotizaciones</a>
                </li>
                <li class="breadcrumb-item active">Crear cotización</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-9">

          <comp-cotizacion-form-info-general :id-cotizacion="id" :tipo-vista="tipoVista" @calcular-items="CalcularItems" @recalcular-items="RecalcularItemsMasivo" />
          <comp-cotizacion-items :id-cotizacion="id" :tipo-vista="tipoVista" ref="cotizacionItems" :key="'items-' + keyItems"/>
          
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
          <comp-cotizacion-versiones :id-cotizacion="id" :tipo-vista="tipoVista"></comp-cotizacion-versiones>
          <comp-cotizacion-totales :id-cotizacion="id" :tipo-vista="tipoVista" ref="cotizacionTotales" @calcular-items="CalcularItems" :key="'totales-' + keyTotales" />
        </div>



      </div>


    </div>
  `,
});
