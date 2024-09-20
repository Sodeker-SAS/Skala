$("#sel_search_estado_table").change(function () {
    if (vue_contratos.contratosold.length == 0) {
        vue_contratos.contratosold = vue_contratos.contratos;
    }
    var dato = $("#sel_search_estado_table").val();
    vue_contratos.filtrarArray(dato);
});

$("#sel_tercero").change(function () {
    var idTercero = $("#sel_tercero").val();
    if (idTercero != 0) {
        vue_contratos.obtenerObrasTerceroContratos(idTercero, "");
    }
});

$("#sel_registro_idObra").change(function () {
    var idObra = $("#sel_registro_idObra").val();
    if (idObra != 0) {
        vue_contratos.obtenerMunicipioObrasContratos(idObra);
    }
});

$("#sel_tipo_seguimiento").change(function () {
    var dato = $("#sel_tipo_seguimiento").val();
    vue_contratos.registroSeguimiento.tipoSeguimiento = dato;
    if (dato == 2) {
        $("#sel_responsable").css("display", "");
    } else {
        $("#sel_responsable").css("display", "none");
    }
});

$("#flexSwitchCheckRightDisabled").change(function () {
    console.log("cambio");
    var valor = vue_contratos.registroSeguimiento.paraCliente;
    console.log(valor);
    if (valor == false) {
        $(".select2Seguimiento").select2({
            dropdownParent: $("#ModalSeguimientos"),
        });
    }
});

$("#sel_tipo_identificacion").change(function () {
    var dato = $("#sel_tipo_identificacion").val();
    console.log(dato);
    vue_contratos.registroCliente.tipoIdentificacion = dato;
    if (dato != 6) {
        vue_contratos.registroCliente.razonSocial = "";
        vue_contratos.mostrarDV = false;
    } else {
        vue_contratos.mostrarDV = true;
    }
});

$("#sel_municipio_obra").change(function () {
    var dato = $("#sel_municipio_obra").val();

    if (dato != 1101) {
        vue_contratos.mostrarLugarExterior = false;
        $("#sel_pais_obra").trigger("change").val(0);
    } else {
        vue_contratos.mostrarLugarExterior = true;
    }
});

$("#sel_pais_obra").change(function () {
    var dato = $("#sel_pais_obra").val();
});

$('#sel_formato_cotizacion_adicional').change(function() {
    var valorSeleccionado = $(this).val();

    if (valorSeleccionado != 3) {
        $("#subir_cotizacion_ventaneria").css('display', '');
        $("#subir_cotizacion_apu").css('display', 'none');
    }else {
        $("#subir_cotizacion_ventaneria").css('display', 'none');
        $("#subir_cotizacion_apu").css('display', '');
    }
});

// Blur/unBlur page elements
const action = (action) => {
    const title = document.querySelector("h1");
    const mode = document.querySelector(".mode");
    const selection = document.querySelector(".selection");
    const footer = document.querySelector(".footer");
    if (action === "dim") {
        title.style.opacity = 1;
        mode.style.opacity = 1;
        selection.style.opacity = 1;
    } else {
        title.style.opacity = 0.3;
        mode.style.opacity = 0.2;
        selection.style.opacity = 0.1;
    }
};

$(".dropify").dropify({
    messages: {
        default: "Arrastre y suelte un archivo aquí o haga clic",
        replace: "Arrastrar y soltar o hacer clic para reemplazar",
        remove: "Eliminar",
        error: "Ooops, sucedió algo malo.",
    },
});

window.addEventListener("DOMContentLoaded", (event) => {
    // Obtener el elemento con el ID "items_contrato"
    const elementoContrato = document.getElementById("items_contrato");

    // Verificar si el elemento existe
    if (elementoContrato) {
        // El elemento existe, puedes acceder a su propiedad offsetHeight
        let alturaPrincipal = elementoContrato.offsetHeight;
        document.getElementById(
            "formulario_resumen"
        ).style.height = `${alturaPrincipal}px`;
    } else {
        // El elemento no existe, realiza alguna acción o muestra un mensaje de error si es necesario
        // console.error("El elemento 'items_contrato' no fue encontrado en el DOM.");
    }
});

$("#sel_linea").change(function () {
    var dato = $("#sel_linea").val();
    vue_contratos.registro.idLinea = dato;
});

