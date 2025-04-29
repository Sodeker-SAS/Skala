var vue_prueba = new Vue({
  el: "#app",
  data: {
    
  },
  methods: {
    enviarDocumentoNas() {
      vue_global.ajax_archivo_peticion("enviarDocumentoNas", "file_prueba", {}, [
        (respuesta) => {
          
        }
      ])
    },

    descargarDocumentoNas() {
      vue_global.ajax_peticion("descargarDocumentoNas", {}, [
        (respuesta) => {
          
        }
      ])
    }
  },
  /**
   * Mounted es lo PRIMERO que ocurre cuando se carga la pagina
   */
  mounted() {

  },
});