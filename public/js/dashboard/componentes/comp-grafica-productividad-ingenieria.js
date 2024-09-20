Vue.component("comp-grafica-productividad-ingenieria", {
    data: function () {
        return {
            
        };
    },

    methods: {
        InicializarGrafica(categories, data){

            var options = {
                series: [{
                name: 'Productividad',
                data: data
            }],

                chart: {
                height: 400,
                type: 'area',
                toolbar: {
                    show: false  // Oculta la barra de herramientas
                },
            },

            dataLabels: {
                enabled: false
            },

            stroke: {
                curve: 'smooth',
                width: 2
            },

            fill : {
                colors: ['#89c2d9']
            },

            colors:['#89c2d9'],

            xaxis: {
                type: 'text',
                categories: categories
            },

            yaxis: {
                labels: {
                    formatter: function (value) {
                        return value + ' M';
                    }
                }
            }
            };
    
            var chart = new ApexCharts(document.querySelector("#chart"), options);
            chart.render();
        },

        TraerValoresGraficaProductividadIngenieria(){
            const registro = {
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin,
            }

            vue_global.ajax_peticion("TraerValoresGraficaProductividadIngenieria", registro, [
                (respuesta) => {
                    
                    const meses = {
                        '1': 'Ene',
                        '2': 'Feb',
                        '3': 'Mar',
                        '4': 'Abr',
                        '5': 'May',
                        '6': 'Jun',
                        '7': 'Jul',
                        '8': 'Ago',
                        '9': 'Sep',
                        '10': 'Oct',
                        '11': 'Nov',
                        '12': 'Dic'
                    };

                    const mesesGrafica = Object.keys(respuesta.RegistrosPorMes).map(clave => meses[clave]);
                    // const totalGrafica = Object.values(respuesta.RegistrosPorMes);
                    const totalGrafica = Object.values(respuesta.RegistrosPorMes).map(valor => Math.round((valor / 1000000) * 10) / 10);

                    this.InicializarGrafica(mesesGrafica, totalGrafica);
                }

            ])
        }
    },

    computed: {

    },

    props: [
        "tipoUser", "rangoFechas"
    ],

    mounted() {
        this.TraerValoresGraficaProductividadIngenieria();
    },


    template: /* vue-html */ ` 
    <div class="row">
        <div id="chart"></div>
    </div>
`,
});
