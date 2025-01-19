var vue_personal= new Vue({
    el: "#app",
    data: {
        personal: [],
        personalold: [],
    },
    methods: {
        Nuevo(){
            this.$refs.compModalPersonal.Nuevo();
        },
        IniciarTabla(idtabla) {
            vue_global.ajax_datatable_peticion(idtabla);
        },
        ListarPersonal(){
            if ($.fn.dataTable.isDataTable("#tabla_personal")) {
                let table = $("#tabla_personal").DataTable();
                table.destroy();
            }
                vue_global.ajax_peticion("ListarPersonal", null, [    //url, parametros(id), respuesta
                    (respuesta)=>{
                        this.$refs.busquedaPersonalRef.value = '';
                        this.personal = respuesta.personal;
                        this.personalold = respuesta.personal;
                        this.IniciarTabla('tabla_personal');
                    }
                ] )
        },
        MostrarPersonal(id, tipo){
            this.$refs.compModalPersonal.MostrarPersonal(id, tipo);
        },
        EliminarPersonal(id){
            this.$refs.compModalPersonal.EliminarPersonal(id);
        },
        BuscarPersonal() {
            let dato = $("#txt_busqueda_personal").val().toLowerCase();
            if (dato == "") {
                this.personal = this.personalold;
                this.IniciarTabla("tabla_personal");
                return false;
            }
            if (this.personalold.length == 0) {
                this.personalold = this.personal;
            }
            let personas = this.personalold;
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
            this.personal = personasFiltradas;
            this.IniciarTabla("tabla_personal");
        },
        ImportarPersonal() {
            const inputFile = document.getElementById('file_archivo'); //Tomamos el input y miramos si está vacio o no
            // Validar si el input tiene un archivo seleccionado
            if (!inputFile.files.length) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Alerta',
                    text: 'Debe seleccionar un archivo antes de subir.',
                });
                return; // Evitar que continúe si no hay archivo
            }
            // this.cargandoImportante();
            vue_global.ajax_archivo_peticion("ImportarPersonal", "file_archivo", null,
                [
                    (respuesta) => {
                        if (respuesta.errores) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                html: respuesta.errores,
                            });
                        } else {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                            willClose: () => { // Se ejecuta justo antes de cerrar
                                if (respuesta.Tipo == "success") {
                                    $("#ModalImportacion").modal("hide");
                                    // self.ListarProductos(self.registro.id);
                                    // this.Listar(this.registroList.id);
                                }
                            }
                        });
                    }
                        this.GuardarPersonalImport();
                    },
                ]
            );
            $("#file_archivo").val("");
        },
        GuardarPersonalImport() {
            vue_global.ajax_peticion("GuardarPersonalImport", null, [
                (respuesta) => {
                    if (respuesta.tipo == "success") {
                        this.ListarPersonal();
                    }
                },
            ]);
        },
        LimpiarDrop() {
            $(".dropify-clear").click();
            $('#file_archivo').val('');
        },
    },
    mounted() {
        $('#layout-wrapper').css('display', '');
        $('#cargando-skala').css('display', 'none');
        this.ListarPersonal();
    },
});