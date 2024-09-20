$("#sel_tipo_seguimiento").change(function () {
    var dato = $("#sel_tipo_seguimiento").val();
    if (dato == 2) {
        $("#sel_responsable").css("display", "");
    } else {
        $("#sel_responsable").css("display", "none");
    }
});

$("#sel_contrato_fab").change(function () {
    var dato = $("#sel_contrato_fab").val();
    if (dato != 0 && dato != null) {
        vue_radicacion.registroRadicado.idContrato = dato;
        vue_radicacion.obtenerinformacionContratoRadicado(dato);
        vue_radicacion.TraerInformacionFactura(dato);
    }
});
$("#sel_search_estado_table").change(function () {
    if (vue_radicacion.contratosold.length == 0) {
        vue_radicacion.contratosold = vue_radicacion.radicaciones;
    }
    var dato = $("#sel_search_estado_table").val();
    vue_radicacion.filtrarArray(dato);
});
$("#sel_contrato_fab").change(function () {
    var id = $("#sel_contrato_fab").val();
    if (id != 0 && id != undefined && id != "") {
        vue_radicacion.ListarArchivosContratosCrear(id);
    }
});
$("#sel_tipo").change(function () {
    // Obtén el valor del select
    var selectedTabId = this.value;
    // if (selectedTabId != 0) {
    //     $("#card-tabs").css("display",)
    // }
    if (selectedTabId == 1 || selectedTabId == 5) {
        $("#btn_nuevo_items").css("display", "");
        $("#btn_nuevo_accesorios").css("display", "none");
        $("#btn_nuevo_perfiles").css("display", "none");
        $("#btn_nuevo_vidrios").css("display", "none");
    } else if (selectedTabId == 2) {
        $("#btn_nuevo_items").css("display", "none");
        $("#btn_nuevo_accesorios").css("display", "");
        $("#btn_nuevo_perfiles").css("display", "none");
        $("#btn_nuevo_vidrios").css("display", "none");
    } else {
        $("#btn_nuevo_items").css("display", "none");
        $("#btn_nuevo_accesorios").css("display", "none");
        $("#btn_nuevo_perfiles").css("display", "none");
        $("#btn_nuevo_vidrios").css("display", "none");
    }
    vue_radicacion.tipo = selectedTabId;
    // Obtén todas las tabs
    var tabs = document.querySelectorAll(".nav-item");
    var tabspane = document.querySelectorAll(".tab-pane");
    // Obtén el elemento
    var tabElements = document.querySelectorAll(".tab-pane");
    // Recorre todas las tabs
    tabElements.forEach(function (tabElement) {
        // Quita la clase active de la pestaña
        tabElement.classList.remove("active");
        tabElement.classList.remove("show");
        // tabspane.querySelector(".nav-link").classList.remove("active", "show");
        // Si el id de la tab coincide con el valor seleccionado, agrega la clase active
    });
    // // Quita las clases
    // tabElement.classList.remove("active");
    // tabElement.classList.remove("show");
    switch (selectedTabId) {
        case "1":
            selectedTabId = "nav_items";
            var elemento = document.getElementById("fabricacion_items");
            // Agrega la clase
            elemento.classList.add("active");
            elemento.classList.add("show");
            break;
        case "2":
            selectedTabId = "nav_accesorios";
            var elemento = document.getElementById("Accesorios");
            // Agrega la clase
            elemento.classList.add("active");
            elemento.classList.add("show");
            break;
        case "3":
            selectedTabId = "nav_orden_reposicion";
            var elemento = document.getElementById("tapa_reposicion");
            // Agrega la clase
            elemento.classList.add("active");
            elemento.classList.add("show");
            break;
        case "4":
            selectedTabId = "nav_suministros";
            var elemento = document.getElementById("suministros_adjuntos");
            // Agrega la clase
            elemento.classList.add("active");
            elemento.classList.add("show");
            break;
        case "5":
            selectedTabId = "nav_items";
            var elemento = document.getElementById("fabricacion_items");
            // Agrega la clase
            elemento.classList.add("active");
            elemento.classList.add("show");
            break;
    }
    console.log(selectedTabId);
    // Recorre todas las tabs
    tabs.forEach(function (tab) {
        // Quita la clase active de la pestaña
        tab.querySelector(".nav-link").classList.remove("active");
        // tabspane.querySelector(".nav-link").classList.remove("active", "show");
        // Si el id de la tab coincide con el valor seleccionado, agrega la clase active
        if (tab.id === selectedTabId) {
            tab.querySelector(".nav-link").classList.add("active");
        }
    });

});
$(".dropify").dropify({
    messages: {
        default: "Arrastre y suelte un archivo aquí o haga clic",
        replace: "Arrastrar y soltar o hacer clic para reemplazar",
        remove: "Eliminar",
        error: "Ooops, sucedió algo malo.",
    },
});