$("#sel_tipo_beneficio").change(function () {
    console.log("llegaaaa");
    vue_contratos.registro.tipo_beneficio = $("#sel_tipo_beneficio").val();
    vue_contratos.handleChangeTipo();
});

$("#sel_formato_cotizacion").change(function () {
    var dato = $("#sel_formato_cotizacion").val();
    vue_contratos.seleccionFormatoCotizacion = dato;
    let texto = "";
    switch (dato) {
        case "3":
        case "2":
            texto = `<div class="alert alert-info alert-dismissible shadow fade show" role="alert">
                    Por favor, <strong>tenga en cuenta:</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    <ul>
                        <li>El nombre de la hoja a importar debe ser <b>Consolidado</b>.</li>
                        <li>La cantidad del ítem no puede ser cero.</li>
                        <li>El Total del ítem no puede ser cero.</li>
                        <li>El encabezado de la lista solo debe estar al inicio.</li>    
                    </ul>
                </div>`;

            $("#contendorAlertasCotizacion").html(texto);
            break;

        default:
            $("#contendorAlertasCotizacion").html("");
            break;
    }
});

const $checkbox = $("#customSwitchsizesm");

// Agrega un manejador de eventos para el evento "change" del checkbox
$checkbox.on("change", function () {
    // Esta función se ejecutará cada vez que cambies el estado del checkbox
    if ($checkbox.prop("checked")) {
        // Si el checkbox está marcado
        // Coloca aquí el código que deseas ejecutar cuando se marque el checkbox
        console.log("Checkbox marcado");
        // Puedes llamar a una función o realizar otras acciones aquí
    } else {
        // Si el checkbox está desmarcado
        // Coloca aquí el código que deseas ejecutar cuando se desmarque el checkbox
        console.log("Checkbox desmarcado");
        // Puedes llamar a una función o realizar otras acciones aquí
    }
});

$(document).ready(function () {
    // Dropzone.options.myDropzone = {
    //     paramName: "fileDato",
    //     parallelUploads: 1,
    //     maxFilesize: 1,
    //     // acceptedFiles: ".png, .jpg, .jpeg",
    //     init: function() {
    //         var myDropzone = this;
    //         this.on("complete", function(fileDato) {
    //         // Lógica después de que se complete la carga del archivo
    //         console.log("Archivo cargado:", fileDato.name);
    //         // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
    //         // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
    //         myDropzone.removeFile(fileDato);
    //         vue_contratos.ListarProductosContratos();
    //         });
    //         this.on("sending", function(fileDato, xhr, formData) {
    //         // Lógica antes de enviar el archivo
    //         // Puedes modificar el objeto formData si necesitas enviar datos adicionales junto con el archivo
    //         });
    //     }
    // };
    // var dropzone = new Dropzone(".dropzone", {
    //     url: 'GuardarArchivoImportacion',
    //     method: "post",
    //     // previewTemplate: previewTemplate,
    //     // previewsContainer: "#dropzone-preview",
    //     acceptedFiles: ".xls,.xlsx",
    //     init: function() {
    //         var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    //         this.on("sending", function(file, xhr, formData) {
    //             // Agregar parámetros adicionales al objeto formData
    //             // formData.append("param1", "valor1");
    //             // formData.append("param2", "valor2");
    //             formData.append("_token", csrfToken);
    //             formData.append("data", JSON.stringify(vue_contratos.registro));
    //         });
    //         this.on("complete", function(fileDato) {
    //             // Lógica después de que se complete la carga del archivo
    //             console.log("Archivo cargado:", fileDato.name);
    //             // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
    //             // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
    //             this.removeFile(fileDato);
    //             vue_contratos.ListarProductosContratos();
    //         });
    //     }
    // });
    var dropzone = new Dropzone(".dropzoneAdjunto", {
        url: "guardarArchivoContrato",
        method: "post",
        // previewTemplate: previewTemplate,
        // previewsContainer: "#dropzone-preview",
        // acceptedFiles: ".xls,.xlsx",
        init: function () {
            var csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            this.on("sending", function (file, xhr, formData) {
                // Agregar parámetros adicionales al objeto formData
                // formData.append("param1", "valor1");
                // formData.append("param2", "valor2");
                formData.append("_token", csrfToken);
                formData.append("data", JSON.stringify(vue_contratos.registro));
            });
            this.on("complete", function (fileDato) {
                // Lógica después de que se complete la carga del archivo
                console.log("Archivo cargado:", fileDato.name);
                // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
                vue_contratos.ListarArchivosContrato();
                // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
                this.removeFile(fileDato);
            });
        },
    });

    var dropzone = new Dropzone(".dropzoneAdjuntoCliente", {
        url: "guardarArchivoTercero",
        method: "post",
        // previewTemplate: previewTemplate,
        // previewsContainer: "#dropzone-preview",
        // acceptedFiles: ".xls,.xlsx",
        init: function () {
            var csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            this.on("sending", function (file, xhr, formData) {
                // Agregar parámetros adicionales al objeto formData
                // formData.append("param1", "valor1");
                // formData.append("param2", "valor2");
                formData.append("_token", csrfToken);
                formData.append("data", JSON.stringify(vue_contratos.registro));
            });
            this.on("complete", function (fileDato) {
                // Lógica después de que se complete la carga del archivo
                console.log("Archivo cargado:", fileDato.name);
                // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
                // ListarArchivosContrato();
                vue_contratos.ListarAdjuntosTerceros(
                    vue_contratos.registro.idTercero
                );
                // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
                this.removeFile(fileDato);
            });
        },
    });

    var dropzonex = new Dropzone(".dropzoneAdjuntoContratoLegal", {
        url: "guardarArchivoContratoLegal",
        method: "post",
        // previewTemplate: previewTemplate,
        // previewsContainer: "#dropzone-preview",
        // acceptedFiles: ".xls,.xlsx",
        init: function () {
            var csrfToken = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            this.on("sending", function (file, xhr, formData) {
                // Agregar parámetros adicionales al objeto formData
                // formData.append("param1", "valor1");
                // formData.append("param2", "valor2");
                formData.append("_token", csrfToken);
                formData.append("data", JSON.stringify(vue_contratos.registro));
            });
            this.on("complete", function (fileDato) {
                // Lógica después de que se complete la carga del archivo
                console.log("Archivo cargado:", fileDato.name);
                // Aquí puedes realizar cualquier otra acción que necesites después de que se complete la carga del archivo
                vue_contratos.ListarArchivosContrato();
                // Por ejemplo, si deseas eliminar el archivo de la lista de archivos cargados y realizar una acción adicional:
                this.removeFile(fileDato);
            });
        },
    });
});

