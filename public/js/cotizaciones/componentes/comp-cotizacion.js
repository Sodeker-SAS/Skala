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

    CalcularTotalesCotizacionPost() {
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

      Swal.fire({
        icon: 'warning',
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


    },

    // CambiarEstadoCotizacionPromesa(registro) {
    //   return new Promise((resolve, reject) => {
    //     vue_global.ajax_peticion("CambiarEstadoCotizacion", registro, [
    //       (respuesta) => {
    //         if (respuesta.status === "success") {
    //           resolve(respuesta);
    //         } else {
    //           reject(respuesta);
    //         }
    //       }
    //     ]);
    //   });
    // },
  
    // async FinalizarCotizacion() {
    //   // 1) Validación de alertas
    //   let puede = this.$refs.cotizacionItems.$refs.cotizacionItem.every(
    //     comp => !comp.alerta.estado
    //   );
    //   if (!puede) {
    //     await Swal.fire({
    //       icon: 'warning',
    //       title: 'Alerta',
    //       text: 'Hay artículos con alertas. Por favor, corrígelos antes de finalizar la cotización.',
    //       confirmButtonText: 'Aceptar',
    //     });
    //     return;
    //   }
  
    //   // 2) Confirmación
    //   const { isConfirmed } = await Swal.fire({
    //     icon: 'warning',
    //     title: '¿Está seguro de Finalizar?',
    //     text: 'La cotización se marcará como finalizada y pasará a revisión.',
    //     showCancelButton: true,
    //     confirmButtonText: 'Aceptar',
    //     cancelButtonText: 'Cancelar',
    //   });
    //   if (!isConfirmed) return;
  
    //   // 3) Llamada al servidor para cambiar estado
    //   const registro = { idCotizacion: this.id, estado: 1 };

    //   let respuesta;

    //   try {
    //     respuesta = await this.CambiarEstadoCotizacionPromesa(registro);
    //   } catch (err) {
    //     return Swal.fire({
    //       icon: 'error',
    //       title: 'Error',
    //       text: err.mensaje || 'No se pudo finalizar la cotización.',
    //       confirmButtonText: 'Aceptar',
    //     });
    //   }
  
    //   // 4) Mostrar éxito localmente
    //   await Swal.fire({
    //     icon: 'success',
    //     title: 'Éxito',
    //     text: 'La cotización ha sido creada.',
    //     timer: 1500,
    //   });
  
    //   // 5) Ahora que ya termina la petición de estado y tienes
    //   //    todos los datos en `respuesta`, envías el correo
    //   const asunto = `Nueva Cotización - ${respuesta.codigo_cotizacion}`;
    //   const cuerpoMensaje = `
    //     <p>Se ha creado una nueva cotización y ya se encuentra disponible para revisión. Asegúrate de revisar y confirmar cualquier detalle relevante.</p>
    //     <p><strong>Código: </strong> ${respuesta.codigo_cotizacion}</p>
    //     <p><strong>Obra: </strong> ${respuesta.obra}</p>
    //   `;
    //   // Si enviar_correo_estandar devuelve promesa, haz:
    //   // await vue_global.enviar_correo_estandar(respuesta.correos, asunto, cuerpoMensaje);
    //   // Si no, simplemente llamarlo — ya no interferirá con el flujo:
    //   vue_global.enviar_correo_estandar(respuesta.correos, asunto, cuerpoMensaje);
  
    //   // 6) Y por último la notificación
    //   vue_global.nueva_notificacion(
    //     'alerta',
    //     'Nueva Cotización',
    //     `Se ha creado una nueva cotización: ${respuesta.codigo_cotizacion} - ${respuesta.obra}`,
    //     'cotizaciones',
    //     respuesta.correos,
    //     this.id
    //   );
  
    //   // 7) Finalmente vuelves a la vista de lista
    //   vue_cotizaciones.tipoVista = 'lista';
    // },
    
    PausarCotizacion() {
      vue_cotizaciones.tipoVista = 'lista';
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
          <comp-cotizacion-versiones :id-cotizacion="id" :tipo-vista="tipoVista"></comp-cotizacion-versiones>
          <comp-cotizacion-totales :id-cotizacion="id" :tipo-vista="tipoVista" ref="cotizacionTotales" @calcular-items="CalcularItems" />
        </div>



      </div>


    </div>
  `,
});
