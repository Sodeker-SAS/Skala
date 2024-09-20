Vue.component("comp-formato-requisicion-reposicion", {
    data: function () {
        return {
        };
    },
    methods: {
        ingresarTab(tab) {
            vue_radicacion.ingresarTab(tab);
        },

        MostrarPerfilRadicado(id, accion) {
            vue_radicacion.MostrarPerfilRadicado(id, accion);
        },

        MostrarVidriosPaneleRadicado(id, accion) {
            vue_radicacion.MostrarVidriosPaneleRadicado(id, accion);
        },


    },
    computed: {
        
    },
    props: [
        'registroRadicadoData', 
        'itemsContratosRadicados',
        'accesoriosRadicados',
        'perfilesRadicados',
        'VidriosPanelesRadicados',
        'adjuntosRadicacionSuministros',
        'bandera',
        'nombreTab'
    ],
    mounted() {
        
    },
    template: /* vue-html */ `
        <div>
            <div class="card container-fluid mt-1" style="margin-bottom: 0px">
                <ul class="nav nav-tabs nav-tabs-custom nav-info mb-2" role="tablist">
                    
                    <li class="nav-item" role="presentation" id="nav_items_vista" v-if="registroRadicadoData.idTipo != 3">
                        <a class="nav-link active py-3" data-bs-toggle="tab" href="#fabricacion_items_vista_comp" role="tab" aria-selected="true">
                            <i class=" ri-list-check me-1 align-bottom"></i> Items
                            <span class="text-muted fs-6 fw-normal" v-text="'('+itemsContratosRadicados.length+')'"></span>
                        </a>
                    </li> 
                    <li class="nav-item" role="presentation" id="nav_accesorios_vista" v-if="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                        <a class="nav-link py-3 " data-bs-toggle="tab" href="#Accesorios_vista_comp" role="tab" aria-selected="false" tabindex="-1">
                            <i class="  ri-file-text-line me-1 align-bottom"></i> Accesorios
                        </a>
                    </li>
                    <li class="nav-item" role="presentation" id="nav_perfiles_vista" v-if="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                        <a class="nav-link py-3 " data-bs-toggle="tab" href="#Perfiles_vista_comp" role="tab" aria-selected="false" tabindex="-1">
                            <i class="  ri-file-text-line me-1 align-bottom"></i> Perfiles
                        </a>
                    </li>

                    <li class="nav-item" role="presentation" id="nav_perfiles" v-show="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                        <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Vidrios-Paneles_vista_comp" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('paneles')">
                            <i class="  ri-file-text-line me-1 align-bottom"></i> Paneles
                        </a>
                    </li> 
                    <li class="nav-item" role="presentation" id="nav_vidrios" v-show="registroRadicadoData.idTipo == 2 || registroRadicadoData.idTipo == 3">
                        <a class="nav-link py-3 nav-radicado" data-bs-toggle="tab" href="#Vidrios-Paneles_vista_comp" role="tab" aria-selected="false" tabindex="-1" @click="ingresarTab('vidrios')">
                            <i class="  ri-file-text-line me-1 align-bottom"></i> Vidrios
                        </a>
                    </li>


                    <li class="nav-item" role="presentation" id="nav_orden_reposicion_vista" v-if="registroRadicadoData.idTipo == 3">
                        <a class="nav-link py-3 " data-bs-toggle="tab" href="#tapa_reposicion_vista" role="tab" aria-selected="false" tabindex="-1">
                            <i class="  ri-file-text-line me-1 align-bottom"></i> Orden reposición
                        </a>
                    </li>
                    <li class="nav-item" role="presentation" id="nav_suministros_vista" v-if="registroRadicadoData.idTipo == 4">
                        <a class="nav-link py-3 " data-bs-toggle="tab" href="#suministros_vista" role="tab" aria-selected="false" tabindex="-1">
                            <i class="  ri-file-text-line me-1 align-bottom"></i> Suministros
                        </a>
                    </li>
                </ul>
            </div>
            <div class="tab-content">
                <div class="tab-pane fade active show" id="fabricacion_items_vista_comp" role="tabpanel">
                    <div class="team-list list-view-filter" v-if="bandera == 'ver'">
                        <card-items-radicados
                            v-for = "post in itemsContratosRadicados"
                            v-if = "itemsContratosRadicados.length > 0" 
                            v-bind:key = "post.id"
                            v-bind:item = post
                            v-bind:idui = "post.id"  
                            ref = "compItemsContratosRadicados"
                        >
                        </card-items-radicados>
                    </div>
                </div>
                <div class="tab-pane" id="Accesorios_vista_comp" role="tabpanel" >
                    <div class="card">
                        <div class="card-body" style="overflow:auto;">
                            <div  class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                <div class="d-flex align-items-center mb-3">
                                    <h5 class="mb-0 flex-grow-1">Accesorios</h5>
                                    <div class="flex-shrink-0" v-show="accesoriosRadicados.length > 0">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a  :href="'/AccesoriosRadicadosExport/'+registroRadicadoData.idRadicado" target="_blank" rel="noopener noreferrer"  class="btn btn-sm btn-success" >
                                                <i class="fas fa-file-excel"></i>&nbsp;Exportar
                                            </a>
                                        </div>
                                    </div> 
                                </div>
                                    <table class="table dataTable mb-0 table-sm" id="table_accesorios">
                                        <thead class="text-muted table-lightel">
                                            <tr>
                                                <th>Tipo</th>
                                                <th>Referencia</th>
                                                <th>Cant.</th>
                                                <th>Descripción AC</th>
                                                <th>Descripción</th>
                                                <th>Observación</th>
                                                <th>N Planos</th>
                                            </tr>
                                        </thead>
                                        <tbody class="list form-check-all">
                                            <tr v-for="item in accesoriosRadicados">
                                                <td >Accesorios</td>
                                                <td  v-text="item.codigo != null ?  item.codigo:item.referencia "></td>
                                                <td  v-text="item.cantidad">1</td>
                                                <td  class="text-truncate" style="max-width: 300px" v-text="item.descripcionSAP" ></td>
                                                <td  class="text-truncate" v-text="item.descripcion"> </td>
                                                <td  class="text-truncate" v-text="item.observaciones"> </td>
                                                <td v-text="item.totalPlanos"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="Perfiles_vista_comp" role="tabpanel"  >
                    <div class="card">
                        <div class="card-body" style="overflow:auto;">
                            <div class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                <div class="d-flex align-items-center mb-3">
                                    <h5 class="mb-0 flex-grow-1">Perfiles</h5>
                                    <div class="flex-shrink-0" v-show="perfilesRadicados.length > 0">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a  :href="'/perfilesRadicadosExport/'+registroRadicadoData.idRadicado" target="_blank" rel="noopener noreferrer"  class="btn btn-sm btn-success" >
                                                <i class="fas fa-file-excel"></i>&nbsp;Exportar
                                            </a>
                                        </div>
                                    </div> 
                                </div>
                                    <table class="table dataTable mb-0 table-sm" id="table_perfiles">
                                        <thead class="text-muted table-lightel">
                                            <tr>
                                                <th>Tipo</th>
                                                <th>Referencia</th>
                                                <th >Descripción</th>
                                                <th>Cant.</th>
                                                <th>acabado</th>
                                                <th>longitud</th>
                                                <th>observación</th>
                                                <th>planos</th>
                                            </tr>
                                        </thead>
                                        <tbody class="list form-check-all">
                                            <tr v-for="item in perfilesRadicados" style="cursor: pointer">
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')">Perfiles</td>
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.referencia"></td>
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')" class="text-truncate"  v-text="item.descripcion" ></td>
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.cantidad"></td>
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')" class="text-truncate" v-text="item.acabado"></td>
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.longitud"></td>
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')" class="text-truncate" v-text="item.observaciones"></td>
                                                <td @click="MostrarPerfilRadicado(item.id,'ver')" v-text="item.planos"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="Vidrios-Paneles_vista_comp" role="tabpanel" >
                    <div class="card">
                        <div class="card-body" style="overflow:auto;">
                            <div  class="mb-1" style="padding-left: 1%; padding-right: 1%; padding-top: 0.5%">
                                <div class="d-flex align-items-center mb-3">
                                    <h5 class="mb-0 flex-grow-1" v-text="nombreTab">Vidrios-Paneles</h5>
                                    <div class="flex-shrink-0" v-show="VidriosPanelesRadicados.length > 0">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <a  :href="'/vidriosRadicadosExport/'+registroRadicadoData.idRadicado" target="_blank" rel="noopener noreferrer"  class="btn btn-sm btn-success" >
                                                <i class="fas fa-file-excel"></i>&nbsp;Exportar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <table class="table dataTable mb-0 table-sm" id="table_vidrios">
                                    <thead class="text-muted table-lightel">
                                        <tr>
                                            <th>Código</th>
                                            <th class="text-truncate" style="max-width: 300px">Descripción</th>
                                            <th>Cant.</th>
                                        </tr>
                                    </thead>
                                    <tbody class="list form-check-all">
                                        <tr v-for="item in VidriosPanelesRadicados" style="cursor: pointer">
                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')" v-text="item.codigo"></td>
                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')" class="text-truncate" style="max-width: 300px"  v-text="item.descripcion == 0 ? item.observaciones : item.descripcion"></td>
                                            <td @click="MostrarVidriosPaneleRadicado(item.id,'ver')" v-text="item.cantidad"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div> 
                <div class="tab-pane" id="tapa_reposicion_vista" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <div id="reposicion_detalles">
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                        <label class="form-label" for="">Radicado del material a reponer</label>
                                        <input type="text" placeholder="Ingrese código radicado" class="form-control accion" v-model="registroRadicadoData.radicadoMaterial">
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                        <label class="form-label" for="">OP</label>
                                        <input type="text" placeholder="Ingrese Op" class="form-control accion" v-model="registroRadicadoData.op">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                        <label class="form-label" for="">Pedido de vidrio</label>
                                        <input type="text" placeholder="Ingrese pedido" class="form-control accion"  v-model="registroRadicadoData.pedidoVidrio">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="">Descripción de lo ocurrido</label>
                                        <textarea name="" id="" rows="2" class="form-control accion" v-model="registroRadicadoData.descripcionOcurrido"></textarea>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                        <label class="form-label" for="">Responsable</label>
                                        <input type="text" class="form-control accion" v-model="registroRadicadoData.responsable">
                                    </div>
                                    <div class="col-xs-12 col-sm-12 col-md-6 col-lg-6  mb-3">
                                        <label class="form-label" for="">Cargo</label>
                                        <input type="text" class="form-control accion" v-model="registroRadicadoData.cargo">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12  mb-3">
                                        <label class="form-label" for="">Quien reporta</label>
                                        <input type="text" placeholder="" class="form-control accion" v-model="registroRadicadoData.quienReporta">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="suministros_vista" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <div class="vstack gap-2 mt-3">
                                <div class="border rounded border-dashed p-2" v-for="role in adjuntosRadicacionSuministros">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm">
                                                <div class="avatar-title bg-light text-secondary rounded fs-24">
                                                    <i class="ri-file-pdf-fill" v-if="role.extension === 'pdf' || item.extension === 'PDF'" style="color: red;"></i>
                                                    <i class="ri-video-line" v-else-if="role.extension === 'mp4'" style="color: yellow;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlxs' || role.extension === 'xls' || item.extension === 'xlsm' " style="color: green;"></i>
                                                    <i class="ri-folder-fill" v-else-if="role.extension === 'docx'" style="color: blue;"></i>
                                                    <i class="ri-image-2-fill" v-else-if="role.extension === 'png' || role.extension === 'jpg'" style="color: blue;"></i>
                                                    <i class="ri-folder-zip-line" v-else-if="role.extension === 'zip' || role.extension === 'rar'" style="color: blue;"></i>
                                                    <i class="ri-file-ppt-fill" v-else-if="role.extension === 'ppt' || role.extension === 'pptx'" style="color: orange;"></i>
                                                    <i class="ri-file-word-fill" v-else-if="role.extension === 'doc'" style="color: blue;"></i>
                                                    <i class="ri-file-excel-fill" v-else-if="role.extension === 'xlsx'" style="color: green;"></i>
                                                    <i class="ri-file-text-fill" v-else-if="role.extension === 'txt'"></i>
                                                    <i class="ri-file-download-line" v-else-if="item.extension === 'dwg'"></i>
                                                    <i class="ri-mail-send-line" v-else-if="item.extension === 'msg'"></i>
                                                    <i class=" ri-file-music-line" v-else-if="item.extension === 'mp3'"></i>
                                                    <i class="ri-file-unknown-fill" v-else></i>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <h5 class="fs-13 mb-1"><a href="#" @click="MostrarArchivoContrato(role.url,role.extension)" class="text-body text-truncate d-block">@{{role.nombre}}</a></h5>
                                            <div><span v-if="role.tamanomb!=null" > @{{role.tamanomb}}MB </span>  <span v-else>1MB</span></div>
                                        </div>
                                        <div class="flex-shrink-0 ms-2">
                                            <div class="d-flex gap-1">
                                                <a :href='role.url' target="_blank" rel="noopener noreferrer"><button type="button" class="btn btn-sm btn-icon text-muted  fs-18"><i class="ri-download-2-line"></i></button></a>
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-icon text-muted  fs-18 dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" @click="MostrarArchivoContrato(role.url,role.extension)" href="#" ><i class="ri-eye-fill align-bottom me-2 text-muted"></i>Ver</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
`,
});