$(document).ready(function () {
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    if (document.querySelector('.dropzoneAdjunto')) {
        var dropzoneAdjunto = new Dropzone(".dropzoneAdjunto", {
            url: "guardarArchivoRadicacion",
            method: "post",
            init: function () {
                if (vue_radicacion.botonMostrar == "Ver") {
                    return false;
                }
                this.on("sending", function (file, xhr, formData) {
                    formData.append("_token", csrfToken);
                    formData.append(
                        "data",
                        JSON.stringify(vue_radicacion.registroRadicado)
                    );
                });
                this.on("complete", function (fileDato) {
                    console.log("Archivo cargado:", fileDato.name);
                    vue_radicacion.ListarArchivosRadicacion();
                    this.removeFile(fileDato);
                });
            },
        });
    }

    if (document.querySelector('.dropzoneAdjuntoAlistamiento')) {
        var dropzoneAdjuntoAlistamiento = new Dropzone(".dropzoneAdjuntoAlistamiento", {
            url: "guardarArchivoRadicacionAlistamiento",
            method: "post",
            init: function () {
                if (vue_radicacion.botonMostrar == "Ver") {
                    return false;
                }
                this.on("sending", function (file, xhr, formData) {
                    formData.append("_token", csrfToken);
                    formData.append(
                        "data",
                        JSON.stringify(vue_radicacion.registroRadicado)
                    );
                });
                this.on("complete", function (fileDato) {
                    console.log("Archivo cargado:", fileDato.name);
                    vue_radicacion.ListarArchivosRadicacionAlistamiento();
                    this.removeFile(fileDato);
                });
            },
        });
    }

    if (document.querySelector('.dropzoneAdjuntoSuministros')) {
        var dropzoneAdjuntoSuministros = new Dropzone(".dropzoneAdjuntoSuministros", {
            url: "guardarArchivoRadicacionSuministros",
            method: "post",
            init: function () {
                if (vue_radicacion.botonMostrar == "Ver") {
                    return false;
                }
                this.on("sending", function (file, xhr, formData) {
                    formData.append("_token", csrfToken);
                    formData.append(
                        "data",
                        JSON.stringify(vue_radicacion.registroRadicado)
                    );
                });
                this.on("complete", function (fileDato) {
                    console.log("Archivo cargado:", fileDato.name);
                    vue_radicacion.ListarArchivosRadicacionSuministros();
                    this.removeFile(fileDato);
                });
            },
        });
    }
});
document.addEventListener('DOMContentLoaded', function() {
    flatpickr("[data-provider='flatpickr']", {
        mode: "range",
        dateFormat: "d M, Y",
    });
});
// $(document).ready(function () {
//     var dropzone = new Dropzone(".dropzoneAdjunto", {
//         url: "guardarArchivoRadicacion",
//         method: "post",
//         init: function () {
//             if (vue_radicacion.botonMostrar == "Ver") {
//                 return false;
//             }
//             var csrfToken = document
//                 .querySelector('meta[name="csrf-token"]')
//                 .getAttribute("content");
//             this.on("sending", function (file, xhr, formData) {
//                 formData.append("_token", csrfToken);
//                 formData.append(
//                     "data",
//                     JSON.stringify(vue_radicacion.registroRadicado)
//                 );
//             });
//             this.on("complete", function (fileDato) {
//                 console.log("Archivo cargado:", fileDato.name);
//                 vue_radicacion.ListarArchivosRadicacion();
//                 this.removeFile(fileDato);
//             });
//         },
//     });
//     var dropzone = new Dropzone(".dropzoneAdjuntoAlistamiento", {
//         url: "guardarArchivoRadicacionAlistamiento",
//         method: "post",
//         init: function () {
//             if (vue_radicacion.botonMostrar == "Ver") {
//                 return false;
//             }
//             var csrfToken = document
//                 .querySelector('meta[name="csrf-token"]')
//                 .getAttribute("content");
//             this.on("sending", function (file, xhr, formData) {
//                 formData.append("_token", csrfToken);
//                 formData.append(
//                     "data",
//                     JSON.stringify(vue_radicacion.registroRadicado)
//                 );
//             });
//             this.on("complete", function (fileDato) {
//                 console.log("Archivo cargado:", fileDato.name);
//                 vue_radicacion.ListarArchivosRadicacionAlistamiento();
//                 this.removeFile(fileDato);
//             });
//         },
//     });
//     var dropzone = new Dropzone(".dropzoneAdjuntoSuministros", {
//         url: "guardarArchivoRadicacionSuministros",
//         method: "post",
//         init: function () {
//             if (vue_radicacion.botonMostrar == "Ver") {
//                 return false;
//             }
//             var csrfToken = document
//                 .querySelector('meta[name="csrf-token"]')
//                 .getAttribute("content");
//             this.on("sending", function (file, xhr, formData) {
//                 formData.append("_token", csrfToken);
//                 formData.append(
//                     "data",
//                     JSON.stringify(vue_radicacion.registroRadicado)
//                 );
//             });
//             this.on("complete", function (fileDato) {
//                 console.log("Archivo cargado:", fileDato.name);
//                 vue_radicacion.ListarArchivosRadicacionSuministros();
//                 this.removeFile(fileDato);
//             });
//         },
//     });
// });

$("#sel_ref_accesorio").change(function () {
    let dato = $("#sel_ref_accesorio").val();

    vue_radicacion.registroAccesorio.referencia = dato;
});

$("#sel_ref_perfiles").change(function () {
    let dato = $("#sel_ref_perfiles").val();

    vue_radicacion.registroPerfil.referencia = dato;
});

$("#sel_ref_vidrio_panel").change(function () {
    var dato = $("#sel_ref_vidrio_panel").val();
    vue_radicacion.registroVidrio.referencia=dato;
    vue_radicacion.filtrarPanelesTratamiento(dato);
});

$("#sel_ref_vidrio").change(function () {
    var id = $("#sel_ref_vidrio").val();
    if (id != 0 && id != undefined && id != "") {
        vue_radicacion.registroVidrio.id_maestra_referencia_contrato_vidrio=id;
    }
});
