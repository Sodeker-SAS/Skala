Vue.component("comp-modal-vehiculo", {
    data: function () {
        return {
            vehiculos: [],
            tipos_vehiculos: [],
            registro: {
                id: "",
                descripcion: "",
                marca: "",
                modelo: "",
                id_tipo_vehiculo: "",
            },
            botonMostrar: "",
            botonMostraVehiculos: "",
            tipoUser: "",
        };
    },
    methods: {
        vaciarCampos() {
            this.registro.id = "";
            this.registro.descripcion = "";
            this.registro.marca = "";
            this.registro.modelo = "";
            this.registro.id_tipo_vehiculo = "";
            $("#sel_tipo_vehiculo_cv_").val(0).trigger("change");
            $(".accionCompVehiculo").prop("disabled", false);
            },

            Listar() {
            $("#table_vehiculos").css("visibility", "hidden");
            this.vehiculos = [];
            //Buscar si la libreria datatable se encuentra activa, de ser asi, destruirla
            if ($.fn.dataTable.isDataTable("#table_vehiculos")) {
                var table = $("#table_vehiculos").DataTable();
                table.destroy();
            }
            //Este es el metodo para llamar las rutas.
            vue_global.ajax_peticion("ListarVehiculos", null, [
                (respuesta) => {
                this.vehiculos = respuesta.listavehiculos;
                this.tipoUser = respuesta.tipoUser;
                $("#table_vehiculos").css("visibility", "visible");
                this.$nextTick(() => {
                    // setTimeout(() => {
                    // }, 500);
                    $("#table_vehiculos").DataTable({
                    destroy: true,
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
                        first: "Primero",
                        last: "Ultimo",
                        next: "Siguiente",
                        previous: "Anterior",
                        },
                    },
                    });
                    setTimeout(() => {
                        $("#layout-wrapper").css("display", "");
                        $("#cargando-skala").css("display", "none");
                    }, 1000);
                });
                },
            ]);
            },
            Nuevo() {
                this.vaciarCampos();
                $("#Modal-Vehiculo").modal("show");
                // $("#btn_crear").css("display", "block");
                this.botonMostrar = "Nuevo";
            },
            Crear() {
                var descripcion = $("#txt_placa_cv_").val();
                if (descripcion == "") {
                    Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese una placa",
                    timer: 1500,
                    });
                    return false;
                }
                let id_tipo_vehiculo = $("#sel_tipo_vehiculo_cv_").val();
                if (id_tipo_vehiculo == 0) {
                    Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione tipo vehículo",
                    timer: 1000,
                    });
                    return false;
                }

                let es_propio = $("#sel_es_propio_cv_").val();
                if (id_tipo_vehiculo == 0) {
                    Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione si es propio",
                    timer: 1000,
                    });
                    return false;
                }


                this.registro.id_tipo_vehiculo = id_tipo_vehiculo;
                this.registro.es_propio = es_propio;
                // console.log(this.registro);
                // return false;
                vue_global.ajax_peticion("GuardarVehiculo", this.registro, [
                    (respuesta) => {
                    console.log(respuesta);
                    //si la respuesta es positiva, oculte "hiden" el modal
                    if (respuesta.Tipo == "success") {
                        $("#Modal-Vehiculo").modal("hide");
                        let vehiculo = respuesta.vehiculo;
                        switch (this.modulo) {
                            case 'vehiculos':
                                vue_vehiculo.Listar();
                                break;
                        
                            default:
                                this.$emit("actualizar-vehiculos", vehiculo);
                                break;
                        }
                      
                    } else if (respuesta.Tipo == "warning") {
                        Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                        });
                    }
                    },
                ]);
            },
            Eliminar(id) {
            this.registro.id = id;
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                title: "¿Está seguro que desea eliminar este registro?",
                text: "El registro se eliminara permanentemente",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "SI, eliminar!",
                cancelButtonText: "No, cancelar!",
                reverseButtons: true,
                })
                .then((result) => {
                if (result.isConfirmed) {
                    vue_global.ajax_peticion("EliminarVehiculo", this.registro, [
                    (respuesta) => {
                        Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            switch (this.modulo) {
                                case 'vehiculos':
                                    vue_vehiculo.Listar();
                                    break;
                            
                                default:
                                    break;
                            }
                        }
                    },
                    ]);
                }
                });
            },
            Mostrar(id, accionCompVehiculo) {
            $("#btn_crear").css("display", "none");
            var self = this;
            this.botonMostrar = accionCompVehiculo;
            this.registro.id = id;
            vue_global.ajax_peticion("MostrarVehiculo", this.registro, [
                (respuesta) => {
                $("#Modal-Vehiculo").modal("show");
                this.registro.id = respuesta.vehiculos.id;
                this.registro.descripcion = respuesta.vehiculos.descripcion;
                this.registro.marca = respuesta.vehiculos.marca;
                this.registro.modelo = respuesta.vehiculos.modelo;
                $("#sel_tipo_vehiculo_cv_").val(respuesta.vehiculos.id_tipo_vehiculo).trigger("change");
                $("#sel_es_propio_cv_").val(respuesta.vehiculos.es_propio).trigger("change");
                switch (accionCompVehiculo) {
                    case "editar":
                    $(".accionCompVehiculo").prop("disabled", false);
                    $("#btn_actualizar").show();
                    break;
                    case "ver":
                    $(".accionCompVehiculo").prop("disabled", true);
                    $("#btn_actualizar").hide();
                    break;
                }
                },
            ]);
            },
            Actualizar() {
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                confirmButton: "btn btn-success",
                cancelButton: "btn btn-danger",
                },
                buttonsStyling: false,
            });
            swalWithBootstrapButtons
                .fire({
                title: "¿Está seguro que desea actualizar este registro?",
                text: "El registro se tomara los cambios",
                icon: "warning",
                showCancelButton: true,
                showCloseButton: true,
                confirmButtonText: "SI, actualizar!",
                cancelButtonText: "No, cancelar!",
                reverseButtons: true,
                })
                .then((result) => {
                if (result.isConfirmed) {
                    var descripcion = $("#txt_placa").val();
                    if (descripcion == "") {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor ingrese una placa",
                        timer: 1500,
                    });
                    return false;
                    }
                    let id_tipo_vehiculo = $("#sel_tipo_vehiculo_cv_").val();
                    if (id_tipo_vehiculo == 0) {
                        Swal.fire({
                            icon: "warning",
                        title: "Alerta",
                        text: "Por favor seleccione tipo vehículo",
                        timer: 1000,
                    });
                    return false;
                    }
                    let es_propio = $("#sel_es_propio_cv_").val();
                    if (id_tipo_vehiculo == 0) {
                        Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor seleccione si es propio",
                        timer: 1000,
                        });
                        return false;
                    }
    
                    this.registro.id_tipo_vehiculo = id_tipo_vehiculo;
                    this.registro.es_propio = es_propio;
                    vue_global.ajax_peticion("ActualizarVehiculo", this.registro, [
                    (respuesta) => {
                        Swal.fire({
                        icon: respuesta.Tipo,
                        title: respuesta.Titulo,
                        text: respuesta.Respuesta,
                        timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                        $("#Modal-Vehiculo").modal("hide");
                            switch (this.modulo) {
                                case 'vehiculos':
                                    vue_vehiculo.Listar();
                                    break;
                            
                                default:
                                    break;
                            }
                        }
                    },
                    ]);
                }
                });
            },
            ListarTiposVehiculos() {
                this.tipos_vehiculos = [];
                vue_global.ajax_peticion("ListarTiposVehiculos", null, [
                    (respuesta) => {
                        this.tipos_vehiculos = respuesta.lista_tipos_vehiculos;
                    },
                ]);
            },
    },
    computed: {
        idSeguimientoUI() {
            return this.idui; 
        },
    },
    props: [
         
        "modulo",
    ],
    mounted() {

        this.ListarTiposVehiculos();   
        setTimeout(() => {
            
            $(".select2ModalcVehiculo").select2({
                dropdownParent: $("#Modal-Vehiculo"),
            });    
        }, 1000);
    },
    template: /* vue-html */ `
    <div class="modal fade" id="Modal-Vehiculo" tabindex="-1" aria-labelledby="Modal-VehiculoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                    <div class="modal-header bg-light p-3">
                        <h5 class="modal-title" id="Modal-VehiculoLabel">Vehículo</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close" ></button>
                    </div>
                    <div class="modal-body">
                            <div class="row">
                            <div class="col-6 mb-3">
                                <div class="form-group">
                                    <label for="">Placa</label>
                                    <input type="text" id="txt_placa_cv" v-model="registro.descripcion" class="form-control accionCompVehiculo" placeholder = "Ingrese placa">
                                </div>
                            </div>
                            <div class="col-6 mb-3" >
                                <div class="form-group">
                                    <label for="" class="form-label" >Tipo Vehículo</label>
                                    <select name="" id="sel_tipo_vehiculo_cv_" class="form-control accionCompVehiculo  select2ModalcVehiculo" style="width: 100%;">
                                        <option value="0">Seleccione...</option>
                                        <option  :value="Item.id" v-for="Item in tipos_vehiculos" v-text="Item.descripcion"></option>
                                    </select>
                                </div>
                            </div>                      
                            <div class="col-6 mb-3">
                                <div class="form-group">
                                    <label for="">Marca</label>
                                    <input type="text" id="txt_marca_cv_" v-model="registro.marca" class="form-control accionCompVehiculo" placeholder = "Ingrese marca">
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="form-group">
                                    <label for="">Modelo</label>
                                    <input type="text" id="txt_modelo_cv_" v-model="registro.modelo" class="form-control accionCompVehiculo" placeholder = "Ingrese modelo">
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="form-group">
                                    <label for="" class="form-label" >Vehículo Propio</label>
                                    <select name="" id="sel_es_propio_cv_" class="form-control accionCompVehiculo  select2ModalcVehiculo" style="width: 100%;">
                                        <option value="SI">SI</option>
                                        <option value="NO">NO</option>
                                        
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button id="btn_crear" type="button" class="btn btn-success btn-sm"   @click="Crear()" v-if = "botonMostrar == 'Nuevo'" >Guardar</button>
                        <button id="btn_actualizar" type="button" class="btn btn-success btn-sm" @click="Actualizar()" v-if = "botonMostrar == 'editar'" >Actualizar</button>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" >Cerrar</button>
                    </div>
                    </div>
                </div>
            </div>`,
});