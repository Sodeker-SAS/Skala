Vue.component("card-v-main-chats", {
    data: function () {
        return {
            seguimientos: [],
            registro: { id: "" },
            registroSeguimiento: {
                id: "",
                descripcion: "",
                idResponsable: "",
                idUsuarioCrea: "",
                fechaCrea: "",
                tipoSeguimiento: "",
                idRegistro: "",
                paraCliente: false,
                idCliente: "0",
                nombreCliente: "",
                idTercero: "",
                origenModulo: "",
            },
            botonMostrarSeguimiento: "Nuevo",
            usuarios: [],
        };
    },
    methods: {
        vaciarCamposSeguimiento(){
            $("#sel_tipo_seguimiento"+this.idSeguimientoUI).val(0).trigger("change");
            // $("#flexSwitchCheckRightDisabled"+idSeguimientoUI).checked(false);
            this.registroSeguimiento.paraCliente = "";
            $("#sel_responsable_seguimiento"+this.idSeguimientoUI).val(0).trigger("change");
            $("#txt_seguimiento_descripcion").val("");
            $("#file_imagen_seguimiento"+this.idSeguimientoUI).val(null);
        },
        Nuevo() {
            $("#ModalSeguimientosIngenieria" + this.idSeguimientoUI).modal("show");
            this.vaciarCamposSeguimiento();
        },
        // GuardarSeguimientoChats() {
        //     // this.modulo = 'ingenieria';

        //     var tipoSeguimiento = $(
        //         "#sel_tipo_seguimiento" + this.idSeguimientoUI
        //     ).val();
        //     var idResponsable = $(
        //         "#sel_responsable_seguimiento" + this.idSeguimientoUI
        //     ).val();
        //     // this.registroSeguimiento.idRegistro = vue_chat.registro.id;
        //     this.registroSeguimiento.idRegistro = this.idSeguimientoUI;
        //     // this.registroSeguimiento.idCliente = this.registro.idCliente;
        //     // this.registroSeguimiento.nombreCliente =
        //     //     this.registro.nombreCliente;
        //     if (
        //         this.registroSeguimiento.descripcion == "" ||
        //         this.registroSeguimiento.descripcion == null ||
        //         this.registroSeguimiento.descripcion == undefined
        //     ) {
        //         Swal.fire({
        //             icon: "warning",
        //             title: "Alerta",
        //             text: "Por favor ingrese descripción",
        //         });
        //         return false;
        //     }
        //     if (
        //         tipoSeguimiento == "" ||
        //         tipoSeguimiento == null ||
        //         tipoSeguimiento == undefined ||
        //         tipoSeguimiento == 0
        //     ) {
        //         Swal.fire({
        //             icon: "warning",
        //             title: "Alerta",
        //             text: "Por favor seleccione tipo seguimiento",
        //         });
        //         return false;
        //     }
        //     this.registroSeguimiento.idResponsable = idResponsable;
        //     this.registroSeguimiento.tipoSeguimiento = tipoSeguimiento;
        //     //localStorage.setItem("modulo", "ingenieria");
        //     //this.registroSeguimiento.origenModulo = localStorage.getItem("modulo");
        //     // this.registroSeguimiento.origenModulo = this.modulo;
        //     this.registroSeguimiento.modulo = localStorage.getItem("modulo");
        //     this.registroSeguimiento.modulo = 'ingenieria';
        //     this.registroSeguimiento.origenModulo = 'ingenieria';

        //     var file_imagen = "file_imagen_seguimiento" + this.idSeguimientoUI;
        //     vue_global.ajax_archivo_peticion(
        //         "GuardarSeguimientoChats",
        //         file_imagen,
        //         this.registroSeguimiento,
        //         [
        //             (respuesta) => {
        //                 Swal.fire({
        //                     icon: respuesta.Tipo,
        //                     title: respuesta.Titulo,
        //                     text: respuesta.Respuesta,
        //                     timer: 1500,
        //                 });
        //                 if (respuesta.Tipo == "success") {
        //                     //var Modulo = this.modulo;
        //                     localStorage.setItem("modulo", "ingenieria");
        //                     var Modulo = localStorage.getItem("modulo");
        //                     switch (Modulo) {
        //                         case "ingenieria":
        //                             Modulo = "ingeniería";
        //                             break;
        //                         case "contratos":
        //                             Modulo = "contrato";
        //                             break;
        //                         case "radicaciones":
        //                             Modulo = "radicado";
        //                             break;
        //                     }

        //                     var asunto = "Nuevo seguimiento  --  " + Modulo;
        //                     var destinatariosArray =
        //                         respuesta.arrayCorreosContratos;
        //                     var nombreCrea = respuesta.nombreCrea;
        //                     var codigoContrato = respuesta.codigoContrato;

        //                     if (destinatariosArray.length == 0) {
        //                         destinatariosArray = [
        //                             "heynerlbr@gmail.com",
        //                             "derinjos2436@hotmail.com",
        //                         ];
        //                     }
        //                     var cuerpoMensaje = respuesta.cuerpoMensaje;
        //                     var cuerpo = this.registroSeguimiento.descripcion;
        //                     // this.EnvioCorreoSeguimientoChats(
        //                     //     destinatariosArray,
        //                     //     asunto,
        //                     //     codigoContrato,
        //                     //     nombreCrea
        //                     // );
        //                     vue_global.enviar_correo_estandar(
        //                         destinatariosArray,
        //                         asunto,
        //                         cuerpoMensaje + " Descripción : " + cuerpo
        //                     );
        //                     $(
        //                         "#ModalSeguimientosIngenieria" + this.idSeguimientoUI
        //                     ).modal("hide");
        //                     this.vaciarCamposSeguimiento();
        //                     this.ListarSeguimientosChats(this.modulo);
        //                     // this.ListarComentariosCliente();
        //                     // Pusher.logToConsole = true;
        //                 }
        //             },
        //         ]
        //     );
        // },
        GuardarSeguimientoChats() {
            var tipoSeguimiento = $(
                "#sel_tipo_seguimiento_ing" + this.idSeguimientoUI
            ).val();
            var idResponsable = $(
                "#sel_responsable_seguimiento_ing" + this.idSeguimientoUI
            ).val();
            // this.registroSeguimiento.idRegistro = vue_chat.registro.id;
            this.registroSeguimiento.idRegistro = this.idSeguimientoUI;
            // this.registroSeguimiento.idCliente = this.registro.idCliente;
            // this.registroSeguimiento.nombreCliente =
            //     this.registro.nombreCliente;
            if (
                this.registroSeguimiento.descripcion == "" ||
                this.registroSeguimiento.descripcion == null ||
                this.registroSeguimiento.descripcion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese descripción",
                });
                return false;
            }
            if (
                tipoSeguimiento == "" ||
                tipoSeguimiento == null ||
                tipoSeguimiento == undefined ||
                tipoSeguimiento == 0
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor seleccione tipo seguimiento",
                });
                return false;
            }

            if ( tipoSeguimiento == 2 ){
                if ( idResponsable == "" || idResponsable == null || idResponsable == undefined || idResponsable == 0 ) {
                    Swal.fire({
                        icon: "warning",
                        title: "Alerta",
                        text: "Por favor seleccione un responsable",
                        timer: 1500,
                    });
                    return false;
                }
            }

            this.registroSeguimiento.idResponsable = idResponsable;
            this.registroSeguimiento.tipoSeguimiento = tipoSeguimiento;
            this.registroSeguimiento.origenModulo = localStorage.getItem("modulo");
            this.registroSeguimiento.modulo = 'ingenieria';
            this.registroSeguimiento.origenModulo = 'ingenieria';
                
            var file_imagen = "file_imagen_seguimiento";

            vue_global.ajax_archivos_multiples_peticion(
                "GuardarSeguimientoChats",
                file_imagen,
                this.registroSeguimiento,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            var Modulo = localStorage.getItem("modulo");
                            switch (Modulo) {
                                case "ingenieria":
                                    Modulo = "ingeniería";
                                    break;
                            }
                            var asunto = "Nuevo seguimiento  -- " + Modulo;

                            var destinatariosArray =
                                respuesta.arrayCorreosContratos;
                            var nombreCrea = respuesta.nombreCrea;
                            var codigoContrato = respuesta.codigoContrato;

                            if (destinatariosArray.length == 0) {
                                destinatariosArray = [
                                    "heynerlbr@gmail.com",
                                    "derinjos2436@hotmail.com",
                                ];
                            }
                            var cuerpoMensaje = respuesta.cuerpoMensaje;
                            var cuerpo = this.registroSeguimiento.descripcion;
                            // this.EnvioCorreoSeguimientoChats(
                            //     destinatariosArray,
                            //     asunto,
                            //     codigoContrato,
                            //     nombreCrea
                            // );
                            vue_global.enviar_correo_estandar(
                                destinatariosArray,
                                asunto,
                                cuerpoMensaje + " Descripción : " + cuerpo
                            );
                            $("#ModalSeguimientosIngenieria" + this.idSeguimientoUI).modal("hide");
                            this.vaciarCamposSeguimiento();
                            this.ListarSeguimientosChats(this.modulo);
                            // this.ListarComentariosCliente();
                            // Pusher.logToConsole = true;
                        }
                    },
                ]
            );
        },
        ListarSeguimientosChats(modulo) {
            // vue_chat.moduloGlobal = modulo;
            this.seguimientos = [];
            var idregistro = this.registro.id;
            var registro = {
                idregistro: idregistro,
                modulo: modulo,
            };
            // if ($.fn.dataTable.isDataTable("#table_contratos")) {
            //     var table = $("#table_contratos").DataTable();
            //     table.destroy();
            // }
            vue_global.ajax_peticion(
                "ListarSeguimientosChatsVisualizar",
                registro,
                [
                    (respuesta) => {
                        this.seguimientos = respuesta.seguimientos;
                    },
                ]
            );
        },
        EnvioCorreoSeguimientoChats(
            destinatariosArray,
            asunto,
            codigoContrato,
            nombreTercero
        ) {
            // Obtén el host actual
            let currentHost = window.location.host;
            // Define el nombre de la imagen (puedes cambiarlo según tus necesidades)
            let imageName = "logoSkala.png";
            // Construye la URL completa de la imagen utilizando el host y el nombre de la imagen
            let imgSrc = `http://${currentHost}/storage/imagenes/${imageName}`;
            var destinatariosArray = JSON.stringify(destinatariosArray);
            let registroCorreo = {
                destinatariosArray: destinatariosArray,
                asunto: asunto,
                cuerpoHtml: `<!DOCTYPE html>
                <html>
                <head>
                    <title>Notificación de seguimiento</title> 
                    <style>
                        body {font-family: 'Arial', sans-serif; background-color: #eaf7f4; padding: 10px;}
                        .container {background-color: #ffff; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto;}
                        .header {text-align: center; margin-bottom: 25px;}
                    </style>
                </head>
                <body>
                    <div class="container" style="">
                        <div class="header">
                            <img src="${imgSrc}" alt="Logo de la Empresa" width="100">
                            <h2>¡Nuevo Seguimiento!</h2>
                        </div>
                        <p>Te informamos de un nuevo seguimiento en el contrato </p>
                        <p>${codigoContrato}</p>
                        <p><strong>Usuario: </strong> ${nombreTercero}</p>
                        <p><strong>Seguimiento: </strong> ${this.registroSeguimiento.descripcion}</p>
                        </div>
                </body>
                </html>
                `,
            };
            vue_global.ajax_peticion("enviarCorreoJuridica", registroCorreo, [
                (respuesta) => {},
            ]);
        },
        ListarUsuariosChats() {
            vue_global.ajax_peticion("ListarUsuariosChats", null, [
                (respuesta) => {
                    this.usuarios = respuesta.usuarios;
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
        "idui", //id
        "modulo",
        "titulo",
    ],
    mounted() {
        var self = this;
        // this.moduloGlobal = this.modulo;
        // localStorage.setItem("modulov", this.modulo);
        this.registroSeguimiento.modulo = this.modulo;
        this.registro.id = this.idSeguimientoUI;
        this.ListarSeguimientosChats(this.modulo);
        // $(".select2SeguimientoChat").select2({
        //     dropdownParent: $("#ModalSeguimientos" + this.idSeguimientoUI),
        // });
        $(".select2SeguimientoChatIng").select({
            dropdownParent: $("#ModalSeguimientosIngenieria" + this.idSeguimientoUI),
        });
        $(".dropify").dropify({
            messages: {
                default: "Subir archivo aquí",
                replace: "Subir archivo aquí",
                remove: "Eliminar",
                error: "Ups, ocurrió un error.",
            },
        });
        this.ListarUsuariosChats();
        console.log(this.idSeguimientoUI);
        console.log(this.idui);
        $("#sel_tipo_seguimiento" + this.idSeguimientoUI).on(
            "change",
            function () {
                console.log("#sel_tipo_seguimiento" + self.idSeguimientoUI);
                var dato = $(
                    "#sel_tipo_seguimiento" + self.idSeguimientoUI
                ).val();
                console.log(dato);
                // alert("Handler for `change` called.");
                self.registroSeguimiento.tipoSeguimiento = dato;
            }
        );
    },

    template: /* vue-html */ `<div class="card">
                <div class="row mb-3 p-3"> 
                    <div class="col-xs-6 col-sm-6	col-md-6 col-lg-64" >
                                            <h4 class="card-title mb-0 flex-grow-1">Seguimientos <span v-text="titulo"></span></h4>
                    </div> 
                    
                    <div class="col-xs-6 col-sm-6	col-md-6 col-lg-64  text-end">
                        <button class="btn btn-sm btn-success" @click="Nuevo()"><i class="fas fa-plus"></i>&nbsp;Nuevo v</button>
                    </div>   
                    
                </div>
                <div class="row ">
                    <card-v-seguimientos-chats v-for="post in seguimientos"  
                        v-bind:key = "post.id" 
                        v-bind:idui = "post.id" 
                        v-bind:fec="post.fechaCrea" 
                        v-bind:creador = "post.creador"  
                        v-bind:descripcion = "post.descripcion" 
                        v-bind:ext = "post.extension"
                        v-bind:idcli = "post.idCliente"
                        v-bind:idcon = "post.idContrato"
                        v-bind:idres = "post.idResponsable"
                        v-bind:idusercrea = "post.idUsuarioCrea" 
                        v-bind:nomcli = "post.nombreCliente"
                        v-bind:parcli = "post.paraCliente"
                        v-bind:respo = "post.responsable"
                        v-bind:tiposeg = "post.tipoSeguimiento"
                        v-bind:url="post.url"
                        v-bind:check = "post.respondio"
                        v-bind:modulo="modulo">
                    </card-v-seguimientos-chats>
                </div>
            
                <div class="modal fade" :id="'ModalSeguimientosIngenieria'+idSeguimientoUI" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                    <div class="modal-dialog ">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Seguimiento <span v-text="titulo"></span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body"> 
                            <form action="javascript:void(0);">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div>
                                        <label  class="form-label">Tipo Seguimiento</label>
                                        <select :id="'sel_tipo_seguimiento_ing'+idSeguimientoUI" class=" select2SeguimientoChatIng" style="width: 100%;">
                                            <option value="0">Seleccione...</option>
                                            <option value="1">Comentario</option>
                                            <option value="2">Compromiso</option>
                                        </select>
                                    </div>
                                </div><!--end col-->
                                <div class="col-md-12">
                                <div class="form-check form-switch form-switch-success mb-2" v-if="registroSeguimiento.tipoSeguimiento != 2">
                                    <input class="form-check-input" type="checkbox" role="switch" :id="'flexSwitchCheckRightDisabled'+idSeguimientoUI" checked="" v-model="registroSeguimiento.paraCliente">
                                    <label class="form-check-label" :for="'flexSwitchCheckRightDisabled'+idSeguimientoUI">Para el cliente</label>
                                </div>
                            </div>
                                <div class="col-md-12" id="sel_responsable" v-show="registroSeguimiento.tipoSeguimiento != 1">
                                    <div>
                                        <label  class="form-label">Responsable</label>
                                        <select :id="'sel_responsable_seguimiento_ing'+idSeguimientoUI" class="select2SeguimientoChatIng" style="width: 100%;">
                                            <option value="0">Seleccione...</option>
                                            <option v-for="role in usuarios" :value="role.id">
                                                {{ role.name }} 
                                            </option>
                                        </select> 
                                    </div>
                                </div> 
                                <div class="col-md-12">
                                    <div>
                                        <label for="" class="form-label">Descripción</label>
                                            <textarea id="txt_seguimiento_descripcion" class="form-control" v-model="registroSeguimiento.descripcion" style="height: auto"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <label for="" class="form-label">Archivo (opcional)</label>
                                    <input type="file" :id="'file_imagen_seguimiento'+this.idSeguimientoUI" :name="'file_imagen_seguimiento'+this.idSeguimientoUI" class=" form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx"  name="files[]"  multiple  />
                                    
                                </div>
                            </div><!--end row-->
                        </form>
                            </div>
                            <div class="modal-footer border-top-dashed" style="text-align: right">
                                <button class="btn btn-sm btn-success" @click="GuardarSeguimientoChats()"  v-if="botonMostrarSeguimiento=='Nuevo'"><i class="fas fa-save"></i>&nbsp;Guardar v</button>
                            <button class="btn btn-sm btn-success" @click="ActualizarSeguimientoContrato()" v-if="botonMostrarSeguimiento=='Mostrar'"><i
                                    class="fas fa-save"></i>&nbsp;Actualizar</button>
                                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
            </div>
            <div class="modal fade" id="iframeModal_global" tabindex="-1" role="dialog" aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important; ">
                <div class="modal-dialog modal-fullscreen" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <iframe id="frame_vale_global" src="" frameborder="0" 
                                style="width:100% !important;height: 100%;"></iframe>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
    </div>`,
});
