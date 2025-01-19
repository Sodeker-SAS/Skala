var vue_menu_seleccionar_obra = new Vue({
    el: "#app",
    data: {
        mostrarBuscar: false,
        obras: [],
        obrasold: [],
    },
    methods: {
        MostrarBuscar() {
            this.mostrarBuscar = !this.mostrarBuscar;
            //necesito que si this.mostrarBuscar es true me coloque a este id listado_bodegas colocarle un pading-top de 110px y si es false colocarle 60px
            if (this.mostrarBuscar) {
                $("#listado_bodegas").css("padding-top", "115px");
            } else {
                $("#listado_bodegas").css("padding-top", "68px");
            }
        },
        SeleccionarObra(id_obra) {
            // Guardar el id de la obra en localStorage
            localStorage.setItem("id_obra", id_obra);
            //necesito que me redireccione a este ruta /menu_ingreso_personal
            window.location = "/menu-ingreso-personal";
        },
        ListarObrasEstadoRadicado() {
            vue_global.ajax_peticion("ListarObrasEstadoRadicado", null, [
                (respuesta) => {
                    this.obras = respuesta.obras;
                    this.obrasold = respuesta.obras;
                },
            ]);
        },
        BuscarObra() {
            let dato = $("#txt_buscar_obra").val().toLowerCase();

            if (dato == "") {
                this.obras = this.obrasold;
                return false;
            }
            if (this.obrasold.length == 0) {
                this.obrasold = this.obras;
            }
            let personas = this.obrasold;
            let personasFiltradas = $.grep(personas, function (persona) {
                for (let propiedad in persona) {
                    if (persona[propiedad] != null) {
                        if (
                            persona[propiedad].toString().toLowerCase().indexOf(dato) !== -1
                        ) {
                            return true;
                        }
                    }
                }
                return false;
            });
            this.obras = personasFiltradas;
        }
    },
    mounted() {
        this.ListarObrasEstadoRadicado();
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
    },
});
