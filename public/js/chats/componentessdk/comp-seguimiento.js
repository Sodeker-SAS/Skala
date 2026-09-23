Vue.component("comp-seguimiento", {
    data: function () {
        return {
            pruebaTipoSeguimiento: "",
            obra: "",
            tareas_seguimiento: [],
            registroSeguimiento: {
                id: "",
                modulo: "",
            },
            estadoFlecha: 1,
        };
    },

    methods: {
        FormatearFecha(fechaString) {
            let meses = [
                "Ene",
                "Feb",
                "Mar",
                "Abr",
                "May",
                "Jun",
                "Jul",
                "Ago",
                "Sep",
                "Oct",
                "Nov",
                "Dic",
            ];
            let fecha = new Date(fechaString + "T00:00:00-05:00");
            let dia = fecha.getDate().toString().padStart(2, "0");
            let mes = meses[fecha.getMonth()];
            let año = fecha.getFullYear();
            return `${dia} ${mes}, ${año}`;
        },
        MostrarAdjunto(rutaUrl, extension) {
            if (
                ["jpg", "jpeg", "png", "svg", "gif"].includes(
                    extension.toLowerCase()
                )
            ) {
                document.getElementById(
                    "visualizador_de_imagen"
                ).style.display = "block";
                document.getElementById(
                    "fondo_visualizador_de_imagen"
                ).style.display = "block";
                document
                    .querySelector("#visualizador_de_imagen .lb-image")
                    .setAttribute("src", rutaUrl);
                document.querySelector(".lb-dataContainer").style.display =
                    "block";
            } else {
                // nombreModal='modal_archivos';
                vue_global.mostrar_archivo_frame_v2(
                    rutaUrl,
                    extension,
                    "iframeModalSeg"
                );
            }
        },

        CerrarVisualizador() {
            document.getElementById("visualizador_de_imagen").style.display =
                "none";
            document.querySelector(".lightboxOverlay").style.display = "none";
            document.querySelector(".lb-dataContainer").style.display = "none";
        },

        CambiarEstadoTarea(item_tarea, index, opcion) {
            if (opcion == "Si") {
                this.tareas_seguimiento[index].estado =
                    item_tarea.estado == 1 ? 0 : 1;
            } else {
                this.tareas_seguimiento[index].estado =
                    item_tarea.estado == 2 ? 0 : 2;
            }

            let tieneEstadoCero = false;
            for (let i = 0; i < this.tareas_seguimiento.length; i++) {
                if (this.tareas_seguimiento[i].estado == 0) {
                    tieneEstadoCero = true;
                    break;
                }
            }
            let Modulo = "";
            switch (this.seguimiento.modulo) {
                case "contratos":
                    Modulo = "Contrato";
                    break;
                default:
                    Modulo = "Radicado";
                    break;
            }
            let registro = {
                id: this.seguimiento.id,
                tareas: JSON.stringify(this.tareas_seguimiento),
                idUsuarioCrea: this.seguimiento.idUsuarioCrea,
            };
            vue_global.ajax_peticion("CambiarEstadoTarea", registro, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        if (tieneEstadoCero) {
                        } else {
                            if (this.consecutivo) {
                                this.obra = this.consecutivo;
                            } else {
                                this.obra = this.nombreObra;
                            }
                            let destinatariosArray =
                                respuesta.destinatariosArray;
                            let asunto = " Tareas Finalizadas";
                            let CuerpoMensaje =
                                "Las tareas del" +
                                " " +
                                Modulo +
                                " " +
                                "con código" +
                                " " +
                                this.obra +
                                " " +
                                "están finalizadas.";
                            vue_global.enviar_correo_estandar(
                                destinatariosArray,
                                asunto,
                                CuerpoMensaje
                            );
                        }
                    }
                },
            ]);
        },

        NuevaRespuestaSeguimiento() {
            $(
                "#ModalSeguimientosRespuesta" + this.registroSeguimiento.id
            ).modal("show");
        },

        Listar(modulo) {
            this.$emit("ListarSeguimientosChats", modulo);
        },

        GuardarRespuestaChats() {
            let self = this;
            this.registroSeguimiento.id_seguimiento =
                this.registroSeguimiento.id;
            this.registroSeguimiento.modulo = localStorage.getItem("modulo");
            let file_imagen = "file_imagen_" + this.registroSeguimiento.id;

            let comentario = this.registroSeguimiento.comentario;
            if (comentario == "") {
                Swal.fire({
                    icon: "warning",
                    title: "Alerta",
                    text: "Por favor ingrese un comentario",
                    timer: 1500,
                });
                return false;
            }

            vue_global.ajax_archivos_multiples_peticion(
                "GuardarRespuestaChats",
                file_imagen,
                this.registroSeguimiento,
                [
                    (respuesta) => {
                        if (respuesta.Tipo == "success") {
                            $(
                                "#ModalSeguimientosRespuesta" +
                                    this.registroSeguimiento.id
                            ).modal("hide");
                            let Modulo = localStorage.getItem("modulo");
                            let datoNotificacion = '';
                            this.Listar(Modulo);
                            let ruta = "";
                            switch (Modulo) {
                                case "ingenieria":
                                    Modulo = "ingeniería";
                                    ruta = "ingenierias";
                                    datoNotificacion = this.consecutivo;
                                    break;
                                case "contratos":
                                    Modulo = "contrato";
                                    ruta = "contratos";
                                    datoNotificacion = this.nombreObra;
                                    break;
                                case "radicaciones":
                                    Modulo = "radicado";
                                    ruta = "radicaciones";
                                    datoNotificacion = this.consecutivo;
                                    break;
                                case "cotizaciones":
                                    Modulo = "cotizaciones";
                                    ruta = "cotizaciones";
                                    datoNotificacion = this.consecutivo;
                                    break;
                            }

                            let asunto = "Nueva respuesta al seguimiento  en " + Modulo;
                            let destinatariosArray = respuesta.arrayCorreosContratos;
                            let cuerpoMensaje = respuesta.cuerpoMensaje;
                            let cuerpoMensajeSms = respuesta.cuerpoMensajeSms;
                            let comentario = this.registroSeguimiento.comentario;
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
                            <p><strong>Comentario:</strong> ${comentario}</p>
                            ${cuerpoBoton}
                            `;
                            vue_global.enviar_correo_estandar(
                                destinatariosArray,
                                asunto,
                                // cuerpoMensaje + " Comentario : " + comentario
                                cuerpoMensajeConBoton
                            );

                            var descripcion = `${asunto}--${cuerpoMensajeSms}--${comentario}.`;
                            vue_global.CrearMensajeSmsGlobal(
                                destinatariosArray,
                                descripcion
                            );

                            // nueva notificacion
                            let tipoNotificacion = 'seguimiento';
                            let tituloNotificacion = `Respuesta seguimiento`;
                            let mensajeNotificacion = `Se ha creado una nueva respuesta al seguimiento en ${Modulo}: ${datoNotificacion}`;
                            let modulo = Modulo;
                            let idRegistro = this.registroSeguimiento.idRegistro;

                            vue_global.nueva_notificacion(tipoNotificacion, tituloNotificacion, mensajeNotificacion, modulo, destinatariosArray, idRegistro);
                        } else {
                            Swal.fire({
                                icon: respuesta.Tipo,
                                title: respuesta.Titulo,
                                text: respuesta.Respuesta,
                                timer: 1500,
                            });
                        }
                        this.vaciarCamposRespuestaSeguimiento();
                        console.log("Respuesta Seguimientos");
                        console.log(respuesta);
                    },
                ]
            );
        },
        cambiarIconoFlecha() {
            this.estadoFlecha = !this.estadoFlecha;
        },
    },

    computed: {
        seguimientosComp() {
            return this.seguimientos;
        },
    },

    props: ["seguimiento", "consecutivo", "nombreObra", "sololectura"],
    mounted() {
        this.tareas_seguimiento = this.seguimiento.tareas_seguimiento;
        this.registroSeguimiento = this.seguimiento;

        console.log("soy");
        console.log(this.seguimiento);
    },
    template: /* vue-html*/ `
        <div class="accordion-item border-0 pb-5 col-8">

            <div :id="'heading_' + seguimiento.id" class="accordion-header">
                <a data-bs-toggle="collapse" :href="'#seguimiento-' + seguimiento.id"  aria-expanded="true" class="accordion-button p-2 shadow-none" @click="cambiarIconoFlecha(this.estadoFlecha)">
                    <div class="d-flex pe-3">
                        <div class="flex-shrink-0 avatar-xs">
                            <div class="avatar-title bg-soft-danger text-danger rounded-circle shadow" v-text="seguimiento.creador.charAt(0)"> AG </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fs-14 mb-1"> {{seguimiento.creador}}<span class="badge bg-soft-primary text-primary align-middle" style="margin-left: 5px;"> {{seguimiento.tipoSeguimiento == 1 ? 'Comentario' : seguimiento.tipoSeguimiento == 2 ? 'Compromiso': seguimiento.tipoSeguimiento == 3 ? 'Tareas' :''}}{{' '}}{{seguimiento.paraCliente == 1 ? 'Cliente' : ' '}}</span><span></span> </h6> 
                            <small class="text-muted" v-text="FormatearFecha(seguimiento.fechaCrea)">We has changed 2 attributes on 05:16PM</small>
                        </div>
                    </div>
                    <div class="dropdown text-end align-self-start">
                        <a aria-expanded="false" class="text-muted"><i style="font-size: 10px;" :id="'iconoFlecha'+seguimiento.id" v-bind:class="this.estadoFlecha ? 'las la-angle-up':'las la-angle-down'"></i></a> 
                    </div>
                </a>
            </div>
            <div :id="'seguimiento-' + seguimiento.id" :aria-labelledby="'heading_' + seguimiento.id" data-bs-parent="#accordionExample" class="accordion-collapse collapse show" style="">
                <div class="accordion-body ms-2 ps-5 py-1 ">
                    <p v-text="seguimiento.descripcion">Descripcion</p>

                    <div class="simplebar-content" style="padding: 0px;" v-for="(item_tarea, index) in tareas_seguimiento" v-if="tareas_seguimiento.length > 0">
                        <ul class="list-group list-group-flush border-dashed px-3">
                            <li class="list-group-item ps-0 py-1">
                                <div class="d-flex align-items-start">
                                    <div class="form-check form-check-success ps-0 flex-sharink-0">
                                        <input type="checkbox" class="form-check-input ms-0 me-2" style="border-color: green;"  :id="'check_estado_' + index " :checked="item_tarea.estado == 1" @change="CambiarEstadoTarea(item_tarea, index,'Si')">
                                    </div>
                                    <div class="form-check form-check-danger ps-0 flex-sharink-0">
                                        <input type="checkbox" class="form-check-input ms-0" style="border-color: red;" :id="'check_estado_' + index " :checked="item_tarea.estado == 2" @change="CambiarEstadoTarea(item_tarea, index,'No')">
                                    </div>
                                    <div class="flex-grow-1 mb-3">
                                        <label class="form-check-label mb-0 ps-2 text-muted my-1" style="position: relative; top: -5px;" v-text="item_tarea.descripcion">Descripcion de la actividad</label>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="row g-2 mt-2 pb-0">
                        <div class="col-4 pb-3" style="margin-bottom: 40px;" v-for="item_adjunto in seguimiento.adjuntos">
                            <div class="d-flex border border-dashed p-2 rounded position-relative shadow">
                                <div class="flex-shrink-0">
                                    <i class="ri-file-pdf-line text-danger fs-17" v-if="item_adjunto.extension === 'pdf'"></i>
                                    <i class="ri-file-music-line text-warning fs-17" v-else-if="item_adjunto.extension === 'mp4'"></i>
                                    <i class=" ri-file-excel-line text-success fs-17" v-else-if="item_adjunto.extension === 'xlxs' || item_adjunto.extension === 'xls' || item_adjunto.extension === 'xlsm'"></i>
                                    <i class=" ri-file-word-line text-info fs-17" v-else-if="item_adjunto.extension === 'item_adjuntox'"></i>
                                    <i class="ri-image-2-line text-primary fs-17" v-else-if="item_adjunto.extension === 'png' || item_adjunto.extension === 'jpg'"></i>
                                    <i class=" ri-file-zip-line text-info fs-17" v-else-if="item_adjunto.extension === 'zip'"></i>
                                    <i class=" ri-file-ppt-line text-warning fs-17" v-else-if="item_adjunto.extension === 'ppt' || item_adjunto.extension === 'pptx'" style="color: orange;"></i>
                                    <i class=" ri-file-word-line text-info fs-17" v-else-if="item_adjunto.extension === 'item_adjunto'"></i>
                                    <i class="ri-file-excel-line text-success fs-17" v-else-if="item_adjunto.extension === 'xlsx'" style="color: green;"></i>
                                    <i class=" ri-file-text-line text-info fs-17" v-else-if="item_adjunto.extension === 'txt'"></i>
                                    <i class="ri-pencil-ruler-2-line text-secondary fs-17" v-else-if="item_adjunto.extension === 'dwg'"></i>
                                    <i class=" ri-mail-line text-info fs-17" v-else-if="item_adjunto.extension === 'msg'"></i>
                                    <i class="ri-file-unknown-fill fs-17" v-else></i>
                                </div>
                                <div class="flex-grow-1 ms-2" @click="MostrarAdjunto(item_adjunto.url,item_adjunto.extension)"> 
                                    <h6 class="text-truncate" style="max-width: 180px;">
                                    <a href="javascript:void(0);" class="stretched-link" v-text="item_adjunto.nombre">Business Template - UI/UX design</a>
                                    </h6>
                                    <small v-text="item_adjunto.tamanomb + ' '+ 'MB'">685 KB</small>
                                </div>
                            </div>
                            <div class="dropdown text-end" style="margin: -30px 20px -30px -30px; z-index: 900;">
                                <a style="cursor: pointer"  :href='item_adjunto.url' download target="_blank" rel="noopener noreferrer"  aria-expanded="false" class="text-muted"><i class="ri-download-fill"></i></a> 
                            </div>
                        </div>
                    </div>
                    <div class="my-3">
                        <small class="text-muted fs-12" v-if="seguimiento.responsable" v-text="'Para:'+' '+seguimiento.responsable">Responsable</small>
                        <div class="mb-3">
                            <a href="javascript: void(0);" class="badge text-muted bg-light reply-link" @click="NuevaRespuestaSeguimiento()" v-if="!sololectura"><i class="mdi mdi-reply"></i>Responder</a>
                        </div>
                    </div>
                </div>
                <div class="profile-timeline">
                
                    <div id="todayExample2" class="accordion accordion-flush px-5 pe-2">

                        
                        <div class="accordion-item border-0 col-10" v-for="reg in registroSeguimiento.respuestas">
                            <div :id="'headingRespuesta_' + reg.id" class="accordion-header">
                                <a data-bs-toggle="collapse" :href="'#respuestaSeguimiento-' + reg.id"  aria-expanded="true" class="accordion-button p-2 shadow-none">
                                    <div class="d-flex pe-3">
                                        <div class="flex-shrink-0 avatar-xs">
                                            <div class="avatar-title bg-light text-secondary rounded-circle shadow" v-text="reg.nombreResponsable ? reg.nombreResponsable.charAt(0) : ''"> AG </div>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <h6 class="fs-14 mb-1"> {{reg.nombreResponsable}}</h6> 
                                            <small class="text-muted" v-text="FormatearFecha(reg.fechaCrea)">We has changed 2 attributes on 05:16PM</small>
                                        </div>
                                    </div>
                                    <div class="dropdown text-end align-self-start">
                                        <a aria-expanded="false" class="text-muted"><i style="font-size: 10px;" class="las la-angle-down"></i></a> 
                                    </div>
                                </a>
                            </div>
                            <div :id="'respuestaSeguimiento-' + reg.id" aria-labelledby="'headingRespuesta_' + reg.id" data-bs-parent="#accordionExample" class="accordion-collapse collapse show" style="">
                                <div class="accordion-body ms-2 ps-5 py-1">
                                    <span v-text="reg.descripcion">Descripcion</span>
                                    <div class="row g-2 mt-2">
                                        <div class="col-4" style="margin-bottom: 40px;" v-for="item_adjunto_respuesta in reg.adjuntos">
                                            <div class="d-flex border border-dashed p-2 rounded position-relative shadow">
                                                <div class="flex-shrink-0">
                                                    <i class="ri-file-pdf-line text-danger fs-17" v-if="item_adjunto_respuesta.extension === 'pdf'"></i>
                                                    <i class="ri-file-music-line text-warning fs-17" v-else-if="item_adjunto_respuesta.extension === 'mp4'"></i>
                                                    <i class=" ri-file-excel-line text-success fs-17" v-else-if="item_adjunto_respuesta.extension === 'xlxs' || item_adjunto_respuesta.extension === 'xls' || item_adjunto_respuesta.extension === 'xlsm'"></i>
                                                    <i class=" ri-file-word-line text-info fs-17" v-else-if="item_adjunto_respuesta.extension === 'item_adjunto_respuestax'"></i>
                                                    <i class="ri-image-2-line text-primary fs-17" v-else-if="item_adjunto_respuesta.extension === 'png' || item_adjunto_respuesta.extension === 'jpg'"></i>
                                                    <i class=" ri-file-zip-line text-info fs-17" v-else-if="item_adjunto_respuesta.extension === 'zip'"></i>
                                                    <i class=" ri-file-ppt-line text-warning fs-17" v-else-if="item_adjunto_respuesta.extension === 'ppt' || item_adjunto_respuesta.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class=" ri-file-word-line text-info fs-17" v-else-if="item_adjunto_respuesta.extension === 'item_adjunto_respuesta'"></i>
                                                    <i class="ri-file-excel-line text-success fs-17" v-else-if="item_adjunto_respuesta.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class=" ri-file-text-line text-info fs-17" v-else-if="item_adjunto_respuesta.extension === 'txt'"></i>
                                                    <i class="ri-pencil-ruler-2-line text-secondary fs-17" v-else-if="item_adjunto_respuesta.extension === 'dwg'"></i>
                                                    <i class=" ri-mail-line text-info fs-17" v-else-if="item_adjunto_respuesta.extension === 'msg'"></i>
                                                    <i class="ri-file-unknown-fill fs-17" v-else></i>
                                                </div>
                                                <div class="flex-grow-1 ms-2" @click="MostrarAdjunto(item_adjunto_respuesta.url,item_adjunto_respuesta.extension)"> 
                                                    <h6 class="text-truncate" style="max-width: 180px;">
                                                    <a href="javascript:void(0);" class="stretched-link" v-text="item_adjunto_respuesta.nombre">Business Template - UI/UX design</a>
                                                    </h6>
                                                    <small v-text="item_adjunto_respuesta.tamanomb + ' '+ 'MB'">685 KB</small>
                                                </div>
                                            </div>
                                            <div class="dropdown text-end" style="margin: -30px 20px -30px -30px; z-index: 900;">
                                                <a style="cursor: pointer"  :href='item_adjunto_respuesta.url' download target="_blank" rel="noopener noreferrer" aria-expanded="false" class="text-muted"><i class="ri-download-fill"></i></a> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Visualizar las imagenes adjuntos -->
            <div id="fondo_visualizador_de_imagen" tabindex="-1" class="lightboxOverlay"></div>
            <div id="visualizador_de_imagen" tabindex="-1" class="lightbox">
                <div class="lb-outerContainer">
                    <div class="lb-container px-3">
                        <img class="lb-image" src="" alt="">
                    </div>
                </div>
            </div>
            <div class="lb-dataContainer" style="width: 1245px; display:none;">
                <div class="lb-data">
                    <div class="lb-closeContainer" > 
                            <a class="lb-close" role="button" tabindex="0" @click="CerrarVisualizador()"><i class="ri-close-fill "></i></a>
                    </div>
                </div>
            </div>
            <!-- Fin Visualizar Adjuntos -->
            <div class="modal fade" id="iframeModalSeg" tabindex="-1" role="dialog" aria-labelledby="Modal_Archivos_ProyectosTitle" aria-hidden="true">
                <div class="modal-dialog modal-fullscreen" role="document">
                    <div class="modal-content"> 
                        <div class="modal-header">
                            <h5 class="modal-title" id="modal_archivosTitle">Detalles del documento</h5>
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <iframe id="frame_vale_seg" src="" frameborder="0" 
                                style="width:100% !important;height: 100%;"></iframe>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-sm btn-default" data-bs-dismiss="modal">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" :id="'ModalSeguimientosRespuesta'+ this.registroSeguimiento.id" tabindex="-1" aria-labelledby="exampleModalgridLabel">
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
                                    <textarea type="text" id="txt_seguimiento_comentario" v-model="registroSeguimiento.comentario" class="form-control " rows="5"></textarea>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-12">
                                        <label for="txt_nombre_obra" class="form-label">Archivo(s) (opcional)</label>
                                        <input type="file" :id="'file_imagen_'+this.registroSeguimiento.id" :name="'file_imagen_'+this.registroSeguimiento.id" class=" form-control" accept=".pdf, image/*, .doc, .docx, .xls, .xlsx, .dwg, .dxf "  name="files[]"  multiple  />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer pt-2 pb-2 border-top" style="text-align: right">
                            <button id="btn_crear" type="button" class="btn btn-sm btn-success" @click="GuardarRespuestaChats()">
                                <i class="mdi mdi-send fs-16" style="margin-left: 5px"></i> &nbsp;
                            </button> 
                        </div>
                    </div>
                </div>
            </div>
        </div>

    `,
});
