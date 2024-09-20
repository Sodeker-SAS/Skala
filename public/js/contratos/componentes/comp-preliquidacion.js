Vue.component("comp-preliquidacion", {
    data: function () {
        return {
            codigoObra: "",
            preliquidacion: [],
            radicados: [],
        };
    },
    methods: {
        ObtenerPreliquidacion(){
            var registro = {
                idContrato: vue_contratos.registro.id
            }

            vue_global.ajax_peticion("ObtenerPreliquidacion", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.preliquidacion = respuesta.preliquidacion;
                    }
                },
            ]);
        },

        FormatoNumero(numero){
            return vue_global.formatear_numeros(numero);
        },

        ImprimirPreliquidacion(){
            window.print();
        },

        VolverMain(){
            vue_contratos.mostrarPreliquidacion = false;
            $("#pagina_principal").css("display", "");
        },
        MostrarRadicadosXItems(idContratoLine){
            console.log(idContratoLine);
            let registro = {
                "idContratoLine": idContratoLine
            }
            this.radicados = [];
            vue_global.ajax_peticion("MostrarRadicadosXItems", registro, [
                (respuesta) => {
                    this.radicados = respuesta.radicados;
                    $("#modal_ver_radicados").modal("show");
                }
            ]);
        },
        MostrarRadicado(id, accion, estado) {
            // Llamar a tu función AJAX con el ID
            // this.$root.idCompartido = id;
            window.localStorage.setItem("idCompartido", id);
            // window.location.href = `/radicacion`;
            this.$nextTick(() => {
                console.log(estado.toString());
                window.open("/radicacion", "_blank");
            });
        },
    },
    computed: {
    },
    props: [
        "tipoUser"
    ],
    mounted() {
        setTimeout(() => {
            this.ObtenerPreliquidacion();

            this.codigoObra = vue_contratos.registro.radicado;

        }, 1000);
    },
    template: /*vue-html*/`
        <div>

            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <div class="" style="float: left">
                            <button class="btn btn-sm mt-1" @click="VolverMain()">
                                <i class=" bx bx-chevron-left" style="font-size: 20px; padding: 0%;"></i>
                            </button>
                        </div>
                        <h3 class="card-title mb-0 flex-grow-1">Resumen obra  <span v-text="' ' + codigoObra"></span></h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-soft-success text-success" @click="ImprimirPreliquidacion()">
                                    <i class="mdi mdi-printer fs-16"></i>&nbsp;
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body border-bottom-dashed border-bottom">
                    <table class="table table-bordered table-nowrap table-sm table-hover">
                        <thead>
                            <tr>
                                <th scope="col">Item</th>
                                <th scope="col">Referencia</th>
                                <th scope="col">Cantidad Contratada</th>
                                <th scope="col">Área Contratada</th>
                                <th scope="col">Cantidad Radicada</th>
                                <th scope="col">Área Radicada</th>
                                <th scope="col" v-show="tipoUser=='admin' || tipoUser=='asistentecomercial'">Área Real Radicada</th>
                                <th scope="col">Valor Total</th>
                                <th scope="col">Tipo Liq.</th>
                                <th scope="col">Tipo rad.</th>
                                <th scope="col">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="item in preliquidacion">
                                <td class="px-2" >
                                    <strong :class="{
                                        'text-info': item.estado == 1, 
                                        'text-danger': item.estado == 0
                                        }" v-text="item.item"></strong>
                                </td>
                                <td v-text="item.referenciaItem"></td>
                                <td v-text="FormatoNumero(item.cantidadContratada)"></td>
                                <td v-text="FormatoNumero(item.areaContratada)"></td>
                                <td v-text="FormatoNumero(item.totalCantidadRadicada)"></td>
                                <td v-text="FormatoNumero(item.totalAreaRadicada)"></td>
                                <td v-text="FormatoNumero(item.areaRealRadicada)" v-show="tipoUser=='admin' || tipoUser=='asistentecomercial'"></td>
                                <td v-text="FormatoNumero(item.valorTotal)"></td>
                                <td v-if="item.tipoLiquidacion==1">$/m2 </td>
                                <td v-else-if="item.tipoLiquidacion==2">$/Unit</td>
                                <td v-else>N/A</td>
                                <td v-if="item.radicacion_metro_cuadrado==1">M2</td>
                                <td v-else>Cant.</td>
                                <td style="text-align:center;">
                                    <a title="Ver Radicados" class="link-primary" style="margin-inline: 5px; cursor: pointer;" @click="MostrarRadicadosXItems(item.idContratoLine)"><i class=" ri-file-transfer-line align-middle fs-16"></i></a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal fade" id="modal_ver_radicados" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalgridLabel">Radicados</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <table class="table table-hover table-sm nowrap dataTable mb-0 table-striped" id="table_radicados">
                                <thead class="text-muted table-lightel table-hover">
                                    <tr>
                                        <th>Código</th>
                                        <th>Fecha</th>
                                        <th>Tipo</th>
                                        <th class="text-end mx-4">Valor</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    <tr v-for="item in radicados" @click="MostrarRadicado(item.id,'ver',item.estado)" style="cursor: pointer">
                                        <td>
                                            <strong class="text-info" v-text="item.consecutivo"></strong>
                                        </td>
                                        <td v-text="item.fecha"></td>

                                        <td class="text-uppercase text-success" v-if="item.idTipo == 1">Fabricación</td>
                                        <td class="text-uppercase text-warning" v-if="item.idTipo == 2">Requisición</td>
                                        <td class="text-uppercase text-danger" v-if="item.idTipo == 3">Reposición</td>
                                        <td class="text-uppercase text-info" v-if="item.idTipo == 4">Suministros</td>
                                        <td class="text-uppercase text-primary" v-if="item.idTipo == 5">Mantenimiento</td>

                                        <td style="max-width: 50px">
                                            <strong class="d-flex justify-content-end" v-text="FormatoNumero(item.valor_radicado_total)"></strong>
                                        </td>
                                        <td style="max-width: 50px">
                                            <span class="badge bg-soft-warning text-warning" v-if="item.estado == 0">PENDIENTE</span>
                                            <span class="badge bg-soft-success text-success" v-if="item.estado == 1">OK TÉCNICO</span>
                                            <span class="badge bg-soft-secondary text-secondary" v-if="item.estado == 4">OK INGENIERIA</span>
                                            <span class="badge bg-soft-info text-info" v-if="item.estado == 5">OK COMERCIAL</span>
                                            <span class="badge bg-soft-danger text-danger" v-if="item.estado == 6">ANULADO</span>
                                            <span class="badge bg-soft-info text-info" v-if="(item.estado == 2 || item.estado == 7 || item.estado == 8)">EN INGENIERÍA</span>
                                            <span class="badge bg-soft-primary text-primary" v-if="item.estado == 9">EN PLANTA</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `,
});
