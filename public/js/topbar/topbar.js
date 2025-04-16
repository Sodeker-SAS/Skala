var vue_top_bar = new Vue({
    name: "topbar",
    el: "#page-topbar",

    // La instancia de este componente esta en la plantilla blade vendor.scripts.blade.php
    data: {
        mensaje_carga: "",
        arrayPrueba: [1, 2, 3, 4, 5],
    },
    methods: {
        // ObtenerIdUsuario(){
        //     vue_global.ajax_peticion("ObtenerIdUsuario", null,[
        //         (respuesta) => {

        //         }
        //     ])
        // }
    },

    mounted() {
        // this.ObtenerIdUsuario();
    },
});
