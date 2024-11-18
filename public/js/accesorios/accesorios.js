var vm = new Vue({
    el: "#app",
    data: {
        accesorios: [],
    },
    methods: {
        busquedaTable() {
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            if (dato == "") {
                this.accesorios = this.accesoriosold;
                vue_global.ajax_datatable_peticion("table_accesorios", 25);
                return false;
            }
            if (this.accesoriosold.length == 0) {
                this.accesoriosold = this.accesorios;
            }
            var personas = this.accesoriosold;
            console.log(personas);
            var personasFiltradas = $.grep(personas, function (persona) {
                for (var propiedad in persona) {
                    if (persona[propiedad] != null) {
                        console.log(persona[propiedad]);
                        if (
                            persona[propiedad]
                                .toString()
                                .toLowerCase()
                                .indexOf(dato) !== -1
                        ) {
                            return true;
                        }
                    }
                }
                return false;
            });
            this.accesorios = personasFiltradas;
            vue_global.ajax_datatable_peticion("table_accesorios", 25);
        },
        Listar() {
            if ($.fn.dataTable.isDataTable("#table_accesorios")) {
                var table = $("#table_accesorios").DataTable();
                table.destroy();
            }
            vue_global.ajax_peticion("ListarAccesorios", null, [
                (respuesta) => {
                    this.accesorios = respuesta.accesorios;
                    console.log("accesorios", this.accesorios);
                    $("#table_accesorios").css("visibility", "visible");
                    this.$nextTick(() => {
                        vue_global.ajax_datatable_peticion(
                            "table_accesorios",
                            25
                        );
                    });
                    if (
                        this.accesorios.length > 0 ||
                        this.accesorios.length == 0
                    ) {
                        setTimeout(() => {
                            $("#layout-wrapper").css("display", "");
                            $("#cargando-skala").css("display", "none");
                        }, 1000);
                    }
                    // location.reload()
                },
            ]);
        },
        async SynologyTest() {
            try {
                const myHeaders = new Headers();
                myHeaders.append("Accept", "application/json");
                myHeaders.append("Cookie", "did=Zobj7p_noToiKgJSTUXS9hNtmKMagsMW6Ng1rlvrDEvBSfJBt7z8YCCIz3Ur8_1_nRzBVb2vw4D4J77jQo1J_Q");

                const requestOptions = {
                    method: "GET",
                    headers: myHeaders,
                    redirect: "follow"
                };

                // const response = await fetch("https://rickandmortyapi.com/api/character/90", requestOptions);
                const response = await fetch("https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all", requestOptions);
                const result = await response.json();

                console.log(result);
                
                return result;

            } catch (error) {
                console.log("error", error);
            }
        }
    },
    mounted() {
        this.Listar();
    },
}); 
// Path: public/js/accesorios/accesorios.js

//