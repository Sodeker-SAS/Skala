Vue.component("comp-cotizacion-detalles-costos-item", {
  name: "comp-cotizacion-detalles-costos-item",
  data: function () {
    return {
      registro: {
        "vlr_unit_ventaneria": 0.00,
        "vlr_total_ventaneria": 0.00,
        "vlr_unit_perfiles": 0.00,
        "vlr_total_perfiles": 0.00,
        "vlr_unit_accesorios": 0.00,
        "vlr_total_accesorios": 0.00,
        "vlr_unit_vidrios": 0.00,
        "vlr_total_vidrios": 0.00,
        "vlr_unitario_materiales": 0.00,
        "vlr_total_materiales": 0.00,
        'porcentaje_ventaneria_materiales' : 0.00,
        'porcentaje_perfiles_materiales' : 0.00,
        'porcentaje_accesorios_materiales' : 0.00,
        'porcentaje_vidrios_materiales' : 0.00,
        "vlr_unit_mano_obra_ensamble": 0.00,
        "vlr_total_mano_obra_ensamble": 0.00,
        "vlr_unit_mano_obra_instalacion": 0.00,
        "vlr_total_mano_obra_instalacion": 0.00,
        "vlr_unit_costo_neto": 0.00,
        "vlr_total_costo_neto": 0.00,
        'porcentaje_mano_obra_ensamble_costo_neto' : 0.00,
        'porcentaje_mano_obra_instalacion_costo_neto': 0.00,
        "porcentaje_gastos_generales": 0.00,
        "vlr_unit_gastos_generales": 0.00,
        "vlr_total_gastos_generales": 0.00,
        "vlr_unit_costo_industrial": 0.00,
        "vlr_total_costo_industrial": 0.00,
        "porcentaje_comision": 0.00,
        "vlr_unit_comision": 0.00,
        "vlr_total_comision": 0.00,
        "sub_total_1_unit": 0.00,
        "sub_total_1_total": 0.00,
        "porcentaje_aiu": 0.00,
        "vlr_unit_aiu": 0.00,
        "vlr_total_aiu": 0.00,
        "porcentaje_viaticos_fijos": 0.00,
        "vlr_unit_viatico": 0.00,
        "vlr_total_viatico": 0.00,
        "porcentaje_incremento": 0.00,
        "vlr_unit_incremento": 0.00,
        "vlr_total_incremento": 0.00,
        "sub_total_2_unit": 0.00,
        "sub_total_2_total": 0.00,
        "porcentaje_iva": 0.00,
        "aplica_sobre": "",
        "vlr_unit_iva": 0.00,
        "vlr_total_iva": 0.00,
        "vlr_unit": 0.00,
        "vlr_total": 0.00
      }
    };
  },

  methods: {
    formatear_numeros(numero) {
      return vue_global.formatear_numeros(numero);
    },

    ObtenerCostosItemCotizacion() {
      const registro = {
        idItemCotizacion: this.idItemCotizacion
      };

      vue_global.ajax_peticion("ObtenerCostosItemCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            const datos = respuesta; // ajustar según venga en tu API

            // Para cada clave de `this.registro`, si está en `datos`, la sobrescribimos.
            Object.keys(this.registro).forEach(key => {
              if (datos.hasOwnProperty(key)) {
                // Aseguramos que sea número (o lo que necesites)
                this.registro[key] = datos[key];
              }
            });
          }

          
        }
      ])
    },

    ObtenerCostosTotalesCotizacion() {
      const registro = {
        idCotizacion: this.idCotizacion
      };

      vue_global.ajax_peticion("ObtenerCostosTotalesCotizacion", registro, [
        (respuesta) => {
          if (respuesta.status == 'success') {
            const datos = respuesta; // ajustar según venga en tu API

            // Para cada clave de `this.registro`, si está en `datos`, la sobrescribimos.
            Object.keys(this.registro).forEach(key => {
              if (datos.hasOwnProperty(key)) {
                // Aseguramos que sea número (o lo que necesites)
                this.registro[key] = datos[key];
              }
            });
          }

          
        }
      ])
    }
  },
  computed: {},
  watch: {},  
  props: [
    "idItemCotizacion",
    "idCotizacion",
    "mostrarInfoItem",
    "infoItem",
  ],
  mounted() {
    this.ObtenerCostosItemCotizacion();
  },
  template: /* vue-html */ `
  <div class="table-responsive table-card p-3">
    <table class="table table-borderless table-sm table-centered align-middle table-nowrap table-hover mb-1">
      <thead class="text-muted border-dashed border border-start-0 border-end-0 bg-light-subtle">
        <tr>
          <th>Parámetro</th>
          <th class="text-center">% Parám</th>
          <th class="text-end">Valor unitario</th>
          <th class="text-end">Valor total</th>
          <th class="text-center">% Inc</th>
        </tr>
      </thead>
      <tbody class="border-0">
        <tr>
          <td>VENTANERIA</td>
          <td class="text-center">
            <span v-if="registro.aplica_sobre == 'utilidad'">
              IVA {{ registro.porcentaje_iva }} %
            </span>
          </td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_ventaneria) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_ventaneria) }}</td>
          <td class="text-center">{{ formatear_numeros(registro.porcentaje_ventaneria_materiales) }} %</td>
        </tr>
        <tr>
          <td>PERFILES</td>
          <td class="text-center">
            <span v-if="registro.aplica_sobre == 'utilidad'">
              IVA {{ registro.porcentaje_iva }} %
            </span>
          </td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_perfiles) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_perfiles) }}</td>
          <td class="text-center">{{ formatear_numeros(registro.porcentaje_perfiles_materiales) }} %</td>
        </tr>
        <tr>
          <td>ACCESORIOS</td>
          <td class="text-center">
            <span v-if="registro.aplica_sobre == 'utilidad'">
              IVA {{ registro.porcentaje_iva }} %
            </span>
          </td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_accesorios) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_accesorios) }}</td>
          <td class="text-center">{{ formatear_numeros(registro.porcentaje_accesorios_materiales) }} %</td>
        </tr>
        <tr>
          <td>VIDRIOS</td>
          <td class="text-center">
            <span v-if="registro.aplica_sobre == 'utilidad'">
              IVA {{ registro.porcentaje_iva }} %
            </span>
          </td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_vidrios) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_vidrios) }}</td>
          <td class="text-center">{{ formatear_numeros(registro.porcentaje_vidrios_materiales) }} %</td>
        </tr>
        <tr class="table-active">
          <td>
            <b>TOT. MATERIALES</b>
          </td>
          <td></td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.vlr_unitario_materiales) }}</b>
          </td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.vlr_total_materiales) }}</b>
          </td>
          <td class="text-center">{{ formatear_numeros(registro.porcentaje_ventaneria_materiales + registro.porcentaje_perfiles_materiales + registro.porcentaje_accesorios_materiales + registro.porcentaje_vidrios_materiales) }} %</td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td>MO ENSAMBLE</td>
          <td></td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_mano_obra_ensamble) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_mano_obra_ensamble) }}</td>
          <td class="text-center">{{ formatear_numeros(registro.porcentaje_mano_obra_ensamble_costo_neto) }} %</td>
        </tr>
        <tr>
          <td>MO INSTALACION</td>
          <td></td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_mano_obra_instalacion) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_mano_obra_instalacion) }}</td>
          <td class="text-center">{{ formatear_numeros(registro.porcentaje_mano_obra_instalacion_costo_neto) }} %</td>
        </tr>
        <tr>
          <td>COSTO NETO</td>
          <td></td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_costo_neto) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_costo_neto) }}</td>
          <td></td>
        </tr>
        <tr>
          <td>GASTOS GENERALES</td>
          <td class="text-center">{{ registro.porcentaje_gastos_generales }} %</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_gastos_generales) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_gastos_generales) }}</td>
          <td></td>
        </tr>
        <tr>
          <td>COSTO INDUSTRIAL</td>
          <td></td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_costo_industrial) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_costo_industrial) }}</td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td>COMISIÓN</td>
          <td class="text-center">{{ registro.porcentaje_comision }}%</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_comision) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_comision) }}</td>
          <td></td>
        </tr>
        <tr class="table-active">
          <td>
            <b>TOTAL 1</b>
          </td>
          <td></td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.sub_total_1_unit) }}</b>
          </td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.sub_total_1_total) }}</b>
          </td>
          <td></td>
        </tr>
        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>
        <tr>
          <td>AIU</td>
          <td class="text-center">{{ registro.porcentaje_aiu }}%</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_aiu) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_aiu) }}</td>
          <td></td>
        </tr>
        <tr>
          <td>VIATICO</td>
          <td class="text-center">{{ registro.porcentaje_viaticos_fijos }}%</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_viatico) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_viatico) }}</td>
          <td></td>
        </tr>
        <tr>
          <td>INCREMENTO</td>
          <td class="text-center">{{ registro.porcentaje_incremento }}%</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_incremento) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_incremento) }}</td>
          <td></td>
        </tr>

        <tr class="table-active">
          <td>
            <b>TOTAL 2</b>
          </td>
          <td></td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.sub_total_2_unit) }}</b>
          </td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.sub_total_2_total) }}</b>
          </td>
          <td></td>
        </tr>

        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>

        <tr>
          <td class="text-uppercase">IVA {{registro.aplica_sobre}}</td>
          <td class="text-center">{{ registro.porcentaje_iva }} %</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_unit_iva) }}</td>
          <td class="text-end">{{ formatear_numeros(registro.vlr_total_iva) }}</td>
          <td></td>
        </tr>

        <tr>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
          <td></td>
        </tr>

        <tr class="table-active">
          <td>
            <b>TOTAL CON IVA</b>
          </td>
          <td></td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.vlr_unit) }}</b>
          </td>
          <td class="text-end">
            <b>{{ formatear_numeros(registro.vlr_total) }}</b>
          </td>
          <td></td>
        </tr>


      </tbody>
    </table>
  </div>
  `,
});
