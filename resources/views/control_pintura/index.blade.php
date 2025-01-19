@extends('layouts.velzon.master')
@section('title', 'Control Pintura')
@section('content_header')
    Listado Control Pintura
@stop
@section('content')
<div  id="app">
    <div id="pagina_principal">
        <div id="vista-crecion" style="display: none;">
            <div class="row" id="barraSuperior">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center">
                        <a style="cursor: pointer" @click="Volver()" ><i class="ri ri-arrow-left-s-line fs-18"></i></a>
                        <h4 class="mb-2 mt-2" style="margin-left: 15px">Control Producto Terminado Planta Pintura</h4>
                    </div>
                </div>
            </div>
            <div class="card mb-1">
                <div class="card-body">
                    <div class="row">
                        <div class="col-3 align-items-center">
                            <div class="row">
                                <div class="col-xl-3 col-4">
                                    <h6 class="mb-0">Fecha:</h6>
                                </div>
                                <div class="col-9">
                                    <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0">14 Ene 2025</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-2 align-items-center">
                            <div class="row">
                                <div class="col-xl-4 col-5">
                                    <h6 class="mb-0">Hora:</h6>
                                </div>
                                <div class="col-8">
                                    <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0">3:33 PM</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-4 align-items-center">
                            <div class="row">
                                <div class="col-xl-3 col-5">
                                    <h6 class="mb-0" >Elaboro:</h6>
                                </div>
                                <div class="col-9">
                                    <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0">Fabian Andres Gualdron Perez</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-3 align-items-center">
                            <div class="row">
                                <div class="col-xl-5 col-7">
                                    <h6 class="mb-0" >Consecutivo No:</h6>
                                </div>
                                <div class="col-7">
                                    <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0">6129</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Control</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-success" @click="AbrirModalOrdenesProduccion()" ><i class="fas fa-plus"></i>&nbsp;Agregar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body px-1 pt-0">
                    <div class="table-responsive" style="overflow-x: auto;">
                        <div id="tabla-ordenes-produccion" class="row mb-3 mt-2" style="min-width: 1500px; white-space: nowrap;">
                            <div class="row border-bottom mx-3 px-0">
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
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6 ps-1">
                                            <h6 class="text-center" >Ref. Perfil</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="text-center" >Aca. Inicial</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="row">
                                        <div class="col-7 ps-1 pe-0">
                                            <h6 class="text-center">Aca. Req.</h6>
                                        </div>
                                        <div class="col-5 ps-1 pe-4">
                                            <h6 class="text-center">Medida (MT)</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 px-0 mx-1 align-items-center">
                                    <div class="row">
                                        <div class="col-7 pe-1">
                                            <h6>Cant. Alis.</h6>
                                        </div>
                                        <div class="col-5 px-1">
                                            <h6>M2 UND</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 px-0 mx-1 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6>M2 TOTAL</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6>KG TOTAL</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 px-0 mx-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6>Cant. Rec.</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6>Firma Rec.</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 px-0 mx-2 align-items-center">
                                    <div class="row">
                                        <div class="col-6">
                                            <h6>Cant. Entr.</h6>
                                        </div>
                                        <div class="col-6">
                                            <h6>Firma Rec.</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 align-items-center">
                                    <div class="d-flex">
                                        <h6>Observaciones</h6>
                                    </div>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2 text-center align-items-center">
                                    <h6>Acciones</h6>
                                </div>
                            </div>
                            <div class="row border-bottom card-radicado mx-3 px-0">
                                <div class="col-2 sticky-column py-2 px-2"  style="left: 0">
                                    <div class="row">
                                        <div class="col-4 ps-2 pe-1">
                                            <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">800071497</p>
                                        </div>
                                        <div class="col-8">
                                            <div class="d-flex flex-grow-1 overflow-hidden">
                                                <div>
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer">148520</h5>
                                                    <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" >COLEGIO LA SALLE</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1 me-1">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" >VTL215</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">CRUDO</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2 px-1">
                                    <div class="row">
                                        <div class="col-7 pe-1 ">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" >NEGRO MATE</p>
                                        </div>
                                        <div class="col-5 ps-4">
                                            <p class="text-muted  text-truncate fs-12   mt-2 mb-0 text-uppercase px-0">5,85</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">0,98</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >4,88</p>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">13,601</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">OK</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 ms-3 pe-1 me-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">OK</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1 me-1">
                                    <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0">uno de los perfiles salio en mal estado para pintar</p>
                                </div>
                                <div class="col-1 align-items-center py-2 text-center">
                                    <button id="btnGuardar0" class="btn btn-soft-success btn-sm mt-1" style="display: none;"><i class="ri-check-line"></i></button>
                                    <button id="btnEditar0" class="btn btn-soft-success btn-sm mt-1"><i class="ri-pencil-line"></i></button>
                                    <button class="btn btn-soft-danger btn-sm mt-1" style="margin-left: 10px;"><i class="ri-delete-bin-6-line"></i></button>
                                </div>
                            </div>
                            <div class="row border-bottom card-radicado mx-3 px-0">
                                <div class="col-2 sticky-column py-2 px-2"  style="left: 0">
                                    <div class="row">
                                        <div class="col-4 ps-2 pe-1">
                                            <p class="text-muted text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">800071497</p>
                                        </div>
                                        <div class="col-8">
                                            <div class="d-flex flex-grow-1 overflow-hidden">
                                                <div>
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado" style="cursor: pointer">148520</h5>
                                                    <p id="obra" class="fs-12 text-muted text-truncate mb-0 text-uppercase" >COLEGIO LA SALLE</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1 me-1">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" >VTL215</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">CRUDO</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2 px-1">
                                    <div class="row">
                                        <div class="col-7 pe-1 ">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" >NEGRO MATE</p>
                                        </div>
                                        <div class="col-5 ps-4">
                                            <p class="text-muted text-truncate fs-12   mt-2 mb-0 text-uppercase px-0">5,85</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">0,98</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >4,88</p>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">13,601</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">OK</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 ms-3 pe-1 me-2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">OK</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1 me-1">
                                    <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0">uno de los perfiles salio en mal estado para pintar</p>
                                </div>
                                <div class="col-1 align-items-center py-2 text-center">
                                    <button id="btnGuardar0" class="btn btn-soft-success btn-sm mt-1" style="display: none;"><i class="ri-check-line"></i></button>
                                    <button id="btnEditar0" class="btn btn-soft-success btn-sm mt-1"><i class="ri-pencil-line"></i></button>
                                    <button class="btn btn-soft-danger btn-sm mt-1" style="margin-left: 10px;"><i class="ri-delete-bin-6-line"></i></button>
                                </div>
                            </div>
                            <div class="row border-bottom card-radicado mx-3 px-0" v-for="item in control_pintura">
                                <div class="col-2 sticky-column py-2 px-2"  style="left: 0">
                                    <div class="row">
                                        <div class="col-4 ps-2 pe-1">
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
                                <div class="col-1 align-items-center py-2 px-1 me-1" v-show="item.estado == 1">
                                    <div class="row">
                                        <div class="col-6 px-2">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.referencia_perfil">
                                        </div>
                                        <div class="col-6 px-1">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.acabado_inicial">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2 px-1" v-show="item.estado == 1">
                                    <div class="row">
                                        <div class="col-7 pe-1 ">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" v-text="item.acabado_requerido" ></p>
                                        </div>
                                        <div class="col-5 ps-0 pe-5">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.medida">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1" v-show="item.estado == 1">
                                    <div class="row">
                                        <div class="col-6 px-1">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.cantidad_alistada">
                                        </div>
                                        <div class="col-6 px-1">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.m2_unidad">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2" v-show="item.estado == 1">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" v-text="item.m2_total" ></p>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.kg_total">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2" v-show="item.estado == 1">
                                    <div class="row">
                                        <div class="col-6 ps-2 pe-1">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.cantidad_recibida">
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 ms-3 pe-1 me-2" v-show="item.estado == 1">
                                    <div class="row">
                                        <div class="col-6 px-1">
                                            <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.cantidad_entregada">
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1 me-1" v-show="item.estado == 1">
                                    <input type="text" class="form-control form-control-sm text-center mt-1" v-model="item.observaciones">
                                </div>
                                <div class="col-1 align-items-center py-2 px-1 me-1" v-show="item.estado == 2" >
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" >VTL215</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">CRUDO</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 align-items-center py-2 px-1" v-show="item.estado == 2">
                                    <div class="row">
                                        <div class="col-7 pe-1 ">
                                            <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0" >NEGRO MATE</p>
                                        </div>
                                        <div class="col-5 ps-4">
                                            <p class="text-muted text-truncate fs-12   mt-2 mb-0 text-uppercase px-0">5,85</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1" v-show="item.estado == 2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">0,98</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2" v-show="item.estado == 2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >4,88</p>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">13,601</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 pe-1 me-2" v-show="item.estado == 2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">OK</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 ms-3 pe-1 me-2" v-show="item.estado == 2">
                                    <div class="row">
                                        <div class="col-6">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0" >5</p>
                                        </div>
                                        <div class="col-6 pe-0">
                                            <p class="text-muted text-truncate fs-12 text-center  mt-2 mb-0 text-uppercase px-0">OK</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-1 align-items-center py-2 px-1 me-1" v-show="item.estado == 2">
                                    <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0">uno de los perfiles salio en mal estado para pintar</p>
                                </div>
                                <div class="col-1 align-items-center py-2 text-center" >
                                    <button id="btnGuardar0" class="btn btn-soft-success btn-sm mt-1"><i class="ri-check-line"></i></button>
                                    <button id="btnEditar0" class="btn btn-soft-success btn-sm mt-1" style="display: none;"><i class="ri-pencil-line"></i></button>
                                    <button class="btn btn-soft-danger btn-sm mt-1" style="margin-left: 10px;"><i class="ri-delete-bin-6-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="vista-principal">
            <div class="card">
                <div class="card-header border-bottom-dashed">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0 flex-grow-1">Control Pintura</h3>
                        <div class="flex-shrink-0">
                            <div class="d-flex gap-2 flex-wrap">
                                <button class="btn btn-sm btn-success" @click="NuevoControlPintura()" ><i class="fas fa-plus"></i>&nbsp;Nuevo Control</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body px-1 pt-0">
                    <div id="tabla-control-pintura">
                        <div class="row border-bottom mx-1 px-0">
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center sticky-column" style="left: 0">
                                <h6>Consecutivo</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                <h6>Fecha</h6>
                            </div>
                            <div class="col-2 mt-2 pb-2 pt-2 align-items-center" >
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
                        <div class="row border-bottom card-radicado mx-1 px-0">
                            <!-- Columna Fija: Código -->
                            <div class="col-2 align-items-center py-2" style="left: 0px;">
                                <p class="fs-13 text-truncate mt-2 mb-0 text-info">6129</p>
                            </div>
                            <!-- Fecha -->
                            <div class="col-2 align-items-center py-2">
                                <p class="text-muted  text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">14 ENE 2024</p>
                            </div>
                            <!-- Hora -->
                            <div class="col-2 align-items-center py-2">
                                <p class="text-muted  text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">3:33 PM</p>
                            </div>
                            <!-- Usuario -->
                            <div class="col-3 align-items-center py-2">
                                <p class="text-muted  text-truncate fs-12 mt-2 mb-0 text-uppercase px-0">
                                    Fabian Andres Gualdron Perez
                                </p>
                            </div>
                            <!-- Estado -->
                            <div class="col-1 align-items-center py-2">
                                <span class="badge bg-soft-dark mt-2 text-dark">Borrador</span>
                            </div>
                            <!-- Botones de Acción -->
                            <div class="col-2 align-items-center py-2">
                                <button id="btnGuardar0" class="btn btn-soft-success btn-sm mt-1" style="display: none;">
                                    <i class="ri-check-line"></i>
                                </button>
                                <button id="btnEditar0" class="btn btn-soft-success btn-sm mt-1" @click="NuevoControlPintura()">
                                    <i class="ri-pencil-line"></i>
                                </button>
                                <button class="btn btn-soft-danger btn-sm mt-1" style="margin-left: 10px;">
                                    <i class="ri-delete-bin-6-line"></i>
                                </button>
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
                                                <option :value="item.id_contrato" v-for="item in obras" v-text="item.consecutivo +' - '+item.nombre_obra">-- nombre obra --</option>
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
<script src="/js/control_pintura/control_pintura.js?v=<?php echo date('YmdHis'); ?>"></script>
@stop