window.addEventListener("DOMContentLoaded", function () {
    // Utiliza document.querySelector en lugar de document.querySelectorAll
    var editorElementModalidad = document.querySelector(
        "#modalidad-ckeditor-classic"
    );
    var editorElementValor = document.querySelector("#valor-ckeditor-classic");
    var editorElementForma = document.querySelector("#forma-ckeditor-classic");
    var editorElementPlazo = document.querySelector("#plazo-ckeditor-classic");
    var editorElementMultas = document.querySelector(
        "#multas-ckeditor-classic"
    );
    var editorElementClaPenal = document.querySelector(
        "#clapenal-ckeditor-classic"
    );
    var editorElementGarantia = document.querySelector(
        "#garantia-ckeditor-classic"
    );
    //// declarar las variables para el setdata
    //modalidad
    ClassicEditor.create(editorElementModalidad, {
        toolbar: ["bold", "bulletedList", "indent", "italic"],
    })
        .then((editor) => {
            vue_contratos.modalidadEditor = editor;
            console.log("Editor was initialized", editor);
            // // Obtener los datos del editor
            editor.model.document.on("change:data", () => {
                // Obtener los datos del editor
                const editorData = editor.getData();
                console.log("Editor data:", editorData);
                // Enviar los datos del editor por Axios
                vue_contratos.saveData(editorData);
            });
        })
        .catch((error) => {
            console.error(error);
        });
    //
    ClassicEditor.create(editorElementValor, {
        toolbar: ["bold", "bulletedList", "indent", "italic"],
    })
        .then((editorValor) => {
            vue_contratos.valorEditor = editorValor;
            console.log("Editor was initialized", editorValor);
            // // Obtener los datos del editor
            editorValor.model.document.on("change:data", () => {
                // Obtener los datos del editor
                const editorData = editorValor.getData();
                console.log("Editor data:", editorData);
                // Enviar los datos del editor por Axios
                vue_contratos.saveDataValor(editorData);
            });
        })
        .catch((error) => {
            console.error(error);
        });
    //
    ClassicEditor.create(editorElementForma, {
        toolbar: ["bold", "bulletedList", "indent", "italic"],
    })
        .then((editorForma) => {
            vue_contratos.formaEditor = editorForma;
            console.log("Editor was initialized", editorForma);
            // // Obtener los datos del editor
            editorForma.model.document.on("change:data", () => {
                // Obtener los datos del editor
                const editorData = editorForma.getData();
                console.log("Editor data:", editorData);
                // Enviar los datos del editor por Axios
                vue_contratos.saveDataForma(editorData);
            });
        })
        .catch((error) => {
            console.error(error);
        });
    //
    ClassicEditor.create(editorElementPlazo, {
        toolbar: ["bold", "bulletedList", "indent", "italic"],
    })
        .then((editorPlazo) => {
            vue_contratos.plazoEditor = editorPlazo;
            console.log("Editor was initialized", editorPlazo);
            // // Obtener los datos del editor
            editorPlazo.model.document.on("change:data", () => {
                // Obtener los datos del editor
                const editorData = editorPlazo.getData();
                console.log("Editor data:", editorData);
                // Enviar los datos del editor por Axios
                vue_contratos.saveDataPlazo(editorData);
            });
        })
        .catch((error) => {
            console.error(error);
        });
    //
    ClassicEditor.create(editorElementMultas, {
        toolbar: ["bold", "bulletedList", "indent", "italic"],
    })
        .then((editorMultas) => {
            vue_contratos.multasEditor = editorMultas;
            console.log("Editor was initialized", editorMultas);
            // // Obtener los datos del editor
            editorMultas.model.document.on("change:data", () => {
                // Obtener los datos del editor
                const editorData = editorMultas.getData();
                console.log("Editor data:", editorData);
                // Enviar los datos del editor por Axios
                vue_contratos.saveDataMultas(editorData);
            });
        })
        .catch((error) => {
            console.error(error);
        });
    //
    ClassicEditor.create(editorElementClaPenal, {
        toolbar: ["bold", "bulletedList", "indent", "italic"],
    })
        .then((editorClaPenal) => {
            vue_contratos.panelEditor = editorClaPenal;
            console.log("Editor was initialized", editorClaPenal);
            // // Obtener los datos del editor
            editorClaPenal.model.document.on("change:data", () => {
                // Obtener los datos del editor
                const editorData = editorClaPenal.getData();
                console.log("Editor data:", editorData);
                // Enviar los datos del editor por Axios
                vue_contratos.saveDataClaPenal(editorData);
            });
        })
        .catch((error) => {
            console.error(error);
        });
    //
    ClassicEditor.create(editorElementGarantia, {
        toolbar: ["bold", "bulletedList", "indent", "italic"],
    })
        .then((editorGarantia) => {
            vue_contratos.garantiaEditor = editorGarantia;
            console.log("Editor was initialized", editorGarantia);
            // // Obtener los datos del editor
            editorGarantia.model.document.on("change:data", () => {
                // Obtener los datos del editor
                const editorData = editorGarantia.getData();
                console.log("Editor data:", editorData);
                // Enviar los datos del editor por Axios
                vue_contratos.saveDataGarantia(editorData);
            });
        })
        .catch((error) => {
            console.error(error);
        });
});

var cleaveNumeral = new Cleave("#txt_valor_postventa", {
    numeral: true,
    numeralDecimalMark: ",",
    delimiter: ".",
    numeralThousandsGroupStyle: "thousand",
});

var cleaveNumeral2 = new Cleave("#txt_cantidad_postventa", {
    numeral: true,
    numeralDecimalMark: ",",
    delimiter: ".",
    numeralThousandsGroupStyle: "thousand",
});

document.addEventListener("DOMContentLoaded", function () {
    // Obtén el elemento de radio por su ID
    var radioElement = document.getElementById("paymentMethod01");

    if (radioElement) {
        // Verifica si el radio está seleccionado
        if (radioElement.checked) {
            // Obtiene el valor del radio seleccionado
            var valorSeleccionado = radioElement.value;
            console.log("Valor seleccionado: " + valorSeleccionado);
        } else {
            console.log("Ningún radio seleccionado.");
        }
    } else {
        console.log("Elemento de radio no encontrado.");
    }
});

