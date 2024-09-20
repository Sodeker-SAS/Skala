Vue.component("comp-grafica-barras", {
    data: function () {
        return {
            
        };
    },

    methods: {
        InicializarGrafica(){
            
            var colors = ['#1c396a', '#2c7da0', '#89c2d9'];

            var options = {
                series: [{
                    data: [21, 22, 10]
                }],
                chart: {
                    height: 350,
                    type: 'bar',
                    events: {
                        click: function() {
                            console.log('click');
                        }
                    },
                    toolbar: {
                        show: false  // Oculta la barra de herramientas
                    },
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        columnWidth: '45%',
                        distributed: true,
                    }
                },
                dataLabels: {
                    enabled: false
                },
                legend: {
                    show: false
                }, 
                xaxis: {
                    categories: ['Contratado', 'Radicado', 'Pendiente'],
                    labels: {
                        style: {
                            colors: colors,
                            fontSize: '12px'
                        }
                    }
                }
            }
    
            var chart = new ApexCharts(document.querySelector("#chart2"), options);
            chart.render();
        
        },

        TraerValoresGraficaBarrasContratos(){
            const registro = {
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin
            };
            
            vue_global.ajax_peticion("TraerValoresGraficaBarrasContratos", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        this.InicializarGrafica();
                    }
                }
            ]);
        }
    
    
    },

    computed: {

    },

    props: [
        "tipoUser", "rangoFechas"
    ],

    mounted() {
        this.TraerValoresGraficaBarrasContratos();
    },


    template: /* vue-html */ ` 
    <div>

        <div class="row">
            <div class="col-4">
                <div id="chart2"></div>
            </div>

            <div class="col-8">
                <div class="row my-3">
                    <ul class="list-inline main-chart text-center">
                        <li class="list-inline-item chart-border-left me-0 border-0">
                            <h5>$1.599 M <span class="text-muted d-inline-block fs-13 align-middle ms-2">Contratado</span></h5>
                        </li>
                        <li class="list-inline-item chart-border-left me-0">
                            <h5>$250,6 M<span class="text-muted d-inline-block fs-13 align-middle ms-2">Radicado</span>
                            </h5>
                        </li>
                        <li class="list-inline-item chart-border-left me-0">
                        <h5>$250,6 M<span class="text-muted d-inline-block fs-13 align-middle ms-2">Pendiente</span>
                        </h5>
                        </li>
                    </ul>                                                     
                </div>
                <div class="table-responsive table-card mt-3">
                    <table class="table table-centered table-hover align-middle table-nowrap mb-0">
                        <tbody>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div>
                                            <h5 class="fs-14 my-1 fw-medium">
                                                <a href="apps-ecommerce-seller-details.html" class="text-reset">Contratado</a>
                                            </h5>
                                            <span class="text-muted">$1.873.028.315,00</span>
                                        </div>
                                    </div>
                                </td>
                                <!--<td>
                                    <span class="text-muted">Bags and Wallets</span>
                                </td>-->
                                <td>
                                    <p class="mb-0">8547</p>
                                    <span class="text-primary">Área</span>
                                </td>
                                <td>
                                    <p class="mb-0">UNITIZ_3PLUS</p>
                                    <span class="text-primary">Sistema predominante</span>
                                </td>
                                <td>
                                    <h5 class="fs-14 mb-0">32%<i class="ri-bar-chart-fill text-success fs-16 align-middle ms-2"></i></h5>
                                </td>

                                <td>
                                    <h5 class="fs-14 mb-0"><i class="ri-arrow-right-s-line text-primary fs-16 align-middle ms-2"></i></h5>
                                </td>
                            </tr><!-- end -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1">
                                            <h5 class="fs-14 my-1 fw-medium"><a href="apps-ecommerce-seller-details.html" class="text-reset">Radicado</a></h5>
                                            <span class="text-muted">$3.208.304.977,00</span>
                                        </div>
                                    </div>
                                </td>
                                <!--<td>
                                    <span class="text-muted">Watches</span>
                                </td>-->
                                <td>
                                    <p class="mb-0">895</p>
                                    <span class="text-primary">Área</span>
                                </td>
                                <td>
                                    <p class="mb-0">MILANO_PLUS</p>
                                    <span class="text-primary">Sistema predominante</span>
                                </td>
                                <td>
                                    <h5 class="fs-14 mb-0">79%<i class="ri-bar-chart-fill text-success fs-16 align-middle ms-2"></i></h5>
                                </td>

                                <td>
                                    <h5 class="fs-14 mb-0"><i class="ri-arrow-right-s-line text-primary fs-16 align-middle ms-2"></i></h5>
                                </td>
                            </tr><!-- end -->
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-gow-1">
                                            <h5 class="fs-14 my-1 fw-medium"><a href="apps-ecommerce-seller-details.html" class="text-reset">Pendiente</a></h5>
                                            <span class="text-muted">$470.611.130,00</span>
                                        </div>
                                    </div>
                                </td>
                                <!--<td>
                                    <span class="text-muted">Bike Accessories</span>
                                </td>-->
                                <td>
                                    <p class="mb-0">3470</p>
                                    <span class="text-primary">Área</span>
                                </td>
                                <td>
                                    <p class="mb-0">TORINO</p>
                                    <span class="text-primary">Sistema predominante</span>
                                </td>
                                <td>
                                    <h5 class="fs-14 mb-0">90%<i class="ri-bar-chart-fill text-success fs-16 align-middle ms-2"></i></h5>
                                </td>

                                <td>
                                    <span class="fs-14 mb-0"><i class="ri-arrow-right-s-line text-primary fs-16 align-middle ms-2"></i></span>
                                </td>
                            </tr><!-- end -->
                        </tbody>
                    </table><!-- end table -->
                </div>
            </div>
        </div>

    </div>
`,});

