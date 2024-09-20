@extends('layouts.velzon.master')
@section('title', 'Produccion')
@section('content_header')
    Programación producción
@stop

@section('content')
    <div  id="app">
        <div id="pagina_principal">

            <div id="div_lista_radicados">
                <div class="row" id="barraSuperior">
                    <div class="col-12"> 
                        <div class="page-title-box d-sm-flex align-items-center">
                            <h4 class="mb-2 mt-2" style="margin-left: 15px">Programación de Producción</h4>
                        </div>
                    </div>
                </div>
    
                <div class="card mb-1">
                    <ul class="nav nav-tabs nav-tabs-custom nav-success" role="tablist">
                        <li class="nav-item" role="presentation" @click="listar(null)">
                            <a class="nav-link All py-3 active show" data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                <i class=" ri-history-fill me-1 align-bottom"></i> En proceso
                            </a>
                        </li>
                        <li class="nav-item" role="presentation" @click="listar(7)">
                            <a class="nav-link All py-3 " data-bs-toggle="tab" id="home2" href="#home1" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-time-line me-1 align-bottom"></i> Pendientes
                                <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1">99</span>
                            </a>
                        </li>
    
                        <li class="nav-item" role="presentation"  @click="listar(4)">
                            <a class="nav-link py-3 Delivered" data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="false" tabindex="-1">
                                <i class="ri-thumb-up-line me-1 align-bottom"></i> Finalizado
                            </a>
                        </li>
                    </ul>
                </div>
    
                <div class="card" style="padding: 1%">
                    <div class="row border-bottom ">
                        <div class="col-2 mt-2 pt-2 align-items-center">
                            <h6>
                                Obra
                            </h6>
                        </div>
        
                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                            <h6 class="text-center">
                                Fecha Rad
                            </h6>
                        </div>
        
                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                            <h6 class="text-center">
                                Fecha Ing
                            </h6>
                        </div>
        
                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                            <h6 class="text-center">
                                Fecha Plan
                            </h6>
                        </div>
        
                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center" style="padding: 0px">
                            <h6>
                                Valor
                            </h6>
                        </div>
        
                        <div class="col-1 mt-2 pb-2 pt-2 align-items-center" style="padding: 0px">
                            <h6>
                                Línea
                            </h6>
                        </div>
        
                        <div class="col-5">
                            <h6 class="text-center" v-text="formatoMesData"></h6> <!-- MES ACTUAL CALENDARIO -->
                            <div class="d-flex justify-content-between">
                                <a type="button" @click="obtenerDiasSemanaAnteriorDespues('anterior')"><i class=" ri-arrow-left-s-line fs-16 me-1 align-top"></i></a>
                                <h6 class="pt-1" v-text="diasSemana[0].numeroDia"></h6>
                                <h6 class="pt-1" v-text="diasSemana[1].numeroDia"></h6>
                                <h6 class="pt-1" v-text="diasSemana[2].numeroDia"></h6>
                                <h6 class="pt-1" v-text="diasSemana[3].numeroDia"></h6>
                                <h6 class="pt-1" v-text="diasSemana[4].numeroDia"></h6>
                                <h6 class="pt-1" v-text="diasSemana[5].numeroDia"></h6>
                                <h6 class="pt-1" v-text="diasSemana[6].numeroDia"></h6>
                                <a type="button" @click="obtenerDiasSemanaAnteriorDespues('siguiente')"><i class="  ri-arrow-right-s-line fs-16 me-1 align-top"></i></a>
                            </div>
                        </div>
        
                    </div>
        
                    <card-radicado v-for="post in radicados" 
                        v-bind:key = "post.id"
                        v-bind:idui = "post.id" 
                        v-bind:item = post>
                    </card-radicado> 
                </div>
    
            </div>
    
            <div id="div_detalles_vista" style="visibility: hidden; display:none">
                <div class="col-lg-12">
                    <div class=" mb-3 mt-n4 mx-n4"> 
                        <div class="bg-soft-info"> 
                            <div class="pb-0 px-5 pt-3">
                                <div class="mb-3">
                                    <div class="col-md">
                                        <div class=" align-items-center g-3">
                                            <div class="col-md">
                                                <div style="display: flex;">
                                                    <div class="row" style="width: 100%">
                                                        <div class="col-md-10" @click="volverMain()">
                                                            <h4 class="fw-bold" style="cursor: pointer"> <i class="bx bx-left-arrow-alt" style="font-size: 20px;" ></i>&nbsp;RADICADO @{{registroRadicadoData.codigoRadicado}}<span></span></h4>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="hstack gap-3 flex-wrap">
                                                    <div>
                                                        <i class="ri-building-line align-bottom me-1"></i>
                                                        <span>@{{registroRadicadoData.obra}}</span> 
                                                    </div>
                                                    <div class="hstack gap-3 flex-wrap" >
                                                        <div class="vr"></div>
                                                        <div> <span class="fw-medium"> Fecha de Creación : </span>@{{registroRadicadoData.fechaRadicacion}}</div>
                                                        <div class="vr"></div>
                                                        <div> <span class="fw-medium">Asesor : </span>@{{registroRadicadoData.asesor}}</div>
                                                        <div class="vr"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link fw-semibold active show" id="txt_a_detalle" data-bs-toggle="tab" href="#project-overview" role="tab" aria-selected="true">
                                            Detalles
                                        </a>
    
                                    </li>
                                    <li class="nav-item" >
                                        <a class="nav-link fw-semibold" data-bs-toggle="tab" href="#project-documents"
                                            role="tab" aria-selected="false" tabindex="-1">
                                            Adjuntos
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!-- end card body -->
                        </div>
                    </div>
                    <!-- end card -->
                </div>
                <!-- end row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-content">
                            <div class="tab-pane fade active show" id="project-overview" role="tabpanel">
                                <div class="row">
                                    <div class="col-9">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="col-xs-4 col-sm-4	col-md-4 col-lg-4" style="float: left">
                                                    <h4 class="card-title mb-0 flex-grow-1">Detalles</h4>
                                                </div>
                                            </div> 
                                            <div class="card-body">
                                                <div class="text-muted">
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Cliente </h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.cliente}}</p>
                                                        </div>
                                                        <div class="col-8">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Obra</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.obra}}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Asesor </h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.asesor}}</p>
                                                        </div>
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Medido por</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.medidoPor}}</p>
                                                        </div>
                                                        <div class="col-4">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Valor</h6>
                                                            <p class="text-uppercase">$ @{{registroRadicadoData.valor}}</p>
                                                        </div>
                                                    </div>
                                                    <div class="row mb-2">
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Municipio</h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.municipio}}</p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Linea </h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.linea}}</p>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <h6 class="mb-1 fw-semibold text-uppercase">Codigo Radicado </h6>
                                                            <p class="text-uppercase">@{{registroRadicadoData.codigoRadicado}}</p>
                                                        </div>
                                                    </div>
                                                    <h6 class="mb-1 fw-semibold text-uppercase">Descripción </h6>
                                                    <p>@{{registroRadicadoData.descripcion}}</p>
                                                </div>
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title mb-0 flex-grow-1">Items</h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="team-list list-view-filter">
                                                    <card-items-radicados v-for="post in itemsContratosRadicados" 
                                                    v-bind:key = "post.id" 
                                                    v-bind:item=post
                                                    v-bind:idui="post.id" >
                                                    </card-items-radicados>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4 class="card-title mb-0 flex-grow-1">Items</h4>
                                            </div> 
                                            <div class="card-body" id="div_responsable">
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                        <!-- end card -->
                                    </div>
                                </div>
                            </div>
    
    
                            <div class="tab-pane fade" id="project-documents" role="tabpanel">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="col-xs-4 col-sm-4	col-md-4 col-lg-4"  style="float: left">
                                            <h4 class="card-title mb-0 flex-grow-1">Documentos</h4>
                                        </div>
                                    </div>
                                    <div class="card-body">
    
                                        <div class="row" id="folderlist-data">
                                            <div class="col-xxl-3 col-4 folder-card" @click="ListarArchivosRadicacionXTipoDocumento(1)" style="cursor: pointer">
                                                <div class="card bg-light shadow-none" id="folder-1">
                                                    <div class="card-body card-carpeta">
                                                        <div class="d-flex mb-1">
                                                            <div class="form-check form-check-danger mb-3 fs-15 flex-grow-1">
                                                            </div>
                                                        </div>
                                                        <div class="text-center">
                                                            <div class="mb-2">
                                                                <i class="ri-folder-2-fill align-bottom text-warning display-5"></i>
                                                            </div>
                                                            <h6 class="fs-15 folder-name">Contrato</h6>
                                                        </div>
                                                        <div class="hstack mt-4 text-muted">
                                                            <span class="me-auto"><b></b> </span>
                                                            <span><b></b></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-xxl-3 col-4 folder-card" @click="ListarArchivosRadicacionesXtipodocumento(0)" style="cursor: pointer">
                                                <div class="card bg-light shadow-none" id="folder-2">
                                                    <div class="card-body card-carpeta">
                                                        <div class="d-flex mb-1">
                                                            <div class="form-check form-check-danger mb-3 fs-15 flex-grow-1">
                                                            </div>
                                                        </div>
    
                                                        <div class="text-center">
                                                            <div class="mb-2">
                                                                <i class="ri-folder-2-fill align-bottom text-warning display-5"></i>
                                                            </div>
                                                            <h6 class="fs-15 folder-name">Planos</h6>
                                                        </div>
                                                        <div class="hstack mt-4 text-muted">
                                                            <span class="me-auto"><b></b> </span>
                                                            <span><b></b></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->
                                            <div class="col-xxl-3 col-4 folder-card" @click="ListarArchivosRadicacionesXtipodocumento(0)" style="cursor: pointer">
                                                <div class="card bg-light shadow-none" id="folder-3">
                                                    <div class="card-body card-carpeta">
                                                        <div class="d-flex mb-1">
                                                            <div class="form-check form-check-danger mb-3 fs-15 flex-grow-1"></div>
                                                        </div>
                        
                                                        <div class="text-center">
                                                            <div class="mb-2">
                                                                <i class="ri-folder-2-fill align-bottom text-warning display-5"></i>
                                                            </div>
                                                            <h6 class="fs-15 folder-name">Radicado</h6>
                                                        </div>
                                                        <div class="hstack mt-4 text-muted">
                                                            <span class="me-auto"><b></b> </span>
                                                            <span><b></b></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
    
                                            <div class="col-xxl-3 col-4 folder-card" @click="ListarArchivosRadicacionesXtipodocumento(1)" style="cursor: pointer">
                                                <div class="card bg-light shadow-none" id="folder-3">
                                                    <div class="card-body card-carpeta">
                                                        <div class="d-flex mb-1">
                                                            <div class="form-check form-check-danger mb-3 fs-15 flex-grow-1">
                                                            </div>
                                                            {{-- <div class="dropdown">
                                                                <button class="btn btn-ghost-primary btn-icon btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                                    <i class="ri-more-2-fill fs-16 align-bottom"></i>
                                                                </button>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    <li><a class="dropdown-item view-item-btn" href="javascript:void(0);" @click="ListarArchivosRadicacionesXtipodocumento(1)">Abrir</a></li>
                                                                </ul>
                                                            </div> --}}
                                                        </div>
                        
                                                        <div class="text-center">
                                                            <div class="mb-2">
                                                                <i class="ri-folder-2-fill align-bottom text-warning display-5"></i>
                                                            </div>
                                                            <h6 class="fs-15 folder-name">Alistamiento</h6>
                                                        </div>
                                                        <div class="hstack mt-4 text-muted">
                                                            <span class="me-auto"><b></b> </span>
                                                            <span><b></b></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--end col-->
                                        </div>
    
    
    
                                        <div class="row" id="div_archivos_datos"  style="display: none"> 
                                            <div class="col-lg-12">
                                                <div class=" table-card">
                                                    <table class="table table-borderless align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th scope="col"  style="cursor: pointer"> <i class="bx bx-left-arrow-alt" style="font-size: 20px;top:5px;position: relative;" @click="volverCarpetasArchivos()"></i> &nbsp;Nombre del archivo</th>
                                                                <th scope="col">Tipo</th>
                                                                <th scope="col">Tamaño</th>
                                                                <th scope="col">Fecha</th>
                                                                <th scope="col" style="width: 120px;">Acciones</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr v-for="item in adjuntosContrato">
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf'"></i>
                                                                                <i class="ri-video-line" v-else-if="item.extension === 'mp4'"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlzs' || item.extension === 'xls'"></i>
                                                                                <i class="ri-folder-fill" v-else-if="item.extension === 'docx' || item.extension === 'doc'"></i>
                                                                                <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg'"></i>
                                                                                <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"></i>
                                                                                <i class="ri-file-word-fill" v-else-if="item.extension === 'rtf'"></i>
                                                                                <i class="ri-file-code-fill" v-else-if="item.extension === 'html' || item.extension === 'css' || item.extension === 'js'"></i>
                                                                                <i class="ri-music-fill" v-else-if="item.extension === 'mp3'"></i>
                                                                                <i class="ri-file-exclamation-fill" v-else></i>
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h5 class="fs-14 mb-0"><a href="javascript:void(0)"
                                                                                    class="text-dark">@{{item.nombre}}</a>
                                                                            </h5>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>@{{item.extension}} File</td>
                                                                <td>@{{item.tamanomb}} MB</td>
                                                                <td>@{{item.fechaVigencia }}</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a
                                                                            class="btn btn-sm btn-soft-secondary  btn-icon shadow-none"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i class="ri-more-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                                            <li>
                                                                                <a class="dropdown-item" @click="MostrarArchivoContrato(item.url,item.extension)">
                                                                                    <i class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver
                                                                                </a>
                                                                            </li>
                                                                            <li ><a class="dropdown-item"
                                                                                    :href='item.url' target="_blank" rel="noopener noreferrer" ><i
                                                                                        class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                                            </li>
                                                                            <li class="dropdown-divider"></li>
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                            <tr v-for="item in adjuntosRadicado">
                                                                <td>
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="avatar-sm">
                                                                            <div
                                                                                class="avatar-title bg-light text-secondary rounded fs-24 shadow">
                                                                                {{-- <i class="ri-file-pdf-fill" v-if="item.extension=='pdf'" ></i>
                                                                                <i class="ri-video-line"  v-else-if="item.extension=='mp4'"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension=='xlzs' || item.extension=='xls' "></i>
                                                                                <i class="ri-folder-fill"  v-else-if="item.extension=='docx'"></i>
                                                                                <i class="ri-image-2-fill"  v-else-if="item.extension=='png' ||  item.extension=='jpg'"></i>
                                                                                <i class="ri-folder-zip-line" v-else></i> --}}
    
                                                                                <i class="ri-file-pdf-fill" v-if="item.extension === 'pdf'"></i>
                                                                                <i class="ri-video-line" v-else-if="item.extension === 'mp4'"></i>
                                                                                <i class="ri-file-excel-fill" v-else-if="item.extension === 'xlzs' || item.extension === 'xls'"></i>
                                                                                <i class="ri-folder-fill" v-else-if="item.extension === 'docx' || item.extension === 'doc'"></i>
                                                                                <i class="ri-image-2-fill" v-else-if="item.extension === 'png' || item.extension === 'jpg'"></i>
                                                                                <i class="ri-file-text-fill" v-else-if="item.extension === 'txt'"></i>
                                                                                <i class="ri-file-ppt-fill" v-else-if="item.extension === 'ppt' || item.extension === 'pptx'"></i>
                                                                                <i class="ri-file-word-fill" v-else-if="item.extension === 'rtf'"></i>
                                                                                <i class="ri-file-code-fill" v-else-if="item.extension === 'html' || item.extension === 'css' || item.extension === 'js'"></i>
                                                                                <i class="ri-music-fill" v-else-if="item.extension === 'mp3'"></i>
                                                                                <i class="ri-file-exclamation-fill" v-else></i>
                                                                                
                                                                            </div>
                                                                        </div>
                                                                        <div class="ms-3 flex-grow-1">
                                                                            <h5 class="fs-14 mb-0"><a href="javascript:void(0)"
                                                                                    class="text-dark">@{{item.nombre}}</a>
                                                                            </h5>
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                                <td>@{{item.extension}} File</td>
                                                                <td>@{{item.tamanomb}} MB</td>
                                                                <td>@{{item.fechaVigencia }}</td>
                                                                <td>
                                                                    <div class="dropdown">
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-sm btn-soft-secondary  btn-icon shadow-none"
                                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                                            <i class="ri-more-fill"></i>
                                                                        </a>
                                                                        <ul class="dropdown-menu dropdown-menu-end"
                                                                            style="" >
                                                                            <li><a class="dropdown-item"
                                                                                @click="MostrarArchivoContrato(item.url,item.extension)"><i
                                                                                        class="ri-eye-fill me-2 align-bottom text-muted"></i>Ver</a>
                                                                            </li>
                                                                            {{-- <li v-if="botonMostrar!='Ver'"><a class="dropdown-item"
                                                                                @click="MostrarInformacionArchivoContrato(item.id)"><i
                                                                                        class="ri-edit-fill me-2 align-bottom text-muted"></i>Editar</a>
                                                                            </li> --}}
                                                                            {{-- "javascript:void(0);" --}}
                                                                            <li><a class="dropdown-item"
                                                                                    :href='item.url' target="_blank" rel="noopener noreferrer" ><i
                                                                                        class="ri-download-2-fill me-2 align-bottom text-muted"></i>Descargar</a>
                                                                            </li>
                                                                            <li class="dropdown-divider"></li>
                                                                            {{-- <li><a class="dropdown-item"
                                                                                @click="EliminarAdjuntoContrato(item.id)"><i
                                                                                        class="ri-delete-bin-5-fill me-2 align-bottom text-muted" v-if="Tipouser=='admin' || item.idUsurioCrea==idActual"></i>Eliminar</a>
                                                                            </li> --}}
                                                                        </ul>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                                {{-- <div class="text-center mt-3">
                                                    <a href="javascript:void(0);" class="text-success "><i
                                                            class="mdi mdi-loading mdi-spin fs-20 align-middle me-2"></i> Load
                                                        more </a>
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- end tab pane -->
                        </div>
                    </div>
                    <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            
            
        </div>
    </div>
        </div>
</div>
@stop

@section('css')  

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>

        .card-radicado:hover {
            background-color: #f3f6f9 !important;
        }

        .color-btn-normal {
            background-color: #fafafa
        }

        .consecutivo-radicado:hover{
            text-decoration: underline;
            cursor: pointer;
        }

        .card-carpeta:hover{
            background-color: #e2f0fc
        }

        @import url(https://fonts.googleapis.com/css?family=Poppins:100,100italic,200,200italic,300,300italic,regular,italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic);
        :root {
            --primary-color: #89c2d9;
            --text-color: #1d1d1d;
            --bg-color: #f1f1fb;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        /* body {
            background-color: #fff;
        } */
        .container {
            width: 100%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .calendar {
            width: 100%;
            max-width: 600px;
            padding: 30px 20px;
            border-radius: 10px;
            background-color: #f9f9fa;
            /* margin: 10%; */
        }
        .calendar .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #ccc;
        }       
        .calendar .header .month {
            display: flex;
            align-items: center;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-color);
        }
        .calendar .header .btns {
            display: flex;
            gap: 10px;
        }
        .calendar .header .btns .btn {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            color: #cecece;
            /* background-color: var(--primary-color); */
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
        }
        /* .calendar .header .btns .btn:hover {
            background-color: #db0933;
            transform: scale(1.05);
        } */
        .weekdays {
            display: flex;
            gap: 10px;
            margin-bottom: 10px;
        }
        .weekdays .day {
            width: calc(100% / 7 - 10px);
            text-align: center;
            font-size: 12px;
            font-weight: 600;
        }
        .days {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .days .day {
            width: calc(100% / 7 - 10px);
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 400;
            color: var(--text-color);
            background-color: #fff;
            transition: all 0.3s;
        }
        /* .days .day:not(.next):not(.prev):hover {
            color: #fff;
            background-color: var(--primary-color);
            transform: scale(1.05);
        } */
        /* .days .day.today {
            color: #fff;
            background-color: var(--primary-color);
        } */
        .days .day.troquelado {
            color: #fff;
            background-color: #299cdb;
        }
        .days .day.despacho {
            color: #fff;
            background-color: #f06548;
        }
        .days .day.ensamble {
            color: #fff;
            background-color: #405189;
        }
        .days .day.next,
        .days .day.prev {
            color: #ccc;    
        }

        /* Credits */
        .credits a {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 14px;
            color: #aaa;
        }
        .credits span {
            color: var(--primary-color);
        }
    </style>

@stop

@section('js')
  
    <!-- CSS -->

<!-- JavaScript -->

    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/form-pickers.init.js')}}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    {{-- librerias extgernas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="/js/global.js"></script> 
    <script src="/js/produccion/produccion.js"></script> 
@stop