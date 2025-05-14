Vue.component("comp-mano-obra-liquidaciones", {
    data: function () {
        return {
            manoObraLiquidaciones: [],
        };
    },
    methods: {
        Listar() {
            this.respuestasAdjuntos = [];
            var registro = {
                idObra: this.idObra,
            };
            vue_global.ajax_peticion("ListarManoObraLiquidaciones", registro, [
                (respuesta) => {
                        this.manoObraLiquidaciones = respuesta.manoObraLiquidaciones;
                    },
                ]
            );
        },
        formatear_numeros(numero) {
            return vue_global.formatear_numeros(numero);
        },
    },
    props: [
        "idObra", //id
    ],
    mounted() {
        console.log('idObra: ', this.idObra);
        this.Listar();
    },
    template: `
        <table id="table_preliquidacion" class="table table-hover table-sm nowrap dataTable mb-0 table-striped">
            <thead class="text-muted table-lightel table-hover">
                <tr>
                    <th>Referencia</th>
                    <th>Item</th> 
                    <th>Código</th>
                    <th>Medidas</th> 
                    <th>M2</th>
                    <th>Cant</th> 
                    <th>M2 total</th>
                    <th class="text-end mx-4" >Lista precio</th>
                    <th class="text-end mx-4" >Valor</th>
                </tr>
            </thead> 
            <tbody class="list form-check-all">
                <tr v-for="item in manoObraLiquidaciones">
                    <td v-text="item.referencia"></td>
                    <td v-text="item.item"></td>
                    <td v-text="item.codigo_sap"></td>
                    <td>
                        <span v-text="formatear_numeros(item.largo / 1000)"></span>
                        X
                        <span v-text="formatear_numeros(item.ancho / 1000)"></span>
                    </td>
                    <td v-text="formatear_numeros((item.largo * item.ancho)/1000000)"></td>
                    <td v-text="formatear_numeros(item.cantidad)"></td>
                    <td v-text="formatear_numeros(item.m2_total)"></td>
                    <td class="text-end mx-4" v-text="item.codigo"></td>
                    <td class="text-end mx-4">
                        <input type="text" id="valor" class="form-control form-control-sm text-end" :value="formatear_numeros(item.m2_total * item.lista_precio)"/>
                    </td>
                </tr>
            </tbody>
        </table>
    `,
});

{/* <td class="text-end mx-4" v-text="'$ ' + formatear_numeros(item.lista_precio)"></td>
<td class="text-end mx-4" v-text="'$ ' + formatear_numeros(item.m2_total * item.lista_precio)"></td> */}