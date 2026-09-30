var vue_global = new Vue({
    data: {
        mensaje_carga: "",
        ajax_estado: 2,
    },
    methods: {
        manejar_error_ajax(error) {
            try {
                // Sin internet / sin respuesta del servidor
                if (!error || !error.response) {
                    if (typeof navigator !== "undefined" && navigator && navigator.onLine === false) {
                        Swal.fire({
                            icon: "warning",
                            title: "Sin conexión",
                            text: "No tienes conexión a internet. Verifica tu red e intenta nuevamente.",
                        });
                        return;
                    }

                    Swal.fire({
                        icon: "warning",
                        title: "Error de conexión",
                        text: "No se pudo completar la solicitud. Verifica tu conexión e intenta nuevamente.",
                    });
                    return;
                }

                const status = error.response.status;
                const data = error.response.data;

                // // Laravel típico: 401 (no autenticado) / 419 (CSRF o sesión expirada)
                // if (status === 401 || status === 419) {
                //     Swal.fire({
                //         icon: "warning",
                //         title: "Sesión caducada",
                //         text: "Tu sesión expiró. Por favor inicia sesión nuevamente.",
                //     });

                //     setTimeout(() => {
                //         window.location.reload();
                //     }, 1200);
                //     return;
                // }

                // // A veces el backend devuelve HTML (login) en lugar de JSON
                // if (typeof data === "string") {
                //     const txt = data.toLowerCase();
                //     if (txt.includes("<html") || txt.includes("login") || txt.includes("iniciar sesión") || txt.includes("csrf")) {
                //         Swal.fire({
                //             icon: "warning",
                //             title: "Sesión caducada",
                //             text: "Tu sesión expiró. Por favor inicia sesión nuevamente.",
                //         });
                //         setTimeout(() => {
                //             window.location.reload();
                //         }, 1200);
                //         return;
                //     }
                // }

                // Swal.fire({
                //     icon: "warning",
                //     title: "Error",
                //     text: "Ocurrió un error al procesar la solicitud. Intenta nuevamente.",
                // });
            } catch (e) {
                console.error("Error manejando fallo AJAX:", e);
            }
        },
        /**
         * Este metodo es para enviar peticiones ajax-axios al cualquier controlador de laravel
         * @param {*} url ##Esta es la ruta o el nombre de la ruta en el web.php
         * @param {*} datos ##Esta va a ser la informacion que voy a enviar desde javascript a el controlador
         * @param {*} callback ##Esto es lo que voy a recibir, o lo que va a pasar despues de que ocurra el resultado de la peticion
         */
        ajax_peticion(url, datos = null, callback = []) {
            this.mensaje_carga = "Cargando resultados por favor espere...";
            this.ajax_estado = 1;
            var formData = new FormData();
            //Pregunto si se estan enviando datos para operaciones
            if (datos != null) {
                var str_datos = JSON.stringify(datos);
                formData.append("data", str_datos);
            }
            axios
                .post(url, formData, {
                    headers: { "Content-type": "multipart/form-data" },
                })
                .then((respuesta) => {
                    if (callback.length > 0) {
                        this.mensaje_carga = "";
                        this.ajax_estado = 0;
                        callback.forEach((element) => {
                            if (element != null) {
                                element(respuesta.data);
                                $("#customizerclose-btn").click();
                            }
                        });
                    }
                })
                .catch((error) => {
                    console.error("Error en la solicitud:", error);
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;
                    const rutaActual = window.location.pathname.replace(/\/+$/, "");
                    if (rutaActual == "/remisiones") {
                        this.manejar_error_ajax(error);
                    }
                });
        },
        ajax_archivo_peticion(
            url,
            Myselector = null,
            registro = {},
            callback = [],
            errorCallback = null
        ) {
            this.mensaje_carga = "Cargando resultados por favor espere...";
            this.ajax_estado = 1;
            var formData = new FormData();
            var imagefileLogo = document.querySelector("#" + Myselector);
            formData.append("fileDato", imagefileLogo.files[0]);
            var str_datos = JSON.stringify(registro);
            formData.append("data", str_datos);
            axios
                .post(url, formData, {
                    headers: { "Content-type": "multipart/form-data" },
                })
                .then((respuesta) => {
                    if (callback.length > 0) {
                        this.mensaje_carga = "";
                        this.ajax_estado = 0;
                        callback.forEach((element) => {
                            if (element != null) {
                                element(respuesta.data);
                            }
                        });
                    }
                })
                .catch((error) => {
                    // La peticion fallo (ej. HTTP 500): limpiar estado de carga
                    // para que el usuario no quede esperando indefinidamente.
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;
                    console.error("Error en ajax_archivo_peticion:", error);
                    if (typeof errorCallback === "function") {
                        errorCallback(error);
                    }
                });
        },
        ajax_archivo_doble_peticion(
            url,
            Myselector1 = null,
            Myselector2 = null,
            registro = {},
            callback = []
        ) {
            this.mensaje_carga = "Cargando resultados por favor espere...";
            this.ajax_estado = 1;
            var formData = new FormData();
            
            // Obtener el primer archivo
            var imagefile1 = document.querySelector("#" + Myselector1);
            if (imagefile1 && imagefile1.files[0]) {
                formData.append("fileDato1", imagefile1.files[0]);
            }
            
            // Obtener el segundo archivo
            var imagefile2 = document.querySelector("#" + Myselector2);
            if (imagefile2 && imagefile2.files[0]) {
                formData.append("fileDato2", imagefile2.files[0]);
            }
            
            // Añadir los datos adicionales
            var str_datos = JSON.stringify(registro);
            formData.append("data", str_datos);
            
            axios
                .post(url, formData, {
                    headers: { "Content-type": "multipart/form-data" },
                })
                .then((respuesta) => {
                    if (callback.length > 0) {
                        this.mensaje_carga = "";
                        this.ajax_estado = 0;
                        callback.forEach((element) => {
                            if (element != null) {
                                element(respuesta.data);
                            }
                        });
                    }
                })
                .catch((error) => {
                    console.error("Error en la solicitud:", error);
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;
                });
        },
        ajax_datatable_peticion(id, pageLength = 10, btnExportar = false) {
            // Destruye la tabla si está inicializada anteriormente
            if ($.fn.dataTable.isDataTable(`#${id}`)) {
                const table = $(`#${id}`).DataTable();
                table.destroy();
            }
            let order = [0, "desc"];
            if (id == "table_ingenierias") {
                order = [1, "asc"];
            } else if (id == "tabla_configuraciones_cotizaciones_lines" || id == "table_solicitudes") {
                order = [];
            }
            this.$nextTick(() => {
                console.log(id);
                $(`#${id}`).DataTable({
                    order: order,
                    pageLength: pageLength,
                    searching: false,
                    destroy: true,
                    bPaginate: true,
                    bLengthChange: false,
                    bInfo: true,
                    bFilter: true,
                    dom: btnExportar ? "Bfrtip" : "frtip", // Mostrar botones solo si btnExportar es true
                    buttons: btnExportar
                        ? [
                              {
                                  extend: "excelHtml5",
                                  text: '<i class="ri ri-file-excel-2-line"></i>&nbsp;Exportar',
                                  className: "", // Elimina las clases predeterminadas
                                  init: function (api, node, config) {
                                      $(node)
                                          .removeClass(
                                              "dt-button buttons-excel buttons-html5"
                                          ) // Elimina las clases originales
                                          .addClass("btn btn-soft-success"); // Añade las clases deseadas
                                  },
                                  exportOptions: {
                                      columns: ":visible", // Exporta solo las columnas visibles
                                  },
                              },
                          ]
                        : [],
                    language: {
                        decimal: "",
                        emptyTable: "No hay información",
                        info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                        infoEmpty: "Mostrando 0 to 0 of 0 Entradas",
                        infoFiltered: "(Filtrado de _MAX_ total entradas)",
                        infoPostFix: "",
                        thousands: ",",
                        lengthMenu: "Mostrar _MENU_ Entradas",
                        loadingRecords: "Cargando...",
                        processing: "Procesando...",
                        search: "Buscar:",
                        zeroRecords: "Sin resultados encontrados",
                        paginate: {
                            first: '<i class="fas fa-angle-double-left"></i>',
                            last: '<i class="fas fa-angle-double-right"></i>',
                            next: '<i class="fas fa-angle-right"></i>',
                            previous: '<i class="fas fa-angle-left"></i>',
                        },
                    },
                });
            });
        },
        ajax_peticion_exportar(
            url,
            datos = null,
            callback = [],
            nombreArchivo = "preliquidacion.xlsx"
        ) {
            this.mensaje_carga = "Cargando resultados por favor espere...";
            this.ajax_estado = 1;
            var formData = new FormData();
            // Pregunto si se estan enviando datos para operaciones
            if (datos != null) {
                var str_datos = JSON.stringify(datos);
                formData.append("data", str_datos);
            }
            axios
                .post(url, formData, {
                    headers: { "Content-Type": "multipart/form-data" },
                    responseType: "blob", // Importante para manejar blobs
                })
                .then((respuesta) => {
                    // Crear un enlace para descargar el archivo
                    const url = window.URL.createObjectURL(
                        new Blob([respuesta.data])
                    );
                    const link = document.createElement("a");
                    link.href = url;
                    link.setAttribute("download", nombreArchivo);
                    document.body.appendChild(link);
                    link.click();
                    link.parentNode.removeChild(link);
                    if (callback.length > 0) {
                        this.mensaje_carga = "";
                        this.ajax_estado = 0;
                        callback.forEach((element) => {
                            if (element != null) {
                                element(respuesta.data);
                                $("#customizerclose-btn").click();
                            }
                        });
                    }
                })
                .catch(async (error) => {
                    console.error("Error en la solicitud:", error);
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;

                    // Con responseType "blob" el JSON de error del servidor
                    // también llega como blob: se lee para mostrar su mensaje.
                    let mensaje =
                        "No se pudo generar el archivo. Intenta nuevamente.";
                    const datosError = error && error.response && error.response.data;
                    if (datosError instanceof Blob) {
                        try {
                            const cuerpo = JSON.parse(await datosError.text());
                            mensaje = cuerpo.Respuesta || mensaje;
                        } catch (e) {}
                    } else if (!error || !error.response) {
                        mensaje =
                            "No se pudo completar la solicitud. Verifica tu conexión e intenta nuevamente.";
                    }

                    Swal.fire({
                        icon: "error",
                        title: "Error al exportar",
                        text: mensaje,
                    });
                });
        },
        ajax_validarCorreoElectronico(correo) {
            // Expresión regular para validar la estructura del correo electrónico
            var expresionRegular =
                /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            // Validar la estructura del correo electrónico
            if (expresionRegular.test(correo)) {
                return true; // El correo electrónico es válido
            } else {
                return false; // El correo electrónico es inválido
            }
        },
        ajax_get_peticion(ruta, datos = null) {
            axios
                .get(ruta, {
                    params: datos,
                })
                .then((response) => {
                    console.log(response.data.message);
                    // Realizar acciones después de recibir la respuesta
                })
                .catch((error) => {
                    console.error(error);
                });
        },
        formatear_numeros_heyner(
            n = 0,
            decimals = 2,
            decimalSeparator = ",",
            thousandSeparator = "."
        ) {
            // console.log("formato");
            if (isNaN(n) || n == null) {
                n = 0;
            }
            // Asegurarse de que el número tiene los decimales deseados
            n = parseFloat(n).toFixed(decimals);
            // Separar la parte entera de la parte decimal
            let parts = n.toString().split(".");
            // Reemplazar la expresión regular para los separadores de miles
            parts[0] = parts[0].replace(
                /\B(?=(\d{3})+(?!\d))/g,
                thousandSeparator
            );
            // Juntar la parte entera y la decimal con el separador decimal
            return parts.join(decimalSeparator);
        },
        formatear_numeros(
            n = 0,
            decimals = 2,
            decimalSeparator = ",",
            thousandSeparator = "."
        ) {
            if (isNaN(n) || n == null) {
                return "0" + decimalSeparator + "00".substring(0, decimals);
            }
            // Convertir a string
            let numStr = n.toString();
            // Separar la parte entera de la parte decimal
            let parts = numStr.split(".");
            // Formatear la parte entera con separadores de miles
            parts[0] = parts[0].replace(
                /\B(?=(\d{3})+(?!\d))/g,
                thousandSeparator
            );
            // Asegurarse de que la parte decimal exista
            if (parts.length > 1) {
                // Si la parte decimal es más corta que el número deseado de decimales, agregar ceros
                parts[1] =
                    parts[1].length >= decimals
                        ? parts[1].substring(0, decimals)
                        : parts[1] + "0".repeat(decimals - parts[1].length);
            } else if (decimals > 0) {
                // Si no hay parte decimal y se desean decimales, agregarla
                parts.push("0".repeat(decimals));
            }
            // Juntar la parte entera y la decimal con el separador decimal
            return parts.join(decimalSeparator);
        },

        enviar_correo_estandar(destinatariosArray, asunto, CuerpoMensaje) {
            // Obtén el host actual
            const currentHost = window.location.host;
            // Define el nombre de la imagen (puedes cambiarlo según tus necesidades)
            const imageName = "logoSkala.png";
            // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
            const imgSrc = `http://skala.sodeker.com/storage/imagenes/logoSkala.png`;
            // Convierte el array de destinatarios a una cadena JSON
            let destinatariosJSON = JSON.stringify(destinatariosArray);
            // let destinatariosJSON = JSON.stringify(["desarrollo@sodeker.co", "hasbel.africano@sodeker.co", "daniel.rincon@sodeker.co", "desarrollo2@sodeker.co", "soporte@sodeker.co", "asesor@skala.com", "asistente@skala.com"]);
            // Crea el objeto de correo
            let registroCorreo = {
                destinatariosArray: destinatariosJSON,
                asunto: asunto,
                cuerpoHtml: `<!DOCTYPE html>
                <html>
                <head>
                <title>${asunto}</title> 
                    <style>                       
                            .container {background-color: #ffff; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto;}
                            .header {text-align: center; margin-bottom: 25px;}
                    </style>
                </head>
                <body>
                    <div style="width: 100%; font-family: 'Roboto', sans-serif; background-color: transparent; margin: 0; padding: 0;">
                    <table style="width: 100%; background-color: transparent; margin: 0;">
                        <tr>
                        <td></td>
                        <td style="display: block; max-width: 1200px; margin: 0 auto;">
                            <div style="max-width:1200px; margin: 0 auto; padding: 0px;">
                            <table style="width: 100%; border-radius: 3px; margin: 0; border: none;">
                                <tr>
                                <td style="color: #495057; padding: 10px; border-radius: 7px; background-color: #fff;">                                 
                                    <div style="text-align: center; margin-bottom: 15px;">
                                    <img src="${imgSrc}" alt="" height="50">
                                    </div>
                                    <p style="line-height: 1.5; font-size: 24px; text-align: center; font-weight: 500;">${asunto}</p> 
                                    <p>${CuerpoMensaje}</p>                                 
                                </td>
                                </tr> 
                            </table>
                            <div style="text-align: center; margin: 0 auto;">
                                <ul style="list-style: none; display: flex; justify-content: center; padding-top: 25px; margin-bottom: 20px; padding-left: 0;">
                                <li style="margin-right: 15px;">
                                    <a href="#" style="color: #495057;"></a>
                                </li>
                                <li style="margin-right: 15px;">
                                    <a href="https://sodeker.com/source/" style="color: #495057; text-decoration: none;">Sodeker.com</a>
                                </li>
                                <li>
                                    <a href="#" style="color: #495057; text-decoration: none;"></a>
                                </li>
                                </ul>
                                <p style="font-size: 14px; color: #98a6ad; margin: 0;">  Skala. Diseñado &amp; Desarrollado por Sodeker SAS </p>
                            </div>
                            </div>
                        </td>
                        </tr>
                    </table>
                    </div>
                </body>
                </html>`,
            };

            this.ajax_peticion("sendMail", registroCorreo, [(respuesta) => {}]);
        },

        nueva_notificacion(
            tipo,
            titulo,
            mensaje,
            modulo,
            destinatarios,
            idRegistro = null
        ) {
            let datos = {
                tipo: tipo,
                titulo: titulo,
                mensaje: mensaje,
                modulo: modulo,
                destinatarios: destinatarios,
                idRegistro: idRegistro,
            };
            this.ajax_peticion("NuevaNotificacion", datos, [
                (respuesta) => {
                    console.log(respuesta);
                },
            ]);
        },

        mostrar_archivo_frame(rutaUrl, extension) {
            if (
                extension == "dwg" ||
                extension == "DWG" ||
                extension == "mc3" ||
                extension == "MC3" ||
                extension == "mp4" ||
                extension == "zip"
            ) {
                Swal.fire({
                    icon: "info",
                    title: "Información",
                    text: "Por favor descargue el archivo para visualizarlo",
                    timer: 1500,
                });
                return false;
            }
            if (
                extension != "pdf" &&
                extension != "png" &&
                extension != "jpg" &&
                extension != "PDF" &&
                extension != "jpeg"
            ) {
                $viewer = "https://view.officeapps.live.com/op/view.aspx?src=";
            } else {
                $viewer = "";
            }
            $("#frame_vale").attr("src", $viewer + rutaUrl);
            $("#iframeModal").modal("show");
        },
        mostrar_archivo_frame_v2(
            rutaUrl,
            extension,
            nombreModal = "iframeModal"
        ) {
            var MostrarModal = true;
            console.log("nombre modal" + nombreModal);
            if (extension == "dwg") {
                Swal.fire({
                    icon: "info",
                    title: "Información",
                    text: "Por favor descargue el archivo para visualizarlo",
                    timer: 1500,
                });
                window.open(rutaUrl, "_blank");
                return false;
            }
            switch (nombreModal) {
                case "iframeModal_global":
                    var iframe = document.getElementById("frame_vale_global");
                    break;
                case "iframeModalSeg":
                    var iframe = document.getElementById("frame_vale_seg");
                    break;
                default:
                    var iframe = document.getElementById("frame_vale");
                    break;
            }
            // const iframe = document.getElementById(nombreModal);
            if (this.isYouTube(rutaUrl)) {
                // Extraer el ID del video de la URL de YouTube
                const videoId = this.obtenerVideoIdDeURL(rutaUrl);
                if (videoId) {
                    iframe.src = `https://www.youtube.com/embed/${videoId}`;
                    iframe.type = "text/html";
                }
            } else {
                switch (extension.toLowerCase()) {
                    case "pdf":
                        iframe.src = rutaUrl;
                        break;
                    case "doc":
                        iframe.src = `https://view.officeapps.live.com/op/view.aspx?src=${rutaUrl}`;
                    case "docx":
                        iframe.src = `https://view.officeapps.live.com/op/view.aspx?src=${rutaUrl}`;
                        break;
                    case "xls":
                    case "xlsx":
                    case "xlsm":
                        iframe.src = `https://view.officeapps.live.com/op/view.aspx?src=${rutaUrl}`;
                        break;
                    case "ppt":
                    case "pptx":
                        iframe.src = `https://view.officeapps.live.com/op/view.aspx?src=${rutaUrl}`;
                        break;
                    case "mp4":
                    case "avi":
                    case "mkv":
                    case "mov":
                        iframe.src = rutaUrl;
                        iframe.type = "video/mp4";
                        break;
                    case "jpg":
                    case "jpeg":
                    case "png":
                    case "gif":
                        iframe.src = rutaUrl;
                        iframe.type = "image";
                        break;
                    // Puedes agregar más casos según los tipos de archivos que necesites manejar
                    default:
                        console.error(
                            `Tipo de archivo no soportado: ${extension}`
                        );
                        window.open(rutaUrl, "_blank");
                        MostrarModal = false;
                        break;
                }
            }
            if (MostrarModal) {
                $("#" + nombreModal).modal("show");
            }
        },
        obtenerVideoIdDeURL(url) {
            const regex =
                /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|\S*?[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
            const match = url.match(regex);
            return match ? match[1] : null;
        },
        isYouTube(url) {
            const pattern =
                /^(https?:\/\/)?(www\.)?(youtube\.com|youtu\.?be)\/.+$/;
            return pattern.test(url);
        },
        ajax_peticion_async(url, datos = null) {
            return new Promise((resolve, reject) => {
                this.mensaje_carga = "Cargando resultados, por favor espere...";
                this.ajax_estado = 1;
                var formData = new FormData();
                // Pregunto si se están enviando datos para operaciones
                if (datos != null) {
                    var str_datos = JSON.stringify(datos);
                    formData.append("data", str_datos);
                }
                axios
                    .post(url, formData, {
                        headers: { "Content-type": "multipart/form-data" },
                    })
                    .then((respuesta) => {
                        this.mensaje_carga = "";
                        this.ajax_estado = 0;
                        resolve(respuesta.data);
                        $("#customizerclose-btn").click();
                    })
                    .catch((error) => {
                        this.mensaje_carga = "";
                        this.ajax_estado = 0;
                        this.manejar_error_ajax(error);
                        reject(error);
                    });
            });
        },
        /**
         * Igual que ajax_peticion pero enviando ademas archivos que ya se tienen en
         * memoria (por ejemplo los que estan en cola en un dropzone), para que el
         * backend guarde todo en una sola peticion y dentro de una transaccion.
         * @param {*} url ##Ruta o nombre de la ruta en el web.php
         * @param {*} datos ##Informacion que se envia en el campo data
         * @param {*} archivos ##Array de objetos File
         * @param {*} campo ##Nombre del campo con el que llegan los archivos al backend
         * @param {*} callback ##Lo que se ejecuta con el resultado de la peticion
         * @param {*} opciones ##{progreso: fn(porcentaje), error: fn(error)}
         */
        ajax_peticion_con_archivos(
            url,
            datos = null,
            archivos = [],
            campo = "archivos",
            callback = [],
            opciones = {}
        ) {
            this.mensaje_carga = "Cargando resultados por favor espere...";
            this.ajax_estado = 1;
            var formData = new FormData();
            if (datos != null) {
                formData.append("data", JSON.stringify(datos));
            }
            for (var i = 0; i < archivos.length; i++) {
                formData.append(campo + "[]", archivos[i]);
            }
            axios
                .post(url, formData, {
                    headers: { "Content-type": "multipart/form-data" },
                    onUploadProgress: (evento) => {
                        if (
                            typeof opciones.progreso == "function" &&
                            evento.total
                        ) {
                            opciones.progreso(
                                Math.round((evento.loaded * 100) / evento.total)
                            );
                        }
                    },
                })
                .then((respuesta) => {
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;
                    if (callback.length > 0) {
                        callback.forEach((element) => {
                            if (element == null) {
                                return;
                            }
                            // Cada callback va aislado: la petición ya funcionó, así
                            // que un error de la vista no se puede reportar como si
                            // fuera un fallo de conexión.
                            try {
                                element(respuesta.data);
                            } catch (e) {
                                console.error(
                                    "Error procesando la respuesta de " +
                                        url +
                                        ":",
                                    e
                                );
                            }
                        });
                    }
                })
                .catch((error) => {
                    console.error("Falló la petición " + url + ":", error);
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;
                    this.manejar_error_ajax(error);
                    if (typeof opciones.error == "function") {
                        opciones.error(error);
                    }
                });
        },
        ajax_archivos_multiples_peticion(
            url,
            Myselector = null,
            registro = {},
            callback = []
        ) {
            this.mensaje_carga = "Cargando resultados por favor espere...";
            this.ajax_estado = 1;
            var formData = new FormData(); // Usar FormData para enviar archivos
            // Pregunto si se están enviando datos para operaciones
            if (Object.keys(registro).length > 0) {
                var str_datos = JSON.stringify(registro);
                formData.append("data", str_datos);
            }
            var imageFiles = document.querySelector("#" + Myselector).files;
            for (var i = 0; i < imageFiles.length; i++) {
                formData.append("files[]", imageFiles[i]); // Añadir cada archivo individualmente al array de formData
            }
            axios.post(url, formData).then((respuesta) => {
                if (callback.length > 0) {
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;
                    callback.forEach((element) => {
                        if (element != null) {
                            element(respuesta.data);
                        }
                    });
                }
            });
        },
        mostrarMensajeDeCarga() {
            Swal.fire({
                title: "Cargando",
                text: "Por favor, espere...",
                onBeforeOpen: () => {
                    Swal.showLoading();
                },
                imageUrl: "imagenes/circle_loading.gif",
                imageHeight: 200,
                showCancelButton: false, // Elimina el botón de "Cancelar"
                showConfirmButton: false, // Elimina el botón de "Aceptar"
            });
        },
        configurarFlatpickr(tipo = "single") {
            // ? Funcion inicializar la libreria flatpickr para los campos de fecha y configurar el idioma
            const config_flatpickr = {
                mode: tipo,
                altInput: true,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                locale: {
                    firstDayOfWeek: 1,
                    weekdays: {
                        shorthand: [
                            "Dom",
                            "Lun",
                            "Mar",
                            "Mie",
                            "Jue",
                            "Vie",
                            "Sab",
                        ],
                        longhand: [
                            "Domingo",
                            "Lunes",
                            "Martes",
                            "Miércoles",
                            "Jueves",
                            "Viernes",
                            "Sábado",
                        ],
                    },
                    months: {
                        shorthand: [
                            "Ene",
                            "Feb",
                            "Mar",
                            "Abr",
                            "May",
                            "Jun",
                            "Jul",
                            "Ago",
                            "Sep",
                            "Oct",
                            "Nov",
                            "Dic",
                        ],
                        longhand: [
                            "Enero",
                            "Febrero",
                            "Marzo",
                            "Abril",
                            "Mayo",
                            "Junio",
                            "Julio",
                            "Agosto",
                            "Septiembre",
                            "Octubre",
                            "Noviembre",
                            "Diciembre",
                        ],
                    },
                },
            };
            console.log(tipo);

            return config_flatpickr;
        },
        CrearMensajeSmsGlobal(destinatarios, mensaje) {
            return;

            let url = "crearMensajeSmsGlobal";
            console.log("Envío de Correo Estándar");

            // Crear un objeto con los datos a enviar
            let datos = {
                destinatarios: destinatarios,
                mensaje: mensaje,
            };
            // Crear una instancia de FormData
            let formData = new FormData();
            // Si hay datos, convertirlos en una cadena JSON y añadirlos a formData
            if (datos != null) {
                var str_datos = JSON.stringify(datos);
                formData.append("data", str_datos);
            }
            // Enviar la solicitud POST con axios
            axios
                .post(url, formData, {
                    headers: { "Content-type": "multipart/form-data" },
                })
                .then((respuesta) => {})
                .catch((error) => {
                    console.error("Error en la solicitud:", error);
                });
        },

        obtenerLetrasInicialesPalabras(texto, cantidadPalabras = 2) {
            if (!texto) return "";

            // Dividir el texto en palabras
            const palabras = texto.split(" ");

            // Tomar las primeras dos palabras y extraer sus primeras letras
            const iniciales = palabras
                .slice(0, cantidadPalabras)
                .map((palabra) => palabra.charAt(0).toUpperCase());

            // Unir las iniciales
            return iniciales.join("");
        },

        formatearNumeroGlobal(context, keyPath) {
            // Acceder dinámicamente a la propiedad usando la ruta proporcionada en el contexto del componente actual
            let valor = this.obtenerValorPorRuta(context, keyPath);

            // Eliminar cualquier carácter no numérico excepto comas
            valor = valor.replace(/[^0-9,]/g, "");

            // Eliminar cualquier punto existente
            valor = valor.replace(/\./g, "");

            // Separar en parte entera y decimal
            let partes = valor.split(",");

            // Formatear la parte entera con puntos
            partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");

            // Reunir las partes y actualizar el valor
            this.establecerValorPorRuta(context, keyPath, partes.join(","));
        },
        // Método para acceder a valores anidados dinámicamente
        obtenerValorPorRuta(obj, path) {
            return path.split(".").reduce((o, i) => o[i], obj);
        },
        // Método para establecer valores anidados dinámicamente
        establecerValorPorRuta(obj, path, value) {
            let keys = path.split(".");
            let lastKey = keys.pop();
            let target = keys.reduce((o, i) => o[i], obj);
            target[lastKey] = value;
        },
        FormatearNumeroMostrar(numero) {
            if (numero == 0) return "0";
            if (!numero) return "";

            // Convertimos el número a un string y verificamos si tiene decimales
            let partes = numero.toString().split(".");

            // Formateamos la parte entera con separadores de miles
            partes[0] = partes[0].replace(/\B(?=(\d{3})+(?!\d))/g, ".");

            // Si hay decimales y son mayores que 0, los mostramos con coma
            if (partes[1] && parseInt(partes[1]) > 0) {
                partes[1] = partes[1].substring(0, 2); // Limitar a dos decimales
                return partes.join(","); // Unir con coma como separador decimal
            }

            return partes[0]; // Si los decimales son 0, solo mostrar la parte entera
        },
        // numeralFormatting(input_element) {
        //     new Cleave(input_element, {
        //         numeral: true,
        //         numeralDecimalMark: ",",
        //         delimiter: ".",
        //         numeralThousandsGroupStyle: "thousand",
        //     });
        // },
        numeralFormatting(input_selector) {
            const elements = document.querySelectorAll(input_selector);

            elements.forEach((el) => {
                // Si ya hay una instancia de Cleave, destruirla
                if (el.cleave) {
                    el.cleave.destroy();
                }

                // Crear nueva instancia de Cleave y asociarla al elemento
                el.cleave = new Cleave(el, {
                    numeral: true,
                    numeralDecimalMark: ",",
                    delimiter: ".",
                    numeralThousandsGroupStyle: "thousand",
                });
            });
        },

        convertirFechaMostrar(fechaISO) {
            if (!fechaISO) {
                return "";
            }
            // Definir los nombres abreviados de los meses en español
            const meses = [
                "ENE",
                "FEB",
                "MAR",
                "ABR",
                "MAY",
                "JUN",
                "JUL",
                "AGO",
                "SEP",
                "OCT",
                "NOV",
                "DIC",
            ];

            // Dividir la fecha en partes (año, mes, día)
            const [anio, mes, dia] = fechaISO.split("-");

            // Convertir el mes al formato deseado
            const mesAbreviado = meses[parseInt(mes, 10) - 1];

            // Retornar la fecha en el formato "DD MMM YYYY"
            return `${parseInt(dia, 10)} ${mesAbreviado} ${anio}`;
        },

        formatInputMiles(event, object, field, decimal = true) {
            // console.log(event);
            // console.log(object);
            // console.log(field);
            const inputElement = event.target;
            // Obtén el valor ingresado y reemplaza todo lo que no sea un número o coma
            let value = inputElement.value.replace(/[^0-9,]/g, "");
            // Asegúrate de que haya como máximo un separador decimal (coma)
            if (decimal) {
                let parts = value.split(",");
                if (parts.length > 2) {
                    value = parts[0] + "," + parts[1].slice(0, 2); // Limita a cinco decimales
                }
            } else {
                value = value.replace(/[^0-9]/g, ""); // Remover cualquier carácter no numérico
            }

            // Ahora inicializamos Cleave.js para formatear el valor
            const cleaveInstance = new Cleave(inputElement, {
                numeral: true,
                numeralDecimalMark: ",",   // Usamos coma como separador decimal
                delimiter: ".",            // Usamos punto como separador de miles
                numeralThousandsGroupStyle: "thousand", // Miles con puntos
                numeralDecimalScale: 2, // <-- Esta línea permite hasta 5 decimales
            });

            // Establecer el valor crudo (sin formato visual)
            cleaveInstance.setRawValue(value);

            // Actualiza el modelo con el valor crudo
            object[field] = cleaveInstance.getRawValue();

            // Actualiza el campo de entrada con el valor formateado
            inputElement.value = cleaveInstance.getFormattedValue();

            console.log(`Valor formateado: ${cleaveInstance.getFormattedValue()}`);
            console.log(`Valor crudo: ${cleaveInstance.getRawValue()}`);
        },
        
        ConvertirFecha(fechaOriginal) {
            // Verificar si la fecha es nula, vacía o no definida
            if (!fechaOriginal) {
                return null; // Devolver null si la fecha es nula o vacía
            }
            // Normalizar la fecha a minúsculas para manejar consistencia en el mes
            fechaOriginal = fechaOriginal.toLowerCase();
            // Comprobar si el formato es YYYY-MM-DD
            if (/^\d{4}-\d{2}-\d{2}$/.test(fechaOriginal)) {
                return fechaOriginal; // Si ya está en el formato YYYY-MM-DD, devolverlo tal cual
            }
            // Comprobar si el formato es DD MMM YYYY
            const meses = [
                "ene",
                "feb",
                "mar",
                "abr",
                "may",
                "jun",
                "jul",
                "ago",
                "sep",
                "oct",
                "nov",
                "dic",
            ];
            const partes = fechaOriginal.split(" ");
            if (partes.length == 3) {
                const dia = partes[0];
                const mesTexto = partes[1];
                const año = partes[2];
                // Convertir el mes de texto a número
                const mes = meses.indexOf(mesTexto) + 1;
                if (mes == 0) {
                    return null; // Devolver null si el mes no es válido
                }
                // Asegurarse de que el mes tenga dos dígitos
                const mesConDosDigitos = mes < 10 ? `0${mes}` : mes;
                // Construir la fecha en formato YYYY-MM-DD
                return `${año}-${mesConDosDigitos}-${dia}`;
            }
            // Si no coincide con ninguno de los formatos, devolver null o manejar según sea necesario
            return null;
        },
        fechaColombia() {
            let fechaUTC = new Date();
            // Obtener la fecha y hora en la zona horaria de Bogotá
            let opciones = {
                timeZone: "America/Bogota",
                year: "numeric",
                month: "2-digit",
                day: "2-digit",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
                hour12: false,
            };

            // Crear un objeto con las partes individuales de la fecha
            let formatter = new Intl.DateTimeFormat("es-CO", opciones);
            let partes = formatter.formatToParts(fechaUTC);

            // Extraer las partes necesarias
            let año = partes.find((p) => p.type == "year").value;
            let mes = partes.find((p) => p.type == "month").value;
            let dia = partes.find((p) => p.type == "day").value;
            let hora = partes.find((p) => p.type == "hour").value;
            let minuto = partes.find((p) => p.type == "minute").value;
            let segundo = partes.find((p) => p.type == "second").value;

            // Formatear la fecha final
            let fechaColombia = `${año}-${mes}-${dia} ${hora}:${minuto}:${segundo}`;
            return fechaColombia;
        },

        /**
         * Convierte fecha de formato YYYY-MM-DD HH:mm a formato MMM DD, YYYY HH:mm AM/PM
         * @param {string} fechaOriginal - Fecha en formato "2025-10-01 10:46"
         * @returns {string} - Fecha en formato "Oct 01, 2025 10:46 AM"
         */
        formatearFechaHora(fechaOriginal) {
            if (!fechaOriginal) {
                return "";
            }

            // Nombres de los meses en inglés abreviados
            const mesesFormat = [
                "Ene", "Feb", "Mar", "Abr", "May", "Jun",
                "Jul", "Ago", "Sep", "Oct", "Nov", "Dic"
            ];

            try {
                // Separar fecha y hora
                const [fecha, hora] = fechaOriginal.split(" ");
                
                if (!fecha || !hora) {
                    return fechaOriginal; // Retornar original si no tiene el formato esperado
                }

                // Separar componentes de la fecha
                const [año, mes, dia] = fecha.split("-");
                
                // Separar componentes de la hora
                const [horas, minutos] = hora.split(":");
                
                // Convertir hora a formato 12 horas
                let hora12 = parseInt(horas);
                const ampm = hora12 >= 12 ? "PM" : "AM";
                
                if (hora12 === 0) {
                    hora12 = 12; // Medianoche es 12 AM
                } else if (hora12 > 12) {
                    hora12 = hora12 - 12; // Convertir PM
                }

                // Obtener el mes abreviado
                const mesAbreviado = mesesFormat[parseInt(mes) - 1];
                
                // Formatear el día con cero inicial si es necesario
                const diaFormateado = dia.padStart(2, '0');
                
                // Construir la fecha final
                return `${mesAbreviado} ${diaFormateado}, ${año} ${hora12}:${minutos} ${ampm}`;
                
            } catch (error) {
                console.error("Error al convertir fecha:", error);
                return fechaOriginal; // Retornar original en caso de error
            }
        },
        formatoFechaTimestamp(timestamp, incluirHora = false) {
            if (!timestamp) {
                return "";
            }
            const date = new Date(timestamp);

            // Fecha en español (mes abreviado)
            const fecha = date.toLocaleDateString("es-ES", {
                year: "numeric",
                month: "short",
                day: "numeric",
            });

            if (!incluirHora) {
                return fecha;
            }

            // Hora en inglés para que muestre AM/PM sin puntos
            const hora = date.toLocaleTimeString("en-US", {
                hour: "2-digit",
                minute: "2-digit",
                hour12: true,
            });

            // Unimos fecha en español con hora en formato AM/PM
            return `${fecha}, ${hora}`;
        },


    },
});
