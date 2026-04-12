var vue_menu_ingreso_personal = new Vue({
    el: "#app",
    data: {
        mostrarBuscar: false,
        autoCompleteJSPersonalInstance: null,
        obras: [],
        intervalo: null,
        id_obra: "",
        nombre_obra: "",
        personal: [],
        personalold: [],
        ingresos: [],
        ingresosold: [],
        totalIngresos: 0,
        fecha_actual: "",
        hora_ingreso: "",
        registroPersonal: {
            id_obra: "",
            nombre_obra: "",
            nombre_personal: "",
            identificacion: "",
            id_personal: "",
            fecha_ingreso: "",
            fecha_salida: "",
            hora_ingreso: "",
            hora_salida: "",
            novedad: "",
            observaciones: "",
            tipo: "",
        },
        btnNostrar: "",
        imagen_fondo_azul: "",
    },
    methods: {
        MostrarBuscar() {
            this.mostrarBuscar = !this.mostrarBuscar;
            InicizarAjustar();
        },
        ListarPersonal(id_personal) {
            this.personal = [];
            this.personalold = [];
            this.ObtenerFechaActualColombia();
            const payloadListarIngreso = {
                filtro_ingreso_obra: true,
                fecha_referencia: this.fecha_actual,
            };
            vue_global.ajax_peticion("ListarPersonal", payloadListarIngreso, [
                (respuesta) => {
                    this.personal = respuesta.personal;
                    this.personalold = respuesta.personal;
                    if (
                        this.btnNostrar == "Nuevo" ||
                        this.btnNostrar == "NuevaAusencia"
                    ) {
                        this.$nextTick(() => {
                            // Filtrar los elementos según `ingresosold`
                            this.ingresosold.forEach((ingreso) => {
                                if (ingreso.hora_salida == null) {
                                    // Encontrar el índice en `personal`
                                    const index = this.personal.findIndex(
                                        (personal) =>
                                            personal.id == ingreso.id_personal
                                    );
                                    if (index > -1) {
                                        // Remover el elemento de `personal`
                                        this.personal.splice(index, 1);
                                    }
                                }
                            });
                            let temporal = this.personal.map(
                                (cliente) =>
                                    `${cliente.identificacion} -  ${cliente.nombre} `
                            );
                            this.InicializarPersonalAutocompletar(temporal);
                            if (id_personal) {
                                this.LLenarInputPersonal(id_personal);
                            }
                        });
                    }
                },
            ]);
        },
        InicializarPersonalAutocompletar(temporal) {
            // Destruir instancia anterior si existe
            if (this.autoCompleteJSPersonalInstance) {
                // Remueve eventos manualmente si es necesario
                this.autoCompleteJSPersonalInstance.unInit(); // Solo destruye si la instancia existe
            }
            // Crea una nueva instancia de autocompletado con los datos actuales
            this.autoCompleteJSPersonalInstance = new autoComplete({
                placeHolder: "Ingrese Identificación o Nombre",
                data: {
                    src: temporal, // Nuevos datos
                    cache: false, // Asegura que no se guarde en caché
                },
                resultItem: {
                    highlight: true,
                },
                selector: "#autoCompletePersonal",
                events: {
                    input: {
                        selection: (event) => {
                            const selection = event.detail.selection.value;
                            const [identificacion, nombre] =
                                selection.split(" - "); // Divide en identificación y nombre
                            this.autoCompleteJSPersonalInstance.input.value = `${identificacion} - ${nombre}`;
                            const selectedOption = this.personal.find(
                                (option) =>
                                    option.identificacion == identificacion
                            );
                            if (selectedOption) {
                                this.registroPersonal.id_personal =
                                    selectedOption.id;
                            } else {
                                this.registroPersonal.id_personal = "";
                            }
                        },
                    },
                },
            });
        },

        ActualizarHora() {
            // Crear un objeto Date con la zona horaria de Colombia (GMT-5)
            const fecha = new Date();

            // Usar toLocaleString para personalizar el formato de la hora
            let horaColombia = fecha.toLocaleString("es-CO", {
                timeZone: "America/Bogota",
                hour: "2-digit", // Formato de 2 dígitos para la hora
                minute: "2-digit", // Formato de 2 dígitos para los minutos
                second: "2-digit", // Formato de 2 dígitos para los segundos
                hour12: false, // Formato de 24 horas (militar)
            });

            // Actualizar el contenido del elemento con la hora actual
            this.hora_ingreso = horaColombia;
        },
        NuevoIngresoPersonal() {
            this.VaciarCampos();
            this.btnNostrar = "Nuevo";
            this.$nextTick(() => {
                // Crear una copia de `personalold` para evitar referencias directas
                this.personal = JSON.parse(JSON.stringify(this.personalold));

                // Filtrar los elementos según `ingresosold`
                this.ingresosold.forEach((ingreso) => {
                    if (ingreso.hora_salida == null) {
                        // Encontrar el índice en `personal`
                        const index = this.personal.findIndex(
                            (personal) =>
                                personal.id === ingreso.id_personal &&
                                ingreso.tipo != 2
                        );
                        if (index > -1) {
                            // Remover el elemento de `personal`
                            this.personal.splice(index, 1);
                        }
                    }
                });
                // Guardar el identificador del intervalo
                let temporal = this.personal.map(
                    (cliente) =>
                        `${cliente.identificacion} -  ${cliente.nombre} `
                );
                // Selecciona el elemento del offcanvas
                const offcanvasElement =
                    document.getElementById("canvasNuevoIngreso");
                // Crea una instancia de Bootstrap Offcanvas
                const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
                // Abre el offcanvas
                offcanvas.show();
                this.InicializarPersonalAutocompletar(temporal);
            });
        },
        NuevoPersonal() {
            this.$refs.compModalPersonal.Nuevo();
        },
        ListarObrasEstadoRadicado() {
            vue_global.ajax_peticion("ListarObrasEstadoRadicado", null, [
                (respuesta) => {
                    this.obras = respuesta.obras;
                    this.$nextTick(() => {
                        //buscar en respuesta.personal la obra que tenga el id_obra
                        let obra = respuesta.obras.find(
                            (obra) => obra.id == this.id_obra
                        );
                        this.nombre_obra = obra.nombre;

                        InicizarAjustar();
                    });
                },
            ]);
        },
        ObtenerFechaActualColombia() {
            // Crear un objeto Date con la zona horaria de Colombia
            const fecha = new Date().toLocaleString("es-CO", {
                timeZone: "America/Bogota",
                year: "numeric",
                month: "2-digit",
                day: "2-digit",
            });
            // La fecha resultante está en formato DD/MM/YYYY, por lo que la reordenamos
            const [dia, mes, anio] = fecha.split("/");
            // Retornar en formato YYYY-MM-DD
            this.fecha_actual = `${anio}-${mes}-${dia}`;
        },
        FormatearFecha(dateString) {
            // Verificar si la entrada es null o una cadena vacía
            if (!dateString) {
                return "";
            }

            // Crear un objeto Date en UTC a partir de la cadena de fecha
            const [año, mes, dia] = dateString.split("-");
            const date = new Date(Date.UTC(año, mes - 1, dia));

            // Verificar si la fecha es válida
            if (isNaN(date.getTime())) {
                return "";
            }

            // Array de meses en español
            const meses = [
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
            ];
            // Extraer el día, mes y año
            const diaDelMes = String(date.getUTCDate()).padStart(2, "0"); // Asegurar dos dígitos
            const mesTexto = meses[date.getUTCMonth()];
            const añoTexto = date.getUTCFullYear();
            // Retornar el formato deseado
            return `${diaDelMes} ${mesTexto} ${añoTexto}`;
        },
        FormatoHora12(horaMilitar) {
            if (!horaMilitar) {
                return "";
            }
            // Dividimos la hora militar en horas, minutos y segundos
            const [horas, minutos, segundos] = horaMilitar
                .split(":")
                .map(Number);

            // Determinamos si es AM o PM
            const periodo = horas >= 12 ? "PM" : "AM";

            // Convertimos la hora a formato de 12 horas
            const horas12 = horas % 12 || 12; // Si la hora es 0 o 12, debe ser 12 en formato de 12 horas

            // Formateamos la hora en el formato deseado
            return `${horas12}:${String(minutos).padStart(2, "0")}:${String(
                segundos
            ).padStart(2, "0")} ${periodo}`;
        },
        GuardarIngresoPersonal() {
            let input = $("#autoCompletePersonal").val();
            if (input == null || input == undefined || input == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione una persona",
                });
                return false;
            }
            if (this.registroPersonal.id_personal == "" || this.registroPersonal.id_personal == null || this.registroPersonal.id_personal == 0) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione una persona",
                });
                return false;
            }
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro que desea guardar este ingreso?",
                    text: "El registro se guardará",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let fecha_ingreso = this.fecha_actual;
                        let fecha_formateada =
                            this.ConvertirFecha(fecha_ingreso);
                        let hora_ingreso = this.hora_ingreso;
                        let hora_formateada =
                            this.ConvertirHora24(hora_ingreso);
                        let registro = {
                            id_personal: this.registroPersonal.id_personal,
                            id_obra: this.id_obra,
                            fecha_ingreso: fecha_formateada,
                            hora_ingreso: hora_formateada,
                            observaciones: this.registroPersonal.observaciones,
                        };
                        vue_global.ajax_peticion(
                            "GuardarIngresoPersonal",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarIngresos();
                                        this.CerrarOffcanvas();
                                        console.log("entro");
                                    }
                                },
                            ]
                        );
                    }
                });
        },
        CerrarOffcanvas() {
            $("#canvasNuevoIngreso").offcanvas("hide");
        },
        ListarIngresos() {
            let registro = {
                id_obra: this.id_obra,
            };
            this.ingresos = [];
            this.ingresosold = [];
            this.totalIngresos = 0;
            vue_global.ajax_peticion("ListarIngresos", registro, [
                (respuesta) => {
                    // Ordenar el array según los criterios
                    const asistenciaOrdenada = respuesta.asistencia_obras.sort(
                        (a, b) => {
                            // 1. Priorizar los que tienen hora_salida null
                            if (a.hora_salida == null && b.hora_salida != null)
                                return -1;
                            if (a.hora_salida != null && b.hora_salida == null)
                                return 1;

                            // 2. Si ambos tienen hora_salida null, ordenar por hora_ingreso de forma descendente
                            if (
                                a.hora_salida == null &&
                                b.hora_salida == null
                            ) {
                                if (a.hora_ingreso > b.hora_ingreso) return -1;
                                if (a.hora_ingreso < b.hora_ingreso) return 1;
                                return 0;
                            }

                            // 3. Si ambos tienen hora_salida != null, ordenar por hora_salida de forma descendente
                            if (a.hora_salida > b.hora_salida) return -1;
                            if (a.hora_salida < b.hora_salida) return 1;
                            return 0;
                        }
                    );

                    // Asignar resultados ordenados
                    this.ingresos = asistenciaOrdenada;
                    this.ingresosold = asistenciaOrdenada;
                    //contar los ingresos donde la hora_salida sea null y guardar el totoal en this.totalIngresos
                    this.totalIngresos = this.ingresos.filter(
                        (ingreso) =>
                            ingreso.hora_salida == null && ingreso.tipo != 2
                    ).length;
                },
            ]);
        },
        ConvertirHora24(hora) {
            // Convertimos la hora a minúsculas para evitar problemas con mayúsculas/minúsculas
            hora = hora.trim().toLowerCase();
            // Creamos un objeto Date a partir de la hora
            let fecha = new Date("1970-01-01T" + hora);

            // Obtenemos las horas, minutos y segundos en formato 24 horas
            let horas = fecha.getHours().toString().padStart(2, "0");
            let minutos = fecha.getMinutes().toString().padStart(2, "0");
            let segundos = fecha.getSeconds().toString().padStart(2, "0");

            // Retornamos la hora formateada en formato militar
            return `${horas}:${minutos}:${segundos}`;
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

        VaciarCampos() {
            this.registroPersonal.id_personal = "";
            this.registroPersonal.fecha_ingreso = "";
            this.registroPersonal.hora_ingreso = "";
            this.registroPersonal.fecha_salida = "";
            this.registroPersonal.hora_salida = "";
            this.registroPersonal.nombre_personal = "";
            this.registroPersonal.identificacion = "";
            this.registroPersonal.nombre_obra = "";
            this.registroPersonal.novedad = "";
            this.registroPersonal.observaciones = "";
            this.registroPersonal.tipo = "";
            $("#autoCompletePersonal").val("");
        },
        MostrarPersonal(item) {
            this.VaciarCampos();
            // con el item.id_obra buscar el nombre de la obra en this.personal
            let obra = this.obras.find((obra) => obra.id == item.id_obra);
            this.registroPersonal.nombre_obra = obra.nombre;
            //con el item.id_personal buscar el nombre del personal en this.personal
            let personal = this.personalold.find(
                (personal) => personal.id == item.id_personal
            );
            this.registroPersonal.nombre_personal = personal.nombre;
            this.registroPersonal.identificacion = personal.identificacion;
            //tomar de item las hora_ingreso y fecha_ingreso
            this.registroPersonal.fecha_ingreso = item.fecha_ingreso;
            this.registroPersonal.hora_ingreso = item.hora_ingreso;
            this.registroPersonal.hora_salida = item.hora_salida;
            this.registroPersonal.fecha_salida = this.fecha_actual;
            this.registroPersonal.id_asistencia_obra = item.id;
            this.registroPersonal.tipo = item.tipo;
            this.registroPersonal.novedad = item.novedad;
            this.registroPersonal.observaciones = item.observaciones;

            // Selecciona el elemento del offcanvas
            const offcanvasElement = document.getElementById(
                "offcanvas_mostrar_personal"
            );
            // Crea una instancia de Bootstrap Offcanvas
            const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
            // Abre el offcanvas
            offcanvas.show();
        },
        CargarImagen() {
            const img = new Image();
            img.onload = () => {
                this.imagenFondoAzul = img.src; // Guardar la URL de la imagen precargada
            };
            img.src = "imagenes/fondo_azul_grisaceo.jpeg"; // Ruta de la imagen
        },
        ReportarSalida() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¿Está seguro de reportar la salida?",
                    text: "El reporte de salida será guardado.",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, reportar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let fecha_salida = this.fecha_actual;
                        let fecha_formateada =
                            this.ConvertirFecha(fecha_salida);
                        let hora_salida = this.hora_ingreso;
                        let hora_formateada = this.ConvertirHora24(hora_salida);
                        let registro = {
                            id_asistencia_obra:
                                this.registroPersonal.id_asistencia_obra,
                            fecha_salida: fecha_formateada,
                            hora_salida: hora_formateada,
                        };
                        vue_global.ajax_peticion("ReportarSalida", registro, [
                            (respuesta) => {
                                Swal.fire({
                                    icon: respuesta.Tipo,
                                    title: respuesta.Titulo,
                                    text: respuesta.Respuesta,
                                    timer: 1000,
                                });
                                if (respuesta.Tipo == "success") {
                                    this.ListarIngresos();
                                    $("#offcanvas_mostrar_personal").offcanvas(
                                        "hide"
                                    );
                                }
                            },
                        ]);
                    }
                });
        },
        BuscarPersonal() {
            let dato = $("#txt_buscar_personal").val().toLowerCase();
            if (dato == "") {
                this.ingresos = this.ingresosold;
                //contar los ingresos donde la hora_salida sea null y guardar el totoal en this.totalIngresos
                this.totalIngresos = this.ingresos.filter(
                    (ingreso) =>
                        ingreso.hora_salida == null && ingreso.tipo != 2
                ).length;
                return false;
            }
            if (this.ingresosold.length == 0) {
                this.ingresosold = this.ingresos;
            }
            let personas = this.ingresosold;
            let personasFiltradas = $.grep(personas, function (persona) {
                for (let propiedad in persona) {
                    if (persona[propiedad] != null) {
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
            this.ingresos = personasFiltradas;
            //contar los ingresos donde la hora_salida sea null y guardar el totoal en this.totalIngresos
            this.totalIngresos = this.ingresos.filter(
                (ingreso) => ingreso.hora_salida == null && ingreso.tipo != 2
            ).length;
        },
        Volver() {
            localStorage.removeItem("id_obra");
            window.location.href = "menu-seleccionar-obra";
        },
        LLenarInputPersonal(id_personal) {
            console.log(id_personal);
            let personal = this.personalold.find(
                (personal) => personal.id == id_personal
            );
            $("#autoCompletePersonal").val(
                `${personal.identificacion} - ${personal.nombre}`
            );
            this.registroPersonal.id_personal = personal.id;
        },
        RegistrarAusenciaPersonal() {
            this.VaciarCampos();
            this.btnNostrar = "NuevaAusencia";
            this.$nextTick(() => {
                // Crear una copia de `personalold` para evitar referencias directas
                this.personal = JSON.parse(JSON.stringify(this.personalold));

                // Filtrar los elementos según `ingresosold`
                this.ingresosold.forEach((ingreso) => {
                    if (ingreso.hora_salida == null) {
                        // Encontrar el índice en `personal`
                        const index = this.personal.findIndex(
                            (personal) => personal.id === ingreso.id_personal
                        );
                        if (index > -1) {
                            // Remover el elemento de `personal`
                            this.personal.splice(index, 1);
                        }
                    }
                });
                // Guardar el identificador del intervalo
                let temporal = this.personal.map(
                    (cliente) =>
                        `${cliente.identificacion} -  ${cliente.nombre} `
                );
                // Selecciona el elemento del offcanvas
                const offcanvasElement =
                    document.getElementById("canvasNuevoIngreso");
                // Crea una instancia de Bootstrap Offcanvas
                const offcanvas = new bootstrap.Offcanvas(offcanvasElement);
                offcanvas.show();
                this.InicializarPersonalAutocompletar(temporal);
            });
        },
        GuardarAusenciaPersonal() {
            let input = $("#autoCompletePersonal").val();
            if (input == null || input == undefined || input == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Seleccione una persona",
                });
                return false;
            }
            if (
                this.registroPersonal.novedad == null ||
                this.registroPersonal.novedad == ""
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese una novedad",
                });
                return false;
            }
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                    title: "¡Alerta!",
                    text: "¿Está seguro que desea guardar esta ausencia?",
                    icon: "warning",
                    showCancelButton: true,
                    showCloseButton: true,
                    confirmButtonText: "Sí, guardar!",
                    cancelButtonText: "No, cancelar!",
                    reverseButtons: true,
                })
                .then((result) => {
                    if (result.isConfirmed) {
                        let registro = {
                            id_personal: this.registroPersonal.id_personal,
                            id_obra: this.id_obra,
                            novedad: this.registroPersonal.novedad,
                            observaciones: this.registroPersonal.observaciones,
                        };
                        vue_global.ajax_peticion(
                            "GuardarAusenciaPersonal",
                            registro,
                            [
                                (respuesta) => {
                                    Swal.fire({
                                        icon: respuesta.Tipo,
                                        title: respuesta.Titulo,
                                        text: respuesta.Respuesta,
                                        timer: 1000,
                                    });
                                    if (respuesta.Tipo == "success") {
                                        this.ListarIngresos();
                                        this.CerrarOffcanvas();
                                    }
                                },
                            ]
                        );
                    }
                });
        },
    },
    mounted() {
        this.id_obra = localStorage.getItem("id_obra");
        if (
            !this.id_obra ||
            this.id_obra == "null" ||
            this.id_obra == "undefined" ||
            isNaN(Number(this.id_obra)) ||
            Number(this.id_obra) <= 0
        ) {
            localStorage.removeItem("id_obra");
            window.location.href = "menu-seleccionar-obra";
            return;
        }
        this.intervalo = setInterval(this.ActualizarHora, 1000); // Actualizar la hora cada segundo
        this.ObtenerFechaActualColombia();
        this.ListarIngresos();
        // Recuperar el id de la obra desde localStorage
        this.ListarPersonal();
        this.ListarObrasEstadoRadicado();
        $("#layout-wrapper").css("display", "");
        $("#cargando-skala").css("display", "none");
        this.CargarImagen();
        InicizarAjustar();
    },
});
