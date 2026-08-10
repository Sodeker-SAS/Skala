@extends('layouts.velzon.master')
@section('title', 'Control Ensamble')
@section('content_header')
    Listado Control Ensamble
@stop
@section('content')
    <div id="app">
        <div id="pagina_principal">
            <div v-if="vistaActiva == 'listado_solicitudes_material'">
                <div class="card">
                    <div class="card-header py-2 border-bottom-dashed">
                        <div class="d-flex align-items-center">
                            <h3 class="card-title mb-0 flex-grow-1" >Solicitudes Materiales</h3>
                            <button type="button" class="btn  btn-soft-info shadow-none me-2 py-1 ms-auto"
                                @click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip"
                                data-bs-placement="top" title="Buscar Plano"><i
                                    class="ri-file-search-line fs-18"></i></button>
                            <button type="button" class="btn btn-success" @click="MostrarValidacionCodigo(null)">
                                <i class="ri-file-list-line me-1 align-middle"></i>Gestionar Solicitudes
                            </button>
                        </div>
                    </div>
                    <div class="card-body px-1 pt-0">
                        <div class="row border-bottom mx-1 px-0 ">
                            <div class="col-2 mt-2 pb-2 pt-2 d-flex align-items-center" style="left: 0">
                                <h6 class="mb-0">Consecutivo</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
                                <h6 class="mb-0">Fecha Creación</h6>
                            </div>
                            <div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center">
                                <h6 class="mb-0">Radicado</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
                                <h6 class="mb-0">Solicitante</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
                                <h6 class="mb-0">Estado</h6>
                            </div>
                        </div>
                        <div class="row border-bottom card-radicado mx-1 px-0 d-flex align-items-center"
                            v-for="(item, index) in solicitudes_materiales_gestionadas"
                            @click="MostrarValidacionCodigo(item.id)" style="cursor: pointer;">
                            <div class="col-2 d-flex align-items-center py-2">
                                <h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo"></h5>
                            </div>
                            <div class="col-2 d-flex align-items-center py-2">
                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                    v-text="convertirFechaMostrar(item.fecha)"></p>
                            </div>
                            <div class="col-4 d-flex align-items-center py-2">
                                <div class="d-flex flex-grow-1 overflow-hidden">
                                    <div>
                                        <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                            v-text="item.consecutivo_radicado"></h5>
                                        <p class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                            v-text="item.nombre_obra"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-2 d-flex align-items-center py-2">
                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                    v-text="item.nombre_solicitante"></p>
                            </div>
                            <div class="col-2 d-flex align-items-center py-2">
                                <span class="badge bg-soft-primary my-2 text-primary"
                                    v-show="item.estado == 2">Gestionado Almacen</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="validacion-codigo" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
                aria-labelledby="modalPinAccesoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title" id="modalPinAccesoLabel">Acceso Solicitud</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="text-center mt-2">
                                {{-- <h4>Acceso Solicitud</h4> --}}
                                <p class="text-muted">Ingresa tu PIN para verificar tu identidad y continuar con el proceso.
                                </p>
                            </div>
                            <div class=" mt-4" :class="isMobile == true ? 'px-1 py-3' : 'p-3'">
                                <form class="digit-group">
                                    <div class="wallet-add">
                                        <div class="otp-box">
                                            <div class="forms-block text-center">
                                                <input type="password" class="digit-input" id="digit-1"
                                                    :style="isMobile == true ? 'width: 64px; height: 64px;' :
                                                        'width: 74px; height: 74px;'"
                                                    maxlength="1" autocomplete="off" @keyup.enter="ValidarPIN()">
                                                <input type="password" class="digit-input" id="digit-2"
                                                    :style="isMobile == true ? 'width: 64px; height: 64px;' :
                                                        'width: 74px; height: 74px;'"
                                                    maxlength="1" autocomplete="off" @keyup.enter="ValidarPIN()">
                                                <input type="password" class="digit-input" id="digit-3"
                                                    :style="isMobile == true ? 'width: 64px; height: 64px;' :
                                                        'width: 74px; height: 74px;'"
                                                    maxlength="1" autocomplete="off" @keyup.enter="ValidarPIN()">
                                                <input type="password" class="digit-input" id="digit-4"
                                                    style="margin-right: 0px !important;"
                                                    :style="isMobile == true ? 'width: 64px; height: 64px;' :
                                                        'width: 74px; height: 74px;'"
                                                    maxlength="1" autocomplete="off" @keyup.enter="ValidarPIN()">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-3 text-danger" id="mensaje-error">
                                    </div>
                                    <div class="mb-2 mt-4">
                                        <button class="btn btn-success w-100" type="button" @click="ValidarPIN()"
                                            id="btn_continuar">Continuar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalSeleccionarRadicado" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" aria-labelledby="modalSeleccionarRadicadoLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title" id="modalSeleccionarRadicadoLabel">Radicado</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h6 class="fs-14">Seleccione un radicado</h6>
                            <div class="search-box">
                                <input type="text" class="form-control search" placeholder="Buscar radicado..." id="txt_busqueda_radicado" @keyup="BuscarRadicados()">
                                <i class="ri-search-line search-icon"></i>
                            </div>

                            <div class="mt-3 pt-2" style="max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                                <div class="d-flex align-items-center pb-2 p-2 border-top hover-listado"
                                    v-for="radicado in radicados_solicitud_material" :key="radicado.id"
                                    @click="SeleccionarRadicado(radicado)">
                                    <div class="d-flex flex-grow-1" style="min-width: 0;">
                                        <div style="flex: 0 0 30%; display: flex; align-items: center;">
                                            <i class="mdi mdi-circle align-middle text-light me-2"></i>
                                            <span class="fs-14 text-info ms-2"
                                                style="font-family: Poppins, sans-serif; font-weight: 520; line-height:1.2;"
                                                v-text="radicado.consecutivo_radicado">
                                            </span>
                                        </div>
                                        <div
                                            style="flex: 0 0 70%; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <span class="fs-14 text-truncate text-uppercase text-muted"
                                                v-text="radicado.nombre_obra"></span>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <i class="ri ri-arrow-right-s-line fs-16"></i>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="vistaActiva == 'solicitud_material'">
                <div id="barraSuperiorSolicitud" class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <a style="cursor: pointer"
                                    v-show="(tipoUser != 'ensamble' && tipoUser != 'ensamblador') || btnMostrar == 'crear' || btnMostrar == 'ver'"
                                    @click="manejarClickVolver">
                                    <i class="ri ri-arrow-left-s-line fs-20"></i>
                                </a>

                                <h4 class="mb-2 mt-2 ms-2">@{{btnMostrar == 'crear' ? 'Solicitud Material' : 'Solicitudes Materiales'}}</h4>
                            </div>
                            <div class="page-title-right d-flex align-items-center" v-if="registroOperario.nombre">
                                <h4 class="mb-0" v-text="registroOperario.nombre">
                                    </h6>
                            </div>
                            <button type="submit" v-if="btnMostrar != 'crear' && (registroOperario.nombre || tipoUser != 'ensamble' || tipoUser != 'ensamblador')"
                                class="btn btn-sm btn-soft-primary ms-5" @click="CerrarSesion()"><i
                                    class="bx bx-power-off font-size-16 align-middle me-1"></i>Salir</button>
                            <button type="button" class="btn btn-success btn-sm ms-2" v-if="btnMostrar == 'crear'" @click="GuardarSolicitudMaterial()" :disabled="guardandoSolicitud">
                                <i class="fas fa-save me-1"></i>Guardar
                            </button>
                        </div>
                    </div>
                </div>
                <div id="listado-principal">
                    <div>
                        <div class="card mb-1">
                            <div class="card-body p-2">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="d-flex align-items-center">
                                            <button type="button" @click="CambiarEstadoMaterial('todos')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect me-2',
                                                    { activeBtn: estadoActivoMaterial == 'todos' }
                                                ]">
                                                Todos
                                                <span class="badge bg-light text-info ms-1 rounded-pill my-1"
                                                    v-text="solicitudes_materialesold?.length || 0"></span>
                                            </button>
                                            <button type="button" @click="CambiarEstadoMaterial('creado')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect me-2',
                                                    { activeBtn: estadoActivoMaterial == 'creado' }
                                                ]">
                                                Creado
                                                <span class="badge bg-light text-info ms-1 rounded-pill my-1"
                                                    v-text="solicitudes_materialesold?.filter(item => item.estado == 1).length || 0"></span>
                                            </button>
                                            <button type="button" @click="CambiarEstadoMaterial('en_proceso')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect me-2',
                                                    { activeBtn: estadoActivoMaterial == 'en_proceso' }
                                                ]">
                                                En Proceso
                                                <span class="badge bg-light text-info ms-1 rounded-pill my-1"
                                                    v-text="solicitudes_materialesold?.filter(item => item.estado == 2).length || 0"></span>
                                            </button>
                                            <button type="button" @click="CambiarEstadoMaterial('finalizado')"
                                                :class="['btn btn-sm rounded-pill btn-light waves-effect me-auto',
                                                    { activeBtn: estadoActivoMaterial == 'finalizado' }
                                                ]">
                                                Finalizado
                                                <span class="badge bg-light text-info ms-1 rounded-pill my-1"
                                                    v-text="solicitudes_materialesold?.filter(item => item.estado == 3).length || 0"></span>
                                            </button>

                                            <button type="button" class="btn  btn-primary shadow-none me-2" data-bs-toggle="tooltip" data-bs-placement="top" title="Filtrar" @click="MostrarFiltrosSolicitudesMaterial()">
                                                <i class="ri-filter-line align-bottom fs-14"></i>
                                            </button>
                                            <button type="button" class="btn  btn-soft-info shadow-none me-2 py-1 " @click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip" data-bs-placement="top" title="Buscar Plano">
                                                <i class="ri-file-search-line fs-18"></i>
                                            </button>
                                            <button type="button" class="btn btn-success"
                                                @click="NuevaSolicitud()">
                                                <i class="ri-add-line me-1 align-middle"></i>
                                                Nueva Solicitud
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-1 p-3" id="filtros_solicitudes_material" v-show="mostrarFiltrosSolicitudesMaterial">
                            <div class="row">
                                <div class="col-2">
                                    <label class="label-control">Cod solicitud</label>
                                    <input type="number" id="txt_cod_solicitud_filtro_solicitudes_material" class="form-control"
                                        placeholder="Código solicitud" @keyup.enter="ListarSolicitudesMateriales()">
                                </div>
                                <div class="col">
                                    <label class="label-control">Cod radicado</label>
                                    <input type="number" id="txt_cod_rad_filtro_solicitudes_material" class="form-control"
                                        placeholder="Código radicado" @keyup.enter="ListarSolicitudesMateriales()">
                                </div>
                                <div class="col">
                                    <label class="label-control">Referencia Material</label>
                                    <input type="text" id="txt_referencia_material_filtro_solicitudes_material" class="form-control"
                                        placeholder="Referencia Material" @keyup.enter="ListarSolicitudesMateriales()">
                                </div>
                                <div class="col">
                                    <label class="label-control">Descripción Material</label>
                                    <div class="d-flex">
                                        <input type="text" id="txt_descripcion_material_filtro_solicitudes_material" class="form-control" placeholder="Descripción Material" @keyup.enter="ListarSolicitudesMateriales()">
                                        <button type="button" class="btn btn-primary mx-3"
                                            @click="ListarSolicitudesMateriales()">
                                            <i class="ri-search-line fs-14 align-bottom"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body px-1 pt-0">
                                <div class="row border-bottom mx-1 px-0 ">
                                    <div class=" col-1 mt-2 pb-2 pt-2 d-flex align-items-center" style="left: 0">
                                        <h6 class="mb-0">Consecutivo</h6>
                                    </div>
                                    <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Fecha Creación</h6>
                                    </div>
                                    <div class="col-4 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Radicado</h6>
                                    </div>
                                    <div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Solicitante</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Estado</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0"></h6>
                                    </div>
                                </div>
                                <div class="row border-bottom card-radicado mx-1 px-0 d-flex align-items-center"
                                    v-for="(item, index) in solicitudes_materiales" @click="MostrarSolicitud(item.id)"
                                    style="cursor: pointer;">
                                    <div class="col-1 d-flex align-items-center py-2">
                                        <h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo"></h5>
                                    </div>
                                    <div class="col-2 d-flex align-items-center py-2">
                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                            v-text="convertirFechaMostrar(item.fecha)"></p>
                                    </div>
                                    <div class="col-4 d-flex align-items-center py-2">
                                        <div class="d-flex flex-grow-1 overflow-hidden">
                                            <div>
                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                    v-text="item.consecutivo_radicado"></h5>
                                                <p class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                    v-text="item.nombre_obra"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 d-flex align-items-center py-2">
                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                            v-text="item.nombre_solicitante"></p>
                                    </div>
                                    <div class="col-1 d-flex align-items-center py-2">
                                        <span class="badge bg-soft-info my-2  text-info"
                                            v-show="item.estado == 1">Creado</span>
                                        <span class="badge bg-soft-warning my-2 text-warning"
                                            v-show="item.estado == 2">En Proceso</span>
                                        <span class="badge bg-soft-success my-2 text-success"
                                            v-show="item.estado == 3">Finalizado</span>
                                    </div>
                                    <div class="col-1 d-flex align-items-center py-2">
                                        <span class="badge badge-pill bg-danger  my-2 "
                                            v-show="item.estado == 2 && item.tiene_pendiente_recibir">Novedad</span>
                                        <!-- <span class="my-2 badge badge-pill bg-warning "
                                            v-show="item.is_recibido == 1 && item.estado == 2 && item.tiene_pendiente_recibir">Pendiente</span> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="listado-ordenes" class="oculto">
                    <div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
                        <div class="card-body">
                            <div class="row">
                                <div class=" col-2 align-content-center">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Consecutivo No</h6>
                                        </div>
                                        <div class="col-12">
                                            <h5 class="fs-13 text-truncate mb-2 text-info"
                                                v-text="registro.consecutivo"></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-3">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Fecha Creación</h6>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                v-text="convertirFechaMostrar(registro.fecha)"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-2">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Radicado</h6>
                                        </div>
                                        <div class="col-12">
                                            <h5 class="fs-13 text-truncate mb-2 text-info"
                                                v-text="registro.consecutivo_radicado"></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class=" align-content-center col-3">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Obra</h6>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                v-text="registro.nombre_obra"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class=" align-content-center col-2">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Estado</h6>
                                        </div>
                                        <div class="col-12">
                                            <span class="badge bg-soft-info my-2  text-info"
                                                v-show="registro.estado == 1">Creado</span>
                                            <span class="badge bg-soft-warning my-2 text-warning"
                                                v-show="registro.estado == 2">En Proceso</span>
                                            <span class="badge bg-soft-success my-2 text-success"
                                                v-show="registro.estado == 3">Finalizado</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header border-bottom-dashed" style="position: sticky; top: 0; z-index: 10;">
                            <div class="d-flex align-items-center">
                                <h3 class="card-title mb-0 flex-grow-1">Ordenes Producción</h3>
                                <button class="btn btn-success ms-1" v-show="btnMostrar == 'crear' && totalOrdenesProduccionSelecionadas > 0" @click="AbrirFormularioOrdenesSeleccionadas()">
                                    <i class="ri-add-line align-middle me-1"></i>Solicitar Material <span class=" badge rounded-pill bg-danger">@{{totalOrdenesProduccionSelecionadas}}</span>
                                </button>
                                <button class="btn btn-success ms-1" v-show="totalMaterialSeleccionado > 0" @click="RecibirMaterialSeleccionado()">
                                    <i class="ri-checkbox-line align-middle me-1"></i>Recibir Material <span class=" badge rounded-pill bg-danger">@{{totalMaterialSeleccionado}}</span>
                                </button>
                            </div>
                        </div>
                        <div class="card-body px-1 py-0">
                            <div class="row">
                                <div class="col-12 my-2">
                                    <div class="search-box">
                                        <input type="text" class="form-control search" id="txt_busqueda"
                                            placeholder="Buscar...">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion accordion-icon-none custom-accordionwithicon mb-0">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item border-0">
                                        <h2 class="accordion-header" id="accordionWithicon">
                                            <button class="accordion-button py-2 text-muted collapsed" type="button">
                                                <div class="d-flex flex-wrap align-items-center w-100 gap-3">
                                                    <div class="col-1 d-flex align-items-center">
                                                        <div class="form-check ms-2">
                                                            <input type="checkbox" id="Checkbox" class="form-check-input fs-17" v-model="todas_ordenes_seleccionadas" @change="SeleccionarTodasOrdenes()">
                                                        </div>
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center justify-content-center">
                                                        <h6 class="mb-0">Codigo Orden</h6>
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center">
                                                        <h6 class="mb-0">Estructura</h6>
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center">
                                                        <h6 class="mb-0">Sistema</h6>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-center" :class="{'col-4' : btnMostrar == 'ver', 'col-3' : btnMostrar != 'ver'}">
                                                        <h6 class="mb-0">Responsable</h6>
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center" v-if="btnMostrar == 'crear'">
                                                        <h6 class="mb-0">Acciones</h6>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion custom-accordionwithicon mb-2">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item" style="border-right: 0px; border-left: 0px;" v-for="orden in ordenes_produccion_radicados">
                                        <h2 class="accordion-header" id="accordionWithicon">
                                            <button class="accordion-button py-2 text-muted" :class="{ collapsed: !orden.estadoAcordion }" type="button" @click="orden.estadoAcordion = !orden.estadoAcordion" :aria-expanded="orden.estadoAcordion">
                                                <div class="d-flex flex-wrap align-items-center w-100 gap-3">
                                                    <div class="col-1 d-flex align-items-center" @click.stop>
                                                        <div class="form-check ms-2" @click.stop>
                                                            <input type="checkbox" id="Checkbox" class="form-check-input fs-17" v-model="orden.seleccionado" @change="SeleccionarOrden(orden)">
                                                        </div>
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center justify-content-center">
                                                        <p class="text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="orden.orden_produccion"></p>
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center">
                                                        <p class="text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="completarConCeros(orden.numero_estructura)"></p>
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center">
                                                        <p class="text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="orden.sistema_produccion"></p>
                                                    </div>
                                                    <div class="d-flex align-items-center justify-content-center" :class="{'col-4' : btnMostrar == 'ver', 'col-3' : btnMostrar != 'ver'}">
                                                        <p class="text-truncate fs-12 mt-1 mb-0 text-uppercase px-0" v-text="orden.nombres_responsables ? orden.nombres_responsables : 'SIN DEFINIR'"></p>
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center" v-if="btnMostrar == 'crear'">
                                                        <a class="btn btn-soft-info btn-sm" @click.stop="AbrirFormularioSolicitudadMaterial(orden)" v-if="btnMostrar == 'crear'">
                                                            <i class="ri-add-line align-middle"></i> Solicitar Material
                                                        </a>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse " :class="{ show: orden.estadoAcordion, collapse: !orden.estadoAcordion }" :id="'collapse' + orden.id"
                                            aria-labelledby="headingOne" >
                                            <div class="accordion-body px-2">
                                                <div class="row border-bottom card-radicado mx-2">
                                                    <div class="pb-2 px-1" :class="{'col-2': btnMostrar == 'ver', 'col-3': btnMostrar != 'ver'}">
                                                        <h4 class="fs-13 my-1">Referencia</h4>
                                                    </div>
                                                    <div class="pb-2 px-1" :class="{'col-2': btnMostrar == 'ver', 'col-6': btnMostrar != 'ver'}">
                                                        <h4 class="fs-13 my-1">Material</h4>
                                                    </div>
                                                    <div class="pb-2 px-1 text-end" :class="{'col-1': btnMostrar == 'ver', 'col-2': btnMostrar != 'ver'}">
                                                        <h4 class="fs-13 my-1">@{{ btnMostrar == 'ver' ? 'Solicitado' : 'Solicitar' }}</h4>
                                                    </div>
                                                    <div class="col-1 pb-2 px-1 text-end" v-if="btnMostrar == 'ver'">
                                                        <h4 class="fs-13 my-1">Recibido</h4>
                                                    </div>
                                                    <div class="col-1 pb-2 px-1 text-end" v-if="btnMostrar == 'ver'">
                                                        <h4 class="fs-13 my-1">Pendiente</h4>
                                                    </div>
                                                    <div class="col-1 pb-2 px-1 text-end" v-if="btnMostrar == 'ver'">
                                                        <h4 class="fs-13 my-1">Disponible</h4>
                                                    </div>
                                                    <div class="col-2 pb-2 px-1 text-center" v-if="btnMostrar == 'ver'">
                                                        <h4 class="fs-13 my-1">Recibir</h4>
                                                    </div>
                                                    <div class="col-1 pb-2 px-1 text-center" v-if="btnMostrar == 'ver'">
                                                        <h4 class="fs-13 my-1">Estado</h4>
                                                    </div>
                                                    <div class="col-1 pb-2 px-1 text-center">
                                                        <h4 class="fs-13 my-1">Acciones</h4>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom card-radicado mx-2" v-for="material in orden.materiales">
                                                    <div class="d-flex align-items-center py-2" :class="{'col-2': btnMostrar == 'ver', 'col-3': btnMostrar != 'ver'}">
                                                        <div class="row w-100">
                                                            <div class="col-2">
                                                                <div class="form-check" v-show="material.estado != 3 && material.cantidad_mercada > 0">
                                                                    <input type="checkbox" id="Checkbox" class="form-check-input fs-17" v-model="material.seleccionado" @change="SeleccionarMaterial(material, orden)">
                                                                </div>
                                                            </div>
                                                            <div class="col-10 d-flex align-items-center">
                                                                <h5 class="fs-13 text-truncate m-0 text-info" v-text="material.referencia"></h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class=" d-flex align-items-center py-2" :class="{'col-2': btnMostrar == 'ver', 'col-6': btnMostrar != 'ver'}">
                                                        <p class="text-truncate fs-12 m-0 text-uppercase px-0" v-text="material.descripcion"></p>
                                                    </div>
                                                    <div class=" d-flex align-items-center justify-content-end py-2" :class="{'col-1': btnMostrar == 'ver', 'col-2 px-1': btnMostrar != 'ver'}">
                                                        <p class="text-truncate fs-12 m-0 text-uppercase px-0" v-show="btnMostrar == 'ver'" v-text="FormatearNumeroMostrar(material.cantidad_solicitada)"></p>
                                                        <div class="input-step-wrapper" v-if="btnMostrar != 'ver'">
                                                            <div class="input-step d-flex justify-content-center align-items-center w-100"
                                                                style="margin: 0 auto;">
                                                                <button type="button" class="minus" style="font-size: 18px;" @click="CambiarCantidadSolicitar(material, orden, 'restar')"
                                                                    >–</button>
                                                                <input type="text"
                                                                    class="product-quantity mx-1 w-100 formato-miles"
                                                                    style="text-align: center; font-size: 14px;"
                                                                    :id="'txt_cantidad_solicitada_' + material.id + '_' + orden.id"
                                                                    @input="ValidarCantidadSolicitar(material, orden)"
                                                                    >
                                                                <button type="button" class="plus" style="font-size: 18px;" @click="CambiarCantidadSolicitar(material, orden, 'sumar')"
                                                                    >+</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center justify-content-end py-2" v-if="btnMostrar == 'ver'">
                                                        <p class="text-truncate fs-12 m-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(material.cantidad_recibida)"></p>
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center justify-content-end py-2" v-if="btnMostrar == 'ver'">
                                                        <p class="text-truncate fs-12 m-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(material.cantidad_solicitada - material.cantidad_recibida || 0)"></p>
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center justify-content-end py-2" v-if="btnMostrar == 'ver'">
                                                        <p class="text-truncate fs-12 m-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(material.cantidad_mercada)"></p>
                                                    </div>
                                                    <div class="col-2 d-flex align-items-center justify-content-center py-2" v-if="btnMostrar == 'ver'">
                                                        <div class="input-step-wrapper" v-if="material.cantidad_mercada > 0 && material.estado != 3">
                                                            <div class="input-step d-flex justify-content-center align-items-center w-100"
                                                                style="margin: 0 auto;">
                                                                <button type="button" class="minus" style="font-size: 18px;" @click="CambiarCantidadRecibir(material, orden, 'restar')"
                                                                    >–</button>
                                                                <input type="text"
                                                                    class="product-quantity mx-1 w-100 formato-miles"
                                                                    style="text-align: center; font-size: 14px;"
                                                                    :id="'txt_cantidad_recibir_' + material.idSolicitudLine"
                                                                    @input="ValidarCantidadRecibir(material, orden)"
                                                                    >
                                                                <button type="button" class="plus" style="font-size: 18px;" @click="CambiarCantidadRecibir(material, orden, 'sumar')"
                                                                    >+</button>
                                                            </div>
                                                        </div>
                                                        <p v-else class="text-truncate fs-12 m-0 text-uppercase px-0" v-text="FormatearNumeroMostrar(material.cantidad_recibir)"></p>
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center justify-content-center py-2" v-if="btnMostrar == 'ver'">
                                                        <span class="badge bg-soft-info my-2  text-info"
                                                            v-show="material.estado == 1">Creado</span>
                                                        <span class="badge bg-soft-warning my-2 text-warning"
                                                            v-show="material.estado == 2">En Proceso</span>
                                                        <span class="badge bg-soft-success my-2 text-success"
                                                            v-show="material.estado == 3">Finalizado</span>
                                                    </div>
                                                    <div class="col-1 d-flex align-items-center justify-content-center py-2">
                                                        <button class="btn btn-soft-danger btn-sm" @click="EliminarMaterial(material,orden)" v-show="btnMostrar != 'ver'">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                        <button class="btn btn-soft-success btn-sm"  v-show="btnMostrar == 'ver' && material.cantidad_mercada > 0 && material.estado != 3" @click="RecibirMaterial(material,orden)">
                                                            <i class="ri-check-line me-1 align-middle"></i> Recibir
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="align-items-center justify-content-between row text-center text-sm-start">
                                <div class="col-sm d-flex">
                                    <div class="text-muted">
                                        Mostrando <span class="fw-semibold"
                                            v-text="ordenes_produccion_radicados?.length || 0"></span> Resultados
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--<div v-if="isMobile">
                    <div class="row oculto" id="barraSuperiorSolicitud" style="position: sticky; top: 0; z-index: 11;">
                        <div class="col-12 px-1">
                            <div class="card mb-1">
                                <div class="card-header p-1">
                                    <a v-if="tipoUser != 'ensamble' || tipoUser != 'ensamblador' || btnMostrarOrdenes == 'ver' || btnMostrarSolicitud == 'ver'"
                                        @click="manejarClickVolver"
                                        style="cursor: pointer; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);"
                                        class="d-flex align-items-center text-muted fs-14">
                                        <i class="ri ri-arrow-left-s-line fs-20"></i>
                                        <span class="ms-1">Volver</span>
                                    </a>
                                    <h5 class="text-center my-2">Solicitud Materiales</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="listado-principal" class="oculto">
                        <div class="row">
                            <div class="col-12 px-1">
                                <div class="card">
                                    <div class="card-body px-1 pt-0">
                                        <div id="tabla-ordenes-produccion" style="white-space: nowrap;">
                                            <div class="row border-bottom mx-0 px-0"
                                                style="position: sticky; top: 0; z-index: 10;">
                                                <div class="col-6 mt-2 pt-2 px-2">
                                                    <h6>Radicado</h6>
                                                </div>
                                                <div class="col-4 mt-2 pt-2 text-center">
                                                    <h6>Código Orden</h6>
                                                </div>
                                                <div class="col-2 mt-2 pt-2 text-center">
                                                    <h6>Estado</h6>
                                                </div>
                                            </div>
                                            <div style="max-height: 78vh; overflow-y: auto;">
                                                <div class="row border-bottom card-radicado mx-0 px-0"
                                                    v-for="(item, index) in solicitudes_materiales"
                                                    @click="MostrarSolicitud(item.id)" style="cursor: pointer;">
                                                    <div class="col-6 py-2 px-2">
                                                        <div class="d-flex flex-grow-1 overflow-hidden">
                                                            <div>
                                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                                    style="cursor: pointer"
                                                                    v-text="item.consecutivo_radicado">-- consecutivo
                                                                    radicado --</h5>
                                                                <p id="obra"
                                                                    class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                                    v-text="item.nombre_obra">-- nombre obra --</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-4 align-items-center text-center py-2  px-0">
                                                        <p class="fs-12 text-muted text-truncate my-2 text-uppercase"
                                                            v-text="item.orden_produccion"></p>
                                                    </div>
                                                    <div class="col-2 align-items-center text-center py-2  px-0">
                                                        <span class="badge bg-soft-info my-2  text-info"
                                                            v-show="item.estado == 1">Creado</span>
                                                        <span class="badge bg-soft-warning my-2 text-warning"
                                                            v-show="item.estado == 2">En Proceso</span>
                                                        <span class="badge bg-soft-success my-2 text-success"
                                                            v-show="item.estado == 3">Finalizado</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row oculto" id="listado-ordenes">
                        <div class="col-12 px-1">
                            <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box accordion-info"
                                id="accordionBordered">
                                <div class="accordion-item shadow mt-2 mx-0">
                                    <h2 class="accordion-header" id="accordionborderedExample2"
                                        style="position: sticky; top: 0; z-index: 9;">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            aria-expanded="true" aria-controls="accor_borderedExamplecollapse2">
                                            <div>
                                                Radicado: @{{ registro.consecutivo_radicado }} <br>
                                                @{{ registro.nombre_obra }}
                                            </div>
                                        </button>
                                    </h2>
                                    <div class="py-2 border-bottom">
                                        <div class="search-box mx-3">
                                            <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                                placeholder="Buscar..." @keyup="Buscar()">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <div class="accordion-collapse collapse show "
                                        aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered"
                                        style="max-height: 78vh; overflow-y: auto;">
                                        <div class="accordion-body">
                                            <div v-for="(item, index) in ordenes_produccion_radicados"
                                                :key="index">
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="text-muted">Código Orden: <span
                                                                    class="text-dark">@{{ item.orden_produccion }}</span></h6>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Estructura: <span
                                                                    class="text-dark">@{{ completarConCeros(item.numero_estructura) }}</span></h6>
                                                        </div>
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Sistema: <span
                                                                    class="text-dark">@{{ item.sistema_produccion }}</span></h6>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Cantidad: <span
                                                                    class="text-dark">@{{ item.cantidad_estructuras }}</span></h6>
                                                        </div>
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Solicitudes: <span
                                                                    class="text-dark">@{{ item.cantidad_solicitudes }}</span></h6>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <h6 class="text-muted">Responsables:</h6>
                                                            <span class="text-dark h6">@{{ item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-left: 0px;">
                                                    <div class="col-12 px-0">
                                                        <button
                                                            class="btn btn-soft-info btn-sm mt-0 d-flex align-items-center justify-content-center fs-15 w-100"
                                                            v-if="materialesold.some(m => m.cantidad > 0)"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Solicitar Material"
                                                            @click="AbrirFormularioSolicitudadMaterial(item)">
                                                            <i class="ri-add-line "></i>&nbsp;Solicitar Material
                                                        </button>
                                                        {{-- <button class="btn btn-soft-info btn-sm mt-0 d-flex align-items-center justify-content-center fs-15 w-100 " data-bs-toggle="tooltip" data-bs-placement="top" title="Solicitar Material" @click="AbrirFormularioSolicitudadMaterial(item)">
														<i class="ri-add-line "></i>&nbsp;Solicitar Material
													</button> --}}
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row oculto" id="detalle-solicitud">
                        <div class="col-12 px-1">
                            <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box accordion-info "
                                id="accordionBordered">
                                <div class="accordion-item shadow mt-2 mx-0">
                                    <h2 class="accordion-header" id="accordionborderedExample2"
                                        style="position: sticky; top: 0; z-index: 9;">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            aria-expanded="true" aria-controls="accor_borderedExamplecollapse2">
                                            <div>
                                                Radicado: @{{ registroSolicitudMaterial.consecutivo_radicado }} <br>
                                                @{{ registroSolicitudMaterial.nombre_obra }}
                                            </div>
                                        </button>
                                    </h2>
                                    {{-- <div class="py-2 border-bottom">
									<div class="search-box mx-3">
										<input type="text" class="form-control search" id="txt_busqueda_datatable" placeholder="Buscar" @keyup="Buscar()">
										<i class="ri-search-line search-icon"></i>
									</div>
								</div> --}}
                                    <div class="accordion-collapse collapse show "
                                        aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered"
                                        style="max-height: 78vh; overflow-y: auto;">
                                        <div class="accordion-body">
                                            <div v-for="(item, index) in solicitudes_materiales_lines"
                                                :key="index">
                                                <div class="mb-3">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Ref: <span
                                                                    class="text-dark">@{{ item.referencia }}</span></h6>
                                                        </div>
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Cant: <span
                                                                    class="text-dark">@{{ item.cantidad }}</span></h6>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-12 mb-2">
                                                            <h6 class="text-muted mb-1">Material:</h6>
                                                            <span class="text-dark h6">@{{ item.descripcion }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>-->
            </div>
            <div id="vista-principal-pc" v-if="!isMobile && vistaActiva == 'control_ensamble'">
                <div id="barraSuperior" class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center">
                            <a style="cursor: pointer" @click="Volver('pc')" v-show="btnMostrar == 'Ver'"><i
                                    class="ri ri-arrow-left-s-line fs-20"></i></a>
                            <h4 class="mb-2 mt-2" style="margin-left: 15px;">
                                Control Ensamble
                            </h4>
                        </div>
                    </div>
                </div>
                <div id="listado-control-ensamble">
                    <div class="card mb-1">
                        <div class="row">
                            <div class="col-10">
                                <div class="d-flex justify-content-between align-items-center">
                                    <ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
                                        <li role="presentation" class="nav-item">
                                            <a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('todos')"
                                                :class="{ 'active': estadoActivo == 'todos' }">
                                                <i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_ensambleold.length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="creado" data-bs-toggle="tab" href="#home1creado" role="tab"
                                                aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                                @click="CambiarNav('creado')"
                                                :class="{ 'active': estadoActivo == 'creado' }">
                                                <i class="ri-add-circle-line me-1 align-bottom"></i>&nbsp;Creado &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_ensambleold.filter(item => item.estado == 1).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="en-curso" data-bs-toggle="tab" href="#home2en-proceso"
                                                role="tab" aria-selected="false" tabindex="-1"
                                                class="nav-link All py-3" @click="CambiarNav('en_proceso')"
                                                :class="{ 'active': estadoActivo == 'en_proceso' }">
                                                <i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_ensambleold.filter(item => item.estado == 2).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="finalizado" data-bs-toggle="tab" href="#home3finalizado"
                                                role="tab" aria-selected="false" tabindex="-1"
                                                class="nav-link All py-3" @click="CambiarNav('finalizado')"
                                                :class="{ 'active': estadoActivo == 'finalizado' }">
                                                <i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Finalizado
                                                &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_ensambleold.filter(item => item.estado == 3).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="devolucion" data-bs-toggle="tab" href="#home3devolucion"
                                                role="tab" aria-selected="false" tabindex="-1"
                                                class="nav-link All py-3" @click="CambiarNav('devolucion')"
                                                :class="{ 'active': estadoActivo == 'devolucion' }">
                                                <i class="ri-repeat-fill me-1 align-bottom"></i>&nbsp;Devolución &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="control_ensambleold.filter(item => item.estado == 4).length"></span>
                                            </a>
                                        </li>
                                        <li role="presentation" class="nav-item">
                                            <a id="novedades-pendientes" data-bs-toggle="tab" href="#homenovedades"
                                                role="tab" aria-selected="false" tabindex="-1"
                                                class="nav-link All py-3" @click="CambiarNav('novedades_pendientes')"
                                                :class="{ 'active': estadoActivo == 'novedades_pendientes' }">
                                                <i class="ri-chat-3-line me-1 align-bottom"></i>&nbsp;Novedades &nbsp;
                                                <span
                                                    class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                    v-text="radicadosConNovedadesPendientes"></span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-2 d-flex align-items-center justify-content-end pe-4">
                                <button type="button"
                                    class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-info-subtle shadow-sm me-1"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Mostrar Solicitudes"
                                    @click="MostrarSolicitudMaterial()"><i
                                        class="ri-file-list-3-line fs-17"></i><span class="fw-medium">Solicitudes</span></button>
                                <button type="button"
                                    class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-success-subtle shadow-sm me-1"
                                    @click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip"
                                    data-bs-placement="top" title="Buscar Plano"><i
                                        class="ri-file-search-line fs-17"></i><span class="fw-medium">Planos</span></button>
                                <button type="button"
                                    class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Mostrar Filtros"
                                    @click="MostrarFiltros()"><i
                                        class="ri-filter-3-line fs-17"></i><span class="fw-medium">Filtros</span></button>
                            </div>
                        </div>
                    </div>
                    <div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
                        <div class="row">
                            <div class="col">
                                <label class="label-control">Consecutivo</label>
                                <input type="number" id="txt_consecutivo_filtro" class="form-control" placeholder="Código consecutivo" @keyup.enter="FiltrarOrdenesEnsamble()">
                            </div>
                            <div class="col">
                                <label class="label-control">Cod radicado</label>
                                <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                    placeholder="Código radicado" @keyup.enter="FiltrarOrdenesEnsamble()">
                            </div>
                            <div class="col">
                                <label class="label-control">Obra</label>
                                <div class="d-flex">
                                    <select id="sel_obra" class="form-control select2Filtro"
                                        @keyup.enter="FiltrarOrdenesEnsamble()">
                                        <option value="todos">Todos</option>
                                        <option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
                                    </select>
                                    <button type="button" class="btn btn-primary mx-3"
                                        @click="FiltrarOrdenesEnsamble()">
                                        <i class=" ri-search-line me-1 align-bottom"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body px-1 pt-0">
                            <div id="tabla-control-ensamble">
                                <div class="row border-bottom mx-1 px-0 ">
                                    <div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
                                        <div class="row">
                                            <div class="col-2 d-flex align-items-center justify-content-center px-0">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox">
                                                </div>
                                            </div>
                                            <div class="col-10 d-flex align-items-center">
                                                <h6 class="mb-0">Consecutivo</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Fecha Creación</h6>
                                    </div>
                                    <div class="col-5 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Radicado</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                        <h6 class="mb-0">Estado</h6>
                                    </div>
                                    <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                        <h6 class="mb-0 ">Adjuntos</h6>
                                    </div>
                                </div>
                                <div class="row border-bottom card-radicado mx-1 px-0"
                                    v-for="(item, index) in control_ensamble" style="cursor: pointer;">
                                    <div class="col-2 sticky-column py-2" @click="MostrarControlEnsamble(item.id,'pc')">
                                        <div class="row">
                                            <div class="col-2 px-0 d-flex align-items-center justify-content-center">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox">
                                                </div>
                                            </div>
                                            <div class="col-10 align-items-center" style="cursor: pointer;">
                                                <h5 class="fs-13 text-truncate my-2 text-info" v-text="item.consecutivo">
                                                </h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 align-items-center py-2"
                                        @click="MostrarControlEnsamble(item.id,'pc')">
                                        <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                            v-text="convertirFechaMostrar(item.fecha)" style="cursor:pointer;"></p>
                                    </div>
                                    <div class="col-5 align-items-center py-2" style="cursor:pointer;"
                                        @click="MostrarControlEnsamble(item.id,'pc')">
                                        <div class="d-flex flex-grow-1 overflow-hidden">
                                            <div>
                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                    style="cursor: pointer" v-text="item.consecutivo_radicado">--
                                                    consecutivo radicado --</h5>
                                                <p id="obra"
                                                    class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                    v-text="item.nombre_obra">-- nombre obra --</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2"
                                        @click="MostrarControlEnsamble(item.id,'pc')">
                                        <span class="badge bg-soft-info my-2  text-info"
                                            v-show="item.estado == 1">Creado</span>
                                        <span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En
                                            Proceso</span>
                                        <span class="badge bg-soft-success my-2 text-success"
                                            v-show="item.estado == 3">Finalizado</span>
                                        <span class="badge bg-soft-danger my-2 text-danger"
                                            v-show="item.estado == 4">Devolución</span>
                                    </div>
                                    <div class="col-1 py-2 text-center" style="vertical-align: middle;">
                                        {{-- <button type="button" class="btn btn-sm btn-light waves-effect waves-light" >
										<i class=""></i>
										<span class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-info">5</span>
									</button> --}}
                                        <button @click="AbrirOffCanvasAdjuntos(item, false)" type="button"
                                            class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Ver Adjuntos">
                                            <i class="ri-archive-line fs-18"></i>
                                            <span
                                                class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger"
                                                v-text="item.adjuntos?.length || 0"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="listado-control-ensamble-lines"style="display:none;">
                    <div class="card mb-1" style="position: sticky; top: 0; z-index: 11;">
                        <div class="card-body">
                            <div class="row">
                                <div class=" col-2 align-content-center">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Consecutivo No</h6>
                                        </div>
                                        <div class="col-12">
                                            <h5 class="fs-13 text-truncate mb-2 text-info" v-text="registro.consecutivo">
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-3">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Fecha Creación</h6>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                v-text="convertirFechaMostrar(registro.fecha)"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="align-content-center col-3">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Radicado</h6>
                                        </div>
                                        <div class="col-12">
                                            <h5 class="fs-13 text-truncate mb-2 text-info"
                                                v-text="registro.consecutivo_radicado"></h5>
                                        </div>
                                    </div>
                                </div>
                                <div class=" align-content-center col-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <h6 class="mb-0">Obra</h6>
                                        </div>
                                        <div class="col-12">
                                            <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                v-text="registro.nombre_obra"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header border-bottom-dashed" style="position: sticky; top: 0; z-index: 10;">
                            <div class="d-flex align-items-center">
                                <h3 class="card-title mb-0 flex-grow-1">Ordenes Producción</h3>
                            </div>
                        </div>
                        <div class="card-body px-1 py-0">
                            <div class="row">
                                <div class="col-12 my-2">
                                    <div class="search-box">
                                        <input type="text" class="form-control search" id="txt_busqueda_datatable"
                                            placeholder="Buscar..." @keyup="Buscar()">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="row border-bottom mx-1 px-0 " style="position: sticky; top: 0; z-index: 9;">
                                <div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
                                    <div class="row">
                                        <div class="col-8 d-flex align-items-center">
                                            <h6 class="mb-0">Código Orden</h6>
                                        </div>
                                        <div class="col-4 d-flex align-items-center justify-content-center px-1">
                                            <h6 class="mb-0">Est.</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="row">
                                        <div
                                            class="col-6 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Sistema</h6>
                                        </div>
                                        <div
                                            class="col-4 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Fecha</h6>
                                        </div>
                                        <div
                                            class="col-2 mt-2 pb-2 pt-2 d-flex align-items-center justify-content-center">
                                            <h6 class="mb-0">Cant.</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Liquidación</h6>
                                </div>
                                <div class="col-3 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Responsable/s</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Estado</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Acciones</h6>
                                </div>
                            </div>
                            <div class="max-height-class">
                                <div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0"
                                    v-for="(item, index) in ordenes_produccion_radicados">
                                    <div class="col-2 py-2">
                                        <div class="row">
                                            <div class="col-8 ">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.orden_produccion"></p>
                                            </div>
                                            <div class="col-4 d-flex align-items-center justify-content-center px-1">
                                                <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                    v-text="completarConCeros(item.numero_estructura)"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <div class="row">
                                            <div class="col-6 py-2 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.sistema_produccion"></p>
                                            </div>
                                            <div class="col-4 py-2 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="convertirFechaMostrar(item.created_at)"></p>
                                            </div>
                                            <div class="col-2 py-2 text-center">
                                                <p class="text-muted text-truncate fs-12 mt-1 mb-0 text-uppercase px-0"
                                                    v-text="item.cantidad_estructuras"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 py-2 px-1 text-center">
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0"
                                            v-text="'$'+FormatearNumeroMostrar(item.valor_liquidacion_ensamble)"></p>
                                    </div>
                                    <div class="col-3 py-2">
                                        <p class="text-muted text-truncate fs-12 py-1 my-1 mb-0 text-uppercase px-0 text-center"
                                            v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'">
                                        </p>
                                    </div>
                                    <div class="col-1 text-center py-2">
                                        <span class="badge bg-soft-warning text-warning"
                                            v-show="(!item.estado_ensamble || item.estado_ensamble == 0 || item.estado_ensamble == 1) && item.habilitadoEnsamble && item.actividad != 0">Pendiente</span>
                                        <span class="badge bg-soft-success text-success"
                                            v-show="item.estado_ensamble == 2 && item.habilitadoEnsamble && item.actividad != 0">Finalizado</span>
                                        <span class="badge bg-soft-dark text-dark"
                                            v-show="item.actividad != 0 && item.proceso_pendiente && item.proceso_pendiente != 'ensamble' && item.estado_ensamble != 2">Pendiente @{{ item.proceso_pendiente_nombre }}</span>
                                        <span class="badge bg-soft-danger text-danger"
                                            v-show="item.actividad == 0">Anulado</span>
                                        <span class="badge bg-soft-danger text-danger"
                                            v-show="item.estado_ensamble == 3">Devolución</span>
                                    </div>
                                    <div class="col-2 py-2 text-center">

                                        <button class="btn btn-soft-info btn-sm "
                                            @click="AbrirOffCanvasControlEnsamble(item,'responsables')"
                                            v-show="item.estado_ensamble != 2  && (tipoUser == 'supervisor_ensamble' || tipoUser == 'admin') && item.actividad != 0 && item.habilitadoEnsamble && item.estado_ensamble != 3"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Responsable">

                                            <i class="ri-group-line fs-15"></i>
                                        </button>
                                        <button class="btn btn-soft-success btn-sm mt-0"
                                            @click="AbrirOffCanvasControlEnsamble(item,'finalizar')"
                                            v-show="item.estado_ensamble == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_ensamble' || tipoUser == 'admin')  && item.actividad != 0 && item.habilitadoEnsamble && item.estado_ensamble != 3 "
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Finalizar">
                                            <i class="ri-check-fill fs-15"></i>
                                        </button>
                                        <button class="btn btn-soft-secondary btn-sm mt-0"
                                            @click="AbrirOffCanvasControlEnsamble(item,'devolucion')"
                                            v-show="item.estado_ensamble == 3" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Gestionar">
                                            <i class="ri-check-fill fs-15"></i>
                                        </button>
                                        <button class="btn btn-soft-dark btn-sm mt-0"
                                            @click="AbrirOffCanvasControlEnsamble(item,'ver')"
                                            v-show="item.estado_ensamble == 2 && item.actividad != 0 && item.habilitadoEnsamble && item.estado_ensamble != 3"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Ver">
                                            <i class="ri-eye-line fs-15"></i>
                                        </button>
                                        <button type="button" :class="['btn btn-sm mt-0 position-relative', CantidadNovedadesPendientesEnsamble(item) > 0 ? 'btn-info' : 'btn-soft-info']"
                                            @click="AbrirOffcanvasNovedadesEnsamble(item)"
                                            data-bs-toggle="tooltip" data-bs-placement="top" title="Novedades">
                                            <i class="ri-chat-3-line fs-15"></i>
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                                v-show="CantidadNovedadesPendientesEnsamble(item) > 0"
                                                v-text="CantidadNovedadesPendientesEnsamble(item)">
                                            </span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="align-items-center justify-content-between row text-center text-sm-start">
                                <div class="col-sm d-flex">
                                    <div class="text-muted">
                                        Mostrando <span class="fw-semibold"
                                            v-text="ordenes_produccion_radicados?.length || 0"></span> Resultados
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="vista-principal-movil" v-if="isMobile && vistaActiva == 'control_ensamble'">
                <div id="listado-control-ensamble-movil">
                    <div class="row" style="position: sticky; top: 0; z-index: 11;">
                        <div class="col-12 px-1">
                            <div class="card mb-1" id="card-movil">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-12 px-1">
                                            <div class="d-flex flex-wrap align-items-center">
                                                <!-- <button type="button" @click="CambiarNav('todos')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect py-2 me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'todos' }
                                                    ]">
                                                    Todos
                                                </button> -->
                                                <button type="button" @click="CambiarNav('creado')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'creado' }
                                                    ]">
                                                    Creado
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="control_ensambleold.filter((item) => item.estado == 1).length"></span>
                                                </button>

                                                <button type="button" @click="CambiarNav('en_proceso')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'en_proceso' }
                                                    ]">
                                                    En Proceso
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="control_ensambleold.filter((item) => item.estado == 2).length"></span>
                                                </button>

                                                <button type="button" @click="CambiarNav('finalizado')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect py-2 me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'finalizado' }
                                                    ]">
                                                    Finalizado
                                                </button>
                                                <button type="button" @click="CambiarNav('devolucion')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'devolucion' }
                                                    ]">
                                                    Devolución
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="control_ensambleold.filter((item) => item.estado == 4).length"></span>
                                                </button>
                                                <button type="button" @click="CambiarNav('novedades_pendientes')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect me-1 mb-2',
                                                        { activeBtnFinalizado: estadoActivo == 'novedades_pendientes' }
                                                    ]">
                                                    Novedades
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="radicadosConNovedadesPendientes"></span>
                                                </button>

                                                <div class="ms-auto text-nowrap mb-2">
                                                    <button type="button"
                                                        class="btn btn-soft-info btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-info-subtle shadow-sm me-1"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Ver Solicitudes" @click="MostrarSolicitudMaterial()"><i
                                                            class="ri-file-list-3-line fs-17"></i><span
                                                            class="fw-medium">Solicitudes</span></button>
                                                    <button type="button"
                                                        class="btn btn-soft-success btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-success-subtle shadow-sm me-1"
                                                        @click="AbrirOffCanvasAdjuntos(null , true)" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Buscar Plano"><i
                                                            class="ri-file-search-line fs-17"></i><span
                                                            class="fw-medium">Planos</span></button>
                                                    <button type="button"
                                                        class="btn btn-soft-primary btn-sm d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill border border-primary-subtle shadow-sm"
                                                        @click="MostrarFiltros()" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" title="Mostrar Filtros">
                                                        <i class="ri-filter-3-line fs-17"></i><span
                                                            class="fw-medium">Filtros</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
                                <div class="row">
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="label-control">Consecutivo</label>
                                        <input type="number" id="txt_consecutivo_filtro" class="form-control" placeholder="Código consecutivo" @keyup.enter="FiltrarOrdenesEnsamble()">
                                    </div>
                                    <div class="col-12 col-md-6 mb-3">
                                        <label class="label-control">Cod radicado</label>
                                        <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                            placeholder="Código radicado" @keyup.enter="FiltrarOrdenesEnsamble()">
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="row">
                                            <div class="col-9 pe-0">
                                                <label class="label-control">Obra</label>
                                                <select id="sel_obra" class="form-control select2Filtro"
                                                    @keyup.enter="FiltrarOrdenesEnsamble()">
                                                    <option value="todos">Todos</option>
                                                    <option :value="item.id_obra" v-for="item in obras" v-text="item.nombre_obra"></option>
                                                </select>
                                            </div>
                                            <div class="col-3 pe-0 mt-auto">
                                                <button type="button" class="btn btn-primary "
                                                    @click="FiltrarOrdenesEnsamble()">
                                                    <i class="ri-search-line fs-14 align-bottom"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 px-1">
                            <div class="card" id="card-agrupado-movil">
                                <div class="card-body px-1 pt-0">
                                    <div id="tabla-ordenes-produccion" style="white-space: nowrap;">
                                        <div class="row border-bottom mx-0 px-0"
                                            style="position: sticky; top: 0; z-index: 10;">
                                            <div class="col-4 mt-2 pt-2 px-2">
                                                <h6>Radicado</h6>
                                            </div>
                                            <div class="col-3 mt-2 pt-2 text-center">
                                                <h6>Fecha</h6>
                                            </div>
                                            <div class="col-3 mt-2 pb-2 pt-2 text-center">
                                                <h6>Estado</h6>
                                            </div>
                                            <div class="col-2 mt-2 pb-2 pt-2 text-center px-1">
                                                <h6>Adjuntos</h6>
                                            </div>
                                        </div>
                                        <div style="max-height: 78vh; overflow-y: auto;">
                                            <div class="row border-bottom card-radicado mx-0 px-0"
                                                v-for="item in control_ensamble" style="cursor: pointer;">
                                                <div class="col-4 py-2 px-2"
                                                    @click="MostrarControlEnsamble(item.id,'movil')">
                                                    <div class="d-flex flex-grow-1 overflow-hidden">
                                                        <div>
                                                            <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                                style="cursor: pointer"
                                                                v-text="item.consecutivo_radicado">-- consecutivo radicado
                                                                --</h5>
                                                            <p id="obra"
                                                                class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                                v-text="item.nombre_obra">-- nombre obra --</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-3 align-items-center text-center py-2  px-0"
                                                    @click="MostrarControlEnsamble(item.id,'movil')">
                                                    <p class="fs-12 text-muted text-truncate my-2 text-uppercase"
                                                        v-text="convertirFechaMostrar(item.fecha)"></p>
                                                </div>
                                                <div class="col-3 align-items-center text-center py-2  px-0"
                                                    @click="MostrarControlEnsamble(item.id,'movil')">
                                                    <span class="badge bg-soft-info my-2 text-info"
                                                        v-show="item.estado == 1">Creado</span>
                                                    <span class="badge bg-soft-warning my-2 text-warning"
                                                        v-show="item.estado == 2">En Proceso</span>
                                                    <span class="badge bg-soft-success my-2 text-success"
                                                        v-show="item.estado == 3">Finalizado</span>
                                                    <span class="badge bg-soft-danger my-2 text-danger"
                                                        v-show="item.estado == 4">Devolución</span>
                                                </div>
                                                <div class="col-2 align-items-center text-center py-2  px-0">
                                                    <button @click="AbrirOffCanvasAdjuntos(item, false)" type="button"
                                                        class="btn btn-icon btn-topbar btn-ghost-secondary rounded-circle shadow-none"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Ver Adjuntos">
                                                        <i class="ri-archive-line fs-18"></i>
                                                        <span
                                                            class="position-absolute topbar-badge cartitem-badge fs-10 translate-middle badge rounded-pill bg-danger"
                                                            v-text="item.adjuntos?.length || 0"></span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="listado-control-ensamble-lines-movil" style="display:none;">
                    <div class="row" style="position: sticky; top: 0; z-index: 11;">
                        <div class="col-12 px-1">
                            <div class="card mb-1">
                                <div class="card-header p-1">
                                    <a style="cursor: pointer; position: absolute; left: 10px; top: 50%; transform: translateY(-50%);"
                                        class="d-flex align-items-center text-muted fs-14" @click="Volver('movil')">
                                        <i class="ri ri-arrow-left-s-line fs-20"></i>
                                        <span class="ms-1">Volver</span>
                                    </a>
                                    <h5 class="text-center my-2">Control Ensamble</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 px-1">
                            <div class="accordion lefticon-accordion custom-icon custom-accordionwithicon accordion-border-box "
                                :class="getClasRadicado()" id="accordionBordered">
                                <div class="accordion-item shadow mt-2 mx-0">
                                    <h2 class="accordion-header" id="accordionborderedExample2"
                                        style="position: sticky; top: 0; z-index: 9;">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            aria-expanded="true" aria-controls="accor_borderedExamplecollapse2">
                                            <div>
                                                Radicado: @{{ registro.consecutivo_radicado }} <br>
                                                @{{ registro.nombre_obra }}
                                            </div>
                                        </button>
                                    </h2>
                                    <div class="py-2 border-bottom">
                                        <div class="search-box mx-3">
                                            <input type="text" class="form-control search"
                                                id="txt_busqueda_datatable" placeholder="Buscar..." @keyup="Buscar()">
                                            <i class="ri-search-line search-icon"></i>
                                        </div>
                                    </div>
                                    <div class="accordion-collapse collapse show "
                                        aria-labelledby="accordionborderedExample2" data-bs-parent="#accordionBordered"
                                        style="max-height: 78vh; overflow-y: auto;">
                                        <div class="accordion-body">
                                            <div v-for="(item, index) in ordenes_produccion_radicados"
                                                :key="index">
                                                <div class="mb-3">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="text-muted">Código Orden: <span
                                                                    class="text-dark">@{{ item.orden_produccion }}</span></h6>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Estructura: <span
                                                                    class="text-dark">@{{ completarConCeros(item.numero_estructura) }}</span></h6>
                                                        </div>
                                                        <div class="col-6">
                                                            <h6 class="text-muted">Cantidad: <span
                                                                    class="text-dark">@{{ item.cantidad_estructuras }}</span></h6>
                                                        </div>
                                                    </div>
                                                    <span v-show="item.habilitadoEnsamble && item.actividad != 0">
                                                        <div class="row">
                                                            <div class="col-6">
                                                                <h6 class="text-muted">Liquidación: <span
                                                                        class="text-dark"
                                                                        v-text="'$'+FormatearNumeroMostrar(item.valor_liquidacion_ensamble)"></span>
                                                                </h6>
                                                            </div>
                                                            <div class="col-6">
                                                                <h6 class="text-muted">Sistema: <span
                                                                        class="text-dark">@{{ item.sistema_produccion }}</span>
                                                                </h6>
                                                            </div>
                                                        </div>
                                                        <h6 class="text-muted">Responsable/s:</h6>
                                                        <div class="mt-1 mb-2">
                                                            <h6 class="text-muted"><span class="text-dark"
                                                                    v-text="item.nombres_responsables ? item.nombres_responsables : 'SIN DEFINIR'"></span>
                                                            </h6>
                                                        </div>
                                                    </span>
                                                    <div class="d-flex align-items-center">
                                                        <h6 class="text-muted">Estado:</h6> <span
                                                            class="badge bg-soft-warning text-warning ms-2 mb-1"
                                                            v-show="(!item.estado_ensamble || item.estado_ensamble == 0 || item.estado_ensamble == 1) && item.habilitadoEnsamble && item.actividad != 0">Pendiente</span>
                                                        <span class="badge bg-soft-success text-success ms-2 mb-1"
                                                            v-show="item.estado_ensamble == 2 && item.habilitadoEnsamble && item.actividad != 0">Finalizado</span>
                                                        <span class="badge bg-soft-dark text-dark ms-2 mb-1"
                                                            v-show="item.actividad != 0 && item.proceso_pendiente && item.proceso_pendiente != 'ensamble' && item.estado_ensamble != 2">Pendiente @{{ item.proceso_pendiente_nombre }}</span>
                                                        <span class="badge bg-soft-danger text-danger ms-2 mb-1"
                                                            v-show="item.actividad == 0">Anulado</span>
                                                        <span class="badge bg-soft-danger text-danger ms-2 mb-1"
                                                            v-show="item.estado_ensamble == 3">Devolución</span>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-left: 0px;">
                                                    <div :class="item.responsables.length > 0 ? 'col-6' : 'col-12'"
                                                        v-show="item.estado_ensamble != 2 && (tipoUser == 'supervisor_ensamble' || tipoUser == 'admin')  && item.actividad != 0 && item.habilitadoEnsamble && item.estado_ensamble != 3">
                                                        <button class="btn btn-soft-info btn-sm me-1 w-100"
                                                            @click="AbrirOffCanvasControlEnsamble(item,'responsables')"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Responsable">
                                                            <i class="ri-group-line fs-18"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-6"
                                                        v-show="item.estado_ensamble == 1 && item.responsables.length > 0 && (tipoUser == 'supervisor_ensamble'  || tipoUser == 'admin')  && item.actividad != 0 && item.habilitadoEnsamble"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Finalizar">
                                                        <button class="btn btn-soft-success btn-sm mt-0 w-100"
                                                            @click="AbrirOffCanvasControlEnsamble(item,'finalizar')">
                                                            <i class="ri-check-fill fs-18"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-12"
                                                        v-show="item.estado_ensamble == 2  && item.actividad != 0 && item.habilitadoEnsamble"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="Ver">
                                                        <button class="btn btn-soft-dark btn-sm mt-0 w-100"
                                                            @click="AbrirOffCanvasControlEnsamble(item,'ver')">
                                                            <i class="ri-eye-line fs-18"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-12"
                                                        v-show="item.estado_ensamble == 3">
                                                        <button class="btn btn-soft-secondary btn-sm mt-0 w-100"
                                                            @click="AbrirOffCanvasControlEnsamble(item,'devolucion')"
                                                            v-show="item.estado_ensamble == 3" data-bs-toggle="tooltip"
                                                            data-bs-placement="top" title="Gestionar">
                                                            <i class="ri-check-fill fs-15"></i>
                                                        </button>
                                                    </div>
                                                    <div class="col-12 mt-1">
                                                        <button type="button" :class="['btn btn-sm mt-0 w-100', CantidadNovedadesPendientesEnsamble(item) > 0 ? 'btn-info' : 'btn-soft-info']"
                                                            @click="AbrirOffcanvasNovedadesEnsamble(item)">
                                                            <i class="ri-chat-3-line fs-18 me-1 align-middle"></i> Novedades
                                                            <span class="badge rounded-pill bg-danger ms-1"
                                                                v-show="CantidadNovedadesPendientesEnsamble(item) > 0"
                                                                v-text="CantidadNovedadesPendientesEnsamble(item)">
                                                            </span>
                                                        </button>
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modalAsignarEnsamblador" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title" id="exampleModalLabel">Ordenes Producción</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-2">
                            <div class="row">
                                <div class="col-12 mb-3 px-3">
                                    <h6>Seleccionar Ensamblador/es</h6>
                                    <select class="form-control select2" multiple="multiple"
                                        id="sel_asignar_ensamblador">
                                        <option :value="operario.id" v-for="operario in operariosEnsamble"
                                            v-text="operario.name"></option>
                                    </select>
                                </div>
                            </div>
                            <div class="row border-bottom mx-1 px-0 ">
                                <div class="col-4 mt-2 pb-2 pt-2" style="left: 0">
                                    <h6 class="mb-0">Código Orden</h6>
                                </div>
                                <div class="col-8 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Ensamblador/es</h6>
                                </div>
                            </div>
                            <div style="max-height: 400px; overflow-y: auto;">
                                <div class="row border-bottom  d-flex align-items-center card-radicado mx-1 px-0"
                                    v-for="(item, index) in ordenes_produccion_radicados_seleccionadas">
                                    <div class="col-4 py-2">
                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                            v-text="item.orden_produccion"></p>
                                    </div>
                                    <div class="col-8 py-2 text-center">
                                        <p class=" text-truncate fs-12  mb-0 text-uppercase px-0"
                                            :class="item.nombre_ensamblador ? 'text-secondary' : 'text-muted'"
                                            v-text="item.nombre_ensamblador ? item.nombre_ensamblador : 'SIN DEFINIR'">
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm"
                                data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success btn-sm"
                                @click="AsignarEnsambladorMultiple">Asignar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div tabindex="-1" id="canvasControlEnsamble" aria-labelledby="offcanvasRightLabel"
                class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                        <h5 id="offcanvasRightLabel" class="m-0"
                            v-text="'Código Orden - ' + registroOrden.orden_produccion"></h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
                        class="btn-close text-reset"></button>
                </div>
                <div class="offcanvas-body px-3">
                    <div class="row">
                        <div class="col-12 mb-3 px-2">
                            <h6 class="text-muted fs-14">Liquidación</h6>
                            <input class="form-control " id="txt_liquidacion_ensamble" type="text"
                                placeholder="$" @input="CalcularLiquidacionPorResponsable()"
                                v-show="tipo == 'responsables'">
                            <p class="text-muted text-truncate fs-14 mb-0 text-uppercase px-0"
                                v-text="'$'+FormatearNumeroMostrar(registroOrden.valor_liquidacion_ensamble)"
                                v-show="tipo != 'responsables'"></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 px-2">
                            <button class="btn btn-sm btn-soft-info d-flex align-items-center ms-auto mb-3"
                                @click="AgregarResponsable()" v-if="tipo == 'responsables'"><i
                                    class="ri-add-line me-1"></i>Agregar</button>
                            <table class="table align-middle  table-centered  mb-0" v-show="tipo == 'responsables'">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col">Responsable</th>
                                        <th scope="col">Liquidación</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in ordenes_produccion_radicados_responsables">
                                        <td class="px-1"
                                            style="max-width: 221px !important; min-width: 220px !important;">
                                            <select class="form-control select2Ensamble" :id="'sel_responsable' + index">
                                                <option value="0" disabled selected>Seleccione...</option>
                                                <option :value="operario.id" v-for="operario in operariosEnsamble"
                                                    v-text="operario.name"></option>
                                            </select>
                                        </td>
                                        <td class="px-1">
                                            <input class="form-control liqui-responsable"
                                                :id="'txt_valor_liquidacion_responsable' + index" type="text"
                                                placeholder="Liquidación" :disabled="!habilitarInputLiquidaccion">
                                        </td>
                                        <td class="px-1 text-center">
                                            <button class="btn btn-soft-danger btn-sm"
                                                @click="EliminarResponsable(index)">
                                                <i class="ri-delete-bin-5-line fs-16"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            {{-- A dónde salieron las piezas. Solo al finalizar: al asignar
                                 responsables el destino todavía no se ha decidido --}}
                            <div class="d-flex align-items-center mb-2"
                                v-if="registroOrden.destino_ensamble && tipo == 'finalizar'">
                                <h6 class="text-muted fs-14 mb-0 me-2">Enviado a:</h6>
                                <span class="badge"
                                    :class="registroOrden.destino_ensamble == 'Silicona' ? 'bg-soft-info text-info' : 'bg-soft-success text-success'"
                                    v-text="registroOrden.destino_ensamble"></span>
                            </div>
                            {{-- Piezas de la orden: el ensamble se puede entregar por partes,
                                 así que se ve cuántas van y cuántas faltan --}}
                            <div class="row g-0 text-center bg-light mb-3"
                                v-show="tipo == 'finalizar' || tipo == 'ver' || tipo == 'devolucion'">
                                <div class="col-4">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value"
                                                v-text="registroOrden.total_piezas_ensamble"></span></h6>
                                        <p class="text-muted mb-0">Cantidad</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value"
                                                v-text="registroOrden.total_ensamblado"></span></h6>
                                        <p class="text-muted mb-0">Ensambladas</p>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-2 border border-dashed border-start-0">
                                        <h6 class="mb-1"><span class="counter-value"
                                                v-text="registroOrden.cantidad_pendiente_ensamble"></span></h6>
                                        <p class="text-muted mb-0">Pendiente</p>
                                    </div>
                                </div>
                            </div>
                            {{-- La cantidad se ingresa una sola vez y aplica a todos los
                                 responsables: los cinco trabajaron sobre las mismas piezas --}}
                            <div class="row" v-show="tipo == 'finalizar' && registroOrden.estado_ensamble != 2">
                                <div class="col-12 mb-3">
                                    <label class="form-label fw-bold">Cantidad a finalizar</label>
                                    <input class="form-control" id="txt_cantidad_ensamble" type="number" min="1"
                                        :max="registroOrden.cantidad_pendiente_ensamble"
                                        v-model="registroOrden.cantidad_a_finalizar"
                                        placeholder="Piezas ensambladas">
                                </div>
                            </div>
                            <table class="table align-middle  table-centered  mb-0"
                                v-show="tipo == 'finalizar' || tipo == 'ver' || tipo == 'devolucion'">
                                <thead class="text-muted table-light">
                                    <tr>
                                        <th scope="col" style="width: 48%;">Responsable</th>
                                        <th scope="col" style="width: 25%;">Fechas</th>
                                        <th scope="col">Unidades</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="(item, index) in ordenes_produccion_radicados_responsables">
                                        <td class="px-1">
                                            <div>
                                                <h5 class="fs-13 my-1"><a class="text-reset"
                                                        v-text="item.nombre_responsable"></a></h5>
                                                <span class="text-muted fs-13"
                                                    v-text="'$'+FormatearNumeroMostrar(item.valor_liquidacion)"></span>
                                            </div>
                                        </td>
                                        <td class="px-1">
                                            <div>
                                                {{-- <h5 class="fs-14 my-1"><a class="text-reset" v-text="item.nombre_responsable"></a></h5> --}}
                                                <p class="text-muted fs-12 mb-1"
                                                    v-text="convertirFechaMostrar(item.fecha_inicio)"></p>
                                                <p class="text-muted fs-12 mb-1"
                                                    v-text="convertirFechaMostrar(item.fecha_fin)"></p>
                                            </div>
                                        </td>
                                        <td class="px-1">
                                            {{-- Piezas del responsable: las ensambladas más lo que se digite
                                                 arriba. La cantidad no se reparte, es la misma para todos --}}
                                            <p class="text-muted text-center text-truncate fs-14 mb-0 text-uppercase px-0"
                                                v-text="unidadesPorResponsable">
                                            </p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="row">
                                <div class="col-12 mt-3">
                                    <label class="form-label">Observaciones</label>
                                    <textarea class="form-control" id="txt_observaciones" rows="3" placeholder="Observaciones"
                                        v-model="registroOrden.observaciones" :disabled="tipo != 'responsables' && tipo != 'finalizar'"></textarea>
                                </div>
                            </div>

                            <comp-motivos-devolucion v-show="tipo == 'devolucion'"
                                :motivos="registroOrden.formulario_calidad"
                                :piezas="registroOrden.piezas_devolucion"></comp-motivos-devolucion>
                        </div>
                    </div>
                </div>
                <div class="offcanvas-footer border-top">
                    <div class="p-2">
                        <button class="btn btn-success w-100" @click="AsignarResponsableEnsamble()"
                            v-show="tipo == 'responsables'">Asignar Responsable/s</button>
                        <button class="btn btn-success w-100" @click="FinalizarEnsamble()"
                            v-show="tipo == 'finalizar' && registroOrden.estado_ensamble != 2">Finalizar</button>
                        <button class="btn btn-success w-100" @click="ReenviarDevoluviones()"
                            v-show="tipo == 'devolucion' && registroOrden.estado_ensamble == 3">Reenviar
                            Devolución</button>
                    </div>
                </div>
            </div>
            <div tabindex="-1" id="canvasNovedadesEnsamble" aria-labelledby="offcanvasNovedadesLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 align-items-center justify-content-start">
                        <h5 id="offcanvasNovedadesLabel" class="m-0" v-text="'Novedades - ' + novedadOrden.orden_produccion"></h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
                </div>
                <comp-novedades-ordenes
                    v-if="mostrarComponenteNovedades"
                    :id-orden-produccion="novedadOrden.id"
                    :proceso="'3'"
                    @actualizar-pendientes="ActualizarNovedadesPendientesEnsamble"
                ></comp-novedades-ordenes>
            </div>
            <div class="offcanvas offcanvas-end" tabindex="-1" id="canvasAdjuntos"
                aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100">
                        <h5 id="offcanvasRightLabel" class="m-0" v-if="!buscarAdjuntos">Radicado -</h5>&nbsp;
                        <h5 id="offcanvasRightLabel" class="m-0" v-if="!buscarAdjuntos"
                            v-text="registro.consecutivo_radicado"></h5>
                        <h5 id="offcanvasRightLabel" class="m-0" v-else>Buscar Plano</h5>
                    </div>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body pt-0">
                    <div class="row"  v-if="buscarAdjuntos">
                        <div class="col-12 mt-3 mb-1">
                            <h6>Código Radicado</h6>
                            <div class="d-flex">
                                <input type="number" id="txt_codigo_radicado" class="form-control"
                                    placeholder="Código Radicado" @keyup.enter="BuscarPlanosRadicado()">
                                <button type="button" class="btn btn-primary mx-2" @click="BuscarPlanosRadicado()">
                                    <i class=" ri-search-line me-1 align-bottom"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="row" v-if="mostrarComponenteAdjuntos">
                        <div class="col-12 mb-3">
                            <comp-lista-adjuntos :nombre-carpeta="'Planos producción'" :adjuntos="registro.adjuntos"
                                :modulo="'control-ensamble'" ref="listaAdjuntos"></comp-lista-adjuntos>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="iframeModal" tabindex="-1" role="dialog"
                aria-labelledby="iframeModalTitle" aria-hidden="true" style="width: 100% !important; ">
                <div class="modal-dialog modal-fullscreen" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="iframeModalTitle">Detalles del documento</h5>
                            <button type="button" class="btn btn-sm btn-close" data-bs-dismiss="modal"
                                aria-label="Close">
                                <span aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <iframe id="frame_vale" src="" frameborder="0"
                                style="width:100% !important;height: 100% !important;"></iframe>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offcanvas offcanvas-end w-100" tabindex="-1" id="canvasFormularioSolicitudMaterial"
                data-bs-backdrop="static" data-bs-keyboard="false" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100">
                        <h5 id="offcanvasRightLabel" class="m-0"
                            v-text="'Código Orden - ' + registroOrden.orden_produccion"></h5>
                    </div>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-1">
                    <div class="row border-bottom align-items-center py-2">
                        <div class="px-2 d-flex align-items-center" :class="isMobile == true ? 'col-5' : 'col-6'">
                            <h6 class="mb-0 text-uppercase fw-semibold">Material</h6>
                        </div>
                        <div class="px-1 d-flex justify-content-center align-items-center"
                            :class="isMobile == true ? 'col-2' : 'col-3'">
                            <h6 class="mb-0 text-uppercase fw-semibold">@{{ isMobile == true ? 'Disp.' : 'Disponible' }}</h6>
                        </div>
                        <div class="px-1 d-flex justify-content-center align-items-center"
                            :class="isMobile == true ? 'col-4' : 'col-2'">
                            <h6 class="mb-0 text-uppercase fw-semibold">@{{ isMobile == true ? 'Cant.' : 'Cantidad' }}</h6>
                        </div>
                        <div class="col-1 px-1 d-flex justify-content-end align-items-center">
                            <span class="btn btn-sm btn-primary px-1 py-0"
                                @click="mostrarBuscarMaterial = !mostrarBuscarMaterial">
                                <i class="ri-search-line align-bottom fs-17"></i>
                            </span>
                        </div>
                    </div>
                    <div class="row border-bottom" v-show="mostrarBuscarMaterial">
                        <div class="col-12 px-1 my-2">
                            <div class="search-box">
                                <input type="text" class="form-control search" id="txt_busqueda_material"
                                    placeholder="Buscar Material" @keyup="BuscarMaterial()">
                                <i class="ri-search-line search-icon"></i>
                            </div>
                            {{-- <div class="search-box" v-show="tipoVistaMaterial != 'cantidadesMaterial'">
                                <input type="text" class="form-control search" id="txt_busqueda_material_confirmar"
                                    placeholder="Buscar Material" @keyup="BuscarMaterialConfirmar()">
                                <i class="ri-search-line search-icon"></i>
                            </div> --}}
                        </div>
                    </div>
                    <div class="row" v-show="tipoVistaMaterial == 'cantidadesMaterial' || tipoVistaMaterial == 'ordenesSeleccionadas'">
                        <div class="col-12 px-1 mt-2" v-for="(material, index) in materiales" :key="index">
                            <div class="form-check card-radio w-100">
                                <input type="checkbox" class="form-check-input d-none" :id="'material_' + index"
                                    :disabled="material.cantidad == 0" />
                                <div class="form-check-label px-2 w-100"
                                    :style="material.cantidad_solicitada > 0 ? 'border-left: 3px solid; border-color: #0ab39c;' :
                                        ''">
                                    <div class="row align-items-center" v-if="isMobile">
                                        <div class="col-5">
                                            <span class="text-wrap fs-13" v-text="material.referencia"></span>
                                        </div>
                                        <div class="col-2 text-center">
                                            <span class="fs-13"
                                                v-text="FormatearNumeroMostrar(material.cantidad)"></span>
                                        </div>
                                        <div class="col-4 px-1 text-center">
                                            <div class="input-step-wrapper" v-if="material.cantidad > 0">
                                                <div class="input-step d-flex justify-content-center align-items-center w-100"
                                                    style="margin: 0 auto;">
                                                    <button type="button" class="minus" style="font-size: 18px;"
                                                        @click="CambiarValorCantidad(material,'restar')">–</button>
                                                    <input type="text"
                                                        class="product-quantity mx-1 w-100 formato-miles"
                                                        style="text-align: center; font-size: 14px;"
                                                        :id="'txt_cantidad_solicitada_' + material.id"
                                                        @input="ValidarCantidad(material)">
                                                    <button type="button" class="plus" style="font-size: 18px;"
                                                        @click="CambiarValorCantidad(material,'sumar')">+</button>
                                                </div>
                                            </div>
                                            <span class="fs-13" v-if="material.cantidad == 0"
                                                v-text="material.cantidad"></span>
                                        </div>
                                        <div class="col-1 text-center">
                                        </div>
                                    </div>
                                    <span class="text-muted fw-normal text-wrap d-block fs-12" v-if="isMobile"
                                        v-text="material.descripcion"></span>
                                    <div class="row align-items-center" v-if="!isMobile">
                                        <div class="col-6">
                                            <span class="text-wrap fs-14" v-text="material.referencia"></span>
                                            <span class="text-muted fw-normal text-wrap d-block fs-13"
                                                v-text="material.descripcion"></span>
                                        </div>
                                        <div class="col-6">
                                            <div class="row align-items-center">
                                                <div class="col-6 text-center">
                                                    <span class="fs-15"
                                                        v-text="FormatearNumeroMostrar(material.cantidad)"></span>
                                                </div>
                                                <div class="col-4 px-1 text-center">
                                                    <div class="input-step-wrapper" v-if="material.cantidad > 0">
                                                        <div class="input-step d-flex justify-content-center align-items-center w-100"
                                                            style="margin: 0 auto; height: 42px !important;">
                                                            <button type="button" class="minus fs-3"
                                                                @click="CambiarValorCantidad(material,'restar')">–</button>
                                                            <input type="text"
                                                                class="product-quantity mx-1 w-100 formato-miles"
                                                                style="text-align: center; font-size: 16px;"
                                                                :id="'txt_cantidad_solicitada_' + material.id"
                                                                @input="ValidarCantidad(material)">
                                                            <button type="button" class="plus fs-3"
                                                                @click="CambiarValorCantidad(material,'sumar')">+</button>
                                                        </div>
                                                    </div>
                                                    <span class="fs-15" v-if="material.cantidad == 0"
                                                        v-text="material.cantidad"></span>
                                                </div>
                                                <div class="col-2 text-center">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--<div class="row" v-show="tipoVistaMaterial != 'cantidadesMaterial'">
                        <div class="col-12 px-1 mt-2">
                            <ul class="list-unstyled mb-0">
                                <li class="pb-2" v-for="material in materialesConfirmar">
                                    <div class="border-bottom py-2 px-2">
                                        <div class="row align-items-center" v-if="isMobile">
                                            <div class="col-5">
                                                <span class="text-wrap fs-13" v-text="material.referencia"></span>
                                            </div>
                                            <div class="col-2 text-center">
                                                <span class="fs-13"
                                                    v-text="FormatearNumeroMostrar(material.cantidad)"></span>
                                            </div>
                                            <div class="col-4 px-1 text-center">
                                                <span class="fs-13"
                                                    v-text="FormatearNumeroMostrar(material.cantidad_solicitada)"></span>
                                            </div>
                                            <div class="col-1 text-center">
                                            </div>
                                        </div>
                                        <span class="text-muted fw-normal text-wrap d-block fs-12" v-if="isMobile"
                                            v-text="material.descripcion"></span>
                                        <div class="row align-items-center" v-if="!isMobile">
                                            <div class="col-6">
                                                <span class="text-wrap fs-14" v-text="material.referencia"></span>
                                                <span class="text-muted fw-normal text-wrap d-block fs-13"
                                                    v-text="material.descripcion"></span>
                                            </div>
                                            <div class="col-6">
                                                <div class="row align-items-center">
                                                    <div class="col-6 text-center">
                                                        <span class="fs-15"
                                                            v-text="FormatearNumeroMostrar(material.cantidad)"></span>
                                                    </div>
                                                    <div class="col-4 px-1 text-center">
                                                        <span class="fs-15"
                                                            v-text="FormatearNumeroMostrar(material.cantidad_solicitada)"></span>
                                                    </div>
                                                    <div class="col-2 text-center">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>-->
                </div>
                <div class="offcanvas-footer border-top">
                    <div class="p-3">
                        <div class="row">
                            <div class="col-6">
                                {{-- <button
                                    class="btn btn-soft-primary w-100 h-100 d-flex align-items-center justify-content-center fs-14"
                                    v-if="tipoVistaMaterial != 'cantidadesMaterial'"
                                    @click="tipoVistaMaterial = 'cantidadesMaterial'"><i
                                        class="ri ri-arrow-left-s-line fs-14 ms-1"></i>Volver</button> --}}
                                <button class="btn btn-light w-100 h-100 fs-14"
                                    data-bs-dismiss="offcanvas"
                                    aria-label="Close">Cerrar</button>
                            </div>
                            <div class="col-6">
                                {{-- <button class="btn btn-success w-100 h-100 fs-14"
                                    v-if="tipoVistaMaterial != 'cantidadesMaterial'"
                                    @click="GuardarMaterialesSeleccionados()">Guardar Materiales</button> --}}
                                <button
                                    class="btn btn-success w-100 h-100 d-flex align-items-center justify-content-center fs-14"
                                    @click="GuardarMaterialesSeleccionados()">Confirmar Materiales</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop
