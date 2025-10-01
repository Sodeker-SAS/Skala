Vue.component("comp-cotizacion-versiones", {
  name: "comp-cotizacion-versiones",

  data: function () {
    return {
      idVersionSeleccionada: null,
      numeroVersionSeleccionada: null,
      estadoVersionSeleccionada: "",
      versiones: [],
      estadoAccion: "",
      nombreUsuarioAccion: "",
      fechaHoraAccion: "",
    };
  },

  methods: {
    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    MostrarModalVersiones() {
      $('#modal-versiones').modal('show');
    },

    ListarVersiones() {
      vue_global.ajax_peticion("ListarVersionesCotizacion", { idCotizacion: this.idCotizacion }, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            this.versiones = respuesta.versiones;
            this.idVersionSeleccionada = respuesta.id_version_actual;
          }
        }
      ]);
    },

    ObtenerVersionesCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      return new Promise((resolve, reject) => {
        vue_global.ajax_peticion("ObtenerVersionesCotizacion", registro, [
          (respuesta) => {
            if (respuesta.status == 'success') {
              this.versiones = respuesta.versiones;
              this.idVersionSeleccionada = respuesta.id_version_actual;
              this.numeroVersionSeleccionada = this.versiones.find(version => version.id == this.idVersionSeleccionada).version;
              this.estadoVersionSeleccionada = this.versiones.find(version => version.id == this.idVersionSeleccionada).estado;
              this.nombreUsuarioAccion = this.versiones.find(version => version.id == this.idVersionSeleccionada).nombre_usuario_accion;
              this.fechaHoraAccion = this.versiones.find(version => version.id == this.idVersionSeleccionada).fecha_hora_accion;
              this.estadoAccion = this.versiones.find(version => version.id == this.idVersionSeleccionada).accion;
              // Emitir el evento cuando ya se tiene la idVersionSeleccionada lista
              this.$emit('versiones-mounted', this.idVersionSeleccionada);
              resolve(respuesta);
            } else {
              reject(new Error("Error al obtener versiones"));
            }
          }
        ], (error) => { 
          reject(error)
        });
      });
    },

    MostrarVersion(idVersion) {
      this.idVersionSeleccionada = idVersion;
      this.numeroVersionSeleccionada = this.versiones.find(version => version.id == this.idVersionSeleccionada).version;
      this.estadoVersionSeleccionada = this.versiones.find(version => version.id == this.idVersionSeleccionada).estado;
      this.nombreUsuarioAccion = this.versiones.find(version => version.id == this.idVersionSeleccionada).nombre_usuario_accion;
      this.fechaHoraAccion = this.versiones.find(version => version.id == this.idVersionSeleccionada).fecha_hora_accion;
      this.estadoAccion = this.versiones.find(version => version.id == this.idVersionSeleccionada).accion;
      this.$emit('mostrar-cotizacion', this.idVersionSeleccionada);

      $('#modal-versiones').modal('hide');
      this.$emit('is-version-actual', this.estadoVersionSeleccionada == 1 ? true : false);

      Swal.fire({
        title: 'Versión actualizada',
        text: 'La versión ha sido actualizada correctamente',
        icon: 'info',
        timer: 1500
      });
    },

    FormatearFechaHora(fechaHora) {
      return vue_global.formatearFechaHora(fechaHora);
    },


  },
  computed: {
    
  },
  props: [ "idCotizacion", "tipoVista" ],
  mounted() {
    this.ObtenerVersionesCotizacion();
  },
  template: /* vue-html */ `
  <div>
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Versión</h5>
      </div>
      <div class="card-body py-2" style="margin-inline: 0px !important;">

        <div class="d-flex gap-3 align-items-center" v-if="versiones.length > 0">
          <div class="avatar-sm">
            <div :class="estadoVersionSeleccionada == 1 ? 'avatar-title border bg-soft-success border-success text-success border-opacity-25 rounded-2 fs-17' : 'avatar-title border bg-soft-danger border-danger text-danger border-opacity-25 rounded-2 fs-17'">
              <i :class="estadoVersionSeleccionada == 1 ? 'ri-git-branch-line fs-24' : 'ri-git-pull-request-line fs-24'"></i>
            </div>
          </div>
          <div class="flex-grow-1">
            <h5 class="fs-15 mb-0">
              {{ estadoVersionSeleccionada == 1 ? 'Última' : 'Antigua' }} - V{{ numeroVersionSeleccionada ? (numeroVersionSeleccionada.toString().padStart(3, '0')) : 'Sin versión' }}
            </h5>
            <p class="mb-0" :class="{
              'text-success': estadoAccion == 1,
              'text-danger': estadoAccion == 2
            }">
              {{ estadoAccion == 1 ? 'Aprobado' : (estadoAccion == 2 ? 'Rechazado' : 'En revisión') }}
            </p>
            <p class="mb-0 text-muted fs-10">
              {{ fechaHoraAccion ? FormatearFechaHora(fechaHoraAccion) : 'Sin definir' }}
            </p>
          </div>
        </div>

        <div class="mt-2 text-center" v-if="tipoVista == 'ver'">
          <a href="javascript:void(0);" class="text-muted text-decoration-underline" @click="MostrarModalVersiones">Ver todas</a>
        </div>

      </div>
    </div>

    <div class="modal fade" id="modal-versiones" tabindex="-1" aria-labelledby="modal-versiones-label" aria-hidden="true">
      <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content ">
          <div class="modal-header">
            <h5 class="modal-title" id="modal-versiones-label">Versión</h5>
          </div>
          <div class="modal-body">
            <div class="d-flex gap-3 align-items-center mb-2 version-item p-2" v-for="version in versiones" @click="MostrarVersion(version.id)"  >
              <div class="avatar-sm">
                <div :class="version.estado == 1 ? 'avatar-title border bg-soft-success border-success text-success border-opacity-25 rounded-2 fs-17' : 'avatar-title border bg-soft-danger border-danger text-danger border-opacity-25 rounded-2 fs-17'">
                  <i :class="version.estado == 1 ? 'ri-git-branch-line fs-24' : 'ri-git-pull-request-line fs-24'"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <h5 class="fs-15 mb-0">{{ version.estado == 1 ? 'Última' : 'Antigua' }} - V{{ version.version ? (version.version.toString().padStart(3, '0')) : 'Sin versión' }}</h5>
                <p class="mb-0" :class="{
                  'text-success': version.accion == 1,
                  'text-danger': version.accion == 2
                }">
                  {{ version.accion == 1 ? 'Aprobado' : (version.accion == 2 ? 'Rechazado' : 'En revisión') }}
                </p>
                <p class="mb-0 text-muted fs-10">{{ version.fecha_hora_accion ? FormatearFechaHora(version.fecha_hora_accion) : 'Sin definir' }}</p>
              </div>
              <div class="text-end" style="min-width: 120px;">
                <span class="fw-bold text-primary">
                  {{ version.valor_cotizacion ? '$ ' + formatear_numeros(version.valor_cotizacion) : 'Sin valor' }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
  `,
});

