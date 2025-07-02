Vue.component("comp-lista-adjuntos", {
    data: function () {
        return {
            estadoCarpeta: false,
            isMobile: false,
        };
    },
    methods: {
        MostrarArchivo(url, extension, nombreArchivo) {
            if (this.isMobile) {
                // Forzar la descarga en móviles
                const link = document.createElement("a");
                link.href = url;
                link.setAttribute(
                    "download",
                    nombreArchivo || "archivo." + extension
                );
                link.setAttribute("target", "_blank"); // Aumenta la compatibilidad con móviles
                document.body.appendChild(link);

                // Para ciertos navegadores móviles, es mejor usar un timeout
                setTimeout(() => {
                    link.click();
                    document.body.removeChild(link);
                }, 100);

                return;
            }
            vue_global.mostrar_archivo_frame(url, extension);
        },

        AbrirCerrarCarpeta() {
            this.estadoCarpeta = !this.estadoCarpeta;
        },
        esDispositivoMovil() {
            const isMobile =
                /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(
                    navigator.userAgent
                );
            this.isMobile = isMobile;
            if (this.isMobile) {
                const pageContent = document.querySelector(".page-content");
                if (pageContent) {
                    pageContent.style.paddingLeft = "1px";
                    pageContent.style.paddingRight = "1px";
                    pageContent.style.paddingTop = "80px";
                }
            }
        },
    },
    computed: {},
    props: ["adjuntos", "nombreCarpeta", "modulo"],
    mounted() {
        this.esDispositivoMovil();
    },
    template: /* vue-html */ `
    <div>
        <div class="d-flex align-items-center mt-3 p-2" :class="{'bg-light': estadoCarpeta == true}" style="border-radius: 10px; cursor: pointer" @click="AbrirCerrarCarpeta()">
            <div class="flex-shrink-0">
                <div class="avatar-sm">
                    <div class="avatar-title rounded bg-soft-warning text-warning">
                        <i class="ri-folder-2-line fs-20"></i>
                    </div>
                </div>
            </div>
            <div class="flex-grow-1 ms-3">
                <h5 class="mb-1 fs-15">{{nombreCarpeta}}</h5>
                <p class="mb-0 fs-12 text-muted">{{adjuntos.length + ' Archivos'}}</p>
            </div>
            <b><i class="ri fs-16 mx-3 text-muted" :class="!estadoCarpeta ? 'ri-arrow-right-s-line' : 'ri-arrow-down-s-line'"></i></b>
        </div>
        <div class="vstack gap-2 mt-3" style="padding-left: 30px;" v-show="estadoCarpeta == true">
            <div class="border rounded border-dashed p-2 bg-light" v-for="role in adjuntos">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="avatar-sm">
                            <div class="avatar-title bg-transparent text-secondary rounded fs-24">
                                <i class="ri-file-pdf-line" v-if="role.extension === 'pdf'" style="color: red;"></i>
                                <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                <i class="ri-file-excel-line" v-else-if="role.extension === 'xlxs' || role.extension === 'xls'|| role.extension === 'xlsm' " style="color: green;"></i>
                                <i class="ri-folder-line" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                <i class="ri-image-2-line" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                <i class="ri-folder-zip-line text-warning" v-else-if="role.extension === 'zip'"></i>
                                <i class="ri-file-ppt-line" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                <i class="ri-file-word-line" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                <i class="ri-file-excel-line" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                <i class="ri-file-text-line" v-else-if="role.extension === 'txt'"></i>
                                <i class="ri-pencil-ruler-2-line text-info" v-else-if="role.extension === 'dwg' || role.extension === 'mc3'"></i>
                                <i class="ri-file-unknown-line" v-else></i> 
                            </div>
                        </div>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <h5 class="fs-13 mb-1"><a href="javascript:void(0)" class="text-primary text-truncate d-block" :title="role.nombre" @click="MostrarArchivo(role.url,role.extension,role.nombre)">{{role.nombre}}</a></h5>
                        <div><span v-if="role.tamanomb!=null" class="text-muted"> {{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                    </div>
                    <div class="flex-shrink-0 ms-2">
                        <div class="d-flex gap-1">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class=" ri-more-2-line"></i>
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a style="cursor: pointer" class="dropdown-item" :href='role.url' target="_blank" rel="noopener noreferrer"><i class="ri-window-fill align-bottom me-2 text-muted"></i>Descargar</a>
                                    </li>
                                    <li>
                                        <a style="cursor: pointer" class="dropdown-item" @click="MostrarArchivo(role.url,role.extension,role.nombre)" ><i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
`,
});