@section('css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="crossorigin="anonymous"
        referrerpolicy="no-referrer" />
    <style>
        .activeBtnFinalizado {
            color: #ffffff !important;
            /* font-weight: bold !important; */
            background-color: #45cb85 !important;
            /* Success */
        }

        .activeBtn {
            color: #ffffff !important;
            /* font-weight: bold !important; */
            background-color: #299cdb !important;
        }

        .check-tamano {
            width: 20px;
            height: 20px;
        }

        .custom-icon .accordion-icon::after {
            background-image: none !important;
            font-family: "Material Design Icons";
            content: "\f0142";
            /* El código del icono */
            font-size: 1.1rem;
            vertical-align: middle;
            /* Asegura la alineación vertical del icono */
            line-height: 1;
            /* Ajuste de la altura de la línea para alinear correctamente */
            position: absolute;
            /* Necesario para posicionar el icono dentro del contenedor del botón */
            left: 1.25rem;
            /* Ubicación horizontal del icono */
            top: 30px !important;
            /* Coloca el icono en el centro vertical del contenedor */
            transform: translateY(-50%);
            /* Ajuste para asegurar que el icono esté perfectamente centrado */
            pointer-events: none;
            /* Evita que el pseudo-elemento interfiera con la interacción */
            transition: top 0.2s ease-in-out;
            /* Añade una transición suave en el cambio de posición */
        }

        .lefticon-accordion .accordion-button:not(.collapsed):after {
            top: 24px !important;
        }

        @media (min-height: 830px) {
            .max-height-class {
                max-height: 45vh !important;
                overflow-y: auto !important;
                scrollbar-width: thin;
                /* Firefox */
            }
        }

        @media (max-height: 829px) {
            .max-height-class {
                max-height: 32vh !important;
                overflow-y: auto !important;
                scrollbar-width: thin;
                /* Firefox */
            }
        }

        .digit-input {
            background: #ffffff;
            border: 1px solid #E1E1E1;
            border-radius: 8px;
            text-align: center;
            margin-right: 15px;
            font-weight: 700;
            font-size: 26px;
            color: #000000;
            outline: none;
        }

        .oculto {
            display: none !important;
        }

        .hover-listado:hover {
            background-color: #f2f8ff;
            cursor: pointer;
        }
    </style>
@stop
@section('js')
    {{-- librerias extgernas --}}
    <script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E="
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js"
        integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ=="
        crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/1.5.3/jspdf.debug.js"
        integrity="sha384-NaWTHo/8YCBYJ59830LTz/P4aQZK1sS0SneOgAvhsIl3zBu8r9RevNg5lHCHAuQ/" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.4/jspdf.plugin.autotable.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.2/html2pdf.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.21/lodash.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-lista-adjuntos.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/base_ordenes_produccion/componentes/comp-motivos-devolucion.js?v={{ config('app.app_version') }}"></script>



    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    {{-- <script src="/js/control_ensamble/componentes/comp-control-ensamble.js?v=<?php echo date('YmdHis'); ?>"></script> --}}
    <script src="/js/base_ordenes_produccion/componentes/comp-novedades-ordenes.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_ensamble/tools.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_ensamble/control_ensamble.js?v={{ config('app.app_version') }}"></script>
@stop
