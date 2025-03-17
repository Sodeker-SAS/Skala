Vue.component("comp-registro-calidad", {
  inject: ["cambiarEstadoOrden", "ListarBaseOrdenesProduccionDetallado"],
  data: function () {
    return {
      inputDisabled: false,
      registro: {
        revisadoPor: "",
        fechaRevision: "",
        codigoSupervisor: "",
        marcaBodega: false,
        ubicacion: "",
        observaciones: "",
      },
      informacionObtenida: false,
      actualizar: 0,
    };
  },
  methods: {
    configurarFlatpickr() {
      $(".flatpickr" + this.orden.id).flatpickr(
        vue_global.configurarFlatpickr()
      );
      $("#sel_revisado_por_calidad" + this.orden.id).select2();
    },

    cambiarEstadoAcordeon() {
      // ? Si el acordeon no ha sido abierto, traer la información del registro de pintura
      // ? para mostrarla en el formulario, Solo permite traer la información una vez
      if (!this.informacionObtenida) {
        this.MostrarCalidad();
        // ? Cambiar el estado del acordeon, para no permitir traer la información más de una vez
        this.informacionObtenida = true;
      }
    },

    MostrarCalidad() {
      if (this.ordenesSeleccionadas.length == 0) {
        const registro = {
          idOrdenProduccion: this.orden.id,
        };
        vue_global.ajax_peticion("MostrarCalidad", registro, [
          (respuesta) => {
            if (respuesta.Tipo == "success") {
              // this.registro.revisadoPor = respuesta.registroCalidad.revisado_por_calidad;
              this.registro.fechaRevision =
                respuesta.registroCalidad.fecha_revision_calidad;
              this.registro.codigoSupervisor =
                respuesta.registroCalidad.codigo_supervisor_calidad;
              this.registro.marcaBodega =
                respuesta.registroCalidad.marca_bodega_calidad == 1
                  ? true
                  : false;
              this.registro.ubicacion =
                respuesta.registroCalidad.ubicacion_calidad;
              this.registro.observaciones =
                respuesta.registroCalidad.observaciones_calidad;
              this.orden.estado_calidad =
                respuesta.registroCalidad.estado_calidad;
              this.registro.revisadoPor =
                respuesta.registroCalidad.revisado_por_calidad.split(",");

              this.$nextTick(() => {
                $("#sel_revisado_por_calidad" + this.orden.id)
                  .val(this.registro.revisadoPor)
                  .trigger("change");
                if (this.registro.fecha != "0000-00-00") {
                  const fecha = flatpickr(
                    "#sel_fecha_revision_calidad" + this.orden.id,
                    vue_global.configurarFlatpickr()
                  );
                  fecha.setDate(this.registro.fechaRevision, true, "Y-m-d");
                }
              });
            }
          },
        ]);
      }
    },

    GuardarCalidad() {
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          denyButton: "btn btn-success ms-1", // Enviar Despacho
          confirmButton: "btn btn-info", // Enviar Silicona
          cancelButton: "btn btn-danger me-2", // Cancelar
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
          title: "!Alerta¡",
          text: "¿Está seguro de guardar y enviar este registro?",
          icon: "warning",
          showCancelButton: true, // Botón de Cancelar
          showDenyButton: true, // Botón de Enviar Silicona
          denyButtonText: "Enviar a Despacho",
          confirmButtonText: "Enviar a Silicona",
          cancelButtonText: "Cancelar",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed || result.isDenied) {
            let actividad = this.orden.actividad;
            if (this.ordenesSeleccionadas.length == 0) {
              if (
                result.isConfirmed &&
                (this.orden.actividad == 1 ||
                  this.orden.actividad == 2 ||
                  this.orden.actividad == 3 ||
                  this.orden.actividad == 4 ||
                  this.orden.actividad == 9)
              ) {
                actividad = 7;
              } else if (
                result.isDenied &&
                (this.orden.actividad == 1 ||
                  this.orden.actividad == 2 ||
                  this.orden.actividad == 3 ||
                  this.orden.actividad == 4 ||
                  this.orden.actividad == 9)
              ) {
                actividad = 6;
              }
            } else {
              this.ordenesSeleccionadas.forEach((orden) => {
                if (
                  orden.actividad > 0 &&
                  (orden.actividad == 1 ||
                    orden.actividad == 2 ||
                    orden.actividad == 3 ||
                    orden.actividad == 4 ||
                    orden.actividad == 9)
                ) {
                  if (result.isConfirmed) {
                    orden.actividad = 7;
                  } else if (result.isDenied) {
                    orden.actividad = 6;
                  }
                  orden.estado_calidad = 2;
                }
              });
            }

            let revisadoPor = this.registro.revisadoPor;
            let fecha = this.registro.fechaRevision;
            let codigoSupervisor = this.registro.codigoSupervisor;
            let ubicacion = this.registro.ubicacion;
            let observaciones = this.registro.observaciones;
            let idOrdenProduccion = this.orden.id;
            let marcaBodega = this.registro.marcaBodega;
            let registro = {
              revisadoPor: revisadoPor,
              fechaRevision: fecha,
              codigoSupervisor: codigoSupervisor,
              marcaBodega: marcaBodega,
              ubicacion: ubicacion,
              observaciones: observaciones,
              idOrdenProduccion: idOrdenProduccion,
              ordenes: this.ordenesSeleccionadas,
              actividad: actividad,
            };
            vue_global.ajax_peticion("GuardarCalidad", registro, [
              (respuesta) => {
                if (respuesta.Tipo == "success") {
                  Swal.fire({
                    icon: "success",
                    title: "Éxito",
                    text: "Se han guardado los cambios",
                    timer: 1500,
                  });
                  if (this.ordenesSeleccionadas.length == 0) {
                    this.orden.estado_calidad = respuesta.estado_calidad;
                    if (
                      this.orden.actividad == 1 ||
                      this.orden.actividad == 2 ||
                      this.orden.actividad == 3 ||
                      this.orden.actividad == 4 ||
                      this.orden.actividad == 9
                    ) {
                      this.orden.actividad = actividad;
                      console.log(actividad);
                    }
                  } else {
                    this.ordenesSeleccionadas.forEach((orden) => {
                      this.cambiarEstadoOrden(
                        "calidad",
                        respuesta.estado_calidad,
                        orden.id,
                        actividad
                      );
                    });
                  }
                  if (respuesta.estado_calidad == 2) {
                    this.inputDisabled = true;
                  } else {
                    this.inputDisabled = false;
                  }
                  this.actualizar = 0;
                } else {
                  Swal.fire({
                    icon: respuesta.Tipo,
                    title: respuesta.titulo,
                    text: respuesta.Respuesta,
                    timer: 1500,
                  });
                  return false;
                }
                vue_base_ordenes_produccion.InicializarComponentes();
              },
            ]);
          }
        });
    },

    EditarCalidad() {
      this.actualizar = 1;
      this.inputDisabled = false;
    },

    CancelarActualizacion() {
      this.actualizar = 0;
      this.MostrarCalidad();
    },

    obtenerLetrasInicialesPalabras(palabra, cantidadLetras) {
      return vue_global.obtenerLetrasInicialesPalabras(palabra, cantidadLetras);
    },
  },
  computed: {
    deshabilitarInputs() {
      return (this.orden.estado_calidad == 2 && this.actualizar == 0);
    },
    obtenerEstado() {
      return this.orden.estado_calidad == 2
        ? "alert-success alert-border-left"
        : "alert-light alert-border-left";
    },
  },
  props: ["orden", "operarios", "tipoUser", "ordenesSeleccionadas"],
  mounted() {
    this.$nextTick(() => {
      this.configurarFlatpickr();
    });

    $("#sel_revisado_por_calidad" + this.orden.id).on("change", () => {
      // Extraer los nombres seleccionados
      let revisadoPor = $("#sel_revisado_por_calidad" + this.orden.id).val();
      if (revisadoPor.length > 0) {
        let operariosSeleccionados = this.operarios.filter((operario) =>
          revisadoPor.includes(operario.id.toString())
        );
        this.registro.revisadoPor = operariosSeleccionados
          .map((operario) => operario.id)
          .join(",");
        this.registro.codigoSupervisor = operariosSeleccionados
          .map((operario) =>
            this.obtenerLetrasInicialesPalabras(operario.name, 2)
          )
          .join(",");
      } else {
        this.registro.revisadoPor = "";
        this.registro.codigoSupervisor = "";
      }
    });
  },
  template: /* vue-html */ `
    <div class="accordion custom-accordionwithicon" :id="'accordionWithicon_calidad' + orden.id">
        <div class="accordion-item shadow" :class="obtenerEstado">
            <h2 class="accordion-header" :id="'accordionwithicon_calidad'+ orden.id">
                <button :id="'btn_calidad' + orden.id" class="accordion-button collapsed" type="button" data-bs-toggle="collapse" :data-bs-target="'#accor_icon_calidad'+ orden.id" aria-expanded="false" :aria-controls="'accor_icon_calidad'+ orden.id"  @click="cambiarEstadoAcordeon()">
                    <i class="ri-checkbox-circle-line fs-16"></i>&nbsp;Calidad
                </button>
            </h2>
            <div :id="'accor_icon_calidad'+ orden.id" class="accordion-collapse collapse" :aria-labelledby="'accordionwithicon_calidad'+ orden.id" :data-bs-parent="'#accordionWithicon_calidad'+ orden.id">
                <div class=" px-0 pt-0 accordion-body">
                    <div class="m-2">
                        <div class="row">
                            <div class="col-12 mb-3">
                                <!--<label for="" class="form-label">Revisado por</label>
                                <select class="form-select" :id="'sel_revisado_por_calidad'+ orden.id" v-model="registro.revisadoPor" :disabled="deshabilitarInputs">
                                    <option value="0">Seleccione...</option>
                                    <option v-for="operario in operarios" :value="operario.id">{{ operario.name }}</option>
                                </select>-->
                                <label for="" class="form-label">Revisado por</label>
                                <div class="input-group bootstrap-touchspin bootstrap-touchspin-injected">
                                    <select :id="'sel_revisado_por_calidad' + orden.id"  
                                        class="select2edit form-control custom-select" 
                                        :class="'select2' + orden.id" 
                                        name="states[]" 
                                        multiple="multiple" 
                                        :disabled="deshabilitarInputs">
                                        <option v-for="user in operarios" :value="user.id">
                                            {{ user.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Fecha</label>
                                <div class="input-group">
                                    <input type="text" :id="'sel_fecha_revision_calidad'+ orden.id" class="form-control flatpickr flatpickr-input active" :class="'flatpickr' + orden.id" placeholder="Seleccione Fecha" required="" v-model="registro.fechaRevision" :disabled="deshabilitarInputs">
                                        <span class="input-group-text"><i class="ri-calendar-event-line"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="" class="form-label">Código supervisor</label>
                                <input type="text" :id="'txt_codigo_supervisor_calidad'+ orden.id" class="form-control" placeholder="Código supervisor" required="" v-model="registro.codigoSupervisor" disabled>
                            </div>
                            <div class="col-6 mb-3">
                                <label for="" class="form-label">Marca bodega</label>
                                <div class="form-check form-switch form-switch-lg" dir="ltr">
                                    <input type="checkbox" class="form-check-input" id="customSwitchsizelg" v-model="registro.marcaBodega" :disabled="deshabilitarInputs">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Ubicación</label>
                                <input type="text" :id="'txt_ubicacion_calidad'+ orden.id" class="form-control" placeholder="Ubicación" required="" v-model="registro.ubicacion" :disabled="deshabilitarInputs">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="" class="form-label">Observaciones</label>
                                <textarea class="form-control" :id="'txt_observaciones_calidad'+ orden.id" rows="3" placeholder="Ingrese Observaciones" v-model="registro.observaciones" :disabled="deshabilitarInputs"></textarea>
                            </div>
                        </div>
                    </div>
                    <div>
                </div>
                <div style="text-align: right;" class="me-2">
                    <!--<button class="btn btn-sm btn-soft-danger" v-show="this.orden.estado_calidad == 2 && actualizar == 1 && this.orden.estado_corte != 1 && this.orden.estado_troquelado != 1 && this.orden.estado_ensamble != 1 && this.orden.estado_silicona == null && this.orden.estado_despacho == null" @click="CancelarActualizacion()">Cancelar</button>
                    <button class="btn btn-sm btn-success" v-show="this.orden.estado_calidad == 2 && actualizar == 1 && this.orden.estado_corte != 1 && this.orden.estado_troquelado != 1 && this.orden.estado_ensamble != 1 && this.orden.estado_silicona == null && this.orden.estado_despacho == null" @click="GuardarCalidad()">Actualizar</button>
                    <button class="btn btn-sm btn-soft-primary" v-show="this.orden.estado_calidad == 2 && actualizar != 1 && this.orden.estado_corte != 1 && this.orden.estado_troquelado != 1 && this.orden.estado_ensamble != 1 && this.orden.estado_silicona == null && this.orden.estado_despacho == null" @click="EditarCalidad()">Editar</button>-->
                    <button class="btn btn-sm btn-success" @click="GuardarCalidad()" v-show="this.orden.estado_calidad != 2">Guardar y Enviar</button>
                </div>
            </div>
        </div>
        </div>
    </div>
`,
});
