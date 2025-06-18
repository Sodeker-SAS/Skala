var vue_lineas = new Vue({
    el: "#app",
    data: {
        sistemas: [],
        sistemasold: [],
        adjuntos_sistemas: [],
        tipologias: [],
        registroSistemas: {
            id: "",
            descripcion: "",
            estado: 0,
            tipologias: [],
        },
        btnMostrar: "",
        editarAdjunto: false,
    },
    methods: {
        vaciarCampos() {
            this.registroSistemas.id = "";
            this.registroSistemas.descripcion = "";
            // this.registroSistemas.estado = 0
            $(".accion").prop("disabled", false);
            $("#archivo_sistemas").val("");
            const nuevoId = this.generarIdUnico();
            this.registroSistemas.tipologias = [{
                id: nuevoId,
                descripcion: "",
                guardar: false,
            }];
        },
        Nuevo() {
            console.log('Abrir Modal');
            this.btnMostrar = "nuevo";
            this.vaciarCampos();
            $("#modal_sistemas").modal("show");
            this.editarAdjunto = true;
        },
        generarIdUnico() {
            let contador = 1;
            let nuevoId;
            const idsExistentes = this.registroSistemas.tipologias.map(e => e.id);
            do {
                nuevoId = `${contador}E`;
                contador++;
            } while (idsExistentes.includes(nuevoId));
            return nuevoId;
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        Listar(){
            if ($.fn.dataTable.isDataTable("#tabla_sistemas")) {
                let table = $("#tabla_sistemas").DataTable();
                table.destroy();
            }
            this.sistemas = [];
                vue_global.ajax_peticion("ListarSistema", null, [
                    (respuesta)=>{
                        this.sistemas = respuesta.sistemas;
                        console.log('Sistemas:', this.sistemas);
                        
                        this.sistemasold = respuesta.sistemas;
                        this.IniciarTabla('tabla_sistemas');
                    }
            ] )
        },
        GuardarSistema(){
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
                    if (this.registroSistemas.descripcion == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Descripción"
                        });
                        return false;
                    }
                    this.registroSistemas.tipologias.forEach((item) => {
                        const valor = $(`#descripcion-${item.id}`).val();
                        item.descripcion = valor;
                    });
                    let tipologias = this.registroSistemas.tipologias.filter(tipologia => tipologia.descripcion && tipologia.descripcion.trim() !== "");
                    let registro = {
                        "descripcion": this.registroSistemas.descripcion,
                        "tipologias": tipologias,
                        // "estado": estado,
                    }
                    vue_global.ajax_archivo_peticion('GuardarSistemas', 'archivo_sistemas', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == "success") {
                                $("#modal_sistemas").modal("hide");
                                this.vaciarCampos();
                                this.Listar();
                            }
                        }
                    ]);
                }
            });
        },
        ObtenerExtension(nombreArchivo) {
            const partes = nombreArchivo.split('.');
            if (partes.length > 1) {
                return partes.pop().toLowerCase(); // Devuelve la última parte, sin el punto
            }
            return ''; // No tiene extensión
        },
        MostrarArchivoSistema(rutaUrl, nombre) {
            let extension = this.ObtenerExtension(nombre);
            $('#modal_sistemas').modal('hide');
            vue_global.mostrar_archivo_frame_v2(rutaUrl, extension);
        },
        MostrarSistema(id, tipo){
            this.registroSistemas.id = id;
            let registro ={
                id: id
            }
            vue_global.ajax_peticion('MostrarSistemas', registro, [
                (respuesta)=>{
                    $("#modal_sistemas").modal("show");    //Abre modal
                    this.registroSistemas.descripcion = respuesta.sistema.descripcion;
                    this.adjuntos_sistemas = respuesta.adjuntos;
                    this.editarAdjunto = false;
                    this.registroSistemas.tipologias = [];
                    this.registroSistemas.tipologias = respuesta.tipologias;
                    this.$nextTick(()=>{
                        this.registroSistemas.tipologias.forEach(tipologia => {
                            $('#descripcion-'+tipologia.id).val(tipologia.descripcion);
                        });
                        if (tipo == "ver") {
                            this.btnMostrar = "ver";
                            $(".accion").prop("disabled", true);    //habilitar disable - no editar - disabl es no poder editar
                        } else {
                            this.btnMostrar = "editar";
                            $(".accion").prop("disabled", false);
                            if (this.registroSistemas.tipologias.length == 0) {
                                const nuevoId = this.generarIdUnico();
                                this.registroSistemas.tipologias = [{
                                    id: nuevoId,
                                    descripcion: "",
                                    guardar: false,
                                }];
                            }
                        }
                    });
                }
            ])
        },
        ActualizarSistema(){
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
                    if (this.registroSistemas.descripcion == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Descripción"
                        });
                        return false;
                    }
                    this.registroSistemas.tipologias.forEach((item) => {
                        const valor = $(`#descripcion-${item.id}`).val();
                        item.descripcion = valor;
                    });
                    let tipologias = this.registroSistemas.tipologias.filter(tipologia => tipologia.descripcion && tipologia.descripcion.trim() !== "");
                    let registro= {
                        "id": this.registroSistemas.id,
                        "descripcion": this.registroSistemas.descripcion,
                        "tipologias": tipologias,
                        // "adjunto": adjunto,
                        // "estado": estado,
                    };
                    vue_global.ajax_archivo_peticion('ActualizarSistemas', 'archivo_sistemas', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == "success") {
                                $("#modal_sistemas").modal("hide"); //Cerrar modal
                                this.vaciarCampos();
                                this.Listar();
                            }
                        }
                    ]);
                }
            });
        },
        EliminarSistema(id, url_adjunto){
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
                        'url_adjunto': url_adjunto
                    }
                    vue_global.ajax_peticion('EliminarSistemas', registro, [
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
            $("#exampleModal").modal("hide");
        },
        BuscarSistema() {
            let dato = $("#txt_busqueda_sistema").val().toLowerCase();
            if (dato == "") {
                this.sistemas = this.sistemasold;
                this.IniciarTabla("tabla_sistemas");
                return false;
            }
            if (this.sistemasold.length == 0) {
                this.sistemasold = this.sistemas;
            }
            let personas = this.sistemasold;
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
            this.sistemas = personasFiltradas;
            this.IniciarTabla("tabla_sistemas");
        },
        CambiarPdf(){
            this.editarAdjunto = true;
        },
        EliminarArchivoAdjunto(id, url_adjunto){
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: "btn btn-success",
                    cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons.fire({
                title: "¿Está seguro que desea eliminar este adjunto?",
                text: "El adjunto se eliminará permanentemente",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "Sí, eliminar!",
                cancelButtonText: "Cancelar",
                reverseButtons: true, // Opcional: cambia el orden de los botones
            }).then((result) => {
                if (result.isConfirmed) {
                    let registro= {
                        'id': id,
                        'url_adjunto': url_adjunto
                    }
                    vue_global.ajax_peticion('ELiminarAdjuntoSistemas', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == 'success') {
                                this.Listar();
                                this.adjuntos_sistemas = [];
                            }
                        }
                    ]);
                }
            })
        },
        AgregarFila() {
            const nuevoId = this.generarIdUnico();
            this.registroSistemas.tipologias.push({
                id: nuevoId,
                descripcion: "",
                // guardar: false,
            });
        },
        // GuardarLineSistema(id) {
        //     const tipologia = this.registroSistemas.tipologias.find(e => e.id === id);
        //     let descripcion = $('#descripcion-' + id).val();
        //     if (descripcion == "") {
        //         Swal.fire({
        //             icon: "warning",
        //             title: "¡Alerta!",
        //             text: "Por favor, ingrese descripción de tipología"
        //         });
        //         return;
        //     }
        //     tipologia.descripcion = descripcion;
        //     // Marcar como guardado
        //     tipologia.guardar = true;
        //     // Deshabilitar inputs
        //     $('#descripcion-' + id).prop("disabled", true);
        // },
        // EditarLineSistema(id) {
        //     const tipologia = this.registroSistemas.tipologias.find(e => e.id === id);  
        //     tipologia.guardar = false;
        //     // Habilitar campos para edición
        //     $('#descripcion-' + id).prop("disabled", false);
        // },
        EliminarFila(id) {
            // Eliminar la fila con el id correspondiente
            this.registroSistemas.tipologias = this.registroSistemas.tipologias.filter(tipologia => tipologia.id != id);
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "")
        $("#cargando-skala").css("display", "none")    
        this.Listar();
    },
});