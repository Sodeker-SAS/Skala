Vue.component("card-seguimientos", {
    data: function () {
        return {
            respuestasSeguimientos: [],
            idUser: "",
            registroSeguimiento: {
                id_seguimiento: "",
                comentario: "",
            },
            botonMostrarSeguimiento: "",
            mostrarCampoRespuesta: 0,
            colorClass: "",
            idRespuestaSeguimiento: "",
            idUsuarioSistema: "",
            ok_contratacion: "",
            ok_juridica: "",
        };
    },
    methods: {
        Nuevo() {
            $("#ModalSeguimientosRespuesta" + this.idSeguimientoUI).modal(
                "show"
            );
            console.log("ModalSeguimientos" + this.idSeguimientoUI);
        },
        Guardar() {
            var self = this;
            this.registroSeguimiento.id_seguimiento = this.idui;
            // vue_global.ajax_peticion(
            //     "GuardarRespuestaSeguimiento",
            //     this.registroSeguimiento,
            //     [
            //         (respuesta) => {
            //             if (respuesta.Tipo == "success") {
            //                 self.Listar();
            //                 $(
            //                     "#ModalSeguimientosRespuesta" +
            //                         this.idSeguimientoUI
            //                 ).modal("hide");
            //             } else {
            //                 Swal.fire({
            //                     icon: respuesta.Tipo,
            //                     title: respuesta.Titulo,
            //                     text: respuesta.Respuesta,
            //                     timer: 1500,
            //                 });
            //             }
            //             console.log("Respuesta Seguimientos");
            //             console.log(respuesta);
            //         },
            //     ]
            // );
            var file_imagen = "file_imagen_" + this.idSeguimientoUI;
            vue_global.ajax_archivo_peticion(
                "GuardarRespuestaSeguimiento",
                file_imagen,
                this.registroSeguimiento,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            self.Listar();
                            $(
                                "#ModalSeguimientosRespuesta" +
                                    this.idSeguimientoUI
                            ).modal("hide");

                            var destinatariosArray =
                                respuesta.arrayCorreosContratos;
                            var nombreTercero = respuesta.nombreTercero;
                            var nombreObra = respuesta.nombreObra;
                            var comentario = respuesta.comentario;
                            var asunto = "Respuesta A Seguimiento";
                            // destinatariosArray = [
                            //     "heynerlbr@gmail.com",
                            //     "derinjos2436@hotmail.com",
                            // ];

                            console.log("estoy enviando correo");
                            vue_contratos.EnvioCorreoRespuesta(
                                destinatariosArray,
                                asunto,
                                nombreTercero,
                                nombreObra,
                                comentario
                            );
                        } else {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                            });
                        }
                        console.log("Respuesta Seguimientos");
                        console.log(respuesta);
                    },
                ]
            );
        },
        Listar() {
            console.log("llega");

            this.respuestasSeguimientos = [];
            var registro = {
                id_seguimiento: this.idui,
            };
            vue_global.ajax_peticion("ListarRespuestasSeguimientos", registro, [
                (Respuesta) => {
                    this.respuestasSeguimientos =
                        Respuesta.respuestasSeguimientos;
                    console.log("Respuesta seguimientos:::::");
                    console.log(Respuesta.respuestasSeguimientos);
                    console.log("TipoSeguimiento: " + this.tipoSeguimiento);
                },
            ]);
        },
        convertirFecha(fecha) {
            if (fecha == undefined) {
                return "";
            }
            var meses = {
                "01": "Jan",
                "02": "Feb",
                "03": "Mar",
                "04": "Apr",
                "05": "May",
                "06": "Jun",
                "07": "Jul",
                "08": "Aug",
                "09": "Sep",
                10: "Oct",
                11: "Nov",
                12: "Dec",
            };
            var partes = fecha.split("-");
            var anio = partes[0];
            var mes = meses[partes[1]];
            var dia = partes[2];
            return dia + " " + mes + ", " + anio;
        },
        ObtenerPrimeraLetra(dato) {
            if (dato != "" && dato != undefined) {
                var word = dato;
                var firstLetter = word.charAt(0).toUpperCase();
                return firstLetter;
            }
        },
        MarcarFinalizadoCompromisoContrato() {
            var registro = {
                idSeguimiento: this.idSeguimientoUI,
            };
            vue_global.ajax_peticion(
                "MarcarFinalizadoCompromisoContrato",
                registro,
                [
                    (respuesta) => {
                        vue_contratos.ListarSeguimientoContrato();
                    },
                ]
            );
        },
        mostrarModalAdjuntoRespuesta(idRespuesta) {
            this.idRespuestaSeguimiento = idRespuesta;
            $(
                "#ModalAdjuntoSeguimientosRespuesta" + this.idSeguimientoUI
            ).modal("show");
        },
        GuardarAdjuntoRespuesta() {
            var registro = {
                idRespuestaSeguimiento: this.idRespuestaSeguimiento,
            };
            var file_imagen = "file_imagen" + this.idSeguimientoUI;
            vue_global.ajax_archivo_peticion(
                "GuardarAdjuntoRespuestaContrato",
                file_imagen,
                registro,
                [
                    (respuesta) => {
                        Swal.fire({
                            icon: respuesta.Tipo,
                            title: respuesta.Titulo,
                            text: respuesta.Respuesta,
                            timer: 1500,
                        });
                        if (respuesta.Tipo == "success") {
                            $(
                                "#ModalAdjuntoSeguimientosRespuesta" +
                                    this.idSeguimientoUI
                            ).modal("hide");
                            this.Listar();
                            // $(".modal-backdrop").remove();
                            // $("#ModalArchivo").modal("hide");
                            // this.ListarArchivosContrato();
                        }
                    },
                ]
            );
        },
        // MostrarArchivoContrato(rutaUrl, extension) {
        //     console.log(rutaUrl);
        //     console.log(extension);
        //     if (
        //         extension != "pdf" &&
        //         extension != "png" &&
        //         extension != "jpg"
        //     ) {
        //         $viewer = "https://view.officeapps.live.com/op/view.aspx?src=";
        //     } else {
        //         $viewer = "";
        //     }
        //     $("#frame_vale").attr("src", $viewer + rutaUrl);
        //     $("#iframeModal").modal("show");
        // },
        MostrarArchivoContrato(rutaUrl, extension) {
            console.log(rutaUrl);
            console.log(extension);
            let viewerUrl = "";
            if (
                ["pdf", "png", "jpg", "jpeg"].includes(extension.toLowerCase())
            ) {
                // Si es un PDF o una imagen, no necesitas un visor
                viewerUrl = "";
            } else if (
                ["mp4", "avi", "mov"].includes(extension.toLowerCase())
            ) {
                // Si es un video, puedes usar un visor de video o simplemente el enlace directo
                // Aquí se asume que extensiones como mp4, avi y mov son para videos
                // Cambia esta parte según tus necesidades para abrir videos en un visor especial
                viewerUrl = rutaUrl;
            } else {
                // En todos los demás casos, utiliza el visor de Office en línea
                viewerUrl =
                    "https://view.officeapps.live.com/op/view.aspx?src=";
            }
            $("#frame_vale").attr("src", viewerUrl + rutaUrl);
            $("#iframeModal").modal("show");
        },
    },
    computed: {
        idSeguimientoUI() {
            return this.idui;
        },
        randomColor() {
            var randomNumber = Math.floor(Math.random() * 2) + 1;
            if (randomNumber == 1) {
                var clase = "danger";
            } else {
                var clase = "warning";
            }
            return clase;
        },
        randomColor2() {
            var randomNumber = Math.floor(Math.random() * 10) + 1;
            if (randomNumber == 1) {
                var clase = "danger";
            } else if (randomNumber == 2) {
                var clase = "success";
            } else if (randomNumber == 3) {
                var clase = "dark";
            } else if (randomNumber == 4) {
                var clase = "primary";
            } else if (randomNumber == 5) {
                var clase = "info";
            } else if (randomNumber == 6) {
                var clase = "secondary";
            } else {
                var clase = "warning";
            }
            return clase;
        },
    },
    props: [
        "idui", //id
        "fec", //fechaCrea
        "creador", //creador
        "descripcion", //descripcion
        "ext",
        "idcli", //idCliente
        "idcon", //idContrato
        "idres", //idResponsable
        "idusercrea", //idUsuarioCrea
        "nomcli", //nombreCliente
        "parcli", //paraCliente
        "respo", //responsable
        "tiposeg", //tipoSeguimiento
        "check",
    ],
    mounted() {
        this.ok_contratacion = vue_contratos.registro.ok_contratacion;
        this.ok_juridica = vue_contratos.registro.ok_juridica;
        this.idUsuarioSistema = vue_contratos.idUsuario;
        this.Listar();
        console.log("responsable" + this.responsable);
        console.log("TipoSeguimiento: " + this.tipoSeguimiento);
        this.idUser = vue_contratos.idUsuario;
        $(".dropify").dropify({
            messages: {
                default: "Arrastra y suelta un archivo aquí o haz clic",
                replace:
                    "Arrastra y suelta un archivo aquí o haz clic para reemplazar",
                remove: "Eliminar",
                error: "Ups, ocurrió un error.",
            },
        });
    },
    template: `
    <div>
    <hr>
        <div class="d-flex mb-5" >
            <div class="d-flex mb-5" style="margin-left: 20px">
                <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                    <div :class="'bg-soft-'+this.randomColor + ' avatar-title text-' + this.randomColor + ' rounded-circle shadow'">
                        {{ ObtenerPrimeraLetra(this.creador)}}
                    </div>
                </div>
            </div>
            <div class="flex-grow-1 ms-3">
                        <h5 class="fs-13 mb-0">{{this.creador}}
                            <span class="badge bg-soft-primary text-primary align-middle" v-if="this.tiposeg == 1 && this.parcli != 1" style="margin-left: 5px">Comentario</span>
                            <span class="badge bg-soft-primary text-primary align-middle" v-if="this.tiposeg == 1 && this.parcli == 1" style="margin-left: 5px">Comentario Cliente</span>
                            <span class="badge bg-soft-primary text-primary align-middle" v-if="this.tiposeg == 2" style="margin-left: 5px">Compromiso</span>
                            <span><i class=" ri-indeterminate-circle-line me-1 align-bottom text-danger" title="Pendiente" v-if="this.check == 0 && this.tiposeg == 2"></i></span>
                            <span class="dropdown align-self-start message-box-drop" v-if="this.check == 0 && this.tiposeg == 2">                
                                <a href="#!" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">                    
                                    <i class="ri-more-2-fill me-1 align-bottom"></i>                
                                </a>                
                                <div class="dropdown-menu">       
                                    <a class="dropdown-item" href="#!" @click="MarcarFinalizadoCompromisoContrato()"><i class="ri-bookmark-line me-2 text-muted align-bottom"></i>Marcar Finalizado</a>                    
                                </div>            
                            </span>
                        </h5>
                        <div class="mb-2">
                            <small class="text-muted mt-0" style="margin-left: 5px">         {{convertirFecha(this.fec)}}     </small>
                        </div>
                    <p class="text-muted mb-2"> {{this.descripcion}} </p>
                        <card-adjuntos-seguimientos v-bind:key="idSeguimientoUI" v-bind:idui="idSeguimientoUI" class="mb-4">
                        </card-adjuntos-seguimientos>
                        <small class="text-muted" v-if="this.tiposeg == 2">Para:          {{this.respo}}         </small>
                        <div class="mb-2">
                            <a href="javascript: void(0);" class="badge text-muted bg-light" @click="Nuevo()"><i class="mdi mdi-reply"></i> Responder</a>
                        </div>
                    <div class="d-flex mt-3" v-for="item in respuestasSeguimientos">
                        <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                            <div class="bg-soft-info avatar-title text-info rounded-circle shadow">
                                {{ ObtenerPrimeraLetra(item.nombre)}}
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fs-13">{{item.nombre}} 
                                                    <small class="text-muted" style="margin-left: 5px"> {{ convertirFecha(item.fechaCrea) }} </small>  <i v-show="item.idUsuarioCrea==idUsuarioSistema && ok_contratacion != 1 && ok_juridica != 1" @click="mostrarModalAdjuntoRespuesta(item.id)" class="fas fa-paperclip"></i>
                                                </h5>
                            <p class="text-muted mb-1">{{item.descripcion}}</p>
                            <card-adjuntos-respuestas v-bind:key="item.id" v-bind:idui="item.id">
                            </card-adjuntos-respuestas>
                        </div>
                    </div>
            </div>
        </div>
        <div class="modal fade" :id="'ModalSeguimientosRespuesta'+this.idSeguimientoUI" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Respuesta</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="mb-3">
                                <label class="form-label" for="">Comentario</label>
                                <textarea type="text" v-model="registroSeguimiento.comentario" class="form-control accion" rows="5"></textarea>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label for="txt_nombre_obra" class="form-label">Archivo (opcional)</label>
                                    <input type="file" :id="'file_imagen_'+this.idSeguimientoUI" :name="'file_imagen_'+this.idSeguimientoUI" class="dropify form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx" data-default-file="texto prueba" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-2 pb-2 border-top" style="text-align: right">
                        <button id="btn_crear" type="button" class="btn btn-sm btn-success" @click="Guardar()">
                            <i class="mdi mdi-send fs-16" style="margin-left: 5px"></i> &nbsp;
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" :id="'ModalAdjuntoSeguimientosRespuesta'+this.idSeguimientoUI" tabindex="-1" aria-labelledby="exampleModalgridLabel">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="exampleModalgridLabel">Anexar Adjunto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row mt-3">
                            <div class="col-12">
                                <label for="txt_nombre_obra" class="form-label">Archivo</label>
                                <input type="file" :id="'file_imagen'+this.idSeguimientoUI" :name="'file_imagen'+this.idSeguimientoUI" class="dropify form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx" data-default-file="texto prueba" />
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer pt-2 pb-2 border-top" style="text-align: right">
                        <button id="btn_crear" type="button" class="btn btn-sm btn-success" @click="GuardarAdjuntoRespuesta()">
                            &nbsp; Enviar
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>
`,
});
