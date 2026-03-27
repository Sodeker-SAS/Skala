var vue_cargos = new Vue({
    el: "#app",
    data: {
        cargos: [],
        cargosold: [],
    },
    methods: {
        Nuevo() {
            this.$refs.compModalCargo.Nuevo();
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        ListarCargos() {
            if ($.fn.dataTable.isDataTable("#tabla_cargos")) {
                $("#tabla_cargos").DataTable().destroy();
            }
            vue_global.ajax_peticion("ListarCargos", null, [
                (respuesta) => {
                    if (this.$refs.busquedaRef) {
                        this.$refs.busquedaRef.value = "";
                    }
                    $("#txt_busqueda_cargos").val("");
                    this.cargos = respuesta.cargos || [];
                    this.cargosold = respuesta.cargos || [];
                    this.IniciarTabla("tabla_cargos");
                },
            ]);
        },
        MostrarCargo(id, tipo) {
            this.$refs.compModalCargo.MostrarCargo(id, tipo);
        },
        EliminarCargo(id) {
            this.$refs.compModalCargo.EliminarCargo(id);
        },
        Buscar() {
            let dato = $("#txt_busqueda_cargos").val().toLowerCase();
            if (dato === "") {
                this.cargos = this.cargosold;
                this.IniciarTabla("tabla_cargos");
                return;
            }
            let lista = this.cargosold;
            let filtrados = $.grep(lista, function (item) {
                for (let k in item) {
                    if (item[k] != null) {
                        if (
                            item[k].toString().toLowerCase().indexOf(dato) !==
                            -1
                        ) {
                            return true;
                        }
                    }
                }
                return false;
            });
            this.cargos = filtrados;
            this.IniciarTabla("tabla_cargos");
        },
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.ListarCargos();
    },
});
