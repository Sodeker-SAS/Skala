var vue_liquidacion_mano_obra = new Vue({
    el: "#app",
    data: {
        liquidacionesManoObra: [],
        contratos: [],
        itemsContrato: [],
        itemsListaPrecio: [],
        codigoObra: "",
    },
    methods: {

        listarLiquidacionesManoObra(){
            vue_global.ajax_peticion("ListarLiquidacionesManoObra", null , [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        this.liquidacionesManoObra = respuesta.liquidacionesManoObra;  
                        vue_global.ajax_datatable_peticion('tabla_liquidaciones');
                    }
                },
            ]);  
        },

        NuevaLiquidacionManoObra(){
            $("#barraSuperior").css("display", "");
            $("#liquidacion").css("display", "");
            $("#lista_liquidaciones").css("display", "none");
        },

        BuscarItemsContrato(){
            let contrato = $("#buscar_contrato").val();
            if(contrato == ""){
                return;
            }

            let registro = {
                idContrato: contrato,
            }

            vue_global.ajax_peticion("BuscarItemsContrato", registro , [
                (respuesta) => {
                    if (respuesta.Tipo == 'success') {
                        this.itemsContrato = respuesta.itemsContrato;
                        this.itemsListaPrecio = respuesta.itemsListaPrecio;
                        this.codigoObra = respuesta.codigo_obra;
                        setTimeout(() => {
                            $(".select2").select2();
                        }, 1000);
                    }
                },
            ]);  
        },

        CalcularAreaUnitaria(largo, alto) {
            let area = (largo * alto) / 1000000;
            return area;
        },

        FormatoNumero(numero){
            return vue_global.formatear_numeros(numero);
        },

        formatoFecha(fecha) {
            // Verifica si fecha es null o undefined
            if (fecha == null || fecha === undefined) {
                return "";
            }
            
            // Crear un objeto Date a partir de la cadena de fecha
            const date = new Date(fecha);
            // Opciones de formato
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            // Formatear la fecha usando toLocaleDateString con el idioma deseado
            return date.toLocaleDateString('es-ES', options);
        },

        formatear_numeros(numero){
            return vue_global.formatear_numeros(numero);
        },
    },
    created() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
    
    mounted(){
        this.listarLiquidacionesManoObra();





        vue_global.ajax_peticion("ListarContratosApiLiquidacion", null, [
            (respuesta) => {
                this.contratos = respuesta.contratos;
            },
        ]);
        $(".select2").select2();
    }
});
