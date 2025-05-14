var vue_materiales = new Vue({
    el: "#app",
    data: {
        archivoNombre: null,
        tablaSeleccionada:"1",
        perfiles: [],
        perfilesOld: [],
        vidrios: [],
        vidriosOld: [],
        accesorios:  [],
        accesoriosOld:  [],
        acabados: [],
        acabadosOld: [],
        adjuntos: [],
        registro:[],
        registroPerfil:{
            codigo:"",
            referencia:"",
            serie:"",
            descripcion:"",
            kg:"",
            perimetro:"",
            metro_crudo:"",
            precio_und:"",
            metro_aluminio:"",
        },
        registroVidrio:{
            codigo:"",
            tratamiento:"",
            descripcion:"" ,
            color:"",
            tipo:"",
            valorM2:"",
            ruptura:"",
            variacion:"",
        },
    },
    methods: {
        busquedaTable() {
            let tabla = this.tablaSeleccionada;
            var dato = $("#txt_busqueda_datatable").val().toLowerCase();
            // console.log(dato, tabla);
            switch (tabla) {
                case "1":
                    if (dato == "") {
                        this.perfiles = this.perfilesOld;
                        vue_global.ajax_datatable_peticion("table_perfiles", 25);
                        return false;
                    }
                    if (this.perfilesOld.length == 0) {
                        this.perfilesOld = this.perfiles;
                    }
                    var personas = this.perfilesOld;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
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
                    this.perfiles = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_perfiles", 25);
                    break;
                case "2":
                    if (dato == "") {
                        this.vidrios = this.vidriosOld;
                        vue_global.ajax_datatable_peticion("table_vidrios", 25);
                        return false;
                    }
                    if (this.vidriosOld.length == 0) {
                        this.vidriosOld = this.vidrios;
                    }
                    var personas = this.vidriosOld;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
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
                    this.vidrios = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_vidrios", 25);
                    break;
                case "3":
                    if (dato == "") {
                        this.accesorios = this.accesoriosOld;
                        vue_global.ajax_datatable_peticion("table_accesorios", 25);
                        return false;
                    }
                    if (this.accesoriosOld.length == 0) {
                        this.accesoriosOld = this.accesorios;
                    }
                    var personas = this.accesoriosOld;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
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
                    this.accesorios = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_accesorios", 25);
                    break;
                case "4":
                    if (dato == "") {
                        this.acabados = this.acabadosOld;
                        vue_global.ajax_datatable_peticion("table_acabados", 25);
                        return false;
                    }
                    if (this.acabadosOld.length == 0) {
                        this.acabadosOld = this.acabados;
                    }
                    var personas = this.acabados;
                    var personasFiltradas = $.grep(personas, function (persona) {
                        for (var propiedad in persona) {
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
                    this.acabados = personasFiltradas;
                    vue_global.ajax_datatable_peticion("table_acabados", 25);
                    break;
                default:
                    break;
            }
        },

        
        ListarPerfiles(){
            this.tablaSeleccionada = "1";
            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "block");
            $("#tab_vidrios").css("display", "none");
            $("#tab_accesorios").css("display", "none");
            $("#tab_acabados").css("display", "none");
            if ($.fn.dataTable.isDataTable("#table_perfiles")) {
                var table = $("#table_perfiles").DataTable();
                table.destroy();
            }
            $("#table_perfiles").css("visibility", "visible");
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "table_perfiles",
                    25
                );
            });
        },

        ListarVidrios(){
            this.tablaSeleccionada = "2";

            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "none");
            $("#tab_vidrios").css("display", "block");
            $("#tab_accesorios").css("display", "none");
            $("#tab_acabados").css("display", "none");
            if ($.fn.dataTable.isDataTable("#table_vidrios")) {
                var table = $("#table_vidrios").DataTable();
                table.destroy();
            }
            $("#table_vidrios").css("visibility", "visible");
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "table_vidrios",
                    25
                );
            });
        },

        ListarAccesorios(){
            this.tablaSeleccionada = "3";
            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "none");
            $("#tab_vidrios").css("display", "none");
            $("#tab_accesorios").css("display", "block");
            $("#tab_acabados").css("display", "none");
            if ($.fn.dataTable.isDataTable("#table_accesorios")) {
                var table = $("#table_accesorios").DataTable();
                table.destroy();
            }
            $("#table_accesorios").css("visibility", "visible");
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "table_accesorios",
                    25
                );
            });
        },

        ListarAcabados(){
            this.tablaSeleccionada = "4";
            $("#txt_busqueda_datatable").val("").trigger("change");
            $("#tab_perfiles").css("display", "none");
            $("#tab_vidrios").css("display", "none");
            $("#tab_accesorios").css("display", "none");
            $("#tab_acabados").css("display", "block");
            if ($.fn.dataTable.isDataTable("#table_acabados")) {
                var table = $("#table_acabados").DataTable();
                table.destroy();
            }
            $("#table_acabados").css("visibility", "visible");
            this.$nextTick(() => {
                vue_global.ajax_datatable_peticion(
                    "table_acabados",
                    25
                );
            });
        },

        Listar() {
            vue_global.ajax_peticion("ListarMateriales", null, [
                (respuesta) => {
                    console.log(respuesta);
                    this.perfiles = respuesta.perfiles;
                    this.vidrios = respuesta.vidrios;
                    this.accesorios = respuesta.accesorios;
                    this.acabados = respuesta.acabados;
                    if (
                        this.perfiles.length > 0 ||
                        this.perfiles.length == 0 ||
                        this.vidrios.length > 0 ||
                        this.vidrios.length == 0 ||
                        this.accesorios.length > 0 ||
                        this.accesorios.length == 0 ||
                        this.acabados.length > 0 ||
                        this.acabados.length == 0
                    ) {
                        setTimeout(() => {
                            $("#layout-wrapper").css("display", "");
                            $("#cargando-skala").css("display", "none");
                        }, 1000);
                    }
                    this.ListarPerfiles();
                },
            ]);
        },

        AbrirModal(){
            $("#exampleModalImportar").modal("show");
            this.inicializarDropzone();
        },

        inicializarDropzone() {
            const dropzoneElement = document.querySelector(".dropzoneAdjunto");
          
            if (dropzoneElement.dropzone) {
              dropzoneElement.dropzone.destroy(); // evitar múltiples inicializaciones
            }
          
            const myDropzone = new Dropzone(dropzoneElement, {
              url: "/ruta/dummy", // No se usa si no estás subiendo aquí
              autoProcessQueue: false,
              addRemoveLinks: false,
              dictDefaultMessage: "Arrastra los archivos o haz clic aquí",
              previewsContainer: false,
              init: function () {
                this.on("addedfile", (file) => {
                  this.vueInstance.registro = file; // guardamos el archivo
                  this.vueInstance.archivoNombre = file.name;
                  console.log("Archivo agregado:", file.name);
                });
              }
            });
          
            // Guardar referencia al componente Vue
            myDropzone.vueInstance = this;
        },

        ListarArchivosContrato() {
            const file = this.registro;
          
            if (!file) {
              console.warn("No hay archivo seleccionado");
              return;
            }
          
            const formData = new FormData();
            formData.append("archivo", file);

            formData.append("perfiles", document.getElementById("formCheckPerfiles").checked ? "1" : "0");
            formData.append("vidrios", document.getElementById("formCheckVidrios").checked ? "1" : "0");
            formData.append("accesorios", document.getElementById("formCheckAccesorios").checked ? "1" : "0");
            formData.append("acabados", document.getElementById("formCheckAcabados").checked ? "1" : "0");
            formData.append("todos", document.getElementById("formCheckTodos").checked ? "1" : "0");

          
            Swal.fire({
                title: 'Cargando...',
                text: 'Espere mientras se procesa el archivo',
                allowOutsideClick: false,
                didOpen: () => {
                  Swal.showLoading();
                }
              });
            fetch("/ImportarMateriales", {
              method: "POST",
              body: formData,
              headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              }
            })
            .then(response => response.json())
            .then(data => {
                Swal.close(); // Cerrar el spinner
                Swal.fire({
                    icon: 'success',
                    title: 'Exito',
                    text: 'Datos importados correctamente',
                  });
                this.Listar();
            })
            .catch(error => {
                Swal.close(); // Cerrar el spinner
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'Hubo un problema al subir el archivo'
                });
            });
        },

        EliminarArchivo() {
            this.registro = null;
            this.archivoNombre = null;
            if (this.dropzone && this.dropzone.files.length) {
              this.dropzone.removeAllFiles(true); // Elimina todos los archivos internamente de Dropzone
            }
        },
        SeleccionarPerfil(id){
            this.registroPerfil.codigo = ""
            this.registroPerfil.referencia=""
            this.registroPerfil.serie= ""
            this.registroPerfil.descripcion="" 
            this.registroPerfil.kg=""
            this.registroPerfil.perimetro= ""
            this.registroPerfil.metro_crudo= ""
            this.registroPerfil.precio_und= ""
            this.registroPerfil.metro_aluminio= ""
            console.log(id);
            
            $("#exampleModalPerfiles").modal("show");
            vue_global.ajax_peticion("MostrarPerfil", id, [
                (respuesta) => {
                    this.registroPerfil.codigo = respuesta.perfil.codigo;
                    this.registroPerfil.referencia= respuesta.perfil.referencia;
                    this.registroPerfil.serie= respuesta.perfil.serie;
                    this.registroPerfil.descripcion= respuesta.perfil.descripcion;
                    this.registroPerfil.kg= respuesta.perfil.kg;
                    this.registroPerfil.perimetro= respuesta.perfil.perimetro;
                    this.registroPerfil.metro_crudo= respuesta.perfil.metro_crudo;
                    this.registroPerfil.precio_und= respuesta.perfil.precio_und;
                    this.registroPerfil.metro_aluminio= respuesta.perfil.metro_aluminio;    
                },
            ]);

        },
        SeleccionarVidrio(id){
            this.registroVidrio.codigo = ""
            this.registroVidrio.tratamiento=""
            this.registroVidrio.descripcion="" 
            this.registroVidrio.color=""
            this.registroVidrio.tipo= ""
            this.registroVidrio.valorM2= ""
            this.registroVidrio.ruptura= ""
            this.registroVidrio.variacion= ""
            console.log(id);
            
            $("#exampleModalVidrios").modal("show");
            vue_global.ajax_peticion("MostrarVidrio", id, [
                (respuesta) => {
                    console.log(respuesta);
                    
                    this.registroVidrio.codigo = respuesta.vidrio.codigo;
                    this.registroVidrio.tratamiento= respuesta.vidrio.tratamiento;
                    // this.registroVidrio.serie= respuesta.vidrio.serie;
                    this.registroVidrio.descripcion= respuesta.vidrio.descripcion;
                    this.registroVidrio.color= respuesta.vidrio.color;
                    this.registroVidrio.tipo= respuesta.vidrio.tipo;
                    this.registroVidrio.valorM2= respuesta.vidrio.valorM2;
                    this.registroVidrio.ruptura= respuesta.vidrio.ruptura;
                    this.registroVidrio.variacion= respuesta.vidrio.variacion;    
                },
            ]);
        },

        async SynologyTest() {
            try {
                const myHeaders = new Headers();
                myHeaders.append("Accept", "application/json");
                myHeaders.append("Cookie", "did=Zobj7p_noToiKgJSTUXS9hNtmKMagsMW6Ng1rlvrDEvBSfJBt7z8YCCIz3Ur8_1_nRzBVb2vw4D4J77jQo1J_Q");

                const requestOptions = {
                    method: "GET",
                    headers: myHeaders,
                    redirect: "follow"
                };

                // const response = await fetch("https://rickandmortyapi.com/api/character/90", requestOptions);
                const response = await fetch("https://sodeker.online:5001/webapi/query.cgi?api=SYNO.API.Info&version=1&method=query&query=all", requestOptions);
                const result = await response.json();

                console.log(result);
                
                return result;

            } catch (error) {
                console.log("error", error);
            }
        }
    },
    mounted() {
        this.Listar();
    },
}); 