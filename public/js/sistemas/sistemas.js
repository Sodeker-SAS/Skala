var vue_lineas = new Vue({
    el: "#app",
    data: {
        sistemas: [],
        sistemasold: [],
        registroSistemas: {
            id: "",
            descripcion: "",
            estado: 0
        },
        btnMostrar: "",
    },
    methods: {
        vaciarCampos() {
            this.registroSistemas.id = "";
            this.registroSistemas.descripcion = "";
            // this.registroSistemas.estado = 0
            $(".accion").prop("disabled", false);
        },
        Nuevo() {
            console.log('Abrir Modal');
            this.btnMostrar = "nuevo";
            this.vaciarCampos();
            $("#modal_sistemas").modal("show");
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
            Swal.fire({
                title: "¿Está seguro que desea guardar este registro?",
                text: "El registro tomará los cambios",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, guardar!',
                cancelButtonText: 'Cancelar'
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
                    let adjunto = 0;
                    let registro = {
                        "descripcion": this.registroSistemas.descripcion,
                        "adjunto": adjunto,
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
        MostrarSistema(id, tipo){
            this.registroSistemas.id = id;
            let registro ={
                id: id
            }
            vue_global.ajax_peticion('MostrarSistemas', registro, [
                (respuesta)=>{
                    $("#modal_sistemas").modal("show");    //Abre modal
                    this.registroSistemas.descripcion = respuesta.sistema.descripcion;
                    // this.registroSistemas.estado = respuesta.procesos.estado == 1 ? true : false;
                    if (tipo == "ver") {
                        this.btnMostrar = "ver";
                        $(".accion").prop("disabled", true);    //habilitar disable - no editar - disabl es no poder editar
                    } else {
                        this.btnMostrar = "editar";
                        $(".accion").prop("disabled", false);
                    }
                }
            ])
        },
        ActualizarSistema(){
            Swal.fire({ //Alerta
                title: "¿Está seguro que desea actualizar este registro?",
                text: "El registro tomará los cambios",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, actualizar!',
                cancelButtonText: 'Cancelar'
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
                    let adjunto = 0;
                    let registro= {
                        "id": this.registroSistemas.id,
                        "descripcion": this.registroSistemas.descripcion,
                        "adjunto": adjunto,
                        // "estado": estado,
                    };
                    vue_global.ajax_peticion('ActualizarSistemas', registro, [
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
        EliminarSistema(id){
            Swal.fire({
                title: "¿Está seguro que desea eliminar este registro?",
                text: "El registro se eliminará",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    let registro= {
                        'id': id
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
    },

    mounted() {
        $("#layout-wrapper").css("display", "")
        $("#cargando-skala").css("display", "none")
        this.Listar();
    },
});