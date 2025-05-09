var vue_plantillas = new Vue({
    el: "#app",
    data: {
        plantillas: [],
        plantillasold: [],
        registroPlantilla: {
            id: "",
            responsable: "",
            prefijo: "",
            condiciones: "",
            porcentaje_desperdicio: "",
            porcentaje_ruptura: "",
            // estado: 0
        },
        btnMostrar: "",
        editor: null,
    },
    methods: {
        vaciarCampos() {
            this.registroPlantilla.id = "";
            this.registroPlantilla.responsable = "";
            this.registroPlantilla.prefijo = "";
            this.registroPlantilla.condiciones = "";
            $('#porcentaje_desperdicio').val("");
            $('#porcentaje_ruptura').val("");
            // this.registroPlantilla.estado = 0
            $(".accion").prop("disabled", false);
        },
        Nuevo() {
            this.btnMostrar = "nuevo";
            this.vaciarCampos();
            $("#modal_plantillas").modal("show");
            this.InicializarEditorPlantilla();
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        Listar(){
            if ($.fn.dataTable.isDataTable("#tabla_plantillas")) {
                let table = $("#tabla_plantillas").DataTable();
                table.destroy();
            }
            this.plantillas = [];
                vue_global.ajax_peticion("ListarPlantillas", null, [
                    (respuesta)=>{
                        this.plantillas = respuesta.plantillas;
                        this.plantillasold = respuesta.plantillas;
                        this.IniciarTabla('tabla_plantillas');
                    }
            ] )
        },
        formatInputMiles(event, object, field, decimal) {
            vue_global.formatInputMiles(event, object, field, decimal);
            let rawValue = object[field];
            // Convertir a número real para comparar
            let numericValue = parseFloat(rawValue.replace(",", "."));
            if (numericValue > 100) {
                Swal.fire({ //Alerta al usuario del delete
                    title: "¡Alerta!",
                    text: "El valor no puede ser mayor a 100%",
                    icon: 'warning',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Ok',
                });
                // Asignar el valor máximo permitido
                const valorMaximo = "";
                object[field] = valorMaximo;
                event.target.value = valorMaximo;
            }
        },        
        GuardarPlantilla(){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons.fire({
                title: "¿Está seguro que desea guardar este registro?",
                text: "El registro se guardará",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "Sí, guardar!",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    // let estado = this.registro.estado ? 1 : 0;
                    if (this.registroPlantilla.responsable == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Responsable"
                        });
                        return false;
                    }
                    if (this.registroPlantilla.prefijo == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Prefijo"
                        });
                        return false;
                    }
                    if (this.registroPlantilla.porcentaje_desperdicio == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Porcentaje Desperdicio"
                        });
                        return false;
                    }
                    if (this.registroPlantilla.porcentaje_ruptura == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Porcentaje Ruptura"
                        });
                        return false;
                    }
                    let condiciones = this.editor.getData();
                    let registro = {
                        "responsable": this.registroPlantilla.responsable,
                        "prefijo": this.registroPlantilla.prefijo,
                        "condiciones": condiciones,
                        "porcentaje_desperdicio": this.registroPlantilla.porcentaje_desperdicio,
                        "porcentaje_ruptura": this.registroPlantilla.porcentaje_ruptura,
                        // "estado": estado,
                    }
                    vue_global.ajax_peticion('GuardarPlantilla', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == "success") {
                                $("#modal_plantillas").modal("hide");
                                this.vaciarCampos();
                                this.Listar();
                            }
                        }
                    ]);
                }
            });
        },
        MostrarPlantilla(id, tipo){
            this.registroPlantilla.id = id;
            let registro ={
                id: id
            }
            vue_global.ajax_peticion('MostrarPlantilla', registro, [
                (respuesta)=>{
                    $("#modal_plantillas").modal("show");    //Abre modal
                    this.registroPlantilla.responsable = respuesta.plantilla.responsable;
                    this.registroPlantilla.prefijo = respuesta.plantilla.prefijo;
                    this.registroPlantilla.condiciones = respuesta.plantilla.condiciones;
                    $('#porcentaje_desperdicio').val(this.FormatoNumeroConMilesDecimales(respuesta.plantilla.porcentaje_desperdicio));
                    $('#porcentaje_ruptura').val(this.FormatoNumeroConMilesDecimales(respuesta.plantilla.porcentaje_ruptura));
                    // this.editor.getData();
                    if (tipo == "ver") {
                        this.btnMostrar = "ver";
                        $(".accion").prop("disabled", true);    //habilitar disable - no editar - disabl es no poder editar
                        // this.InicializarEditorPlantilla();
                    } else {
                        this.btnMostrar = "editar";
                        $(".accion").prop("disabled", false);
                        this.InicializarEditorPlantilla();
                    }
                }
            ])
        },
        ActualizarPlantilla(){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons.fire({
                title: "¿Está seguro que desea actualizar este registro?",
                text: "El registro tomará los cambios",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "Sí, actualizar!",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    // let estado = this.registro.estado == 1 ? true : false;
                    if (this.registroPlantilla.responsable == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Responsable"
                        });
                        return false;
                    }
                    if (this.registroPlantilla.prefijo == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Prefijo"
                        });
                        return false;
                    }
                    if (this.registroPlantilla.porcentaje_desperdicio == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Porcentaje Desperdicio"
                        });
                        return false;
                    }
                    if (this.registroPlantilla.porcentaje_ruptura == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Porcentaje Ruptura"
                        });
                        return false;
                    }
                    let condiciones = this.editor.getData();
                    let registro = {
                        "id": this.registroPlantilla.id,
                        "responsable": this.registroPlantilla.responsable,
                        "prefijo": this.registroPlantilla.prefijo,
                        "condiciones": condiciones,
                        "porcentaje_desperdicio": this.registroPlantilla.porcentaje_desperdicio,
                        "porcentaje_ruptura": this.registroPlantilla.porcentaje_ruptura,
                        // "estado": estado,
                    };
                    vue_global.ajax_peticion('ActualizarPlantilla', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == "success") {
                                $("#modal_plantillas").modal("hide"); //Cerrar modal
                                this.vaciarCampos();
                                this.Listar();
                            }
                        }
                    ]);
                }
            });
        },
        EliminarPlantilla(id){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons.fire({
                title: "¿Está seguro que desea eliminar este registro?",
                text: "El registro se eliminará permanentemente",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "Sí, eliminar!",
                cancelButtonText: "Cancelar",
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    let registro= {
                        'id': id,
                    }
                    vue_global.ajax_peticion('EliminarPlantilla', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == 'success') {
                                this.Listar();
                            }
                        }
                    ]);
                }
            })
        },
        CerrarModal() {
            $("#modal_plantillas").modal("hide");
        },
        BuscarPlantilla() {
            let dato = $("#txt_busqueda_plantilla").val().toLowerCase();
            if (dato == "") {
                this.plantillas = this.plantillasold;
                this.IniciarTabla("tabla_plantillas");
                return false;
            }
            if (this.plantillasold.length == 0) {
                this.plantillasold = this.plantillas;
            }
            let personas = this.plantillasold;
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
            this.plantillas = personasFiltradas;
            this.IniciarTabla("tabla_plantillas");
        },
        InicializarEditorPlantilla() {
            // Inicializar el editor de desarrollo de tarea
            let editorElement = document.getElementById("editor_plantillas");
            if (this.editor) {
                this.editor.setData('');
                this.editor.setData(this.registroPlantilla.condiciones ? this.registroPlantilla.condiciones : "");

                // Aplicar estilo de altura después de que el editor se haya creado
                // this.editor.ui.view.editable.element.setAttribute('style', 'min-height: 120px !important;');
            } else {
                ClassicEditor
                    .create(editorElement)
                    .then(editor => {
                        this.editor = editor;
                        if (this.registroPlantilla.condiciones) {
                            this.editor.setData(this.registroPlantilla.condiciones);
                        }
                        // Aplicar estilo de altura después de que el editor se haya creado
                        // editor.ui.view.editable.element.setAttribute('style', 'min-height: 120px !important;');
                    })
                    .catch(error => {
                        console.error('Error initializing the editor:', error);
                    });
            }
            // if (this.TipoUser != 'developer') {
            //     this.intervaloId = setInterval(() => {
            //         this.GuardarDesarrolloTarea();
            //     }, 3000);
            // }
        },
        FormatoNumeroConMilesDecimales(number) {
            // Convertimos el número a un string y lo separamos en parte entera y decimal
            let [integerPart, decimalPart] = number.toString().split(".");
            // Añadimos los puntos de miles
            integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            // Si no hay parte decimal o es "00", devolvemos solo la parte entera
            if (!decimalPart || decimalPart === "00") {
                return integerPart;
            }
            // Si la parte decimal no es "00", la incluimos
            return `${integerPart},${decimalPart}`;
        }
    },

    mounted() {
        $("#layout-wrapper").css("display", "")
        $("#cargando-skala").css("display", "none")    
        this.Listar();
    },
});