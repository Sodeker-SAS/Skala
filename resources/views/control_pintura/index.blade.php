@extends('layouts.velzon.master')
@section('title', 'Control Pintura')
@section('content_header')
    Listado Control Pintura
@stop
@section('content')
<div  id="app">
    <div tabindex="-1" id="canvasControlPintura" aria-labelledby="offcanvasRightLabel" class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="offcanvas-header bg-light">
            <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                <h5 id="offcanvasRightLabel" class="m-0" v-text="'Orden - ' + registroDetalle.orden_produccion"></h5>
            </div>
            <button type="button" data-bs-dismiss="offcanvas" aria-label="Close" class="btn-close text-reset"></button>
        </div>
        <div class="offcanvas-body px-3">
            <comp-entrega-perfiles v-for="(item, index) in control_pintura_detalle" :key="index"
                v-if="mostrarComponente && ((item.id_proceso == 1 && (tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin'))
                || (item.id_proceso == 2 && (tipoUser == 'almacen_aluminio' || tipoUser == 'admin')))"
                :nombre-acordion="item.nombre_acordion"
                :id-proceso="item.id_proceso"
                :detalle="item.detalle"
                >
            </comp-entrega-perfiles>
            <div class="table-responsive">
                <table class="table mb-0">
                    <tbody>
                        <!-- Recorrer el array control_pintura_detallado una sola vez -->
                        <tr >
                            <th class="fw-bold" v-if="registroDetalle.orden_produccion">Cód. Orden :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.orden_produccion" v-text="registroDetalle.orden_produccion"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.consecutivo_radicado">Radicado :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.consecutivo_radicado" v-text="registroDetalle.consecutivo_radicado"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.nombre_obra">Obra :</th>
                            <td class="text-end text-uppercase text-truncate" v-if="registroDetalle.nombre_obra" v-text="registroDetalle.nombre_obra"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.referencia_perfil">Referencia Perfil :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.referencia_perfil" v-text="registroDetalle.referencia_perfil"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.acabado_inicial">Acabado Inicial :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.acabado_inicial" v-text="registroDetalle.acabado_inicial"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.acabado_requerido">Acabado Requerido :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.acabado_requerido" v-text="registroDetalle.acabado_requerido"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.medida">Medida (MT) :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.medida" v-text="registroDetalle.medida"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.cantidad_alistada">Cantidad Alistada :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.cantidad_alistada" v-text="registroDetalle.cantidad_alistada"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.m2_unidad">M2 UND :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.m2_unidad" v-text="registroDetalle.m2_unidad"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.m2_total">M2 TOTAL :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.m2_total" v-text="formatear_numeros(registroDetalle.m2_total)"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.kg_total">KG TOTAL :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.kg_total" v-text="registroDetalle.kg_total"></td>
                        </tr>
                        <tr>
                            <th class="fw-bold" v-if="registroDetalle.observaciones">Observaciones :</th>
                            <td class="text-end text-uppercase" v-if="registroDetalle.observaciones" v-text="registroDetalle.observaciones"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div id="pagina_principal">
        <div id="vista-crecion" style="display: none;">
            <div class="row" id="barraSuperior">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <a style="cursor: pointer" @click="Volver()" v-show="btnMostrar == 'Ver'"><i class="ri ri-arrow-left-s-line fs-20"></i></a>
                            <h4 class="mb-2 mt-2 ms-2">Control Producto Terminado Planta Pintura</h4>
                        </div>
                        <div class="page-title-right d-flex align-items-center">
                            <button class="btn btn-sm btn-danger d-flex align-items-center me-2"  v-if="btnMostrar != 'Ver'" @click="Volver()"><i class="ri-close-circle-line"></i>&nbsp;Cancelar</button>
                            <button  class="btn btn-sm btn-success" @click="GuardarControlPintura()" v-show="btnMostrar == 'Nuevo'" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                            <button  class="btn btn-sm btn-success" @click="GuardarControlPintura()" v-show="btnMostrar == 'Editar'" ><i class="fas fa-save"></i>&nbsp;Guardar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-1">
                <div class="card-body">
                    <div class="row">
                        <div class="col-3 align-items-center">
                            <div class="row">
                                <div class="col-xl-5 col-7">
                                    <h6 class="mb-0" >Consecutivo No:</h6>
                                </div>
                                <div class="col-7">
                                    <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="registro.consecutivo"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-3 align-items-center">
                            <div class="row">
                                <div class="col-xl-3 col-4">
                                    <h6 class="mb-0">Fecha:</h6>
                                </div>
                                <div class="col-9">
                                    <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="convertirFecha(registro.fecha)"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-2 align-items-center">
                            <div class="row">
                                <div class="col-xl-4 col-5">
                                    <h6 class="mb-0">Hora:</h6>
                                </div>
                                <div class="col-8">
                                    <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0" v-text="convertirHora(registro.hora)"></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-4 align-items-center">
                            <div class="row">
                                <div class="col-xl-3 col-5">
                                    <h6 class="mb-0" >Elaboro:</h6>
                                </div>
                                <div class="col-9">
                                    <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0" v-text="registro.nombre_elaboro"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Detalles</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-success" @click="AbrirModalOrdenesProduccion()" v-show="btnMostrar != 'Ver'" ><i class="fas fa-plus"></i>&nbsp;Agregar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body px-1 pt-0">
                    <div id="tabla-responsive">
                    <!-- <div class="table-responsive" style="overflow-x: auto;"> -->
                        <div id="tabla-ordenes-produccion" style="white-space: nowrap;">
                            <div class="row border-bottom mx-1 px-0">
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center sticky-column" style="left: 0">
                                    <div class="row">
                                        <div class="col-4 ps-1">
                                            <h6>Cod. Orden</h6>
                                        </div>
                                        <div class="col-8">
                                            <h6>Radicado</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6 class="text-center" >Referencia Perfil</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="text-center" >Acabado Inicial</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-7">
                                            <h6 class="text-center">Acabado Requerido</h6>
                                        </div>
                                        <div class="col-5">
                                            <h6 class="text-center">Medida (MT)</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-7">
                                            <h6 class="text-center">Cantidad Alistada</h6>
                                        </div>
                                        <div class="col-5">
                                            <h6 class="text-center">M2 UND</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 py-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6 class="text-center">M2 TOTAL</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="text-center">KG TOTAL</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center mt-2 py-2" v-show="btnMostrar == 'Ver'">
                                    <h6>Estado</h6>
                                </div>
                                <div class="col-1 align-items-center mt-2 py-2" v-show="btnMostrar != 'Ver'" >
                                    <h6>Observaciones</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <h6>Acciones</h6>
                                </div>
                                <!-- <div class="col-1 mt-2 pb-2 pt-2 text-center align-items-center">
                                    <h6>Acciones</h6>
                                </div> -->
                            </div>
                            <div class="row border-bottom card-radicado mx-1 px-0" v-for="(item,index) in control_pintura_lines" @click="(item.estado_pintura == 2 && (tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin')) || (item.estado_almacen == 2 && tipoUser == 'almacen_aluminio') ? AbrirCanvasControlPintura(item.id) : null">
                                <div class="col-2 sticky-column py-2 px-2"  style="left: 0">
                                    <div class="row">
                                        <div class="col-4 ps-1 pe-1">
                                            <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.orden_produccion">-- codigo orden producccion --</p>
                                        </div>
                                        <div class="col-8">
                                            <div class="d-flex flex-grow-1 overflow-hidden">
                                                <div>
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado">-- consecutivo radicado --</h5>
                                                    <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra" >-- nombre obra --</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2" v-show="btnMostrar != 'Ver'">
                                    <div class="row">
                                        <div class="col-6">
                                            <input type="text" class="form-control form-control-sm text-center mt-1 text-uppercase" v-model="item.referencia_perfil">
                                        </div>
                                        <div class="col-6">
                                            <input type="text" class="form-control form-control-sm text-center mt-1 text-uppercase" v-model="item.acabado_inicial">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2" v-show="btnMostrar != 'Ver'">
                                    <div class="row">
                                        <div class="col-7">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.acabado_requerido" ></p>
                                        </div>
                                        <div class="col-5">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.medida">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2" v-show="btnMostrar != 'Ver'">
                                    <div class="row">
                                        <div class="col-7">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.cantidad_alistada" @input="CalcularM2Total(item)">
                                        </div>
                                        <div class="col-5">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.m2_unidad" @input="CalcularM2Total(item)">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2" v-show="btnMostrar != 'Ver'">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="formatear_numeros(item.m2_total)" ></p>
                                        </div>
                                        <div class="col-6">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.kg_total">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2" v-show="btnMostrar != 'Ver'">
                                    <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.observaciones">
                                </div>
                                <div class="col-2 align-items-center py-2" v-show="btnMostrar == 'Ver'" >
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.referencia_perfil"></p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.acabado_inicial"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2 px-1" v-show="btnMostrar == 'Ver'">
                                    <div class="row">
                                        <div class="col-7">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.acabado_requerido"></p>
                                        </div>
                                        <div class="col-5">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="item.medida"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2" v-show="btnMostrar == 'Ver'">
                                    <div class="row">
                                        <div class="col-7">
                                            <p 
                                                class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0"
                                                v-if="(tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin') && item.estado_pintura != null && item.estado_pintura != 2"
                                                v-text="item.cantidad_alistada - item.total_entregado_pintura">
                                            </p>
                                            <p 
                                                class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0"
                                                v-if="tipoUser == 'almacen_aluminio' && item.estado_pintura != null && item.estado_almacen != 2" 
                                                v-text="item.total_entregado_pintura - item.total_entregado_almacen">
                                            </p>
                                            <p 
                                                class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0"
                                                v-if="((tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin') && (item.estado_pintura == 2 || item.estado_pintura == null)) || (tipoUser == 'almacen_aluminio' && (item.estado_almacen == 2 && item.estado_pintura == 2 || item.estado_almacen == null && item.estado_pintura != 1 && item.estado_pintura != 2 ))"
                                                v-text="item.cantidad_alistada">
                                            </p>
                                        </div>
                                        <div class="col-5">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="item.m2_unidad"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2" v-show="btnMostrar == 'Ver'">
                                    <div class="row">
                                        <div class="col-6">
                                            <p 
                                                class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0"
                                                v-if="(tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin') && item.estado_pintura != null && item.estado_pintura != 2"
                                                v-text="CalcularM2TotalMostrar(item.cantidad_alistada - item.total_entregado_pintura, item.m2_unidad, item.id)">
                                            </p>
                                            <p
                                                class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0"
                                                v-if="tipoUser == 'almacen_aluminio' && item.estado_pintura != null  && item.estado_almacen != 2"
                                                v-text="CalcularM2TotalMostrar(item.total_entregado_pintura - item.total_entregado_almacen, item.m2_unidad, item.id)">
                                            </p>
                                            <p
                                                class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0"
                                                v-if="((tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin') && (item.estado_pintura == 2 || item.estado_pintura == null)) || (tipoUser == 'almacen_aluminio' && (item.estado_almacen == 2 && item.estado_pintura == 2 || item.estado_almacen == null && item.estado_pintura != 1 && item.estado_pintura != 2 ))"
                                                v-text="CalcularM2TotalMostrar(item.cantidad_alistada, item.m2_unidad, item.id)">
                                            </p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="item.kg_total"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2" v-show="btnMostrar == 'Ver'">
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_pintura ? 'creado' : item.estado_pintura == 1 ? 'en_proceso' : 'finalizado']" title="Pintura">PT</span>
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_almacen ? 'creado' : item.estado_almacen == 1 ? 'en_proceso' : 'finalizado']" title="Almacen">AL</span>
                                </div>
                                <div class="col-1 text-center px-0 py-2" v-show="btnMostrar == 'Ver'">
                                    <button class="btn btn-soft-danger btn-sm mt-2 me-1" @click="AbrirCanvasControlPintura(item.id)" v-show="(tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin' ) && item.estado_pintura != 2 || tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 && (item.estado_pintura == 1 || item.estado_pintura == 2) && item.total_entregado_pintura - item.total_entregado_almacen != 0 ">
                                        <i class="ri-close-fill fs-15"></i>
                                    </button>
                                    <button class="btn btn-soft-success btn-sm mt-2" v-show="(tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin' ) && item.estado_pintura != 2 || tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 && (item.estado_pintura == 1 || item.estado_pintura == 2)  && item.total_entregado_pintura - item.total_entregado_almacen != 0 " @click="RecibirTodaLaCantida(item)">
                                        <i class=" ri-check-fill fs-15"></i>
                                    </button>
                                </div>
                                <div class="col-1 align-items-center py-2" v-show="btnMostrar != 'Ver'">
                                    <button class="btn btn-soft-danger btn-sm mt-1" style="margin-left: 10px;" @click="EliminarControlDetallado(index)"><i class="ri-delete-bin-6-line"></i></button>
                                </div>

                            </div>
                        </div>
                        <div class="row bg-light mx-1 ">
                            <div class="col-2 mt-2 pt-2 align-items-center"></div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center"></div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                <div class="row">
                                    <div class="col-7">
                                        <h6 class="text-center">Total:</h6>
                                    </div>
                                    <div class="col-5"><h6 class="text-center" v-text="CalcularTotal('medida')"></h6></div>
                                </div>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                <div class="row">
                                    <div class="col-7"><h6 class="text-center" v-text="CalcularTotal('cantidad_alistada')"></h6></div>
                                    <div class="col-5"><h6 class="text-center" v-text="CalcularTotal('m2_unidad')"></h6></div>
                                </div>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                <div class="row">
                                    <div class="col-6"><h6 class="text-center" v-text="CalcularTotal('m2_total')" ></h6></div>
                                    <div class="col-6"><h6 class="text-center" v-text="CalcularTotal('kg_total')"></h6></div>
                                </div>
                            </div>
                            <div class="col-1 mt-2 pb-2 pt-2 align-items-center"></div>
                            <div class="col-1 mt-2 pb-2 pt-2 align-items-center"></div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div id="vista-principal-pc">
            <div id="barraSuperior" class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
                    <a href="#!" style="display: none;">
                        <i class="ri ri-arrow-left-s-line fs-18"></i>
                    </a>
                    <h4 class="mb-2 mt-2" style="margin-left: 15px;">
                        Control Pintura
                    </h4>
                    </div>
                </div>
            </div>

            <div id="navegacion-control-pintura" class="card mb-1">
                <div class="row">
                    <div class="col-6">
                        <ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success">
                            <li role="presentation" class="nav-item">
                                <a data-bs-toggle="tab" id="All" href="#home1" role="tab" aria-selected="false" class="nav-link All py-3 show" tabindex="-1" @click="CambiarVista('detallado')">
                                    Detallado
                                </a>
                            </li>
                            <li role="presentation" class="nav-item">
                                <a data-bs-toggle="tab" id="Delivered" href="#delivered" role="tab" aria-selected="true" class="nav-link py-3 Delivered active" @click="CambiarVista('agrupado')">
                                    Agrupado
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-6 text-end pt-2 px-4 mt-1">
                        <button class="btn btn-sm btn-success" @click="NuevoControlPintura()" ><i class="fas fa-plus"></i>&nbsp;Nuevo</button>
                    </div>
                </div>
            </div>

            <div class="card" id="card-agrupado">
                <div class="card-body px-1 pt-0">
                    <div id="tabla-control-pintura">
                        <!-- Encabezados -->
                        <div class="row border-bottom mx-1 px-0">
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center sticky-column" style="left: 0">
                                <h6>Consecutivo</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                <h6>Fecha</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                <h6>Hora</h6>
                            </div>
                            <div class="col-3 mt-2 pb-2 pt-2 align-items-center">
                                <h6>Elaboro</h6>
                            </div>
                            <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                <h6>Estado</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                <h6>Acciones</h6>
                            </div>
                        </div>
                        <!-- Fila dinámica con v-for -->
                        <div
                            class="row border-bottom card-radicado mx-1 px-0" v-for="(item, index) in control_pintura_agrupado" style="cursor: pointer;" :key="item.consecutivo">
                            <!-- Consecutivo -->
                            <div class="col-2 align-items-center py-2" style="left: 0px;" @click="MostrarControl(item.id,'Ver','pc')" style="cursor:pointer;">
                                <h5 class="fs-13 text-truncate my-2 text-info consecutivo-radicado " v-text="item.consecutivo"></h5>
                            </div>
                            <!-- Fecha -->
                            <div class="col-2 align-items-center py-2" @click="MostrarControl(item.id,'Ver','pc')" style="cursor:pointer;">
                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="convertirFecha(item.fecha)"></p>
                            </div>
                            <!-- Hora -->
                            <div class="col-2 align-items-center py-2" @click="MostrarControl(item.id,'Ver','pc')" style="cursor:pointer;">
                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="convertirHora(item.hora)"></p>
                            </div>
                            <!-- Elaboró -->
                            <div class="col-3 align-items-center py-2" @click="MostrarControl(item.id,'Ver','pc')" style="cursor:pointer;">
                                <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="item.nombre_elaboro"></p>
                            </div>
                            <!-- Estado -->
                            <div class="col-1 align-items-center py-2">
                                <span class="badge bg-soft-info my-2  text-info" v-show="item.estado == 1">Creado</span>
                                <span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En Proceso</span>
                                <span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 3">Finalizado</span>
                            </div>
                            <!-- Botones de Acción -->
                            <div class="col-2 align-items-center py-2">
                                <button class="btn btn-soft-success btn-sm mt-1" @click="MostrarControl(item.id,'Editar')" v-show="item.estado == 1">
                                    <i class="ri-pencil-line"></i>
                                </button>
                                <button class="btn btn-soft-danger btn-sm mt-1 ms-2" @click="EliminarControlPintura(item.id)" v-show="item.estado == 1">
                                    <i class="ri-delete-bin-6-line"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" id="card-detalles">
                <div class="card-body px-1 pt-0">
                    <!-- <div class="table-responsive" style="overflow-x: auto;"> -->
                        <div id="tabla-ordenes-produccion" style="white-space: nowrap;">
                            <div class="row border-bottom mx-1 px-0">
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center sticky-column" style="left: 0">
                                    <div class="row">
                                        <div class="col-4 ps-1">
                                            <h6>Cod. Orden</h6>
                                        </div>
                                        <div class="col-8">
                                            <h6>Radicado</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6 class="text-center" >Referencia Perfil</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="text-center" >Acabado Inicial</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-7">
                                            <h6 class="text-center">Acabado Requerido</h6>
                                        </div>
                                        <div class="col-5">
                                            <h6 class="text-center">Medida (MT)</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-7">
                                            <h6 class="text-center">Cantidad Alistada</h6>
                                        </div>
                                        <div class="col-5">
                                            <h6 class="text-center">M2 UND</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6 class="text-center">M2 TOTAL</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="text-center">KG TOTAL</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="d-flex">
                                        <h6>Estado</h6>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="d-flex">
                                        <h6>Observaciones</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="row border-bottom card-radicado mx-1 px-0" v-for="item in control_pintura_detallado">
                                <div class="col-2 sticky-column py-2"  style="left: 0">
                                    <div class="row">
                                        <div class="col-4 ps-1 pe-1">
                                            <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.orden_produccion"></p>
                                        </div>
                                        <div class="col-8">
                                            <div class="d-flex flex-grow-1 overflow-hidden">
                                                <div>
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" @click="AbrirCanvasControlPintura(item.id)" style="cursor: pointer" v-text="item.consecutivo_radicado"></h5>
                                                    <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.referencia_perfil"></p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.acabado_inicial"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-7">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.acabado_requerido"></p>
                                        </div>
                                        <div class="col-5">
                                            <p class="text-muted text-center  text-truncate fs-12   mt-2 mb-0 text-uppercase px-0" v-text="item.medida"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="item.cantidad_alistada" ></p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="item.m2_unidad"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="formatear_numeros(item.m2_total)"></p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="item.kg_total"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_pintura ? 'creado' : item.estado_pintura == 1 ? 'en_proceso' : 'finalizado']" title="Pintura">PT</span>
                                    <span class="badge border mt-2 mb-0" :class="estadosActividadClass[!item.estado_almacen ? 'creado' : item.estado_almacen == 1 ? 'en_proceso' : 'finalizado']" title="Almacen">AL</span>
                                </div>
                                <div class="col-1 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.observaciones"></p>
                                </div>
                            </div>
                        </div>
                    <!-- </div> -->
                </div>
            </div>
        </div>
        <div id="vista-principal-movil">
            <div id="card-superior-detallado-movil" class="row" style="display: none;">
                <div class="col-12 px-1">
                    <div class="card mb-1">
                        <div class="card-header ps-2 pe-4 py-1">
                            <div class="d-flex align-items-center">
                                <a style="cursor: pointer" class="d-flex align-items-center text-muted fs-14 me-4" @click="VolverMovil()"><i class="ri ri-arrow-left-s-line fs-20"></i><span>Volver</span></a>
                                <p class="mb-2 mt-2 mx-auto fs-14 text-muted" v-text="convertirFecha(registro.fecha)"></p>
                                <h5 class="mb-2 mt-2 ms-auto text-info" v-text="registro.consecutivo"></h5>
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
                                <div class="row border-bottom mx-0 px-0">
                                    <div class="col-2 mt-2 pt-2 align-items-center">
                                        <h6>Cons.</h6>
                                    </div>
                                    <div class="col-3 mt-2 pt-2 align-items-center">
                                        <h6 class="text-center">Fecha</h6>
                                    </div>
                                    <div class="col-3 mt-2 pt-2 align-items-center">
                                        <h6 class="text-center">Hora</h6>
                                    </div>
                                    <div class="col-4 mt-2 pb-2 pt-2 align-items-center">
                                        <h6 class="text-center" >Estado</h6>
                                    </div>
                                </div>
                                <div class="row border-bottom card-radicado mx-0 px-0" v-for="item in control_pintura_agrupado" @click="MostrarControl(item.id,'Ver','movil')" style="cursor: pointer;">
                                    <div class="col-2 align-items-center text-center py-2 px-0">
                                        <h5 class="fs-13 text-truncate my-2 text-info consecutivo-radicado" v-text="item.consecutivo"></h5>
                                    </div>
                                    <div class="col-3 align-items-center text-center py-2  px-0">
                                        <p id="obra" class="fs-12 text-muted text-truncate my-2 text-uppercase" v-text="convertirFecha(item.fecha)" >22 ENE 2024</p>
                                    </div>
                                    <div class="col-3 align-items-center text-center py-2  px-0">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0" v-text="convertirHora(item.hora)"></p>
                                    </div>
                                    <div class="col-4 align-items-center text-center py-2  px-0<">
                                        <span class="badge bg-soft-info my-2 text-info" v-show="item.estado == 1">Creado</span>
                                        <span class="badge bg-soft-warning my-2 text-warning" v-show="item.estado == 2">En Proceso</span>
                                        <span class="badge bg-soft-success my-2 text-success" v-show="item.estado == 3">Finalizado</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card" id="card-detallado-movil" style="display: none;">
                        <div class="card-body px-1 pt-0">
                            <div id="tabla-ordenes-produccion" style="white-space: nowrap;">
                                <div class="row border-bottom mx-0 px-0">
                                    <div class="col-5 mt-2 pt-2 align-items-center">
                                        <h6>Radicado</h6>
                                    </div>
                                    <div class="col-2 mt-2 pt-2 align-items-center">
                                        <h6 class="text-center" >Cant.</h6>
                                    </div>
                                    <div class="col-2 mt-2 pt-2 align-items-center">
                                        <h6 class="text-center">Estado</h6>
                                    </div>
                                    <div class="col-3 mt-2 pt-2 align-items-center">
                                        <h6 class="text-center">Acciones</h6>
                                    </div>
                                </div>
                                <div class="row border-bottom card-radicado mx-0 px-0" v-for="item in control_pintura_lines" style="cursor: pointer;"  @click="(item.estado_pintura == 2 && (tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin')) || (item.estado_almacen == 2 && tipoUser == 'almacen_aluminio') ? AbrirCanvasControlPintura(item.id) : null">
                                    <div class="col-5 py-2 px-1" style="left: 0px;" data-bs-toggle="tooltip" data-bs-placement="top" :title="item.nombre_obra" :data-bs-original-title="item.nombre_obra">
                                        <h5  class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"  v-text="item.consecutivo_radicado"></h5>
                                        <p class="fs-12 text-muted text-truncate mb-0 text-uppercase"  v-text="item.nombre_obra"></p>
                                        <p class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.orden_produccion"></p>
                                    </div>
                                    <div class="col-2 text-center px-0 py-2">
                                        {{-- <p class="fs-12 text-muted text-truncate mb-0 mt-3 text-uppercase" v-show="tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin'" v-text="item.cantidad_alistada - item.total_entregado_pintura"></p>
                                        <p class="fs-12 text-muted text-truncate mb-0 mt-3 text-uppercase" v-show="tipoUser == 'almacen_aluminio'" v-text="item.total_entregado_pintura - item.total_entregado_almacen"></p> --}}
                                        <p 
                                            class="text-muted text-truncate fs-12 text-center  mt-3 mb-0 text-uppercase px-0"
                                            v-if="(tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin') && item.estado_pintura != null && item.estado_pintura != 2"
                                            v-text="item.cantidad_alistada - item.total_entregado_pintura">
                                        </p>
                                        <p 
                                            class="text-muted text-truncate fs-12 text-center  mt-3 mb-0 text-uppercase px-0"
                                            v-if="tipoUser == 'almacen_aluminio' && item.estado_pintura != null && item.estado_almacen != 2" 
                                            v-text="item.total_entregado_pintura - item.total_entregado_almacen">
                                        </p>
                                        <p 
                                            class="text-muted text-truncate fs-12 text-center  mt-3 mb-0 text-uppercase px-0"
                                            v-if="((tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin') && (item.estado_pintura == 2 || item.estado_pintura == null)) || (tipoUser == 'almacen_aluminio' && (item.estado_almacen == 2 && item.estado_pintura == 2 || item.estado_almacen == null && item.estado_pintura != 1 && item.estado_pintura != 2 ))"
                                            v-text="item.cantidad_alistada">
                                        </p>
                                    </div>
                                    <div class="col-2 text-center px-0 py-2">
                                        <span class="badge border mt-3 mb-0" :class="estadosActividadClass[!item.estado_pintura ? 'creado' : item.estado_pintura == 1 ? 'en_proceso' : 'finalizado']" title="Pintura">PT</span>
                                        <span class="badge border mt-3 mb-0" :class="estadosActividadClass[!item.estado_almacen ? 'creado' : item.estado_almacen == 1 ? 'en_proceso' : 'finalizado']" title="Almacen">AL</span>
                                    </div>
                                    <div class="col-3 text-center px-0 py-2">
                                        <button class="btn btn-soft-danger btn-sm mt-2 me-1" @click="AbrirCanvasControlPintura(item.id)" v-show="(tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin' ) && item.estado_pintura != 2 || tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 && (item.estado_pintura == 1 || item.estado_pintura == 2)  && item.total_entregado_pintura - item.total_entregado_almacen != 0 ">
                                            <i class="ri-close-fill fs-15"></i>
                                        </button>
                                        <button class="btn btn-soft-success btn-sm mt-2" v-show="(tipoUser == 'supervisor_pintura' || tipoUser == 'pintura' || tipoUser == 'admin' ) && item.estado_pintura != 2 || tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 && (item.estado_pintura == 1 || item.estado_pintura == 2)  && item.total_entregado_pintura - item.total_entregado_almacen != 0 " @click="RecibirTodaLaCantida(item)">
                                            <i class=" ri-check-fill fs-15"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_ordenes_produccion" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header pb-3 bg-light">
                        <h5 class="modal-title" id="exampleModalLabel">Ordenes Produccion</h5>
                        <button type="button" class="btn btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body px-2" style="max-height: 700px;">
                        <!-- Encabezado Fijo -->
                        <div style="position: sticky; top: 0; z-index: 10; background-color: white;">
                            <div class="row mx-2">
                                <div class="col-6 col-lg-3 px-2 mb-3">
                                    <label class="label-control">Cod. Orden</label>
                                    <input type="number" id="txt_cod_orden_filtro" placeholder="Código Orden" class="form-control">
                                </div>
                                <div class="col-lg-3 col-6 px-2 mb-3">
                                    <label class="label-control">Radicado</label>
                                    <input type="text" placeholder="Radicado" class="form-control" id="txt_consecutivo_radicado_filtro">
                                </div>
                                <div class="col-lg-6 col-12 pe-2 ps-0 mb-3">
                                    <label class="label-control">Obra</label>
                                    <div class="row">
                                        <div class="col-11 pe-3">
                                            <select id="sel_obra_filtro" class="form-control select2Filtro">
                                                <option value="0">Todos</option>
                                                <option :value="item.id_radicado" v-for="item in obras" v-text="item.consecutivo +' - '+item.nombre_obra">-- nombre obra --</option>
                                            </select>
                                        </div>
                                        <div class="col-1 px-1 d-flex justify-content-end">
                                            <button type="button" class="btn btn-primary px-1" @click="FiltrarOrdenesProduccion()">
                                                <i class="ri-search-line mx-2 align-bottom"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end my-3">
                                <span class="badge bg-soft-primary text-primary d-flex align-items-center" v-text="cantidad_seleccionados +' Seleccionados'" @click="MostrarSeleccionados()" style="cursor: pointer"></span>
                            </div>
                            <div class="row border-bottom mx-2 px-0">
                                <div class="col-1">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input check-tamano" type="checkbox" id="formCheck6" v-model="todos_check" @input="SeleccionarTodos()">
                                    </div>
                                </div>
                                <div class="col-4">
                                    <h6>Cod. Orden</h6>
                                </div>
                                <div class="col-7">
                                    <h6>Radicado</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Contenido Desplazable -->
                        <div style="maxHeight: 400px; overflowY: auto;"  v-show="!mostrarSeleccionados">
                            <div class="row border-bottom card-radicado mx-2 px-0" v-for="item in ordenes_produccion">
                                <div class="col-1 align-items-center py-2">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input check-tamano" type="checkbox" v-model="item.check" :id="'formCheck' + item.id_ordenes_produccion" @input="SeleccionarOrdenProduccion(item.id_ordenes_produccion)">
                                    </div>
                                </div>
                                <div class="col-4 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.orden_produccion">-- codigo orden --</p>
                                </div>
                                <div class="col-7 align-items-center py-2">
                                    <div class="d-flex flex-grow-1 overflow-hidden">
                                        <div>
                                            <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado">-- consecutivo radicado --</h5>
                                            <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra">-- nombre obra --</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div tyle="maxHeight: 400px; overflowY: auto;" v-show="mostrarSeleccionados">
                            <div class="row border-bottom card-radicado mx-2 px-0" v-for="item in ordenes_produccion_seleccionadas">
                                <div class="col-1 align-items-center py-2">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input check-tamano" type="checkbox" v-model="item.check" :id="'formCheck' + item.id_ordenes_produccion" @input="SeleccionarOrdenProduccion(item.id_ordenes_produccion)">
                                    </div>
                                </div>
                                <div class="col-4 align-items-center py-2">
                                    <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.orden_produccion">-- codigo orden --</p>
                                </div>
                                <div class="col-7 align-items-center py-2">
                                    <div class="d-flex flex-grow-1 overflow-hidden">
                                        <div>
                                            <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer" v-text="item.consecutivo_radicado">-- consecutivo radicado --</h5>
                                            <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" v-text="item.nombre_obra">-- nombre obra --</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-success btn-sm" @click="CargarOrdenesProduccion()">Guardar</button>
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
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .card-radicado:hover {
            background-color: #f3f6f9 !important;
        }

        .sticky-column {
            position: sticky;
            background-color: white;
            z-index: 10;
        }
        .check-tamano {
            width: 20px;
            height: 20px;
        }

        @media (max-width: 1050px) {
            #vista-principal-pc {
                display: none;
            }

            #vista-principal-movil {
                display: block;
            }

            .container-fluid {
                padding: 0px;
            }
        }
        @media (max-width: 1550px) {
            /* necesito que cuando esto se cumpla coloque los siguientes clase: class="table-responsive" al div con este id: */
        }
        @media (min-width: 1051px) {
            #vista-principal-pc {
                display: block;
            }

            #vista-principal-movil {
                display: none;
            }
        }
    </style>
@stop
@section('js')
{{-- librerias extgernas --}}
<script src="https://code.jquery.com/jquery-3.6.4.js" integrity="sha256-a9jBBRygX1Bh5lt8GZjXDzyOB+bWve9EiO7tROUtj/E=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.js" integrity="sha512-otOZr2EcknK9a5aa3BbMR9XOjYKtxxscwyRHN6zmdXuRfJ5uApkHB7cz1laWk2g8RKLzV9qv/fl3RPwfCuoxHQ==" crossorigin="anonymous"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="/js/global.js"></script>
<script src="/js/control_pintura/componentes/comp-entrega-perfiles.js"></script>
<script src="/js/control_pintura/control_pintura.js?v=<?php echo date('YmdHis'); ?>"></script>
@stop
