var vue_empresas = new Vue({
    el: "#app",
    data: {
        empresas: [],
        empresasold: [],
    },
    methods: {
        Nuevo() {
            this.$refs.compModalEmpresa.Nuevo();
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        ListarEmpresas() {
            if ($.fn.dataTable.isDataTable("#tabla_empresas")) {
                $("#tabla_empresas").DataTable().destroy();
            }
            vue_global.ajax_peticion("ListarEmpresas", null, [
                (respuesta) => {
                    if (this.$refs.busquedaRef) {
                        this.$refs.busquedaRef.value = "";
                    }
                    $("#txt_busqueda_empresas").val("");
                    this.empresas = respuesta.empresas || [];
                    this.empresasold = respuesta.empresas || [];
                    this.IniciarTabla("tabla_empresas");
                },
            ]);
        },
        MostrarEmpresa(id, tipo) {
            this.$refs.compModalEmpresa.MostrarEmpresa(id, tipo);
        },
        EliminarEmpresa(id) {
            this.$refs.compModalEmpresa.EliminarEmpresa(id);
        },
        Buscar() {
            let dato = $("#txt_busqueda_empresas").val().toLowerCase();
            if (dato === "") {
                this.empresas = this.empresasold;
                this.IniciarTabla("tabla_empresas");
                return;
            }
            let lista = this.empresasold;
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
            this.empresas = filtrados;
            this.IniciarTabla("tabla_empresas");
        },
    },
    mounted() {
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.ListarEmpresas();
    },
});
