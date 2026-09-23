Vue.component("card-main-chats", {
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
                actividades_seguimiento: [],
            },
            botonMostrarSeguimiento: "Nuevo",
            usuarios: [],
        };
    },
    methods: {
        vaciarCamposSeguimiento() {
            $("#sel_tipo_seguimiento" + this.idSeguimientoUI)
                .val(0)
                .trigger("change");
            // $("#flexSwitchCheckRightDisabled"+idSeguimientoUI).checked(false);
            this.registroSeguimiento.paraCliente = "";
            $("#sel_responsable_seguimiento" + this.idSeguimientoUI)
                .val(0)
                .trigger("change");
            $("#txt_seguimiento_descripcion").val("");
            $("#file_imagen_seguimiento" + this.idSeguimientoUI).val(null);
            this.registroSeguimiento.actividades_seguimiento = [];
            this.registroSeguimiento.descripcion = "";
        },
        Nuevo() {
            $("#ModalSeguimientos" + this.idSeguimientoUI).modal("show");
            this.vaciarCamposSeguimiento();
        },
        GuardarSeguimientoChats() {
            var tipoSeguimiento = $(
                "#sel_tipo_seguimiento" + this.idSeguimientoUI
            ).val();
            var idResponsable = $(
                "#sel_responsable_seguimiento" + this.idSeguimientoUI
            ).val();

            this.registroSeguimiento.idRegistro = this.idSeguimientoUI;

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

            if (tipoSeguimiento == 2) {
                if (
                    idResponsable == "" ||
                    idResponsable == null ||
                    idResponsable == undefined ||
                    idResponsable == 0
                ) {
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
            this.registroSeguimiento.origenModulo =
                localStorage.getItem("modulo");

            if ($("#file_imagen_seguimiento").is(":visible")) {
                var file_imagen = "file_imagen_seguimiento";
            } else {
                var file_imagen =
                    "file_imagen_seguimiento" + this.idSeguimientoUI;
            }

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
                            let datoNotificacion = "";
                            let ruta = "";
                            switch (Modulo) {
                                case "ingenieria":
                                    Modulo = "ingenieria";
                                    datoNotificacion = this.consecutivo;
                                    ruta = "ingenierias";
                                    break;
                                case "contratos":
                                    Modulo = "contrato";
                                    datoNotificacion = this.nombreObra;
                                    ruta = "contratos";
                                    break;
                                case "radicaciones":
                                    Modulo = "radicado";
                                    datoNotificacion = this.consecutivo;
                                    ruta = "radicaciones";
                                    break;
                                case "cotizaciones":
                                    Modulo = "cotizaciones";
                                    ruta = "cotizaciones";
                                    datoNotificacion = this.consecutivo;
                                    break;
                            }
                            var asunto = "Nuevo seguimiento  en " + Modulo;

                            var destinatariosArray =
                                respuesta.arrayCorreosContratos;
                            var nombreCrea = respuesta.nombreCrea;
                            var codigoContrato = respuesta.codigoContrato;

                            if (destinatariosArray.length == 0) {
                                destinatariosArray = [
                                    "derinjos2436@hotmail.com",
                                ];
                            }
                            var cuerpoMensaje = respuesta.cuerpoMensaje;
                            var cuerpoMensajeSms = respuesta.cuerpoMensajeSms;
                            var cuerpo = this.registroSeguimiento.descripcion;
                            const urlBase = window.location.origin;
                            const enlace = `${urlBase}/${ruta}?id=${this.registroSeguimiento.idRegistro}`;

                            let cuerpoBoton = '';
                            if (ruta == 'contratos' || ruta == 'cotizaciones') {
                            cuerpoBoton = `
                                <div style="text-align: center; margin: 20px 0;">
                                    <a href="${enlace}"
                                    style="background-color: #3577f1; color: white; padding: 12px 24px; text-decoration: none;
                                            border-radius: 6px; display: inline-block; font-weight: bold;">
                                        Ir a Skala
                                    </a>
                                </div>
                            `;
                            }

                            const cuerpoMensajeConBoton = `
                            <p>${cuerpoMensaje}</p>
                            <p><strong>Descripción:</strong> ${cuerpo}</p>
                            ${cuerpoBoton}
                            `;

                            vue_global.enviar_correo_estandar(
                                destinatariosArray,
                                asunto,
                                // cuerpoMensaje + " Descripción : " + cuerpo
                                cuerpoMensajeConBoton
                            );

                            var descripcion = `${asunto}--${cuerpoMensajeSms}-- ${cuerpo}.`;
                            vue_global.CrearMensajeSmsGlobal(
                                destinatariosArray,
                                descripcion
                            );

                            // nueva notificacion
                            let tipoNotificacion = "seguimiento";
                            let tituloNotificacion = `Nuevo seguimiento en ${Modulo}`;
                            let mensajeNotificacion = `Se ha creado un nuevo seguimiento en ${Modulo}: ${datoNotificacion}`;
                            let modulo = Modulo;
                            let idRegistro = this.idui;

                            vue_global.nueva_notificacion(
                                tipoNotificacion,
                                tituloNotificacion,
                                mensajeNotificacion,
                                modulo,
                                destinatariosArray,
                                idRegistro
                            );

                            $(
                                "#ModalSeguimientos" + this.idSeguimientoUI
                            ).modal("hide");
                            this.vaciarCamposSeguimiento();
                            this.ListarSeguimientosChats(this.modulo);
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
            vue_global.ajax_peticion("ListarSeguimientosChats", registro, [
                (respuesta) => {
                    if (respuesta.seguimientos) {
                        for (
                            let i = 0;
                            i < respuesta.seguimientos.length;
                            i++
                        ) {
                            respuesta.seguimientos[i].tareas_seguimiento =
                                JSON.parse(
                                    respuesta.seguimientos[i].tareas_seguimiento
                                );
                        }
                    }
                    this.seguimientos = respuesta.seguimientos;
                },
            ]);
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

            var descripcion = `Nuevo seguimiento en el contrato ${codigoContrato}, cliente: ${nombreTercero}.`;
            vue_global.CrearMensajeSmsGlobal(destinatariosArray, descripcion);
        },
        ListarUsuariosChats() {
            vue_global.ajax_peticion("ListarUsuariosChats", null, [
                (respuesta) => {
                    this.usuarios = respuesta.usuarios;
                },
            ]);
        },
        AgregarTareasSeguimiento() {
            let descripcion = $("#txt_actividad_seguimiento").val();
            if (
                descripcion == "" ||
                descripcion == null ||
                descripcion == undefined
            ) {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor, Ingrese Actividad",
                });
                return false;
            }
            let estado = $("#check_estado").is(":checked") ? 1 : 0;
            let nuevaDescripcion = {
                descripcion: descripcion,
                estado: estado,
            };
            this.registroSeguimiento.actividades_seguimiento.push(
                nuevaDescripcion
            );
            $("#txt_actividad_seguimiento").val("");
        },
        MarcarTareaCompleta(index) {
            this.registroSeguimiento.actividades_seguimiento[index].estado = 1;
        },
        EliminarTarea(index) {
            this.registroSeguimiento.actividades_seguimiento.splice(index, 1);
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
        "tipoUser",
        "consecutivo",
        "nombreObra",
        // Solo la manda ingenieria para los roles que entran unicamente a
        // finalizar suspensiones; en los demas modulos llega undefined y el
        // componente se comporta como siempre.
        "sololectura",
    ],
    mounted() {
        var self = this;
        // this.moduloGlobal = this.modulo;
        localStorage.setItem("modulo", this.modulo);
        this.registroSeguimiento.modulo = this.modulo;
        this.registro.id = this.idSeguimientoUI;
        this.ListarSeguimientosChats(this.modulo);
        $(".select2SeguimientoChat").select2({
            dropdownParent: $("#ModalSeguimientos" + this.idSeguimientoUI),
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
    //     <div class="col-md-12">
    //     <div class="form-check form-switch form-switch-success mb-2" v-if="registroSeguimiento.tipoSeguimiento != 1">
    //         <input class="form-check-input" type="checkbox" role="switch" id="flexSwitchCheckRightDisabled"  v-model="registroSeguimiento.paraCliente">
    //         <label class="form-check-label" for="flexSwitchCheckRightDisabled">Para el cliente</label>
    //     </div>
    // </div>
    template: /* vue-html */ `
    <div class="card" :class="{ 'px-3': modulo == 'cotizaciones' }">
                <div class="row mb-3 p-3">
                    <div class="col-xs-6 col-sm-6	col-md-6 col-lg-64" >
                        <h4 class="card-title mb-0 flex-grow-1">Seguimientos</h4>
                    </div>
                    <div class="col-xs-6 col-sm-6	col-md-6 col-lg-64  text-end">
                        <button class="btn btn-sm btn-success" @click="Nuevo()" v-if="!sololectura"><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                    </div>
                </div>
                <div class="row ">
                    <card-seguimientos-chats v-for="post in seguimientos" v-if="false"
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
                        v-bind:check = "post.respondio">
                    </card-seguimientos-chats>
                </div>
                <div class="modal fade" :id="'ModalSeguimientos'+idSeguimientoUI" tabindex="-1" aria-labelledby="exampleModalgridLabel">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Seguimiento</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="overflow-y: auto; max-height: 700px; overflow-x: hidden; scrollbar-width: thin;"> 
                            <form action="javascript:void(0);">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <div>
                                            <label  class="form-label">Tipo Seguimiento</label>
                                            <select :id="'sel_tipo_seguimiento'+idSeguimientoUI" class=" select2SeguimientoChat " style="width: 100%;">
                                                <option value="0">Seleccione...</option>
                                                <option value="1" v-if="modulo != 'cotizaciones'">Comentario</option>
                                                <option value="2">Compromiso</option>
                                                <option value="3">Tareas</option>
                                            </select>
                                        </div>
                                    </div><!--end col-->
                                    <div class="col-md-12">
                                    <div class="form-check form-switch form-switch-success mb-2" v-if="registroSeguimiento.tipoSeguimiento != 2 && registroSeguimiento.tipoSeguimiento != 3">
                                        <input class="form-check-input" type="checkbox" role="switch" :id="'flexSwitchCheckRightDisabled'+idSeguimientoUI" checked="" v-model="registroSeguimiento.paraCliente">
                                        <label class="form-check-label" :for="'flexSwitchCheckRightDisabled'+idSeguimientoUI">Para el cliente</label>
                                    </div>
                                </div>
                                    <div class="col-md-12" id="sel_responsable" v-show="registroSeguimiento.tipoSeguimiento != 1">
                                        <div>
                                            <label  class="form-label">Responsable</label>
                                            <select :id="'sel_responsable_seguimiento'+idSeguimientoUI" class="select2SeguimientoChat" style="width: 100%;">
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

                                    <div v-if="registroSeguimiento.tipoSeguimiento == 3">
                                        <div class="col-md-12 pb">
                                            <div>
                                                <label for="" class="form-label">Tareas</label>
                                            </div>
                                        </div>
                                        <div class="align-items-center justify-content-between d-flex my-0 pb-3"> 
                                            <div class="col-md-9 me-4">
                                                <textarea type="text" class="form-control" id="txt_actividad_seguimiento" placeholder="Ingresar Actividad"></textarea>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-sm btn-soft-success" @click="AgregarTareasSeguimiento()"><i class="ri-add-line align-middle me-1"></i>Agregar</button>
                                            </div>
                                        </div>
                                        <div class="col-md-12 pb-3">
                                            <div class="simplebar-content" style="padding: 0px;" v-for="(item_activiades_seguimiento, index) in registroSeguimiento.actividades_seguimiento">
                                                <ul class="list-group list-group-flush border-dashed px-3">
                                                    <li class="list-group-item ps-0 py-2">
                                                        <div class="d-flex align-items-start">
                                                            <!--<div class="form-check ps-0 flex-sharink-0">
                                                                <input type="checkbox" class="form-check-input ms-0" id="check_estado" @change="MarcarTareaCompleta(index)">
                                                            </div>-->
                                                            <div class="flex-grow-1">
                                                                <label class="form-check-label mb-0 ps-2 text-uppercase text-muted" for="task_one" v-text="item_activiades_seguimiento.descripcion">Descripcion de la actividad</label>
                                                            </div>
                                                            <div class="flex-shrink-0 ms-2">
                                                                <a title="Eliminar" class="link-danger" style="margin-inline: 5px; cursor: pointer;" @click="EliminarTarea(index)"><i class="ri-delete-bin-6-line align-middle fs-16"></i></a>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="col-md-12">
                                        <label for="" class="form-label">Archivo (opcional)</label>
                                        <input type="file" :id="'file_imagen_seguimiento'+this.idSeguimientoUI" :name="'file_imagen_seguimiento'+this.idSeguimientoUI" class=" form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx, .dwg, .dxf"  name="files[]"  multiple  />

                                    </div>
                                </div><!--end row-->
                            </form>
                        </div>
                        <div class="modal-footer border-top-dashed" style="text-align: right">
                            <button class="btn btn-sm btn-success" @click="GuardarSeguimientoChats()"  v-if="botonMostrarSeguimiento=='Nuevo'"><i class="fas fa-save"></i>&nbsp;Guardar</button>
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
        <div class="profile-timeline">
            <div id="todayExample" class="accordion accordion-flush">


                <comp-seguimiento
                    v-for="post in seguimientos"
                    :seguimiento = "post"
                    @ListarSeguimientosChats="ListarSeguimientosChats"
                    :consecutivo ="consecutivo"
                    :nombreObra ="nombreObra"
                    :sololectura ="sololectura"
                    :key="post.id"
                ></comp-seguimiento>
            </div>
        </div>
    </div>`,
});
