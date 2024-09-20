
Vue.component("comp-indicadores-admin", {
    data: function () {
        return {
            indicadores: {
                TotalContratosArketipo: 0,
                TotalContratosInstitucional: 0,
                TotalContratosPostVenta: 0,
                TotalContratosVivienda: 0,
            },

            contratos: [],
        };
    },

    methods: {
        TraerValoresIndicadores(){
            const registro = {
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin,
            }

            vue_global.ajax_peticion("TraerValoresIndicadores", registro, [
                (respuesta) => {
                    this.indicadores.TotalContratosArketipo = vue_global.formatear_numeros(respuesta.TotalContratosArketipo);
                    this.indicadores.TotalContratosInstitucional = vue_global.formatear_numeros(respuesta.TotalContratosInstitucional);
                    this.indicadores.TotalContratosPostVenta = vue_global.formatear_numeros(respuesta.TotalContratosPostVenta);
                    this.indicadores.TotalContratosVivienda = vue_global.formatear_numeros(respuesta.TotalContratosVivienda);
                }

            ])
        },

        ListarContratosIndicadores(linea) {
            const registro = {
                linea: linea,
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin,
            }

            vue_global.ajax_peticion("ListarContratosIndicadores", registro, [
                (respuesta) => {
                    this.contratos = respuesta.contratos;
                    $("#modal_contratos").modal("show");
                }

            ])
        },

        FormatoNumeros(numero) {
            return vue_global.formatear_numeros(numero);
        }

        

        
    },

    computed: {
    },

    props: [
        "tipoUser", "rangoFechas"
    ],

    mounted() {
        this.TraerValoresIndicadores();
    },


    template: /* vue-html */ ` 

    <div>
        <div class="modal fade" id="modal_contratos" tabindex="-1" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
            <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Contratos</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-hover table-sm nowrap dataTable mb-0 table-striped" id="table_radicados">
                            <thead class="text-muted table-lightel table-hover">
                                <tr>
                                    <th>Código</th>
                                    <th>Fecha</th>
                                    <th>Proyecto</th>
                                    <th>Cliente</th>
                                    <th>Valor</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                <tr v-for="item in contratos" style="cursor: pointer">
                                    <td>
                                        <span class="text-info" v-if="item.consecutivo == null">Sin código</span>
                                        <strong class="text-info" v-text="item.consecutivo"></strong>
                                    </td>
                                    <td v-text="item.fecha"></td>
                                    <td class="text-uppercase" v-text="item.nombre_obra"></td>
                                    <td class="text-uppercase">
                                        <span v-if="item.razon_social != null" v-text="item.razon_social"></span>
                                        <span v-else v-text="item.apellidos + ' ' + item.nombres"></span>
                                    </td>

                                    <td style="max-width: 50px">
                                        <strong class="d-flex justify-content-end" v-text="FormatoNumeros(item.valorContrato)"></strong>
                                    </td>
                                    <td style="max-width: 50px">
                                        <span class="badge badge-soft-danger" v-if="item.estado=='ANULADO'">ANULADO</span>
                                        <span class="badge badge-soft-dark" v-else-if="item.estado=='FINALIZADO'">FINALIZADO</span>
                                        <span class="badge badge-soft-info" v-else-if="item.estado=='CREADO' && item.ok_contratacion != 1 && item.ok_juridica != 1">CREADO</span>
                                        <span class="badge badge-soft-warning" v-else-if="item.ok_contratacion == 1 && item.ok_juridica != 1 && item.estado != 'RADICADO'">PENDIENTE</span>
                                        <span class="badge badge-soft-primary" v-else-if="item.ok_contratacion == 1 && item.ok_juridica == 1 && item.estado != 'RADICADO'">VERIFICADO</span>
                                        <span class="badge badge-soft-success" v-else-if="item.estado=='RADICADO'">APROBADO</span>
                                        <span class="badge badge-soft-" v-else></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-light" id="close-modal" data-bs-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">

            

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate" @click="ListarContratosIndicadores(1)">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-primary rounded-circle shadow fs-3">
                                    <i class="ri-money-dollar-circle-fill align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                    Total Vivienda</p>
                                <h4 class=" mb-0">$<span class="counter-value" data-target="2390.68" v-text="indicadores.TotalContratosVivienda"></span></h4>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate" @click="ListarContratosIndicadores(3)">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-info rounded-circle shadow fs-3">
                                    <i class="ri-money-dollar-circle-fill align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                    Total Institucional</p>
                                <h4 class=" mb-0">$<span class="counter-value" data-target="2390.68" v-text="indicadores.TotalContratosInstitucional"></span></h4>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate" @click="ListarContratosIndicadores(2)">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-success rounded-circle shadow fs-3">
                                    <i class="ri-money-dollar-circle-fill align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                    Total Arketipo</p>
                                <h4 class=" mb-0">$<span class="counter-value" data-target="2390.68" v-text="indicadores.TotalContratosArketipo"></span></h4>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-animate" @click="ListarContratosIndicadores('postventa')">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm flex-shrink-0">
                                <span class="avatar-title bg-light text-secondary rounded-circle shadow fs-3">
                                    <i class="ri-money-dollar-circle-fill align-middle"></i>
                                </span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <p class="text-uppercase fw-semibold fs-12 text-muted mb-1">
                                    Total PostVenta</p>
                                <h4 class=" mb-0">$<span class="counter-value" data-target="2390.68" v-text="indicadores.TotalContratosPostVenta"></span></h4>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
`,
});
