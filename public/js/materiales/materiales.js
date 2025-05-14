var vue_materiales = new Vue({
    el: "#app",
    data: {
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
              url: "/ruta/dummy", // No se usa si no estás subiendo en ese momento
              autoProcessQueue: false, // si no quieres subir inmediatamente
              addRemoveLinks: true,
              dictDefaultMessage: "Arrastra los archivos o haz clic aquí",
              init: function () {
                this.on("addedfile", (file) => {
                  console.log("Archivo agregado:", file.name);
                  this.registro = file // Agrega el archivo al array
                });
              }
            });
            this.ListarArchivosContrato(); // Llama a la función para listar archivos
          },

        ListarArchivosContrato() {
            console.log(this.registro);
            
            let registro = this.registro;
            vue_global.ajax_peticion("ImportarMateriales", registro, [
                (respuesta) => {
                    console.log(respuesta);
                    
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