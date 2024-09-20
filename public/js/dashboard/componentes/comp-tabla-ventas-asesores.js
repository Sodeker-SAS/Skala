Vue.component("comp-tabla-ventas-asesores", {
    data: function () {
        return {
            ventas: [],
        };
    },

    methods: {
        TraerValoresVentaAsesores() {

            const registro = {
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin
            }

            vue_global.ajax_peticion("TraerValoresVentaAsesores", registro , [
                (respuesta) => {
                    this.ventas = respuesta.ValoresVentasAsesores;
                }
            ])
        },

        FormatoFecha(inputDate) {
            // Crear un objeto Date a partir de la fecha de entrada
            let date = new Date(inputDate);
        
            // Crear un array con los nombres de los meses en mayúsculas
            let monthNames = ["ENE", "FEB", "MAR", "ABR", "MAY", "JUN", "JUL", "AGO", "SEP", "OCT", "NOV", "DIC"];
        
            // Obtener el día, el mes y el año
            let day = date.getDate();
            let monthIndex = date.getMonth();
            let year = date.getFullYear();
        
            // Devolver la fecha en el formato "MAR 22, 2024"
            return monthNames[monthIndex] + ' ' + day + ', ' + year;
        },

        ObtenerPrimeraLetra(nombre) {
            return nombre.charAt(0);
        },

        FormatoNumeros(numero){
            return vue_global.formatear_numeros(numero)
        }
    },

    computed: {
        ventasOrdenadas: function() {
            return this.ventas.sort((a, b) => b.totalValor - a.totalValor);
        }
    },

    props: [
        "tipoUser", "rangoFechas"
    ],

    mounted() {
        this.TraerValoresVentaAsesores();
    },


    template: /* vue-html */ `
            <div class="card card-height-100">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Ventas asesores </h4>
                    <div class="flex-shrink-0 d-flex">
                        <a class="text-reset dropdown-btn" href="contratos" >
                            <span class="text-muted">Ver detalles<i class="mdi mdi-chevron-right ms-1"></i></span>
                        </a>
                    </div>
                </div><!-- end card header -->

                <div class="card-body">
                    <div class="table-responsive table-card" style="max-height: 400px; overflow-y: auto; display: block">
                        <table class="table table-borderless table-hover table-nowrap align-middle mb-0 table-sm">
                            <thead class="table-light" style="position: sticky; top: 0; background: white; z-index: 1;">
                                <tr class="text-muted">
                                    <th scope="col">Asesor</th>
                                    <th scope="col" style="width: 20%;">Ciudad</th>
                                    <th scope="col">Ultima venta</th>
                                    <th scope="col">Total contratado</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-for="item in ventasOrdenadas" class="py-2">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-xs flex-shrink-0 me-3">
                                                <div class="avatar-title bg-soft-info text-info rounded-circle shadow text-uppercase" v-text="ObtenerPrimeraLetra(item.nombreUsuario)"></div>
                                            </div> 
                                            <div class="flex-grow-1" style="max-width: 300px">
                                                <span class="text-body d-block text-uppercase text-truncate" v-text="item.nombreUsuario"></span> 
                                            </div>
                                        </div>
                                    </td>                                       
                                    <td class="text-uppercase" v-text="item.nombreMunicipio"></td>
                                    <td class="text-uppercase" v-text="FormatoFecha(item.ultimaFechaContrato)"></td>
                                    <td class="text-uppercase"><span class="text-success" v-text="'$ ' + FormatoNumeros(item.totalValor)">$1.350.000,00</span></td>
                                </tr>
                            </tbody><!-- end tbody -->
                        </table><!-- end table -->
                    </div><!-- end table responsive -->
                </div><!-- end card body -->
            </div>

    `});
