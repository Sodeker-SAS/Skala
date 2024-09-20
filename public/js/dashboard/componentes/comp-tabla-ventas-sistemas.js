Vue.component("comp-tabla-ventas-sistemas", {
    data: function () {
        return {
            ventas: [],
            contratos: [],
            tituloTabla: "",
        };
    },

    methods: {
        TraerValoresVentaSistemas() {

            const registro = {
                fechaInicio: this.rangoFechas.fechaInicio,
                fechaFin: this.rangoFechas.fechaFin,
                tipoTabla: this.tipoTabla
            }

            vue_global.ajax_peticion("TraerValoresVentaSistemas", registro , [
                (respuesta) => {
                    this.ventas = respuesta.ValoresVentasSistemas;
                    this.contratos = respuesta.contratos;

                    let precioTotal = 0;
                    this.ventas.forEach(venta => {
                        precioTotal += venta.precio;
                    });

                    this.ventas = this.ventas.map(venta => {
                        let porcentaje = (venta.precio / precioTotal) * 100;
                        porcentaje = Math.round(porcentaje); // redondea el porcentaje al número entero más cercano
                        return {...venta, porcentaje};
                    });
                    console.log(this.tituloTabla, 'precio total', precioTotal);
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
        },

        CalcularValorM2(precio, area){
            return this.FormatoNumeros(precio / area);
        },

        AbrirModalContratos(){
            $('#modal_contratos_sistemas').modal('show');
        },

        MostrarContrato(id, accion, estado) {
            window.localStorage.setItem("idCompartido", id);
            // window.location.href = `/radicacion`;
            this.$nextTick(() => {
                console.log(estado.toString());
                window.open("/contratos", "_blank");
            });
        },
    },

    computed: {
        ventasOrdenadas: function() {
            return this.ventas.sort((a, b) => b.precio - a.precio);
        }
    },

    props: [
        "tipoUser", "rangoFechas", "tipoTabla"
    ],

    mounted() {
        this.TraerValoresVentaSistemas();

        if (this.tipoTabla === "ventasSistemas") {
            this.tituloTabla = "Sistemas Contratados";
        } else if (this.tipoTabla === "pendientesRadicacionSistemas") {
            this.tituloTabla = "Pendientes por radicar";
        } else if (this.tipoTabla === "radicadosSistemas") {
            this.tituloTabla = "Radicados";
        }
        
    },


    template: /* vue-html */ `
        <div>

            <div class="modal fade" id="modal_contratos_sistemas" tabindex="-1" aria-labelledby="exampleModalLabel" style="display: none;" aria-hidden="true">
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
                                    <tr v-for="item in contratos" style="cursor: pointer" @click="MostrarContrato(item.id,'ver',item.estado)">
                                        <td>
                                            <span class="text-info" v-if="item.radicado == null">Sin código</span>
                                            <strong class="text-info" v-text="item.radicado"></strong>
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
            <div class="card card-height-100">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1" v-text="tituloTabla"></h4>
                    <div class="flex-shrink-0 d-flex">
                        <a class="text-reset dropdown-btn" href="#!" @click="AbrirModalContratos()">
                            <span class="text-muted">Ver detalles<i class="mdi mdi-chevron-right ms-1"></i></span>
                        </a>
                    </div>
                    
                </div><!-- end card header -->

                <div class="card-body">
                    <div class="table-responsive table-card" style="max-height: 250px; overflow-y: auto; display: block">
                        <table class="table table-borderless table-hover table-nowrap align-middle mb-0">
                            <thead class="table-light" style="position: sticky; top: 0; background: white; z-index: 1;">
                                <tr class="text-muted">
                                    <th scope="col">Sistema</th>
                                    <th scope="col">Área</th>
                                    <th scope="col" v-show="tipoTabla == 'ventasSistemas'">Porcentaje</th>
                                    <th scope="col" class="px-3">Valor M2</th>
                                    <th scope="col" class="px-3">Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-for="item in ventasOrdenadas">
                                    <td>
                                        <span class="text-body d-block text-uppercase text-truncate" v-text="item.serie"></span> 
                                    </td>                                       
                                    <td class="text-uppercase" v-text="FormatoNumeros(item.area)"></td>
                                    <td class="text-uppercase mx-3" v-show="tipoTabla == 'ventasSistemas'">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0 me-1 text-muted fs-13" v-text="item.porcentaje + '%'"></div>
                                            <div class="progress progress-sm bg-primary-subtle flex-grow-1" style="width: 100%;">
                                                <div class="progress-bar bg-primary rounded" role="progressbar" :style="{width: item.porcentaje + '%'}" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-uppercase px-3" v-text="'$ ' + CalcularValorM2(item.precio, item.area)"></td>
                                    <td class="text-uppercase text-success px-3" v-text="'$ ' + FormatoNumeros(item.precio)"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


        </div>
    `});
