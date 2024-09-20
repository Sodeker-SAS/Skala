Vue.component("comp-grafica-capacidad-instalada", {
    data: function () {
        return {
            ventas: [],
        };
    },

    methods: {
        InicializarGrafica(){

            var value = 40; // Este es el valor que determinará el color de la gráfica

            var color;
            if (value >= 0 && value <= 30) {
                color = '#7adb75';
            } else if (value >= 31 && value <= 70) {
                color = '#468faf';
            } else if (value >= 71 && value <= 100) {
                color = '#e7735b';
            } 


            var options = {
                series: [value],
                chart: {
                    height: 300,
                    type: 'radialBar',
                },
                plotOptions: {
                    radialBar: {
                        hollow: {
                            size: '70%',
                        }
                    },
                },
                colors: [color], 
                labels: ['Capacidad Planta'],
            };
            
            var chart = new ApexCharts(document.querySelector("#chart-capacidad-instalada"), options);
            chart.render();
        },

        TraerValoresGraficaCapacidadInstalada() {
            const registro = {
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin
            }

            vue_global.ajax_peticion("TraerValoresGraficaCapacidadInstalada", registro, [
                (respuesta) => {
                    this.ventas = respuesta.ventas;
                }
            ])

        },

        
    },

    computed: {
    },

    props: [
        "tipoUser", "rangoFechas"
    ],

    mounted() {
        this.InicializarGrafica();
    },


    template: /* vue-html */ `
        <div class="row">
            <div id="chart-capacidad-instalada"></div>
        </div>
    `});
