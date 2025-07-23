$(document).ready(function () {
    var dropzone = new Dropzone(".dropzoneAdjuntosOP", {
        url: "GuardarArchivoOrdenProduccion",
        method: "post",
        init: function () {
            var csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            this.on("sending", function (file, xhr, formData) {
                formData.append("_token", csrfToken);
                formData.append(
                    "data",
                    JSON.stringify(vue_ingenierias.registroOrdenProduccion)
                );
            });
            this.on("complete", function (fileDato) {
                console.log("Archivo cargado:", fileDato.name);
                vue_ingenierias.ListarArchivosOrdenProduccion();
                this.removeFile(fileDato);
            });
        },
    });

    // Guardar un adjunto por todas las OP
    var dropzone = new Dropzone(".dropzoneAdjuntoOrdenProduccionGeneral", {
        url: "GuardarAdjuntosOrdenProduccionGeneral",
        method: "post",
        init: function () {
            var csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            this.on("sending", function (file, xhr, formData) {
                // Agregar parámetros adicionales al objeto formData
                formData.append("_token", csrfToken);
                formData.append(
                    "data",
                    JSON.stringify(vue_ingenierias.registroRadicadoData)
                );
            });
            this.on("complete", function (fileDato) {
                vue_ingenierias.ListarAdjuntosOrdenProduccionGeneral();
                this.removeFile(fileDato);
            });
        },
    });
});

$("#sel_material").change(function () {
    let material = $("#sel_material").val();

    vue_ingenierias.registroRevisionIngenieria.material = material;
});

$("#sel_cristal").change(function () {
    let cristal = $("#sel_cristal").val();

    vue_ingenierias.registroRevisionIngenieria.cristal = cristal;
});

$("#sel_paneles").change(function () {
    let paneles = $("#sel_paneles").val();

    vue_ingenierias.registroRevisionIngenieria.paneles = paneles;
});

$("#sel_accesorios").change(function () {
    let accesorios = $("#sel_accesorios").val();

    vue_ingenierias.registroRevisionIngenieria.accesorios = accesorios;
});

$("#sel_estructura").change(function () {
    let estructura = $("#sel_estructura").val();

    vue_ingenierias.registroRevisionIngenieria.estructura = estructura;
});

$("#sel_detalles").change(function () {
    let detalles = $("#sel_detalles").val();

    vue_ingenierias.registroRevisionIngenieria.detalles = detalles;
});

$("#sel_correos").change(function () {
    let correos = $("#sel_correos").val();

    vue_ingenierias.registroRevisionIngenieria.correos = correos;
});

let dropzonex = new Dropzone(".dropzoneAjuntos", {
    url: "GuardarArchivosIngenieria",
    method: "post",
    init: function () {
        let csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute("content");
        this.on("sending", function (file, xhr, formData) {
            vue_ingenierias.listadoVidrio = [];
            let registro = {
                tipo_documento:
                    vue_ingenierias.registroAdjuntoIngenieria.tipo_documento,
                id_radicacion: vue_ingenierias.registroRadicadoData.idRadicado,
            };
            formData.append("_token", csrfToken);
            formData.append("data", JSON.stringify(registro));
        });
        this.on("complete", function (fileDato) {
            // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
            // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
            this.removeFile(fileDato);
        });

        this.on("success", function (file, response) {
            // Parse the JSON response from the server
            const serverResponse = JSON.parse(response);
            if (serverResponse.Tipo == "success") {
                let adjunto = serverResponse.adjunto;
                vue_ingenierias.listaAdjuntosNuevos.push(adjunto);
                vue_ingenierias.listadoVidrio = serverResponse.listadoVidrio;
                vue_ingenierias.listadoVidrioNuevo.push(
                    ...serverResponse.listadoVidrioNuevo
                );
            }
        });
    },
});
document.addEventListener("DOMContentLoaded", function () {
    flatpickr("[data-provider='flatpickr']", {
        mode: "range",
        dateFormat: "d M, Y",
    });
});
