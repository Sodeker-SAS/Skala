var vue_tipologias = new Vue({
    el: "#app",
    data: {
        tipologias: [],
        tipologiasold: [],
        registroTipologia: {
            id: "",
            descripcion: "",
            estado: 0
        },
        btnMostrar: "",
    },
    methods: {
        vaciarCampos() {
            this.registroTipologia.id = "";
            this.registroTipologia.descripcion = "";
            // this.registroTipologia.estado = 0
            $(".accion").prop("disabled", false);
        },
        Nuevo() {
            this.btnMostrar = "nuevo";
            this.vaciarCampos();
            $("#modal_tipologias").modal("show");
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        Listar(){
            if ($.fn.dataTable.isDataTable("#tabla_tipologias")) {
                let table = $("#tabla_tipologias").DataTable();
                table.destroy();
            }
            this.tipologias = [];
                vue_global.ajax_peticion("ListarTipologias", null, [
                    (respuesta)=>{
                        this.tipologias = respuesta.tipologias;
                        this.tipologiasold = respuesta.tipologias;
                        this.IniciarTabla('tabla_tipologias');
                    }
            ] )
        },
        GuardarTipologia(){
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
                    if (this.registroTipologia.descripcion == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Descripción"
                        });
                        return false;
                    }
                    let registro = {
                        "descripcion": this.registroTipologia.descripcion,
                        // "estado": estado,
                    }
                    vue_global.ajax_peticion('GuardarTipologia', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == "success") {
                                $("#modal_tipologias").modal("hide");
                                this.vaciarCampos();
                                this.Listar();
                            }
                        }
                    ]);
                }
            });
        },
        MostrarTipologia(id, tipo){
            this.registroTipologia.id = id;
            let registro ={
                id: id
            }
            vue_global.ajax_peticion('MostrarTipologia', registro, [
                (respuesta)=>{
                    $("#modal_tipologias").modal("show");    //Abre modal
                    this.registroTipologia.descripcion = respuesta.tipologia.descripcion;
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
        ActualizarTipologia(){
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
                    if (this.registroTipologia.descripcion == "") {
                        Swal.fire({
                            icon: "warning",
                            title: "Alerta",
                            text: "Por favor, Ingrese Descripción"
                        });
                        return false;
                    }
                    let registro= {
                        "id": this.registroTipologia.id,
                        "descripcion": this.registroTipologia.descripcion,
                        // "estado": estado,
                    };
                    vue_global.ajax_peticion('ActualizarTipologia', registro, [
                        (respuesta)=>{
                            Swal.fire({
                                icon: respuesta.tipo,
                                title: respuesta.titulo,
                                text: respuesta.mensaje,
                                timer: 1000
                            });
                            if (respuesta.tipo == "success") {
                                $("#modal_tipologia").modal("hide"); //Cerrar modal
                                this.vaciarCampos();
                                this.Listar();
                            }
                        }
                    ]);
                }
            });
        },
        EliminarTipologia(id){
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
                    vue_global.ajax_peticion('EliminarTipologia', registro, [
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
            $("#modal_tipologias").modal("hide");
        },
        BuscarTipologia() {
            let dato = $("#txt_busqueda_tipologia").val().toLowerCase();
            if (dato == "") {
                this.tipologias = this.tipologiasold;
                this.IniciarTabla("tabla_tipologias");
                return false;
            }
            if (this.tipologiasold.length == 0) {
                this.tipologiasold = this.tipologias;
            }
            let personas = this.tipologiasold;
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
            this.tipologias = personasFiltradas;
            this.IniciarTabla("tabla_tipologias");
        },
    },

    mounted() {
        $("#layout-wrapper").css("display", "")
        $("#cargando-skala").css("display", "none")    
        this.Listar();
    },
});