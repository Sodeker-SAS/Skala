@extends('layouts.velzon.master')
@section('title', 'Control Pintura')
@section('content_header')
    Listado Control Pintura
@stop
@section('content')
    <div id="app">
        <div id="pagina_principal">
            <div class="modal fade" id="selecionar_radicado_orden_corte" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" role="dialog" aria-labelledby="modal_selecionar_radiado_orden_corte" aria-hidden="true"
                style="width: 100% !important; ">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title">Ordenes Pintura</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="max-height: 500px; overflow-y: auto;">
                            {{-- <div class="flex-grow-1 mb-3"> --}}
                            {{-- <h3 class="fs-16 mb-1">Orden Corte</h3> --}}
                            {{-- <p class="text-muted mb-0">Por favor, seleccione los radicados a los que le quiere generar una orden de corte.</p>
                        </div> --}}
                            <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                                <div class="accordion" id="accordionWithicon">
                                    <div class="accordion-item shadow" v-for="item in seleccionados_con_radicados">
                                        <!-- Encabezado del grupo -->
                                        <h2 class="accordion-header alert-light alert-border-left">
                                            <button class="accordion-button py-2" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapse" aria-expanded="false" aria-controls="collapse">
                                                <div class="d-flex flex-wrap align-items-center w-100 gap-3">
                                                    <!-- Consecutivo radicado -->
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center text-info"
                                                            v-text="item.consecutivo">001</h5>
                                                        <p class="text-muted mb-0 text-center">Consecutivo</p>
                                                    </div>
                                                    <!-- Fecha -->
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            v-text="convertirFecha(item.fecha)"></h5>
                                                        <p class="text-muted mb-0 text-center">Fecha</p>
                                                    </div>
                                                    <!-- Nombre -->
                                                    <div class="mx-auto">
                                                        <h5 class="fs-13 text-truncate mb-1 text-center"
                                                            v-text="item.nombre_elaboro"></h5>
                                                        <p class="text-muted mb-0 text-center">Elaboro</p>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                        <div class="accordion-collapse collapse show" :id="'collapse' + item.id"
                                            aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                            <div class="accordion-body px-2">
                                                <div class="row border-bottom card-radicado mx-2">
                                                    <div class="col-6 align-items-center text-center pb-2 px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <div class="form-check mt-1 ms-2">
                                                                    <input type="checkbox" id="Checkbox"
                                                                        class="form-check-input fs-17"
                                                                        v-model="item.todo_seleccionado"
                                                                        @change="SeleccionarTodosRadicados(item)">
                                                                </div>
                                                            </div>
                                                            <div class="col-10">
                                                                <h4 class="fs-13 my-1">Radicado</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 align-items-center text-center pb-2">
                                                        <h4 class="fs-13 my-1 ">Obra</h4>
                                                    </div>
                                                </div>
                                                <div class="row border-bottom card-radicado mx-2 px-0"
                                                    v-for="radicado in item.radicados">
                                                    <div class="col-6 align-items-center text-center py-2 px-1">
                                                        <div class="row">
                                                            <div
                                                                class="col-2 d-flex align-items-center justify-content-center">
                                                                <div class="form-check  mt-1 ms-2">
                                                                    <input type="checkbox" id="Checkbox"
                                                                        class="form-check-input fs-17"
                                                                        v-model="radicado.seleccionado"
                                                                        @change="ActualizarEstadoSeleccionados(item)">
                                                                </div>
                                                            </div>
                                                            <div
                                                                class="col-10 d-flex align-items-center justify-content-center">
                                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                                    v-text="radicado.consecutivo_radicado"></h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="col-6 px-1 d-flex align-items-center justify-content-center">
                                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                            v-text="radicado.nombre_obra"></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success btn-sm"
                                @click="GenerarOrdenCorteRadicadosSeleccionados()">Generar Orden Corte</button>
                        </div>
                    </div>
                </div>
            </div>
            <div tabindex="-1" id="canvasControlPintura" aria-labelledby="offcanvasRightLabel"
                class="offcanvas offcanvas-end" data-bs-scroll="true" aria-modal="true" role="dialog"
                data-bs-backdrop="static" data-bs-keyboard="false">
                <div class="offcanvas-header bg-light">
                    <div class="d-flex w-100 d-flex align-items-center justify-content-start">
                        <h5 id="offcanvasRightLabel" class="m-0" v-text="'Orden - ' + registroDetalle.codigo_orden">
                        </h5>
                    </div>
                    <button type="button" data-bs-dismiss="offcanvas" aria-label="Close"
                        class="btn-close text-reset"></button>
                </div>
                <div class="offcanvas-body px-3">
                    <comp-entrega-perfiles v-for="(item, index) in control_pintura_detalle" :key="index"
                        v-if="mostrarComponente && (tipoUser == 'admin' ||
                        (item.id_proceso == 1 && tipoUser == 'supervisor_pintura' && navDetallesOrden == 'recibe_pintura') ||
                        (item.id_proceso == 2 && tipoUser == 'supervisor_pintura' && navDetallesOrden == 'en_pintura') ||
                        (item.id_proceso == 3 && tipoUser == 'almacen_aluminio'))"
                        :nombre-acordion="item.nombre_acordion" :id-proceso="item.id_proceso" :detalle="item.detalle">
                    </comp-entrega-perfiles>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <tbody>
                                <!-- Recorrer el array control_pintura_detallado una sola vez -->
                                <tr v-if="registroDetalle.codigo_orden">
                                    <th class="fw-bold">Código Orden: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.codigo_orden"></td>
                                </tr>
                                <tr v-if="registroDetalle.consecutivo_radicado">
                                    <th class="fw-bold">Radicado: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.consecutivo_radicado">
                                    </td>
                                </tr>
                                <tr v-if="registroDetalle.nombre_obra">
                                    <th class="fw-bold">Obra: </th>
                                    <td class="text-end text-uppercase text-truncate"
                                        v-text="registroDetalle.nombre_obra"></td>
                                </tr>
                                <tr v-if="registroDetalle.referencia_perfil">
                                    <th class="fw-bold">Referencia: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.referencia_perfil"></td>
                                </tr>
                                <tr v-if="registroDetalle.sistema">
                                    <th class="fw-bold">Sistema: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.sistema"></td>
                                </tr>
                                <tr v-if="registroDetalle.acabado_inicial">
                                    <th class="fw-bold">Acabado Inicial: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.acabado_inicial"></td>
                                </tr>
                                <tr v-if="registroDetalle.acabado_requerido">
                                    <th class="fw-bold">Acabado Requerido: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.acabado_requerido"></td>
                                </tr>
                                <tr v-if="registroDetalle.medida">
                                    <th class="fw-bold">Medida(mm): </th>
                                    <td class="text-end text-uppercase"
                                        v-text="FormatearNumeroConDecimalesMostrar(registroDetalle.medida)"></td>
                                </tr>
                                <tr v-if="registroDetalle.cantidad_alistada">
                                    <th class="fw-bold">Cantidad: </th>
                                    <td class="text-end text-uppercase"
                                        v-text="FormatearNumeroConDecimalesMostrar(registroDetalle.cantidad_alistada)">
                                    </td>
                                </tr>
                                <tr v-if="registroDetalle.metros_lineales">
                                    <th class="fw-bold">Metros Lineales: </th>
                                    <td class="text-end text-uppercase"
                                        v-text="FormatearNumeroConDecimalesMostrar(registroDetalle.metros_lineales)"></td>
                                </tr>
                                <tr v-if="registroDetalle.m2_total">
                                    <th class="fw-bold">M2 TOTAL: </th>
                                    <td class="text-end text-uppercase"
                                        v-text="FormatearNumeroConDecimalesMostrar(registroDetalle.m2_total)"></td>
                                </tr>
                                <tr v-if="registroDetalle.kg_total">
                                    <th class="fw-bold">KG TOTAL: </th>
                                    <td class="text-end text-uppercase"
                                        v-text="FormatearNumeroConDecimalesMostrar(registroDetalle.kg_total)"></td>
                                </tr>
                                <tr v-if="registroDetalle.observaciones">
                                    <th class="fw-bold">Observaciones: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.observaciones"></td>
                                </tr>
                                <tr v-if="registroDetalle.codigo_sap">
                                    <th class="fw-bold">Código SAP: </th>
                                    <td class="text-end text-uppercase" v-text="registroDetalle.codigo_sap"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="offcanvas-footer border-top">
                    <div class=" p-2">
                        <button class="btn btn-light w-100" data-bs-dismiss="offcanvas"
                            aria-label="Close">Cerrar</button>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_importar_planos" tabindex="-1" role="dialog"
                aria-labelledby="modal_importar_planos" aria-hidden="true" style="width: 100% !important; ">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title">Importar Planos</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <input type="file" id="file_archivo_plano" name="file_archivo"
                                class="dropify form-control" data-default-file accept=".xls,.xlsx,.xlsm" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success btn-sm" @click="ImportarPlano()">Subir</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_importar_planos" tabindex="-1" role="dialog"
                aria-labelledby="modal_importar_planos" aria-hidden="true" style="width: 100% !important; ">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title">Importar Planos</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <input type="file" id="file_archivo_plano" name="file_archivo"
                                class="dropify form-control" data-default-file accept=".xls,.xlsx,.xlsm" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success btn-sm" @click="ImportarPlano()">Subir</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_plano" tabindex="-1" role="dialog" aria-labelledby="modal_plano"
                aria-hidden="true" style="width: 100% !important; ">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title">Plano</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img id="img_plano" :src="url_plano" alt="Plano" class="img-fluid">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_generar_orden_corte" tabindex="-1" role="dialog"
                aria-labelledby="modal_generar_orden_corte" aria-hidden="true" style="width: 100% !important; ">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title">Orden Corte</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <h6 class="fs-14">Seleccione cómo desea generar la orden de corte:</h6>
                            <div class="d-flex mb-3">
                                <div class="flex-grow-1">
                                    <p class="text-muted mb-0">Puede generar la orden de corte a partir de una orden de
                                        pintura existente o directamente si la pintura no es necesaria o ya ha sido
                                        realizada.</p>
                                </div>
                            </div>
                            <div clas="row">
                                <div class="col-12 mb-3">
                                    {{-- <ul class="nav nav-pills nav-justified card-footer-tabs" role="tablist">
                                    <li class="nav-item border rounded me-2" :class="conOrdenPintura == true ? 'active' : ''" @click="CambiarTabOrdenCorte(true)" role="presentation">
                                        <a class="nav-link" :class="conOrdenPintura == true ? 'active' : ''" data-bs-toggle="tab" href="#bottomtabs-home" role="tab" aria-selected="true">
                                            Con Orden Pintura
                                        </a>
                                    </li>
                                    <li class="nav-item border rounded" :class="conOrdenPintura == false ? 'active' : ''" @click="CambiarTabOrdenCorte(false)" role="presentation">
                                        <a class="nav-link"  :class="conOrdenPintura == false ? 'active' : ''" data-bs-toggle="tab" href="#bottomtabs-profile" role="tab" aria-selected="false" tabindex="-1">
                                            Sin Orden Pintura
                                        </a>
                                    </li>
                                </ul> --}}
                                    <ul class="nav nav-pills nav-justified card-footer-tabs" role="tablist">
                                        <li class="nav-item border rounded me-2" @click="CambiarTabOrdenCorte(true)"
                                            role="presentation">
                                            <a class="nav-link" :class="{ active: conOrdenPintura == true }"
                                                data-bs-toggle="tab" href="#bottomtabs-home" role="tab"
                                                aria-selected="true">
                                                Con Orden Pintura
                                            </a>
                                        </li>
                                        <li class="nav-item border rounded" @click="CambiarTabOrdenCorte(false)"
                                            role="presentation">
                                            <a class="nav-link" :class="{ active: conOrdenPintura == false }"
                                                data-bs-toggle="tab" href="#bottomtabs-profile" role="tab"
                                                aria-selected="false">
                                                Sin Orden Pintura
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4 px-2 mb-3">
                                    <label class="label-control">Radicado</label>
                                    <input type="text" placeholder="Radicado" class="form-control"
                                        id="txt_radicado_orden_corte" @keyup.enter="FiltrarRadicadosOrdenCorte()">
                                </div>
                                <div class="col-8 pe-2 ps-0 mb-3">
                                    <label class="label-control">Obra</label>
                                    <div class="row">
                                        <div class="col-10 pe-0">
                                            <select id="sel_obra_orden_corte" class="form-control"
                                                @keyup.enter="FiltrarRadicadosOrdenCorte()">
                                                <option value="0">Todos</option>
                                                <option :value="item.id_radicado" v-for="item in radicados_filtro"
                                                    v-text="item.consecutivo_radicado +' - '+item.nombre_obra">-- nombre
                                                    obra --</option>
                                            </select>
                                        </div>
                                        <div class="col-2 px-1 d-flex justify-content-center">
                                            <button type="button" class="btn btn-primary px-1"
                                                @click="FiltrarRadicadosOrdenCorte()">
                                                <i class="ri-search-line mx-2 align-bottom"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="max-height-class">
                                <div class="row" v-if="conOrdenPintura">
                                    <div class="col-12">
                                        <div class="accordion custom-accordionwithicon" id="accordionWithicon">
                                            <div class="accordion" id="accordionWithicon">
                                                <div class="accordion-item shadow"
                                                    v-for="item in ordenes_pintura_con_radicados">
                                                    <!-- Encabezado del grupo -->
                                                    <h2 class="accordion-header alert-light alert-border-left">
                                                        <button class="accordion-button py-2 ps-2" type="button"
                                                            data-bs-toggle="collapse" data-bs-target="#collapse"
                                                            aria-expanded="false" aria-controls="collapse">
                                                            <div class="d-flex flex-wrap align-items-center w-100 gap-3">
                                                                <div class="ms-1">
                                                                    <div class="form-check mt-1 ms-2">
                                                                        <input type="checkbox" id="Checkbox"
                                                                            class="form-check-input fs-17"
                                                                            v-model="item.todos_seleccionados"
                                                                            @change="SeleccionarTodosRadicadosOrdenPintura(item)">
                                                                    </div>
                                                                </div>
                                                                <!-- Consecutivo radicado -->
                                                                <div class="mx-auto">
                                                                    <h5 class="fs-13 text-truncate mb-1 text-center text-info"
                                                                        v-text="item.consecutivo">001</h5>
                                                                    <p class="text-muted mb-0 text-center">Consecutivo</p>
                                                                </div>
                                                                <!-- Fecha -->
                                                                <div class="mx-auto">
                                                                    <h5 class="fs-13 text-truncate mb-1 text-center"
                                                                        v-text="convertirFecha(item.fecha)">19 May 2025
                                                                    </h5>
                                                                    <p class="text-muted mb-0 text-center">Fecha</p>
                                                                </div>
                                                                <!-- Nombre -->
                                                                <div class="mx-auto">
                                                                    <h5 class="fs-13 text-truncate mb-1 text-center"
                                                                        v-text="item.nombre_elaboro">ADMINISTRADOR SODEKER
                                                                    </h5>
                                                                    <p class="text-muted mb-0 text-center">Elaboro</p>
                                                                </div>
                                                            </div>
                                                        </button>
                                                    </h2>
                                                    <div class="accordion-collapse collapse show" id="collapse2"
                                                        aria-labelledby="headingOne" data-bs-parent="#accordionWithicon">
                                                        <div class="accordion-body p-2">
                                                            <div class="row border-bottom card-radicado mx-2">
                                                                <div
                                                                    class="col-4 align-items-center text-center pb-1 px-1">
                                                                    <div class="row">
                                                                        <div
                                                                            class="col-2 d-flex align-items-center justify-content-center">
                                                                        </div>
                                                                        <div class="col-10">
                                                                            <h4 class="fs-13 my-1">Radicado</h4>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-8 align-items-center text-center pb-1">
                                                                    <h4 class="fs-13 my-1 ">Obra</h4>
                                                                </div>
                                                            </div>
                                                            <div class="row border-bottom card-radicado mx-2 px-0"
                                                                v-for="radicado in item.radicados">
                                                                <div class="col-4 align-items-center text-center p-1 my-1">
                                                                    <div class="row">
                                                                        <div
                                                                            class="col-2 d-flex align-items-center justify-content-center">
                                                                            <div class="form-check ms-2">
                                                                                <input type="checkbox" id="Checkbox"
                                                                                    class="form-check-input fs-17"
                                                                                    v-model="radicado.seleccionado"
                                                                                    @change="SeleccionarRadicadoOrdenPintura(radicado)">
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-10 d-flex align-items-center justify-content-center"
                                                                            @click="MostrarDetallesOrdenPintura(item.id)"
                                                                            style="cursor: pointer;">
                                                                            <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                                                v-text="radicado.consecutivo"></h5>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-8 px-1 d-flex align-items-center justify-content-center"
                                                                    @click="MostrarDetallesOrdenPintura(item.id)"
                                                                    style="cursor: pointer;">
                                                                    <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                                        v-text="radicado.nombre_obra"></p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="!conOrdenPintura">
                                    <div class="row border-bottom card-radicado mx-2">
                                        <div class="col-4 align-items-center text-center pb-1 px-1">
                                            <div class="row">
                                                <div class="col-2 d-flex align-items-center justify-content-center">
                                                    <div class="form-check mt-1 ms-2">
                                                        <input type="checkbox" id="Checkbox"
                                                            class="form-check-input fs-17"
                                                            @change="SeleccionarTodosRadicadosOrdenCorte()"
                                                            v-model="todos_seleccionados_orden_corte">
                                                    </div>
                                                </div>
                                                <div class="col-10">
                                                    <h4 class="fs-13 my-1">Radicado</h4>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-8 align-items-center text-center pb-1">
                                            <h4 class="fs-13 my-1 ">Obra</h4>
                                        </div>
                                    </div>
                                    <div class="row border-bottom card-radicado mx-2 px-0"
                                        v-for="item in radicados_orden_corte">
                                        <div class="col-4 align-items-center text-center p-1 my-1">
                                            <div class="row">
                                                <div class="col-2 d-flex align-items-center justify-content-center">
                                                    <div class="form-check ms-2">
                                                        <input type="checkbox" id="Checkbox"
                                                            class="form-check-input fs-17" v-model="item.seleccionado"
                                                            @change="SeleccionarRadicadoOrdenCorte(item)">
                                                    </div>
                                                </div>
                                                <div class="col-10 d-flex align-items-center justify-content-center"
                                                    @click="MostrarAdjuntosCompras(item.id_radicado)"
                                                    style="cursor:pointer;">
                                                    <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                        v-text="item.consecutivo_radicado"></h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-8 px-1 d-flex align-items-center justify-content-center"
                                            @click="MostrarAdjuntosCompras(item.id_radicado)" style="cursor:pointer;">
                                            <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                                v-text="item.nombre_obra"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border border-top p-3">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success btn-sm"
                                @click="GenerarOrdenCorteRadicados()">Generar Orden Corte</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="modal_importar_requerimiento_pinturas" tabindex="-1" role="dialog"
                aria-labelledby="modal_importar_requerimiento_pinturas" aria-hidden="true"
                style="width: 100% !important; ">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title">Importar</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <input type="file" id="file_archivo_requerimiento" name="file_archivo_requerimiento"
                                class="dropify form-control" data-default-file accept=".xls,.xlsx,.xlsm" />
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancelar</button>
                            <button type="button" class="btn btn-success btn-sm"
                                @click="ImportarRequerimientosAluminio()">Subir</button>
                        </div>
                    </div>
                </div>
            </div>
            <div id="vista-crecion" style="display: none;">
                <div class="row" id="barraSuperior">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center">
                                <a style="cursor: pointer" @click="Volver()" v-show="btnMostrar == 'Ver'"><i
                                        class="ri ri-arrow-left-s-line fs-20"></i></a>
                                <h4 class="mb-2 mt-2 ms-2">Control Producto Terminado Planta Pintura</h4>
                            </div>
                            <div class="page-title-right d-flex align-items-center">
                                <button class="btn btn-sm btn-danger d-flex align-items-center me-2"
                                    v-if="btnMostrar != 'Ver'" @click="Volver()"><i
                                        class="ri-close-circle-line"></i>&nbsp;Cancelar</button>
                                <button class="btn btn-sm btn-success" @click="GuardarControlPintura()"
                                    v-show="btnMostrar == 'Nuevo'" :disabled="guardando"><i
                                        class="fas fa-save"></i>&nbsp;Guardar</button>
                                <button class="btn btn-sm btn-success" @click="ActualizarControlPintura()"
                                    v-show="btnMostrar == 'Editar'" :disabled="guardando"><i
                                        class="fas fa-save"></i>&nbsp;Actualizar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-1">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-3 align-content-center">
                                <div class="row">
                                    <div class="col-xl-5 col-7">
                                        <h6 class="mb-0">Consecutivo No:</h6>
                                    </div>
                                    <div class="col-7">
                                        <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                            v-text="registro.consecutivo"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 align-content-center">
                                <div class="row">
                                    <div class="col-xl-3 col-4">
                                        <h6 class="mb-0">Fecha:</h6>
                                    </div>
                                    <div class="col-9">
                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                            v-text="convertirFecha(registro.fecha)"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 align-content-center">
                                <div class="row">
                                    <div class="col-xl-3 col-4">
                                        <h6 class="mb-0">Hora:</h6>
                                    </div>
                                    <div class="col-9">
                                        <p class="text-muted text-truncate fs-12  mb-0 text-uppercase px-0"
                                            v-text="convertirHora(registro.hora)"></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-3 align-content-center">
                                <div class="row">
                                    <div class="col-xl-3 col-5">
                                        <h6 class="mb-0">Elaboro:</h6>
                                    </div>
                                    <div class="col-9">
                                        <p class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0"
                                            v-text="registro.nombre_elaboro"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header border-bottom-dashed">
                        <div class="d-flex align-items-center">
                            <h3 class="card-title mb-0 flex-grow-1" v-show="tipoUser != 'supervisor_pintura'">Detalles
                            </h3>
                            <div class="d-flex justify-content-between align-items-center"
                                v-if="tipoUser == 'supervisor_pintura'">
                                <button type="button" @click="CambiarNavDetallesOrden('recibe_pintura')"
                                    :class="['btn rounded-pill btn-light waves-effect me-1',
                                    { activeBtnFinalizado: navDetallesOrden == 'recibe_pintura' }]">
                                    Recibir Para Pintar
                                    <span class="badge bg-danger ms-1">@{{ totalRecibirParaPintar }}</span>
                                </button>

                                <button type="button" @click="CambiarNavDetallesOrden('en_pintura')"
                                    :class="['btn rounded-pill btn-light waves-effect',
                                    { activeBtnFinalizado: navDetallesOrden == 'en_pintura' }]">
                                    Enviar Pintadas
                                    <span class="badge bg-danger ms-1">@{{ totalEnviarPintadas }}</span>
                                </button>
                            </div>
                            <div class="flex-shrink-0 ms-auto">
                                <div class="d-flex gap-2 flex-wrap">
                                    <button class="btn btn-sm btn-soft-danger d-flex align-items-center"
                                        v-if="btnMostrar != 'Ver' && registro.estado == 1 && tipoUser != 'pintura' && tipoUser != 'supervisor_pintura' && totalSeleccionadoDetalles > 0"
                                        @click="EliminarDetallesSeleccionados()"><i
                                            class="ri-delete-bin-6-line"></i>&nbsp;Eliminar <span
                                            class="badge bg-danger ms-2">@{{ totalSeleccionadoDetalles }}</span></button>
                                    <button class="btn btn-sm btn-success" @click="AbrirModalRadicados()"
                                        v-show="btnMostrar != 'Ver'"><i class="fas fa-plus"></i>&nbsp;Agregar</button>
                                    <button class="btn btn-sm btn-success d-flex align-items-center"
                                        v-if="btnMostrar == 'Ver' && lineasPendientesLote.length > 0"
                                        @click="RecibirTodaLaOrden()">
                                        <i :class="(navDetallesOrden == 'en_pintura' && tipoUser == 'supervisor_pintura') ?
                                        'ri-send-plane-fill' : 'ri-check-fill'"
                                            class="fs-15"></i>
                                        &nbsp;@{{ (tipoUser === 'supervisor_pintura' && navDetallesOrden === 'en_pintura') ? 'Enviar Todo' : 'Recibir Todo' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body px-1 pt-0">
                        <div id="tabla-responsive" class="table-responsive">
                            <div id="tabla-detalles-pintura" style="white-space: nowrap; min-width: 2000px !important;">
                                <div class="row border-bottom mx-1 px-0">
                                    <div class="col-2 mt-2 pb-2 pt-2 align-items-center sticky-column" style="left: 0">
                                        <div class="row">
                                            <div class="col-2"
                                                v-if="registro.estado == 1 && btnMostrar != 'Ver' && tipoUser != 'pintura' && tipoUser != 'supervisor_pintura'">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox"
                                                        v-model="todos_detalles_seleccionado"
                                                        @change="SeleccionarTodosDetalles()">
                                                </div>
                                            </div>
                                            <div class="px-0 text-center"
                                                :class="registro.estado == 1 && btnMostrar != 'Ver' && tipoUser != 'pintura' &&
                                                    tipoUser != 'supervisor_pintura' ? 'col-3 align-items-center' :
                                                    'col-4'">
                                                <h6>Cod. Orden</h6>
                                            </div>
                                            <div
                                                :class="registro.estado == 1 && btnMostrar != 'Ver' && tipoUser != 'pintura' &&
                                                    tipoUser != 'supervisor_pintura' ? 'col-7' : 'col-8'">
                                                <h6>Radicado</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-4">
                                                <h6 class="text-center">Referencia</h6>
                                            </div>
                                            <div class="col-3">
                                                <h6 class="text-center">Sistema</h6>
                                            </div>
                                            <div class="col-5">
                                                <h6 class="text-center">Acabado Inicial</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 mt-2 px-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-5 px-1">
                                                <h6 class="text-center">Acabado Requerido</h6>
                                            </div>
                                            <div :class="btnMostrar == 'Ver' ? 'col-3' : 'col-4'">
                                                <h6 class="text-center">Medida(mm)</h6>
                                            </div>
                                            <div :class="btnMostrar == 'Ver' ? 'col-2' : 'col-3'"
                                                v-show="navDetallesOrden != 'en_pintura'">
                                                <h6 class="text-center">Cantidad</h6>
                                            </div>
                                            <div class="col-2"
                                                v-show="btnMostrar == 'Ver' && navDetallesOrden != 'en_pintura'">
                                                <h6 class="text-center">Pendiente</h6>
                                            </div>
                                            <div class="col-4" v-show="navDetallesOrden == 'en_pintura'">
                                                <h6 class="text-center">Cantidad En Pintura</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-4 px-1">
                                                <h6 class="text-center">Metros Lineales</h6>
                                            </div>
                                            <div class="col-4">
                                                <h6 class="text-center">M2 TOTAL</h6>
                                            </div>
                                            <div class="col-4">
                                                <h6 class="text-center">KG TOTAL</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center mt-2 py-2 ps-1" v-show="btnMostrar != 'Ver'">
                                        <h6>Observaciones</h6>
                                    </div>
                                    <div class="col-2 align-items-center text-center mt-2 py-2 px-2">
                                        <div class="row">
                                            <div class="col-7 px-1">
                                                <h6>Código SAP</h6>
                                            </div>
                                            <div class="col-4">
                                                <h6 v-show="btnMostrar != 'Ver'">Acciones</h6>
                                                <h6 v-show="btnMostrar == 'Ver'">Estado</h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center mt-2 py-2 text-center"
                                        v-show="btnMostrar == 'Ver'">
                                        <h6>Acciones</h6>
                                    </div>
                                </div>
                                <div class="row border-bottom card-radicado mx-1 px-0"
                                    v-for="(item,index) in control_pintura_lines">
                                    <div class="col-2 sticky-column py-2 mb-1" style="left: 0">
                                        <div class="row">
                                            <div class="col-2 d-flex align-items-center"
                                                v-if="registro.estado == 1 && btnMostrar != 'Ver' && tipoUser != 'pintura' && tipoUser != 'supervisor_pintura'">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox"
                                                        v-model="item.seleccionado" @change="SeleccionarDetalle()">
                                                </div>
                                            </div>
                                            <div class="px-0 "
                                                :class="registro.estado == 1 && btnMostrar != 'Ver' && tipoUser != 'pintura' &&
                                                    tipoUser != 'supervisor_pintura' ? 'col-3 align-items-center' :
                                                    'col-4'">
                                                <input type="text"
                                                    class="form-control form-control-sm text-center mt-1 text-uppercase"
                                                    v-model="item.codigo_orden" v-show="btnMostrar != 'Ver'">
                                                <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.codigo_orden" v-show="btnMostrar == 'Ver'"></p>
                                            </div>
                                            <div
                                                :class="registro.estado == 1 && btnMostrar != 'Ver' && tipoUser != 'pintura' &&
                                                    tipoUser != 'supervisor_pintura' ? 'col-7' : 'col-8'">
                                                <div class="d-flex flex-grow-1 overflow-hidden">
                                                    <div>
                                                        <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                            style="cursor: pointer" v-text="item.consecutivo_radicado"
                                                            @click="(item.estado_pintura == 2 && tipoUser == 'supervisor_pintura')|| (item.estado_almacen == 2 && tipoUser == 'almacen_aluminio') ? AbrirCanvasControlPintura(item.id) : null">
                                                            -- consecutivo radicado --</h5>
                                                        <p id="obra"
                                                            class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                            v-text="item.nombre_obra">-- nombre obra --</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-4 px-1">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.referencia_perfil" style="cursor:pointer;"
                                                    v-if="item.id_requerimiento_aluminio_perfil != 286 || btnMostrar == 'Ver'">
                                                </p>
                                                <div v-if="btnMostrar != 'Ver' && item.id_requerimiento_aluminio_perfil == 286">
                                                    <select class="form-control select2Detalle"
                                                        :id="'sel_referencia_perfil' + index">
                                                        <option v-for="referencia in item.referencias_perfiles"
                                                            :value="referencia.id" v-text="referencia.codigo"></option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-3 px-1">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.sistema"></p>
                                            </div>
                                            <div class="col-5 px-1 text-center">
                                                <select class="form-control select2Detalle"
                                                    :id="'sel_acabdo_inicial' + index" v-if="btnMostrar != 'Ver'">
                                                    <option v-for="acabado in acabados" :value="acabado.id"
                                                        v-text="acabado.nombre_acabado"></option>
                                                </select>
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.acabado_inicial" v-show="btnMostrar == 'Ver'"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 align-items-center py-2 px-2">
                                        <div class="row">
                                            <div class="col-5 px-1">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.acabado_requerido"></p>
                                            </div>
                                            <div :class="btnMostrar == 'Ver' ? 'col-3' : 'col-4'" class="px-2">
                                                <input type="text"
                                                    class="form-control form-control-sm text-center mt-1 px-1"
                                                    v-model="item.medida" @input="CalcularMetrosLineales(index)"
                                                    v-show="btnMostrar != 'Ver'">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.medida" v-show="btnMostrar == 'Ver'"></p>
                                            </div>
                                            <div :class="btnMostrar == 'Ver' ? 'col-2' : 'col-3'" class="px-2"
                                                v-show="navDetallesOrden != 'en_pintura'">
                                                <input type="text"
                                                    class="form-control form-control-sm text-center mt-1 px-1"
                                                    v-model="item.cantidad_alistada"
                                                    @input="CalcularMetrosLineales(index)" v-show="btnMostrar != 'Ver'">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.cantidad_alistada" v-show="btnMostrar == 'Ver'"></p>
                                            </div>
                                            <div class="col-2 px-2"
                                                v-show="btnMostrar == 'Ver' && navDetallesOrden != 'en_pintura'">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="cantidadMostrar(item)"></p>
                                            </div>
                                            <div class="col-4 px-2" v-show="navDetallesOrden == 'en_pintura'">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.total_recibe_pintura - item.total_entregado_pintura"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 align-items-center py-2">
                                        <div class="row">
                                            <div class="col-4 px-1">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.metros_lineales"></p>
                                            </div>
                                            <div class="col-4 px-1">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.m2_total"></p>
                                            </div>
                                            <div class="col-4 px-1">
                                                <p class="text-muted text-center text-truncate fs-12 mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.kg_total"></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 align-items-center py-2 ps-1" v-show="btnMostrar != 'Ver'">
                                        <input type="text"
                                            class="form-control form-control-sm text-center mt-1 text-uppercase"
                                            v-model="item.observaciones" v-show="btnMostrar != 'Ver'">
                                    </div>
                                    <div class="col-2 align-items-center text-center py-2 px-2">
                                        <div class="row">
                                            <div class="col-7 px-1">
                                                <p class="text-muted text-truncate fs-12 text-center mt-2 mb-0 text-uppercase px-0"
                                                    v-text="item.codigo_sap"></p>
                                            </div>
                                            <div class="col-4 ">
                                                <button class="btn btn-soft-success btn-sm mt-1" title="Duplicar"
                                                    v-show="btnMostrar != 'Ver'"
                                                    @click="DuplicarReferenciaOrden(index)"><i
                                                        class="ri-checkbox-multiple-blank-line"></i></button>
                                                <button class="btn btn-soft-danger btn-sm mt-1" title="Eliminar"
                                                    @click="EliminarControlDetallado(index)"
                                                    v-show="btnMostrar != 'Ver'"><i
                                                        class="ri-delete-bin-6-line"></i></button>
                                                <span v-show="btnMostrar == 'Ver'" class="badge border mt-2 mb-0"
                                                    :class="estadosActividadClass[!item.estado_recibe_pintura ? 'creado' : item
                                                        .estado_recibe_pintura == 1 ? 'en_proceso' : 'finalizado']"
                                                    title="Recibe Pintura">RP</span>
                                                <span v-show="btnMostrar == 'Ver'" class="badge border mt-2 mb-0"
                                                    :class="estadosActividadClass[!item.estado_pintura ? 'creado' : item
                                                        .estado_pintura == 1 ? 'en_proceso' : 'finalizado']"
                                                    title="En Pintura">PT</span>
                                                <span v-show="btnMostrar == 'Ver'" class="badge border mt-2 mb-0"
                                                    :class="estadosActividadClass[!item.estado_almacen ? 'creado' : item
                                                        .estado_almacen == 1 ? 'en_proceso' : 'finalizado']"
                                                    title="Almacen">AL</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-1 text-center px-0 py-2" v-show="btnMostrar == 'Ver'">
                                        <button class="btn btn-soft-danger btn-sm mt-0 me-1"
                                            @click="AbrirCanvasControlPintura(item.id)"
                                            v-show="(tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != 2 && navDetallesOrden == 'recibe_pintura') ||
                                                (tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 &&
                                                (item.estado_pintura == 1 || item.estado_pintura == 2) &&
                                                (item.total_entregado_pintura - item.total_entregado_almacen != 0)) ||
                                                (tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != null && item.estado_pintura != 2 && navDetallesOrden == 'en_pintura'  && item.total_recibe_pintura - item.total_entregado_pintura != 0 )">

                                            <i :class="navDetallesOrden === 'en_pintura' ? 'bx bxs-color-fill' : 'ri-close-fill'"
                                                class="fs-15"></i>
                                        </button>


                                        <button class="btn btn-soft-success btn-sm mt-0"
                                            @click="RecibirTodaLaCantida(item)"
                                            v-show="(tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != 2 && navDetallesOrden == 'recibe_pintura') ||
                                                (tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 &&
                                                (item.estado_pintura == 1 || item.estado_pintura == 2) &&
                                                (item.total_entregado_pintura - item.total_entregado_almacen != 0)) ||
                                                (tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != null && item.estado_pintura != 2 && navDetallesOrden == 'en_pintura' && item.total_recibe_pintura - item.total_entregado_pintura != 0 )">
                                            <i :class="(navDetallesOrden === 'en_pintura' && tipoUser === 'supervisor_pintura') ?
                                            'ri-send-plane-fill' : 'ri-check-fill'"
                                                class="fs-15"></i>
                                        </button>

                                    </div>
                                </div>
                                <div class="row bg-light mx-1 " v-show="navDetallesOrden != 'en_pintura'">
                                    <div class="col-4 mt-2 pt-2 align-items-center"></div>
                                    <div class="col-3 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-5">
                                                <h6 class="text-center">TOTAL:</h6>
                                            </div>
                                            <div :class="btnMostrar == 'Ver' ? 'col-3' : 'col-4'">
                                                <h6 class="text-center"
                                                    v-text="CalcularTotal('medida','control_pintura_lines')"></h6>
                                            </div>
                                            <div :class="btnMostrar == 'Ver' ? 'col-2' : 'col-3'">
                                                <h6 class="text-center"
                                                    v-text="CalcularTotal('cantidad_alistada','control_pintura_lines')">
                                                </h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 mt-2 pb-2 pt-2 align-items-center">
                                        <div class="row">
                                            <div class="col-4">
                                                <h6 class="text-center"
                                                    v-text="CalcularTotal('metros_lineales','control_pintura_lines')"></h6>
                                            </div>
                                            <div class="col-4">
                                                <h6 class="text-center"
                                                    v-text="CalcularTotal('m2_total','control_pintura_lines')"></h6>
                                            </div>
                                            <div class="col-4">
                                                <h6 class="text-center"
                                                    v-text="CalcularTotal('kg_total','control_pintura_lines')"></h6>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-3 mt-2 pb-2 pt-2 align-items-center">
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="align-items-center justify-content-between row text-center text-sm-start">
                            <div class="col-sm d-flex">
                                <div class="text-muted">
                                    Mostrando <span class="fw-semibold" v-text="control_pintura_lines.length"></span>
                                    Resultados
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="vista-principal-pc" v-if="!isMobile">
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
                        <div class="col-7 px-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <ul role="tablist" class="nav nav-tabs nav-tabs-custom nav-success mb-0 flex-grow-1">
                                    <li role="presentation" class="nav-item">
                                        <a id="todos" data-bs-toggle="tab" href="#hometodos" role="tab"
                                            aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                            @click="CambiarNav('todos')" :class="{ 'active': estadoActivo == 'todos' }">
                                            <i class="ri-apps-2-line me-1 align-bottom"></i>&nbsp;Todos &nbsp;
                                            <span
                                                class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                v-text="control_pintura_agrupadoold.length"></span>
                                        </a>
                                    </li>
                                    <li role="presentation" class="nav-item">
                                        <a id="creado" data-bs-toggle="tab" href="#home1creado" role="tab"
                                            aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                            @click="CambiarNav('creado')" :class="{ 'active': estadoActivo == 'creado' }">
                                            <i class="ri-add-circle-line me-1 align-bottom"></i>&nbsp;Creado &nbsp;
                                            <span
                                                class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                v-text="control_pintura_agrupadoold.filter((item) => item.estado == 1).length"></span>
                                        </a>
                                    </li>
                                    <li role="presentation" class="nav-item">
                                        <a id="en-curso" data-bs-toggle="tab" href="#home2en-proceso" role="tab"
                                            aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                            @click="CambiarNav('en_proceso')"
                                            :class="{ 'active': estadoActivo == 'en_proceso' }">
                                            <i class="ri-time-line me-1 align-bottom"></i>&nbsp;En Proceso &nbsp;
                                            <span
                                                class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                v-text="control_pintura_agrupadoold.filter((item) => item.estado == 2).length"></span>
                                        </a>
                                    </li>
                                    <li role="presentation" class="nav-item">
                                        <a id="finalizado" data-bs-toggle="tab" href="#home3finalizado" role="tab"
                                            aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                            @click="CambiarNav('finalizado')"
                                            :class="{ 'active': estadoActivo == 'finalizado' }">
                                            <i class="ri-checkbox-circle-line me-1 align-bottom"></i>&nbsp;Finalizado
                                            &nbsp;
                                            <span
                                                class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"
                                                v-text="control_pintura_agrupadoold.filter((item) => item.estado == 3).length"></span>
                                        </a>
                                    </li>
                                    <li role="presentation" class="nav-item"
                                        v-if="tipoUser == 'almacen_aluminio' || tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'compras'">
                                        <a id="corte" data-bs-toggle="tab" href="#home3sinPintura" role="tab"
                                            aria-selected="false" tabindex="-1" class="nav-link All py-3"
                                            @click="CambiarNav('corte')" :class="{ 'active': estadoActivo == 'corte' }">
                                            <i class="ri-scissors-cut-line me-1 align-bottom"></i>&nbsp;Corte &nbsp;
                                            <span
                                                class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1"></span>
                                        </a>
                                    </li>
                                    {{-- <li role="presentation" class="nav-item" v-show="tipoUser != 'pintura' && tipoUser != 'supervisor_pintura'">
                                    <a id="borrador" data-bs-toggle="tab" href="#home4Borrador" role="tab" aria-selected="false" tabindex="-1" class="nav-link All py-3" @click="CambiarNav('borrador')" :class="{ 'active': estadoActivo == 'borrador' }">
                                        <i class="ri-indeterminate-circle-line me-1 align-bottom"></i>&nbsp;Borrador &nbsp;
                                        <span class="badge bg-soft-danger bg-danger-subtle text-danger align-middle rounded-pill ms-1" v-text="control_pintura_agrupadoold.filter((item) => item.estado == 4).length"></span>
                                    </a>
                                </li> --}}
                                </ul>
                            </div>
                        </div>
                        <div class="col-5 px-0">
                            <div class="row">
                                <div class="col-6 py-3 px-0 d-flex align-items-center">
                                    <p
                                        class="text-muted text-truncate fs-12 mb-0 text-uppercase px-0 d-flex align-items-center">
                                        <i class="ri-file-upload-line fs-13"></i>&nbsp;Ultima Actualización:
                                        @{{ formatearFecha(fecha_ultima_actualizacion) }}</p>
                                </div>
                                <div
                                    class="col-6 py-2 mt-1 ps-0 d-flex align-items-center justify-content-center flex-wrap">
                                    <div class="btn-group shadow me-2">
                                        <button type="button" class="btn btn-sm btn-primary shadow-none"
                                            @click="MostrarFiltros()"><i
                                                class=" ri-filter-line me-1 align-bottom"></i></button>
                                        <button type="button"
                                            class="btn btn-sm btn-primary shadow-none dropdown-toggle dropdown-toggle-split"
                                            data-bs-toggle="dropdown" aria-haspopup="true"
                                            aria-expanded="false"></button>
                                        <div class="dropdown-menu">
                                            <a class="dropdown-item d-flex align-items-center"
                                                @click="GeneraExcelControlPinturaMultiple()" style="cursor: pointer;">
                                                <i class="ri-file-excel-2-line me-1 fs-15"></i>&nbsp;@{{ estadoActivo == 'corte' ? 'Generar Excel Corte' : 'Generar Excel Pintura' }}
                                            </a>
                                            <a class="dropdown-item d-flex align-items-center"
                                                @click="descargarPDFMultiple()" style="cursor: pointer;"
                                                v-if="estadoActivo != 'corte'">
                                                <i class="ri-file-pdf-line fs-15"></i>&nbsp;Generar PDF Pintura
                                            </a>
                                            {{-- <a class="dropdown-item d-flex align-items-center" @click="GenerarOrdenCorteMultiple()" style="cursor: pointer;" v-if="tipoUser != 'pintura' && tipoUser != 'supervisor_pintura'" >
                                            <i class="ri-scissors-cut-line fs-15"></i>&nbsp;Generar Orden Corte
                                        </a> --}}
                                        </div>
                                    </div>
                                    <button class="btn btn-sm btn-info me-2 d-flex align-items-center"
                                        @click="AbrirModalImportarRequerimientosAluminio()"
                                        v-if="tipoUser != 'pintura' && tipoUser != 'supervisor_pintura' && tipoUser != 'direccionCalidad'">
                                        <i class="ri-file-upload-line"></i>&nbsp;Importar
                                    </button>
                                    {{-- <button class="btn btn-sm btn-success d-flex align-items-center" @click="NuevoControlPintura()" v-if="tipoUser == 'almacen_aluminio' || tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'compras'">
                                    <i class="fas fa-plus"></i>&nbsp;Nuevo
                                </button> --}}
                                    <div class="btn-group shadow" role="group"
                                        aria-label="Button group with nested dropdown"
                                        v-if="tipoUser == 'almacen_aluminio' || tipoUser == 'admin' || tipoUser == 'asistenteproduccion' || tipoUser == 'compras'">
                                        <div class="btn-group" role="group">
                                            <button id="btnGroupDrop1" type="button"
                                                class="btn btn-sm btn-success waves-effect waves-light shadow-none dropdown-toggle d-flex align-items-center"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                Nuevo
                                            </button>
                                            <ul class="dropdown-menu" aria-labelledby="btnGroupDrop1" style="">
                                                <li><a class="dropdown-item" @click="NuevoControlPintura()"
                                                        style="cursor: pointer;">Orden Pintura</a></li>
                                                <li><a class="dropdown-item" style="cursor: pointer;"
                                                        @click="AbrirModalGenerarOrdenCorte()">Orden Corte</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
                    <div class="row">
                        <div class="col">
                            <label class="label-control">Cod radicado</label>
                            <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                placeholder="Código radicado" @keyup.enter="FiltrarOrdenesPintura()">
                        </div>
                        <div class="col">
                            <label class="label-control">Obra</label>
                            <select id="sel_obra" class="form-control select2" @keyup.enter="FiltrarOrdenesPintura()">
                                <option value="todos">Todos</option>
                                <option :value="item.id_radicado" v-for="item in obras"
                                    v-text="item.consecutivo + ' - ' +item.nombre_obra"></option>
                            </select>
                        </div>
                        <div class="col">
                            <label class="label-control">Acabado</label>
                            <div class="d-flex">
                                <select id="sel_acabado_requerido" class="form-control select2"
                                    @keyup.enter="FiltrarOrdenesPintura()">
                                    <option value="todos">Todos</option>
                                    <option :value="item.nombre_acabado" v-for="item in acabados"
                                        v-text="item.nombre_acabado"></option>
                                </select>
                                <button type="button" class="btn btn-primary mx-3" @click="FiltrarOrdenesPintura()">
                                    <i class=" ri-search-line me-1 align-bottom"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card" id="card-agrupado">
                    <div class="card-body px-1 pt-0">
                        <div id="tabla-control-pintura" v-show="estadoActivo != 'corte'">
                            <!-- Encabezados -->
                            <div class="row border-bottom mx-1 px-0 ">
                                <div class="col-2 mt-2 pb-2 pt-2" style="left: 0">
                                    <div class="row">
                                        <div class="col-2 d-flex align-items-center justify-content-center px-0">
                                            <div class="form-check mt-0">
                                                <input class="form-check-input check-tamano" type="checkbox"
                                                    v-model="todos_check_agrupado"
                                                    @input="SeleccionarTodosLasOrdenesPintura()">
                                            </div>
                                        </div>
                                        <div class="col-10 d-flex align-items-center">
                                            <h6 class="mb-0">Consecutivo</h6> <!-- Eliminamos margen extra del h6 -->
                                        </div>
                                    </div>
                                </div>

                                <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
                                    <h6 class="mb-0">Fecha</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2 d-flex align-items-center">
                                    <h6 class="mb-0">Hora</h6>
                                </div>
                                <div class="mt-2 pb-2 pt-2  d-flex align-items-center"
                                    :class="(tipoUser == 'almacen_aluminio' || tipoUser == 'asistenteproduccion' || tipoUser ==
                                        'admin') ? 'col-3' : 'col-4'">
                                    <h6 class="mb-0">Elaboro</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                    <h6 class="mb-0">Estado</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center">
                                    <h6 class="mb-0">Orden Corte</h6>
                                </div>
                                <div class="col-1 mt-2 pb-2 pt-2  d-flex align-items-center"
                                    v-if="tipoUser == 'almacen_aluminio' || tipoUser == 'asistenteproduccion' || tipoUser == 'admin'">
                                    <h6 class="mb-0">Acciones</h6>
                                </div>
                            </div>
                            <!-- Fila dinámica con v-for -->
                            <div class="height-class">

                                <div class="row border-bottom card-radicado mx-1 px-0"
                                    v-for="(item, index) in control_pintura_agrupado" style="cursor: pointer;"
                                    :key="item.consecutivo">
                                    <!-- Consecutivo -->
                                    <div class="col-2 sticky-column py-2">
                                        <div class="row">
                                            <div class="col-2 px-0 d-flex align-items-center justify-content-center">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox"
                                                        v-model="item.check" @input="SeleccionarOrdenPintura(item)">
                                                </div>
                                            </div>
                                            <div class="col-10 align-items-center" style="cursor: pointer;"
                                                @click="MostrarControl(item.id, 'Ver', 'pc')">
                                                <h5 class="fs-13 text-truncate my-2 text-info text-uppercase"
                                                    v-text="item.consecutivo"></h5>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Fecha -->
                                    <div class="col-2 align-items-center py-2" @click="MostrarControl(item.id,'Ver','pc')"
                                        style="cursor:pointer;">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0"
                                            v-text="convertirFecha(item.fecha)"></p>
                                    </div>
                                    <!-- Hora -->
                                    <div class="col-2 align-items-center py-2" @click="MostrarControl(item.id,'Ver','pc')"
                                        style="cursor:pointer;">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0"
                                            v-text="convertirHora(item.hora)"></p>
                                    </div>
                                    <!-- Elaboró -->
                                    <div class="align-items-center py-2"
                                        :class="(tipoUser == 'almacen_aluminio' || tipoUser == 'asistenteproduccion' ||
                                            tipoUser == 'admin') ? 'col-3' : 'col-4'"
                                        @click="MostrarControl(item.id,'Ver','pc')" style="cursor:pointer;">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0"
                                            v-text="item.nombre_elaboro"></p>
                                    </div>
                                    <!-- Estado -->
                                    <div class="col-1 align-items-center py-2"
                                        @click="MostrarControl(item.id,'Ver','pc')">
                                        <span class="badge bg-soft-info my-2 text-uppercase text-info"
                                            v-show="item.estado == 1">Creado</span>
                                        <span class="badge bg-soft-warning my-2 text-uppercase text-warning"
                                            v-show="item.estado == 2">En Proceso</span>
                                        <span class="badge bg-soft-success my-2  text-uppercase text-success"
                                            v-show="item.estado == 3">Finalizado</span>
                                        <span class="badge bg-soft-dark my-2 text-uppercase text-dark"
                                            v-show="item.estado == 4">Borrador</span>
                                    </div>
                                    <div class="col-1 d-flex align-items-center py-2"
                                        @click="MostrarControl(item.id,'Ver','pc')">
                                        <span class="text-uppercase my-2 badge bg-success"
                                            v-show="item.orden_corte == 2">Generada</span>
                                        <span class=" text-uppercase my-2 badge bg-warning"
                                            v-show="item.orden_corte == 1">Pendiente</span>
                                        <span class=" text-uppercase my-2 badge bg-light text-dark"
                                            v-show="item.orden_corte != 1 && item.orden_corte != 2">Sin Enviar</span>
                                    </div>
                                    <!-- Botones de Acción -->
                                    <div class="col-1 align-items-center py-2"
                                        v-show="tipoUser == 'almacen_aluminio' || tipoUser == 'asistenteproduccion' || tipoUser == 'admin'">
                                        <button class="btn btn-soft-success btn-sm mt-1"
                                            @click="MostrarControl(item.id,'Editar')"
                                            v-show="item.estado == 1 || item.estado == 4">
                                            <i class="ri-pencil-line"></i>
                                        </button>
                                        <button class="btn btn-soft-danger btn-sm mt-1 ms-2"
                                            @click="EliminarControlPintura(item.id)" v-show="item.estado == 1">
                                            <i class="ri-delete-bin-6-line"></i>
                                        </button>
                                        {{-- <button class="btn btn-sm btn-soft-success mt-1" v-show="item.estado == 3" @click="GenerarOrdenCorte(item.id)"><i class="ri-scissors-cut-line"></i></button> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-show="estadoActivo == 'corte'">
                            <div class="row border-bottom mx-1 px-0 ">
                                <div class="col-2 mt-2 pb-2 pt-2">
                                    <div class="row">
                                        <div class="col-2 d-flex align-items-center justify-content-center px-0">
                                            <div class="form-check mt-0">
                                                <input class="form-check-input check-tamano" type="checkbox"
                                                    v-model="todos_check_corte"
                                                    @change="SeleccionarTodosControlCorte()">
                                            </div>
                                        </div>
                                        <div class="col-10 d-flex align-items-center">
                                            <h6 class="mb-0">Consecutivo</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center">
                                    <h6 class="mb-0">Fecha Creación</h6>
                                </div>
                                <div class="col-6 mt-2 pb-2 pt-2  d-flex align-items-center">
                                    <h6 class="mb-0">Radicado</h6>
                                </div>
                                <div class="col-2 mt-2 pb-2 pt-2  d-flex align-items-center justify-content-center">
                                    <h6 class="mb-0">Orden Pintura</h6>
                                </div>
                            </div>
                            <div class="height-class">
                                <div class="row border-bottom card-radicado mx-1 px-0" v-for="item in control_corte"
                                    style="cursor: pointer;">
                                    <div class="col-2 py-2">
                                        <div class="row">
                                            <div class="col-2 px-0 d-flex align-items-center justify-content-center">
                                                <div class="form-check mt-0">
                                                    <input class="form-check-input check-tamano" type="checkbox"
                                                        v-model="item.check" @change="SeleccionarControlCorte()">
                                                </div>
                                            </div>
                                            <div class="col-10 align-items-center">
                                                <h5 class="fs-13 text-truncate my-2 text-info text-uppercase"
                                                    v-text="item.consecutivo"></h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-2 align-items-center py-2">
                                        <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0"
                                            v-text="convertirFecha(item.fecha)"></p>
                                    </div>
                                    <div class="col-6 py-2 ">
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
                                    <div class="col-2 d-flex align-items-center justify-content-center py-2">
                                        <h5 class="fs-13 text-truncate text-uppercase text-info"
                                            v-if="item.orden_pintura" v-text="item.orden_pintura" :title="item.orden_pintura"></h5>
                                        <span class="badge bg-soft-dark text-dark text-truncate  text-uppercase "
                                            v-if="!item.orden_pintura">Sin Orden Pintura</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="vista-principal-movil" v-if="isMobile">
                <div id="card-superior-detallado-movil" class="row oculto">
                    <div class="col-12 px-1">
                        <div class="card mb-1">
                            <div class="card-header ps-2 pe-4 py-1">
                                <div class="d-flex align-items-center">
                                    <a style="cursor: pointer" class="d-flex align-items-center text-muted fs-14 me-4"
                                        @click="VolverMovil()"><i
                                            class="ri ri-arrow-left-s-line fs-20"></i><span>Volver</span></a>
                                    <p class="mb-2 mt-2 mx-auto fs-14 text-muted"
                                        v-text="convertirFecha(registro.fecha)"></p>
                                    <h5 class="mb-2 mt-2 ms-auto text-info" v-text="registro.consecutivo"></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 px-1">
                        <div id="card-movil">
                            <div class="card mb-1">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 px-2">
                                            <div class="d-flex flex-wrap gap-2">
                                                <button type="button" @click="CambiarNav('creado')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect mb-2',
                                                    { activeBtnFinalizado: estadoActivo == 'creado' }]">
                                                    Creado
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1 mb-2"
                                                        v-text="control_pintura_agrupadoold.filter((item) => item.estado == 1).length"></span>
                                                </button>
                                                <button type="button" @click="CambiarNav('en_proceso')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect mb-2',
                                                    { activeBtnFinalizado: estadoActivo == 'en_proceso' }]">
                                                    En Proceso
                                                    <span class="badge bg-danger ms-1 rounded-pill my-1"
                                                        v-text="control_pintura_agrupadoold.filter((item) => item.estado == 2).length"></span>
                                                </button>
                                                <button type="button" @click="CambiarNav('finalizado')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect py-2 mb-2',
                                                    { activeBtnFinalizado: estadoActivo == 'finalizado' }]">
                                                    Finalizado
                                                </button>
                                                <button type="button" @click="CambiarNav('todos')"
                                                    :class="['btn btn-sm rounded-pill btn-light waves-effect py-2 mb-2',
                                                    { activeBtnFinalizado: estadoActivo == 'todos' }]">
                                                    Todos
                                                </button>
                                                <button
                                                    class="btn btn-sm btn-info d-flex align-items-center py-2 ms-auto mb-2"
                                                    @click="AbrirModalImportarRequerimientosAluminio()"
                                                    v-if="tipoUser != 'pintura' && tipoUser != 'supervisor_pintura' && tipoUser != 'direccionCalidad'">
                                                    <i class="ri-file-upload-line me-1"></i> Importar
                                                </button>
                                                <div class="btn-group shadow mb-2">
                                                    <button type="button" class="btn btn-sm btn-primary shadow-none"
                                                        @click="MostrarFiltros()">
                                                        <i class="ri-filter-line me-1 align-bottom"></i>
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-sm btn-primary shadow-none dropdown-toggle dropdown-toggle-split"
                                                        data-bs-toggle="dropdown" aria-haspopup="true"
                                                        aria-expanded="false"></button>
                                                    <div class="dropdown-menu">
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            @click="GeneraExcelControlPinturaMultiple()"
                                                            style="cursor: pointer;">
                                                            <i class="ri-file-excel-2-line me-1 fs-15"></i> Generar Excel Pintura
                                                        </a>
                                                        <a class="dropdown-item d-flex align-items-center"
                                                            @click="descargarPDFMultiple()" style="cursor: pointer;">
                                                            <i class="ri-file-pdf-line fs-15"></i> Generar PDF Pintura
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-1 p-3" id="filtros" v-show="mostrarFiltros">
                                <div class="row">
                                    <div class="col-5 col-md-4 mb-3">
                                        <label class="label-control">Cod radicado</label>
                                        <input type="number" id="txt_cod_rad_filtro" class="form-control"
                                            placeholder="Código radicado" @keyup.enter="FiltrarOrdenesPintura()">
                                    </div>
                                    <div class="col-7 col-md-4 mb-3">
                                        <label class="label-control">Obra</label>
                                        <select id="sel_obra" class="form-control select2"
                                            @keyup.enter="FiltrarOrdenesPintura()">
                                            <option value="todos">Todos</option>
                                            <option :value="item.id_radicado" v-for="item in obras"
                                                v-text="item.consecutivo + ' - ' +item.nombre_obra"></option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-4 mb-3">
                                        <label class="label-control">Acabado</label>
                                        <div class="d-flex">
                                            <select id="sel_acabado_requerido" class="form-control select2"
                                                @keyup.enter="FiltrarOrdenesPintura()">
                                                <option value="todos">Todos</option>
                                                <option :value="item.nombre_acabado" v-for="item in acabados"
                                                    v-text="item.nombre_acabado"></option>
                                            </select>
                                            <button type="button" class="btn btn-primary mx-3"
                                                @click="FiltrarOrdenesPintura()">
                                                <i class=" ri-search-line me-1 align-bottom"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card" id="card-agrupado-movil">
                            <div class="card-body px-1 pt-0">
                                <div id="tabla-ordenes-produccion" style="white-space: nowrap;">
                                    <div class="row border-bottom mx-0 px-0">
                                        <div class="col-3 mt-2 pt-2 align-items-center">
                                            {{-- <h6>Cons.</h6> --}}
                                            <div class="row">
                                                <div class="col-4 d-flex align-items-center justify-content-center px-0">
                                                    <div class="form-check mt-0">
                                                        <input class="form-check-input check-tamano" type="checkbox"
                                                            v-model="todos_check_agrupado"
                                                            @input="SeleccionarTodosLasOrdenesPintura()">
                                                    </div>
                                                </div>
                                                <div class="col-8 d-flex align-items-center justify-content-center">
                                                    <h6 class="mb-0">Cons.</h6> <!-- Eliminamos margen extra del h6 -->
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-3 mt-2 pt-2 align-items-center">
                                            <h6 class="text-center">Fecha</h6>
                                        </div>
                                        <div class="col-3 mt-2 pt-2 align-items-center">
                                            <h6 class="text-center">Hora</h6>
                                        </div>
                                        <div class="col-3 mt-2 pb-2 pt-2 align-items-center">
                                            <h6 class="text-center">Estado</h6>
                                        </div>
                                    </div>
                                    <div class="row border-bottom card-radicado mx-0 px-0"
                                        v-for="item in control_pintura_agrupado" style="cursor: pointer;">
                                        {{-- <div class="col-2 align-items-center text-center py-2 px-0">
                                        <h5 class="fs-13 text-truncate my-2 text-info consecutivo-radicado" v-text="item.consecutivo"></h5>
                                    </div> --}}
                                        <div class="col-3 align-items-center text-center py-2 px-0">
                                            <div class="row">
                                                <div class="col-4 pe-0 d-flex justify-content-end">
                                                    <div class="form-check mt-0">
                                                        <input class="form-check-input check-tamano" type="checkbox"
                                                            v-model="item.check" @input="SeleccionarOrdenPintura(item)">
                                                    </div>
                                                </div>

                                                <div class="col-8 " style="cursor: pointer;"
                                                    @click="MostrarControl(item.id,'Ver','movil')">
                                                    <h5 class="fs-13 text-truncate my-2 text-info consecutivo-radicado"
                                                        v-text="item.consecutivo"></h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-3 align-items-center text-center py-2  px-0"
                                            @click="MostrarControl(item.id,'Ver','movil')">
                                            <p id="obra" class="fs-12 text-muted text-truncate my-2 text-uppercase"
                                                v-text="convertirFecha(item.fecha)">22 ENE 2024</p>
                                        </div>
                                        <div class="col-3 align-items-center text-center py-2  px-0"
                                            @click="MostrarControl(item.id,'Ver','movil')">
                                            <p class="text-muted text-truncate fs-12 my-2 text-uppercase px-0"
                                                v-text="convertirHora(item.hora)"></p>
                                        </div>
                                        <div class="col-3 align-items-center text-center py-2  px-0"
                                            @click="MostrarControl(item.id,'Ver','movil')">
                                            <span class="badge bg-soft-info my-2 text-info"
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
                        <div id="card-detallado-movil" style="display: none;">
                            <div class="card my-2" v-if="tipoUser == 'supervisor_pintura'">
                                <div class="card-body px-1">
                                    <button type="button" @click="CambiarNavDetallesOrden('recibe_pintura')"
                                        :class="['btn rounded-pill btn-light waves-effect me-1',
                                        { activeBtnFinalizado: navDetallesOrden == 'recibe_pintura' }]">
                                        Recibir Para Pintar
                                        <span class="badge bg-danger ms-1">@{{ totalRecibirParaPintar }}</span>
                                    </button>

                                    <button type="button" @click="CambiarNavDetallesOrden('en_pintura')"
                                        :class="['btn rounded-pill btn-light waves-effect',
                                        { activeBtnFinalizado: navDetallesOrden == 'en_pintura' }]">
                                        Enviar Pintadas
                                        <span class="badge bg-danger ms-1">@{{ totalEnviarPintadas }}</span>
                                    </button>
                                </div>
                            </div>
                            <div class=" px-0 pt-0">
                                <div id="tabla-ordenes-produccion" style="white-space: nowrap;">
                                    <div class="accordion custom-accordionwithicon custom-accordion-border accordion-border-box"
                                        :class="getClasRadicado(radicado)"
                                        v-for="(radicado, indexRadicado) in agruparPorRadicado()"
                                        id="accordionBordered">
                                        <div class="accordion-item mt-2">
                                            <h2 class="accordion-header" id="accordionborderedExample2">
                                                <button class="accordion-button collapsed" type="button"
                                                    data-bs-toggle="collapse"
                                                    :data-bs-target="'#accor_borderedExamplecollapse2' + indexRadicado"
                                                    aria-expanded="false"
                                                    aria-controls="accor_borderedExamplecollapse2">
                                                    Radicado: @{{ radicado.consecutivo_radicado }} <br>
                                                    @{{ radicado.nombre_obra }}
                                                </button>
                                            </h2>
                                            <div :id="'accor_borderedExamplecollapse2' + indexRadicado"
                                                class="accordion-collapse collapse"
                                                aria-labelledby="accordionborderedExample2"
                                                data-bs-parent="#accordionBordered">
                                                <div class="accordion-body">
                                                    <div v-for="(item, index) in radicado.control_pintura_lines"
                                                        :key="index">
                                                        <div class="mb-2">
                                                            <h6 class="text-muted">Código Orden: <span
                                                                    :class="getBadgeClass(item)" class="my-2"
                                                                    v-show="item.codigo_orden"><strong>@{{ item.codigo_orden }}</strong></span>
                                                            </h6>
                                                            <div :style="item.codigo_orden ? 'margin-top: -10px;' : ''">
                                                                <div class="px-2">
                                                                    <div class="row">
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Ref: <span
                                                                                    class="text-dark">@{{ item.referencia_perfil }}</span>
                                                                            </h6>
                                                                        </div>
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Acabado Inicial: <span
                                                                                    class="text-dark">@{{ item.acabado_inicial }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12 px-1">
                                                                            <h6 class="text-muted">Acabado Requerido:
                                                                                <span
                                                                                    class="text-dark">@{{ item.acabado_requerido }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12 px-1">
                                                                            <h6 class="text-muted">Código SAP: <span
                                                                                    class="text-dark">@{{ item.codigo_sap }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Medida: <span
                                                                                    class="text-dark">@{{ item.medida }}</span>
                                                                            </h6>
                                                                        </div>
                                                                        <div class="col-6 px-1">
                                                                            <h6 class="text-muted">Cantidad: <span
                                                                                    class="text-dark">@{{ item.cantidad_alistada }}</span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-6 px-1"
                                                                            v-if="navDetallesOrden == 'recibe_pintura'">
                                                                            <h6 class="text-muted">Pendiente: <span
                                                                                    :class="getBadgeClass(item)"
                                                                                    style="font-size: 11px !important;"><strong>@{{ cantidadMostrar(item) }}</strong></span>
                                                                            </h6>
                                                                        </div>
                                                                        <div class="col-6 px-1"
                                                                            v-if="navDetallesOrden == 'en_pintura'">
                                                                            <h6 class="text-muted">Cantidad En Pintura:
                                                                                <span :class="getBadgeClass(item)"
                                                                                    style="font-size: 11px !important;"><strong>@{{ item.total_recibe_pintura - item.total_entregado_pintura }}</strong></span>
                                                                            </h6>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <div class="row" style="margin-left: 0px;">
                                                            <div class="col-6 px-1">
                                                                <button class="btn btn-soft-danger mt-0 w-100 "
                                                                    @click="AbrirCanvasControlPintura(item.id)"
                                                                    v-show="(tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != 2 && navDetallesOrden == 'recibe_pintura') ||
                                                                        (tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 &&
                                                                        (item.estado_pintura == 1 || item.estado_pintura == 2) &&
                                                                        (item.total_entregado_pintura - item.total_entregado_almacen != 0)) ||
                                                                        (tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != null && item.estado_pintura != 2 && navDetallesOrden == 'en_pintura'  && item.total_recibe_pintura - item.total_entregado_pintura != 0 )">
                                                                    <i
                                                                        :class="navDetallesOrden == 'en_pintura' ?
                                                                            'bx bxs-color-fill fs-22' :
                                                                            'ri-close-fill fs-18'"></i>
                                                                </button>
                                                            </div>
                                                            <div class="col-6 px-1">
                                                                <button class="btn btn-soft-success mt-0 w-100"
                                                                    @click="RecibirTodaLaCantida(item)"
                                                                    v-show="(tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != 2 && navDetallesOrden == 'recibe_pintura') ||
                                                                        (tipoUser == 'almacen_aluminio' && item.estado_almacen != 2 &&
                                                                        (item.estado_pintura == 1 || item.estado_pintura == 2) &&
                                                                        (item.total_entregado_pintura - item.total_entregado_almacen != 0)) ||
                                                                        (tipoUser == 'supervisor_pintura' && item.estado_recibe_pintura != null && item.estado_pintura != 2 && navDetallesOrden == 'en_pintura' && item.total_recibe_pintura - item.total_entregado_pintura != 0 )">
                                                                    <i :class="(navDetallesOrden == 'en_pintura' && tipoUser ==
                                                                        'supervisor_pintura') ? 'ri-send-plane-fill' :
                                                                    'ri-check-fill'"
                                                                        class="fs-18"></i>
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
                </div>
            </div>

            <div class="modal fade" id="modal_radicados" data-bs-backdrop="static" data-bs-keyboard="false"
                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-m">
                    <div class="modal-content">
                        <div class="modal-header pb-3 bg-light">
                            <h5 class="modal-title" id="exampleModalLabel">Radicados</h5>
                            <button type="button" class="btn btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-2" style="max-height: 700px;">
                            <!-- Encabezado Fijo -->
                            <div style="position: sticky; top: 0; z-index: 10; background-color: white;">
                                <div class="row mx-2">
                                    <div class="col-4 px-2 mb-3">
                                        <label class="label-control">Radicado</label>
                                        <input type="text" placeholder="Radicado" class="form-control"
                                            id="txt_consecutivo_radicado_filtro"
                                            @keyup.enter="FiltrarOrdenesProduccion()">
                                    </div>
                                    <div class="col-8 pe-2 ps-0 mb-3">
                                        <label class="label-control">Obra</label>
                                        <div class="row">
                                            <div class="col-10 pe-0">
                                                <select id="sel_obra_filtro" class="form-control select2Filtro"
                                                    @keyup.enter="FiltrarOrdenesProduccion()">
                                                    <option value="0">Todos</option>
                                                    <option :value="item.id_radicado" v-for="item in obras"
                                                        v-text="item.consecutivo +' - '+item.nombre_obra">-- nombre obra
                                                        --</option>
                                                </select>
                                            </div>
                                            <div class="col-2 px-1 d-flex justify-content-center">
                                                <button type="button" class="btn btn-primary px-1"
                                                    @click="FiltrarOrdenesProduccion()">
                                                    <i class="ri-search-line mx-2 align-bottom"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end my-3">
                                    <span class="badge bg-soft-primary text-primary d-flex align-items-center"
                                        v-text="cantidad_seleccionados +' Seleccionados'"
                                        @click="MostrarSeleccionados()" style="cursor: pointer"></span>
                                </div>
                                <div class="row border-bottom mx-2 px-0">
                                    <div class="col-1">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input check-tamano" type="checkbox"
                                                id="formCheck6" v-model="todos_check" @input="SeleccionarTodos()">
                                        </div>
                                    </div>
                                    <div class="col-7">
                                        <h6>Radicado</h6>
                                    </div>
                                </div>
                            </div>

                            <!-- Contenido Desplazable -->
                            <div style="maxHeight: 300px; overflowY: auto;" v-show="!mostrarSeleccionados">
                                <div class="row border-bottom card-radicado mx-2 px-0" v-for="item in radicados">
                                    <div class="col-1 align-items-center py-2">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input check-tamano" type="checkbox"
                                                v-model="item.check" :id="'formCheck' + item.id"
                                                @input="SeleccionarRadicado(item.id)">
                                        </div>
                                    </div>
                                    <div class="col-7 align-items-center py-2">
                                        <div class="d-flex flex-grow-1 overflow-hidden">
                                            <div>
                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                    style="cursor: pointer" v-text="item.consecutivo">-- consecutivo
                                                    radicado --</h5>
                                                <p id="obra"
                                                    class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                    v-text="item.nombre_obra">-- nombre obra --</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div tyle="maxHeight: 400px; overflowY: auto;" v-show="mostrarSeleccionados">
                                <div class="row border-bottom card-radicado mx-2 px-0"
                                    v-for="item in radicados_seleccionados">
                                    <div class="col-1 align-items-center py-2">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input check-tamano" type="checkbox"
                                                v-model="item.check" :id="'formCheck' + item.id"
                                                @input="SeleccionarRadicado(item.id)">
                                        </div>
                                    </div>
                                    <div class="col-7 align-items-center py-2">
                                        <div class="d-flex flex-grow-1 overflow-hidden">
                                            <div>
                                                <h5 class="fs-13 text-truncate mb-0 text-info consecutivo-radicado"
                                                    style="cursor: pointer" v-text="item.consecutivo">-- consecutivo
                                                    radicado --</h5>
                                                <p id="obra"
                                                    class="fs-12 text-muted text-truncate mb-0 text-uppercase"
                                                    v-text="item.nombre_obra">-- nombre obra --</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-light btn-sm"
                                data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-success btn-sm"
                                @click="CargarRadicados()">Guardar</button>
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
        .oculto {
            display: none !important;
        }

        .card-radicado:hover {
            background-color: #f3f6f9 !important;
        }

        .activeBtnFinalizado {
            color: #ffffff !important;
            /* font-weight: bold !important; */
            background-color: #45cb85 !important;
            /* Success */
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

        /* Aplica estilos solo a los select con la clase select2Detalle */
        .select2Detalle+.select2-container .select2-selection--single {
            height: 28px !important;
        }

        .select2Detalle+.select2.select2-container {
            margin-top: 4px !important;
        }

        @media (min-height: 830px) {
            .max-height-class {
                max-height: 52vh !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
            }

            .height-class {
                max-height: 62vh !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
            }
        }

        @media (max-height: 829px) {
            .max-height-class {
                max-height: 41vh !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
            }

            .height-class {
                max-height: 53vh !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
            }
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>


    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="/js/global.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_pintura/componentes/comp-entrega-perfiles.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_pintura/tools.js?v={{ config('app.app_version') }}"></script>
    <script src="/js/control_pintura/control_pintura.js?v={{ config('app.app_version') }}"></script>
@stop
