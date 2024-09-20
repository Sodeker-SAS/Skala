Vue.component("card-adjuntos-seguimientos", {
    data: function () {
        return {
            seguimientosAdjuntos: [],
        };
    },
    methods: {
        Listar() {
            this.seguimientosAdjuntos = [];
            var registro = {
                idRespuesta: this.idui,
            };
            vue_global.ajax_peticion(
                "ListarAdjuntosSeguimientosRadicado",
                registro,
                [
                    (Respuesta) => {
                        this.seguimientosAdjuntos =
                            Respuesta.adjuntosSeguimiento;
                    },
                ]
            );
        },
        esImagen(extension) {
            // Función para determinar si la extensión es de imagen
            return ["jpg", "jpeg", "png", "gif"].includes(
                extension.toLowerCase()
            );
        },
        obtenerClaseIcono(extension) {
            // Función para asignar la clase de ícono según la extensión
            switch (extension.toLowerCase()) {
                case "pdf":
                    return "fa fa-file-pdf"; // Clase de ícono de PDF de FontAwesome
                case "doc":
                case "docx":
                    return "fa fa-file-word"; // Clase de ícono de Word de FontAwesome
                case "xls":
                case "xlsx":
                    return "fa fa-file-excel"; // Clase de ícono de Excel de FontAwesome
                case "mp4":
                case "avi":
                case "mov":
                    return "fa fa-file-video"; // Clase de ícono de video de FontAwesome
                default:
                    return "fa fa-file"; // Ícono de archivo genérico si no se encuentra ninguna coincidencia
            }
        },
        obtenerColorIcono(extension) {
            switch (extension.toLowerCase()) {
                case "pdf":
                    return "text-danger"; // Color rojo para PDF
                case "doc":
                case "docx":
                    return "text-primary"; // Color azul para Word
                case "xls":
                case "xlsx":
                    return "text-success"; // Color verde para Excel
                case "mp4":
                case "avi":
                case "mov":
                    return "text-warning"; // Color amarillo para video
                default:
                    return "text-secondary"; // Color gris por defecto para otras extensiones
            }
        },
        // MostrarArchivoContrato(rutaUrl, extension) {
        //     console.log(rutaUrl);
        //     console.log(extension);
        //     if (
        //         extension != "pdf" &&
        //         extension != "png" &&
        //         extension != "jpg"
        //     ) {
        //         $viewer = "https://view.officeapps.live.com/op/view.aspx?src=";
        //     } else {
        //         $viewer = "";
        //     }
        //     $("#frame_vale").attr("src", $viewer + rutaUrl);
        //     $("#iframeModal").modal("show");
        // },
        MostrarArchivoContrato(rutaUrl, extension) {
            console.log(rutaUrl);
            console.log(extension);
            let viewerUrl = "";
            if (
                ["pdf", "png", "jpg", "jpeg"].includes(extension.toLowerCase())
            ) {
                // Si es un PDF o una imagen, no necesitas un visor
                viewerUrl = "";
            } else if (
                ["mp4", "avi", "mov"].includes(extension.toLowerCase())
            ) {
                // Si es un video, puedes usar un visor de video o simplemente el enlace directo
                // Aquí se asume que extensiones como mp4, avi y mov son para videos
                // Cambia esta parte según tus necesidades para abrir videos en un visor especial
                viewerUrl = rutaUrl;
            } else {
                // En todos los demás casos, utiliza el visor de Office en línea
                viewerUrl =
                    "https://view.officeapps.live.com/op/view.aspx?src=";
            }
            $("#frame_vale").attr("src", viewerUrl + rutaUrl);
            $("#iframeModal").modal("show");
        },
    },
    computed: {
        idSeguimientoUISeguimiento() {
            return this.idui;
        },
    },
    props: [
        "idui", //id
    ],
    mounted() {
        this.Listar();
    },
    template: `
  <div >
          <div class="row" v-show="seguimientosAdjuntos.length > 0">
                  <div class="col-xxl-12">
                      <div class="row  gx-2 p-2 mb-2">
                          <div class="col-1" v-for="reg in seguimientosAdjuntos">
                              <div  v-if="esImagen(reg.extension)">
                                  <a @click="MostrarArchivoContrato(reg.url,reg.extension)">
                                  <img :src="reg.url" alt="" width="50" height="50" class="img-fluid rounded">
                                  </a>
                              </div>
                              <div  v-else>
                                  <a  @click="MostrarArchivoContrato(reg.url,reg.extension)">
                                      <i class="iconorespuesta img-fluid rounded" :class="['icon', obtenerClaseIcono(reg.extension), obtenerColorIcono(reg.extension)]" width="100" height="100" :title="reg.nombre" aria-hidden="true"></i>
                                  </a>
                              </div> 
                          </div>
                      </div>
                  </div>
          </div>
  </div>
`,
});
