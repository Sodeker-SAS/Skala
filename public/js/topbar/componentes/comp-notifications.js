Vue.component("comp-notifications", {
    data: function () {
        return {
            cantidadSinLeer: 0,
            cantidadSinLeerTipo: 0,
            tipoNotificacion: "todo",

            dropdownToggle: false,
            notificaciones: [],
            idUsuarioCrea: null,
        };
    },
    methods: {
        ObtenerCantidadNotificaciones() {
          if (this.idUsuarioCrea == 2) {
            return; // No hacer nada si el usuario es el SODEKER
          }

          vue_global.ajax_peticion("ObtenerCantidadNotificaciones", null, [
            (respuesta) => {
              this.cantidadSinLeer = respuesta.cantidad;
              this.idUsuarioCrea = respuesta.user_id;
            },
          ]);
        },

        ObtenerNotificacionesUsuario(tipo) {
            const registro = {
                tipo: tipo,
            };

            vue_global.ajax_peticion("ObtenerNotificacionesUsuario", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        this.notificaciones = respuesta.notificaciones;
                        this.tipoNotificacion = tipo;
                        this.cantidadSinLeerTipo = respuesta.cantidad_no_leidas;
                    }
                },
            ]);
        },

        AbrirDropdown() {
            this.dropdownToggle = !this.dropdownToggle;

            if (this.dropdownToggle) {
                this.ObtenerNotificacionesUsuario("todo");
            }
        },

        formatDate12hSpanish(isoString) {
            // 1) Limpiar microsegundos
            const cleanISOString = isoString.replace(/\.\d+Z$/, "Z");
            const date = new Date(cleanISOString);

            // 2) Día y año
            const day = date.getDate();
            const year = date.getFullYear();

            // 3) Nombre del mes en español
            const meses = [
                "Enero",
                "Febrero",
                "Marzo",
                "Abril",
                "Mayo",
                "Junio",
                "Julio",
                "Agosto",
                "Septiembre",
                "Octubre",
                "Noviembre",
                "Diciembre",
            ];
            const monthName = meses[date.getMonth()];

            // 4) Hora en 12 h con AM/PM
            let hours = date.getHours();
            const minutes = String(date.getMinutes()).padStart(2, "0");
            const ampm = hours >= 12 ? "PM" : "AM";
            hours = hours % 12 || 12;
            const hoursStr = String(hours).padStart(2, "0");

            // 5) Ensamblar
            return `${day} ${monthName}, ${year} ${hoursStr}:${minutes} ${ampm}`;
        },

        MostrarRegistro(idNotificacion, idRegistro) {
            const registro = {
                id: idNotificacion,
            };

            vue_global.ajax_peticion("MarcarNotificacionLeida", registro, [
                (respuesta) => {
                    if (respuesta.status == "success") {
                        // actualizar read_at
                        this.notificaciones = this.notificaciones.map(
                            (notificacion) => {
                                if (notificacion.id === idNotificacion) {
                                    return {
                                        ...notificacion,
                                        read_at: respuesta.notificacion.read_at,
                                    };
                                }
                                return notificacion;
                            }
                        );

                        const modulo = respuesta.notificacion.data.modulo;
                        let url = "/";

                        if (modulo == "contrato") {
                            url = "/contratos";
                        } else if (modulo == "radicado") {
                            url = "/radicacion";
                        } else if (modulo == "ingenieria") {
                            url = "/ingenierias";
                        } else if (
                            modulo == "control-corte" ||
                            modulo == "control-troquelado" ||
                            modulo == "control-ensamble" ||
                            modulo == "control-silicona" ||
                            modulo == "control-calidad"
                        ) {
                            // Los módulos de control usan como ruta su mismo nombre.
                            url = "/" + modulo;
                        }

                        // Llamar a tu función AJAX con el ID
                        window.localStorage.setItem("idCompartido", idRegistro);
                        console.log("ID compartido:", idRegistro);
                        console.log("URL:", url);

                        window.open(url, "_blank");
                    }
                },
            ]);
        },
    },
    computed: {},
    props: [],
    mounted() {
      // Polling cada 60 s y solo con la pestaña visible, para no disparar
      // la protección anti-bots del hosting (Imunify360)
      this.ObtenerCantidadNotificaciones();
      this.interval = setInterval(() => {
        if (document.visibilityState === "visible") {
          this.ObtenerCantidadNotificaciones();
        }
      }, 60000);
      this.onVisibilityChange = () => {
        if (document.visibilityState === "visible") {
          this.ObtenerCantidadNotificaciones();
        }
      };
      document.addEventListener("visibilitychange", this.onVisibilityChange);
    },
    beforeDestroy() {
      clearInterval(this.interval);
      document.removeEventListener("visibilitychange", this.onVisibilityChange);
    },
    template: /* vue-html */ `
    <div class="dropdown topbar-head-dropdown ms-1 header-item" id="notificationDropdown">

      <button type="button" class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle" id="page-header-notifications-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-haspopup="true" aria-expanded="true" @click="AbrirDropdown()">
        <i class="bx bx-bell fs-22"></i>
        <span class="position-absolute topbar-badge fs-10 translate-middle badge rounded-pill bg-danger" v-if="cantidadSinLeer > 0" >{{ cantidadSinLeer }}
          <span class="visually-hidden"></span>
        </span>
      </button>

      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0" aria-labelledby="page-header-notifications-dropdown" style="position: absolute; inset: 0px 0px auto auto; margin: 0px; transform: translate3d(0px, 57.7778px, 0px); width: 400px" data-popper-placement="bottom-end">
        <div class="dropdown-head bg-primary rounded-top">
          <div class="p-3">
            <div class="row align-items-center">
              <div class="col">
                <h6 class="m-0 fs-16 fw-semibold text-white"> Notificaciones </h6>
              </div>
              <div class="col-auto dropdown-tabs">
                <span class="badge bg-light text-body fs-13" @click="ObtenerNotificacionesUsuario()">{{ cantidadSinLeer }} Nuevos</span>
              </div>
            </div>
          </div>
          <div class="px-2 pt-2">
            <ul class="nav nav-tabs dropdown-tabs nav-tabs-custom" data-dropdown-tabs="true" id="notificationItemsTab" role="tablist">
              <li class="nav-item waves-effect waves-light" role="presentation">
                <a class="nav-link" :class="[ tipoNotificacion == 'todo' ? 'active' : '' ]" @click="ObtenerNotificacionesUsuario('todo')"> Todo ({{ cantidadSinLeer }}) </a>
              </li>
              <li class="nav-item waves-effect waves-light" role="presentation">
                <a class="nav-link" :class="[ tipoNotificacion == 'seguimiento' ? 'active' : '' ]" @click="ObtenerNotificacionesUsuario('seguimiento')"> Seguimientos</a>
              </li>
              <li class="nav-item waves-effect waves-light" role="presentation">
                <a class="nav-link" :class="[ tipoNotificacion == 'alerta' ? 'active' : '' ]" @click="ObtenerNotificacionesUsuario('alerta')"> Alertas</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="tab-content position-relative">
          <div class="tab-pane fade show active py-2 ps-2">
            <div data-simplebar="init" style="max-height: 300px;" class="pe-2 simplebar-scrollable-y">
              <div class="simplebar-wrapper" style="margin: 0px -8px 0px 0px;">
                <div class="simplebar-height-auto-observer-wrapper">
                  <div class="simplebar-height-auto-observer"></div>
                </div>
                <div class="simplebar-mask">
                  <div class="simplebar-offset" style="right: 0px; bottom: 0px;">
                    <div class="simplebar-content-wrapper" tabindex="0" role="region" aria-label="scrollable content" style="height: auto; overflow: hidden scroll;">
                      <div class="simplebar-content" style="padding: 0px 8px 0px 0px;">


                        <div class="text-reset notification-item d-block dropdown-item position-relative" :class="[ notificacion.read_at == null ? 'alert-primary alert-border-left' : '' ]" v-for="notificacion in notificaciones" @click="MostrarRegistro(notificacion.id, notificacion.data.id_registro)">
                          <div class="d-flex">
                            <div class="avatar-xs me-3 flex-shrink-0">
                              <span class="avatar-title bg-soft-info text-info rounded-circle fs-16" v-if="notificacion.data.tipo == 'seguimiento'">
                                <i class="bx bx-message-square-dots"></i>
                              </span>
                              <span class="avatar-title bg-soft-danger text-danger rounded-circle fs-16" v-if="notificacion.data.tipo == 'alerta'">
                                <i class="ri  ri-error-warning-line"></i>
                              </span>
                            </div>
                            <div class="flex-grow-1">
                              <a href="#!" class="stretched-link">
                                <h6 class="mt-0 mb-2 lh-base">{{ notificacion.data.mensaje }}</h6>
                              </a>
                              <p class="mb-0 fs-11 fw-medium text-uppercase text-muted">
                                <span>
                                  <i class="mdi mdi-clock-outline"></i> {{ formatDate12hSpanish(notificacion.created_at) }} </span>
                              </p>
                            </div>
                          </div>
                        </div>

                        <!-- <div class="my-3 text-center view-all" style="display: block;">
                          <button type="button" class="btn btn-soft-success waves-effect waves-light">Ver todas  <i class="ri-arrow-right-line align-middle"></i>
                          </button>
                        </div> -->
                      </div>
                    </div>
                  </div>
                </div>
                <div class="simplebar-placeholder" style="width: 312px; height: 512px;"></div>
              </div>
              <div class="simplebar-track simplebar-horizontal" style="visibility: hidden;">
                <div class="simplebar-scrollbar" style="width: 0px; display: none;"></div>
              </div>
              <div class="simplebar-track simplebar-vertical" style="visibility: visible;">
                <div class="simplebar-scrollbar" style="height: 175px; display: block; transform: translate3d(0px, 0px, 0px);"></div>
              </div>
            </div>
          </div>
          
          <div class="notification-actions" id="notification-actions">
            <div class="d-flex text-muted justify-content-center"> Select <div id="select-content" class="text-body fw-semibold px-1">0</div> Result <button type="button" class="btn btn-link link-danger p-0 ms-3" data-bs-toggle="modal" data-bs-target="#removeNotificationModal">Remove</button>
            </div>
          </div>
        </div>
      </div>
      
    </div>
  `,
});
